<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DoctorController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->toString();

        $doctors = Doctor::query()
            ->when($search, function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('doctor_code', 'like', "%{$search}%")
                    ->orWhere('specialty', 'like', "%{$search}%")
                    ->orWhere('department', 'like', "%{$search}%");
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('doctors.index', compact('doctors', 'search'));
    }

    public function create(): View
    {
        return view('doctors.create', ['doctor' => new Doctor()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['doctor_code'] = $data['doctor_code'] ?: $this->nextDoctorCode();

        Doctor::create($data);

        return redirect()->route('doctors.index')->with('status', 'Doctor created successfully.');
    }

    public function edit(Doctor $doctor): View
    {
        return view('doctors.edit', compact('doctor'));
    }

    public function update(Request $request, Doctor $doctor): RedirectResponse
    {
        $data = $this->validated($request, $doctor->id);
        $data['doctor_code'] = $data['doctor_code'] ?: $doctor->doctor_code;

        $doctor->update($data);

        return redirect()->route('doctors.index')->with('status', 'Doctor updated successfully.');
    }

    public function destroy(Doctor $doctor): RedirectResponse
    {
        $doctor->delete();

        return redirect()->route('doctors.index')->with('status', 'Doctor deleted successfully.');
    }

    private function validated(Request $request, ?int $doctorId = null): array
    {
        return $request->validate([
            'doctor_code' => ['nullable', 'string', 'max:30', Rule::unique('doctors', 'doctor_code')->ignore($doctorId)],
            'name' => ['required', 'string', 'max:255'],
            'specialty' => ['required', 'string', 'max:255'],
            'department' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'consultation_fee' => ['nullable', 'numeric', 'min:0'],
            'availability_notes' => ['nullable', 'string'],
        ]);
    }

    private function nextDoctorCode(): string
    {
        $next = Doctor::count() + 1;

        return 'DR-'.str_pad((string) $next, 3, '0', STR_PAD_LEFT);
    }
}
