<?php

declare(strict_types=1);

namespace App\Infrastructure\Storage;

use App\Services\Contracts\Gateways\ImageStorageInterface;
use Illuminate\Contracts\Filesystem\Factory;
use Illuminate\Contracts\Filesystem\Filesystem;
use Illuminate\Http\UploadedFile;
use Override;

/**
 * Images publiques sur le disque local, dans le dossier `public/` (écarts E-03 et E-04) :
 * aucune lecture ni suppression en dehors de ce dossier.
 */
final class LocalImageStorage implements ImageStorageInterface
{
    private const ROOT = 'public';

    public function __construct(
        private readonly Factory $filesystems,
    ) {}

    #[Override]
    public function store(UploadedFile $image, string $directory): string
    {
        return (string) $this->disk()->putFile(self::ROOT . '/' . $directory, $image);
    }

    #[Override]
    public function delete(string $path): void
    {
        if ($this->isInsideRoot($path)) {
            $this->disk()->delete($path);
        }
    }

    #[Override]
    public function readablePath(string $path): ?string
    {
        if (! $this->isInsideRoot($path)) {
            return null;
        }

        $root = realpath($this->disk()->path(self::ROOT));
        $file = realpath($this->disk()->path($path));
        if ($root === false || $file === false || ! is_file($file)) {
            return null;
        }

        return str_starts_with($file, $root . DIRECTORY_SEPARATOR) ? $file : null;
    }

    private function isInsideRoot(string $path): bool
    {
        $segments = explode('/', str_replace('\\', '/', $path));

        return $segments[0] === self::ROOT
            && ! in_array('..', $segments, true)
            && ! str_contains($path, "\0");
    }

    private function disk(): Filesystem
    {
        return $this->filesystems->disk('local');
    }
}
