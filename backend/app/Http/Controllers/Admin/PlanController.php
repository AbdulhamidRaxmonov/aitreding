<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use Illuminate\Http\Request;

class PlanController extends Controller
{
    public function index()
    {
        $plans = Plan::orderBy('sort_order')->get();
        return view('admin.plans.index', compact('plans'));
    }

    public function create()
    {
        return view('admin.plans.form', ['plan' => new Plan()]);
    }

    public function store(Request $request)
    {
        $data = $this->validatePlan($request);
        $data['features'] = array_filter(explode("\n", $request->features_text ?? ''));
        Plan::create($data);
        return redirect()->route('admin.plans.index')->with('success', 'Plan created.');
    }

    public function edit(Plan $plan)
    {
        return view('admin.plans.form', compact('plan'));
    }

    public function update(Request $request, Plan $plan)
    {
        $data = $this->validatePlan($request);
        $data['features'] = array_filter(explode("\n", $request->features_text ?? ''));
        $plan->update($data);
        return redirect()->route('admin.plans.index')->with('success', 'Plan updated.');
    }

    public function destroy(Plan $plan)
    {
        $plan->delete();
        return redirect()->route('admin.plans.index')->with('success', 'Plan deleted.');
    }

    public function toggle(Plan $plan)
    {
        $plan->update(['is_active' => !$plan->is_active]);
        return back()->with('success', 'Plan status toggled.');
    }

    private function validatePlan(Request $request): array
    {
        return $request->validate([
            'name'                   => 'required|string|max:50',
            'slug'                   => 'required|string|max:50',
            'description'            => 'nullable|string',
            'price'                  => 'required|numeric|min:0',
            'currency'               => 'required|string|max:5',
            'interval'               => 'required|in:day,week,month,year',
            'interval_count'         => 'required|integer|min:1',
            'daily_analyses_limit'   => 'required|integer|min:-1',
            'has_advanced_analysis'  => 'nullable|boolean',
            'has_signals'            => 'nullable|boolean',
            'has_trading_journal'    => 'nullable|boolean',
            'has_priority_support'   => 'nullable|boolean',
            'has_ad_free'            => 'nullable|boolean',
            'is_popular'             => 'nullable|boolean',
            'is_active'              => 'nullable|boolean',
            'sort_order'             => 'nullable|integer',
        ]);
    }
}
