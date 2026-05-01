<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div>
                <p class="text-sm uppercase tracking-[0.3em] text-emerald-700">Consultations</p>
                <h2 class="text-3xl font-semibold tracking-tight text-stone-950">Consultation records</h2>
            </div>
            <a href="{{ route('consultations.create') }}" class="btn-primary">Add consultation</a>
        </div>
    </x-slot>

    <div class="table-card">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-stone-200 text-sm">
                <thead class="bg-stone-50 text-left text-stone-500">
                    <tr>
                        <th class="px-6 py-4 font-medium">Date</th>
                        <th class="px-6 py-4 font-medium">Patient</th>
                        <th class="px-6 py-4 font-medium">Doctor</th>
                        <th class="px-6 py-4 font-medium">Complaint</th>
                        <th class="px-6 py-4 font-medium">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100 bg-white">
                    @forelse ($consultations as $consultation)
                        <tr>
                            <td class="px-6 py-4 text-stone-600">{{ $consultation->consultation_date->format('M d, Y') }}</td>
                            <td class="px-6 py-4 text-stone-600">{{ $consultation->patient->full_name }}</td>
                            <td class="px-6 py-4 text-stone-600">{{ $consultation->doctor->name }}</td>
                            <td class="px-6 py-4 text-stone-600">{{ \Illuminate\Support\Str::limit($consultation->chief_complaint, 70) }}</td>
                            <td class="px-6 py-4">
                                <div class="flex flex-wrap gap-3">
                                    <a href="{{ route('consultations.edit', $consultation) }}" class="text-sm font-medium text-emerald-700">Edit</a>
                                    <form method="POST" action="{{ route('consultations.destroy', $consultation) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-sm font-medium text-rose-600" onclick="return confirm('Delete this consultation?')">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-10 text-center text-stone-500">No consultation records found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-6">
        {{ $consultations->links() }}
    </div>
</x-app-layout>
