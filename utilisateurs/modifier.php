<?php
require_once '../config/init.php';
if (session_status() == PHP_SESSION_NONE) session_start();

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') { header('Location: index.php'); exit; }

$id = $_GET['id'] ?? null;
$stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE id = ?");
$stmt->execute([$id]);
$u = $stmt->fetch();

if (!$u) { header('Location: index.php'); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom']);
    $prenom = trim($_POST['prenom']);
    $login = trim($_POST['login']);
    $role = $_POST['role'];
    $new_pass = $_POST['password'];

    if (!empty($new_pass)) {
        $sql = "UPDATE utilisateurs SET nom=?, prenom=?, login=?, role=?, password=? WHERE id=?";
        $params = [$nom, $prenom, $login, $role, $new_pass, $id]; // Note: Utiliser password_hash en prod
    } else {
        $sql = "UPDATE utilisateurs SET nom=?, prenom=?, login=?, role=? WHERE id=?";
        $params = [$nom, $prenom, $login, $role, $id];
    }

    $pdo->prepare($sql)->execute($params);
    header('Location: index.php?msg=Profil mis à jour');
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier Utilisateur - JOTALI</title>
    <style>
        /* Design identique au fichier ajouter.php */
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

        h1 { color: var(--bordeaux-dark); font-size: 1.8rem; margin-bottom: 5px; text-align: center; font-weight: 800; }
        .subtitle { text-align: center; color: #888; font-size: 0.9rem; margin-bottom: 30px; }

        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 15px; }
        .input-group { margin-bottom: 20px; text-align: left; }
        label { display: block; margin-bottom: 8px; font-weight: 600; color: #555; font-size: 0.85rem; }

        input, select {
            width: 100%;
            padding: 14px 18px;
            border: 2px solid #eee;
            border-radius: 12px;
            font-size: 1rem;
            transition: all 0.3s ease;
            box-sizing: border-box;
            background: #fcfcfc;
        }

        input:focus, select:focus {
            outline: none;
            border-color: var(--bordeaux);
            box-shadow: 0 0 0 4px rgba(128, 0, 32, 0.1);
        }

        .btn-group { display: flex; gap: 15px; margin-top: 30px; }
        button[type="submit"] {
            flex: 2;
            background: var(--bordeaux);
            color: white;
            border: none;
            padding: 16px;
            border-radius: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: 0.3s;
        }
        button[type="submit"]:hover { background: var(--bordeaux-dark); transform: translateY(-2px); }
        .btn-cancel {
            flex: 1; background: #f1f1f1; color: #666; text-decoration: none; padding: 16px;
            border-radius: 12px; font-weight: 600; text-align: center;
        }
    </style>
</head>
<body>

<div class="form-card">
    <h1>Modifier le profil</h1>
    <p class="subtitle">Utilisateur : <strong>@<?= htmlspecialchars($u['login']) ?></strong></p>
    
    <form method="POST" id="editForm">
        <div class="form-row">
            <div class="input-group">
                <label>Prénom</label>
                <input type="text" name="prenom" id="prenom" value="<?= htmlspecialchars($u['prenom']) ?>" required>
            </div>
            <div class="input-group">
                <label>Nom</label>
                <input type="text" name="nom" id="nom" value="<?= htmlspecialchars($u['nom']) ?>" required>
            </div>
        </div>

        <div class="input-group">
            <label>Identifiant</label>
            <input type="text" name="login" id="login" value="<?= htmlspecialchars($u['login']) ?>" required>
        </div>

        <div class="input-group">
            <label>Rôle</label>
            <select name="role" id="role">
                <option value="editeur" <?= $u['role'] == 'editeur' ? 'selected' : '' ?>>Editeur</option>
                <option value="admin" <?= $u['role'] == 'admin' ? 'selected' : '' ?>>Administrateur</option>
            </select>
        </div>

        <div class="input-group">
            <label>Mot de passe (laisser vide pour ne pas changer)</label>
            <input type="password" name="password" id="password" placeholder="Nouveau mot de passe">
        </div>

        <div class="btn-group">
            <a href="index.php" class="btn-cancel">Annuler</a>
            <button type="submit">Enregistrer</button>
        </div>
    </form>
</div>

<script>
    document.getElementById('editForm').addEventListener('submit', function(e) {
        const currentRole = "<?= $u['role'] ?>";
        const newRole = document.getElementById('role').value;

        if (currentRole === 'admin' && newRole === 'editeur') {
            if (!confirm("Attention : Vous allez retirer les droits administrateur à cet utilisateur. Continuer ?")) {
                e.preventDefault();
            }
        }
    });
</script>
</body>
</html>