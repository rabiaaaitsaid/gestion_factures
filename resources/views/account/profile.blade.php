@extends('layouts.invoices')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2><i class="fas fa-user-circle"></i> Mon Compte</h2>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="row">
                <!-- Profil utilisateur -->
                <div class="col-md-6 mb-4">
                    <div class="card shadow-sm">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0"><i class="fas fa-user"></i> Informations du compte</h5>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('account.profile.update') }}" method="POST">
                                @csrf
                                @method('PUT')
                                
                                <div class="mb-3">
                                    <label for="name" class="form-label">Nom</label>
                                    <input type="text" class="form-control" id="name" name="name" value="{{ old('name', isset($user) ? $user->name : '') }}" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" class="form-control" id="email" name="email" value="{{ old('email', isset($user) ? $user->email : '') }}" required>
                                </div>
                                
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save"></i> Mettre à jour le profil
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Informations entreprise -->
                <div class="col-md-6 mb-4">
                    <div class="card shadow-sm">
                        <div class="card-header bg-success text-white">
                            <h5 class="mb-0"><i class="fas fa-building"></i> Informations de l'entreprise</h5>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('account.company.update') }}" method="POST">
                                @csrf
                                
                                <div class="mb-3">
                                    <label for="company_name" class="form-label">Nom de l'entreprise</label>
                                    <input type="text" class="form-control" id="company_name" name="company_name" value="{{ old('company_name', isset($company) ? ($company->name ?? '') : '') }}" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="company_email" class="form-label">Email de l'entreprise</label>
                                    <input type="email" class="form-control" id="company_email" name="company_email" value="{{ old('company_email', isset($company) ? ($company->email ?? '') : '') }}">
                                </div>
                                
                                <div class="mb-3">
                                    <label for="company_phone" class="form-label">Téléphone</label>
                                    <input type="text" class="form-control" id="company_phone" name="company_phone" value="{{ old('company_phone', isset($company) ? ($company->phone ?? '') : '') }}">
                                </div>
                                
                                <div class="mb-3">
                                    <label for="company_address" class="form-label">Adresse</label>
                                    <textarea class="form-control" id="company_address" name="company_address" rows="2">{{ old('company_address', isset($company) ? ($company->address ?? '') : '') }}</textarea>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="company_city" class="form-label">Ville</label>
                                        <input type="text" class="form-control" id="company_city" name="company_city" value="{{ old('company_city', isset($company) ? ($company->city ?? '') : '') }}">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="company_country" class="form-label">Pays</label>
                                        <input type="text" class="form-control" id="company_country" name="company_country" value="{{ old('company_country', isset($company) ? ($company->country ?? '') : '') }}">
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="company_postal_code" class="form-label">Code postal</label>
                                        <input type="text" class="form-control" id="company_postal_code" name="company_postal_code" value="{{ old('company_postal_code', isset($company) ? ($company->postal_code ?? '') : '') }}">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="company_tax_number" class="form-label">Numéro fiscal</label>
                                        <input type="text" class="form-control" id="company_tax_number" name="company_tax_number" value="{{ old('company_tax_number', isset($company) ? ($company->tax_number ?? '') : '') }}">
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="company_registration_number" class="form-label">Numéro d'immatriculation</label>
                                    <input type="text" class="form-control" id="company_registration_number" name="company_registration_number" value="{{ old('company_registration_number', isset($company) ? ($company->registration_number ?? '') : '') }}">
                                </div>
                                
                                <button type="submit" class="btn btn-success">
                                    <i class="fas fa-save"></i> Enregistrer les informations
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
