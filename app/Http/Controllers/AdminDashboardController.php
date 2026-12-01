<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_members' => User::count(),
            'admins_count' => User::where('role', 'admin')->count(),
            'total_posts' => Activity::count(),
            'featured_posts' => Activity::where('is_featured', true)->count(),
        ];

        $members = User::latest()->get();
        $activities = Activity::with('user')->latest()->paginate(10);
        $featuredActivities = Activity::with('user')->where('is_featured', true)->latest()->get();

        return view('dashboards.admin', compact('stats', 'members', 'activities', 'featuredActivities'));
    }

    public function storeUser(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role' => ['required', Rule::in(['member', 'admin', 'moderator'])],
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'profile_setup_expires_at' => now()->addDays(5),
        ]);

        return back()->with('success', "Account created for {$validated['name']} with role [{$validated['role']}].");
    }

    public function updateRole(Request $request, User $user)
    {
        $request->validate([
            'role' => ['required', Rule::in(['member', 'admin', 'moderator'])],
        ]);

        if ($user->id === auth()->id() && $request->role !== 'admin') {
            return back()->with('error', 'You cannot remove your own administrator role.');
        }

        $user->update(['role' => $request->role]);

        return back()->with('success', "Updated {$user->name}'s role to {$user->role}.");
    }

    public function destroyUser(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'You cannot delete your own account.');
        }

        $user->delete();

        return back()->with('success', 'Member account removed.');
    }
}
