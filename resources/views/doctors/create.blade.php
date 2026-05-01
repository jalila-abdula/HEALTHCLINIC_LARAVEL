<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-sm uppercase tracking-[0.3em] text-emerald-700">Doctors</p>
            <h2 class="text-3xl font-semibold tracking-tight text-stone-950">Add doctor</h2>
        </div>
    </x-slot>

    <div class="panel p-6">
        <form method="POST" action="{{ route('doctors.store') }}">
            @include('doctors._form', ['submitLabel' => 'Create doctor'])
        </form>
    </div>
</x-app-layout>
