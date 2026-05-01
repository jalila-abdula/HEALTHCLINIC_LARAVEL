<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-sm uppercase tracking-[0.3em] text-emerald-700">Consultations</p>
            <h2 class="text-3xl font-semibold tracking-tight text-stone-950">Add consultation</h2>
        </div>
    </x-slot>

    <div class="panel p-6">
        <form method="POST" action="{{ route('consultations.store') }}">
            @include('consultations._form', ['submitLabel' => 'Create consultation'])
        </form>
    </div>
</x-app-layout>
