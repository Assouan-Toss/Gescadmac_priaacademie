<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Demandes - Cours de Langues</title>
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
            max-width: 1200px;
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

        .add-request-btn {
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
        
        .add-request-btn:hover {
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
        
        .anglais { border-top: 4px solid #4a90e2; }
        .espagnol { border-top: 4px solid #e74c3c; }
        .allemand { border-top: 4px solid #2ecc71; }
        .francais { border-top: 4px solid #9b59b6; }
        
        .requests-table {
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
        
        .priority {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        
        .priority-high {
            background-color: #ffebee;
            color: #e53935;
        }
        
        .priority-medium {
            background-color: #fff8e1;
            color: #ff8f00;
        }
        
        .priority-low {
            background-color: #e8f5e9;
            color: #43a047;
        }
        
        .status {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        
        .status-pending {
            background-color: #fff3e0;
            color: #ef6c00;
        }
        
        .status-approved {
            background-color: #e8f5e9;
            color: #2e7d32;
        }
        
        .status-rejected {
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
        
        .btn-approve {
            background-color: #4caf50;
            color: white;
        }
        
        .btn-reject {
            background-color: #f44336;
            color: white;
        }
        
        .btn-view {
            background-color: #2196f3;
            color: white;
        }

        .btn-delete {
            background-color: #ff5722;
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

        /* Styles pour le modal */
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
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
            transition: border-color 0.3s;
        }
        
        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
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
                <h1>Gestion des Bésoins des Étudiants</h1>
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
                <select id="statusFilter">
                    <option value="">Tous les statuts</option>
                    <option value="pending">En attente</option>
                    <option value="approved">Approuvé</option>
                    <option value="rejected">Rejeté</option>
                </select>
                <button class="add-request-btn" id="addRequestBtn">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                        <path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4z"/>
                    </svg>
                    Nouveau besoin
                </button>
            </div>
        </div>
        
        <div class="stats-cards">
            <div class="stat-card anglais">
                <div class="stat-number" id="anglaisCount">0</div>
                <div class="stat-label">Demandes pour l'Anglais</div>
            </div>
            <div class="stat-card espagnol">
                <div class="stat-number" id="espagnolCount">0</div>
                <div class="stat-label">Demandes pour l'Espagnol</div>
            </div>
            <div class="stat-card allemand">
                <div class="stat-number" id="allemandCount">0</div>
                <div class="stat-label">Demandes pour l'Allemand</div>
            </div>
            <div class="stat-card francais">
                <div class="stat-number" id="francaisCount">0</div>
                <div class="stat-label">Demandes pour le Français</div>
            </div>
        </div>
        
        <div class="requests-table">
            <table>
                <thead>
                    <tr>
                        <th>Étudiant</th>
                        <th>Cours</th>
                        <th>Date de demande</th>
                        <th>Niveau</th>
                        <th>Priorité</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="requestsTableBody">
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

    <!-- Modal pour ajouter un nouveau besoin -->
    <div class="modal" id="addRequestModal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Ajouter un nouveau besoin</h2>
                <button class="close-modal">&times;</button>
            </div>
            <div class="modal-body">
                <form id="addRequestForm">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="studentName">Nom de l'étudiant *</label>
                            <input type="text" id="studentName" required>
                        </div>
                        <div class="form-group">
                            <label for="studentEmail">Email *</label>
                            <input type="email" id="studentEmail" required>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="requestCourse">Cours demandé *</label>
                            <select id="requestCourse" required>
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
                        <div class="form-group">
                            <label for="requestLevel">Niveau *</label>
                            <select id="requestLevel" required>
                                <option value="">Sélectionner un niveau</option>
                                <option value="Débutant">Débutant</option>
                                <option value="Intermédiaire">Intermédiaire</option>
                                <option value="Avancé">Avancé</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="requestPriority">Priorité *</label>
                            <select id="requestPriority" required>
                                <option value="">Sélectionner une priorité</option>
                                <option value="high">Élevée</option>
                                <option value="medium">Moyenne</option>
                                <option value="low">Basse</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="requestDate">Date de demande *</label>
                            <input type="date" id="requestDate" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="requestMessage">Message / Description du besoin *</label>
                        <textarea id="requestMessage" rows="4" required placeholder="Décrivez le besoin de l'étudiant..."></textarea>
                    </div>
                    
                    <div class="form-actions">
                        <button type="button" class="btn btn-cancel" id="cancelAddRequest">Annuler</button>
                        <button type="submit" class="btn btn-submit">Ajouter le besoin</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Données des demandes des étudiants
        let requests = [
            {
                id: 1,
                student: {
                    name: "Marie Dubois",
                    email: "marie.dubois@email.com"
                },
                course: "anglais",
                requestDate: "2023-10-15",
                level: "Débutant",
                priority: "high",
                status: "pending",
                message: "Je souhaite suivre des cours d'anglais pour préparer mon voyage aux États-Unis."
            },
            {
                id: 2,
                student: {
                    name: "Jean Martin",
                    email: "jean.martin@email.com"
                },
                course: "espagnol",
                requestDate: "2023-10-14",
                level: "Intermédiaire",
                priority: "medium",
                status: "approved",
                message: "J'aimerais améliorer mon espagnol pour des raisons professionnelles."
            },
            {
                id: 3,
                student: {
                    name: "Sophie Lambert",
                    email: "sophie.lambert@email.com"
                },
                course: "allemand",
                requestDate: "2023-10-13",
                level: "Avancé",
                priority: "low",
                status: "pending",
                message: "Je prépare un examen de certification en allemand."
            },
            {
                id: 4,
                student: {
                    name: "Pierre Moreau",
                    email: "pierre.moreau@email.com"
                },
                course: "francais",
                requestDate: "2023-10-12",
                level: "Débutant",
                priority: "high",
                status: "rejected",
                message: "Je suis nouvellement arrivé en France et j'ai besoin de cours de français."
            },
            {
                id: 5,
                student: {
                    name: "Lucie Petit",
                    email: "lucie.petit@email.com"
                },
                course: "italien",
                requestDate: "2023-10-11",
                level: "Intermédiaire",
                priority: "medium",
                status: "pending",
                message: "Je prévois un voyage en Italie et j'aimerais apprendre les bases de la langue."
            },
            {
                id: 6,
                student: {
                    name: "Thomas Bernard",
                    email: "thomas.bernard@email.com"
                },
                course: "japonais",
                requestDate: "2023-10-10",
                level: "Débutant",
                priority: "high",
                status: "approved",
                message: "Passionné par la culture japonaise, je souhaite apprendre la langue."
            },
            {
                id: 7,
                student: {
                    name: "Camille Leroy",
                    email: "camille.leroy@email.com"
                },
                course: "chinois",
                requestDate: "2023-10-09",
                level: "Intermédiaire",
                priority: "medium",
                status: "pending",
                message: "Pour des raisons professionnelles, j'ai besoin d'améliorer mon chinois."
            },
            {
                id: 8,
                student: {
                    name: "Antoine Girard",
                    email: "antoine.girard@email.com"
                },
                course: "russe",
                requestDate: "2023-10-08",
                level: "Débutant",
                priority: "low",
                status: "pending",
                message: "Je souhaite apprendre le russe par intérêt personnel."
            }
        ];

        // Fonction pour générer un ID unique
        function generateId() {
            return requests.length > 0 ? Math.max(...requests.map(r => r.id)) + 1 : 1;
        }

        // Fonction pour mettre à jour les statistiques
        function updateStats() {
            const anglaisCount = requests.filter(r => r.course === "anglais").length;
            const espagnolCount = requests.filter(r => r.course === "espagnol").length;
            const allemandCount = requests.filter(r => r.course === "allemand").length;
            const francaisCount = requests.filter(r => r.course === "francais").length;
            
            document.getElementById('anglaisCount').textContent = anglaisCount;
            document.getElementById('espagnolCount').textContent = espagnolCount;
            document.getElementById('allemandCount').textContent = allemandCount;
            document.getElementById('francaisCount').textContent = francaisCount;
        }

        // Fonction pour afficher les demandes dans le tableau
        function displayRequests(requestsToDisplay) {
            const tableBody = document.getElementById('requestsTableBody');
            tableBody.innerHTML = '';
            
            if (requestsToDisplay.length === 0) {
                tableBody.innerHTML = `
                    <tr>
                        <td colspan="7" class="empty-state">
                            <div>📭</div>
                            <h3>Aucune demande trouvée</h3>
                            <p>Aucune demande ne correspond à vos critères de recherche.</p>
                        </td>
                    </tr>
                `;
                return;
            }
            
            requestsToDisplay.forEach(request => {
                const row = document.createElement('tr');
                
                // Formater la date
                const requestDate = new Date(request.requestDate);
                const formattedDate = requestDate.toLocaleDateString('fr-FR');
                
                // Déterminer le texte de priorité
                let priorityText = '';
                if (request.priority === 'high') priorityText = 'Élevée';
                else if (request.priority === 'medium') priorityText = 'Moyenne';
                else if (request.priority === 'low') priorityText = 'Basse';
                
                // Déterminer le texte de statut
                let statusText = '';
                if (request.status === 'pending') statusText = 'En attente';
                else if (request.status === 'approved') statusText = 'Approuvé';
                else if (request.status === 'rejected') statusText = 'Rejeté';
                
                // Initiales de l'étudiant pour l'avatar
                const initials = request.student.name.split(' ').map(n => n[0]).join('');
                
                row.innerHTML = `
                    <td>
                        <div class="student-info">
                            <div class="student-avatar">${initials}</div>
                            <div>
                                <div>${request.student.name}</div>
                                <div style="font-size: 12px; color: #666;">${request.student.email}</div>
                            </div>
                        </div>
                    </td>
                    <td><span class="course-badge badge-${request.course}">${request.course.charAt(0).toUpperCase() + request.course.slice(1)}</span></td>
                    <td>${formattedDate}</td>
                    <td>${request.level}</td>
                    <td><span class="priority priority-${request.priority}">${priorityText}</span></td>
                    <td><span class="status status-${request.status}">${statusText}</span></td>
                    <td>
                        <div class="action-buttons">
                            <button class="btn btn-view" onclick="viewRequest(${request.id})">Voir</button>
                            <button class="btn btn-approve" onclick="approveRequest(${request.id})" ${request.status === 'approved' || request.status === 'rejected' ? 'disabled' : ''}>Approuver</button>
                            <button class="btn btn-reject" onclick="rejectRequest(${request.id})" ${request.status === 'approved' || request.status === 'rejected' ? 'disabled' : ''}>Rejeter</button>
                            <button class="btn btn-delete" onclick="deleteRequest(${request.id})">Supprimer</button>
                        </div>
                    </td>
                `;
                
                tableBody.appendChild(row);
            });
        }
        
        // Fonction pour filtrer les demandes
        function filterRequests() {
            const courseFilter = document.getElementById('courseFilter').value;
            const statusFilter = document.getElementById('statusFilter').value;
            const searchInput = document.getElementById('searchInput').value.toLowerCase();
            
            const filteredRequests = requests.filter(request => {
                const matchesCourse = !courseFilter || request.course === courseFilter;
                const matchesStatus = !statusFilter || request.status === statusFilter;
                const matchesSearch = !searchInput || 
                    request.student.name.toLowerCase().includes(searchInput) ||
                    request.course.toLowerCase().includes(searchInput) ||
                    request.level.toLowerCase().includes(searchInput) ||
                    request.student.email.toLowerCase().includes(searchInput);
                
                return matchesCourse && matchesStatus && matchesSearch;
            });
            
            displayRequests(filteredRequests);
        }
        
        // Fonction pour ajouter une nouvelle demande
        function addRequest(requestData) {
            const newRequest = {
                id: generateId(),
                student: {
                    name: requestData.studentName,
                    email: requestData.studentEmail
                },
                course: requestData.course,
                requestDate: requestData.requestDate,
                level: requestData.level,
                priority: requestData.priority,
                status: "pending",
                message: requestData.message
            };
            
            requests.push(newRequest);
            displayRequests(requests);
            updateStats();
            filterRequests();
        }
        
        // Fonctions pour les actions
        function viewRequest(id) {
            const request = requests.find(r => r.id === id);
            alert(`Détails de la demande:\n\nÉtudiant: ${request.student.name}\nEmail: ${request.student.email}\nCours: ${request.course}\nNiveau: ${request.level}\nPriorité: ${request.priority}\nStatut: ${request.status}\nMessage: ${request.message}`);
        }
        
        function approveRequest(id) {
            if (confirm("Êtes-vous sûr de vouloir approuver cette demande ?")) {
                const request = requests.find(r => r.id === id);
                request.status = 'approved';
                filterRequests();
                alert("Demande approuvée avec succès !");
            }
        }
        
        function rejectRequest(id) {
            if (confirm("Êtes-vous sûr de vouloir rejeter cette demande ?")) {
                const request = requests.find(r => r.id === id);
                request.status = 'rejected';
                filterRequests();
                alert("Demande rejetée.");
            }
        }

        function deleteRequest(id) {
            if (confirm("Êtes-vous sûr de vouloir supprimer cette demande ?")) {
                requests = requests.filter(request => request.id !== id);
                displayRequests(requests);
                updateStats();
                filterRequests();
                alert("Demande supprimée avec succès !");
            }
        }
        
        // Initialisation
        document.addEventListener('DOMContentLoaded', () => {
            // Définir la date d'aujourd'hui comme valeur par défaut
            const today = new Date().toISOString().split('T')[0];
            document.getElementById('requestDate').value = today;
            
            displayRequests(requests);
            updateStats();
            
            // Ajout des écouteurs d'événements pour les filtres
            document.getElementById('courseFilter').addEventListener('change', filterRequests);
            document.getElementById('statusFilter').addEventListener('change', filterRequests);
            document.getElementById('searchInput').addEventListener('input', filterRequests);
            
            // Gestion du modal d'ajout de demande
            document.getElementById('addRequestBtn').addEventListener('click', () => {
                document.getElementById('addRequestModal').style.display = 'flex';
                document.getElementById('addRequestForm').reset();
                
                // Réinitialiser la date à aujourd'hui
                document.getElementById('requestDate').value = today;
            });
            
            document.querySelector('#addRequestModal .close-modal').addEventListener('click', () => {
                document.getElementById('addRequestModal').style.display = 'none';
            });
            
            document.getElementById('cancelAddRequest').addEventListener('click', () => {
                document.getElementById('addRequestModal').style.display = 'none';
            });
            
            // Gestion du formulaire d'ajout de demande
            document.getElementById('addRequestForm').addEventListener('submit', (e) => {
                e.preventDefault();
                
                const requestData = {
                    studentName: document.getElementById('studentName').value,
                    studentEmail: document.getElementById('studentEmail').value,
                    course: document.getElementById('requestCourse').value,
                    level: document.getElementById('requestLevel').value,
                    priority: document.getElementById('requestPriority').value,
                    requestDate: document.getElementById('requestDate').value,
                    message: document.getElementById('requestMessage').value
                };
                
                addRequest(requestData);
                document.getElementById('addRequestModal').style.display = 'none';
                alert('Demande ajoutée avec succès !');
            });
            
            // Fermer le modal en cliquant en dehors
            window.addEventListener('click', (event) => {
                const modal = document.getElementById('addRequestModal');
                if (event.target === modal) {
                    modal.style.display = 'none';
                }
            });
        });
    </script>
</body>
</html>