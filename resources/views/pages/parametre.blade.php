<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paramètres Administrateur - Cours de Langues</title>
    <style>
        :root {
            --primary-color: #4a90e2;
            --primary-dark: #357ABD;
            --background-color: #f5f7fa;
            --card-bg: #ffffff;
            --text-color: #333333;
            --text-light: #666666;
            --border-color: #e0e0e0;
            --success-color: #2ecc71;
            --warning-color: #f39c12;
            --error-color: #e74c3c;
            --shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            --border-radius: 10px;
        }

        .dark-theme {
            --primary-color: #5fa8ff;
            --primary-dark: #4a90e2;
            --background-color: #1a1a1a;
            --card-bg: #2d2d2d;
            --text-color: #f5f5f5;
            --text-light: #b0b0b0;
            --border-color: #404040;
            --shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            transition: background-color 0.3s, color 0.3s, border-color 0.3s;
        }
        
        body {
            background-color: var(--background-color);
            color: var(--text-color);
            line-height: 1.6;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        header {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            color: white;
            padding: 20px 0;
            border-radius: var(--border-radius);
            margin-bottom: 30px;
            box-shadow: var(--shadow);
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
        
        .settings-container {
            display: grid;
            grid-template-columns: 300px 1fr;
            gap: 30px;
        }
        
        .settings-sidebar {
            background: var(--card-bg);
            border-radius: var(--border-radius);
            padding: 20px;
            box-shadow: var(--shadow);
            height: fit-content;
        }
        
        .settings-nav {
            list-style: none;
        }
        
        .settings-nav li {
            margin-bottom: 10px;
        }
        
        .settings-nav a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 15px;
            color: var(--text-color);
            text-decoration: none;
            border-radius: 8px;
            transition: background-color 0.3s;
        }
        
        .settings-nav a:hover {
            background-color: rgba(74, 144, 226, 0.1);
        }
        
        .settings-nav a.active {
            background-color: rgba(74, 144, 226, 0.15);
            color: var(--primary-color);
            font-weight: 500;
        }
        
        .settings-nav i {
            width: 20px;
            text-align: center;
        }
        
        .settings-content {
            background: var(--card-bg);
            border-radius: var(--border-radius);
            padding: 30px;
            box-shadow: var(--shadow);
        }
        
        .settings-section {
            display: none;
        }
        
        .settings-section.active {
            display: block;
        }
        
        .section-title {
            font-size: 24px;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 1px solid var(--border-color);
            color: var(--text-color);
        }
        
        .profile-header {
            display: flex;
            align-items: center;
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .profile-avatar {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background-color: var(--primary-color);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 36px;
            font-weight: bold;
            position: relative;
            overflow: hidden;
        }
        
        .profile-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .profile-avatar-edit {
            position: absolute;
            bottom: 0;
            right: 0;
            background: var(--primary-color);
            color: white;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 14px;
        }
        
        .profile-info h2 {
            font-size: 24px;
            margin-bottom: 5px;
        }
        
        .profile-info p {
            color: var(--text-light);
            margin-bottom: 10px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-row {
            display: flex;
            gap: 20px;
        }
        
        .form-row .form-group {
            flex: 1;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: var(--text-color);
        }
        
        .form-group input, .form-group select, .form-group textarea {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            font-size: 16px;
            background-color: var(--card-bg);
            color: var(--text-color);
            transition: border-color 0.3s;
        }
        
        .form-group input:focus, .form-group select:focus, .form-group textarea:focus {
            border-color: var(--primary-color);
            outline: none;
        }
        
        .form-group textarea {
            resize: vertical;
            min-height: 100px;
        }
        
        .btn {
            padding: 12px 25px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 500;
            transition: background-color 0.3s, transform 0.2s;
        }
        
        .btn-primary {
            background-color: var(--primary-color);
            color: white;
        }
        
        .btn-primary:hover {
            background-color: var(--primary-dark);
            transform: translateY(-2px);
        }
        
        .btn-secondary {
            background-color: transparent;
            color: var(--text-color);
            border: 1px solid var(--border-color);
        }
        
        .btn-secondary:hover {
            background-color: rgba(0, 0, 0, 0.05);
        }
        
        .theme-options {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .theme-option {
            border: 2px solid var(--border-color);
            border-radius: 10px;
            padding: 20px;
            cursor: pointer;
            transition: border-color 0.3s, transform 0.2s;
            text-align: center;
        }
        
        .theme-option:hover {
            transform: translateY(-5px);
        }
        
        .theme-option.selected {
            border-color: var(--primary-color);
            background-color: rgba(74, 144, 226, 0.05);
        }
        
        .theme-preview {
            width: 100%;
            height: 80px;
            border-radius: 8px;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }
        
        .light-preview {
            background: linear-gradient(135deg, #f5f7fa, #ffffff);
            color: #333;
            border: 1px solid #e0e0e0;
        }
        
        .dark-preview {
            background: linear-gradient(135deg, #1a1a1a, #2d2d2d);
            color: #f5f5f5;
            border: 1px solid #404040;
        }
        
        .auto-preview {
            background: linear-gradient(135deg, #f5f7fa 50%, #1a1a1a 50%);
            color: #333;
            position: relative;
        }
        
        .auto-preview::after {
            content: "Auto";
            position: absolute;
            right: 10px;
            top: 10px;
            font-size: 12px;
            background: var(--primary-color);
            color: white;
            padding: 2px 8px;
            border-radius: 10px;
        }
        
        .security-options {
            margin-bottom: 30px;
        }
        
        .security-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 0;
            border-bottom: 1px solid var(--border-color);
        }
        
        .security-item:last-child {
            border-bottom: none;
        }
        
        .security-info h3 {
            font-size: 16px;
            margin-bottom: 5px;
        }
        
        .security-info p {
            color: var(--text-light);
            font-size: 14px;
        }
        
        .toggle-switch {
            position: relative;
            display: inline-block;
            width: 50px;
            height: 24px;
        }
        
        .toggle-switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }
        
        .toggle-slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #ccc;
            transition: .4s;
            border-radius: 24px;
        }
        
        .toggle-slider:before {
            position: absolute;
            content: "";
            height: 16px;
            width: 16px;
            left: 4px;
            bottom: 4px;
            background-color: white;
            transition: .4s;
            border-radius: 50%;
        }
        
        input:checked + .toggle-slider {
            background-color: var(--primary-color);
        }
        
        input:checked + .toggle-slider:before {
            transform: translateX(26px);
        }
        
        .danger-zone {
            border: 1px solid var(--error-color);
            border-radius: 10px;
            padding: 20px;
            margin-top: 40px;
        }
        
        .danger-zone h3 {
            color: var(--error-color);
            margin-bottom: 15px;
        }
        
        .danger-zone p {
            color: var(--text-light);
            margin-bottom: 20px;
        }
        
        .btn-danger {
            background-color: var(--error-color);
            color: white;
        }
        
        .btn-danger:hover {
            background-color: #c0392b;
        }
        
        .notification-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 0;
            border-bottom: 1px solid var(--border-color);
        }
        
        .notification-item:last-child {
            border-bottom: none;
        }
        
        .notification-info h3 {
            font-size: 16px;
            margin-bottom: 5px;
        }
        
        .notification-info p {
            color: var(--text-light);
            font-size: 14px;
        }
        
        .language-select {
            max-width: 300px;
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
            background-color: var(--card-bg);
            border-radius: 10px;
            width: 90%;
            max-width: 500px;
            box-shadow: var(--shadow);
        }
        
        .modal-header {
            padding: 20px;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .modal-header h2 {
            margin: 0;
            color: var(--text-color);
        }
        
        .close-modal {
            background: none;
            border: none;
            font-size: 24px;
            cursor: pointer;
            color: var(--text-light);
        }
        
        .modal-body {
            padding: 20px;
        }
        
        .modal-footer {
            padding: 20px;
            border-top: 1px solid var(--border-color);
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }
        
        .avatar-options {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
            margin-bottom: 20px;
        }
        
        .avatar-option {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            font-weight: bold;
            color: white;
            cursor: pointer;
            transition: transform 0.2s;
        }
        
        .avatar-option:hover {
            transform: scale(1.1);
        }
        
        .avatar-option.selected {
            border: 3px solid var(--primary-color);
        }
        
        .avatar-upload {
            text-align: center;
            margin-top: 20px;
        }
        
        @media (max-width: 768px) {
            .settings-container {
                grid-template-columns: 1fr;
            }
            
            .settings-sidebar {
                order: 2;
            }
            
            .settings-content {
                order: 1;
            }
            
            .form-row {
                flex-direction: column;
                gap: 0;
            }
            
            .profile-header {
                flex-direction: column;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <div class="header-content">
                <h1>Paramètres Administrateur</h1>
                <a href="/dashboard" class="back-button">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                        <path fill-rule="evenodd" d="M15 8a.5.5 0 0 0-.5-.5H2.707l3.147-3.146a.5.5 0 1 0-.708-.708l-4 4a.5.5 0 0 0 0 .708l4 4a.5.5 0 0 0 .708-.708L2.707 8.5H14.5A.5.5 0 0 0 15 8z"/>
                    </svg>
                    Retour
                </a>
            </div>
        </header>
        
        <div class="settings-container">
            <div class="settings-sidebar">
                <ul class="settings-nav">
                    <li><a href="#" class="active" data-section="profile"><i>👤</i> Profil</a></li>
                    <li><a href="#" data-section="security"><i>🔒</i> Sécurité</a></li>
                    <li><a href="#" data-section="appearance"><i>🎨</i> Apparence</a></li>
                    <li><a href="#" data-section="notifications"><i>🔔</i> Notifications</a></li>
                    <li><a href="#" data-section="preferences"><i>⚙️</i> Préférences</a></li>
                </ul>
            </div>
            
            <div class="settings-content">
                <!-- Section Profil -->
                <div class="settings-section active" id="profile-section">
                    <h2 class="section-title">Informations du Profil</h2>
                    
                    <div class="profile-header">
                        <div class="profile-avatar" id="profileAvatar">
                            <span id="avatarInitials">AD</span>
                            <div class="profile-avatar-edit" id="editAvatarBtn">
                                <i>✏️</i>
                            </div>
                        </div>
                        <div class="profile-info">
                            <h2 id="adminName">Admin Directeur</h2>
                            <p id="adminRole">Administrateur Principal</p>
                            <p id="adminEmail">admin@ecole-langues.fr</p>
                        </div>
                    </div>
                    
                    <form id="profileForm">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="firstName">Prénom</label>
                                <input type="text" id="firstName" value="Admin" required>
                            </div>
                            <div class="form-group">
                                <label for="lastName">Nom</label>
                                <input type="text" id="lastName" value="Directeur" required>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="email">Adresse email</label>
                            <input type="email" id="email" value="admin@ecole-langues.fr" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="position">Poste</label>
                            <input type="text" id="position" value="Administrateur Principal" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="phone">Téléphone</label>
                            <input type="tel" id="phone" value="+33 1 23 45 67 89">
                        </div>
                        
                        <div class="form-group">
                            <label for="bio">Biographie</label>
                            <textarea id="bio">Administrateur principal de l'école de langues, responsable de la gestion des cours, des étudiants et du personnel enseignant.</textarea>
                        </div>
                        
                        <button type="submit" class="btn btn-primary">Enregistrer les modifications</button>
                    </form>
                </div>
                
                <!-- Section Sécurité -->
                <div class="settings-section" id="security-section">
                    <h2 class="section-title">Sécurité et Mot de passe</h2>
                    
                    <form id="passwordForm">
                        <div class="form-group">
                            <label for="currentPassword">Mot de passe actuel</label>
                            <input type="password" id="currentPassword" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="newPassword">Nouveau mot de passe</label>
                            <input type="password" id="newPassword" required>
                            <small style="color: var(--text-light); margin-top: 5px; display: block;">
                                Le mot de passe doit contenir au moins 8 caractères, une majuscule, une minuscule et un chiffre.
                            </small>
                        </div>
                        
                        <div class="form-group">
                            <label for="confirmPassword">Confirmer le nouveau mot de passe</label>
                            <input type="password" id="confirmPassword" required>
                        </div>
                        
                        <button type="submit" class="btn btn-primary">Changer le mot de passe</button>
                    </form>
                    
                    <div class="security-options">
                        <div class="security-item">
                            <div class="security-info">
                                <h3>Authentification à deux facteurs</h3>
                                <p>Ajoutez une couche de sécurité supplémentaire à votre compte</p>
                            </div>
                            <label class="toggle-switch">
                                <input type="checkbox" id="twoFactorAuth">
                                <span class="toggle-slider"></span>
                            </label>
                        </div>
                        
                        <div class="security-item">
                            <div class="security-info">
                                <h3>Connexions actives</h3>
                                <p>Gérez vos sessions actives sur différents appareils</p>
                            </div>
                            <button class="btn btn-secondary" id="viewSessionsBtn">Voir les sessions</button>
                        </div>
                    </div>
                    
                    <div class="danger-zone">
                        <h3>Zone de danger</h3>
                        <p>Ces actions sont irréversibles. Veuillez agir avec prudence.</p>
                        <button class="btn btn-danger" id="deleteAccountBtn">Supprimer le compte</button>
                    </div>
                </div>
                
                <!-- Section Apparence -->
                <div class="settings-section" id="appearance-section">
                    <h2 class="section-title">Apparence et Thème</h2>
                    
                    <div class="theme-options">
                        <div class="theme-option selected" data-theme="light">
                            <div class="theme-preview light-preview">Thème Clair</div>
                            <p>Utiliser le thème clair</p>
                        </div>
                        
                        <div class="theme-option" data-theme="dark">
                            <div class="theme-preview dark-preview">Thème Sombre</div>
                            <p>Utiliser le thème sombre</p>
                        </div>
                        
                        <div class="theme-option" data-theme="auto">
                            <div class="theme-preview auto-preview">Auto</div>
                            <p>Suivre les paramètres système</p>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="accentColor">Couleur d'accent</label>
                        <input type="color" id="accentColor" value="#4a90e2">
                    </div>
                    
                    <div class="form-group">
                        <label for="fontSize">Taille de police</label>
                        <select id="fontSize">
                            <option value="small">Petite</option>
                            <option value="medium" selected>Moyenne</option>
                            <option value="large">Grande</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="language">Langue de l'interface</label>
                        <select id="language" class="language-select">
                            <option value="fr" selected>Français</option>
                            <option value="en">English</option>
                            <option value="es">Español</option>
                            <option value="de">Deutsch</option>
                        </select>
                    </div>
                    
                    <button class="btn btn-primary" id="applyAppearanceBtn">Appliquer les changements</button>
                </div>
                
                <!-- Section Notifications -->
                <div class="settings-section" id="notifications-section">
                    <h2 class="section-title">Préférences de notifications</h2>
                    
                    <div class="notification-options">
                        <div class="notification-item">
                            <div class="notification-info">
                                <h3>Notifications par email</h3>
                                <p>Recevoir des notifications par email</p>
                            </div>
                            <label class="toggle-switch">
                                <input type="checkbox" id="emailNotifications" checked>
                                <span class="toggle-slider"></span>
                            </label>
                        </div>
                        
                        <div class="notification-item">
                            <div class="notification-info">
                                <h3>Nouveaux étudiants</h3>
                                <p>Être notifié lors de nouvelles inscriptions</p>
                            </div>
                            <label class="toggle-switch">
                                <input type="checkbox" id="newStudentsNotifications" checked>
                                <span class="toggle-slider"></span>
                            </label>
                        </div>
                        
                        <div class="notification-item">
                            <div class="notification-info">
                                <h3>Paiements en attente</h3>
                                <p>Recevoir des alertes pour les paiements en attente</p>
                            </div>
                            <label class="toggle-switch">
                                <input type="checkbox" id="pendingPaymentsNotifications" checked>
                                <span class="toggle-slider"></span>
                            </label>
                        </div>
                        
                        <div class="notification-item">
                            <div class="notification-info">
                                <h3>Rapports hebdomadaires</h3>
                                <p>Recevoir un résumé hebdomadaire par email</p>
                            </div>
                            <label class="toggle-switch">
                                <input type="checkbox" id="weeklyReports" checked>
                                <span class="toggle-slider"></span>
                            </label>
                        </div>
                    </div>
                    
                    <button class="btn btn-primary" id="saveNotificationsBtn">Enregistrer les préférences</button>
                </div>
                
                <!-- Section Préférences -->
                <div class="settings-section" id="preferences-section">
                    <h2 class="section-title">Préférences générales</h2>
                    
                    <div class="form-group">
                        <label for="timezone">Fuseau horaire</label>
                        <select id="timezone">
                            <option value="Europe/Paris" selected>Europe/Paris (UTC+1)</option>
                            <option value="Europe/London">Europe/London (UTC+0)</option>
                            <option value="America/New_York">America/New_York (UTC-5)</option>
                            <option value="Asia/Tokyo">Asia/Tokyo (UTC+9)</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="dateFormat">Format de date</label>
                        <select id="dateFormat">
                            <option value="dd/MM/yyyy" selected>JJ/MM/AAAA</option>
                            <option value="MM/dd/yyyy">MM/JJ/AAAA</option>
                            <option value="yyyy-MM-dd">AAAA-MM-JJ</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="itemsPerPage">Éléments par page</label>
                        <select id="itemsPerPage">
                            <option value="10">10</option>
                            <option value="25" selected>25</option>
                            <option value="50">50</option>
                            <option value="100">100</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="autoLogout">Déconnexion automatique (minutes)</label>
                        <select id="autoLogout">
                            <option value="15">15</option>
                            <option value="30" selected>30</option>
                            <option value="60">60</option>
                            <option value="0">Jamais</option>
                        </select>
                    </div>
                    
                    <button class="btn btn-primary" id="savePreferencesBtn">Enregistrer les préférences</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal de modification de l'avatar -->
    <div class="modal" id="avatarModal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Changer la photo de profil</h2>
                <button class="close-modal">&times;</button>
            </div>
            <div class="modal-body">
                <div class="avatar-options">
                    <div class="avatar-option selected" style="background-color: #4a90e2;" data-color="#4a90e2">AD</div>
                    <div class="avatar-option" style="background-color: #e74c3c;" data-color="#e74c3c">AD</div>
                    <div class="avatar-option" style="background-color: #2ecc71;" data-color="#2ecc71">AD</div>
                    <div class="avatar-option" style="background-color: #9b59b6;" data-color="#9b59b6">AD</div>
                </div>
                
                <div class="avatar-upload">
                    <p>Ou téléchargez une image</p>
                    <input type="file" id="avatarUpload" accept="image/*" style="display: none;">
                    <button type="button" class="btn btn-secondary" id="uploadAvatarBtn">Choisir un fichier</button>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" id="cancelAvatarBtn">Annuler</button>
                <button class="btn btn-primary" id="saveAvatarBtn">Enregistrer</button>
            </div>
        </div>
    </div>

    <script>
        // Données de l'administrateur
        let adminData = {
            firstName: "Admin",
            lastName: "Secrétaire",
            email: "admin@gmail.com",
            position: "Administrateur Principal",
            phone: "+228 90 00  00 00",
            bio: "Administrateur principal de l'école de langues, responsable de la gestion des cours, des étudiants et du personnel enseignant.",
            avatarColor: "#4a90e2",
            theme: "light",
            language: "fr",
            notifications: {
                email: true,
                newStudents: true,
                pendingPayments: true,
                weeklyReports: true
            },
            preferences: {
                timezone: "Europe/Paris",
                dateFormat: "dd/MM/yyyy",
                itemsPerPage: 25,
                autoLogout: 30
            }
        };

        // Fonction pour charger les données de l'admin
        function loadAdminData() {
            // Récupérer les données depuis le localStorage ou utiliser les valeurs par défaut
            const savedData = localStorage.getItem('adminSettings');
            if (savedData) {
                adminData = { ...adminData, ...JSON.parse(savedData) };
            }
            
            // Mettre à jour l'interface avec les données
            document.getElementById('firstName').value = adminData.firstName;
            document.getElementById('lastName').value = adminData.lastName;
            document.getElementById('email').value = adminData.email;
            document.getElementById('position').value = adminData.position;
            document.getElementById('phone').value = adminData.phone;
            document.getElementById('bio').value = adminData.bio;
            
            // Mettre à jour l'affichage du nom
            document.getElementById('adminName').textContent = `${adminData.firstName} ${adminData.lastName}`;
            document.getElementById('adminRole').textContent = adminData.position;
            document.getElementById('adminEmail').textContent = adminData.email;
            
            // Mettre à jour l'avatar
            updateAvatar(adminData.avatarColor);
            
            // Mettre à jour le thème
            applyTheme(adminData.theme);
            document.querySelectorAll('.theme-option').forEach(option => {
                option.classList.toggle('selected', option.dataset.theme === adminData.theme);
            });
            
            // Mettre à jour les préférences de langue
            document.getElementById('language').value = adminData.language;
            
            // Mettre à jour les notifications
            document.getElementById('emailNotifications').checked = adminData.notifications.email;
            document.getElementById('newStudentsNotifications').checked = adminData.notifications.newStudents;
            document.getElementById('pendingPaymentsNotifications').checked = adminData.notifications.pendingPayments;
            document.getElementById('weeklyReports').checked = adminData.notifications.weeklyReports;
            
            // Mettre à jour les préférences générales
            document.getElementById('timezone').value = adminData.preferences.timezone;
            document.getElementById('dateFormat').value = adminData.preferences.dateFormat;
            document.getElementById('itemsPerPage').value = adminData.preferences.itemsPerPage;
            document.getElementById('autoLogout').value = adminData.preferences.autoLogout;
        }

        // Fonction pour sauvegarder les données de l'admin
        function saveAdminData() {
            localStorage.setItem('adminSettings', JSON.stringify(adminData));
        }

        // Fonction pour mettre à jour l'avatar
        function updateAvatar(color) {
            const avatar = document.getElementById('profileAvatar');
            avatar.style.backgroundColor = color;
            document.getElementById('avatarInitials').textContent = 
                `${adminData.firstName[0]}${adminData.lastName[0]}`;
        }

        // Fonction pour appliquer le thème
        function applyTheme(theme) {
            if (theme === 'dark') {
                document.body.classList.add('dark-theme');
            } else if (theme === 'light') {
                document.body.classList.remove('dark-theme');
            } else if (theme === 'auto') {
                // Vérifier les préférences système
                if (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) {
                    document.body.classList.add('dark-theme');
                } else {
                    document.body.classList.remove('dark-theme');
                }
            }
            adminData.theme = theme;
        }

        // Initialisation
        document.addEventListener('DOMContentLoaded', () => {
            // Charger les données de l'admin
            loadAdminData();
            
            // Gestion de la navigation entre les sections
            document.querySelectorAll('.settings-nav a').forEach(link => {
                link.addEventListener('click', (e) => {
                    e.preventDefault();
                    
                    // Désactiver tous les liens
                    document.querySelectorAll('.settings-nav a').forEach(a => {
                        a.classList.remove('active');
                    });
                    
                    // Activer le lien cliqué
                    link.classList.add('active');
                    
                    // Masquer toutes les sections
                    document.querySelectorAll('.settings-section').forEach(section => {
                        section.classList.remove('active');
                    });
                    
                    // Afficher la section correspondante
                    const sectionId = link.getAttribute('data-section') + '-section';
                    document.getElementById(sectionId).classList.add('active');
                });
            });
            
            // Gestion du formulaire de profil
            document.getElementById('profileForm').addEventListener('submit', (e) => {
                e.preventDefault();
                
                // Mettre à jour les données
                adminData.firstName = document.getElementById('firstName').value;
                adminData.lastName = document.getElementById('lastName').value;
                adminData.email = document.getElementById('email').value;
                adminData.position = document.getElementById('position').value;
                adminData.phone = document.getElementById('phone').value;
                adminData.bio = document.getElementById('bio').value;
                
                // Mettre à jour l'affichage
                document.getElementById('adminName').textContent = `${adminData.firstName} ${adminData.lastName}`;
                document.getElementById('adminRole').textContent = adminData.position;
                document.getElementById('adminEmail').textContent = adminData.email;
                updateAvatar(adminData.avatarColor);
                
                // Sauvegarder
                saveAdminData();
                
                alert('Profil mis à jour avec succès!');
            });
            
            // Gestion du formulaire de mot de passe
            document.getElementById('passwordForm').addEventListener('submit', (e) => {
                e.preventDefault();
                
                const currentPassword = document.getElementById('currentPassword').value;
                const newPassword = document.getElementById('newPassword').value;
                const confirmPassword = document.getElementById('confirmPassword').value;
                
                // Validation basique
                if (newPassword !== confirmPassword) {
                    alert('Les mots de passe ne correspondent pas!');
                    return;
                }
                
                if (newPassword.length < 8) {
                    alert('Le mot de passe doit contenir au moins 8 caractères!');
                    return;
                }
                
                // Ici, vous enverriez normalement une requête au serveur
                alert('Mot de passe changé avec succès!');
                document.getElementById('passwordForm').reset();
            });
            
            // Gestion du changement de thème
            document.querySelectorAll('.theme-option').forEach(option => {
                option.addEventListener('click', () => {
                    document.querySelectorAll('.theme-option').forEach(o => {
                        o.classList.remove('selected');
                    });
                    option.classList.add('selected');
                    
                    const theme = option.getAttribute('data-theme');
                    applyTheme(theme);
                    saveAdminData();
                });
            });
            
            // Gestion de la couleur d'accent
            document.getElementById('accentColor').addEventListener('change', (e) => {
                const color = e.target.value;
                document.documentElement.style.setProperty('--primary-color', color);
                // Calculer une couleur plus sombre pour --primary-dark
                const darkerColor = shadeColor(color, -20);
                document.documentElement.style.setProperty('--primary-dark', darkerColor);
                
                adminData.avatarColor = color;
                updateAvatar(color);
                saveAdminData();
            });
            
            // Gestion de l'application des paramètres d'apparence
            document.getElementById('applyAppearanceBtn').addEventListener('click', () => {
                adminData.language = document.getElementById('language').value;
                saveAdminData();
                alert('Paramètres d\'apparence appliqués!');
            });
            
            // Gestion des notifications
            document.getElementById('saveNotificationsBtn').addEventListener('click', () => {
                adminData.notifications.email = document.getElementById('emailNotifications').checked;
                adminData.notifications.newStudents = document.getElementById('newStudentsNotifications').checked;
                adminData.notifications.pendingPayments = document.getElementById('pendingPaymentsNotifications').checked;
                adminData.notifications.weeklyReports = document.getElementById('weeklyReports').checked;
                
                saveAdminData();
                alert('Préférences de notifications enregistrées!');
            });
            
            // Gestion des préférences générales
            document.getElementById('savePreferencesBtn').addEventListener('click', () => {
                adminData.preferences.timezone = document.getElementById('timezone').value;
                adminData.preferences.dateFormat = document.getElementById('dateFormat').value;
                adminData.preferences.itemsPerPage = document.getElementById('itemsPerPage').value;
                adminData.preferences.autoLogout = document.getElementById('autoLogout').value;
                
                saveAdminData();
                alert('Préférences générales enregistrées!');
            });
            
            // Gestion de la modification de l'avatar
            document.getElementById('editAvatarBtn').addEventListener('click', () => {
                document.getElementById('avatarModal').style.display = 'flex';
            });
            
            // Gestion des options d'avatar
            document.querySelectorAll('.avatar-option').forEach(option => {
                option.addEventListener('click', () => {
                    document.querySelectorAll('.avatar-option').forEach(o => {
                        o.classList.remove('selected');
                    });
                    option.classList.add('selected');
                    
                    const color = option.getAttribute('data-color');
                    adminData.avatarColor = color;
                    updateAvatar(color);
                });
            });
            
            // Gestion de l'upload d'avatar
            document.getElementById('uploadAvatarBtn').addEventListener('click', () => {
                document.getElementById('avatarUpload').click();
            });
            
            document.getElementById('avatarUpload').addEventListener('change', (e) => {
                if (e.target.files && e.target.files[0]) {
                    const reader = new FileReader();
                    reader.onload = function(event) {
                        const avatar = document.getElementById('profileAvatar');
                        avatar.innerHTML = `<img src="${event.target.result}" alt="Avatar">`;
                        avatar.innerHTML += `<div class="profile-avatar-edit" id="editAvatarBtn"><i>✏️</i></div>`;
                        
                        // Réattacher l'événement au nouveau bouton
                        document.getElementById('editAvatarBtn').addEventListener('click', () => {
                            document.getElementById('avatarModal').style.display = 'flex';
                        });
                    };
                    reader.readAsDataURL(e.target.files[0]);
                }
            });
            
            // Gestion de la fermeture du modal
            document.querySelector('.close-modal').addEventListener('click', () => {
                document.getElementById('avatarModal').style.display = 'none';
            });
            
            document.getElementById('cancelAvatarBtn').addEventListener('click', () => {
                document.getElementById('avatarModal').style.display = 'none';
            });
            
            document.getElementById('saveAvatarBtn').addEventListener('click', () => {
                document.getElementById('avatarModal').style.display = 'none';
                saveAdminData();
                alert('Avatar mis à jour avec succès!');
            });
            
            // Fermer le modal en cliquant en dehors
            window.addEventListener('click', (event) => {
                const modal = document.getElementById('avatarModal');
                if (event.target === modal) {
                    modal.style.display = 'none';
                }
            });
            
            // Gestion de la suppression de compte
            document.getElementById('deleteAccountBtn').addEventListener('click', () => {
                if (confirm('Êtes-vous sûr de vouloir supprimer votre compte? Cette action est irréversible.')) {
                    alert('Compte supprimé (simulation)');
                    // Ici, vous enverriez normalement une requête au serveur
                }
            });
            
            // Gestion des sessions actives
            document.getElementById('viewSessionsBtn').addEventListener('click', () => {
                alert('Fonctionnalité de visualisation des sessions (simulation)');
            });
        });

        // Fonction utilitaire pour assombrir une couleur
        function shadeColor(color, percent) {
            let R = parseInt(color.substring(1, 3), 16);
            let G = parseInt(color.substring(3, 5), 16);
            let B = parseInt(color.substring(5, 7), 16);

            R = parseInt(R * (100 + percent) / 100);
            G = parseInt(G * (100 + percent) / 100);
            B = parseInt(B * (100 + percent) / 100);

            R = (R < 255) ? R : 255;
            G = (G < 255) ? G : 255;
            B = (B < 255) ? B : 255;

            const RR = ((R.toString(16).length === 1) ? "0" + R.toString(16) : R.toString(16));
            const GG = ((G.toString(16).length === 1) ? "0" + G.toString(16) : G.toString(16));
            const BB = ((B.toString(16).length === 1) ? "0" + B.toString(16) : B.toString(16));

            return "#" + RR + GG + BB;
        }
    </script>
</body>
</html>