<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Consultation;
use App\Models\Doctor;
use App\Models\Patient;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ConsultationController extends Controller
{
    public function index(): View
    {
        $consultations = Consultation::with(['patient', 'doctor', 'appointment'])
            ->latest('consultation_date')
            ->paginate(10);

        return view('consultations.index', compact('consultations'));
    }

    public function create(): View
    {
        return view('consultations.create', [
            'consultation' => new Consultation(),
            'appointments' => Appointment::with(['patient', 'doctor'])->orderByDesc('scheduled_at')->get(),
            'patients' => Patient::orderBy('first_name')->get(),
            'doctors' => Doctor::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Consultation::create($this->validated($request));

        return redirect()->route('consultations.index')->with('status', 'Consultation saved successfully.');
    }

    public function edit(Consultation $consultation): View
    {
        return view('consultations.edit', [
            'consultation' => $consultation,
            'appointments' => Appointment::with(['patient', 'doctor'])->orderByDesc('scheduled_at')->get(),
            'patients' => Patient::orderBy('first_name')->get(),
            'doctors' => Doctor::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Consultation $consultation): RedirectResponse
    {
        $consultation->update($this->validated($request));

        return redirect()->route('consultations.index')->with('status', 'Consultation updated successfully.');
    }

    public function destroy(Consultation $consultation): RedirectResponse
    {
        $consultation->delete();

        return redirect()->route('consultations.index')->with('status', 'Consultation deleted successfully.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'appointment_id' => ['nullable', 'exists:appointments,id'],
            'patient_id' => ['required', 'exists:patients,id'],
            'doctor_id' => ['required', 'exists:doctors,id'],
            'consultation_date' => ['required', 'date'],
            'chief_complaint' => ['required', 'string'],
            'diagnosis' => ['nullable', 'string'],
            'prescription' => ['nullable', 'string'],
            'follow_up_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string'],
        ]);
    }
}
