<?php

namespace App\Http\Controllers;

use App\Models\Crop;
use App\Models\Farmer;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class CropController extends Controller
{
    public function index(): View
    {
        $q = request('q');
        $crops = Crop::with(['farmer', 'latestProgressLog'])
            ->withCount('progressLogs')
            ->when($q, function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('crop_name', 'like', "%$q%")
                        ->orWhere('variety', 'like', "%$q%")
                        ->orWhere('status', 'like', "%$q%")
                        ->orWhere('season', 'like', "%$q%")
                        ->orWhereHas('farmer', function ($q2) use ($q) {
                            $q2->where('name', 'like', "%$q%")
                               ->orWhere('email', 'like', "%$q%");
                        });
                });
            })
            ->orderBy('crop_name')
            ->paginate(15)
            ->appends(['q' => $q]);

        return view('crops.index', compact('crops'));
    }

    public function show(Crop $crop): View
    {
        $crop->load(['farmer', 'progressLogs' => function($query) {
            $query->orderBy('log_date', 'desc');
        }]);

        return view('crops.show', compact('crop'));
    }

    public function create(): View
    {
        $farmers = Farmer::where('status', 'active')->get();
        return view('crops.create', compact('farmers'));
    }

    public function store(Request $request): RedirectResponse
    {
        try {
            $validated = $request->validate([
                'farmer_id' => 'required|exists:farmers,id',
                'crop_name' => 'required|string|max:255|regex:/^[a-zA-Z\s]+$/',
                'variety' => 'nullable|string|max:255',
                'area_planted' => 'required|numeric|min:0.01|max:1000',
                'planting_date' => 'required|date|after_or_equal:today',
                'expected_harvest_date' => 'nullable|date|after:planting_date|before:2030-12-31',
                'season' => 'required|in:wet,dry,year-round',
                'expected_yield' => 'nullable|numeric|min:0|max:100000',
                'notes' => 'nullable|string|max:1000',
            ], [
                'farmer_id.required' => 'Please select a farmer.',
                'farmer_id.exists' => 'Selected farmer does not exist.',
                'crop_name.required' => 'Crop name is required.',
                'crop_name.regex' => 'Crop name should only contain letters and spaces.',
                'area_planted.required' => 'Area planted is required.',
                'area_planted.min' => 'Area planted must be at least 0.01 hectares.',
                'area_planted.max' => 'Area planted cannot exceed 1,000 hectares.',
                'planting_date.required' => 'Planting date is required.',
                'planting_date.after_or_equal' => 'Planting date cannot be in the past.',
                'expected_harvest_date.after' => 'Expected harvest date must be after planting date.',
                'expected_harvest_date.before' => 'Expected harvest date must be before 2030.',
                'expected_yield.max' => 'Expected yield cannot exceed 100,000 kg.',
                'notes.max' => 'Notes cannot exceed 1,000 characters.',
            ]);

            // Check if farmer exists and is active
            $farmer = Farmer::find($validated['farmer_id']);
            if ($farmer->status !== 'active') {
                return back()->withErrors(['farmer_id' => 'Cannot add crops to inactive farmers.'])->withInput();
            }

            // Check if farmer's total crop area doesn't exceed farm size
            if ($farmer->farm_size) {
                $totalCropArea = $farmer->crops()->sum('area_planted') + $validated['area_planted'];
                if ($totalCropArea > $farmer->farm_size) {
                    return back()->withErrors(['area_planted' => 'Total crop area would exceed farmer\'s farm size.'])->withInput();
                }
            }

            // Enforce harvest at least 90 days after planting (if provided)
            if (!empty($validated['expected_harvest_date'])) {
                $p = \Carbon\Carbon::parse($validated['planting_date'])->startOfDay();
                $h = \Carbon\Carbon::parse($validated['expected_harvest_date'])->startOfDay();
                if ($h->lessThanOrEqualTo($p)) {
                    return back()->withErrors(['expected_harvest_date' => 'Expected harvest date must be after the planting date.'])->withInput();
                }
                if ($h->diffInDays($p) < 90) {
                    return back()->withErrors(['expected_harvest_date' => 'Expected harvest date should be at least 90 days after the planting date.'])->withInput();
                }
            }

            $crop = Crop::create($validated);

            return redirect()->route('crops.show', $crop)
                ->with('success', 'Crop registered successfully!');

        } catch (\Illuminate\Database\QueryException $e) {
            $message = $e->getMessage();
            $field = null;
            if (str_contains($message, 'farmer_id')) $field = 'farmer_id';
            elseif (str_contains($message, 'crop_name')) $field = 'crop_name';
            elseif (str_contains($message, 'variety')) $field = 'variety';
            elseif (str_contains($message, 'area_planted')) $field = 'area_planted';
            elseif (str_contains($message, 'planting_date')) $field = 'planting_date';
            elseif (str_contains($message, 'expected_harvest_date')) $field = 'expected_harvest_date';
            elseif (str_contains($message, 'season')) $field = 'season';
            elseif (str_contains($message, 'expected_yield')) $field = 'expected_yield';
            elseif (str_contains($message, 'notes')) $field = 'notes';

            if ($field) {
                return back()->withErrors([$field => 'There was a problem saving this field. Please review and try again.'])->withInput();
            }
            return back()->withErrors(['error' => 'An error occurred while saving the crop. Please try again.'])->withInput();
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'An unexpected error occurred while saving the crop. Please try again.'])->withInput();
        }
    }

    public function edit(Crop $crop): View
    {
        $farmers = Farmer::where('status', 'active')->get();
        return view('crops.edit', compact('crop', 'farmers'));
    }

    public function update(Request $request, Crop $crop): RedirectResponse
    {
        try {
            $validated = $request->validate([
                'farmer_id' => 'required|exists:farmers,id',
                'crop_name' => 'required|string|max:255|regex:/^[a-zA-Z\s]+$/',
                'variety' => 'nullable|string|max:255',
                'area_planted' => 'required|numeric|min:0.01|max:1000',
                'planting_date' => 'required|date|after_or_equal:today',
                'expected_harvest_date' => 'nullable|date|after:planting_date|before:2030-12-31',
                'actual_harvest_date' => 'nullable|date|after_or_equal:planting_date|before_or_equal:today',
                'season' => 'required|in:wet,dry,year-round',
                'status' => 'required|in:planted,growing,harvested,failed',
                'expected_yield' => 'nullable|numeric|min:0|max:100000',
                'actual_yield' => 'nullable|numeric|min:0|max:100000',
                'notes' => 'nullable|string|max:1000',
            ], [
                'farmer_id.required' => 'Please select a farmer.',
                'farmer_id.exists' => 'Selected farmer does not exist.',
                'crop_name.required' => 'Crop name is required.',
                'crop_name.regex' => 'Crop name should only contain letters and spaces.',
                'area_planted.required' => 'Area planted is required.',
                'area_planted.min' => 'Area planted must be at least 0.01 hectares.',
                'area_planted.max' => 'Area planted cannot exceed 1,000 hectares.',
                'planting_date.required' => 'Planting date is required.',
                'planting_date.after_or_equal' => 'Planting date cannot be in the past.',
                'expected_harvest_date.after' => 'Expected harvest date must be after planting date.',
                'actual_harvest_date.after_or_equal' => 'Actual harvest date must be after planting date.',
                'actual_harvest_date.before_or_equal' => 'Actual harvest date cannot be in the future.',
                'expected_yield.max' => 'Expected yield cannot exceed 100,000 kg.',
                'actual_yield.max' => 'Actual yield cannot exceed 100,000 kg.',
                'notes.max' => 'Notes cannot exceed 1,000 characters.',
            ]);

            // Validate status transitions
            if ($validated['status'] === 'harvested' && !$validated['actual_harvest_date']) {
                return back()->withErrors(['actual_harvest_date' => 'Actual harvest date is required when status is harvested.'])->withInput();
            }

            if ($validated['status'] === 'harvested' && !$validated['actual_yield']) {
                return back()->withErrors(['actual_yield' => 'Actual yield is required when status is harvested.'])->withInput();
            }

            // Check if farmer exists and is active
            $farmer = Farmer::find($validated['farmer_id']);
            if ($farmer->status !== 'active') {
                return back()->withErrors(['farmer_id' => 'Cannot assign crops to inactive farmers.'])->withInput();
            }

            // Check farm size constraint (excluding current crop area)
            if ($farmer->farm_size) {
                $otherCropsArea = $farmer->crops()->where('id', '!=', $crop->id)->sum('area_planted');
                $totalCropArea = $otherCropsArea + $validated['area_planted'];
                if ($totalCropArea > $farmer->farm_size) {
                    return back()->withErrors(['area_planted' => 'Total crop area would exceed farmer\'s farm size.'])->withInput();
                }
            }

            // Enforce harvest at least 90 days after planting (if provided)
            if (!empty($validated['expected_harvest_date'])) {
                $p = \Carbon\Carbon::parse($validated['planting_date']);
                $h = \Carbon\Carbon::parse($validated['expected_harvest_date']);
                if ($h->lessThanOrEqualTo($p)) {
                    return back()->withErrors(['expected_harvest_date' => 'Expected harvest date must be after the planting date.'])->withInput();
                }
                if ($h->diffInDays($p) < 90) {
                    return back()->withErrors(['expected_harvest_date' => 'Expected harvest date should be at least 90 days after the planting date.'])->withInput();
                }
            }

            $crop->update($validated);

            return redirect()->route('crops.show', $crop)
                ->with('success', 'Crop updated successfully!');

        } catch (\Illuminate\Database\QueryException $e) {
            $message = $e->getMessage();
            $field = null;
            if (str_contains($message, 'farmer_id')) $field = 'farmer_id';
            elseif (str_contains($message, 'crop_name')) $field = 'crop_name';
            elseif (str_contains($message, 'variety')) $field = 'variety';
            elseif (str_contains($message, 'area_planted')) $field = 'area_planted';
            elseif (str_contains($message, 'planting_date')) $field = 'planting_date';
            elseif (str_contains($message, 'expected_harvest_date')) $field = 'expected_harvest_date';
            elseif (str_contains($message, 'actual_harvest_date')) $field = 'actual_harvest_date';
            elseif (str_contains($message, 'season')) $field = 'season';
            elseif (str_contains($message, 'expected_yield')) $field = 'expected_yield';
            elseif (str_contains($message, 'actual_yield')) $field = 'actual_yield';
            elseif (str_contains($message, 'notes')) $field = 'notes';

            if ($field) {
                return back()->withErrors([$field => 'There was a problem saving this field. Please review and try again.'])->withInput();
            }
            return back()->withErrors(['error' => 'An error occurred while updating the crop. Please try again.'])->withInput();
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'An unexpected error occurred while updating the crop. Please try again.'])->withInput();
        }
    }

    public function destroy(Crop $crop): RedirectResponse
    {
        try {
            // Check if crop has progress logs
            $logsCount = $crop->progressLogs()->count();
            
            if ($logsCount > 0) {
                return redirect()->route('crops.index')
                    ->with('error', 'Cannot delete crop with existing progress logs. Please remove logs first.');
            }

            // Check if crop is currently being harvested
            if ($crop->status === 'harvested' && $crop->actual_yield > 0) {
                return redirect()->route('crops.index')
                    ->with('error', 'Cannot delete harvested crop with recorded yield. This data is important for records.');
            }

            $cropName = $crop->crop_name;
            $crop->delete();

            return redirect()->route('crops.index')
                ->with('success', "Crop '{$cropName}' deleted successfully!");

        } catch (\Exception $e) {
            return redirect()->route('crops.index')
                ->with('error', 'An error occurred while deleting the crop. Please try again.');
        }
    }
}