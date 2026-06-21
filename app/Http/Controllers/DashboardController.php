<?php

namespace App\Http\Controllers;

use App\Models\Design;
use App\Models\LoomMan;
use App\Models\Production;
use App\Models\Warp;
use App\Models\WarpMan;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        try {
            $stats = [
                'total_warps'       => Warp::count(),
                'pending_warps'     => Warp::where('status', 'pending')->count(),
                'with_loom_warps'   => Warp::where('status', 'with_loom')->count(),
                'completed_warps'   => Warp::where('status', 'completed')->count(),
                'total_productions' => Production::sum('quantity') ?? 0,
                'active_loom_men'   => LoomMan::where('status', 'active')->count(),
                'active_warp_men'   => WarpMan::where('status', 'active')->count(),
                'total_designs'     => Design::count(),
            ];
        } catch (\Exception $e) {
            $stats = array_fill_keys([
                'total_warps','pending_warps','with_loom_warps','completed_warps',
                'total_productions','active_loom_men','active_warp_men','total_designs',
            ], 0);
        }

        // Last 6 months — production meters + warp entries
        $monthlyLabels     = [];
        $monthlyProduction = [];
        $monthlyWarps      = [];
        try {
            for ($i = 5; $i >= 0; $i--) {
                $m = now()->subMonths($i);
                $monthlyLabels[]     = $m->format('M Y');
                $monthlyProduction[] = round(
                    Production::whereYear('date', $m->year)->whereMonth('date', $m->month)->sum('quantity') ?? 0,
                    2
                );
                $monthlyWarps[] = Warp::whereYear('created_at', $m->year)->whereMonth('created_at', $m->month)->count();
            }
        } catch (\Exception $e) {
            $monthlyLabels = $monthlyProduction = $monthlyWarps = [];
        }

        // Top 5 loom men by meters produced
        try {
            $topLoomMen = Production::select('loom_man_id', DB::raw('ROUND(SUM(quantity),2) as total_meters'))
                ->with('loomMan:id,name')
                ->groupBy('loom_man_id')
                ->orderByDesc('total_meters')
                ->take(5)
                ->get();
        } catch (\Exception $e) {
            $topLoomMen = collect([]);
        }

        // Recent warps & productions
        try {
            $recentWarps = Warp::with(['warpMan', 'design'])->latest()->take(6)->get();
        } catch (\Exception $e) {
            $recentWarps = collect([]);
        }

        try {
            $recentProductions = Production::with(['warp', 'loomMan'])->latest()->take(6)->get();
        } catch (\Exception $e) {
            $recentProductions = collect([]);
        }

        return view('dashboard', compact(
            'stats',
            'monthlyLabels', 'monthlyProduction', 'monthlyWarps',
            'topLoomMen',
            'recentWarps', 'recentProductions'
        ));
    }
}
