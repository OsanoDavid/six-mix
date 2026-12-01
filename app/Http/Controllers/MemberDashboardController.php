<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use Illuminate\Http\Request;

class MemberDashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $myPosts = Activity::where('user_id', $user->id)->latest()->get();
        $recentGroupPosts = Activity::with('user')->latest()->take(6)->get();
        $expiresAt = $user->profile_setup_expires_at;
        $profileDaysRemaining = $user->needsProfileSetup() && $expiresAt
            ? max(0, (int) ceil(($expiresAt->timestamp - now()->timestamp) / 86400))
            : null;

        return view('dashboards.member', compact('user', 'myPosts', 'recentGroupPosts', 'profileDaysRemaining'));
    }
}
