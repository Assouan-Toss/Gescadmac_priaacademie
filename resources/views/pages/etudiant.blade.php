<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Étudiants - Cours de Langues</title>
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
        
        select {
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
            background-color: white;
            cursor: pointer;
        }
        
        .add-student-btn {
            background-color: #4a90e2;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: background-color 0.3s;
        }
        
        .add-student-btn:hover {
            background-color: #357ABD;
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
        
        .total-students { border-top: 4px solid #4a90e2; }
        .total-payments { border-top: 4px solid #2ecc71; }
        .pending-payments { border-top: 4px solid #e74c3c; }
        .active-courses { border-top: 4px solid #9b59b6; }
        
        .students-table {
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
        
        .level-badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        
        .level-debutant {
            background-color: #e3f2fd;
            color: #1565c0;
        }
        
        .level-intermediaire {
            background-color: #e8f5e9;
            color: #2e7d32;
        }
        
        .level-avance {
            background-color: #fff3e0;
            color: #ef6c00;
        }
        
        .payment-status {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        
        .payment-paid {
            background-color: #e8f5e9;
            color: #2e7d32;
        }
        
        .payment-pending {
            background-color: #fff3e0;
            color: #ef6c00;
        }
        
        .payment-overdue {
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
        
        .btn-delete {
            background-color: #f44336;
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
            max-width: 600px;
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
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #333;
        }
        
        .form-group input,
        .form-group select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
            transition: border-color 0.3s;
        }
        
        .form-group input:focus,
        .form-group select:focus {
            border-color: #4a90e2;
            outline: none;
        }
        
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }
        
        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 20px;
        }
        
        .btn-cancel {
            background-color: #f5f5f5;
            color: #333;
        }
        
        .btn-submit {
            background-color: #4a90e2;
            color: white;
        }
        
        .payment-details {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-bottom: 20px;
        }
        
        .payment-detail-item {
            display: flex;
            flex-direction: column;
        }
        
        .payment-detail-label {
            font-size: 14px;
            color: #666;
            margin-bottom: 5px;
        }
        
        .payment-detail-value {
            font-weight: 600;
        }
        
        .payment-history {
            margin-top: 20px;
        }
        
        .payment-history h3 {
            margin-bottom: 15px;
            color: #333;
        }
        
        .payment-history-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .payment-history-table th,
        .payment-history-table td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }
        
        .payment-history-table th {
            background-color: #f5f5f5;
            font-weight: 600;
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
            
            .payment-details {
                grid-template-columns: 1fr;
            }
            
            .form-row {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <div class="header-content">
                <h1>Gestion des Étudiants</h1>
                <a href="/dashboard" class="back-button">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                        <path fill-rule="evenodd" d="M15 8a.5.5 0 0 0-.5-.5H2.707l3.147-3.146a.5.5 0 1 0-.708-.708l-4 4a.5.5 0 0 0 0 .708l4 4a.5.5 0 0 0 .708-.708L2.707 8.5H14.5A.5.5 0 0 0 15 8z"/>
                    </svg>
                    Retour
                </a>
            </div>
        </header>
        
        <div class="controls">
            <div class="search-box">
                <span class="search-icon">🔍</span>
                <input type="text" id="searchInput" placeholder="Rechercher un étudiant, un cours...">
            </div>
            <div class="filter-controls">
                <select id="courseFilter">
                    <option value="">Tous les cours</option>
                    <option value="anglais">Anglais</option>
                    <option value="espagnol">Espagnol</option>
                    <option value="allemand">Allemand</option>
                    <option value="francais">Français</option>
                    <option value="italien">Italien</option>
                    <option value="portugais">Portugais</option>
                    <option value="chinois">Chinois</option>
                    <option value="japonais">Japonais</option>
                    <option value="russe">Russe</option>
                    <option value="arabe">Arabe</option>
                </select>
                <select id="paymentFilter">
                    <option value="">Tous les statuts</option>
                    <option value="paid">Payé</option>
                    <option value="pending">En attente</option>
                    <option value="overdue">En retard</option>
                </select>
                <select id="levelFilter">
                    <option value="">Tous les niveaux</option>
                    <option value="debutant">Débutant</option>
                    <option value="intermediaire">Intermédiaire</option>
                    <option value="avance">Avancé</option>
                </select>
                <button class="add-student-btn" id="addStudentBtn">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                        <path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4z"/>
                    </svg>
                    Ajouter un étudiant
                </button>
            </div>
        </div>
        
        <div class="stats-cards">
            <div class="stat-card total-students">
                <div class="stat-number" id="totalStudents">0</div>
                <div class="stat-label">Étudiants inscrits</div>
            </div>
            <div class="stat-card total-payments">
                <div class="stat-number" id="totalPayments">0 FCFA</div>
                <div class="stat-label">Paiements ce mois</div>
            </div>
            <div class="stat-card pending-payments">
                <div class="stat-number" id="pendingPayments">0</div>
                <div class="stat-label">Paiements en attente</div>
            </div>
            <div class="stat-card active-courses">
                <div class="stat-number" id="activeCourses">0</div>
                <div class="stat-label">Cours actifs</div>
            </div>
        </div>
        
        <div class="students-table">
            <table>
                <thead>
                    <tr>
                        <th>Étudiant</th>
                        <th>Cours</th>
                        <th>Niveau</th>
                        <th>Durée du cours</th>
                        <th>Début</th>
                        <th>Fin</th>
                        <th>Paiement</th>
                        <th>Montant</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="studentsTableBody">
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

    <!-- Modal pour les détails de paiement -->
    <div class="modal" id="paymentModal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Détails du Paiement</h2>
                <button class="close-modal">&times;</button>
            </div>
            <div class="modal-body">
                <div class="payment-details">
                    <div class="payment-detail-item">
                        <span class="payment-detail-label">Étudiant</span>
                        <span class="payment-detail-value" id="modalStudentName">-</span>
                    </div>
                    <div class="payment-detail-item">
                        <span class="payment-detail-label">Cours</span>
                        <span class="payment-detail-value" id="modalCourse">-</span>
                    </div>
                    <div class="payment-detail-item">
                        <span class="payment-detail-label">Niveau</span>
                        <span class="payment-detail-value" id="modalLevel">-</span>
                    </div>
                    <div class="payment-detail-item">
                        <span class="payment-detail-label">Durée</span>
                        <span class="payment-detail-value" id="modalDuration">-</span>
                    </div>
                    <div class="payment-detail-item">
                        <span class="payment-detail-label">Statut du paiement</span>
                        <span class="payment-detail-value" id="modalPaymentStatus">-</span>
                    </div>
                    <div class="payment-detail-item">
                        <span class="payment-detail-label">Montant dû</span>
                        <span class="payment-detail-value" id="modalAmountDue">-</span>
                    </div>
                    <div class="payment-detail-item">
                        <span class="payment-detail-label">Date d'échéance</span>
                        <span class="payment-detail-value" id="modalDueDate">-</span>
                    </div>
                    <div class="payment-detail-item">
                        <span class="payment-detail-label">Dernier paiement</span>
                        <span class="payment-detail-value" id="modalLastPayment">-</span>
                    </div>
                </div>
                
                <div class="payment-history">
                    <h3>Historique des paiements</h3>
                    <table class="payment-history-table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Montant</th>
                                <th>Méthode</th>
                                <th>Référence</th>
                            </tr>
                        </thead>
                        <tbody id="paymentHistoryBody">
                            <!-- Historique des paiements -->
                        </tbody>
                    </table>
                </div>
                
                <div style="margin-top: 20px; display: flex; gap: 10px;">
                    <button class="btn btn-payment" id="markAsPaidBtn">Marquer comme payé</button>
                    <button class="btn btn-edit" id="sendReminderBtn">Envoyer un rappel</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal pour ajouter un étudiant -->
    <div class="modal" id="addStudentModal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Ajouter un étudiant</h2>
                <button class="close-modal">&times;</button>
            </div>
            <div class="modal-body">
                <form id="addStudentForm">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="studentName">Nom complet *</label>
                            <input type="text" id="studentName" required>
                        </div>
                        <div class="form-group">
                            <label for="studentEmail">Email *</label>
                            <input type="email" id="studentEmail" required>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="studentPhone">Téléphone</label>
                            <input type="tel" id="studentPhone">
                        </div>
                        <div class="form-group">
                            <label for="studentCourse">Cours *</label>
                            <select id="studentCourse" required>
                                <option value="">Sélectionner un cours</option>
                                <option value="anglais">Anglais</option>
                                <option value="espagnol">Espagnol</option>
                                <option value="allemand">Allemand</option>
                                <option value="francais">Français</option>
                                <option value="italien">Italien</option>
                                <option value="portugais">Portugais</option>
                                <option value="chinois">Chinois</option>
                                <option value="japonais">Japonais</option>
                                <option value="russe">Russe</option>
                                <option value="arabe">Arabe</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="studentLevel">Niveau *</label>
                            <select id="studentLevel" required>
                                <option value="">Sélectionner un niveau</option>
                                <option value="debutant">Débutant</option>
                                <option value="intermediaire">Intermédiaire</option>
                                <option value="avance">Avancé</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="courseDuration">Durée du cours *</label>
                            <select id="courseDuration" required>
                                <option value="">Sélectionner une durée</option>
                                <option value="8 semaines">8 semaines</option>
                                <option value="10 semaines">10 semaines</option>
                                <option value="12 semaines">12 semaines</option>
                                <option value="14 semaines">14 semaines</option>
                                <option value="16 semaines">16 semaines</option>
                                <option value="18 semaines">18 semaines</option>
                                <option value="20 semaines">20 semaines</option>
                                <option value="24 semaines">24 semaines</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="startDate">Date de début *</label>
                            <input type="date" id="startDate" required>
                        </div>
                        <div class="form-group">
                            <label for="paymentStatus">Statut de paiement *</label>
                            <select id="paymentStatus" required>
                                <option value="">Sélectionner un statut</option>
                                <option value="paid">Payé</option>
                                <option value="pending">En attente</option>
                                <option value="overdue">En retard</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="courseAmount">Montant du cours (FCFA) *</label>
                        <input type="number" id="courseAmount" required>
                    </div>
                    
                    <div class="form-actions">
                        <button type="button" class="btn btn-cancel" id="cancelAddStudent">Annuler</button>
                        <button type="submit" class="btn btn-submit">Ajouter l'étudiant</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Données des étudiants
        let students = [
            {
                id: 1,
                name: "Marie Dubois",
                email: "marie.dubois@email.com",
                phone: "01 23 45 67 89",
                course: "anglais",
                level: "debutant",
                courseDuration: "12 semaines",
                startDate: "2023-09-10",
                endDate: "2023-12-03",
                paymentStatus: "paid",
                amount: "360 FCFA",
                paymentHistory: [
                    { date: "2023-09-10", amount: "360 FCFA", method: "Carte", reference: "PAY-00123" }
                ]
            },
            {
                id: 2,
                name: "Jean Martin",
                email: "jean.martin@email.com",
                phone: "01 34 56 78 90",
                course: "espagnol",
                level: "intermediaire",
                courseDuration: "16 semaines",
                startDate: "2023-10-01",
                endDate: "2024-01-21",
                paymentStatus: "pending",
                amount: "480 FCFA",
                paymentHistory: []
            },
            {
                id: 3,
                name: "Sophie Lambert",
                email: "sophie.lambert@email.com",
                phone: "01 45 67 89 01",
                course: "allemand",
                level: "avance",
                courseDuration: "20 semaines",
                startDate: "2023-08-15",
                endDate: "2024-01-05",
                paymentStatus: "paid",
                amount: "600 FCFA",
                paymentHistory: [
                    { date: "2023-08-15", amount: "300 FCFA", method: "Virement", reference: "PAY-00124" },
                    { date: "2023-10-01", amount: "300 FCFA", method: "Virement", reference: "PAY-00145" }
                ]
            },
            {
                id: 4,
                name: "Pierre Moreau",
                email: "pierre.moreau@email.com",
                phone: "01 56 78 90 12",
                course: "francais",
                level: "debutant",
                courseDuration: "10 semaines",
                startDate: "2023-10-15",
                endDate: "2023-12-24",
                paymentStatus: "overdue",
                amount: "300 FCFA",
                paymentHistory: []
            },
            {
                id: 5,
                name: "Lucie Petit",
                email: "lucie.petit@email.com",
                phone: "01 67 89 01 23",
                course: "italien",
                level: "intermediaire",
                courseDuration: "14 semaines",
                startDate: "2023-09-25",
                endDate: "2024-01-07",
                paymentStatus: "paid",
                amount: "420 FCFA",
                paymentHistory: [
                    { date: "2023-09-25", amount: "420 FCFA", method: "Carte", reference: "PAY-00167" }
                ]
            },
            {
                id: 6,
                name: "Thomas Bernard",
                email: "thomas.bernard@email.com",
                phone: "01 78 90 12 34",
                course: "japonais",
                level: "debutant",
                courseDuration: "24 semaines",
                startDate: "2023-08-01",
                endDate: "2024-01-20",
                paymentStatus: "paid",
                amount: "720 FCFA",
                paymentHistory: [
                    { date: "2023-08-01", amount: "360 FCFA", method: "Virement", reference: "PAY-00189" },
                    { date: "2023-11-01", amount: "360 FCFA", method: "Virement", reference: "PAY-00201" }
                ]
            },
            {
                id: 7,
                name: "Camille Leroy",
                email: "camille.leroy@email.com",
                phone: "01 89 01 23 45",
                course: "chinois",
                level: "intermediaire",
                courseDuration: "18 semaines",
                startDate: "2023-09-05",
                endDate: "2024-01-12",
                paymentStatus: "pending",
                amount: "540 FCFA",
                paymentHistory: []
            },
            {
                id: 8,
                name: "Antoine Girard",
                email: "antoine.girard@email.com",
                phone: "01 90 12 34 56",
                course: "russe",
                level: "debutant",
                courseDuration: "12 semaines",
                startDate: "2023-10-10",
                endDate: "2024-01-02",
                paymentStatus: "paid",
                amount: "360 FCFA",
                paymentHistory: [
                    { date: "2023-10-10", amount: "360 FCFA", method: "Carte", reference: "PAY-00234" }
                ]
            }
        ];

        // Fonction pour générer un ID unique
        function generateId() {
            return students.length > 0 ? Math.max(...students.map(s => s.id)) + 1 : 1;
        }

        // Fonction pour calculer la date de fin basée sur la durée
        function calculateEndDate(startDate, duration) {
            const weeks = parseInt(duration);
            const endDate = new Date(startDate);
            endDate.setDate(endDate.getDate() + (weeks * 7));
            return endDate.toISOString().split('T')[0];
        }

        // Fonction pour afficher les étudiants dans le tableau
        function displayStudents(studentsToDisplay) {
            const tableBody = document.getElementById('studentsTableBody');
            tableBody.innerHTML = '';
            
            if (studentsToDisplay.length === 0) {
                tableBody.innerHTML = `
                    <tr>
                        <td colspan="9" class="empty-state">
                            <div>📭</div>
                            <h3>Aucun étudiant trouvé</h3>
                            <p>Aucun étudiant ne correspond à vos critères de recherche.</p>
                        </td>
                    </tr>
                `;
                return;
            }
            
            studentsToDisplay.forEach(student => {
                const row = document.createElement('tr');
                
                // Formater les dates
                const startDate = new Date(student.startDate);
                const endDate = new Date(student.endDate);
                const formattedStartDate = startDate.toLocaleDateString('fr-FR');
                const formattedEndDate = endDate.toLocaleDateString('fr-FR');
                
                // Déterminer le texte du statut de paiement
                let paymentStatusText = '';
                if (student.paymentStatus === 'paid') paymentStatusText = 'Payé';
                else if (student.paymentStatus === 'pending') paymentStatusText = 'En attente';
                else if (student.paymentStatus === 'overdue') paymentStatusText = 'En retard';
                
                // Déterminer le texte du niveau
                let levelText = '';
                if (student.level === 'debutant') levelText = 'Débutant';
                else if (student.level === 'intermediaire') levelText = 'Intermédiaire';
                else if (student.level === 'avance') levelText = 'Avancé';
                
                // Initiales de l'étudiant pour l'avatar
                const initials = student.name.split(' ').map(n => n[0]).join('');
                
                row.innerHTML = `
                    <td>
                        <div class="student-info">
                            <div class="student-avatar">${initials}</div>
                            <div>
                                <div>${student.name}</div>
                                <div style="font-size: 12px; color: #666;">${student.email}</div>
                            </div>
                        </div>
                    </td>
                    <td><span class="course-badge badge-${student.course}">${student.course.charAt(0).toUpperCase() + student.course.slice(1)}</span></td>
                    <td><span class="level-badge level-${student.level}">${levelText}</span></td>
                    <td>${student.courseDuration}</td>
                    <td>${formattedStartDate}</td>
                    <td>${formattedEndDate}</td>
                    <td><span class="payment-status payment-${student.paymentStatus}">${paymentStatusText}</span></td>
                    <td>${student.amount}</td>
                    <td>
                        <div class="action-buttons">
                            <button class="btn btn-view" onclick="viewPaymentDetails(${student.id})">Paiement</button>
                            <button class="btn btn-edit" onclick="editStudent(${student.id})">Modifier</button>
                            <button class="btn btn-delete" onclick="deleteStudent(${student.id})">Supprimer</button>
                        </div>
                    </td>
                `;
                
                tableBody.appendChild(row);
            });
        }
        
        // Fonction pour mettre à jour les statistiques
        function updateStats(studentsList) {
            const totalStudents = studentsList.length;
            const totalPayments = studentsList
                .filter(s => s.paymentStatus === 'paid')
                .reduce((sum, student) => {
                    const amount = parseInt(student.amount);
                    return sum + (isNaN(amount) ? 0 : amount);
                }, 0);
            const pendingPayments = studentsList.filter(s => s.paymentStatus === 'pending').length;
            const activeCourses = studentsList.filter(s => {
                const endDate = new Date(s.endDate);
                return endDate > new Date();
            }).length;
            
            document.getElementById('totalStudents').textContent = totalStudents;
            document.getElementById('totalPayments').textContent = `${totalPayments} FCFA`;
            document.getElementById('pendingPayments').textContent = pendingPayments;
            document.getElementById('activeCourses').textContent = activeCourses;
        }
        
        // Fonction pour filtrer les étudiants
        function filterStudents() {
            const courseFilter = document.getElementById('courseFilter').value;
            const paymentFilter = document.getElementById('paymentFilter').value;
            const levelFilter = document.getElementById('levelFilter').value;
            const searchInput = document.getElementById('searchInput').value.toLowerCase();
            
            const filteredStudents = students.filter(student => {
                const matchesCourse = !courseFilter || student.course === courseFilter;
                const matchesPayment = !paymentFilter || student.paymentStatus === paymentFilter;
                const matchesLevel = !levelFilter || student.level === levelFilter;
                const matchesSearch = !searchInput || 
                    student.name.toLowerCase().includes(searchInput) ||
                    student.course.toLowerCase().includes(searchInput) ||
                    student.email.toLowerCase().includes(searchInput);
                
                return matchesCourse && matchesPayment && matchesLevel && matchesSearch;
            });
            
            displayStudents(filteredStudents);
            updateStats(filteredStudents);
        }
        
        // Fonction pour afficher les détails de paiement dans le modal
        function viewPaymentDetails(id) {
            const student = students.find(s => s.id === id);
            if (!student) return;
            
            // Mettre à jour le contenu du modal
            document.getElementById('modalStudentName').textContent = student.name;
            document.getElementById('modalCourse').textContent = student.course.charAt(0).toUpperCase() + student.course.slice(1);
            
            let levelText = '';
            if (student.level === 'debutant') levelText = 'Débutant';
            else if (student.level === 'intermediaire') levelText = 'Intermédiaire';
            else if (student.level === 'avance') levelText = 'Avancé';
            document.getElementById('modalLevel').textContent = levelText;
            
            document.getElementById('modalDuration').textContent = student.courseDuration;
            
            let paymentStatusText = '';
            if (student.paymentStatus === 'paid') paymentStatusText = 'Payé';
            else if (student.paymentStatus === 'pending') paymentStatusText = 'En attente';
            else if (student.paymentStatus === 'overdue') paymentStatusText = 'En retard';
            document.getElementById('modalPaymentStatus').textContent = paymentStatusText;
            
            document.getElementById('modalAmountDue').textContent = student.amount;
            
            const dueDate = new Date(student.startDate);
            dueDate.setDate(dueDate.getDate() + 14); // Échéance 14 jours après le début
            document.getElementById('modalDueDate').textContent = dueDate.toLocaleDateString('fr-FR');
            
            const lastPayment = student.paymentHistory.length > 0 
                ? student.paymentHistory[student.paymentHistory.length - 1].date
                : 'Aucun paiement';
            document.getElementById('modalLastPayment').textContent = lastPayment;
            
            // Mettre à jour l'historique des paiements
            const paymentHistoryBody = document.getElementById('paymentHistoryBody');
            paymentHistoryBody.innerHTML = '';
            
            if (student.paymentHistory.length === 0) {
                paymentHistoryBody.innerHTML = `
                    <tr>
                        <td colspan="4" style="text-align: center; color: #666;">Aucun paiement enregistré</td>
                    </tr>
                `;
            } else {
                student.paymentHistory.forEach(payment => {
                    const row = document.createElement('tr');
                    const paymentDate = new Date(payment.date);
                    row.innerHTML = `
                        <td>${paymentDate.toLocaleDateString('fr-FR')}</td>
                        <td>${payment.amount}</td>
                        <td>${payment.method}</td>
                        <td>${payment.reference}</td>
                    `;
                    paymentHistoryBody.appendChild(row);
                });
            }
            
            // Afficher le modal
            document.getElementById('paymentModal').style.display = 'flex';
        }
        
        // Fonction pour éditer un étudiant
        function editStudent(id) {
            alert(`Édition de l'étudiant avec l'ID: ${id}`);
            // Ici, vous pouvez rediriger vers une page d'édition ou ouvrir un formulaire modal
        }
        
        // Fonction pour supprimer un étudiant
        function deleteStudent(id) {
            if (confirm("Êtes-vous sûr de vouloir supprimer cet étudiant ?")) {
                students = students.filter(student => student.id !== id);
                displayStudents(students);
                updateStats(students);
                filterStudents();
            }
        }
        
        // Fonction pour ajouter un nouvel étudiant
        function addStudent(studentData) {
            const newStudent = {
                id: generateId(),
                name: studentData.name,
                email: studentData.email,
                phone: studentData.phone || '',
                course: studentData.course,
                level: studentData.level,
                courseDuration: studentData.duration,
                startDate: studentData.startDate,
                endDate: calculateEndDate(studentData.startDate, studentData.duration),
                paymentStatus: studentData.paymentStatus,
                amount: `${studentData.amount} FCFA`,
                paymentHistory: studentData.paymentStatus === 'paid' ? [
                    { 
                        date: studentData.startDate, 
                        amount: `${studentData.amount} FCFA`, 
                        method: "Non spécifié", 
                        reference: `PAY-${String(generateId()).padStart(5, '0')}` 
                    }
                ] : []
            };
            
            students.push(newStudent);
            displayStudents(students);
            updateStats(students);
            filterStudents();
        }
        
        // Initialisation
        document.addEventListener('DOMContentLoaded', () => {
            displayStudents(students);
            updateStats(students);
            
            // Ajout des écouteurs d'événements pour les filtres
            document.getElementById('courseFilter').addEventListener('change', filterStudents);
            document.getElementById('paymentFilter').addEventListener('change', filterStudents);
            document.getElementById('levelFilter').addEventListener('change', filterStudents);
            document.getElementById('searchInput').addEventListener('input', filterStudents);
            
            // Gestion du modal de paiement
            document.querySelector('#paymentModal .close-modal').addEventListener('click', () => {
                document.getElementById('paymentModal').style.display = 'none';
            });
            
            document.getElementById('markAsPaidBtn').addEventListener('click', () => {
                alert('Paiement marqué comme payé avec succès!');
                document.getElementById('paymentModal').style.display = 'none';
            });
            
            document.getElementById('sendReminderBtn').addEventListener('click', () => {
                alert('Rappel envoyé à l\'étudiant!');
            });
            
            // Gestion du modal d'ajout d'étudiant
            document.getElementById('addStudentBtn').addEventListener('click', () => {
                document.getElementById('addStudentModal').style.display = 'flex';
                document.getElementById('addStudentForm').reset();
            });
            
            document.querySelector('#addStudentModal .close-modal').addEventListener('click', () => {
                document.getElementById('addStudentModal').style.display = 'none';
            });
            
            document.getElementById('cancelAddStudent').addEventListener('click', () => {
                document.getElementById('addStudentModal').style.display = 'none';
            });
            
            // Gestion du formulaire d'ajout d'étudiant
            document.getElementById('addStudentForm').addEventListener('submit', (e) => {
                e.preventDefault();
                
                const studentData = {
                    name: document.getElementById('studentName').value,
                    email: document.getElementById('studentEmail').value,
                    phone: document.getElementById('studentPhone').value,
                    course: document.getElementById('studentCourse').value,
                    level: document.getElementById('studentLevel').value,
                    duration: document.getElementById('courseDuration').value,
                    startDate: document.getElementById('startDate').value,
                    paymentStatus: document.getElementById('paymentStatus').value,
                    amount: document.getElementById('courseAmount').value
                };
                
                addStudent(studentData);
                document.getElementById('addStudentModal').style.display = 'none';
                alert('Étudiant ajouté avec succès!');
            });
            
            // Fermer les modals en cliquant en dehors
            window.addEventListener('click', (event) => {
                const paymentModal = document.getElementById('paymentModal');
                const addStudentModal = document.getElementById('addStudentModal');
                
                if (event.target === paymentModal) {
                    paymentModal.style.display = 'none';
                }
                
                if (event.target === addStudentModal) {
                    addStudentModal.style.display = 'none';
                }
            });
        });
    </script>
</body>
</html>