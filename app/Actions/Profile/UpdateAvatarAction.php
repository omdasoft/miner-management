<?php

namespace App\Actions\Profile;

use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Intervention\Image\Laravel\Facades\Image;
use RuntimeException;

class UpdateAvatarAction
{
    public function handle(User $user, UploadedFile $file): string
    {
        $content = file_get_contents($file->getRealPath());

        if ($content === false) {
            throw ValidationException::withMessages([
                'avatar' => 'The uploaded image could not be read.',
            ]);
        }

        $this->assertNoTrailingPhpMarker($content);

        try {
            $image = Image::decodeBinary($content);
        } catch (\Throwable) {
            throw ValidationException::withMessages([
                'avatar' => 'The uploaded file is not a decodable image.',
            ]);
        }

        $width = $image->width();

        $height = $image->height();

        if ($width < 1 || $height < 1 || $width > 2048 || $height > 2048) {
            throw ValidationException::withMessages([
                'avatar' => 'The image dimensions are invalid.',
            ]);
        }

        try {
            $jpeg = $image
                ->cover(400, 400)
                ->encodeUsingFileExtension('jpg', quality: 90, strip: true)
                ->toString();
        } catch (\Throwable $exception) {
            throw new RuntimeException('Unable to process the uploaded image.', previous: $exception);
        }

        $path = 'avatars/'.Str::uuid()->toString().'.jpg';

        $oldPath = $user->avatar_path;

        try {
            if (! Storage::disk('avatars')->put($path, $jpeg)) {
                throw new RuntimeException('Unable to store the avatar image.');
            }

            $user->avatar_path = $path;

            $user->save();
        } catch (\Throwable $exception) {
            Storage::disk('avatars')->delete($path);

            throw $exception;
        }

        if ($oldPath !== null && $oldPath !== $path) {
            try {
                Storage::disk('avatars')->delete($oldPath);
            } catch (\Throwable $exception) {
                report($exception);
            }
        }

        return $path;
    }

    private function assertNoTrailingPhpMarker(string $content): void
    {
        $marker = '/(?:<\?php|<\?=|<script)/i';

        if (preg_match($marker, $content) === 1) {
            throw ValidationException::withMessages([
                'avatar' => 'The uploaded image contains executable content.',
            ]);
        }
    }
}
