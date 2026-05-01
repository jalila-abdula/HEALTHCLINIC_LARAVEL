@csrf

<div class="grid gap-6 md:grid-cols-2">
    <div>
        <label for="doctor_code" class="text-sm font-medium text-stone-700">Doctor code</label>
        <input id="doctor_code" name="doctor_code" type="text" class="field" value="{{ old('doctor_code', $doctor->doctor_code) }}" placeholder="Auto-generated if left blank">
        <x-input-error :messages="$errors->get('doctor_code')" class="mt-2" />
    </div>

    <div>
        <label for="department" class="text-sm font-medium text-stone-700">Department</label>
        <input id="department" name="department" type="text" class="field" value="{{ old('department', $doctor->department) }}">
        <x-input-error :messages="$errors->get('department')" class="mt-2" />
    </div>

    <div>
        <label for="name" class="text-sm font-medium text-stone-700">Doctor name</label>
        <input id="name" name="name" type="text" class="field" value="{{ old('name', $doctor->name) }}" required>
        <x-input-error :messages="$errors->get('name')" class="mt-2" />
    </div>

    <div>
        <label for="specialty" class="text-sm font-medium text-stone-700">Specialty</label>
        <input id="specialty" name="specialty" type="text" class="field" value="{{ old('specialty', $doctor->specialty) }}" required>
        <x-input-error :messages="$errors->get('specialty')" class="mt-2" />
    </div>

    <div>
        <label for="phone" class="text-sm font-medium text-stone-700">Phone</label>
        <input id="phone" name="phone" type="text" class="field" value="{{ old('phone', $doctor->phone) }}">
        <x-input-error :messages="$errors->get('phone')" class="mt-2" />
    </div>

    <div>
        <label for="email" class="text-sm font-medium text-stone-700">Email</label>
        <input id="email" name="email" type="email" class="field" value="{{ old('email', $doctor->email) }}">
        <x-input-error :messages="$errors->get('email')" class="mt-2" />
    </div>

    <div>
        <label for="consultation_fee" class="text-sm font-medium text-stone-700">Consultation fee</label>
        <input id="consultation_fee" name="consultation_fee" type="number" step="0.01" min="0" class="field" value="{{ old('consultation_fee', $doctor->consultation_fee) }}">
        <x-input-error :messages="$errors->get('consultation_fee')" class="mt-2" />
    </div>

    <div class="md:col-span-2">
        <label for="availability_notes" class="text-sm font-medium text-stone-700">Availability notes</label>
        <textarea id="availability_notes" name="availability_notes" class="textarea-field">{{ old('availability_notes', $doctor->availability_notes) }}</textarea>
        <x-input-error :messages="$errors->get('availability_notes')" class="mt-2" />
    </div>
</div>

<div class="mt-8 flex flex-wrap gap-3">
    <button type="submit" class="btn-primary">{{ $submitLabel }}</button>
    <a href="{{ route('doctors.index') }}" class="btn-secondary">Cancel</a>
</div>
