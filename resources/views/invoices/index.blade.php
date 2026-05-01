<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div>
                <p class="text-sm uppercase tracking-[0.3em] text-emerald-700">Invoices</p>
                <h2 class="text-3xl font-semibold tracking-tight text-stone-950">Billing records</h2>
            </div>
            <a href="{{ route('invoices.create') }}" class="btn-primary">Create invoice</a>
        </div>
    </x-slot>

    <div class="table-card">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-stone-200 text-sm">
                <thead class="bg-stone-50 text-left text-stone-500">
                    <tr>
                        <th class="px-6 py-4 font-medium">Invoice</th>
                        <th class="px-6 py-4 font-medium">Patient</th>
                        <th class="px-6 py-4 font-medium">Amount</th>
                        <th class="px-6 py-4 font-medium">Status</th>
                        <th class="px-6 py-4 font-medium">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100 bg-white">
                    @forelse ($invoices as $invoice)
                        <tr>
                            <td class="px-6 py-4">
                                <p class="font-semibold text-stone-900">{{ $invoice->invoice_number }}</p>
                                <p class="text-stone-500">{{ $invoice->created_at->format('M d, Y') }}</p>
                            </td>
                            <td class="px-6 py-4 text-stone-600">{{ optional($invoice->consultation->patient)->full_name ?? 'Unknown patient' }}</td>
                            <td class="px-6 py-4 text-stone-600">PHP {{ number_format((float) $invoice->amount, 2) }}</td>
                            <td class="px-6 py-4">
                                <span class="rounded-full bg-stone-100 px-3 py-1 text-xs font-semibold uppercase tracking-[0.2em] text-stone-600">{{ str_replace('_', ' ', $invoice->payment_status) }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex flex-wrap gap-3">
                                    <a href="{{ route('invoices.edit', $invoice) }}" class="text-sm font-medium text-emerald-700">Edit</a>
                                    <form method="POST" action="{{ route('invoices.destroy', $invoice) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-sm font-medium text-rose-600" onclick="return confirm('Delete this invoice?')">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-10 text-center text-stone-500">No invoices found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-6">
        {{ $invoices->links() }}
    </div>
</x-app-layout>
