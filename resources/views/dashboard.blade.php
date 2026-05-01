<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2">
            <p class="text-sm uppercase tracking-[0.3em] text-emerald-700">Overview</p>
            <h2 class="text-3xl font-semibold tracking-tight text-stone-950">Clinic dashboard</h2>
        </div>
    </x-slot>

    <div class="space-y-8">
        <section class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
            <article class="stat-card">
                <p class="text-sm text-stone-500">Registered patients</p>
                <p class="mt-3 text-3xl font-semibold text-stone-950">{{ $stats['patients'] }}</p>
            </article>
            <article class="stat-card">
                <p class="text-sm text-stone-500">Doctors</p>
                <p class="mt-3 text-3xl font-semibold text-stone-950">{{ $stats['doctors'] }}</p>
            </article>
            <article class="stat-card">
                <p class="text-sm text-stone-500">Appointments today</p>
                <p class="mt-3 text-3xl font-semibold text-stone-950">{{ $stats['appointments_today'] }}</p>
            </article>
            <article class="stat-card">
                <p class="text-sm text-stone-500">Pending invoices</p>
                <p class="mt-3 text-3xl font-semibold text-stone-950">{{ $stats['pending_invoices'] }}</p>
            </article>
        </section>

        <section class="grid gap-6 xl:grid-cols-[1.2fr_0.8fr]">
            <div class="panel p-6">
                <div class="mb-5 flex items-center justify-between">
                    <div>
                        <p class="text-sm uppercase tracking-[0.25em] text-stone-400">Schedule</p>
                        <h3 class="mt-2 text-xl font-semibold text-stone-950">Upcoming appointments</h3>
                    </div>
                    <a href="{{ route('appointments.create') }}" class="btn-primary">Book appointment</a>
                </div>

                <div class="space-y-3">
                    @forelse ($upcomingAppointments as $appointment)
                        <article class="rounded-3xl border border-stone-200 p-4">
                            <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
                                <div>
                                    <p class="text-base font-semibold text-stone-950">{{ $appointment->patient->full_name }}</p>
                                    <p class="text-sm text-stone-500">{{ $appointment->doctor->name }} · {{ $appointment->doctor->specialty }}</p>
                                </div>
                                <div class="text-sm text-stone-500">
                                    {{ $appointment->scheduled_at->format('M d, Y h:i A') }}
                                </div>
                            </div>
                            <p class="mt-3 text-sm text-stone-600">{{ $appointment->reason }}</p>
                        </article>
                    @empty
                        <p class="rounded-3xl border border-dashed border-stone-300 p-6 text-sm text-stone-500">No appointments yet.</p>
                    @endforelse
                </div>
            </div>

            <div class="panel-dark p-6">
                <p class="text-sm uppercase tracking-[0.25em] text-stone-400">Quick actions</p>
                <h3 class="mt-2 text-xl font-semibold text-white">Keep the front desk moving.</h3>

                <div class="mt-6 grid gap-3">
                    <a href="{{ route('patients.create') }}" class="rounded-3xl border border-white/10 bg-white/5 px-5 py-4 text-sm font-medium text-white transition hover:bg-white/10">Add patient</a>
                    <a href="{{ route('doctors.create') }}" class="rounded-3xl border border-white/10 bg-white/5 px-5 py-4 text-sm font-medium text-white transition hover:bg-white/10">Add doctor</a>
                    <a href="{{ route('consultations.create') }}" class="rounded-3xl border border-white/10 bg-white/5 px-5 py-4 text-sm font-medium text-white transition hover:bg-white/10">Record consultation</a>
                    <a href="{{ route('invoices.create') }}" class="rounded-3xl border border-white/10 bg-white/5 px-5 py-4 text-sm font-medium text-white transition hover:bg-white/10">Create invoice</a>
                </div>
            </div>
        </section>

        <section class="grid gap-6 lg:grid-cols-2">
            <div class="panel p-6">
                <h3 class="text-xl font-semibold text-stone-950">Recent consultations</h3>
                <div class="mt-5 space-y-3">
                    @forelse ($recentConsultations as $consultation)
                        <div class="rounded-3xl border border-stone-200 p-4">
                            <div class="flex items-center justify-between gap-3">
                                <p class="font-semibold text-stone-950">{{ $consultation->patient->full_name }}</p>
                                <span class="text-sm text-stone-500">{{ $consultation->consultation_date->format('M d, Y') }}</span>
                            </div>
                            <p class="mt-2 text-sm text-stone-600">{{ \Illuminate\Support\Str::limit($consultation->chief_complaint, 110) }}</p>
                            <p class="mt-2 text-sm text-stone-500">{{ $consultation->doctor->name }}</p>
                        </div>
                    @empty
                        <p class="rounded-3xl border border-dashed border-stone-300 p-6 text-sm text-stone-500">No consultation records yet.</p>
                    @endforelse
                </div>
            </div>

            <div class="panel p-6">
                <h3 class="text-xl font-semibold text-stone-950">Recent invoices</h3>
                <div class="mt-5 space-y-3">
                    @forelse ($recentInvoices as $invoice)
                        <div class="rounded-3xl border border-stone-200 p-4">
                            <div class="flex items-center justify-between gap-3">
                                <p class="font-semibold text-stone-950">{{ $invoice->invoice_number }}</p>
                                <span class="rounded-full bg-stone-100 px-3 py-1 text-xs font-semibold uppercase tracking-[0.2em] text-stone-600">{{ str_replace('_', ' ', $invoice->payment_status) }}</span>
                            </div>
                            <p class="mt-2 text-sm text-stone-600">{{ optional($invoice->consultation->patient)->full_name ?? 'Unknown patient' }}</p>
                            <p class="mt-2 text-lg font-semibold text-stone-950">PHP {{ number_format((float) $invoice->amount, 2) }}</p>
                        </div>
                    @empty
                        <p class="rounded-3xl border border-dashed border-stone-300 p-6 text-sm text-stone-500">No invoices created yet.</p>
                    @endforelse
                </div>
            </div>
        </section>
    </div>
</x-app-layout>
