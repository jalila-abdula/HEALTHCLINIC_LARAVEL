@php
    $links = [
        ['label' => 'Dashboard', 'route' => 'dashboard'],
        ['label' => 'Patients', 'route' => 'patients.index'],
        ['label' => 'Doctors', 'route' => 'doctors.index'],
        ['label' => 'Appointments', 'route' => 'appointments.index'],
        ['label' => 'Consultations', 'route' => 'consultations.index'],
        ['label' => 'Invoices', 'route' => 'invoices.index'],
    ];
@endphp

<nav x-data="{ open: false }" class="border-b border-stone-200 bg-white/90 backdrop-blur">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex min-h-20 items-center justify-between gap-6">
            <div class="flex items-center gap-8">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                    <span class="inline-flex h-11 w-11 items-center justify-center rounded-full bg-stone-950 text-sm font-semibold tracking-[0.3em] text-white">HC</span>
                    <div>
                        <p class="text-sm font-semibold uppercase tracking-[0.3em] text-emerald-700">HealthClinic</p>
                        <p class="text-xs text-stone-500">Clinic Management System</p>
                    </div>
                </a>

                <div class="hidden items-center gap-2 lg:flex">
                    @foreach ($links as $link)
                        <a href="{{ route($link['route']) }}" class="rounded-full px-4 py-2 text-sm font-medium transition {{ request()->routeIs(str_replace('.index', '.*', $link['route'])) || request()->routeIs($link['route']) ? 'bg-stone-950 text-white' : 'text-stone-600 hover:bg-stone-100 hover:text-stone-950' }}">
                            {{ $link['label'] }}
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="hidden items-center gap-3 sm:flex">
                <a href="{{ route('profile.edit') }}" class="rounded-full border border-stone-300 px-4 py-2 text-sm font-medium text-stone-700 transition hover:border-stone-400 hover:text-stone-900">
                    {{ Auth::user()->name }}
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="rounded-full bg-stone-950 px-4 py-2 text-sm font-medium text-white transition hover:bg-stone-800">
                        Log out
                    </button>
                </form>
            </div>

            <button @click="open = ! open" class="inline-flex items-center justify-center rounded-full border border-stone-200 p-3 text-stone-700 lg:hidden">
                <svg class="h-5 w-5" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                    <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    </div>

    <div x-show="open" class="border-t border-stone-200 bg-white lg:hidden">
        <div class="mx-auto flex max-w-7xl flex-col gap-2 px-4 py-4 sm:px-6">
            @foreach ($links as $link)
                <a href="{{ route($link['route']) }}" class="rounded-2xl px-4 py-3 text-sm font-medium {{ request()->routeIs(str_replace('.index', '.*', $link['route'])) || request()->routeIs($link['route']) ? 'bg-stone-950 text-white' : 'bg-stone-50 text-stone-700' }}">
                    {{ $link['label'] }}
                </a>
            @endforeach

            <a href="{{ route('profile.edit') }}" class="rounded-2xl bg-stone-50 px-4 py-3 text-sm font-medium text-stone-700">
                Profile
            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full rounded-2xl bg-stone-950 px-4 py-3 text-left text-sm font-medium text-white">
                    Log out
                </button>
            </form>
        </div>
    </div>
</nav>
