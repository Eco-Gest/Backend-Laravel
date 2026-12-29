<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Policies\PostPolicy;
use App\Policies\UserPolicy;
use Laravel\Sanctum\Sanctum;
use Tests\Support\BuildsDomain;
use Tests\TestCase;

final class PoliciesTest extends TestCase
{
    use BuildsDomain;

    public function test_post_policy(): void
    {
        $author = $this->createUser();
        $other = $this->createUser();
        $post = $this->createAction($author);
        Sanctum::actingAs($other);
        $policy = $this->app->make(PostPolicy::class);

        $this->assertTrue($policy->view($other, $post));
        $this->assertTrue($policy->create($other));
        $this->assertTrue($policy->update($author, $post));
        $this->assertFalse($policy->update($other, $post));
        $this->assertTrue($policy->delete($author, $post));
        $this->assertFalse($policy->delete($other, $post));
    }

    public function test_user_policy(): void
    {
        $me = $this->createUser();
        $other = $this->createUser();
        Sanctum::actingAs($me);
        $policy = $this->app->make(UserPolicy::class);

        $this->assertTrue($policy->view($me, $other));
        $this->assertTrue($policy->update($me, $me));
        $this->assertFalse($policy->update($me, $other));
        $this->assertTrue($policy->delete($me, $me));
        $this->assertFalse($policy->delete($me, $other));
    }
}
