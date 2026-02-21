@extends('layouts.invoices')

@section('title', 'Facture #' . $invoice->invoice_number)

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">Facture {{ $invoice->invoice_number }}</h3>
                    <div>
                        <a href="{{ route('invoices.index') }}" class="btn btn-secondary btn-sm">
                            <i class="fas fa-arrow-left"></i> Retour
                        </a>
                        <a href="{{ route('invoices.edit', $invoice->id) }}" class="btn btn-warning btn-sm">
                            <i class="fas fa-edit"></i> Modifier
                        </a>
                        <form action="{{ route('invoices.destroy', $invoice->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Êtes-vous sûr?')">
                                <i class="fas fa-trash"></i> Supprimer
                            </button>
                        </form>
                    </div>
                </div>
                
                <div class="card-body">
                    <!-- Messages -->
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    <div class="row invoice-info">
                        <div class="col-md-6">
                            <h5>Informations Client</h5>
                            <p>
                                <strong>{{ $invoice->client->name }}</strong><br>
                                {{ $invoice->client->email }}<br>
                                @if($invoice->client->phone)
                                    {{ $invoice->client->phone }}<br>
                                @endif
                                @if($invoice->client->address)
                                    {{ $invoice->client->address }}<br>
                                @endif
                                @if($invoice->client->city)
                                    {{ $invoice->client->postal_code }} {{ $invoice->client->city }}
                                @endif
                            </p>
                        </div>
                        <div class="col-md-6 text-md-right">
                            <h5>Détails de la Facture</h5>
                            <p>
                                <strong>Numéro:</strong> {{ $invoice->invoice_number }}<br>
                                <strong>Date:</strong> {{ \Carbon\Carbon::parse($invoice->invoice_date)->format('d/m/Y') }}<br>
                                <strong>Échéance:</strong> {{ $invoice->due_date ? \Carbon\Carbon::parse($invoice->due_date)->format('d/m/Y') : '-' }}<br>
                                <strong>Statut:</strong> 
                                <span class="badge bg-{{ $invoice->status === 'paid' ? 'success' : ($invoice->status === 'overdue' ? 'danger' : ($invoice->status === 'sent' ? 'info' : 'secondary')) }}">
                                    {{ $invoice->status_label }}
                                </span>
                            </p>
                            
                            <!-- Change Status Form -->
                            <form action="{{ route('invoices.updateStatus', $invoice->id) }}" method="POST" class="mt-2">
                                @csrf
                                @method('PATCH')
                                <div class="input-group input-group-sm">
                                    <select name="status" class="form-control">
                                        <option value="draft" {{ $invoice->status == 'draft' ? 'selected' : '' }}>Brouillon</option>
                                        <option value="sent" {{ $invoice->status == 'sent' ? 'selected' : '' }}>Envoyée</option>
                                        <option value="paid" {{ $invoice->status == 'paid' ? 'selected' : '' }}>Payée</option>
                                        <option value="overdue" {{ $invoice->status == 'overdue' ? 'selected' : '' }}>En retard</option>
                                        <option value="cancelled" {{ $invoice->status == 'cancelled' ? 'selected' : '' }}>Annulée</option>
                                    </select>
                                    <div class="input-group-append">
                                        <button type="submit" class="btn btn-outline-secondary">Changer</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <hr>

                    <!-- Articles -->
                    <h5>Articles</h5>
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Description</th>
                                    <th class="text-center">Quantité</th>
                                    <th class="text-right">Prix Unitaire</th>
                                    <th class="text-right">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($invoice->items as $item)
                                    <tr>
                                        <td>{{ $item->description }}</td>
                                        <td class="text-center">{{ $item->quantity }}</td>
                                        <td class="text-right">{{ number_format($item->unit_price, 2, ',', ' ') }} €</td>
                                        <td class="text-right">{{ number_format($item->total, 2, ',', ' ') }} €</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Totals -->
                    <div class="row">
                        <div class="col-md-5 offset-md-7">
                            <table class="table table-sm">
                                <tr>
                                    <th class="text-right">Sous-total:</th>
                                    <td class="text-right">{{ number_format($invoice->subtotal, 2, ',', ' ') }} €</td>
                                </tr>
                                <tr>
                                    <th class="text-right">TVA ({{ $invoice->tax_rate }}%):</th>
                                    <td class="text-right">{{ number_format($invoice->tax_amount, 2, ',', ' ') }} €</td>
                                </tr>
                                @if($invoice->discount > 0)
                                <tr>
                                    <th class="text-right">Remise:</th>
                                    <td class="text-right">-{{ number_format($invoice->discount, 2, ',', ' ') }} €</td>
                                </tr>
                                @endif
                                <tr>
                                    <th class="text-right"><strong>Total:</strong></th>
                                    <td class="text-right"><strong>{{ number_format($invoice->total, 2, ',', ' ') }} €</strong></td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    @if($invoice->notes)
                    <hr>
                    <h5>Notes</h5>
                    <p>{{ $invoice->notes }}</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

