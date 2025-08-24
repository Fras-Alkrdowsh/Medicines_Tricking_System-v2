<?php

namespace App\Repository\Admin\Profile;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use App\Interfaces\Admin\Profile\ProfileRepositoryInterface;

class ProfileRepository implements ProfileRepositoryInterface
{
    public function edit($request)
    {
        return view('admin.profile.edit', [
            'user' => $request->user(),
        ]);
    }

    public function update($request)
    {
        $request->user()->fill($request->validated());
        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }
        $request->user()->save();
        session()->flash('edit');
        return Redirect::route('admin.profile.edit')->with('status', 'profile-updated');
    }

    public function destroy($request)
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);
        $user = $request->user();
        Auth::logout();
        $user->delete();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        session()->flash('delete');
        return Redirect::to('/');
    }
} 