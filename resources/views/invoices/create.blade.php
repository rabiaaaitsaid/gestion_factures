@extends('layouts.invoices')

@section('title', 'Nouvelle Facture')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Créer une Nouvelle Facture</h3>
                </div>
                
                <div class="card-body">
                    @if($clients->isEmpty())
                        <div class="alert alert-warning">
                            Veuillez d'abord <a href="{{ route('invoices.clients') }}">créer un client</a> avant de créer une facture.
                        </div>
                    @else
                        <form action="{{ route('invoices.store') }}" method="POST" id="invoiceForm">
                            @csrf
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="invoice_number">Numéro de Facture</label>
                                        <input type="text" class="form-control" value="{{ $invoiceNumber }}" readonly>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="client_id">Client *</label>
                                        <select name="client_id" id="client_id" class="form-control" required>
                                            <option value="">Sélectionner un client</option>
                                            @foreach($clients as $client)
                                                <option value="{{ $client->id }}">{{ $client->name }} ({{ $client->email }})</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="invoice_date">Date de Facture *</label>
                                        <input type="date" name="invoice_date" id="invoice_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="due_date">Date d'Échéance</label>
                                        <input type="date" name="due_date" id="due_date" class="form-control">
                                    </div>
                                </div>
                            </div>

                            <hr>
                            <h5>Articles</h5>
                            
                            <div id="items-container">
                                <div class="item-row row mb-3">
                                    <div class="col-md-5">
                                        <input type="text" name="items[0][description]" class="form-control" placeholder="Description" required>
                                    </div>
                                    <div class="col-md-2">
                                        <input type="number" name="items[0][quantity]" class="form-control" placeholder="Qté" value="1" min="1" required>
                                    </div>
                                    <div class="col-md-3">
                                        <input type="number" name="items[0][unit_price]" class="form-control" placeholder="Prix unitaire" step="0.01" min="0" required>
                                    </div>
                                    <div class="col-md-2">
                                        <button type="button" class="btn btn-danger remove-item" disabled>
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                            
                            <button type="button" class="btn btn-secondary mb-3" id="add-item">
                                <i class="fas fa-plus"></i> Ajouter un article
                            </button>

                            <hr>

                            <div class="row">
                                <div class="col-md-6 offset-md-6">
                                    <div class="form-group row">
                                        <label class="col-sm-4">Sous-total:</label>
                                        <div class="col-sm-8">
                                            <span id="subtotal">0.00 €</span>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="tax_rate" class="col-sm-4">Taux de TVA (%):</label>
                                        <div class="col-sm-8">
                                            <input type="number" name="tax_rate" id="tax_rate" class="form-control" value="20" step="0.01" min="0" max="100">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-sm-4">TVA:</label>
                                        <div class="col-sm-8">
                                            <span id="tax-amount">0.00 €</span>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="discount" class="col-sm-4">Remise:</label>
                                        <div class="col-sm-8">
                                            <input type="number" name="discount" id="discount" class="form-control" value="0" step="0.01" min="0">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-sm-4"><strong>Total:</strong></label>
                                        <div class="col-sm-8">
                                            <strong><span id="total">0.00 €</span></strong>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="notes">Notes</label>
                                <textarea name="notes" id="notes" class="form-control" rows="3"></textarea>
                            </div>

                            <div class="form-group">
                                <button type="submit" class="btn btn-primary">Enregistrer la Facture</button>
                                <a href="{{ route('invoices.index') }}" class="btn btn-secondary">Annuler</a>
                            </div>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    let itemCount = 1;
    
    document.getElementById('add-item').addEventListener('click', function() {
        const container = document.getElementById('items-container');
        const newRow = document.createElement('div');
        newRow.className = 'item-row row mb-3';
        newRow.innerHTML = `
            <div class="col-md-5">
                <input type="text" name="items[${itemCount}][description]" class="form-control" placeholder="Description" required>
            </div>
            <div class="col-md-2">
                <input type="number" name="items[${itemCount}][quantity]" class="form-control quantity" placeholder="Qté" value="1" min="1" required>
            </div>
            <div class="col-md-3">
                <input type="number" name="items[${itemCount}][unit_price]" class="form-control unit-price" placeholder="Prix unitaire" step="0.01" min="0" required>
            </div>
            <div class="col-md-2">
                <button type="button" class="btn btn-danger remove-item">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        `;
        container.appendChild(newRow);
        itemCount++;
        attachEventListeners();
    });

    function attachEventListeners() {
        document.querySelectorAll('.remove-item').forEach(button => {
            button.addEventListener('click', function() {
                const rows = document.querySelectorAll('.item-row');
                if (rows.length > 1) {
                    this.closest('.item-row').remove();
                    calculateTotals();
                }
            });
        });

        document.querySelectorAll('.quantity, .unit-price').forEach(input => {
            input.addEventListener('input', calculateTotals);
        });
    }

    document.getElementById('tax_rate').addEventListener('input', calculateTotals);
    document.getElementById('discount').addEventListener('input', calculateTotals);

    function calculateTotals() {
        let subtotal = 0;
        document.querySelectorAll('.item-row').forEach(row => {
            const quantity = parseFloat(row.querySelector('.quantity').value) || 0;
            const unitPrice = parseFloat(row.querySelector('.unit-price').value) || 0;
            subtotal += quantity * unitPrice;
        });

        const taxRate = parseFloat(document.getElementById('tax_rate').value) || 0;
        const discount = parseFloat(document.getElementById('discount').value) || 0;
        
        const taxAmount = subtotal * (taxRate / 100);
        const total = subtotal + taxAmount - discount;

        document.getElementById('subtotal').textContent = subtotal.toFixed(2) + ' €';
        document.getElementById('tax-amount').textContent = taxAmount.toFixed(2) + ' €';
        document.getElementById('total').textContent = total.toFixed(2) + ' €';
    }

    attachEventListeners();
    calculateTotals();
</script>
@endpush
@endsection

