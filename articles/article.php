<?php
require_once '../config/init.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: ../accueil.php');
    exit;
}

$id = (int) $_GET['id'];

$stmt = $pdo->prepare("
    SELECT a.*, 
           u.nom AS auteur_nom, 
           u.prenom AS auteur_prenom, 
           c.nom AS categorie
    FROM articles a
    LEFT JOIN utilisateurs u ON a.utilisateur_id = u.id
    LEFT JOIN categories c ON a.categorie_id = c.id
    WHERE a.id = :id
");

$stmt->execute([':id' => $id]);
$article = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$article) {
    header('Location: ../accueil.php');
    exit;
}

include('../entete.php'); // L'entête contient déjà les styles de base (vars, fonts)
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($article['titre']) ?> - Jotali</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Inter:wght@400;600&family=Lora:ital,wght@0,400;0,500;1,400&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --bordeaux: #630d16;
            --text-main: #2d3436;
            --text-muted: #636e72;
            --bg-body: #f9f9f9;
        }

        body {
            background-color: var(--bg-body);
            color: var(--text-main);
            line-height: 1.8;
            margin: 0;
            font-family: 'Inter', sans-serif;
        }

        .article-container {
            max-width: 800px;
            margin: 60px auto;
            background: #fff;
            padding: 60px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        }

        /* En-tête de l'article */
        .article-header {
            text-align: center;
            margin-bottom: 40px;
        }

        .category-badge {
            display: inline-block;
            background: #fdf2f3;
            color: var(--bordeaux);
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 20px;
        }

        .article-title {
            font-family: 'Playfair Display', serif;
            font-size: 3rem;
            line-height: 1.1;
            margin: 0 0 20px 0;
            color: #1a1a1a;
        }

        .article-meta {
            font-size: 0.95rem;
            color: var(--text-muted);
            display: flex;
            justify-content: center;
            gap: 15px;
            align-items: center;
        }

        .separator {
            width: 50px;
            height: 3px;
            background: var(--bordeaux);
            margin: 30px auto;
        }

        /* Corps de l'article */
        .article-content {
            font-family: 'Lora', serif; /* Police Serif pour une lecture longue plus agréable */
            font-size: 1.2rem;
            color: #333;
            text-align: justify;
        }

        /* Footer / Retour */
        .article-footer {
            margin-top: 50px;
            padding-top: 30px;
            border-top: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .btn-back {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            color: var(--bordeaux);
            text-decoration: none;
            font-weight: 700;
            font-size: 0.9rem;
            transition: transform 0.2s;
        }

        .btn-back:hover {
            transform: translateX(-5px);
        }

        /* Adaptabilité mobile */
        @media (max-width: 768px) {
            .article-container {
                margin: 20px;
                padding: 30px;
            }
            .article-title {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>

<main class="article-container">
    <header class="article-header">
        <span class="category-badge"><?= htmlspecialchars($article['categorie'] ?? 'Général') ?></span>
        
        <h1 class="article-title"><?= htmlspecialchars($article['titre']) ?></h1>
        
        <div class="article-meta">
            <span>Par <strong><?= htmlspecialchars($article['auteur_prenom'] . ' ' . $article['auteur_nom']) ?></strong></span>
            <span>•</span>
            <span>Publié le <?= date("d M Y", strtotime($article['date_publication'])) ?></span>
        </div>

        <div class="separator"></div>
    </header>

    <section class="article-content">
        <?= nl2br(htmlspecialchars($article['contenu'])) ?>
    </section>

    <footer class="article-footer">
        <a href="../accueil.php" class="btn-back">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
            RETOUR À L'ACCUEIL
        </a>

        <div style="font-size: 0.8rem; color: #999;">
            ID Article : #<?= $article['id'] ?>
        </div>
    </footer>
</main>

</body>
</html>