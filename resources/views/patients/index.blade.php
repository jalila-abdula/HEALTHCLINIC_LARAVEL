<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div>
                <p class="text-sm uppercase tracking-[0.3em] text-emerald-700">Patients</p>
                <h2 class="text-3xl font-semibold tracking-tight text-stone-950">Patient registry</h2>
            </div>
            <a href="{{ route('patients.create') }}" class="btn-primary">Add patient</a>
        </div>
    </x-slot>

    <div class="space-y-6">
        <form method="GET" class="panel p-4">
            <div class="flex flex-col gap-3 md:flex-row">
                <input type="text" name="search" class="field mt-0" value="{{ $search }}" placeholder="Search by patient number, name, or phone">
                <button type="submit" class="btn-primary">Search</button>
            </div>
        </form>

        <div class="table-card">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-stone-200 text-sm">
                    <thead class="bg-stone-50 text-left text-stone-500">
                        <tr>
                            <th class="px-6 py-4 font-medium">Patient</th>
                            <th class="px-6 py-4 font-medium">Contact</th>
                            <th class="px-6 py-4 font-medium">Blood type</th>
                            <th class="px-6 py-4 font-medium">Emergency contact</th>
                            <th class="px-6 py-4 font-medium">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100 bg-white">
                        @forelse ($patients as $patient)
                            <tr>
                                <td class="px-6 py-4">
                                    <p class="font-semibold text-stone-900">{{ $patient->full_name }}</p>
                                    <p class="text-stone-500">{{ $patient->patient_number }}</p>
                                </td>
                                <td class="px-6 py-4 text-stone-600">
                                    <p>{{ $patient->phone ?: 'No phone' }}</p>
                                    <p>{{ $patient->email ?: 'No email' }}</p>
                                </td>
                                <td class="px-6 py-4 text-stone-600">{{ $patient->blood_type ?: 'N/A' }}</td>
                                <td class="px-6 py-4 text-stone-600">
                                    {{ $patient->emergency_contact_name ?: 'N/A' }}
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex flex-wrap gap-3">
                                        <a href="{{ route('patients.edit', $patient) }}" class="text-sm font-medium text-emerald-700">Edit</a>
                                        <form method="POST" action="{{ route('patients.destroy', $patient) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-sm font-medium text-rose-600" onclick="return confirm('Delete this patient?')">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-10 text-center text-stone-500">No patient records found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{ $patients->links() }}
    </div>
</x-app-layout>
