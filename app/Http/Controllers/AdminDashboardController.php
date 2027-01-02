<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Notifications\AccountApproved;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    /**
     * Display the administrator dashboard showing user activities.
     */
    public function index(Request $request)
    {
        // Get all users with their registration data
        $users = User::orderByRaw('approved_at is null desc')->latest()->get();

        // Get datasheet counts per user
        $datasheetCounts = DB::table('datasheets')
            ->select('user_id', DB::raw('count(*) as total'))
            ->groupBy('user_id')
            ->get();

        // Convert to associative array for easy lookup
        $datasheetCountMap = [];
        foreach ($datasheetCounts as $count) {
            $datasheetCountMap[$count->user_id] = $count->total;
        }

        // Get recent activities (latest datasheets created)
        $recentActivities = [];
        foreach ($users as $user) {
            $userDatasheets = \App\Models\Datasheet::where('user_id', $user->id)
                ->latest()
                ->take(3)
                ->get();

            foreach ($userDatasheets as $datasheet) {
                $recentActivities[] = [
                    'user_name' => $user->name,
                    'user_email' => $user->email,
                    'action' => __('Created datasheet'),
                    'details' => __('Client: :client, Project: :project', ['client' => $datasheet->client_name, 'project' => $datasheet->project_name]),
                    'date' => $datasheet->created_at,
                ];
            }
        }

        // Sort by date descending
        usort($recentActivities, function($a, $b) {
            return strtotime($b['date']) - strtotime($a['date']);
        });

        // Limit to recent 20 activities
        $recentActivities = array_slice($recentActivities, 0, 20);

        return view('admin.dashboard', [
            'users' => $users,
            'datasheetCountMap' => $datasheetCountMap,
            'recentActivities' => $recentActivities,
        ]);
    }

    /**
     * Approve a pending account and tell the user by mail.
     */
    public function approve(User $user)
    {
        if (! $user->isApproved() && ! $user->hasVerifiedEmail()) {
            return back()->with('status', __(':email must verify their email address first.', ['email' => $user->email]));
        }

        // Conditional update, so a double click cannot send the mail twice.
        $approved = User::whereKey($user->id)->whereNull('approved_at')->update(['approved_at' => now()]);

        if (! $approved) {
            return back()->with('status', __(':email was already approved.', ['email' => $user->email]));
        }

        $sent = rescue(function () use ($user) {
            $user->notify(new AccountApproved);

            return true;
        }, false);

        return back()->with('status', $sent
            ? __(':email approved. A confirmation email was sent.', ['email' => $user->email])
            : __(':email approved, but the confirmation email could not be sent.', ['email' => $user->email]));
    }
}
