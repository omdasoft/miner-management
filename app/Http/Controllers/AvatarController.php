<?php

namespace App\Http\Controllers;

use App\Actions\Profile\UpdateAvatarAction;
use App\Http\Requests\UploadAvatarRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AvatarController extends Controller
{
    public function update(UploadAvatarRequest $request, UpdateAvatarAction $action): RedirectResponse
    {
        $action->handle($request->user(), $request->file('avatar'));

        return redirect()
            ->route('dashboard')
            ->with('status', 'Profile picture updated successfully.');
    }

    public function show(Request $request): Response|StreamedResponse
    {
        $path = $request->user()?->avatar_path;

        if (! is_string($path) || $path === '') {
            abort(404);
        }

        $disk = Storage::disk('avatars');

        if (! $disk->exists($path)) {
            abort(404);
        }

        $stream = $disk->readStream($path);

        if ($stream === false) {
            abort(404);
        }

        return response()->stream(function () use ($stream): void {
            fpassthru($stream);
            fclose($stream);
        }, 200, [
            'Content-Type' => 'image/jpeg',
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store, no-cache, must-revalidate',
            'Pragma' => 'no-cache',
        ]);
    }
}
