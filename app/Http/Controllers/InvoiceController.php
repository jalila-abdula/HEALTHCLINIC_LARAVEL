<?php

namespace App\Http\Controllers;

use App\Models\Consultation;
use App\Models\Invoice;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InvoiceController extends Controller
{
    public function index(): View
    {
        $invoices = Invoice::with('consultation.patient')
            ->latest()
            ->paginate(10);

        return view('invoices.index', compact('invoices'));
    }

    public function create(): View
    {
        return view('invoices.create', [
            'invoice' => new Invoice(),
            'consultations' => Consultation::with(['patient', 'doctor'])->latest('consultation_date')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['invoice_number'] = $this->nextInvoiceNumber();

        Invoice::create($data);

        return redirect()->route('invoices.index')->with('status', 'Invoice created successfully.');
    }

    public function edit(Invoice $invoice): View
    {
        return view('invoices.edit', [
            'invoice' => $invoice,
            'consultations' => Consultation::with(['patient', 'doctor'])->latest('consultation_date')->get(),
        ]);
    }

    public function update(Request $request, Invoice $invoice): RedirectResponse
    {
        $invoice->update($this->validated($request));

        return redirect()->route('invoices.index')->with('status', 'Invoice updated successfully.');
    }

    public function destroy(Invoice $invoice): RedirectResponse
    {
        $invoice->delete();

        return redirect()->route('invoices.index')->with('status', 'Invoice deleted successfully.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'consultation_id' => ['required', 'exists:consultations,id'],
            'amount' => ['required', 'numeric', 'min:0'],
            'payment_status' => ['required', 'in:pending,paid,partial,void'],
            'payment_method' => ['nullable', 'string', 'max:100'],
            'paid_at' => ['nullable', 'date'],
            'notes' => ['nullable', 'string'],
        ]);
    }

    private function nextInvoiceNumber(): string
    {
        $next = Invoice::count() + 1;

        return 'INV-'.str_pad((string) $next, 5, '0', STR_PAD_LEFT);
    }
}
