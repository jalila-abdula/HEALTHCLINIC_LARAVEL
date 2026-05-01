<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div>
                <p class="text-sm uppercase tracking-[0.3em] text-emerald-700">Appointments</p>
                <h2 class="text-3xl font-semibold tracking-tight text-stone-950">Visit schedule</h2>
            </div>
            <a href="{{ route('appointments.create') }}" class="btn-primary">Book appointment</a>
        </div>
    </x-slot>

    <div class="space-y-6">
        <form method="GET" class="panel p-4">
            <div class="flex flex-col gap-3 md:flex-row">
                <select name="status" class="select-field mt-0">
                    <option value="">All statuses</option>
                    @foreach (['scheduled' => 'Scheduled', 'completed' => 'Completed', 'cancelled' => 'Cancelled', 'no_show' => 'No Show'] as $value => $label)
                        <option value="{{ $value }}" @selected($status === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn-primary">Filter</button>
            </div>
        </form>

        <div class="table-card">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-stone-200 text-sm">
                    <thead class="bg-stone-50 text-left text-stone-500">
                        <tr>
                            <th class="px-6 py-4 font-medium">Appointment</th>
                            <th class="px-6 py-4 font-medium">Patient</th>
                            <th class="px-6 py-4 font-medium">Doctor</th>
                            <th class="px-6 py-4 font-medium">Status</th>
                            <th class="px-6 py-4 font-medium">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100 bg-white">
                        @forelse ($appointments as $appointment)
                            <tr>
                                <td class="px-6 py-4">
                                    <p class="font-semibold text-stone-900">{{ $appointment->appointment_number }}</p>
                                    <p class="text-stone-500">{{ $appointment->scheduled_at->format('M d, Y h:i A') }}</p>
                                </td>
                                <td class="px-6 py-4 text-stone-600">{{ $appointment->patient->full_name }}</td>
                                <td class="px-6 py-4 text-stone-600">{{ $appointment->doctor->name }}</td>
                                <td class="px-6 py-4">
                                    <span class="rounded-full bg-stone-100 px-3 py-1 text-xs font-semibold uppercase tracking-[0.2em] text-stone-600">{{ str_replace('_', ' ', $appointment->status) }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex flex-wrap gap-3">
                                        <a href="{{ route('appointments.edit', $appointment) }}" class="text-sm font-medium text-emerald-700">Edit</a>
                                        <form method="POST" action="{{ route('appointments.destroy', $appointment) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-sm font-medium text-rose-600" onclick="return confirm('Delete this appointment?')">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-10 text-center text-stone-500">No appointments found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{ $appointments->links() }}
    </div>
</x-app-layout>
