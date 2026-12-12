<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\InvestmentCategory;
use App\Models\InvestmentPlan;
use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class InvestorApiController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'Неточна е-пошта или лозинка'], 401);
        }

        $token = $user->createToken('mobile-app')->plainTextToken;

        return response()->json([
            'token' => $token,
            'user' => $user,
        ]);
    }

    public function dashboard(Request $request)
    {
        $plans = InvestmentPlan::where('user_id', $request->user()->id)
            ->with('allocations')
            ->latest()
            ->get();

        $latestPlan = $plans->first();

        return response()->json([
            'user' => $request->user(),
            'categories' => InvestmentCategory::all(),
            'projects' => Project::all(),
            'plans' => $plans,
            'allocations' => $latestPlan ? $latestPlan->allocations : [],
        ]);
    }

    public function savePlan(Request $request)
    {
        $totalCapital = (float) $request->input('total_capital_eur', 10000);

        $plan = InvestmentPlan::create([
            'user_id' => $request->user()->id,
            'total_capital_eur' => $totalCapital,
            'status' => 'submitted',
            'submitted_at' => now(),
        ]);

        if ($request->has('allocations')) {
            foreach ($request->allocations as $alloc) {
                $percentage = (float) $alloc['percentage'];
                $plan->allocations()->create([
                    'category_id' => $alloc['category_id'],
                    'percentage' => $percentage,
                    'allocated_amount_eur' => round(($totalCapital * $percentage) / 100, 2),
                ]);
            }
        }

        return response()->json(['plan' => $plan->load('allocations')], 201);
    }
}