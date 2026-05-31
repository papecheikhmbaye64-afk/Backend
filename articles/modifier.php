<?php
require_once '../config/init.php';
if (session_status() == PHP_SESSION_NONE) { session_start(); }

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) { header('Location: index.php'); exit; }
$id = intval($_GET['id']);


$stmt = $pdo->prepare("SELECT * FROM articles WHERE id = :id");
$stmt->execute([':id' => $id]);
$article = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$article) { header('Location: index.php'); exit; }

$categories = $pdo->query("SELECT * FROM categories ORDER BY nom ASC")->fetchAll(PDO::FETCH_ASSOC);
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre = trim($_POST['titre']);
    $contenu = trim($_POST['contenu']);
    $categorie_id = $_POST['categorie'];

    if (empty($titre)) $errors[] = "Le titre est obligatoire.";
    if (empty($contenu)) $errors[] = "Le contenu est obligatoire.";
    if (empty($categorie_id)) $errors[] = "Veuillez choisir une catégorie.";

    if (!$errors) {
        $stmt = $pdo->prepare("UPDATE articles SET titre = :titre, contenu = :contenu, categorie_id = :categorie WHERE id = :id");
        $stmt->execute([
            ':titre' => $titre,
            ':contenu' => $contenu,
            ':categorie' => $categorie_id,
            ':id' => $id
        ]);
        header('Location: index.php?msg=Article modifié avec succès');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier l'article - Jotali</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --bordeaux: #630d16; --bordeaux-light: #a21a28; --bg: #f4f7f6; --white: #ffffff; --text: #2d3436; --radius: 12px; --shadow: 0 10px 25px rgba(0,0,0,0.05); }
        body { font-family: 'Inter', sans-serif; background-color: var(--bg); display: flex; justify-content: center; align-items: center; min-height: 100vh; padding: 20px; margin:0;}
        .form-card { background: var(--white); max-width: 700px; width: 100%; padding: 40px; border-radius: var(--radius); box-shadow: var(--shadow); }
        h1 { color: var(--bordeaux); border-bottom: 2px solid #f0f0f0; padding-bottom: 15px; margin-bottom: 30px; font-size: 1.8rem;}
        .form-group { margin-bottom: 20px; }
        label { display: block; font-weight: 600; margin-bottom: 8px; }
        input[type="text"], select, textarea { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; font-family: inherit; box-sizing: border-box;}
        textarea { min-height: 200px; }
        .btn-container { display: flex; gap: 15px; margin-top: 30px; }
        button { flex: 2; padding: 14px; background: var(--bordeaux); color: white; border: none; border-radius: 8px; font-weight: 700; cursor: pointer; }
        .btn-cancel { flex: 1; background: #eee; color: #666; text-align: center; text-decoration: none; padding: 14px; border-radius: 8px; font-weight: 600; }
        .error-list { background: #fff5f5; color: #c0392b; padding: 15px; border-radius: 8px; margin-bottom: 25px; list-style: none;}
    </style>
</head>
<body>

<div class="form-card">
    <h1>Modifier l'article</h1>

    <?php if ($errors): ?>
        <ul class="error-list">
            <?php foreach ($errors as $e) echo "<li> $e</li>"; ?>
        </ul>
    <?php endif; ?>

    <form method="POST">
        <div class="form-group">
            <label>Titre de l'article</label>
            <input type="text" name="titre" value="<?= htmlspecialchars($article['titre']) ?>">
        </div>

        <div class="form-group">
            <label>Catégorie</label>
            <select name="categorie">
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= $cat['id'] ?>" <?= ($article['categorie_id'] == $cat['id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($cat['nom']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label>Contenu</label>
            <textarea name="contenu"><?= htmlspecialchars($article['contenu']) ?></textarea>
        </div>

        <div class="btn-container">
            <a href="index.php" class="btn-cancel">Annuler</a>
            <button type="submit">Enregistrer les modifications</button>
        </div>
    </form>
</div>

</body>
</html>