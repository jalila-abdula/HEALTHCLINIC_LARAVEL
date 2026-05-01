<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Consultation;
use App\Models\Doctor;
use App\Models\Invoice;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@healthclinic.test'],
            [
                'name' => 'Clinic Admin',
                'password' => 'password',
                'email_verified_at' => now(),
            ]
        );

        $doctor = Doctor::updateOrCreate(
            ['doctor_code' => 'DR-001'],
            [
                'name' => 'Dr. Sofia Ramos',
                'specialty' => 'Family Medicine',
                'department' => 'Outpatient',
                'phone' => '0917-555-1200',
                'email' => 'sofia.ramos@healthclinic.test',
                'consultation_fee' => 800,
                'availability_notes' => 'Mon to Fri, 8:00 AM to 4:00 PM',
            ]
        );

        $patient = Patient::updateOrCreate(
            ['patient_number' => 'PT-0001'],
            [
                'first_name' => 'Miguel',
                'last_name' => 'Santos',
                'date_of_birth' => '1994-08-14',
                'gender' => 'male',
                'phone' => '0917-555-1300',
                'email' => 'miguel.santos@example.com',
                'address' => 'Quezon City, Metro Manila',
                'blood_type' => 'O+',
                'emergency_contact_name' => 'Ana Santos',
                'emergency_contact_phone' => '0917-555-1313',
                'notes' => 'History of seasonal allergies.',
            ]
        );

        $appointment = Appointment::updateOrCreate(
            ['appointment_number' => 'AP-00001'],
            [
                'patient_id' => $patient->id,
                'doctor_id' => $doctor->id,
                'scheduled_at' => now()->addDay()->setTime(10, 0),
                'reason' => 'Routine wellness check',
                'status' => 'scheduled',
                'notes' => 'First visit this quarter.',
            ]
        );

        $consultation = Consultation::updateOrCreate(
            ['appointment_id' => $appointment->id],
            [
                'patient_id' => $patient->id,
                'doctor_id' => $doctor->id,
                'consultation_date' => now()->toDateString(),
                'chief_complaint' => 'Mild cough and fatigue for the last three days.',
                'diagnosis' => 'Upper respiratory tract irritation',
                'prescription' => 'Hydration, rest, and paracetamol if needed.',
                'follow_up_date' => now()->addWeek()->toDateString(),
                'notes' => 'Monitor symptoms and return if fever develops.',
            ]
        );

        Invoice::updateOrCreate(
            ['invoice_number' => 'INV-00001'],
            [
                'consultation_id' => $consultation->id,
                'amount' => 800,
                'payment_status' => 'pending',
                'payment_method' => 'Cash',
                'notes' => 'Awaiting payment at cashier.',
            ]
        );
    }
}
