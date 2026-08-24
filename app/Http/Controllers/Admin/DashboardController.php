<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lead;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Gather real data for the dashboard
        $leadsCount = Lead::count();
        $recentLeads = Lead::orderBy('created_at', 'desc')->take(5)->get();
        
        $leadsByType = Lead::select('type', DB::raw('count(*) as total'))
            ->groupBy('type')
            ->get()
            ->pluck('total', 'type')
            ->toArray();

        $leadsByStatus = Lead::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->get()
            ->pluck('total', 'status')
            ->toArray();

        return view('admin.dashboard', compact('leadsCount', 'recentLeads', 'leadsByType', 'leadsByStatus'));
    }
}
