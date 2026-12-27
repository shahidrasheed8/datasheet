<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    /**
     * Display the administrator dashboard showing user activities.
     */
    public function index(Request $request)
    {
        // Simple admin check - emails configured in config
        $admins = config('admin.admin_emails', []);
        if (!in_array($request->user()->email, $admins)) {
            abort(403, 'Unauthorized action.');
        }

        // Get all users with their registration data
        $users = User::latest()->get();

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
                    'action' => 'Created datasheet',
                    'details' => "Client: {$datasheet->client_name}, Project: {$datasheet->project_name}",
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
}