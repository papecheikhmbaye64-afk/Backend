<?php
require_once '../config/init.php';
if (session_status() == PHP_SESSION_NONE) session_start();

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') { 
    header('Location: index.php'); 
    exit; 
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom']);
    $prenom = trim($_POST['prenom']);
    $login = trim($_POST['login']);
    $role = $_POST['role'];
    $pass = $_POST['password']; 

    if (!empty($nom) && !empty($login) && !empty($pass)) {
        // Note: Pensez à utiliser password_hash() pour la sécurité
        $stmt = $pdo->prepare("INSERT INTO utilisateurs (nom, prenom, login, password, role) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$nom, $prenom, $login, $pass, $role]);
        header('Location: index.php?msg=Utilisateur ajouté avec succès');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter Utilisateur - JOTALI</title>
    <style>
        :root {
            --bordeaux: #800020;
            --bordeaux-dark: #4d0013;
            --white: #ffffff;
            --shadow: 0 15px 35px rgba(0,0,0,0.1);
        }

        body {
            font-family: 'Inter', -apple-system, sans-serif;
            background: linear-gradient(135deg, #fdfbfb 0%, #ebedee 100%);
            min-height: 100vh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .form-card {
            background: var(--white);
            padding: 40px;
            border-radius: 24px;
            box-shadow: var(--shadow);
            width: 100%;
            max-width: 500px;
            border: 1px solid rgba(0,0,0,0.05);
        }

        h1 {
            color: var(--bordeaux-dark);
            font-size: 1.8rem;
            margin-bottom: 30px;
            text-align: center;
            font-weight: 800;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-bottom: 15px;
        }

        .input-group {
            margin-bottom: 20px;
            text-align: left;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #555;
            font-size: 0.85rem;
            padding-left: 5px;
        }

        input, select {
            width: 100%;
            padding: 14px 18px;
            border: 2px solid #eee;
            border-radius: 12px;
            font-size: 1rem;
            transition: all 0.3s ease;
            box-sizing: border-box;
            background: #fafafa;
        }

        input:focus, select:focus {
            outline: none;
            border-color: var(--bordeaux);
            background: #fff;
            box-shadow: 0 0 0 4px rgba(128, 0, 32, 0.1);
        }

        .btn-group {
            display: flex;
            gap: 15px;
            margin-top: 30px;
        }

        button[type="submit"] {
            flex: 2;
            background: var(--bordeaux);
            color: white;
            border: none;
            padding: 16px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        button[type="submit"]:hover {
            background: var(--bordeaux-dark);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(128, 0, 32, 0.2);
        }

        .btn-cancel {
            flex: 1;
            background: #f1f1f1;
            color: #666;
            text-decoration: none;
            padding: 16px;
            border-radius: 12px;
            font-weight: 600;
            text-align: center;
            transition: 0.3s;
        }

        .btn-cancel:hover { background: #e5e5e5; }
    </style>
</head>
<body>

<div class="form-card">
    <h1>Nouvel Utilisateur</h1>
    
    <form method="POST" id="userForm">
        <div class="form-row">
            <div class="input-group">
                <label>Prénom</label>
                <input type="text" name="prenom" id="prenom" placeholder="Ex: Jean">
            </div>
            <div class="input-group">
                <label>Nom</label>
                <input type="text" name="nom" id="nom" placeholder="Ex: Dupont">
            </div>
        </div>

        <div class="input-group">
            <label>Identifiant (Login)</label>
            <input type="text" name="login" id="login" placeholder="Identifiant de connexion">
        </div>

        <div class="input-group">
            <label>Mot de passe</label>
            <input type="password" name="password" id="password" placeholder="••••••••">
        </div>

        <div class="input-group">
            <label>Rôle du compte</label>
            <select name="role">
                <option value="editeur">Editeur</option>
                <option value="admin">Administrateur</option>
            </select>
        </div>

        <div class="btn-group">
            <a href="index.php" class="btn-cancel">Annuler</a>
            <button type="submit">Créer le compte</button>
        </div>
    </form>
</div>

<script>
    document.getElementById('userForm').addEventListener('submit', function(e) {
        const login = document.getElementById('login').value.trim();
        const nom = document.getElementById('nom').value.trim();
        const prenom = document.getElementById('prenom').value.trim();
        const pass = document.getElementById('password').value;
       
        if(login === "" || prenom === "" || nom === "" || pass === ""){
            e.preventDefault();
            alert("Tous les champs doivent être remplis !");
        } else if (login.length < 3 ) {
            e.preventDefault();
            alert("Le login doit faire au moins 3 caractères.");
        } else if (pass.length < 4) {
            e.preventDefault();
            alert("Le mot de passe est trop court (minimum 4 caractères).");
        } 
    });
</script>
</body>
</html>