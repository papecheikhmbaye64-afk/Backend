<?php
require_once '../config/init.php';

if (session_status() == PHP_SESSION_NONE) { session_start(); }

$categories = $pdo->query("SELECT * FROM categories ORDER BY nom ASC")->fetchAll(PDO::FETCH_ASSOC);
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre = trim($_POST['titre']);
    $contenu = trim($_POST['contenu']);
    $categorie_id = $_POST['categorie'];

    if (empty($titre)) $errors[] = "Le titre est obligatoire.";
    if (empty($contenu)) $errors[] = "Le contenu est obligatoire.";
    if (empty($categorie_id)) $errors[] = "Veuillez choisir une catégorie.";

    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO articles (titre, contenu, categorie_id, utilisateur_id, date_publication) VALUES (:titre, :contenu, :categorie, :auteur, NOW())");
            $stmt->execute([
                ':titre'     => $titre, 
                ':contenu'   => $contenu,
                ':categorie' => $categorie_id,
                ':auteur'    => $_SESSION['user']['id']
            ]);
            header('Location: index.php?msg=' . urlencode('Article ajouté avec succès !'));           
            exit;
        } catch (PDOException $e) {
            $errors[] = "Erreur : " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nouvel Article - Jotali</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bordeaux: #630d16;
            --bordeaux-light: #a21a28;
            --bg: #f4f7f6;
            --white: #ffffff;
            --text: #2d3436;
            --radius: 12px;
            --shadow: 0 10px 25px rgba(0,0,0,0.05);
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg);
            color: var(--text);
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        .form-card {
            background: var(--white);
            max-width: 700px;
            width: 100%;
            padding: 40px;
            border-radius: var(--radius);
            box-shadow: var(--shadow);
        }

        h1 {
            margin-top: 0;
            font-size: 1.8rem;
            color: var(--bordeaux);
            border-bottom: 2px solid #f0f0f0;
            padding-bottom: 15px;
            margin-bottom: 30px;
        }

        .form-group { margin-bottom: 20px; }

        label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
            font-size: 0.9rem;
        }

        input[type="text"], select, textarea {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-family: inherit;
            font-size: 1rem;
            box-sizing: border-box;
            transition: border-color 0.3s;
        }

        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: var(--bordeaux);
            box-shadow: 0 0 0 3px rgba(99, 13, 22, 0.1);
        }

        textarea { resize: vertical; min-height: 200px; }

        .btn-container {
            display: flex;
            gap: 15px;
            margin-top: 30px;
        }

        button {
            flex: 2;
            padding: 14px;
            background: var(--bordeaux);
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: 700;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover { background: var(--bordeaux-light); transform: translateY(-2px); }

        .btn-cancel {
            flex: 1;
            background: #eee;
            color: #666;
            text-align: center;
            text-decoration: none;
            padding: 14px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.9rem;
        }

        .btn-cancel:hover { background: #e0e0e0; }

        .error-list {
            background: #fff5f5;
            color: #c0392b;
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 25px;
            list-style: none;
        }
    </style>
</head>
<body>

<div class="form-card">
    <h1>Nouvel Article</h1>

    <?php if ($errors): ?>
        <ul class="error-list">
            <?php foreach ($errors as $e) echo "<li> $e</li>"; ?>
        </ul>
    <?php endif; ?>

    <form method="POST" id="articleForm">
        <div class="form-group">
            <label for="titre">Titre de l'article</label>
            <input type="text" name="titre" id="titre" placeholder="Ex: Les tendances du design 2024" value="<?= isset($titre) ? htmlspecialchars($titre) : '' ?>">
        </div>

        <div class="form-group">
            <label for="categorie">Catégorie</label>
            <select name="categorie" id="categorie">
                <option value=""> Sélectionner </option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= $cat['id'] ?>" <?= (isset($categorie_id) && $categorie_id == $cat['id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($cat['nom']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="contenu">Contenu détaillé</label>
            <textarea name="contenu" id="contenu" placeholder="Écrivez votre contenu ici..."><?= isset($contenu) ? htmlspecialchars($contenu) : '' ?></textarea>
        </div>

        <div class="btn-container">
            <a href="index.php" class="btn-cancel">Annuler</a>
            <button type="submit">Publier l'article</button>
        </div>
    </form>
</div>

<script>
    document.getElementById("articleForm").addEventListener('submit', function(e) {
        const titre = document.getElementById('titre').value.trim();
        const contenu = document.getElementById('contenu').value.trim();
        const cat = document.getElementById('categorie').value;

        if(!titre || !contenu || !cat) {
            e.preventDefault();
            alert("Veuillez remplir tous les champs obligatoires.");
        }
    });
</script>

</body>
</html>