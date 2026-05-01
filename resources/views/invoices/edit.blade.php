<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-sm uppercase tracking-[0.3em] text-emerald-700">Invoices</p>
            <h2 class="text-3xl font-semibold tracking-tight text-stone-950">Edit invoice</h2>
        </div>
    </x-slot>

    <div class="panel p-6">
        <form method="POST" action="{{ route('invoices.update', $invoice) }}">
            @method('PUT')
            @include('invoices._form', ['submitLabel' => 'Save changes'])
        </form>
    </div>
</x-app-layout>
