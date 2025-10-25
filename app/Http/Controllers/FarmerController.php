<?php

namespace App\Http\Controllers;

use App\Models\Farmer;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class FarmerController extends Controller
{
    public function index(): View
    {
        $farmers = Farmer::with(['crops', 'activeCrops'])
            ->withCount(['crops', 'activeCrops'])
            ->paginate(10);

        return view('farmers.index', compact('farmers'));
    }

    public function show(Farmer $farmer): View
    {
        $farmer->load(['crops.progressLogs', 'crops.latestProgressLog']);
        
        return view('farmers.show', compact('farmer'));
    }

    public function create(): View
    {
        return view('farmers.create');
    }

    public function store(Request $request): RedirectResponse
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255|regex:/^[a-zA-Z\s]+$/',
                'email' => 'required|email|unique:farmers,email|max:255',
                'phone' => 'nullable|string|max:20|regex:/^[\+]?[0-9\-\(\)\s]+$/',
                'address' => 'nullable|string|max:500',
                'birthdate' => 'required|date|before:today|after:1900-01-01',
                'age' => 'required|integer|min:18|max:100',
                'gender' => 'required|in:male,female',
                'farm_size' => 'nullable|numeric|min:0.01|max:10000',
                'farm_type' => 'nullable|in:crop,livestock,mixed',
            ], [
                'name.required' => 'Farmer name is required.',
                'name.regex' => 'Farmer name should only contain letters and spaces.',
                'email.required' => 'Email address is required.',
                'email.unique' => 'This email is already registered.',
                'birthdate.required' => 'Birth date is required.',
                'birthdate.before' => 'Birth date must be in the past.',
                'birthdate.after' => 'Birth date must be after 1900.',
                'age.min' => 'Farmer must be at least 18 years old.',
                'age.max' => 'Age cannot exceed 100 years.',
                'phone.regex' => 'Please enter a valid phone number.',
                'farm_size.min' => 'Farm size must be at least 0.01 hectares.',
                'farm_size.max' => 'Farm size cannot exceed 10,000 hectares.',
            ]);

            // Validate age matches birthdate
            $calculatedAge = now()->diffInYears($validated['birthdate']);
            if (abs($calculatedAge - $validated['age']) > 1) {
                return back()->withErrors(['age' => 'Age does not match the birth date.'])->withInput();
            }

            Farmer::create($validated);

            return redirect()->route('farmers.index')
                ->with('success', 'Farmer registered successfully!');

        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'An error occurred while saving the farmer. Please try again.'])->withInput();
        }
    }

    public function edit(Farmer $farmer): View
    {
        return view('farmers.edit', compact('farmer'));
    }

    public function update(Request $request, Farmer $farmer): RedirectResponse
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255|regex:/^[a-zA-Z\s]+$/',
                'email' => 'required|email|unique:farmers,email,' . $farmer->id . '|max:255',
                'phone' => 'nullable|string|max:20|regex:/^[\+]?[0-9\-\(\)\s]+$/',
                'address' => 'nullable|string|max:500',
                'birthdate' => 'required|date|before:today|after:1900-01-01',
                'age' => 'required|integer|min:18|max:100',
                'gender' => 'required|in:male,female',
                'farm_size' => 'nullable|numeric|min:0.01|max:10000',
                'farm_type' => 'nullable|in:crop,livestock,mixed',
                'status' => 'required|in:active,inactive',
            ], [
                'name.required' => 'Farmer name is required.',
                'name.regex' => 'Farmer name should only contain letters and spaces.',
                'email.required' => 'Email address is required.',
                'email.unique' => 'This email is already registered.',
                'birthdate.required' => 'Birth date is required.',
                'birthdate.before' => 'Birth date must be in the past.',
                'birthdate.after' => 'Birth date must be after 1900.',
                'age.min' => 'Farmer must be at least 18 years old.',
                'age.max' => 'Age cannot exceed 100 years.',
                'phone.regex' => 'Please enter a valid phone number.',
                'farm_size.min' => 'Farm size must be at least 0.01 hectares.',
                'farm_size.max' => 'Farm size cannot exceed 10,000 hectares.',
            ]);

            // Validate age matches birthdate
            $calculatedAge = now()->diffInYears($validated['birthdate']);
            if (abs($calculatedAge - $validated['age']) > 1) {
                return back()->withErrors(['age' => 'Age does not match the birth date.'])->withInput();
            }

            $farmer->update($validated);

            return redirect()->route('farmers.show', $farmer)
                ->with('success', 'Farmer updated successfully!');

        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'An error occurred while updating the farmer. Please try again.'])->withInput();
        }
    }

    public function destroy(Farmer $farmer): RedirectResponse
    {
        try {
            // Check if farmer has active crops
            $activeCropsCount = $farmer->crops()->whereIn('status', ['planted', 'growing'])->count();
            
            if ($activeCropsCount > 0) {
                return redirect()->route('farmers.index')
                    ->with('error', 'Cannot delete farmer with active crops. Please harvest or remove crops first.');
            }

            $farmerName = $farmer->name;
            $farmer->delete();

            return redirect()->route('farmers.index')
                ->with('success', "Farmer '{$farmerName}' deleted successfully!");

        } catch (\Exception $e) {
            return redirect()->route('farmers.index')
                ->with('error', 'An error occurred while deleting the farmer. Please try again.');
        }
    }
}