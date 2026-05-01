<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PatientController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->toString();

        $patients = Patient::query()
            ->when($search, function ($query) use ($search) {
                $query->where('patient_number', 'like', "%{$search}%")
                    ->orWhere('first_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('patients.index', compact('patients', 'search'));
    }

    public function create(): View
    {
        return view('patients.create', ['patient' => new Patient()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['patient_number'] = $data['patient_number'] ?: $this->nextPatientNumber();

        Patient::create($data);

        return redirect()->route('patients.index')->with('status', 'Patient created successfully.');
    }

    public function edit(Patient $patient): View
    {
        return view('patients.edit', compact('patient'));
    }

    public function update(Request $request, Patient $patient): RedirectResponse
    {
        $data = $this->validated($request, $patient->id);
        $data['patient_number'] = $data['patient_number'] ?: $patient->patient_number;

        $patient->update($data);

        return redirect()->route('patients.index')->with('status', 'Patient updated successfully.');
    }

    public function destroy(Patient $patient): RedirectResponse
    {
        $patient->delete();

        return redirect()->route('patients.index')->with('status', 'Patient deleted successfully.');
    }

    private function validated(Request $request, ?int $patientId = null): array
    {
        return $request->validate([
            'patient_number' => ['nullable', 'string', 'max:30', Rule::unique('patients', 'patient_number')->ignore($patientId)],
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'date_of_birth' => ['nullable', 'date'],
            'gender' => ['nullable', 'in:male,female,other'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string'],
            'blood_type' => ['nullable', 'string', 'max:10'],
            'emergency_contact_name' => ['nullable', 'string', 'max:255'],
            'emergency_contact_phone' => ['nullable', 'string', 'max:30'],
            'notes' => ['nullable', 'string'],
        ]);
    }

    private function nextPatientNumber(): string
    {
        $next = Patient::count() + 1;

        return 'PT-'.str_pad((string) $next, 4, '0', STR_PAD_LEFT);
    }
}
