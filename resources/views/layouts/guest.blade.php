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
    <body class="min-h-screen bg-stone-950 text-stone-100 antialiased">
        <div class="absolute inset-0 -z-10 bg-[radial-gradient(circle_at_top,_rgba(16,185,129,0.18),_transparent_35%),linear-gradient(180deg,_#0c0a09_0%,_#1c1917_100%)]"></div>

        <div class="mx-auto flex min-h-screen max-w-6xl items-center justify-center px-6 py-10">
            <div class="grid w-full overflow-hidden rounded-[2rem] border border-white/10 bg-white/5 shadow-2xl shadow-black/30 backdrop-blur lg:grid-cols-[0.95fr_1.05fr]">
                <div class="hidden flex-col justify-between border-r border-white/10 p-10 lg:flex">
                    <a href="/" class="flex items-center gap-3 text-sm font-semibold uppercase tracking-[0.35em] text-emerald-200">
                        <span class="inline-flex h-12 w-12 items-center justify-center rounded-full border border-white/10 bg-white/5 text-lg tracking-normal text-white">HC</span>
                        HealthClinic
                    </a>

                    <div>
                        <p class="text-sm uppercase tracking-[0.3em] text-stone-400">Minimalist Clinic Flow</p>
                        <h1 class="mt-4 text-4xl font-semibold leading-tight text-white">Secure access for your healthcare workspace.</h1>
                        <p class="mt-4 max-w-sm text-sm leading-7 text-stone-400">
                            Staff can sign in to manage patients, doctor schedules, consultations, and invoices from one quiet interface.
                        </p>
                    </div>

                    <div class="grid gap-3 text-sm text-stone-300">
                        <div class="rounded-2xl border border-white/10 bg-white/5 p-4">Patient registry and contact tracking</div>
                        <div class="rounded-2xl border border-white/10 bg-white/5 p-4">Appointment and consultation workflow</div>
                        <div class="rounded-2xl border border-white/10 bg-white/5 p-4">Billing summary with payment status</div>
                    </div>
                </div>

                <div class="bg-white p-6 text-stone-900 sm:p-10">
                    <div class="mx-auto w-full max-w-md">
                        <div class="mb-8 lg:hidden">
                            <a href="/" class="flex items-center gap-3 text-sm font-semibold uppercase tracking-[0.35em] text-emerald-700">
                                <span class="inline-flex h-11 w-11 items-center justify-center rounded-full bg-stone-950 text-base tracking-normal text-white">HC</span>
                                HealthClinic
                            </a>
                        </div>

                        {{ $slot }}
                    </div>
                </div>
            </div>
        </div>
    </body>
</html>
