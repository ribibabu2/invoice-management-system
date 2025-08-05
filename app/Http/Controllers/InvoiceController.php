<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Customer;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $invoices = Invoice::with(['customer', 'line_items'])->orderByDesc('created_at')->simplePaginate(5);
        return view('invoice.index', compact('invoices'));
    }

    /**
     * Show the form for creating a new resource.
     */

public function create()
{
    $customer = Customer::first(); 
    return view('invoice.create', compact('customer'));
}

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'tax_type' => 'required',
            'item_name' => 'required|array',
            'item_name.*' => 'required|string',
            'quantity' => 'required|array',
            'quantity.*' => 'required|integer|min:1',
            'unit_price' => 'required|array',
            'unit_price.*' => 'required|numeric|min:0',
            'customer_id' => 'required|exists:customers,id',
        ]);

        $invoice = Invoice::create([
            'customer_id' => $request->customer_id,
            'tax_type' => $request->tax_type,
        ]);

        $subtotal = 0;
        foreach ($request->item_name as $i => $name) {
            $lineTotal = $request->quantity[$i] * $request->unit_price[$i];
            $invoice->line_items()->create([
                'item_name' => $name,
                'quantity' => $request->quantity[$i],
                'unit_price' => $request->unit_price[$i],
                'line_total' => $lineTotal,
            ]);
            $subtotal += $lineTotal;
        }
        $taxRate = $request->tax_type === 'tax_5' ? 0.05 : 0;
        $taxAmount = $subtotal * $taxRate;
        $grandTotal = $subtotal + $taxAmount;

        return redirect()->route('invoices.index')->with('success', 'Invoice created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Invoice $invoice)
    {
        $customer = $invoice->customer;
        $lineItems = $invoice->line_items;
        $subtotal = $lineItems->sum('line_total');
        $taxRate = $invoice->tax_type === 'tax_5' ? 0.05 : 0;
        $taxAmount = $subtotal * $taxRate;
        $grandTotal = $subtotal + $taxAmount;

        return view('invoice.show', compact('invoice', 'customer', 'lineItems', 'subtotal', 'taxAmount', 'grandTotal'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Invoice $invoice)
    {
        $customer = $invoice->customer; 
        $lineItems = $invoice->line_items; 
        return view('invoice.edit', compact('invoice', 'customer', 'lineItems'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Invoice $invoice)
    {
        $validated = $request->validate([
            'tax_type' => 'required',
            'item_name' => 'required|array',
            'item_name.*' => 'required|string',
            'quantity' => 'required|array',
            'quantity.*' => 'required|integer|min:1',
            'unit_price' => 'required|array',
            'unit_price.*' => 'required|numeric|min:0',
            'customer_id' => 'required|exists:customers,id',
        ]);

        $invoice->update([
            'customer_id' => $request->customer_id,
            'tax_type' => $request->tax_type,
        ]);

        $invoice->line_items()->delete();
        foreach ($request->item_name as $i => $name) {
            $invoice->line_items()->create([
                'item_name' => $name,
                'quantity' => $request->quantity[$i],
                'unit_price' => $request->unit_price[$i],
                'line_total' => $request->quantity[$i] * $request->unit_price[$i],
            ]);
        }

        return redirect()->route('invoices.index')->with('success', 'Invoice updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Invoice $invoice)
    {
        //
    }

    /**
     * Generate PDF for the specified resource.
     */
    public function pdf(Invoice $invoice)
    {
        $customer = $invoice->customer;
        $lineItems = $invoice->line_items;
        $subtotal = $lineItems->sum('line_total');
        $taxRate = $invoice->tax_type === 'tax_5' ? 0.05 : 0;
        $taxAmount = $subtotal * $taxRate;
        $grandTotal = $subtotal + $taxAmount;

        $pdf = Pdf::loadView('invoice.show', compact('invoice', 'customer', 'lineItems', 'subtotal', 'taxAmount', 'grandTotal'));
        return $pdf->download('invoice_' . $invoice->id . '.pdf');
    }
}
