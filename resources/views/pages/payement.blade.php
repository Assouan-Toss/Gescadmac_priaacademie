<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paiements et Facturation - Cours de Langues</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #f5f7fa;
            color: #333;
            line-height: 1.6;
        }
        
        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 20px;
        }
        
        header {
            background: linear-gradient(135deg, #4a90e2, #357ABD);
            color: white;
            padding: 20px 0;
            border-radius: 10px;
            margin-bottom: 30px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        
        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 20px;
        }
        
        h1 {
            font-size: 28px;
            font-weight: 600;
        }
        
        .back-button {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            background-color: rgba(255, 255, 255, 0.2);
            color: white;
            text-decoration: none;
            border-radius: 5px;
            transition: background-color 0.3s;
        }
        
        .back-button:hover {
            background-color: rgba(255, 255, 255, 0.3);
        }
        
        .tabs {
            display: flex;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            margin-bottom: 20px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .tab {
            padding: 15px 25px;
            cursor: pointer;
            transition: background-color 0.3s;
            font-weight: 500;
            border-bottom: 3px solid transparent;
        }
        
        .tab.active {
            background-color: #f0f7ff;
            border-bottom: 3px solid #4a90e2;
            color: #4a90e2;
        }
        
        .tab:hover:not(.active) {
            background-color: #f9f9f9;
        }
        
        .tab-content {
            display: none;
        }
        
        .tab-content.active {
            display: block;
        }
        
        .controls {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
            flex-wrap: wrap;
            gap: 15px;
        }
        
        .search-box {
            flex: 1;
            min-width: 300px;
            position: relative;
        }
        
        .search-box input {
            width: 100%;
            padding: 12px 15px 12px 40px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
            transition: border-color 0.3s;
        }
        
        .search-box input:focus {
            border-color: #4a90e2;
            outline: none;
        }
        
        .search-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #777;
        }
        
        .filter-controls {
            display: flex;
            gap: 15px;
        }
        
        select, input[type="date"] {
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
            background-color: white;
            cursor: pointer;
        }
        
        .stats-cards {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.05);
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            transition: transform 0.3s, box-shadow 0.3s;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.1);
        }
        
        .stat-number {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 5px;
        }
        
        .stat-label {
            font-size: 14px;
            color: #666;
        }
        
        .total-revenue { border-top: 4px solid #4a90e2; }
        .pending-payments { border-top: 4px solid #e74c3c; }
        .paid-this-month { border-top: 4px solid #2ecc71; }
        .overdue-payments { border-top: 4px solid #f39c12; }
        
        .payments-table, .invoices-table {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.05);
            margin-bottom: 30px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        thead {
            background-color: #4a90e2;
            color: white;
        }
        
        th {
            padding: 15px;
            text-align: left;
            font-weight: 600;
        }
        
        tbody tr {
            border-bottom: 1px solid #eee;
            transition: background-color 0.2s;
        }
        
        tbody tr:hover {
            background-color: #f9f9f9;
        }
        
        td {
            padding: 15px;
        }
        
        .student-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .student-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: #4a90e2;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
        }
        
        .course-badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            color: white;
        }
        
        .badge-anglais { background-color: #4a90e2; }
        .badge-espagnol { background-color: #e74c3c; }
        .badge-allemand { background-color: #2ecc71; }
        .badge-francais { background-color: #9b59b6; }
        .badge-italien { background-color: #f39c12; }
        .badge-portugais { background-color: #1abc9c; }
        .badge-chinois { background-color: #d35400; }
        .badge-japonais { background-color: #c0392b; }
        .badge-russe { background-color: #7f8c8d; }
        .badge-arabe { background-color: #16a085; }
        
        .payment-status {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        
        .status-paid {
            background-color: #e8f5e9;
            color: #2e7d32;
        }
        
        .status-pending {
            background-color: #fff3e0;
            color: #ef6c00;
        }
        
        .status-overdue {
            background-color: #ffebee;
            color: #c62828;
        }
        
        .invoice-status {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        
        .invoice-sent {
            background-color: #e3f2fd;
            color: #1565c0;
        }
        
        .invoice-paid {
            background-color: #e8f5e9;
            color: #2e7d32;
        }
        
        .invoice-overdue {
            background-color: #ffebee;
            color: #c62828;
        }
        
        .action-buttons {
            display: flex;
            gap: 8px;
        }
        
        .btn {
            padding: 8px 12px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            transition: background-color 0.3s;
        }
        
        .btn-view {
            background-color: #2196f3;
            color: white;
        }
        
        .btn-edit {
            background-color: #ff9800;
            color: white;
        }
        
        .btn-payment {
            background-color: #4caf50;
            color: white;
        }
        
        .btn-download {
            background-color: #607d8b;
            color: white;
        }
        
        .btn-send {
            background-color: #9c27b0;
            color: white;
        }
        
        .btn:hover {
            opacity: 0.9;
        }
        
        .pagination {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-top: 20px;
        }
        
        .pagination button {
            padding: 8px 15px;
            border: 1px solid #ddd;
            background-color: white;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        
        .pagination button.active {
            background-color: #4a90e2;
            color: white;
            border-color: #4a90e2;
        }
        
        .pagination button:hover:not(.active) {
            background-color: #f5f5f5;
        }
        
        .empty-state {
            text-align: center;
            padding: 40px;
            color: #666;
        }
        
        .empty-state i {
            font-size: 48px;
            margin-bottom: 15px;
            color: #ccc;
        }
        
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }
        
        .modal-content {
            background-color: white;
            border-radius: 10px;
            width: 90%;
            max-width: 800px;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
        }
        
        .modal-header {
            padding: 20px;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .modal-header h2 {
            margin: 0;
            color: #333;
        }
        
        .close-modal {
            background: none;
            border: none;
            font-size: 24px;
            cursor: pointer;
            color: #777;
        }
        
        .modal-body {
            padding: 20px;
        }
        
        .invoice-preview {
            border: 1px solid #eee;
            border-radius: 8px;
            padding: 25px;
            background: white;
            margin-bottom: 20px;
        }
        
        .invoice-header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
        }
        
        .invoice-logo {
            font-size: 24px;
            font-weight: bold;
            color: #4a90e2;
        }
        
        .invoice-details {
            text-align: right;
        }
        
        .invoice-title {
            font-size: 28px;
            font-weight: bold;
            margin-bottom: 5px;
            color: #333;
        }
        
        .invoice-info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-bottom: 30px;
        }
        
        .invoice-from, .invoice-to {
            padding: 15px;
            background: #f9f9f9;
            border-radius: 5px;
        }
        
        .invoice-items {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        
        .invoice-items th {
            background: #f5f5f5;
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
            color: #333;
        }
        
        .invoice-items td {
            padding: 12px 15px;
            border-bottom: 1px solid #eee;
        }
        
        .invoice-totals {
            width: 300px;
            margin-left: auto;
        }
        
        .invoice-totals table {
            width: 100%;
        }
        
        .invoice-totals td {
            padding: 8px 0;
        }
        
        .invoice-totals .total-row {
            font-weight: bold;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
        
        .payment-methods {
            margin-top: 20px;
        }
        
        .payment-methods h3 {
            margin-bottom: 15px;
        }
        
        .payment-options {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }
        
        .payment-option {
            flex: 1;
            min-width: 150px;
            border: 1px solid #ddd;
            border-radius: 5px;
            padding: 15px;
            text-align: center;
            cursor: pointer;
            transition: border-color 0.3s;
        }
        
        .payment-option.selected {
            border-color: #4a90e2;
            background-color: #f0f7ff;
        }
        
        .payment-option i {
            font-size: 24px;
            margin-bottom: 10px;
            display: block;
        }
        
        .form-group {
            margin-bottom: 15px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
        }
        
        .form-group input, .form-group select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        
        .form-row {
            display: flex;
            gap: 15px;
        }
        
        .form-row .form-group {
            flex: 1;
        }
        
        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }
            
            .controls {
                flex-direction: column;
            }
            
            .filter-controls {
                flex-direction: column;
            }
            
            table {
                display: block;
                overflow-x: auto;
            }
            
            .action-buttons {
                flex-direction: column;
            }
            
            .invoice-info {
                grid-template-columns: 1fr;
            }
            
            .invoice-header {
                flex-direction: column;
                gap: 20px;
            }
            
            .invoice-details {
                text-align: left;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <div class="header-content">
                <h1>Paiements et Facturation</h1>
                <a href="/dashboard" class="back-button">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                        <path fill-rule="evenodd" d="M15 8a.5.5 0 0 0-.5-.5H2.707l3.147-3.146a.5.5 0 1 0-.708-.708l-4 4a.5.5 0 0 0 0 .708l4 4a.5.5 0 0 0 .708-.708L2.707 8.5H14.5A.5.5 0 0 0 15 8z"/>
                    </svg>
                    Retour
                </a>
            </div>
        </header>
        
        <div class="tabs">
            <div class="tab active" data-tab="payments">Paiements</div>
            <div class="tab" data-tab="invoices">Reçus</div>
            <div class="tab" data-tab="new-invoice">Nouveau Reçu</div>
        </div>
        
        <!-- Onglet Paiements -->
        <div class="tab-content active" id="payments-tab">
            <div class="controls">
                <div class="search-box">
                    <span class="search-icon">🔍</span>
                    <input type="text" id="searchPayments" placeholder="Rechercher un étudiant...">
                </div>
                <div class="filter-controls">
                    <select id="paymentStatusFilter">
                        <option value="">Tous les statuts</option>
                        <option value="paid">Payé</option>
                        <option value="pending">En attente</option>
                        <option value="overdue">En retard</option>
                    </select>
                    <select id="paymentCourseFilter">
                        <option value="">Tous les cours</option>
                        <option value="anglais">Anglais</option>
                        <option value="espagnol">Espagnol</option>
                        <option value="allemand">Allemand</option>
                        <option value="francais">Français</option>
                    </select>
                    <input type="date" id="paymentDateFilter">
                </div>
            </div>
            
            <div class="stats-cards">
                <div class="stat-card total-revenue">
                    <div class="stat-number" id="totalRevenue">0 FCFA</div>
                    <div class="stat-label">Revenu total</div>
                </div>
                <div class="stat-card pending-payments">
                    <div class="stat-number" id="pendingPayments">0</div>
                    <div class="stat-label">Paiements en attente</div>
                </div>
                <div class="stat-card paid-this-month">
                    <div class="stat-number" id="paidThisMonth">0 FCFA</div>
                    <div class="stat-label">Payé ce mois</div>
                </div>
                <div class="stat-card overdue-payments">
                    <div class="stat-number" id="overduePayments">0</div>
                    <div class="stat-label">Paiements en retard</div>
                </div>
            </div>
            
            <div class="payments-table">
                <table>
                    <thead>
                        <tr>
                            <th>Étudiant</th>
                            <th>Cours</th>
                            <th>Date d'échéance</th>
                            <th>Montant</th>
                            <th>Statut</th>
                            <th>Méthode</th>
                            <th>Référence</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="paymentsTableBody">
                        <!-- Les données seront insérées ici par JavaScript -->
                    </tbody>
                </table>
            </div>
            
            <div class="pagination">
                <button class="active">1</button>
                <button>2</button>
                <button>3</button>
                <button>→</button>
            </div>
        </div>
        
        <!-- Onglet Factures -->
        <div class="tab-content" id="invoices-tab">
            <div class="controls">
                <div class="search-box">
                    <span class="search-icon">🔍</span>
                    <input type="text" id="searchInvoices" placeholder="Rechercher une facture, un étudiant...">
                </div>
                <div class="filter-controls">
                    <select id="invoiceStatusFilter">
                        <option value="">Tous les statuts</option>
                        <option value="sent">Envoyée</option>
                        <option value="paid">Payée</option>
                        <option value="overdue">En retard</option>
                    </select>
                    <input type="date" id="invoiceDateFilter">
                </div>
            </div>
            
            <div class="invoices-table">
                <table>
                    <thead>
                        <tr>
                            <th>Numéro</th>
                            <th>Étudiant</th>
                            <th>Date</th>
                            <th>Échéance</th>
                            <th>Montant</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="invoicesTableBody">
                        <!-- Les données seront insérées ici par JavaScript -->
                    </tbody>
                </table>
            </div>
            
            <div class="pagination">
                <button class="active">1</button>
                <button>2</button>
                <button>3</button>
                <button>→</button>
            </div>
        </div>
        
        <!-- Onglet Nouvelle Facture -->
        <div class="tab-content" id="new-invoice-tab">
            <div class="invoice-preview">
                <div class="invoice-header">
                    <div class="invoice-logo">Gescadmac</div>
                    <div class="invoice-details">
                        <div class="invoice-title">Reçu</div>
                        <div>N° <span id="invoiceNumberPreview">INV-2023-001</span></div>
                        <div>Date: <span id="invoiceDatePreview">01/11/2023</span></div>
                    </div>
                </div>
                
                <div class="invoice-info">
                    <div class="invoice-from">
                        <h3>De:</h3>
                        <p>Gescadmac<br>
                        123 Avenue de zorrobar<br>
                        75008 lomé, Togo<br>
                        contact@ecole-langues.fr<br>
                        +228 90 00 00 00</p>
                    </div>
                    <div class="invoice-to">
                        <h3>À:</h3>
                        <p id="studentDetailsPreview">Sélectionnez un étudiant</p>
                    </div>
                </div>
                
                <table class="invoice-items">
                    <thead>
                        <tr>
                            <th>Description</th>
                            <th>Quantité</th>
                            <th>Prix unitaire</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody id="invoiceItemsPreview">
                        <tr>
                            <td colspan="4" style="text-align: center;">Aucun article ajouté</td>
                        </tr>
                    </tbody>
                </table>
                
                <div class="invoice-totals">
                    <table>
                        <tr>
                            <td>Sous-total:</td>
                            <td id="subtotalPreview">0,00 FCFA</td>
                        </tr>
                        <tr>
                            <td>TVA (20%):</td>
                            <td id="taxPreview">0,00 FCFA</td>
                        </tr>
                        <tr class="total-row">
                            <td>Total:</td>
                            <td id="totalPreview">0,00 FCFA</td>
                        </tr>
                    </table>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="studentSelect">Étudiant</label>
                    <select id="studentSelect">
                        <option value="">Sélectionnez un étudiant</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="invoiceDate">Date de facturation</label>
                    <input type="date" id="invoiceDate" value="">
                </div>
            </div>
            
            <div class="form-group">
                <label for="invoiceItems">Cours</label>
                <div id="invoiceItemsContainer">
                    <div class="invoice-item form-row">
                        <div class="form-group" style="flex: 2;">
                            <input type="text" placeholder="Description" class="item-description">
                        </div>
                        <div class="form-group">
                            <input type="number" placeholder="Quantité" class="item-quantity" value="1" min="1">
                        </div>
                        <div class="form-group">
                            <input type="number" placeholder="Prix unitaire (FCFA)" class="item-price" min="0" step="0.01">
                        </div>
                        <div class="form-group" style="flex: 0.5;">
                            <button class="btn btn-payment" onclick="addInvoiceItem()">+</button>
                        </div>
                    </div>
                </div>
            </div>
            
            <div style="display: flex; gap: 10px; margin-top: 20px;">
                <button class="btn btn-payment" onclick="generateInvoice()">Générer le reçu</button>
                <button class="btn btn-download" onclick="downloadInvoice()">Télécharger PDF</button>
                <button class="btn btn-send" onclick="sendInvoice()">Envoyer par email</button>
            </div>
        </div>
    </div>

    <!-- Modal de détails de paiement -->
    <div class="modal" id="paymentModal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Détails du Paiement</h2>
                <button class="close-modal">&times;</button>
            </div>
            <div class="modal-body">
                <div class="invoice-preview">
                    <div class="invoice-header">
                        <div class="invoice-logo">GESCADMAC</div>
                        <div class="invoice-details">
                            <div class="invoice-title">REÇU DE PAIEMENT</div>
                            <div>N° <span id="receiptNumber">RC-2023-001</span></div>
                            <div>Date: <span id="receiptDate">01/11/2023</span></div>
                        </div>
                    </div>
                    
                    <div class="invoice-info">
                        <div class="invoice-from">
                            <h3>De:</h3>
                            <p>Gescadmac<br>
                            123 Avenue des Champs-Élysées<br>
                            75008 Paris, France</p>
                        </div>
                        <div class="invoice-to">
                            <h3>À:</h3>
                            <p id="receiptStudentDetails">Marie Dubois<br>
                            marie.dubois@email.com</p>
                        </div>
                    </div>
                    
                    <table class="invoice-items">
                        <thead>
                            <tr>
                                <th>Description</th>
                                <th>Montant</th>
                            </tr>
                        </thead>
                        <tbody id="receiptItems">
                            <!-- Détails du reçu -->
                        </tbody>
                    </table>
                    
                    <div class="invoice-totals">
                        <table>
                            <tr class="total-row">
                                <td>Total payé:</td>
                                <td id="receiptTotal">360,00 FCFA</td>
                            </tr>
                        </table>
                    </div>
                    
                    <div class="payment-methods">
                        <h3>Méthode de paiement</h3>
                        <div id="receiptPaymentMethod">Carte bancaire</div>
                        <div id="receiptPaymentReference">Référence: PAY-00123</div>
                    </div>
                </div>
                
                <div style="display: flex; gap: 10px; margin-top: 20px;">
                    <button class="btn btn-download" onclick="downloadReceipt()">Télécharger le reçu</button>
                    <button class="btn btn-send" onclick="sendReceipt()">Envoyer le reçu</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Données des paiements
        const payments = [
            {
                id: 1,
                student: {
                    name: "Séwodo Gisele",
                    email: "gisele@email.com"
                },
                course: "anglais",
                dueDate: "2023-10-25",
                amount: "36000 FCFA",
                status: "paid",
                method: "Carte",
                reference: "PAY-00123",
                paymentDate: "2023-10-20"
            },
            {
                id: 2,
                student: {
                    name: "TEVI josué",
                    email: "josué@email.com"
                },
                course: "Allemand",
                dueDate: "2023-11-05",
                amount: "40080 FCFA",
                status: "pending",
                method: "",
                reference: "",
                paymentDate: ""
            },
            {
                id: 3,
                student: {
                    name: "ALASSANI fati",
                    email: "alassanit@email.com"
                },
                course: "allemand",
                dueDate: "2023-10-15",
                amount: "30000 FCFA",
                status: "paid",
                method: "Virement",
                reference: "PAY-00124",
                paymentDate: "2023-10-10"
            },
            {
                id: 4,
                student: {
                    name: "Klanlenou Arnaud",
                    email: "arnaud.moreau@email.com"
                },
                course: "francais",
                dueDate: "2023-10-29",
                amount: "30000 FCFA",
                status: "overdue",
                method: "",
                reference: "",
                paymentDate: ""
            },
            {
                id: 5,
                student: {
                    name: "BOSSRO Emmanuel",
                    email: "emmanuel@email.com"
                },
                course: "italien",
                dueDate: "2023-11-10",
                amount: "42000 FCFA",
                status: "paid",
                method: "Carte",
                reference: "PAY-00167",
                paymentDate: "2023-10-25"
            }
        ];

        // Données des factures
        const invoices = [
            {
                id: 1,
                number: "INV-2023-001",
                student: {
                    name: "SEWODO Gisele",
                    email: "gisele@gmail.com"
                },
                date: "2023-10-01",
                dueDate: "2023-10-25",
                amount: "30060 FCFA",
                status: "paid",
                items: [
                    { description: "Cours d'anglais - Débutant (12 semaines)", quantity: 1, price: 300 },
                    { description: "Frais d'inscription", quantity: 1, price: 60 }
                ]
            },
            {
                id: 2,
                number: "INV-2023-002",
                student: {
                    name: "TEVI Josué",
                    email: "josué@email.com"
                },
                date: "2023-10-05",
                dueDate: "2023-11-05",
                amount: "48000 FCFA",
                status: "sent",
                items: [
                    { description: "Cours d'espagnol - Intermédiaire (16 semaines)", quantity: 1, price: 420 },
                    { description: "Frais d'inscription", quantity: 1, price: 60 }
                ]
            },
            {
                id: 3,
                number: "INV-2023-003",
                student: {
                    name: "ALASSANI Fati",
                    email: "alassanit@email.com"
                },
                date: "2023-09-20",
                dueDate: "2023-10-15",
                amount: "60000 FCFA",
                status: "paid",
                items: [
                    { description: "Cours d'allemand - Avancé (20 semaines)", quantity: 1, price: 540 },
                    { description: "Frais d'inscription", quantity: 1, price: 60 }
                ]
            }
        ];

        // Données des étudiants pour le formulaire de facturation
        const students = [
            { id: 1, name: "Séwodo Gisele", email: "marie.dubois@email.com", course: "anglais" },
            { id: 2, name: "TEVI josué", email: "jean.martin@email.com", course: "espagnol" },
            { id: 3, name: "ALASSANI fati", email: "sophie.lambert@email.com", course: "allemand" },
            { id: 4, name: "Klanlenou arnaud", email: "pierre.moreau@email.com", course: "francais" },
            { id: 5, name: "Lucie Petit", email: "lucie.petit@email.com", course: "italien" }
        ];

        // Fonction pour afficher les paiements dans le tableau
        function displayPayments(paymentsToDisplay) {
            const tableBody = document.getElementById('paymentsTableBody');
            tableBody.innerHTML = '';
            
            if (paymentsToDisplay.length === 0) {
                tableBody.innerHTML = `
                    <tr>
                        <td colspan="8" class="empty-state">
                            <div>💰</div>
                            <h3>Aucun paiement trouvé</h3>
                            <p>Aucun paiement ne correspond à vos critères de recherche.</p>
                        </td>
                    </tr>
                `;
                return;
            }
            
            paymentsToDisplay.forEach(payment => {
                const row = document.createElement('tr');
                
                // Formater les dates
                const dueDate = new Date(payment.dueDate);
                const formattedDueDate = dueDate.toLocaleDateString('fr-FR');
                
                // Déterminer le texte du statut
                let statusText = '';
                if (payment.status === 'paid') statusText = 'Payé';
                else if (payment.status === 'pending') statusText = 'En attente';
                else if (payment.status === 'overdue') statusText = 'En retard';
                
                // Initiales de l'étudiant pour l'avatar
                const initials = payment.student.name.split(' ').map(n => n[0]).join('');
                
                row.innerHTML = `
                    <td>
                        <div class="student-info">
                            <div class="student-avatar">${initials}</div>
                            <div>
                                <div>${payment.student.name}</div>
                                <div style="font-size: 12px; color: #666;">${payment.student.email}</div>
                            </div>
                        </div>
                    </td>
                    <td><span class="course-badge badge-${payment.course}">${payment.course.charAt(0).toUpperCase() + payment.course.slice(1)}</span></td>
                    <td>${formattedDueDate}</td>
                    <td>${payment.amount}</td>
                    <td><span class="payment-status status-${payment.status}">${statusText}</span></td>
                    <td>${payment.method || '-'}</td>
                    <td>${payment.reference || '-'}</td>
                    <td>
                        <div class="action-buttons">
                            <button class="btn btn-view" onclick="viewPayment(${payment.id})">Voir</button>
                            ${payment.status !== 'paid' ? `<button class="btn btn-payment" onclick="markAsPaid(${payment.id})">Marquer payé</button>` : ''}
                        </div>
                    </td>
                `;
                
                tableBody.appendChild(row);
            });
        }
        
        // Fonction pour afficher les factures dans le tableau
        function displayInvoices(invoicesToDisplay) {
            const tableBody = document.getElementById('invoicesTableBody');
            tableBody.innerHTML = '';
            
            if (invoicesToDisplay.length === 0) {
                tableBody.innerHTML = `
                    <tr>
                        <td colspan="7" class="empty-state">
                            <div>🧾</div>
                            <h3>Aucune facture trouvée</h3>
                            <p>Aucune facture ne correspond à vos critères de recherche.</p>
                        </td>
                    </tr>
                `;
                return;
            }
            
            invoicesToDisplay.forEach(invoice => {
                const row = document.createElement('tr');
                
                // Formater les dates
                const date = new Date(invoice.date);
                const dueDate = new Date(invoice.dueDate);
                const formattedDate = date.toLocaleDateString('fr-FR');
                const formattedDueDate = dueDate.toLocaleDateString('fr-FR');
                
                // Déterminer le texte du statut
                let statusText = '';
                if (invoice.status === 'paid') statusText = 'Payée';
                else if (invoice.status === 'sent') statusText = 'Envoyée';
                else if (invoice.status === 'overdue') statusText = 'En retard';
                
                row.innerHTML = `
                    <td>${invoice.number}</td>
                    <td>${invoice.student.name}</td>
                    <td>${formattedDate}</td>
                    <td>${formattedDueDate}</td>
                    <td>${invoice.amount}</td>
                    <td><span class="invoice-status invoice-${invoice.status}">${statusText}</span></td>
                    <td>
                        <div class="action-buttons">
                            <button class="btn btn-view" onclick="viewInvoice(${invoice.id})">Voir</button>
                            <button class="btn btn-download" onclick="downloadInvoicePdf(${invoice.id})">PDF</button>
                            <button class="btn btn-send" onclick="sendInvoiceEmail(${invoice.id})">Email</button>
                        </div>
                    </td>
                `;
                
                tableBody.appendChild(row);
            });
        }
        
        // Fonction pour mettre à jour les statistiques
        function updateStats() {
            const totalRevenue = payments
                .filter(p => p.status === 'paid')
                .reduce((sum, payment) => {
                    const amount = parseInt(payment.amount);
                    return sum + (isNaN(amount) ? 0 : amount);
                }, 0);
            
            const pendingPayments = payments.filter(p => p.status === 'pending').length;
            
            const paidThisMonth = payments
                .filter(p => p.status === 'paid' && p.paymentDate)
                .filter(p => {
                    const paymentDate = new Date(p.paymentDate);
                    const now = new Date();
                    return paymentDate.getMonth() === now.getMonth() && 
                           paymentDate.getFullYear() === now.getFullYear();
                })
                .reduce((sum, payment) => {
                    const amount = parseInt(payment.amount);
                    return sum + (isNaN(amount) ? 0 : amount);
                }, 0);
            
            const overduePayments = payments.filter(p => p.status === 'overdue').length;
            
            document.getElementById('totalRevenue').textContent = `${totalRevenue} FCFA`;
            document.getElementById('pendingPayments').textContent = pendingPayments;
            document.getElementById('paidThisMonth').textContent = `${paidThisMonth} FCFA`;
            document.getElementById('overduePayments').textContent = overduePayments;
        }
        
        // Fonction pour filtrer les paiements
        function filterPayments() {
            const statusFilter = document.getElementById('paymentStatusFilter').value;
            const courseFilter = document.getElementById('paymentCourseFilter').value;
            const dateFilter = document.getElementById('paymentDateFilter').value;
            const searchInput = document.getElementById('searchPayments').value.toLowerCase();
            
            const filteredPayments = payments.filter(payment => {
                const matchesStatus = !statusFilter || payment.status === statusFilter;
                const matchesCourse = !courseFilter || payment.course === courseFilter;
                const matchesDate = !dateFilter || payment.dueDate === dateFilter;
                const matchesSearch = !searchInput || 
                    payment.student.name.toLowerCase().includes(searchInput) ||
                    payment.reference.toLowerCase().includes(searchInput);
                
                return matchesStatus && matchesCourse && matchesDate && matchesSearch;
            });
            
            displayPayments(filteredPayments);
        }
        
        // Fonction pour filtrer les factures
        function filterInvoices() {
            const statusFilter = document.getElementById('invoiceStatusFilter').value;
            const dateFilter = document.getElementById('invoiceDateFilter').value;
            const searchInput = document.getElementById('searchInvoices').value.toLowerCase();
            
            const filteredInvoices = invoices.filter(invoice => {
                const matchesStatus = !statusFilter || invoice.status === statusFilter;
                const matchesDate = !dateFilter || invoice.date === dateFilter;
                const matchesSearch = !searchInput || 
                    invoice.student.name.toLowerCase().includes(searchInput) ||
                    invoice.number.toLowerCase().includes(searchInput);
                
                return matchesStatus && matchesDate && matchesSearch;
            });
            
            displayInvoices(filteredInvoices);
        }
        
        // Fonction pour afficher les détails d'un paiement
        function viewPayment(id) {
            const payment = payments.find(p => p.id === id);
            if (!payment) return;
            
            // Mettre à jour le contenu du modal
            document.getElementById('receiptNumber').textContent = `RC-2023-${id.toString().padStart(3, '0')}`;
            
            if (payment.paymentDate) {
                const paymentDate = new Date(payment.paymentDate);
                document.getElementById('receiptDate').textContent = paymentDate.toLocaleDateString('fr-FR');
            } else {
                document.getElementById('receiptDate').textContent = new Date().toLocaleDateString('fr-FR');
            }
            
            document.getElementById('receiptStudentDetails').innerHTML = `
                ${payment.student.name}<br>
                ${payment.student.email}
            `;
            
            // Mettre à jour les éléments du reçu
            const receiptItems = document.getElementById('receiptItems');
            receiptItems.innerHTML = `
                <tr>
                    <td>Cours de ${payment.course}</td>
                    <td>${payment.amount}</td>
                </tr>
            `;
            
            document.getElementById('receiptTotal').textContent = payment.amount;
            document.getElementById('receiptPaymentMethod').textContent = payment.method || 'Non spécifié';
            document.getElementById('receiptPaymentReference').textContent = payment.reference ? `Référence: ${payment.reference}` : 'Aucune référence';
            
            // Afficher le modal
            document.getElementById('paymentModal').style.display = 'flex';
        }
        
        // Fonction pour marquer un paiement comme payé
        function markAsPaid(id) {
            if (confirm("Marquer ce paiement comme payé ?")) {
                const payment = payments.find(p => p.id === id);
                payment.status = 'paid';
                payment.method = 'Carte';
                payment.reference = `PAY-${new Date().getTime().toString().slice(-6)}`;
                payment.paymentDate = new Date().toISOString().split('T')[0];
                
                filterPayments();
                updateStats();
                alert("Paiement marqué comme payé avec succès!");
            }
        }
        
        // Fonction pour afficher les détails d'une facture
        function viewInvoice(id) {
            const invoice = invoices.find(i => i.id === id);
            if (!invoice) return;
            
            // Pour cet exemple, nous utilisons le même modal que pour les paiements
            document.getElementById('receiptNumber').textContent = invoice.number;
            
            const invoiceDate = new Date(invoice.date);
            document.getElementById('receiptDate').textContent = invoiceDate.toLocaleDateString('fr-FR');
            
            document.getElementById('receiptStudentDetails').innerHTML = `
                ${invoice.student.name}<br>
                ${invoice.student.email}
            `;
            
            // Mettre à jour les éléments du reçu
            const receiptItems = document.getElementById('receiptItems');
            receiptItems.innerHTML = '';
            
            invoice.items.forEach(item => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${item.description}</td>
                    <td>${(item.quantity * item.price).toFixed(2)} FCFA</td>
                `;
                receiptItems.appendChild(row);
            });
            
            document.getElementById('receiptTotal').textContent = invoice.amount;
            document.getElementById('receiptPaymentMethod').textContent = 'Facture';
            document.getElementById('receiptPaymentReference').textContent = `Statut: ${invoice.status === 'paid' ? 'Payée' : 'En attente'}`;
            
            // Afficher le modal
            document.getElementById('paymentModal').style.display = 'flex';
        }
        
        // Fonction pour ajouter un élément à la facture
        function addInvoiceItem() {
            const container = document.getElementById('invoiceItemsContainer');
            const newItem = document.createElement('div');
            newItem.className = 'invoice-item form-row';
            newItem.innerHTML = `
                <div class="form-group" style="flex: 2;">
                    <input type="text" placeholder="Description" class="item-description">
                </div>
                <div class="form-group">
                    <input type="number" placeholder="Quantité" class="item-quantity" value="1" min="1">
                </div>
                <div class="form-group">
                    <input type="number" placeholder="Prix unitaire (€)" class="item-price" min="0" step="0.01">
                </div>
                <div class="form-group" style="flex: 0.5;">
                    <button class="btn" style="background-color: #f44336;" onclick="removeInvoiceItem(this)">-</button>
                </div>
            `;
            container.appendChild(newItem);
        }
        
        // Fonction pour supprimer un élément de la facture
        function removeInvoiceItem(button) {
            button.closest('.invoice-item').remove();
            updateInvoicePreview();
        }
        
        // Fonction pour mettre à jour l'aperçu de la facture
        function updateInvoicePreview() {
            const studentSelect = document.getElementById('studentSelect');
            const selectedStudent = students.find(s => s.id == studentSelect.value);
            
            if (selectedStudent) {
                document.getElementById('studentDetailsPreview').innerHTML = `
                    ${selectedStudent.name}<br>
                    ${selectedStudent.email}<br>
                    Cours: ${selectedStudent.course}
                `;
            }
            
            // Mettre à jour les éléments de la facture
            const itemsContainer = document.getElementById('invoiceItemsPreview');
            itemsContainer.innerHTML = '';
            
            let subtotal = 0;
            const itemElements = document.querySelectorAll('.invoice-item');
            
            itemElements.forEach(item => {
                const description = item.querySelector('.item-description').value;
                const quantity = parseFloat(item.querySelector('.item-quantity').value) || 0;
                const price = parseFloat(item.querySelector('.item-price').value) || 0;
                const total = quantity * price;
                
                if (description && quantity > 0 && price > 0) {
                    subtotal += total;
                    
                    const row = document.createElement('tr');
                    row.innerHTML = `
                        <td>${description}</td>
                        <td>${quantity}</td>
                        <td>${price.toFixed(2)} €</td>
                        <td>${total.toFixed(2)} €</td>
                    `;
                    itemsContainer.appendChild(row);
                }
            });
            
            if (itemsContainer.children.length === 0) {
                itemsContainer.innerHTML = `
                    <tr>
                        <td colspan="4" style="text-align: center;">Aucun article ajouté</td>
                    </tr>
                `;
            }
            
            const tax = subtotal * 0.2; // TVA 20%
            const total = subtotal + tax;
            
            document.getElementById('subtotalPreview').textContent = `${subtotal.toFixed(2)} FCFA`;
            document.getElementById('taxPreview').textContent = `${tax.toFixed(2)} FCFA`;
            document.getElementById('totalPreview').textContent = `${total.toFixed(2)} FCFA`;
        }
        
        // Fonction pour générer une facture
        function generateInvoice() {
            const studentSelect = document.getElementById('studentSelect');
            const invoiceDate = document.getElementById('invoiceDate').value;
            
            if (!studentSelect.value || !invoiceDate) {
                alert("Veuillez sélectionner un étudiant et une date de facturation");
                return;
            }
            
            const selectedStudent = students.find(s => s.id == studentSelect.value);
            const invoiceNumber = `INV-${new Date().getFullYear()}-${(invoices.length + 1).toString().padStart(3, '0')}`;
            
            // Ajouter la nouvelle facture
            const newInvoice = {
                id: invoices.length + 1,
                number: invoiceNumber,
                student: selectedStudent,
                date: invoiceDate,
                dueDate: new Date(new Date(invoiceDate).getTime() + 30 * 24 * 60 * 60 * 1000).toISOString().split('T')[0], // +30 jours
                amount: document.getElementById('totalPreview').textContent,
                status: "sent",
                items: []
            };
            
            // Récupérer les éléments de la facture
            const itemElements = document.querySelectorAll('.invoice-item');
            itemElements.forEach(item => {
                const description = item.querySelector('.item-description').value;
                const quantity = parseFloat(item.querySelector('.item-quantity').value) || 0;
                const price = parseFloat(item.querySelector('.item-price').value) || 0;
                
                if (description && quantity > 0 && price > 0) {
                    newInvoice.items.push({
                        description,
                        quantity,
                        price
                    });
                }
            });
            
            invoices.push(newInvoice);
            alert(`Facture ${invoiceNumber} générée avec succès!`);
            
            // Basculer vers l'onglet des factures
            switchTab('invoices');
            filterInvoices();
        }
        
        // Fonctions pour les actions (simulées)
        function downloadReceipt() {
            alert("Téléchargement du reçu en cours...");
        }
        
        function sendReceipt() {
            alert("Reçu envoyé par email!");
        }
        
        function downloadInvoice() {
            alert("Téléchargement de la facture en PDF...");
        }
        
        function sendInvoice() {
            alert("Facture envoyée par email!");
        }
        
        function downloadInvoicePdf(id) {
            alert(`Téléchargement de la facture ${id} en PDF...`);
        }
        
        function sendInvoiceEmail(id) {
            alert(`Facture ${id} envoyée par email!`);
        }
        
        // Fonction pour changer d'onglet
        function switchTab(tabName) {
            // Désactiver tous les onglets
            document.querySelectorAll('.tab').forEach(tab => {
                tab.classList.remove('active');
            });
            document.querySelectorAll('.tab-content').forEach(content => {
                content.classList.remove('active');
            });
            
            // Activer l'onglet sélectionné
            document.querySelector(`.tab[data-tab="${tabName}"]`).classList.add('active');
            document.getElementById(`${tabName}-tab`).classList.add('active');
        }
        
        // Initialisation
        document.addEventListener('DOMContentLoaded', () => {
            // Afficher les données initiales
            displayPayments(payments);
            displayInvoices(invoices);
            updateStats();
            
            // Remplir le sélecteur d'étudiants
            const studentSelect = document.getElementById('studentSelect');
            students.forEach(student => {
                const option = document.createElement('option');
                option.value = student.id;
                option.textContent = `${student.name} (${student.course})`;
                studentSelect.appendChild(option);
            });
            
            // Définir la date d'aujourd'hui comme date par défaut
            const today = new Date().toISOString().split('T')[0];
            document.getElementById('invoiceDate').value = today;
            document.getElementById('invoiceDatePreview').textContent = new Date().toLocaleDateString('fr-FR');
            
            // Ajout des écouteurs d'événements pour les filtres
            document.getElementById('paymentStatusFilter').addEventListener('change', filterPayments);
            document.getElementById('paymentCourseFilter').addEventListener('change', filterPayments);
            document.getElementById('paymentDateFilter').addEventListener('change', filterPayments);
            document.getElementById('searchPayments').addEventListener('input', filterPayments);
            
            document.getElementById('invoiceStatusFilter').addEventListener('change', filterInvoices);
            document.getElementById('invoiceDateFilter').addEventListener('change', filterInvoices);
            document.getElementById('searchInvoices').addEventListener('input', filterInvoices);
            
            // Gestion des onglets
            document.querySelectorAll('.tab').forEach(tab => {
                tab.addEventListener('click', () => {
                    switchTab(tab.getAttribute('data-tab'));
                });
            });
            
            // Gestion du modal
            document.querySelector('.close-modal').addEventListener('click', () => {
                document.getElementById('paymentModal').style.display = 'none';
            });
            
            // Mettre à jour l'aperçu de la facture lorsque les champs changent
            document.getElementById('studentSelect').addEventListener('change', updateInvoicePreview);
            document.getElementById('invoiceDate').addEventListener('change', function() {
                const date = new Date(this.value);
                document.getElementById('invoiceDatePreview').textContent = date.toLocaleDateString('fr-FR');
            });
            
            // Mettre à jour l'aperçu lorsque les éléments changent
            document.addEventListener('input', function(e) {
                if (e.target.classList.contains('item-description') || 
                    e.target.classList.contains('item-quantity') || 
                    e.target.classList.contains('item-price')) {
                    updateInvoicePreview();
                }
            });
            
            // Fermer le modal en cliquant en dehors
            window.addEventListener('click', (event) => {
                const modal = document.getElementById('paymentModal');
                if (event.target === modal) {
                    modal.style.display = 'none';
                }
            });
        });
    </script>
</body>
</html>