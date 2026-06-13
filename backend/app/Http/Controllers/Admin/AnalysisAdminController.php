<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ChartAnalysis;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AnalysisAdminController extends Controller
{
    public function index(Request $request)
    {
        $query = ChartAnalysis::with('user:id,name,email')->latest();

        if ($request->market_type) $query->where('market_type', $request->market_type);
        if ($request->signal)      $query->where('signal', $request->signal);
        if ($request->status)      $query->where('status', $request->status);
        if ($request->search) {
            $query->whereHas('user', fn($q) => $q->where('name', 'like', "%{$request->search}%")
                ->orWhere('email', 'like', "%{$request->search}%"));
        }

        $analyses = $query->paginate(20)->withQueryString();
        return view('admin.analyses.index', compact('analyses'));
    }

    public function show(int $id)
    {
        $analysis = ChartAnalysis::with('user')->findOrFail($id);
        return view('admin.analyses.show', compact('analysis'));
    }

    public function destroy(int $id)
    {
        $analysis = ChartAnalysis::findOrFail($id);
        Storage::disk('public')->delete($analysis->image_path);
        $analysis->delete();
        return redirect()->route('admin.analyses.index')->with('success', 'Analysis deleted.');
    }
}
