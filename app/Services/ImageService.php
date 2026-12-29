<?php

declare(strict_types=1);

namespace App\Services;

use App\Repositories\Contracts\PostRepositoryInterface;
use App\Repositories\Contracts\UserRepositoryInterface;
use App\Services\Contracts\AccessPolicyInterface;
use App\Services\Contracts\Gateways\ImageStorageInterface;
use App\Services\Contracts\ImageServiceInterface;
use App\Services\Exceptions\NotFoundException;
use Illuminate\Http\UploadedFile;
use Override;

final class ImageService implements ImageServiceInterface
{
    public function __construct(
        private readonly PostRepositoryInterface $posts,
        private readonly UserRepositoryInterface $users,
        private readonly AccessPolicyInterface $access,
        private readonly ImageStorageInterface $storage,
    ) {}

    #[Override]
    public function uploadPostImage(int $actorId, int $postId, UploadedFile $image): void
    {
        $post = $this->posts->findById($postId) ?? throw new NotFoundException();
        $this->access->ensureIsOwner($actorId, $post->author_id);

        $this->posts->update($post, ['image' => $this->replace($post->image, $image, 'posts')]);
    }

    #[Override]
    public function uploadUserImage(int $actorId, int $userId, UploadedFile $image): void
    {
        $user = $this->users->findById($userId) ?? throw new NotFoundException();
        $this->access->ensureIsOwner($actorId, $user->id);

        $this->users->update($user, ['image' => $this->replace($user->image, $image, 'users')]);
    }

    #[Override]
    public function readablePath(string $path): string
    {
        return $this->storage->readablePath($path) ?? throw new NotFoundException();
    }

    private function replace(?string $oldPath, UploadedFile $image, string $directory): string
    {
        if ($oldPath !== null && $oldPath !== '') {
            $this->storage->delete($oldPath);
        }

        return $this->storage->store($image, $directory);
    }
}
