<?php
// app/Http/Controllers/ReportController.php

namespace App\Http\Controllers;

use App\Models\Warp;
use App\Models\Production;
use App\Models\WarpMan;
use App\Models\LoomMan;
use App\Models\Design;
use App\Models\WeftEntry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    /**
     * Warp Report - Show all warps with their status and production
     */
    public function warpReport()
    {
        $warps = Warp::with(['warpMan', 'design', 'weftEntries', 'productions', 'assignedLoomMan'])
                     ->latest()
                     ->paginate(20);
        
        $summary = [
            'total_warps' => Warp::count(),
            'pending_warps' => Warp::where('status', 'pending')->count(),
            'with_loom_warps' => Warp::where('status', 'with_loom')->count(),
            'completed_warps' => Warp::where('status', 'completed')->count(),
            'total_meters_produced' => Production::sum('quantity'),
            'total_weft_given' => WeftEntry::sum('weft_kgs'),
        ];
        
        return view('reports.warp', compact('warps', 'summary'));
    }

    /**
     * Loom Report - Show loom man performance
     */
    public function loomReport()
    {
        $loomMen = LoomMan::with(['productions', 'weftEntries'])
                          ->withCount(['productions', 'weftEntries'])
                          ->paginate(20);
        
        $summary = [
            'total_loom_men' => LoomMan::count(),
            'active_loom_men' => LoomMan::where('status', 'active')->count(),
            'total_productions' => Production::count(),
            'total_meters' => Production::sum('quantity'),
            'total_weft' => WeftEntry::sum('weft_kgs'),
        ];
        
        return view('reports.loom', compact('loomMen', 'summary'));
    }

    /**
     * Production Report - Show daily/weekly/monthly production
     */
    public function productionReport(Request $request)
    {
        $filter = $request->get('filter', 'daily');
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');
        
        $query = Production::with(['warp', 'loomMan', 'warp.design']);
        
        // Apply date filters
        if ($startDate && $endDate) {
            $query->whereBetween('date', [$startDate, $endDate]);
        } elseif ($filter == 'daily') {
            $query->whereDate('date', today());
        } elseif ($filter == 'weekly') {
            $query->whereBetween('date', [now()->startOfWeek(), now()->endOfWeek()]);
        } elseif ($filter == 'monthly') {
            $query->whereMonth('date', now()->month);
        }
        
        $productions = $query->latest('date')->paginate(20);
        
        // Summary statistics
        $summary = [
            'total_quantity' => $query->sum('quantity'),
            'total_weight' => $query->sum('weight'),
            'total_entries' => $query->count(),
            'unique_warps' => $query->distinct('warp_id')->count('warp_id'),
            'unique_loom_men' => $query->distinct('loom_man_id')->count('loom_man_id'),
        ];
        
        // Top performers
        $topLoomMen = Production::select('loom_man_id', DB::raw('SUM(quantity) as total_quantity'))
                                ->when($startDate && $endDate, function($q) use ($startDate, $endDate) {
                                    $q->whereBetween('date', [$startDate, $endDate]);
                                })
                                ->groupBy('loom_man_id')
                                ->with('loomMan')
                                ->orderBy('total_quantity', 'desc')
                                ->limit(5)
                                ->get();
        
        return view('reports.production', compact('productions', 'summary', 'topLoomMen', 'filter', 'startDate', 'endDate'));
    }

    /**
     * Download Report as PDF/Excel
     */
    public function downloadReport($type, Request $request)
    {
        $format = $request->get('format', 'pdf');
        
        if ($type == 'warp') {
            $data = Warp::with(['warpMan', 'design', 'productions'])->get();
            $title = 'Warp Report';
        } elseif ($type == 'production') {
            $data = Production::with(['warp', 'loomMan'])->latest()->get();
            $title = 'Production Report';
        } else {
            $data = LoomMan::with(['productions'])->get();
            $title = 'Loom Man Report';
        }
        
        // For now, return view for printing
        if ($format == 'pdf') {
            // You can implement PDF generation using Barryvdh\DomPDF
            // return PDF::loadView('reports.pdf.' . $type, compact('data', 'title'))->download($title . '.pdf');
            return redirect()->back()->with('info', 'PDF export will be available soon. Use print option from browser.');
        }
        
        return view('reports.print', compact('data', 'title'));
    }
}