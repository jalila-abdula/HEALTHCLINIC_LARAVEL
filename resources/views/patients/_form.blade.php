@csrf

<div class="grid gap-6 md:grid-cols-2">
    <div>
        <label for="patient_number" class="text-sm font-medium text-stone-700">Patient number</label>
        <input id="patient_number" name="patient_number" type="text" class="field" value="{{ old('patient_number', $patient->patient_number) }}" placeholder="Auto-generated if left blank">
        <x-input-error :messages="$errors->get('patient_number')" class="mt-2" />
    </div>

    <div>
        <label for="blood_type" class="text-sm font-medium text-stone-700">Blood type</label>
        <input id="blood_type" name="blood_type" type="text" class="field" value="{{ old('blood_type', $patient->blood_type) }}" placeholder="O+, A-, etc.">
        <x-input-error :messages="$errors->get('blood_type')" class="mt-2" />
    </div>

    <div>
        <label for="first_name" class="text-sm font-medium text-stone-700">First name</label>
        <input id="first_name" name="first_name" type="text" class="field" value="{{ old('first_name', $patient->first_name) }}" required>
        <x-input-error :messages="$errors->get('first_name')" class="mt-2" />
    </div>

    <div>
        <label for="last_name" class="text-sm font-medium text-stone-700">Last name</label>
        <input id="last_name" name="last_name" type="text" class="field" value="{{ old('last_name', $patient->last_name) }}" required>
        <x-input-error :messages="$errors->get('last_name')" class="mt-2" />
    </div>

    <div>
        <label for="date_of_birth" class="text-sm font-medium text-stone-700">Date of birth</label>
        <input id="date_of_birth" name="date_of_birth" type="date" class="field" value="{{ old('date_of_birth', optional($patient->date_of_birth)->format('Y-m-d')) }}">
        <x-input-error :messages="$errors->get('date_of_birth')" class="mt-2" />
    </div>

    <div>
        <label for="gender" class="text-sm font-medium text-stone-700">Gender</label>
        <select id="gender" name="gender" class="select-field">
            <option value="">Select gender</option>
            @foreach (['male' => 'Male', 'female' => 'Female', 'other' => 'Other'] as $value => $label)
                <option value="{{ $value }}" @selected(old('gender', $patient->gender) === $value)>{{ $label }}</option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('gender')" class="mt-2" />
    </div>

    <div>
        <label for="phone" class="text-sm font-medium text-stone-700">Phone</label>
        <input id="phone" name="phone" type="text" class="field" value="{{ old('phone', $patient->phone) }}">
        <x-input-error :messages="$errors->get('phone')" class="mt-2" />
    </div>

    <div>
        <label for="email" class="text-sm font-medium text-stone-700">Email</label>
        <input id="email" name="email" type="email" class="field" value="{{ old('email', $patient->email) }}">
        <x-input-error :messages="$errors->get('email')" class="mt-2" />
    </div>

    <div class="md:col-span-2">
        <label for="address" class="text-sm font-medium text-stone-700">Address</label>
        <textarea id="address" name="address" class="textarea-field">{{ old('address', $patient->address) }}</textarea>
        <x-input-error :messages="$errors->get('address')" class="mt-2" />
    </div>

    <div>
        <label for="emergency_contact_name" class="text-sm font-medium text-stone-700">Emergency contact name</label>
        <input id="emergency_contact_name" name="emergency_contact_name" type="text" class="field" value="{{ old('emergency_contact_name', $patient->emergency_contact_name) }}">
        <x-input-error :messages="$errors->get('emergency_contact_name')" class="mt-2" />
    </div>

    <div>
        <label for="emergency_contact_phone" class="text-sm font-medium text-stone-700">Emergency contact phone</label>
        <input id="emergency_contact_phone" name="emergency_contact_phone" type="text" class="field" value="{{ old('emergency_contact_phone', $patient->emergency_contact_phone) }}">
        <x-input-error :messages="$errors->get('emergency_contact_phone')" class="mt-2" />
    </div>

    <div class="md:col-span-2">
        <label for="notes" class="text-sm font-medium text-stone-700">Notes</label>
        <textarea id="notes" name="notes" class="textarea-field">{{ old('notes', $patient->notes) }}</textarea>
        <x-input-error :messages="$errors->get('notes')" class="mt-2" />
    </div>
</div>

<div class="mt-8 flex flex-wrap gap-3">
    <button type="submit" class="btn-primary">{{ $submitLabel }}</button>
    <a href="{{ route('patients.index') }}" class="btn-secondary">Cancel</a>
</div>
