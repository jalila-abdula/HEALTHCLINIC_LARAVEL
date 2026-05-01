@csrf

<div class="grid gap-6 md:grid-cols-2">
    <div>
        <label for="appointment_id" class="text-sm font-medium text-stone-700">Related appointment</label>
        <select id="appointment_id" name="appointment_id" class="select-field">
            <option value="">No linked appointment</option>
            @foreach ($appointments as $appointmentOption)
                <option value="{{ $appointmentOption->id }}" @selected((string) old('appointment_id', $consultation->appointment_id) === (string) $appointmentOption->id)>
                    {{ $appointmentOption->appointment_number }} · {{ $appointmentOption->patient->full_name }} · {{ $appointmentOption->doctor->name }}
                </option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('appointment_id')" class="mt-2" />
    </div>

    <div>
        <label for="consultation_date" class="text-sm font-medium text-stone-700">Consultation date</label>
        <input id="consultation_date" name="consultation_date" type="date" class="field" value="{{ old('consultation_date', optional($consultation->consultation_date)->format('Y-m-d') ?? now()->toDateString()) }}" required>
        <x-input-error :messages="$errors->get('consultation_date')" class="mt-2" />
    </div>

    <div>
        <label for="patient_id" class="text-sm font-medium text-stone-700">Patient</label>
        <select id="patient_id" name="patient_id" class="select-field" required>
            <option value="">Select patient</option>
            @foreach ($patients as $patientOption)
                <option value="{{ $patientOption->id }}" @selected((string) old('patient_id', $consultation->patient_id) === (string) $patientOption->id)>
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
                <option value="{{ $doctorOption->id }}" @selected((string) old('doctor_id', $consultation->doctor_id) === (string) $doctorOption->id)>
                    {{ $doctorOption->name }} · {{ $doctorOption->specialty }}
                </option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('doctor_id')" class="mt-2" />
    </div>

    <div class="md:col-span-2">
        <label for="chief_complaint" class="text-sm font-medium text-stone-700">Chief complaint</label>
        <textarea id="chief_complaint" name="chief_complaint" class="textarea-field" required>{{ old('chief_complaint', $consultation->chief_complaint) }}</textarea>
        <x-input-error :messages="$errors->get('chief_complaint')" class="mt-2" />
    </div>

    <div>
        <label for="diagnosis" class="text-sm font-medium text-stone-700">Diagnosis</label>
        <textarea id="diagnosis" name="diagnosis" class="textarea-field">{{ old('diagnosis', $consultation->diagnosis) }}</textarea>
        <x-input-error :messages="$errors->get('diagnosis')" class="mt-2" />
    </div>

    <div>
        <label for="prescription" class="text-sm font-medium text-stone-700">Prescription</label>
        <textarea id="prescription" name="prescription" class="textarea-field">{{ old('prescription', $consultation->prescription) }}</textarea>
        <x-input-error :messages="$errors->get('prescription')" class="mt-2" />
    </div>

    <div>
        <label for="follow_up_date" class="text-sm font-medium text-stone-700">Follow-up date</label>
        <input id="follow_up_date" name="follow_up_date" type="date" class="field" value="{{ old('follow_up_date', optional($consultation->follow_up_date)->format('Y-m-d')) }}">
        <x-input-error :messages="$errors->get('follow_up_date')" class="mt-2" />
    </div>

    <div class="md:col-span-2">
        <label for="notes" class="text-sm font-medium text-stone-700">Notes</label>
        <textarea id="notes" name="notes" class="textarea-field">{{ old('notes', $consultation->notes) }}</textarea>
        <x-input-error :messages="$errors->get('notes')" class="mt-2" />
    </div>
</div>

<div class="mt-8 flex flex-wrap gap-3">
    <button type="submit" class="btn-primary">{{ $submitLabel }}</button>
    <a href="{{ route('consultations.index') }}" class="btn-secondary">Cancel</a>
</div>
