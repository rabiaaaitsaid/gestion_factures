@extends('layouts.invoices')

@section('title', 'Gestion des Clients')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">Gestion des Clients</h3>
                    <a href="{{ route('invoices.index') }}" class="btn btn-secondary btn-sm">
                        <i class="fas fa-arrow-left"></i> Retour aux Factures
                    </a>
                </div>
                
                <div class="card-body">
                    <!-- Messages -->
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    @if(session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif

                    <!-- Add Client Form -->
                    <div class="mb-4">
                        <h5>Ajouter un Nouveau Client</h5>
                        <form action="{{ route('invoices.clients.store') }}" method="POST" class="row">
                            @csrf
                            <div class="col-md-3">
                                <input type="text" name="name" class="form-control" placeholder="Nom *" required>
                            </div>
                            <div class="col-md-3">
                                <input type="email" name="email" class="form-control" placeholder="Email *" required>
                            </div>
                            <div class="col-md-2">
                                <input type="text" name="phone" class="form-control" placeholder="Téléphone">
                            </div>
                            <div class="col-md-3">
                                <input type="text" name="address" class="form-control" placeholder="Adresse">
                            </div>
                            <div class="col-md-1">
                                <button type="submit" class="btn btn-primary w-100">Ajouter</button>
                            </div>
                        </form>
                    </div>

                    <hr>

                    <!-- Clients List -->
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th>Nom</th>
                                    <th>Email</th>
                                    <th>Téléphone</th>
                                    <th>Adresse</th>
                                    <th>Ville</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($clients as $client)
                                    <tr>
                                        <td>{{ $client->name }}</td>
                                        <td>{{ $client->email }}</td>
                                        <td>{{ $client->phone ?? '-' }}</td>
                                        <td>{{ $client->address ?? '-' }}</td>
                                        <td>{{ $client->city ?? '-' }}</td>
                                        <td>
                                            <form action="{{ route('invoices.clients.destroy', $client->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce client?')" title="Supprimer">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center">Aucun client trouvé.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{ $clients->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

