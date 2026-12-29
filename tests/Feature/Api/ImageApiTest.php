<?php

declare(strict_types=1);

namespace Tests\Feature\Api;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

final class ImageApiTest extends ApiTestCase
{
    public function test_a_user_uploads_his_profile_picture_and_the_old_one_is_deleted(): void
    {
        Storage::fake();
        $me = $this->actingAsUser($this->createUser(['image' => 'public/users/old.png']));
        Storage::put('public/users/old.png', 'old');

        $this->postJson("api/users/{$me->id}/uploadImage", ['image' => UploadedFile::fake()->image('avatar.png')])
            ->assertOk();

        $path = (string) $me->fresh()?->image;
        $this->assertStringStartsWith('public/users/', $path);
        Storage::assertExists($path);
        Storage::assertMissing('public/users/old.png');
    }

    public function test_an_author_uploads_the_image_of_his_post(): void
    {
        Storage::fake();
        $me = $this->actingAsUser($this->createUser());
        $post = $this->createAction($me, ['image' => 'public/posts/old.png']);

        $this->postJson("api/posts/{$post->id}/uploadImage", ['image' => UploadedFile::fake()->image('post.png')])
            ->assertOk();

        Storage::assertExists((string) $post->fresh()?->image);
    }

    public function test_svg_images_are_refused(): void
    {
        Storage::fake();
        $me = $this->actingAsUser($this->createUser());

        $svg = UploadedFile::fake()->createWithContent('logo.svg', '<svg xmlns="http://www.w3.org/2000/svg"></svg>');

        $this->postJson("api/users/{$me->id}/uploadImage", ['image' => $svg])->assertUnprocessable();
    }

    public function test_an_upload_requires_an_image(): void
    {
        $me = $this->actingAsUser($this->createUser());

        $this->postJson("api/users/{$me->id}/uploadImage")->assertUnprocessable();
    }

    public function test_images_are_publicly_readable_without_api_key(): void
    {
        $relative = 'public/tests/readable.png';
        File::ensureDirectoryExists(storage_path('app/public/tests'));
        File::put(storage_path('app/' . $relative), 'image-bytes');

        try {
            $this->withHeaders(['X-API-KEY' => ''])
                ->get("api/image/{$relative}")
                ->assertOk();
        } finally {
            File::deleteDirectory(storage_path('app/public/tests'));
        }
    }

    public function test_images_of_other_users_cannot_be_replaced(): void
    {
        // Écart E-03
        Storage::fake();
        $other = $this->createUser(['image' => 'public/users/other.png']);
        $post = $this->createAction($other, ['image' => 'public/posts/other.png']);
        $this->actingAsUser($this->createUser());

        $this->postJson("api/users/{$other->id}/uploadImage", ['image' => UploadedFile::fake()->image('a.png')])->assertForbidden();
        $this->postJson("api/posts/{$post->id}/uploadImage", ['image' => UploadedFile::fake()->image('a.png')])->assertForbidden();

        $this->assertSame('public/users/other.png', $other->fresh()?->image);
        $this->assertSame('public/posts/other.png', $post->fresh()?->image);
    }

    public function test_image_reading_is_limited_to_the_public_images(): void
    {
        // Écart E-04
        $this->withHeaders(['X-API-KEY' => ''])->get('api/image/../../.env')->assertNotFound();
        $this->get('api/image/public/../../../.env')->assertNotFound();
        $this->get('api/image/.env')->assertNotFound();
        $this->get('api/image/public/posts/missing.png')->assertNotFound();
    }
}
