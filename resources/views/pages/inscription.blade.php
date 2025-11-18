<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Inscriptions - Gescadmac</title>
  <link rel="stylesheet" href="assets/styles/dashboard.css" />
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 0;
      background-color: #f5f7fa;
    }

            .buttom {
            display: inline-block;
            padding: 10px 15px;
            background-color: #4a90e2;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            transition: background-color 0.3s ease;
            margin-left: 20px;
            margin-top: 20px;
            }

    .haut {
      background-color: #2d89ef;
      color: white;
      padding: 1rem;
      text-align: center;
    }

    .container {
      display: flex;
    }

    nav {
      width: 220px;
      background: #f4f4f4;
      display: flex;
      flex-direction: column;
      min-height: 100vh;
    }

    nav a {
      padding: 12px;
      text-decoration: none;
      color: #333;
      border-bottom: 1px solid #ddd;
    }

    nav a:hover, nav a.active {
      background: #2d89ef;
      color: white;
    }

    main {
      flex: 1;
      padding: 2rem;
      background: white;
      box-shadow: 0 0 8px rgba(0,0,0,0.1);
      margin-left: 12rem;
      border-radius: 8px;
      width: 900px;
      /* display: flex; */
      /* justify-content: center; */
      /* align-items: center; */
    }

    form {
      display: flex;
      flex-direction: column;
      gap: 1rem;
      width: 800px;
    }

    label {
      font-weight: bold;
      margin-bottom: 0.3rem;
    }

    input, select {
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 6px;
      width: 100%;
      box-sizing: border-box;
    }

    button {
      background-color: #2d89ef;
      color: white;
      padding: 10px 15px;
      border: none;
      border-radius: 6px;
      font-size: 16px;
      cursor: pointer;
    }

    button:hover {
      background-color: #1e5bb8;
    }
  </style>
</head>
<body>
<a  class="buttom" href="/dashboard">Retour</a>


    <main>

      @if(session('success'))
  <div style="color: green; background: #e0ffe0; padding: 10px; border-radius: 5px;">
    {{ session('success') }}
  </div>
@endif
  @if(session('error'))
  <div style="color: red; background: #e0ffe0; padding: 10px; border-radius: 5px;">
    {{ session('error') }}
  </div>
@endif
      <h1>Formulaire d’inscription</h1>
      <p>Remplissez le formulaire ci-dessous pour inscrire un nouvel étudiant.</p><br>

      <form action="inscription" method="POST">
       <!-- // gestion des donnes du formulaire -->


        @csrf
        <div>
          <label for="nom">Nom :</label>
          <input type="text" id="nom" name="nom" placeholder="Entrez votre nom" required />
        </div>

                <div>
          <label for="nom">Prénoms :</label>
          <input type="text" id="nom" name="prenom" placeholder="Entrez votre Prénoms" required />
        </div>

        <div>
          <label for="email">Adresse e-mail :</label>
          <input type="email" id="email" name="email"  placeholder="Entrez votre email" required />
        </div>

        <div>
          <label for="telephone">Numéro de téléphone :</label>
          <input type="tel" id="telephone" name="telephone" placeholder="+228 90 00 00 00" />
        </div>

        <div>
          <label for="date_naissance">Date de naissance :</label>
          <input type="date" id="date_naissance" name="date_naissance" required />
        </div>

        <div>
          <label for="cours">choisi Cours  :</label>
          <select id="cours" name="cours" required>
            <option value="">-- Sélectionner un cours --</option>
            <option value="Anglais">Anglais</option>
            <option value="Espagnol">Espagnol</option>
            <option value="Allemand">Allemand</option>
            <option value="Italien">Italien</option>
            <option value="Portugais">Portugais</option>
            <option value="Chinois">Chinois</option>
            <option value="Japonais">Japonais</option>
            <option value="Russe">Russe</option>
            <option value="Arabe">Arabe</option>
            <option value="fraçnais">Français</option>


          </select>
        </div>

        <div>
          <label for="niveau">Niveau :</label>
          <select id="niveau" name="niveau" required>
            <option value="">-- Choisir un niveau --</option>
            <option value="debutant">Débutant</option>
            <option value="intermediaire">Intermédiaire</option>
            <option value="avance">Avancé</option>
          </select>
        </div>

        <div>
          <label for="adresse">Adresse :</label>
          <input type="text" id="adresse" name="adresse" placeholder="Entrez votre adresse" />
        </div>

        <button type="submit">Envoyer le formulaire</button>
      </form>
    

    </main>
  </div>

</body>
</html>
