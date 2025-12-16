<?php

namespace App\Http\Controllers;

use App\Models\Update;
use App\Models\DisasterPrediction;
use App\Models\EvacuationArea;
use App\Models\Facility;
use App\Models\Family;
use App\Models\Evacuee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index()
    {
        return view('reports.index');
    }

    public function evacuationReport(Request $request)
    {
        $query = Family::with('evacuationArea', 'evacuees');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        } else {
            $query->where('status', 'evacuated');
        }

        if ($request->filled('evacuation_area_id')) {
            $query->where('evacuation_area_id', $request->evacuation_area_id);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('evacuated_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('evacuated_at', '<=', $request->date_to);
        }

        $families = $query->get();
        if ($request->query('format') === 'csv' || $request->query('download') == '1') {
            return $this->exportEvacuation($request);
        }

        $summaryJson = [
            'total_families' => $families->count(),
            'total_evacuees' => Family::where('status', 'evacuated')->sum('total_members'),
            'by_area' => $families->groupBy('evacuation_area_id')->map(function ($group) {
                return [
                    'count' => $group->count(),
                    'evacuees' => $group->sum('total_members'),
                ];
            })->toArray(),
        ];

        return response()->json([
            'data' => $families->values()->toArray(),
            'summary' => $summaryJson,
        ]);
    }

    public function facilityReport()
    {
        $facilities = Facility::all();
        
        $summary = [
            'total' => $facilities->count(),
            'by_status' => $facilities->groupBy('status')->map->count(),
            'by_type' => $facilities->groupBy('type')->map->count(),
        ];

        if (request()->expectsJson() || request()->query('json') == '1') {
            return response()->json([
                'facilities' => $facilities->values()->toArray(),
                'summary' => $summary,
            ]);
        }

        if (request()->query('format') === 'csv' || request()->query('download') == '1') {
            $filename = 'facility_report_' . date('Y-m-d_His') . '.csv';
            $headers = [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            ];

            $callback = function() use ($facilities) {
                $file = fopen('php://output', 'w');
                fputcsv($file, ['Name', 'Type', 'Status', 'Address']);

                foreach ($facilities as $f) {
                    fputcsv($file, [
                        $f->name,
                        $f->type,
                        $f->status,
                        $f->address,
                    ]);
                }

                fclose($file);
            };

            return response()->stream($callback, 200, $headers);
        }

        return view('reports.facility', compact('facilities', 'summary'));
    }

    public function predictionReport(Request $request)
    {
        $query = DisasterPrediction::with('user');

        if ($request->filled('severity')) {
            $query->where('severity', $request->severity);
        }

        if ($request->filled('disaster_type')) {
            $query->where('disaster_type', 'like', '%' . $request->disaster_type . '%');
        }

        $predictions = $query->latest()->get();

        $summary = [
            'total' => $predictions->count(),
            'by_severity' => $predictions->groupBy('severity')->map->count(),
            'active' => $predictions->where('valid_until', '>=', now())->count(),
        ];

        if ($request->query('format') === 'csv' || $request->query('download') == '1') {
            $filename = 'prediction_report_' . date('Y-m-d_His') . '.csv';
            $headers = [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            ];

            $callback = function() use ($predictions) {
                $file = fopen('php://output', 'w');
                fputcsv($file, ['Disaster Type', 'Severity', 'Location', 'Predicted At', 'Valid Until', 'Reported By']);

                foreach ($predictions as $p) {
                    fputcsv($file, [
                        $p->disaster_type,
                        $p->severity,
                        $p->location_name ?? 'N/A',
                        $p->predicted_at?->format('Y-m-d H:i:s') ?? 'N/A',
                        $p->valid_until?->format('Y-m-d H:i:s') ?? 'N/A',
                        $p->user?->name ?? 'N/A',
                    ]);
                }

                fclose($file);
            };

            return response()->stream($callback, 200, $headers);
        }

        return response()->json([
            'predictions' => $predictions->values()->toArray(),
            'summary' => $summary,
        ]);
    }

    public function exportEvacuation(Request $request)
    {
        $query = Family::with('evacuationArea', 'evacuees');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        } else {
            $query->where('status', 'evacuated');
        }

        if ($request->filled('evacuation_area_id')) {
            $query->where('evacuation_area_id', $request->evacuation_area_id);
        }

        $families = $query->get();

        $filename = 'evacuation_report_' . date('Y-m-d_His') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($families) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Family Head', 'Contact', 'Address', 'Members', 'Evacuation Area', 'Status', 'Evacuated At']);

            foreach ($families as $family) {
                fputcsv($file, [
                    $family->family_head_name,
                    $family->contact_number,
                    $family->address,
                    $family->total_members,
                    $family->evacuationArea?->name ?? 'N/A',
                    $family->status,
                    $family->evacuated_at?->format('Y-m-d H:i:s') ?? 'N/A',
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
