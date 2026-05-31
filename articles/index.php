<?php
require_once '../config/init.php';

if(session_status() == PHP_SESSION_NONE) {
    session_start();
}

if(!isset($_SESSION['user'])){
    header('Location: ../connexion.php');
    exit;
}

$id_connecte = $_SESSION['user']['id'];
$role_connecte = $_SESSION['user']['role'];

if ($role_connecte === 'admin') {
    $sql = "SELECT a.*, c.nom AS categorie 
            FROM articles a 
            LEFT JOIN categories c ON a.categorie_id = c.id 
            ORDER BY a.date_publication DESC";
    $stmt = $pdo->query($sql);
} else {
    $sql = "SELECT a.*, c.nom AS categorie 
            FROM articles a 
            LEFT JOIN categories c ON a.categorie_id = c.id 
            WHERE a.utilisateur_id = ? 
            ORDER BY a.date_publication DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id_connecte]);
}
$articles = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Jotali</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bordeaux: #630d16;
            --bordeaux-light: #a21a28;
            --bg-gray: #f4f7f6;
            --text-dark: #2d3436;
            --white: #ffffff;
            --shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
            --radius: 12px;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-gray);
            color: var(--text-dark);
            margin: 0;
            padding: 20px;
        }

        .container {
            max-width: 1100px;
            margin: 0 auto;
        }

        /* HEADER DASHBOARD */
        .dashboard-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
            background: var(--white);
            padding: 20px 30px;
            border-radius: var(--radius);
            box-shadow: var(--shadow);
        }

        .dashboard-header h1 {
            margin: 0;
            color: var(--bordeaux);
            font-size: 1.5rem;
        }

        /* BOUTONS ACTIONS */
        .actions-bar {
            display: flex;
            gap: 15px;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }

        .btn {
            padding: 12px 20px;
            border-radius: 8px;
            border: none;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            font-size: 0.9rem;
        }

        .btn-add { background: var(--bordeaux); color: white; }
        .btn-add:hover { background: var(--bordeaux-light); transform: translateY(-2px); }

        .btn-outline { 
            background: white; 
            color: var(--text-dark); 
            border: 1px solid #ddd;
        }
        .btn-outline:hover { background: #f9f9f9; border-color: var(--bordeaux); }

        /* TABLEAU MODERNE */
        .table-container {
            background: var(--white);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            overflow: hidden;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        th {
            background: #f8f9fa;
            padding: 18px;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #636e72;
            border-bottom: 2px solid #edf2f7;
        }

        td {
            padding: 18px;
            border-bottom: 1px solid #edf2f7;
            font-size: 0.95rem;
        }

        tr:hover { background-color: #fcfcfc; }

        .badge-cat {
            background: #fff0f1;
            color: var(--bordeaux);
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        /* ACTIONS DANS LE TABLEAU */
        .btn-sm {
            padding: 6px 12px;
            font-size: 0.8rem;
            margin-right: 5px;
        }

        .btn-mod { background: #e1f5fe; color: #039be5; }
        .btn-mod:hover { background: #039be5; color: white; }

        .btn-sup { background: #ffebee; color: #e53935; }
        .btn-sup:hover { background: #e53935; color: white; }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .dashboard-header { flex-direction: column; gap: 20px; text-align: center; }
            th:nth-child(3), td:nth-child(3) { display: none; } /* Cache la date sur mobile */
        }
    </style>
</head>
<body>

<div class="container">
    <header class="dashboard-header">
        <h1>Dashboard Jotali</h1>
        <div style="display: flex; gap: 10px;">
            <a href="../accueil.php" class="btn btn-outline">Accueil</a>
            <a href="../deconnexion.php" class="btn btn-outline" style="color: #e53935;">Déconnexion</a>
        </div>
    </header>

    <div class="actions-bar">
        <a href="ajouter.php" class="btn btn-add">+ Ajouter un article</a>
        <a href="../categories/index.php" class="btn btn-outline">Catégories</a>
        <?php if ($role_connecte === 'admin'): ?>
            <a href="../utilisateurs/index.php" class="btn btn-outline">Utilisateurs</a>
        <?php endif; ?>
    </div>

    <div class="table-container">
        <?php if (count($articles) > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>Titre de l'article</th>
                        <th>Catégorie</th>
                        <th>Date de publication</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($articles as $article): ?>
                        <tr>
                            <td style="font-weight: 600;"><?= htmlspecialchars($article['titre']) ?></td>
                            <td><span class="badge-cat"><?= htmlspecialchars($article['categorie'] ?? 'Général') ?></span></td>
                            <td style="color: #636e72;"><?= date("d/m/Y", strtotime($article['date_publication'])) ?></td>
                            <td>
                                <a href="modifier.php?id=<?= $article['id'] ?>" class="btn btn-sm btn-mod">Modifier</a>
                                <a href="supprimer.php?id=<?= $article['id'] ?>" class="btn btn-sm btn-sup confirm-action" data-type="article">Supprimer</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div style="padding: 40px; text-align: center; color: #636e72;">
                <p>Aucun article trouvé pour le moment.</p>
                <a href="ajouter.php" class="btn btn-add">Créer mon premier article</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>

    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('msg')) alert(urlParams.get('msg'));
    if (urlParams.get('err')) alert("Erreur : " + urlParams.get('err'));


    const deleteLinks = document.querySelectorAll('.confirm-action');
    deleteLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            if (!confirm(`Attention ! Voulez-vous vraiment supprimer cet article ? Cette action est irréversible.`)) {
                e.preventDefault();
            }
        });
    });
</script>

</body>
</html>