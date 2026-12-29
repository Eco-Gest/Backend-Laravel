<?php

declare(strict_types=1);

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\UploadedFile;

final class UploadImageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, list<string>> */
    public function rules(): array
    {
        return ['image' => ['required', 'image', 'mimes:jpg,png,jpeg,gif', 'max:2048']];
    }

    public function uploadedImage(): UploadedFile
    {
        /** @var UploadedFile $image */
        $image = $this->file('image');

        return $image;
    }
}
