<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InvoiceController extends Controller
{
    /**
     * Display a listing of the invoices.
     */
    public function index(Request $request)
    {
        $query = Invoice::with('client');

        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        if ($request->has('search') && $request->search != '') {
            $query->where('invoice_number', 'like', '%' . $request->search . '%');
        }

        $invoices = $query->orderBy('created_at', 'desc')->paginate(10);
        $clients = Client::all();

        return view('invoices.index', compact('invoices', 'clients'));
    }

    /**
     * Show the form for creating a new invoice.
     */
    public function create()
    {
        $clients = Client::all();
        $invoiceNumber = Invoice::generateInvoiceNumber();
        return view('invoices.create', compact('clients', 'invoiceNumber'));
    }

    /**
     * Store a newly created invoice in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'client_id' => 'required|exists:clients,id',
            'invoice_date' => 'required|date',
            'due_date' => 'nullable|date',
            'tax_rate' => 'nullable|numeric|min:0|max:100',
            'discount' => 'nullable|numeric|min:0',
            'items.*.description' => 'required|string',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
        ]);

        try {
            DB::transaction(function () use ($request) {
                $invoice = Invoice::create([
                    'invoice_number' => Invoice::generateInvoiceNumber(),
                    'client_id' => $request->client_id,
                    'invoice_date' => $request->invoice_date,
                    'due_date' => $request->due_date,
                    'tax_rate' => $request->tax_rate ?? 0,
                    'discount' => $request->discount ?? 0,
                    'status' => 'draft',
                    'notes' => $request->notes,
                ]);

                $subtotal = 0;
                foreach ($request->items as $item) {
                    $itemTotal = $item['quantity'] * $item['unit_price'];
                    $invoice->items()->create([
                        'description' => $item['description'],
                        'quantity' => $item['quantity'],
                        'unit_price' => $item['unit_price'],
                        'total' => $itemTotal,
                    ]);
                    $subtotal += $itemTotal;
                }

                $invoice->subtotal = $subtotal;
                $invoice->tax_amount = $subtotal * ($invoice->tax_rate / 100);
                $invoice->total = $subtotal + $invoice->tax_amount - $invoice->discount;
                $invoice->save();
            });

            return redirect()->route('invoices.index')->with('success', 'Facture créée avec succès!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Erreur lors de la création de la facture: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Display the specified invoice.
     */
    public function show(Invoice $invoice)
    {
        $invoice->load('client', 'items');
        return view('invoices.show', compact('invoice'));
    }

    /**
     * Show the form for editing the specified invoice.
     */
    public function edit(Invoice $invoice)
    {
        $clients = Client::all();
        $invoice->load('items');
        return view('invoices.edit', compact('invoice', 'clients'));
    }

    /**
     * Update the specified invoice in storage.
     */
    public function update(Request $request, Invoice $invoice)
    {
        $request->validate([
            'client_id' => 'required|exists:clients,id',
            'invoice_date' => 'required|date',
            'due_date' => 'nullable|date',
            'tax_rate' => 'nullable|numeric|min:0|max:100',
            'discount' => 'nullable|numeric|min:0',
            'status' => 'required|in:draft,sent,paid,overdue,cancelled',
        ]);

        try {
            DB::transaction(function () use ($request, $invoice) {
                $invoice->update([
                    'client_id' => $request->client_id,
                    'invoice_date' => $request->invoice_date,
                    'due_date' => $request->due_date,
                    'tax_rate' => $request->tax_rate ?? 0,
                    'discount' => $request->discount ?? 0,
                    'status' => $request->status,
                    'notes' => $request->notes,
                ]);

                // Delete existing items and recreate
                $invoice->items()->delete();

                $subtotal = 0;
                foreach ($request->items as $item) {
                    $itemTotal = $item['quantity'] * $item['unit_price'];
                    $invoice->items()->create([
                        'description' => $item['description'],
                        'quantity' => $item['quantity'],
                        'unit_price' => $item['unit_price'],
                        'total' => $itemTotal,
                    ]);
                    $subtotal += $itemTotal;
                }

                $invoice->subtotal = $subtotal;
                $invoice->tax_amount = $subtotal * ($invoice->tax_rate / 100);
                $invoice->total = $subtotal + $invoice->tax_amount - $invoice->discount;
                $invoice->save();
            });

            return redirect()->route('invoices.index')->with('success', 'Facture mise à jour avec succès!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Erreur lors de la mise à jour: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Remove the specified invoice from storage.
     */
    public function destroy(Invoice $invoice)
    {
        try {
            $invoice->delete();
            return redirect()->route('invoices.index')->with('success', 'Facture supprimée avec succès!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Erreur lors de la suppression: ' . $e->getMessage());
        }
    }

    /**
     * Update invoice status.
     */
    public function updateStatus(Request $request, Invoice $invoice)
    {
        $request->validate([
            'status' => 'required|in:draft,sent,paid,overdue,cancelled',
        ]);

        $invoice->update(['status' => $request->status]);
        return redirect()->back()->with('success', 'Statut mis à jour!');
    }

    /**
     * Manage clients.
     */
    public function clientsIndex()
    {
        $clients = Client::orderBy('name')->paginate(10);
        return view('invoices.clients', compact('clients'));
    }

    public function clientsStore(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:clients,email',
            'phone' => 'nullable|string',
            'address' => 'nullable|string',
            'city' => 'nullable|string',
            'country' => 'nullable|string',
            'postal_code' => 'nullable|string',
        ]);

        Client::create($request->all());
        return redirect()->route('invoices.clients')->with('success', 'Client créé avec succès!');
    }

    public function clientsDestroy(Client $client)
    {
        try {
            $client->delete();
            return redirect()->route('invoices.clients')->with('success', 'Client supprimé!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Impossible de supprimer ce client!');
        }
    }
}
