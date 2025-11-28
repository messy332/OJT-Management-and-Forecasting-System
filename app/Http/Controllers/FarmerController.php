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
        $q = request('q');
        $gender = request('gender');
        $ageRange = request('age_range');
        $farmSizeRange = request('farm_size_range');

        $farmers = Farmer::with(['crops', 'activeCrops'])
            ->withCount(['crops', 'activeCrops'])
            ->when($q, function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('name', 'like', "%$q%")
                        ->orWhere('email', 'like', "%$q%")
                        ->orWhere('phone', 'like', "%$q%")
                        ->orWhere('address', 'like', "%$q%")
                        ->orWhere('farm_type', 'like', "%$q%");
                });
            })
            ->when($gender, function ($query) use ($gender) {
                $query->where('gender', $gender);
            })
            ->when($ageRange, function ($query) use ($ageRange) {
                switch ($ageRange) {
                    case '18-30':
                        $query->whereBetween('age', [18, 30]);
                        break;
                    case '31-45':
                        $query->whereBetween('age', [31, 45]);
                        break;
                    case '46-60':
                        $query->whereBetween('age', [46, 60]);
                        break;
                    case '60+':
                        $query->where('age', '>=', 60);
                        break;
                }
            })
            ->when($farmSizeRange, function ($query) use ($farmSizeRange) {
                switch ($farmSizeRange) {
                    case '0-1':
                        $query->whereBetween('farm_size', [0, 1]);
                        break;
                    case '1-3':
                        $query->whereBetween('farm_size', [1, 3]);
                        break;
                    case '3-5':
                        $query->whereBetween('farm_size', [3, 5]);
                        break;
                    case '5+':
                        $query->where('farm_size', '>=', 5);
                        break;
                }
            })
            ->orderBy('name')
            ->paginate(10)
            ->appends([
                'q' => $q,
                'gender' => $gender,
                'age_range' => $ageRange,
                'farm_size_range' => $farmSizeRange
            ]);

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
        // Run validation outside try/catch so field errors are shown properly
        $validated = $request->validate([
                // Name: capitalized words separated by single spaces, letters only
                'name' => [
                    'required','string','max:255',
                    'regex:/^[A-Z][a-zA-Z]+(?: [A-Z][a-zA-Z]+)*$/'
                ],
                'email' => 'required|email|unique:farmers,email|max:255',
                // Phone: digits only, 10-15 length
                'phone' => 'nullable|string|regex:/^\d{10,15}$/',
                'address' => 'nullable|string|max:500',
                'birthdate' => 'required|date|before:today|after:1900-01-01',
                'age' => 'required|integer|min:18|max:100',
                'gender' => 'required|in:male,female',
                // Farm size: numeric, 0.01-10000, up to 2 decimals
                'farm_size' => 'nullable|numeric|min:0.01|max:10000|regex:/^\d{1,6}(\.\d{1,2})?$/',
                'farm_type' => 'nullable|in:crop,livestock,mixed',
            ], [
                'name.required' => 'Farmer name is required.',
                'name.regex' => 'Name must have capitalized words, letters only, separated by single spaces (e.g., "Juan Dela Cruz").',
                'email.required' => 'Email address is required.',
                'email.unique' => 'This email is already registered.',
                'birthdate.required' => 'Birth date is required.',
                'birthdate.before' => 'Birth date must be in the past.',
                'birthdate.after' => 'Birth date must be after 1900.',
                'age.min' => 'Farmer must be at least 18 years old.',
                'age.max' => 'Age cannot exceed 100 years.',
                'phone.regex' => 'Phone must be digits only (10-15 digits).',
                'farm_size.min' => 'Farm size must be at least 0.01 hectares.',
                'farm_size.max' => 'Farm size cannot exceed 10,000 hectares.',
                'farm_size.regex' => 'Farm size must be a number with up to 2 decimal places.',
            ]);

        try {
            // Normalize optional fields
            $validated['phone'] = $validated['phone'] ?? null;
            $validated['address'] = $validated['address'] ?? null;
            $validated['farm_type'] = $validated['farm_type'] ?? null;

            // Validate age matches birthdate using Carbon age calculation
            $calculatedAge = \Carbon\Carbon::parse($validated['birthdate'])->age;
            if ((int)$validated['age'] !== (int)$calculatedAge) {
                return back()->withErrors(['age' => 'Age does not match the birth date.'])->withInput();
            }
            // Align saved age to calculated age
            $validated['age'] = $calculatedAge;

            // Ensure default status
            $validated['status'] = 'active';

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
        // Run validation outside try/catch so field errors are shown properly
        $validated = $request->validate([
                'name' => [
                    'required','string','max:255',
                    'regex:/^[A-Z][a-zA-Z]+(?: [A-Z][a-zA-Z]+)*$/'
                ],
                'email' => 'required|email|unique:farmers,email,' . $farmer->id . '|max:255',
                'phone' => 'nullable|string|regex:/^\d{10,15}$/',
                'address' => 'nullable|string|max:500',
                'birthdate' => 'required|date|before:today|after:1900-01-01',
                'age' => 'required|integer|min:18|max:100',
                'gender' => 'required|in:male,female',
                'farm_size' => 'nullable|numeric|min:0.01|max:10000|regex:/^\d{1,6}(\.\d{1,2})?$/',
                'farm_type' => 'nullable|in:crop,livestock,mixed',
                'status' => 'required|in:active,inactive',
            ], [
                'name.required' => 'Farmer name is required.',
                'name.regex' => 'Name must have capitalized words, letters only, separated by single spaces (e.g., "Juan Dela Cruz").',
                'email.required' => 'Email address is required.',
                'email.unique' => 'This email is already registered.',
                'birthdate.required' => 'Birth date is required.',
                'birthdate.before' => 'Birth date must be in the past.',
                'birthdate.after' => 'Birth date must be after 1900.',
                'age.min' => 'Farmer must be at least 18 years old.',
                'age.max' => 'Age cannot exceed 100 years.',
                'phone.regex' => 'Phone must be digits only (10-15 digits).',
                'farm_size.min' => 'Farm size must be at least 0.01 hectares.',
                'farm_size.max' => 'Farm size cannot exceed 10,000 hectares.',
                'farm_size.regex' => 'Farm size must be a number with up to 2 decimal places.',
            ]);

        try {
            // Validate age matches birthdate using Carbon age calculation
            $calculatedAge = \Carbon\Carbon::parse($validated['birthdate'])->age;
            if ((int)$validated['age'] !== (int)$calculatedAge) {
                return back()->withErrors(['age' => 'Age does not match the birth date.'])->withInput();
            }
            // Align saved age to calculated age
            $validated['age'] = $calculatedAge;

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