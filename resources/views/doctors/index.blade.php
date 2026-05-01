<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div>
                <p class="text-sm uppercase tracking-[0.3em] text-emerald-700">Doctors</p>
                <h2 class="text-3xl font-semibold tracking-tight text-stone-950">Doctor directory</h2>
            </div>
            <a href="{{ route('doctors.create') }}" class="btn-primary">Add doctor</a>
        </div>
    </x-slot>

    <div class="space-y-6">
        <form method="GET" class="panel p-4">
            <div class="flex flex-col gap-3 md:flex-row">
                <input type="text" name="search" class="field mt-0" value="{{ $search }}" placeholder="Search by name, code, specialty, or department">
                <button type="submit" class="btn-primary">Search</button>
            </div>
        </form>

        <div class="table-card">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-stone-200 text-sm">
                    <thead class="bg-stone-50 text-left text-stone-500">
                        <tr>
                            <th class="px-6 py-4 font-medium">Doctor</th>
                            <th class="px-6 py-4 font-medium">Specialty</th>
                            <th class="px-6 py-4 font-medium">Department</th>
                            <th class="px-6 py-4 font-medium">Fee</th>
                            <th class="px-6 py-4 font-medium">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100 bg-white">
                        @forelse ($doctors as $doctor)
                            <tr>
                                <td class="px-6 py-4">
                                    <p class="font-semibold text-stone-900">{{ $doctor->name }}</p>
                                    <p class="text-stone-500">{{ $doctor->doctor_code }}</p>
                                </td>
                                <td class="px-6 py-4 text-stone-600">{{ $doctor->specialty }}</td>
                                <td class="px-6 py-4 text-stone-600">{{ $doctor->department ?: 'N/A' }}</td>
                                <td class="px-6 py-4 text-stone-600">PHP {{ number_format((float) $doctor->consultation_fee, 2) }}</td>
                                <td class="px-6 py-4">
                                    <div class="flex flex-wrap gap-3">
                                        <a href="{{ route('doctors.edit', $doctor) }}" class="text-sm font-medium text-emerald-700">Edit</a>
                                        <form method="POST" action="{{ route('doctors.destroy', $doctor) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-sm font-medium text-rose-600" onclick="return confirm('Delete this doctor?')">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-10 text-center text-stone-500">No doctors found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{ $doctors->links() }}
    </div>
</x-app-layout>
