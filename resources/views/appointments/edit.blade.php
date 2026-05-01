<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-sm uppercase tracking-[0.3em] text-emerald-700">Appointments</p>
            <h2 class="text-3xl font-semibold tracking-tight text-stone-950">Edit appointment</h2>
        </div>
    </x-slot>

    <div class="panel p-6">
        <form method="POST" action="{{ route('appointments.update', $appointment) }}">
            @method('PUT')
            @include('appointments._form', ['submitLabel' => 'Save changes'])
        </form>
    </div>
</x-app-layout>
