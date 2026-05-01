<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AppointmentController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->string('status')->toString();

        $appointments = Appointment::with(['patient', 'doctor'])
            ->when($status, fn ($query) => $query->where('status', $status))
            ->latest('scheduled_at')
            ->paginate(10)
            ->withQueryString();

        return view('appointments.index', compact('appointments', 'status'));
    }

    public function create(): View
    {
        return view('appointments.create', [
            'appointment' => new Appointment(),
            'patients' => Patient::orderBy('first_name')->get(),
            'doctors' => Doctor::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['appointment_number'] = $this->nextAppointmentNumber();

        Appointment::create($data);

        return redirect()->route('appointments.index')->with('status', 'Appointment booked successfully.');
    }

    public function edit(Appointment $appointment): View
    {
        return view('appointments.edit', [
            'appointment' => $appointment,
            'patients' => Patient::orderBy('first_name')->get(),
            'doctors' => Doctor::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Appointment $appointment): RedirectResponse
    {
        $appointment->update($this->validated($request));

        return redirect()->route('appointments.index')->with('status', 'Appointment updated successfully.');
    }

    public function destroy(Appointment $appointment): RedirectResponse
    {
        $appointment->delete();

        return redirect()->route('appointments.index')->with('status', 'Appointment deleted successfully.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'patient_id' => ['required', 'exists:patients,id'],
            'doctor_id' => ['required', 'exists:doctors,id'],
            'scheduled_at' => ['required', 'date'],
            'reason' => ['required', 'string', 'max:255'],
            'status' => ['required', 'in:scheduled,completed,cancelled,no_show'],
            'notes' => ['nullable', 'string'],
        ]);
    }

    private function nextAppointmentNumber(): string
    {
        $next = Appointment::count() + 1;

        return 'AP-'.str_pad((string) $next, 5, '0', STR_PAD_LEFT);
    }
}
