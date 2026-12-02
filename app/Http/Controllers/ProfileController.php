<?php

namespace App\Http\Controllers;

use App\Actions\Fortify\UpdateUserProfileInformation;
use App\Actions\Profile\UpdateAvatarAction;
use App\Http\Requests\UpdateProfileRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(): View
    {
        return view('profile.edit', ['user' => request()->user()]);
    }

    public function update(
        UpdateProfileRequest $request,
        UpdateAvatarAction $avatarAction,
        UpdateUserProfileInformation $profileAction,
    ): RedirectResponse {
        $profileAction->update($request->user(), $request->safe()->only(['name', 'email']));

        if ($request->hasFile('avatar')) {
            $avatarAction->handle($request->user(), $request->file('avatar'));
        }

        return redirect()
            ->route('profile.edit')
            ->with('status', 'Profile updated successfully.');
    }
}
