# Plan de création de la plateforme de gestion de factures

## Étape 1: Migrations (Base de données)
- [x] Créer migration pour la table `clients`
- [x] Créer migration pour la table `invoices`
- [x] Créer migration pour la table `invoice_items`

## Étape 2: Modèles (Models)
- [x] Créer modèle `Client`
- [x] Créer modèle `Invoice`
- [x] Créer modèle `InvoiceItem`

## Étape 3: Contrôleurs
- [x] Créer `InvoiceController`

## Étape 4: Routes
- [x] Ajouter les routes dans `web.php`

## Étape 5: Vues (Blade Templates)
- [x] Créer `resources/views/invoices/index.blade.php`
- [x] Créer `resources/views/invoices/create.blade.php`
- [x] Créer `resources/views/invoices/edit.blade.php`
- [x] Créer `resources/views/invoices/show.blade.php`
- [x] Créer `resources/views/invoices/clients.blade.php`

## Étape 6: Exécution
- [x] Exécuter les migrations
- [x] Tester l'application
