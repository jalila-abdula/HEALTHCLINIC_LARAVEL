@csrf

<div class="grid gap-6 md:grid-cols-2">
    <div class="md:col-span-2">
        <label for="consultation_id" class="text-sm font-medium text-stone-700">Consultation</label>
        <select id="consultation_id" name="consultation_id" class="select-field" required>
            <option value="">Select consultation</option>
            @foreach ($consultations as $consultationOption)
                <option value="{{ $consultationOption->id }}" @selected((string) old('consultation_id', $invoice->consultation_id) === (string) $consultationOption->id)>
                    {{ $consultationOption->patient->full_name }} · {{ $consultationOption->doctor->name }} · {{ $consultationOption->consultation_date->format('M d, Y') }}
                </option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('consultation_id')" class="mt-2" />
    </div>

    <div>
        <label for="amount" class="text-sm font-medium text-stone-700">Amount</label>
        <input id="amount" name="amount" type="number" step="0.01" min="0" class="field" value="{{ old('amount', $invoice->amount) }}" required>
        <x-input-error :messages="$errors->get('amount')" class="mt-2" />
    </div>

    <div>
        <label for="payment_status" class="text-sm font-medium text-stone-700">Payment status</label>
        <select id="payment_status" name="payment_status" class="select-field" required>
            @foreach (['pending' => 'Pending', 'paid' => 'Paid', 'partial' => 'Partial', 'void' => 'Void'] as $value => $label)
                <option value="{{ $value }}" @selected(old('payment_status', $invoice->payment_status ?: 'pending') === $value)>{{ $label }}</option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('payment_status')" class="mt-2" />
    </div>

    <div>
        <label for="payment_method" class="text-sm font-medium text-stone-700">Payment method</label>
        <input id="payment_method" name="payment_method" type="text" class="field" value="{{ old('payment_method', $invoice->payment_method) }}">
        <x-input-error :messages="$errors->get('payment_method')" class="mt-2" />
    </div>

    <div>
        <label for="paid_at" class="text-sm font-medium text-stone-700">Paid at</label>
        <input id="paid_at" name="paid_at" type="datetime-local" class="field" value="{{ old('paid_at', optional($invoice->paid_at)->format('Y-m-d\TH:i')) }}">
        <x-input-error :messages="$errors->get('paid_at')" class="mt-2" />
    </div>

    <div class="md:col-span-2">
        <label for="notes" class="text-sm font-medium text-stone-700">Notes</label>
        <textarea id="notes" name="notes" class="textarea-field">{{ old('notes', $invoice->notes) }}</textarea>
        <x-input-error :messages="$errors->get('notes')" class="mt-2" />
    </div>
</div>

<div class="mt-8 flex flex-wrap gap-3">
    <button type="submit" class="btn-primary">{{ $submitLabel }}</button>
    <a href="{{ route('invoices.index') }}" class="btn-secondary">Cancel</a>
</div>
