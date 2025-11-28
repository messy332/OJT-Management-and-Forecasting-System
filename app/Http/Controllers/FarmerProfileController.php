<?php

namespace App\Http\Controllers;

use App\Models\Farmer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FarmerProfileController extends Controller
{
    public function show()
    {
        $user = Auth::user();
        $farmer = $user->farmer;

        if (!$farmer) {
            return redirect()->route('farmer.profile.create');
        }

        // Get all crops with their latest progress log
        $crops = $farmer->crops()->with(['progressLogs' => function($query) {
            $query->orderBy('log_date', 'desc');
        }, 'latestProgressLog'])->latest()->get();

        // Recent activities (last 10 progress logs)
        $recentActivities = \App\Models\ProgressLog::whereHas('crop', function($query) use ($farmer) {
            $query->where('farmer_id', $farmer->id);
        })->with('crop')->orderBy('log_date', 'desc')->limit(10)->get();

        // Farm status data - growth stages over time (last 6 months)
        $farmStatusData = \App\Models\ProgressLog::whereHas('crop', function($query) use ($farmer) {
            $query->where('farmer_id', $farmer->id);
        })
        ->where('log_date', '>=', now()->subMonths(6))
        ->orderBy('log_date')
        ->get()
        ->groupBy(function($log) {
            return $log->log_date->format('Y-m');
        })
        ->map(function($logs) {
            return round($logs->avg('growth_stage'), 1);
        });

        // Activity types by growth rate (1-10)
        $activityByGrowth = \App\Models\ProgressLog::whereHas('crop', function($query) use ($farmer) {
            $query->where('farmer_id', $farmer->id);
        })
        ->selectRaw('activity_type, ROUND(AVG(growth_stage), 1) as avg_growth')
        ->groupBy('activity_type')
        ->get()
        ->mapWithKeys(function($item) {
            $activityTypes = \App\Models\ProgressLog::getActivityTypes();
            return [$activityTypes[$item->activity_type] ?? $item->activity_type => $item->avg_growth];
        });

        // Farm statistics
        $stats = [
            'total_crops' => $crops->count(),
            'active_crops' => $crops->whereIn('status', ['planted', 'growing'])->count(),
            'total_area' => $crops->sum('area_planted'),
            'total_yield' => $crops->sum('actual_yield'),
            'avg_growth_stage' => $farmer->average_growth_stage,
        ];
        
        return view('farmer.profile.show', compact('farmer', 'crops', 'recentActivities', 'farmStatusData', 'activityByGrowth', 'stats'));
    }

    public function create()
    {
        $user = Auth::user();
        
        if ($user->farmer) {
            return redirect()->route('farmer.profile.show');
        }

        return view('farmer.profile.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:500',
            'birthdate' => 'required|date|before:today',
            'gender' => 'required|in:male,female,other',
            'farm_size' => 'nullable|numeric|min:0|max:999999.99',
            'farm_type' => 'nullable|string|max:255',
        ]);

        $birthdate = new \DateTime($validated['birthdate']);
        $today = new \DateTime();
        $age = $today->diff($birthdate)->y;

        $farmer = Farmer::create([
            'user_id' => Auth::id(),
            'name' => $validated['name'],
            'email' => Auth::user()->email,
            'phone' => $validated['phone'],
            'address' => $validated['address'],
            'birthdate' => $validated['birthdate'],
            'age' => $age,
            'gender' => $validated['gender'],
            'farm_size' => $validated['farm_size'] ?? null,
            'farm_type' => $validated['farm_type'] ?? null,
            'status' => 'active',
        ]);

        return redirect()->route('farmer.profile.show')->with('success', 'Profile created successfully!');
    }

    public function edit()
    {
        $user = Auth::user();
        $farmer = $user->farmer;

        if (!$farmer) {
            return redirect()->route('farmer.profile.create');
        }

        return view('farmer.profile.edit', compact('farmer'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();
        $farmer = $user->farmer;

        if (!$farmer) {
            return redirect()->route('farmer.profile.create');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:500',
            'birthdate' => 'required|date|before:today',
            'gender' => 'required|in:male,female,other',
            'farm_size' => 'nullable|numeric|min:0|max:999999.99',
            'farm_type' => 'nullable|string|max:255',
        ]);

        $birthdate = new \DateTime($validated['birthdate']);
        $today = new \DateTime();
        $age = $today->diff($birthdate)->y;

        $farmer->update([
            'name' => $validated['name'],
            'phone' => $validated['phone'],
            'address' => $validated['address'],
            'birthdate' => $validated['birthdate'],
            'age' => $age,
            'gender' => $validated['gender'],
            'farm_size' => $validated['farm_size'] ?? null,
            'farm_type' => $validated['farm_type'] ?? null,
        ]);

        return redirect()->route('farmer.profile.show')->with('success', 'Profile updated successfully!');
    }

    public function myCrops()
    {
        $user = Auth::user();
        $farmer = $user->farmer;

        if (!$farmer) {
            return redirect()->route('farmer.profile.create');
        }

        $crops = $farmer->crops()->with('progressLogs')->latest()->paginate(10);
        
        return view('farmer.crops.index', compact('crops', 'farmer'));
    }

    public function destroy()
    {
        $user = Auth::user();
        $farmer = $user->farmer;

        if ($farmer) {
            // Delete all related data (crops and progress logs will be deleted via cascade)
            $farmer->delete();
        }

        // Delete the user account
        $user->delete();

        // Logout the user
        Auth::logout();

        return redirect('/')->with('success', 'Your account has been deleted successfully.');
    }
}
