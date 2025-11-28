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

    // Crop Management Methods
    public function createCrop()
    {
        $user = Auth::user();
        $farmer = $user->farmer;

        if (!$farmer) {
            return redirect()->route('farmer.profile.create');
        }

        return view('farmer.crops.create', compact('farmer'));
    }

    public function storeCrop(Request $request)
    {
        $user = Auth::user();
        $farmer = $user->farmer;

        if (!$farmer) {
            return redirect()->route('farmer.profile.create');
        }

        $validated = $request->validate([
            'crop_name' => 'required|string|max:255',
            'variety' => 'required|string|max:255',
            'area_planted' => 'required|numeric|min:0|max:999999.99',
            'planting_date' => 'required|date',
            'expected_harvest_date' => 'nullable|date|after:planting_date',
            'season' => 'required|in:wet,dry',
            'status' => 'required|in:planned,planted,growing,harvested,failed',
            'expected_yield' => 'nullable|numeric|min:0|max:999999.99',
            'notes' => 'nullable|string',
        ]);

        $validated['farmer_id'] = $farmer->id;

        \App\Models\Crop::create($validated);

        return redirect()->route('farmer.crops.index')->with('success', 'Crop added successfully!');
    }

    public function editCrop(\App\Models\Crop $crop)
    {
        $user = Auth::user();
        $farmer = $user->farmer;

        if (!$farmer || $crop->farmer_id !== $farmer->id) {
            abort(403, 'Unauthorized access');
        }

        return view('farmer.crops.edit', compact('crop', 'farmer'));
    }

    public function updateCrop(Request $request, \App\Models\Crop $crop)
    {
        $user = Auth::user();
        $farmer = $user->farmer;

        if (!$farmer || $crop->farmer_id !== $farmer->id) {
            abort(403, 'Unauthorized access');
        }

        $validated = $request->validate([
            'crop_name' => 'required|string|max:255',
            'variety' => 'required|string|max:255',
            'area_planted' => 'required|numeric|min:0|max:999999.99',
            'planting_date' => 'required|date',
            'expected_harvest_date' => 'nullable|date|after:planting_date',
            'actual_harvest_date' => 'nullable|date',
            'season' => 'required|in:wet,dry',
            'status' => 'required|in:planned,planted,growing,harvested,failed',
            'expected_yield' => 'nullable|numeric|min:0|max:999999.99',
            'actual_yield' => 'nullable|numeric|min:0|max:999999.99',
            'notes' => 'nullable|string',
        ]);

        $crop->update($validated);

        return redirect()->route('farmer.crops.index')->with('success', 'Crop updated successfully!');
    }

    public function destroyCrop(\App\Models\Crop $crop)
    {
        $user = Auth::user();
        $farmer = $user->farmer;

        if (!$farmer || $crop->farmer_id !== $farmer->id) {
            abort(403, 'Unauthorized access');
        }

        $crop->delete();

        return redirect()->route('farmer.crops.index')->with('success', 'Crop deleted successfully!');
    }

    // Progress Log Management Methods
    public function myProgressLogs()
    {
        $user = Auth::user();
        $farmer = $user->farmer;

        if (!$farmer) {
            return redirect()->route('farmer.profile.create');
        }

        $progressLogs = \App\Models\ProgressLog::whereHas('crop', function($query) use ($farmer) {
            $query->where('farmer_id', $farmer->id);
        })->with('crop')->latest('log_date')->paginate(15);

        return view('farmer.progress-logs.index', compact('progressLogs', 'farmer'));
    }

    public function createProgressLog()
    {
        $user = Auth::user();
        $farmer = $user->farmer;

        if (!$farmer) {
            return redirect()->route('farmer.profile.create');
        }

        $crops = $farmer->crops()->whereIn('status', ['planted', 'growing'])->get();

        return view('farmer.progress-logs.create', compact('farmer', 'crops'));
    }

    public function storeProgressLog(Request $request)
    {
        $user = Auth::user();
        $farmer = $user->farmer;

        if (!$farmer) {
            return redirect()->route('farmer.profile.create');
        }

        $validated = $request->validate([
            'crop_id' => 'required|exists:crops,id',
            'log_date' => 'required|date',
            'activity_type' => 'required|string',
            'description' => 'required|string',
            'cost' => 'nullable|numeric|min:0|max:999999.99',
            'weather_condition' => 'nullable|string',
            'growth_stage' => 'required|integer|min:1|max:10',
            'observations' => 'nullable|string',
        ]);

        // Verify the crop belongs to this farmer
        $crop = \App\Models\Crop::findOrFail($validated['crop_id']);
        if ($crop->farmer_id !== $farmer->id) {
            abort(403, 'Unauthorized access');
        }

        \App\Models\ProgressLog::create($validated);

        return redirect()->route('farmer.progress-logs.index')->with('success', 'Progress log added successfully!');
    }

    public function editProgressLog(\App\Models\ProgressLog $progressLog)
    {
        $user = Auth::user();
        $farmer = $user->farmer;

        if (!$farmer || $progressLog->crop->farmer_id !== $farmer->id) {
            abort(403, 'Unauthorized access');
        }

        $crops = $farmer->crops()->whereIn('status', ['planted', 'growing'])->get();

        return view('farmer.progress-logs.edit', compact('progressLog', 'farmer', 'crops'));
    }

    public function updateProgressLog(Request $request, \App\Models\ProgressLog $progressLog)
    {
        $user = Auth::user();
        $farmer = $user->farmer;

        if (!$farmer || $progressLog->crop->farmer_id !== $farmer->id) {
            abort(403, 'Unauthorized access');
        }

        $validated = $request->validate([
            'crop_id' => 'required|exists:crops,id',
            'log_date' => 'required|date',
            'activity_type' => 'required|string',
            'description' => 'required|string',
            'cost' => 'nullable|numeric|min:0|max:999999.99',
            'weather_condition' => 'nullable|string',
            'growth_stage' => 'required|integer|min:1|max:10',
            'observations' => 'nullable|string',
        ]);

        // Verify the crop belongs to this farmer
        $crop = \App\Models\Crop::findOrFail($validated['crop_id']);
        if ($crop->farmer_id !== $farmer->id) {
            abort(403, 'Unauthorized access');
        }

        $progressLog->update($validated);

        return redirect()->route('farmer.progress-logs.index')->with('success', 'Progress log updated successfully!');
    }

    public function destroyProgressLog(\App\Models\ProgressLog $progressLog)
    {
        $user = Auth::user();
        $farmer = $user->farmer;

        if (!$farmer || $progressLog->crop->farmer_id !== $farmer->id) {
            abort(403, 'Unauthorized access');
        }

        $progressLog->delete();

        return redirect()->route('farmer.progress-logs.index')->with('success', 'Progress log deleted successfully!');
    }
}
