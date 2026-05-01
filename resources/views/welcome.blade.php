<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'HealthClinic') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-stone-50 text-stone-900">
        <div class="relative overflow-hidden bg-[linear-gradient(180deg,#f7f6f2_0%,#eef7f4_42%,#ffffff_100%)]">
            <div class="absolute inset-x-0 top-0 -z-10 h-[28rem] bg-[radial-gradient(circle_at_top_left,_rgba(16,185,129,0.18),_transparent_34%),radial-gradient(circle_at_top_right,_rgba(14,165,233,0.14),_transparent_28%),linear-gradient(180deg,rgba(255,255,255,0.75),transparent)]"></div>
            <div class="absolute left-[6%] top-24 -z-10 hidden h-44 w-44 rounded-full bg-emerald-200/40 blur-3xl lg:block"></div>
            <div class="absolute right-[8%] top-40 -z-10 hidden h-56 w-56 rounded-full bg-sky-200/40 blur-3xl lg:block"></div>

            <header class="mx-auto flex max-w-7xl items-center justify-between px-6 py-6 lg:px-8">
                <a href="/" class="flex items-center gap-3">
                    <span class="inline-flex h-11 w-11 items-center justify-center rounded-full bg-emerald-600 text-sm font-semibold tracking-[0.3em] text-white shadow-lg shadow-emerald-500/20">HC</span>
                    <span>
                        <span class="block text-sm font-semibold uppercase tracking-[0.35em] text-emerald-800">HealthClinic</span>
                        <span class="mt-1 block text-[11px] tracking-[0.24em] text-stone-700">CLINIC MANAGEMENT</span>
                    </span>
                </a>

                <nav class="flex items-center gap-3 text-sm">
                    @auth
                        <a href="{{ route('dashboard') }}" class="rounded-full border border-stone-400 bg-white px-4 py-2 font-medium text-stone-900 transition hover:border-emerald-400 hover:text-stone-950">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="rounded-full border border-stone-400 bg-white px-4 py-2 font-medium text-stone-900 transition hover:border-emerald-400 hover:text-stone-950">Log in</a>
                        <a href="{{ route('register') }}" class="rounded-full bg-emerald-700 px-4 py-2 font-medium text-white shadow-lg shadow-emerald-500/20 transition hover:bg-emerald-800">Get started</a>
                    @endauth
                </nav>
            </header>

            <main>
                <section class="mx-auto grid max-w-7xl gap-12 px-6 pb-20 pt-8 lg:grid-cols-[1.08fr_0.92fr] lg:px-8 lg:pb-24 lg:pt-10">
                    <div class="flex flex-col justify-center">
                        <p class="mb-6 inline-flex w-fit rounded-full border border-emerald-200 bg-white px-4 py-2 text-xs font-semibold uppercase tracking-[0.28em] text-emerald-800">
                            Healthcare Clinic Management
                        </p>

                        <h1 class="max-w-4xl text-5xl font-semibold tracking-tight text-stone-950 sm:text-6xl xl:text-7xl">
                            Organized care for every patient visit.
                        </h1>

                        <p class="mt-6 max-w-2xl text-lg leading-8 text-stone-600">
                            Manage patient records, doctor schedules, consultations, and billing in one secure clinic workspace designed for smooth daily operations.
                        </p>

                        <div class="mt-10 flex flex-wrap gap-4">
                            <a href="{{ auth()->check() ? route('dashboard') : route('login') }}" class="rounded-full bg-emerald-700 px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-emerald-500/20 transition hover:bg-emerald-800">
                                {{ auth()->check() ? 'Open dashboard' : 'Staff login' }}
                            </a>
                            <a href="#services" class="rounded-full border border-stone-400 bg-white px-6 py-3 text-sm font-semibold text-stone-900 transition hover:border-emerald-400 hover:text-stone-950">
                                Learn more
                            </a>
                        </div>

                        <div class="mt-12 grid gap-4 sm:grid-cols-3">
                            <div class="rounded-[1.6rem] border border-white/70 bg-white/80 p-5 shadow-sm shadow-stone-950/5 backdrop-blur">
                                <p class="text-xs uppercase tracking-[0.25em] text-stone-700">Reception</p>
                                <p class="mt-3 text-2xl font-semibold text-stone-950">Patient intake</p>
                                <p class="mt-2 text-sm leading-6 text-stone-600">Register patient details quickly and keep records easy to access.</p>
                            </div>
                            <div class="rounded-[1.6rem] border border-white/70 bg-white/80 p-5 shadow-sm shadow-stone-950/5 backdrop-blur">
                                <p class="text-xs uppercase tracking-[0.25em] text-stone-700">Consultation</p>
                                <p class="mt-3 text-2xl font-semibold text-stone-950">Doctor schedule</p>
                                <p class="mt-2 text-sm leading-6 text-stone-600">Book visits, assign doctors, and track consultation progress clearly.</p>
                            </div>
                            <div class="rounded-[1.6rem] border border-white/70 bg-white/80 p-5 shadow-sm shadow-stone-950/5 backdrop-blur">
                                <p class="text-xs uppercase tracking-[0.25em] text-stone-700">Billing</p>
                                <p class="mt-3 text-2xl font-semibold text-stone-950">Invoice follow-up</p>
                                <p class="mt-2 text-sm leading-6 text-stone-600">Handle payment status and consultation billing in the same flow.</p>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center">
                        <section class="w-full rounded-[2.25rem] border border-emerald-100 bg-white/85 p-6 shadow-xl shadow-stone-950/10 backdrop-blur">
                            <div class="grid gap-4 sm:grid-cols-2">
                                <article class="rounded-[1.6rem] bg-stone-950 p-6 text-white shadow-lg shadow-stone-950/15">
                                    <p class="text-xs uppercase tracking-[0.25em] text-emerald-100">Today</p>
                                    <p class="mt-4 text-3xl font-semibold">Appointments</p>
                                    <p class="mt-2 text-sm leading-6 text-stone-300">Keep the day on track with scheduled visits, updates, and check-in visibility.</p>
                                </article>

                                <article class="rounded-[1.6rem] border border-stone-200 bg-stone-50 p-6">
                                    <p class="text-xs uppercase tracking-[0.25em] text-stone-700">Records</p>
                                    <p class="mt-4 text-3xl font-semibold text-stone-950">Patient files</p>
                                    <p class="mt-2 text-sm leading-6 text-stone-600">Store profiles, contact details, notes, and emergency information securely.</p>
                                </article>
                            </div>

                            <div class="mt-5 rounded-[1.8rem] border border-stone-200 bg-stone-50 p-6">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="text-sm font-medium text-stone-950">Clinic process</p>
                                        <p class="mt-1 text-sm text-stone-600">A clear workflow from registration to billing.</p>
                                    </div>
                                    <span class="rounded-full bg-white px-3 py-1 text-xs font-semibold uppercase tracking-[0.22em] text-emerald-800">Daily flow</span>
                                </div>

                                <div class="mt-5 space-y-3 text-sm">
                                    <div class="flex items-start gap-3 rounded-2xl bg-white p-4 shadow-sm shadow-stone-950/5">
                                        <span class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-emerald-600 text-xs font-bold text-white">1</span>
                                        <div>
                                            <p class="font-medium text-stone-950">Register the patient</p>
                                            <p class="mt-1 text-stone-600">Capture personal information, contact details, and important notes.</p>
                                        </div>
                                    </div>
                                    <div class="flex items-start gap-3 rounded-2xl bg-white p-4 shadow-sm shadow-stone-950/5">
                                        <span class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-emerald-600 text-xs font-bold text-white">2</span>
                                        <div>
                                            <p class="font-medium text-stone-950">Schedule the visit</p>
                                            <p class="mt-1 text-stone-600">Assign a doctor, choose a schedule, and record the reason for the appointment.</p>
                                        </div>
                                    </div>
                                    <div class="flex items-start gap-3 rounded-2xl bg-white p-4 shadow-sm shadow-stone-950/5">
                                        <span class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-emerald-600 text-xs font-bold text-white">3</span>
                                        <div>
                                            <p class="font-medium text-stone-950">Complete consultation and billing</p>
                                            <p class="mt-1 text-stone-600">Save consultation notes, follow-up plans, and create the invoice for payment tracking.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                    </div>
                </section>

                <section id="services" class="mx-auto max-w-7xl px-6 pb-8 lg:px-8">
                    <div class="mb-8 flex flex-col gap-3 md:flex-row md:items-end md:justify-between">
                        <div>
                            <p class="text-sm uppercase tracking-[0.3em] text-emerald-800">Clinic services</p>
                            <h2 class="mt-3 text-3xl font-semibold tracking-tight text-stone-950">Everything needed to support the patient journey.</h2>
                        </div>
                        <p class="max-w-2xl text-sm leading-7 text-stone-600">
                            The platform brings together the core tasks handled by reception, doctors, and clinic administration in one place.
                        </p>
                    </div>

                    <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
                        @foreach ([
                            ['Patient Records', 'Maintain complete patient profiles, including contact details, blood type, notes, and emergency contact information.'],
                            ['Doctor Management', 'Organize doctors by specialty, department, availability notes, and consultation fee.'],
                            ['Consultation Notes', 'Keep a structured record of complaints, diagnosis, prescriptions, and follow-up plans.'],
                            ['Billing Overview', 'Create invoices, update payment status, and review billing details with less back-and-forth.'],
                        ] as [$title, $text])
                            <article class="rounded-[1.85rem] border border-stone-200 bg-white p-6 shadow-sm shadow-stone-950/5">
                                <h3 class="text-lg font-semibold text-stone-950">{{ $title }}</h3>
                                <p class="mt-3 text-sm leading-7 text-stone-600">{{ $text }}</p>
                            </article>
                        @endforeach
                    </div>
                </section>

                <section class="mx-auto max-w-7xl px-6 py-14 lg:px-8">
                    <div class="grid gap-6 lg:grid-cols-[0.92fr_1.08fr]">
                        <div class="rounded-[2rem] border border-emerald-100 bg-emerald-50 p-7">
                            <p class="text-sm uppercase tracking-[0.3em] text-emerald-800">Why clinics use it</p>
                            <h2 class="mt-3 text-3xl font-semibold tracking-tight text-stone-950">Clear layout, faster work, better record keeping.</h2>
                            <p class="mt-4 text-sm leading-7 text-stone-600">
                                The interface focuses on readability and simple navigation so staff can move confidently through recurring tasks throughout the day.
                            </p>
                        </div>

                        <div class="grid gap-4 md:grid-cols-3">
                            <article class="rounded-[1.7rem] border border-stone-200 bg-white p-6 shadow-sm shadow-stone-950/5">
                                <p class="text-sm font-medium text-stone-950">For reception staff</p>
                                <p class="mt-3 text-sm leading-7 text-stone-600">Handle patient registration, appointment booking, and visit updates efficiently.</p>
                            </article>
                            <article class="rounded-[1.7rem] border border-stone-200 bg-white p-6 shadow-sm shadow-stone-950/5">
                                <p class="text-sm font-medium text-stone-950">For doctors</p>
                                <p class="mt-3 text-sm leading-7 text-stone-600">Review appointments and maintain consultation notes in a clean record format.</p>
                            </article>
                            <article class="rounded-[1.7rem] border border-stone-200 bg-white p-6 shadow-sm shadow-stone-950/5">
                                <p class="text-sm font-medium text-stone-950">For administrators</p>
                                <p class="mt-3 text-sm leading-7 text-stone-600">Manage doctors, monitor invoices, and keep clinic information organized.</p>
                            </article>
                        </div>
                    </div>
                </section>

                <section class="mx-auto max-w-7xl px-6 pb-20 lg:px-8">
                    <div class="rounded-[2.25rem] border border-emerald-100 bg-[linear-gradient(135deg,#ecfdf5_0%,#f8fafc_55%,#eff6ff_100%)] p-8 shadow-xl shadow-stone-950/10 md:p-10">
                        <div class="flex flex-col gap-6 md:flex-row md:items-center md:justify-between">
                            <div>
                                <p class="text-sm uppercase tracking-[0.3em] text-emerald-800">Get started</p>
                                <h2 class="mt-3 text-3xl font-semibold tracking-tight text-stone-950">Access the clinic workspace and manage daily operations with confidence.</h2>
                                <p class="mt-4 max-w-2xl text-sm leading-7 text-stone-600">
                                    Sign in to begin working with patient records, appointments, consultations, and billing information.
                                </p>
                            </div>

                            <div class="flex flex-wrap gap-3">
                                <a href="{{ auth()->check() ? route('dashboard') : route('login') }}" class="rounded-full bg-emerald-700 px-6 py-3 text-sm font-semibold text-white transition hover:bg-emerald-800">
                                    {{ auth()->check() ? 'Go to dashboard' : 'Staff login' }}
                                </a>
                                @guest
                                    <a href="{{ route('register') }}" class="rounded-full border border-stone-400 bg-white px-6 py-3 text-sm font-semibold text-stone-900 transition hover:border-emerald-400 hover:text-stone-950">
                                        Create account
                                    </a>
                                @endguest
                            </div>
                        </div>
                    </div>
                </section>
            </main>
        </div>
    </body>
</html>
