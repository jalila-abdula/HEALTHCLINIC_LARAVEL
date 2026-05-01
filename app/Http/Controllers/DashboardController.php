<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Consultation;
use App\Models\Doctor;
use App\Models\Invoice;
use App\Models\Patient;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $stats = [
            'patients' => Patient::count(),
            'doctors' => Doctor::count(),
            'appointments_today' => Appointment::whereDate('scheduled_at', today())->count(),
            'pending_invoices' => Invoice::where('payment_status', 'pending')->count(),
        ];

        $upcomingAppointments = Appointment::with(['patient', 'doctor'])
            ->orderBy('scheduled_at')
            ->take(5)
            ->get();

        $recentConsultations = Consultation::with(['patient', 'doctor'])
            ->latest('consultation_date')
            ->take(5)
            ->get();

        $recentInvoices = Invoice::with('consultation.patient')
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact('stats', 'upcomingAppointments', 'recentConsultations', 'recentInvoices'));
    }
}
