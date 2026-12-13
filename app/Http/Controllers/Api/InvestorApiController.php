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
    private function formatUser(User $user, ?InvestmentPlan $latestPlan = null): array
    {
        $totalInvested = $latestPlan
            ? (float) $latestPlan->total_capital_eur
            : (float) ($user->total_invested ?? 45000);

        $expectedReturn = 11.4;
        if ($latestPlan && $latestPlan->allocations->count() > 0) {
            $categories = InvestmentCategory::pluck('historical_return_pct', 'id');
            $weighted = 0;
            foreach ($latestPlan->allocations as $alloc) {
                $yield = (float) ($categories[$alloc->category_id] ?? 0);
                $weighted += ($yield * (float) $alloc->percentage) / 100;
            }
            if ($weighted > 0) {
                $expectedReturn = round($weighted, 1);
            }
        }

        return [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'investor_code' => $user->investor_code ?? 'REM-2026-' . str_pad((string) $user->id, 3, '0', STR_PAD_LEFT),
            'total_invested' => $totalInvested,
            'expected_annual_return' => $expectedReturn,
            'is_public_profile' => isset($user->is_anonymous) ? !$user->is_anonymous : (bool) ($user->is_public_profile ?? true),
        ];
    }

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
        $latestPlan = InvestmentPlan::where('user_id', $user->id)->with('allocations')->latest()->first();

        return response()->json([
            'token' => $token,
            'user' => $this->formatUser($user, $latestPlan),
        ]);
    }

    public function dashboard(Request $request)
    {
        $plans = InvestmentPlan::where('user_id', $request->user()->id)
            ->with('allocations')
            ->latest()
            ->get();

        $latestPlan = $plans->first();

        $palette = ['#10B981', '#3B82F6', '#F59E0B', '#8B5CF6', '#EC4899', '#14B8A6'];

        $categories = InvestmentCategory::where('is_active', true)->get()->values()->map(function ($cat, $idx) use ($palette) {
            $yield = (float) ($cat->historical_return_pct ?? 0);
            $risk = $yield >= 15 ? 'Висок' : ($yield >= 11 ? 'Среден' : 'Низок');

            return [
                'id' => $cat->id,
                'name' => $cat->name_mk ?: $cat->name_en,
                'slug' => $cat->slug,
                'color' => $palette[$idx % count($palette)],
                'expected_yield' => $yield,
                'risk_level' => $risk,
            ];
        });

        $projects = Project::with('category')->get()->map(function ($proj) {
            $statusMap = [
                'active' => 'Активен',
                'in_progress' => 'Во изградба',
                'completed' => 'Завршен',
            ];

            return [
                'id' => $proj->id,
                'title' => $proj->title_mk ?: $proj->title_en,
                'location' => $proj->location,
                'category_name' => $proj->category ? ($proj->category->name_mk ?: $proj->category->name_en) : 'Недвижности',
                'target_amount' => (float) ($proj->target_value_eur ?? 0),
                'raised_amount' => (float) ($proj->invested_amount_eur ?? 0),
                'expected_roi' => (float) ($proj->target_return_pct ?? 0),
                'duration_months' => 18,
                'status' => $statusMap[$proj->status] ?? $proj->status,
                'progress_pct' => (int) ($proj->progress_pct ?? 0),
            ];
        });

        return response()->json([
            'user' => $this->formatUser($request->user(), $latestPlan),
            'categories' => $categories,
            'projects' => $projects,
            'plans' => $plans,
            'allocations' => $latestPlan ? $latestPlan->allocations : [],
        ]);
    }

    public function savePlan(Request $request)
    {
        $totalCapital = (float) $request->input('total_capital_eur', 45000);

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

    public function updatePreferences(Request $request)
    {
        $user = $request->user();
        $isPublic = (bool) $request->input('is_public_profile', true);

        if (array_key_exists('is_anonymous', $user->getAttributes())) {
            $user->is_anonymous = !$isPublic;
        }
        if (array_key_exists('is_public_profile', $user->getAttributes())) {
            $user->is_public_profile = $isPublic;
        }
        $user->save();

        return response()->json(['user' => $this->formatUser($user)]);
    }
}