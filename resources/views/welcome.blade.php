<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gescadmac</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-image: url('assets/img_bac1.png');
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 130vh;
            margin: 0;
            background-size: cover;
            background-position: center;
            
        }
        h1 {
            color: #333;
        }
        form {
            background: #fff;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            border: 2px solid blue;
        }
        input {
            display: block;
            margin-bottom: 10px;
            padding: 10px;
            width: 100%;
            box-sizing: border-box;
        }
        button {
            padding: 10px 15px;
            background-color: blue;
            color: white;
            border: none;
            border-radius: 3px;
            cursor: pointer;
        }
        button:hover {
            background-color: blue;
            /* transforme : scale(1.05); */
        }
    </style>
</head>
<body>
    <h1>Bienvenu sur GESCADMAC votre outils de travail</h1>

    <form method="POST" action="{{  route('login.post')  }}">
        Connectez-vous pour commencer:
        <!-- authentification du formulaire et de l'utilisateur -->
        @csrf
        <input type="text" name="username" placeholder="Nom d'utilisateur" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Mot de passe" required>
        <button type="submit">Commencer</button>
    </form>
</body>
</html>
