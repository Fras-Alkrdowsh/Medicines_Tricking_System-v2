<?php

namespace App\Http\Controllers\Pharmacist;

use Illuminate\View\View;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Interfaces\Pharmacy\Profile\ProfileRepositoryInterface;
use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;

class ProfileController extends Controller
{
    private $profile;

    public function __construct(ProfileRepositoryInterface $profileRepository)
    {
        $this->profile = $profileRepository;
    }

    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return $this->profile->edit($request);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        return $this->profile->update($request);
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        return $this->profile->destroy($request);
    }
}
