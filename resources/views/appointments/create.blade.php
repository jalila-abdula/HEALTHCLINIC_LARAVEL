<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-sm uppercase tracking-[0.3em] text-emerald-700">Appointments</p>
            <h2 class="text-3xl font-semibold tracking-tight text-stone-950">Book appointment</h2>
        </div>
    </x-slot>

    <div class="panel p-6">
        <form method="POST" action="{{ route('appointments.store') }}">
            @include('appointments._form', ['submitLabel' => 'Create appointment'])
        </form>
    </div>
</x-app-layout>
