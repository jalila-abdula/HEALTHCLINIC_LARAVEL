@csrf

<div class="grid gap-6 md:grid-cols-2">
    <div>
        <label for="patient_id" class="text-sm font-medium text-stone-700">Patient</label>
        <select id="patient_id" name="patient_id" class="select-field" required>
            <option value="">Select patient</option>
            @foreach ($patients as $patientOption)
                <option value="{{ $patientOption->id }}" @selected((string) old('patient_id', $appointment->patient_id) === (string) $patientOption->id)>
                    {{ $patientOption->patient_number }} · {{ $patientOption->full_name }}
                </option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('patient_id')" class="mt-2" />
    </div>

    <div>
        <label for="doctor_id" class="text-sm font-medium text-stone-700">Doctor</label>
        <select id="doctor_id" name="doctor_id" class="select-field" required>
            <option value="">Select doctor</option>
            @foreach ($doctors as $doctorOption)
                <option value="{{ $doctorOption->id }}" @selected((string) old('doctor_id', $appointment->doctor_id) === (string) $doctorOption->id)>
                    {{ $doctorOption->name }} · {{ $doctorOption->specialty }}
                </option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('doctor_id')" class="mt-2" />
    </div>

    <div>
        <label for="scheduled_at" class="text-sm font-medium text-stone-700">Schedule</label>
        <input id="scheduled_at" name="scheduled_at" type="datetime-local" class="field" value="{{ old('scheduled_at', optional($appointment->scheduled_at)->format('Y-m-d\TH:i')) }}" required>
        <x-input-error :messages="$errors->get('scheduled_at')" class="mt-2" />
    </div>

    <div>
        <label for="status" class="text-sm font-medium text-stone-700">Status</label>
        <select id="status" name="status" class="select-field" required>
            @foreach (['scheduled' => 'Scheduled', 'completed' => 'Completed', 'cancelled' => 'Cancelled', 'no_show' => 'No Show'] as $value => $label)
                <option value="{{ $value }}" @selected(old('status', $appointment->status ?: 'scheduled') === $value)>{{ $label }}</option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('status')" class="mt-2" />
    </div>

    <div class="md:col-span-2">
        <label for="reason" class="text-sm font-medium text-stone-700">Reason for visit</label>
        <input id="reason" name="reason" type="text" class="field" value="{{ old('reason', $appointment->reason) }}" required>
        <x-input-error :messages="$errors->get('reason')" class="mt-2" />
    </div>

    <div class="md:col-span-2">
        <label for="notes" class="text-sm font-medium text-stone-700">Notes</label>
        <textarea id="notes" name="notes" class="textarea-field">{{ old('notes', $appointment->notes) }}</textarea>
        <x-input-error :messages="$errors->get('notes')" class="mt-2" />
    </div>
</div>

<div class="mt-8 flex flex-wrap gap-3">
    <button type="submit" class="btn-primary">{{ $submitLabel }}</button>
    <a href="{{ route('appointments.index') }}" class="btn-secondary">Cancel</a>
</div>
