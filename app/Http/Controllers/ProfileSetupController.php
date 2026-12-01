<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProfileSetupController extends Controller
{
    public function show(Request $request): View
    {
        $user = $request->user();
        $user->ensureProfileSetupDeadline();
        $expiresAt = $user->profile_setup_expires_at;
        $secondsRemaining = $expiresAt ? $expiresAt->timestamp - now()->timestamp : 0;

        return view('profile.setup', [
            'user' => $user,
            'expired' => $user->needsProfileSetup() && $secondsRemaining <= 0,
            'daysRemaining' => max(0, (int) ceil($secondsRemaining / 86400)),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();
        $user->ensureProfileSetupDeadline();
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'phone_number' => ['required', 'string', 'max:30'],
            'gender' => ['required', Rule::in(['Female', 'Male', 'Non-binary', 'Prefer not to say', 'Self describe'])],
            'birth_year_range' => ['nullable', Rule::in(['Under 18', '18–24', '25–34', '35–44', '45–54', '55+', 'Prefer not to say'])],
            'study_level' => ['nullable', Rule::in(['Secondary', 'Certificate', 'Diploma', 'Undergraduate', 'Postgraduate', 'Other', 'Not currently studying'])],
            'occupation' => ['nullable', 'string', 'max:120'],
            'course' => ['nullable', 'string', 'max:120'],
            'location' => ['nullable', 'string', 'max:120'],
            'skills' => ['nullable', 'string', 'max:1000'],
            'bio' => ['nullable', 'string', 'max:1000'],
            'profile_photo' => ['nullable', 'image', 'max:4096'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        foreach ([
            'name', 'email', 'phone_number', 'gender', 'birth_year_range', 'study_level',
            'occupation', 'course', 'location', 'skills', 'bio',
        ] as $field) {
            $user->{$field} = $validated[$field] ?? null;
        }

        if (!empty($validated['password'])) {
            $user->password = $validated['password'];
        }

        if ($request->hasFile('profile_photo')) {
            $oldPhoto = $user->profile_photo_path;
            $user->profile_photo_path = $request->file('profile_photo')->store('profile-photos', 'public');
            if ($oldPhoto) {
                Storage::disk('public')->delete($oldPhoto);
            }
        }

        $user->profile_completed_at = now();
        $user->profile_setup_expires_at = null;
        $user->save();
        $request->session()->forget('profile_setup_skipped');

        return redirect()->route('member.dashboard')->with('success', 'Your profile has been updated.');
    }

    public function exit(Request $request): RedirectResponse
    {
        $user = $request->user();
        $user->ensureProfileSetupDeadline();

        if ($user->needsProfileSetup() && $user->profile_setup_expires_at->isPast()) {
            return redirect()->route('profile.setup')->with('error', 'Your profile setup period has ended. Update your profile to continue.');
        }

        $request->session()->put('profile_setup_skipped', true);

        return redirect()->route('member.dashboard')->with('success', 'You can complete your profile later from the red reminder.');
    }
}
