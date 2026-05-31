<?php
require_once '../config/init.php';
if (session_status() == PHP_SESSION_NONE) session_start();

if (!isset($_SESSION['user'])) {
    header('Location: index.php');
    exit;
}

$id = $_GET['id'] ?? null;
if (!$id) { header('Location: index.php'); exit; }

$stmt = $pdo->prepare("SELECT * FROM categories WHERE id = ?");
$stmt->execute([$id]);
$cat = $stmt->fetch();

if (!$cat) { header('Location: index.php'); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom']);
    if (!empty($nom)) {
        $update = $pdo->prepare("UPDATE categories SET nom = ? WHERE id = ?");
        $update->execute([$nom, $id]);
        header('Location: index.php?msg=' . urlencode("Catégorie mise à jour !"));
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier Catégorie - Jotali</title>
    <style>
        /* On réutilise les mêmes bases pour une cohérence parfaite */
        :root {
            --bordeaux: #800020;
            --bordeaux-dark: #4d0013;
            --white: #ffffff;
            --shadow: 0 15px 35px rgba(0,0,0,0.1);
        }

        body {
            font-family: 'Inter', -apple-system, sans-serif;
            background: linear-gradient(135deg, #fdfbfb 0%, #ebedee 100%);
            height: 100vh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .form-card {
            background: var(--white);
            padding: 40px;
            border-radius: 24px;
            box-shadow: var(--shadow);
            width: 100%;
            max-width: 450px;
            text-align: center;
            border: 1px solid rgba(0,0,0,0.05);
        }

        h1 {
            color: var(--bordeaux-dark);
            font-size: 1.8rem;
            margin-bottom: 10px;
            font-weight: 800;
        }

        p.subtitle {
            color: #888;
            margin-bottom: 30px;
            font-size: 0.9rem;
        }

        .input-group {
            text-align: left;
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #555;
            font-size: 0.9rem;
        }

        input[type="text"] {
            width: 100%;
            padding: 14px 20px;
            border: 2px solid #eee;
            border-radius: 12px;
            font-size: 1rem;
            transition: all 0.3s ease;
            box-sizing: border-box;
            background: #fcfcfc;
        }

        input[type="text"]:focus {
            outline: none;
            border-color: var(--bordeaux);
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
            padding: 15px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        button[type="submit"]:hover {
            background: var(--bordeaux-dark);
            transform: translateY(-2px);
        }

        .btn-cancel {
            flex: 1;
            background: #f1f1f1;
            color: #666;
            border: none;
            padding: 15px;
            border-radius: 12px;
            font-weight: 600;
            text-decoration: none;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .btn-cancel:hover {
            background: #e5e5e5;
        }
    </style>
</head>
<body>

<div class="form-card">
    <h1>Modifier</h1>
    <p class="subtitle">Mise à jour de la catégorie : <strong><?= htmlspecialchars($cat['nom']) ?></strong></p>
    
    <form method="POST" id="editCategoryForm">
        <div class="input-group">
            <label>Nouveau nom</label>
            <input type="text" name="nom" id="nomEdit" value="<?= htmlspecialchars($cat['nom'], ENT_QUOTES, 'UTF-8') ?>" required>
        </div>

        <div class="btn-group">
            <a href="index.php" class="btn-cancel">Annuler</a>
            <button type="submit">Mettre à jour</button>
        </div>
    </form>
</div>

<script>
    document.getElementById('editCategoryForm').addEventListener('submit', function(e) {
        const nouveauNom = document.getElementById('nomEdit').value.trim();
        if (nouveauNom === "") {
            e.preventDefault();
            alert("Le nom ne peut pas être vide.");
        }
    });
</script>

</body>
</html>