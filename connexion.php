<?php
require_once 'config/init.php';

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (isset($_SESSION['user'])) {
    header("Location: ./articles/index.php");
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login']); 
    $password = trim($_POST['password']);

    if (empty($login) || empty($password)) {
        $error = "Veuillez remplir tous les champs.";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE login = :login LIMIT 1");
        $stmt->execute([':login' => $login]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        // Note : En production, utilisez password_verify() avec des mots de passe hachés
        if ($user && $password === $user['password']) {
            $_SESSION['user'] = [
                'id' => $user['id'],
                'nom' => $user['nom'],
                'prenom' => $user['prenom'],
                'role' => $user['role'],
                'login' => $user['login']
            ];
            header("Location: ./articles/index.php");
            exit;
        } else {
            $error = "Identifiant ou mot de passe incorrect.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JOTALI - Connexion</title>
    <style>
        :root {
            --bordeaux: #800020;
            --bordeaux-dark: #630d16;
            --bg-gradient: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            --white: #ffffff;
            --text-main: #333;
            --shadow: 0 15px 35px rgba(0,0,0,0.2);
        }

        body {
            font-family: 'Segoe UI', Roboto, sans-serif;
            background: var(--bg-gradient);
            height: 100vh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .container {
            width: 100%;
            max-width: 400px;
            padding: 20px;
        }

        #loginForm {
            background: var(--white);
            padding: 40px;
            border-radius: 12px;
            box-shadow: var(--shadow);
            text-align: center;
        }

        h1 {
            color: var(--bordeaux);
            font-size: 2rem;
            margin-bottom: 30px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        .error {
            background-color: #ffeef0;
            color: #d93025;
            padding: 10px;
            border-radius: 6px;
            border-left: 4px solid #d93025;
            margin-bottom: 20px;
            font-size: 0.9rem;
            text-align: left;
        }

        input {
            width: 100%;
            padding: 14px 16px;
            margin-bottom: 20px;
            border: 1px solid #ddd;
            border-radius: 8px;
            box-sizing: border-box; /* Important pour que le padding n'élargisse pas l'input */
            font-size: 1rem;
            transition: all 0.3s ease;
            background-color: #f9f9f9;
        }

        input:focus {
            outline: none;
            border-color: var(--bordeaux);
            background-color: #fff;
            box-shadow: 0 0 8px rgba(128, 0, 32, 0.1);
        }

        button {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 8px;
            background-color: var(--bordeaux);
            color: white;
            font-size: 1.1rem;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s ease, transform 0.2s ease;
            box-shadow: 0 4px 6px rgba(128, 0, 32, 0.2);
        }

        button:hover {
            background-color: var(--bordeaux-dark);
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(128, 0, 32, 0.3);
        }

        button:hover {
            background-color: var(--bordeaux-dark);
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(128, 0, 32, 0.3);
        }

        button:active {
            transform: translateY(0);
        }

        /* Lien de retour ou fioriture */
        .footer-link {
            margin-top: 25px;
            display: block;
            font-size: 0.85rem;
            color: #777;
            text-decoration: none;
            transition: color 0.3s;
        }

        .footer-link:hover {
            color: var(--bordeaux);
        }
    </style>
</head>
<body>

<div class="container">
    <form id="loginForm" method="POST" action="">
        <h1>JOTALI</h1>

        <?php if ($error): ?>
            <p class="error"><?php echo htmlspecialchars($error); ?></p>
        <?php endif; ?>

        <input type="text" id="login" name="login" 
               value="<?php echo isset($login) ? htmlspecialchars($login) : ''; ?>" 
               placeholder="Identifiant">
        
        <input type="password" id="password" name="password" placeholder="Mot de passe">
        
        <button type="submit">Se connecter</button>

        <a href="accueil.php" class="footer-link">← Retour au site</a>
    </form>
</div>

<script>
document.getElementById('loginForm').addEventListener('submit', function(event) {
    const login = document.getElementById('login').value.trim();
    const password = document.getElementById('password').value.trim();
    
    if (login === "" || password === "") {
        event.preventDefault(); 
        // Une petite animation ou classe rouge sur les inputs pourrait remplacer l'alert
        alert("Veuillez remplir tous les champs !");
    }
});
</script>

</body>
</html>