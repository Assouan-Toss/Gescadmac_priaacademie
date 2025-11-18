<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Dashboard - Gescadmac</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    :root {
      --primary: #2d89ef;
      --primary-dark: #1b61c2;
      --primary-light: #5fa8ff;
      --secondary: #6c757d;
      --success: #28a745;
      --warning: #ffc107;
      --danger: #dc3545;
      --light: #f8f9fa;
      --dark: #343a40;
      --white: #ffffff;
      --gray: #6c757d;
      --gray-light: #e9ecef;
      --border-radius: 10px;
      --box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      --transition: all 0.3s ease;
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: "Segoe UI", Arial, sans-serif;
      background-color: #f5f7fa;
      color: #333;
      line-height: 1.6;
    }

    /* HEADER */
    .header {
      background: linear-gradient(135deg, var(--primary), var(--primary-dark));
      color: white;
      padding: 1rem 2rem;
      position: sticky;
      top: 0;
      z-index: 100;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .header-content {
      display: flex;
      align-items: center;
      gap: 1rem;
    }

    .header img {
      height: 50px;
    }

    .header h1 {
      font-size: 1.5rem;
      font-weight: 600;
    }

    .user-info {
      display: flex;
      align-items: center;
      gap: 1rem;
    }

    .user-avatar {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      background-color: var(--primary-light);
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      font-weight: bold;
    }

    .datetime {
      font-size: 0.9rem;
      opacity: 0.9;
    }

    .container {
      display: flex;
      min-height: calc(100vh - 80px);
    }

    /* NAV */
    nav {
      width: 250px;
      background: var(--white);
      display: flex;
      flex-direction: column;
      border-right: 1px solid var(--gray-light);
      padding: 1rem 0;
      transition: var(--transition);
    }

    nav.collapsed {
      width: 70px;
    }

    nav.collapsed .nav-text {
      display: none;
    }

    .nav-toggle {
      display: none;
      position: absolute;
      top: 1rem;
      right: -15px;
      background: var(--primary);
      color: white;
      border: none;
      border-radius: 50%;
      width: 30px;
      height: 30px;
      cursor: pointer;
      z-index: 10;
    }

    nav a {
      padding: 14px 20px;
      text-decoration: none;
      color: var(--dark);
      display: flex;
      align-items: center;
      gap: 12px;
      transition: var(--transition);
      border-left: 3px solid transparent;
    }

    nav a:hover, nav a.active {
      background: rgba(45, 137, 239, 0.1);
      color: var(--primary);
      border-left: 3px solid var(--primary);
    }

    nav a i {
      width: 20px;
      text-align: center;
    }

    /* MAIN */
    main {
      flex: 1;
      padding: 2rem;
      background-color: #f5f7fa;
      overflow-y: auto;
    }

    .welcome-section {
      margin-bottom: 2rem;
    }

    .welcome-section h2 {
      font-size: 1.8rem;
      margin-bottom: 0.5rem;
      color: var(--dark);
    }

    .welcome-section p {
      color: var(--gray);
    }

    /* STATS */
    .stats {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
      gap: 1.5rem;
      margin-bottom: 2rem;
    }

    .card {
      background: var(--white);
      border-radius: var(--border-radius);
      padding: 1.5rem;
      box-shadow: var(--box-shadow);
      transition: var(--transition);
      position: relative;
      overflow: hidden;
    }

    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 15px rgba(0,0,0,0.1);
    }

    .card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 5px;
      height: 100%;
      background-color: var(--primary);
    }

    .card-icon {
      width: 60px;
      height: 60px;
      border-radius: 50%;
      background: rgba(45, 137, 239, 0.1);
      display: flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 1rem;
      color: var(--primary);
      font-size: 1.5rem;
    }

    .card h3 {
      margin: 0.5rem 0;
      font-size: 1rem;
      color: var(--gray);
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }

    .card p {
      font-size: 2rem;
      font-weight: bold;
      color: var(--dark);
      margin-bottom: 0.5rem;
    }

    .card-trend {
      font-size: 0.9rem;
      display: flex;
      align-items: center;
      gap: 5px;
    }

    .trend-up {
      color: var(--success);
    }

    .trend-down {
      color: var(--danger);
    }

    /* AGENDA */
    .agenda {
      background: var(--white);
      border-radius: var(--border-radius);
      padding: 1.5rem;
      box-shadow: var(--box-shadow);
      margin-bottom: 2rem;
    }

    .section-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 1.5rem;
    }

    .section-header h2 {
      font-size: 1.5rem;
      color: var(--dark);
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .section-controls {
      display: flex;
      gap: 10px;
    }

    .search-box {
      position: relative;
    }

    .search-box input {
      padding: 8px 15px 8px 35px;
      border-radius: 5px;
      border: 1px solid var(--gray-light);
      width: 200px;
      transition: var(--transition);
    }

    .search-box input:focus {
      border-color: var(--primary);
      outline: none;
      box-shadow: 0 0 0 2px rgba(45, 137, 239, 0.2);
    }

    .search-box i {
      position: absolute;
      left: 10px;
      top: 50%;
      transform: translateY(-50%);
      color: var(--gray);
    }

    .btn {
      padding: 8px 15px;
      border-radius: 5px;
      border: none;
      cursor: pointer;
      font-weight: 500;
      transition: var(--transition);
      display: flex;
      align-items: center;
      gap: 5px;
    }

    .btn-primary {
      background-color: var(--primary);
      color: white;
    }

    .btn-primary:hover {
      background-color: var(--primary-dark);
    }

    .btn-secondary {
      background-color: var(--gray-light);
      color: var(--dark);
    }

    .btn-secondary:hover {
      background-color: var(--gray);
      color: white;
    }

    table {
      width: 100%;
      border-collapse: collapse;
    }

    th, td {
      padding: 12px 15px;
      border-bottom: 1px solid var(--gray-light);
      text-align: left;
    }

    th {
      background-color: var(--light);
      font-weight: 600;
      color: var(--dark);
    }

    tr:hover {
      background-color: rgba(45, 137, 239, 0.05);
    }

    .status-badge {
      display: inline-block;
      padding: 4px 10px;
      border-radius: 20px;
      font-size: 0.8rem;
      font-weight: 500;
    }

    .status-upcoming {
      background-color: rgba(40, 167, 69, 0.1);
      color: var(--success);
    }

    .status-ongoing {
      background-color: rgba(255, 193, 7, 0.1);
      color: var(--warning);
    }

    .status-completed {
      background-color: rgba(108, 117, 125, 0.1);
      color: var(--secondary);
    }

    /* GALERIE DES COURS */
    .cours {
      background: var(--white);
      border-radius: var(--border-radius);
      padding: 1.5rem;
      box-shadow: var(--box-shadow);
    }

    .galerie {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
      gap: 1.5rem;
    }

    .cours-card {
      background-color: var(--white);
      border-radius: var(--border-radius);
      overflow: hidden;
      box-shadow: 0 3px 10px rgba(0,0,0,0.08);
      transition: var(--transition);
      border: 1px solid var(--gray-light);
    }

    .cours-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 15px rgba(0,0,0,0.1);
    }

    .cours-card img {
      width: 100%;
      height: 160px;
      object-fit: cover;
    }

    .cours-card .desc {
      padding: 1.2rem;
    }

    .cours-card h3 {
      margin: 0 0 0.5rem 0;
      color: var(--primary);
      font-size: 1.2rem;
    }

    .cours-card p {
      font-size: 0.9rem;
      color: var(--gray);
      margin-bottom: 1rem;
    }

    .cours-meta {
      display: flex;
      justify-content: space-between;
      font-size: 0.8rem;
      color: var(--gray);
    }

    .cours-students {
      display: flex;
      align-items: center;
      gap: 5px;
    }

    /* RECENT ACTIVITY */
    .activity {
      background: var(--white);
      border-radius: var(--border-radius);
      padding: 1.5rem;
      box-shadow: var(--box-shadow);
      margin-bottom: 2rem;
    }

    .activity-list {
      list-style: none;
    }

    .activity-item {
      display: flex;
      gap: 15px;
      padding: 15px 0;
      border-bottom: 1px solid var(--gray-light);
    }

    .activity-item:last-child {
      border-bottom: none;
    }

    .activity-icon {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      background: rgba(45, 137, 239, 0.1);
      display: flex;
      align-items: center;
      justify-content: center;
      color: var(--primary);
      flex-shrink: 0;
    }

    .activity-content h4 {
      margin-bottom: 5px;
      font-size: 1rem;
    }

    .activity-content p {
      color: var(--gray);
      font-size: 0.9rem;
    }

    .activity-time {
      font-size: 0.8rem;
      color: var(--gray);
      margin-top: 5px;
    }

    /* RESPONSIVE */
    @media (max-width: 992px) {
      .container {
        flex-direction: column;
      }
      
      nav {
        width: 100%;
        flex-direction: row;
        overflow-x: auto;
        padding: 0;
      }
      
      nav a {
        flex: 1;
        min-width: 120px;
        text-align: center;
        flex-direction: column;
        padding: 10px 5px;
        border-left: none;
        border-bottom: 3px solid transparent;
      }
      
      nav a:hover, nav a.active {
        border-left: none;
        border-bottom: 3px solid var(--primary);
      }
      
      nav a i {
        margin-bottom: 5px;
      }
      
      .nav-toggle {
        display: none;
      }
    }

    @media (max-width: 768px) {
      .header {
        padding: 1rem;
        flex-direction: column;
        gap: 10px;
      }
      
      .header-content {
        flex-direction: column;
        text-align: center;
      }
      
      .user-info {
        flex-direction: column;
        gap: 5px;
      }
      
      main {
        padding: 1rem;
      }
      
      .section-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 15px;
      }
      
      .section-controls {
        width: 100%;
        justify-content: space-between;
      }
      
      .search-box input {
        width: 100%;
      }
      
      .stats {
        grid-template-columns: 1fr;
      }
      
      table {
        display: block;
        overflow-x: auto;
      }
    }

    @media (max-width: 576px) {
      .galerie {
        grid-template-columns: 1fr;
      }
      
      .section-controls {
        flex-direction: column;
        gap: 10px;
      }
      
      .btn {
        justify-content: center;
      }
    }
  </style>
</head>

<body>
  <div class="header">
    <div class="header-content">
      <img src="/assets/icon8-graduation-cap-50.png" alt="Logo Gescadmac" />
      <h1>DASHBOARD - GESCADMAC</h1>
    </div>
    <div class="user-info">
      <div class="user-avatar">AD</div>
      <div class="datetime" id="datetime"></div>
    </div>
  </div>

  <div class="container">
    <nav id="sidebar">
      <button class="nav-toggle" id="navToggle">
        <i class="fas fa-bars"></i>
      </button>
      <a href="cours" class="active">
        <i class="fas fa-book"></i>
        <span class="nav-text">Cours</span>
      </a>
      <a href="inscription">
        <i class="fas fa-edit"></i>
        <span class="nav-text">Inscriptions</span>
      </a>
      <a href="besoin">
        <i class="fas fa-clipboard-list"></i>
        <span class="nav-text">Besoins</span>
      </a>
      <a href="etudiant">
        <i class="fas fa-user-graduate"></i>
        <span class="nav-text">Étudiants</span>
      </a>
      <a href="payement">
        <i class="fas fa-money-bill-wave"></i>
        <span class="nav-text">Paiements</span>
      </a>
      <a href="a-propos.html">
        <i class="fas fa-info-circle"></i>
        <span class="nav-text">À propos</span>
      </a>
      <a href="parametre">
        <i class="fas fa-cog"></i>
        <span class="nav-text">Paramètres</span>
      </a>
    </nav>

    <main>
      <!-- Section de bienvenue -->
      <section class="welcome-section">
        <h2>Salut, Administrateur</h2>
        <p>Voici un aperçu de vos activités récentes et statistiques</p>
      </section>

      <!-- Statistiques -->
      <section class="stats">
        <div class="card">
          <div class="card-icon">
            <i class="fas fa-user-graduate"></i>
          </div>
          <h3>Étudiants inscrits</h3>
          <p id="eleves-count">0</p>
          <div class="card-trend trend-up">
            <i class="fas fa-arrow-up"></i>
            <span>+12% ce mois</span>
          </div>
        </div>
        <div class="card">
          <div class="card-icon">
            <i class="fas fa-file-invoice-dollar"></i>
          </div>
          <h3>Reçus de paiement</h3>
          <p id="recus-count">0</p>
          <div class="card-trend trend-up">
            <i class="fas fa-arrow-up"></i>
            <span>+5% cette semaine</span>
          </div>
        </div>
        <!-- <div class="card">
          <div class="card-icon">
            <i class="fas fa-clipboard-list"></i>
          </div>
          <h3>Besoins exprimés</h3>
          <p id="besoins-count">0</p>
          <div class="card-trend trend-down">
            <i class="fas fa-arrow-down"></i>
            <span>-3% ce mois</span>
          </div>
        </div> -->
        <div class="card">
          <div class="card-icon">
            <i class="fas fa-chalkboard-teacher"></i>
          </div>
          <h3>Cours actifs</h3>
          <p id="cours-count">0</p>
          <div class="card-trend trend-up">
            <i class="fas fa-arrow-up"></i>
            <span>+2 cette semaine</span>
          </div>
        </div>
      </section>

      <!-- Activité récente -->
      <section class="activity">
        <div class="section-header">
          <h2><i class="fas fa-history"></i> Activité récente</h2>
          <button class="btn btn-secondary">
            <i class="fas fa-sync-alt"></i> Actualiser
          </button>
        </div>
        <ul class="activity-list" id="activity-list">
          <!-- Les activités seront ajoutées dynamiquement -->
        </ul>
      </section>

      <!-- Agenda -->
      <section class="agenda">
        <div class="section-header">
          <h2><i class="fas fa-calendar-alt"></i> Agenda de la semaine</h2>
          <div class="section-controls">
            <div class="search-box">
              <i class="fas fa-search"></i>
              <input type="text" id="searchInput" placeholder="Rechercher..." />
            </div>
            <button class="btn btn-primary" id="addEvent">
              <i class="fas fa-plus"></i> Ajouter
            </button>
          </div>
        </div>

        <table>
          <thead>
            <tr>
              <th>Date</th>
              <th>Heure</th>
              <th>Activité</th>
              <th>Responsable</th>
              <th>Statut</th>
            </tr>
          </thead>
          <tbody id="agenda-body"></tbody>
        </table>
      </section>

      <!-- Galerie des cours -->
      <section class="cours">
        <div class="section-header">
          <h2><i class="fas fa-book-open"></i> Galerie des cours</h2>
          <button class="btn btn-secondary">
            <i class="fas fa-eye"></i> Voir tout
          </button>
        </div>
        <div class="galerie" id="galerie-cours"></div>
      </section>
    </main>
  </div>

  <script>
    // --- Données simulées ---
    const stats = { 
      eleves: 154, 
      recus: 97, 
      besoins: 12, 
      cours: 8 
    };

    const agenda = [
      { 
        date: "Lundi 10/11", 
        heure: "09:00", 
        activite: "Allemand - Niveau débutant", 
        responsable: "M. Dupont",
        status: "upcoming"
      },
      { 
        date: "Mardi 11/11", 
        heure: "10:00", 
        activite: "Français - Grammaire avancée", 
        responsable: "Mme Martin",
        status: "ongoing"
      },
      { 
        date: "Mercredi 12/11", 
        heure: "14:00", 
        activite: "Espagnol - Session intensive", 
        responsable: "Direction",
        status: "upcoming"
      },
      { 
        date: "Jeudi 13/11", 
        heure: "08:30", 
        activite: "Russe - Conversation", 
        responsable: "M. Diallo",
        status: "completed"
      },
      { 
        date: "Vendredi 14/11", 
        heure: "15:00", 
        activite: "Portugais - Culture et langue", 
        responsable: "Invité externe",
        status: "upcoming"
      }
    ];

    const cours = [
      { 
        image: "https://images.unsplash.com/photo-1503676260728-1c00da094a0b?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80", 
        titre: "Cours de Français", 
        desc: "Apprentissage des bases et de la grammaire française pour tous niveaux.",
        students: 24,
        duration: "12 semaines"
      },
      { 
        image: "https://images.unsplash.com/photo-1513542789411-b6a5d4f31634?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80", 
        titre: "Cours d'Anglais", 
        desc: "Améliorez votre expression orale et écrite en anglais avec nos méthodes innovantes.",
        students: 32,
        duration: "16 semaines"
      },
      { 
        image: "https://images.unsplash.com/photo-1535551951406-a19828b0a76b?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80", 
        titre: "Cours d'Allemand", 
        desc: "Découvrez la langue et la culture allemande à travers des cours interactifs.",
        students: 18,
        duration: "14 semaines"
      },
      { 
        image: "https://images.unsplash.com/photo-1518837695005-2083093ee35b?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80", 
        titre: "Cours d'Espagnol", 
        desc: "Apprenez l'espagnol avec des locuteurs natifs et des activités culturelles.",
        students: 28,
        duration: "12 semaines"
      }
    ];

    const activities = [
      {
        icon: "fas fa-user-plus",
        title: "Nouvel étudiant inscrit",
        description: "Jean Dupont s'est inscrit au cours d'anglais",
        time: "Il y a 10 minutes"
      },
      {
        icon: "fas fa-file-invoice-dollar",
        title: "Paiement reçu",
        description: "Marie Lambert a payé son cours de français",
        time: "Il y a 2 heures"
      },
      {
        icon: "fas fa-clipboard-list",
        title: "Nouveau besoin exprimé",
        description: "Demande de cours de japonais avancé",
        time: "Il y a 5 heures"
      },
      {
        icon: "fas fa-chalkboard-teacher",
        title: "Cours ajouté",
        description: "Nouveau cours de portugais disponible",
        time: "Il y a 1 jour"
      }
    ];

    // --- Initialisation ---
    document.addEventListener('DOMContentLoaded', function() {
      // Affichage des stats
      document.getElementById('eleves-count').textContent = stats.eleves;
      document.getElementById('recus-count').textContent = stats.recus;
      document.getElementById('besoins-count').textContent = stats.besoins;
      document.getElementById('cours-count').textContent = stats.cours;

      // Affichage de l'agenda
      renderAgenda(agenda);

      // Affichage des activités récentes
      renderActivities(activities);

      // Affichage de la galerie des cours
      renderCoursGallery(cours);

      // Initialisation de la date et heure
      updateDateTime();
      setInterval(updateDateTime, 1000);

      // Gestion de la barre de navigation
      document.getElementById('navToggle').addEventListener('click', toggleNav);
    });

    // --- Fonctions ---
    function renderAgenda(list) {
      const agendaBody = document.getElementById('agenda-body');
      agendaBody.innerHTML = '';
      
      list.forEach(item => {
        const row = document.createElement('tr');
        const statusClass = `status-${item.status}`;
        const statusText = getStatusText(item.status);
        
        row.innerHTML = `
          <td>${item.date}</td>
          <td>${item.heure}</td>
          <td>${item.activite}</td>
          <td>${item.responsable}</td>
          <td><span class="status-badge ${statusClass}">${statusText}</span></td>
        `;
        agendaBody.appendChild(row);
      });
    }

    function getStatusText(status) {
      switch(status) {
        case 'upcoming': return 'À venir';
        case 'ongoing': return 'En cours';
        case 'completed': return 'Terminé';
        default: return 'À venir';
      }
    }

    function renderActivities(activities) {
      const activityList = document.getElementById('activity-list');
      activityList.innerHTML = '';
      
      activities.forEach(activity => {
        const item = document.createElement('li');
        item.className = 'activity-item';
        item.innerHTML = `
          <div class="activity-icon">
            <i class="${activity.icon}"></i>
          </div>
          <div class="activity-content">
            <h4>${activity.title}</h4>
            <p>${activity.description}</p>
            <div class="activity-time">${activity.time}</div>
          </div>
        `;
        activityList.appendChild(item);
      });
    }

    function renderCoursGallery(cours) {
      const galerie = document.getElementById('galerie-cours');
      galerie.innerHTML = '';
      
      cours.forEach(c => {
        const card = document.createElement('div');
        card.classList.add('cours-card');
        card.innerHTML = `
          <img src="${c.image}" alt="${c.titre}">
          <div class="desc">
            <h3>${c.titre}</h3>
            <p>${c.desc}</p>
            <div class="cours-meta">
              <div class="cours-students">
                <i class="fas fa-users"></i>
                <span>${c.students} étudiants</span>
              </div>
              <div>${c.duration}</div>
            </div>
          </div>
        `;
        galerie.appendChild(card);
      });
    }

    // --- Recherche dans l'agenda ---
    document.getElementById('searchInput').addEventListener('input', e => {
      const term = e.target.value.toLowerCase();
      const filtered = agenda.filter(item =>
        item.activite.toLowerCase().includes(term) ||
        item.responsable.toLowerCase().includes(term)
      );
      renderAgenda(filtered);
    });

    // --- Ajouter un événement ---
    document.getElementById('addEvent').addEventListener('click', () => {
      const newItem = {
        date: prompt("Date (ex : Lundi 17/11) :"),
        heure: prompt("Heure (ex : 09:00) :"),
        activite: prompt("Activité :"),
        responsable: prompt("Responsable :"),
        status: "upcoming"
      };
      
      if (newItem.date && newItem.activite) {
        agenda.push(newItem);
        renderAgenda(agenda);
        alert("Nouvel événement ajouté !");
      }
    });

    // --- Date & heure en direct ---
    function updateDateTime() {
      const now = new Date();
      const options = { 
        weekday: 'long', 
        year: 'numeric', 
        month: 'long', 
        day: 'numeric',
        hour: '2-digit', 
        minute: '2-digit',
        second: '2-digit'
      };
      document.getElementById('datetime').textContent = now.toLocaleDateString('fr-FR', options);
    }

    // --- Toggle navigation ---
    function toggleNav() {
      document.getElementById('sidebar').classList.toggle('collapsed');
    }


  </script>
</body>
</html>