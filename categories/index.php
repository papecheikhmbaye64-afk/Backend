<?php
require_once '../config/init.php';
if (session_status() == PHP_SESSION_NONE) session_start();


$categories = $pdo->query("SELECT * FROM categories ORDER BY nom ASC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des catégories - Jotali</title>
    <style>
        :root {
            --bordeaux: #800020;
            --bordeaux-dark: #4d0013;
            --accent: #d4af37;
            --bg: #f0f2f5;
            --white: #ffffff;
            --shadow: 0 10px 25px rgba(0,0,0,0.05);
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: var(--bg);
            color: #333;
            margin: 0;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        header {
            background: var(--bordeaux-dark);
            padding: 20px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: white;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }

        header h1 { margin: 0; font-size: 1.8rem; letter-spacing: 3px; font-weight: 800; text-transform: uppercase; }

        header nav a button {
            background: transparent;
            border: 1px solid rgba(255,255,255,0.3);
            color: white;
            padding: 10px 20px;
            border-radius: 50px;
            cursor: pointer;
            transition: var(--transition);
        }

        header nav a button:hover { background: var(--white); color: var(--bordeaux-dark); }

        .main-content {
            flex: 1;
            max-width: 1000px;
            width: 90%;
            margin: 50px auto;
        }

        .page-header {
            display: flex;
            flex-direction: column;
            gap: 20px;
            margin-bottom: 40px;
        }

        @media (min-width: 768px) {
            .page-header { flex-direction: row; justify-content: space-between; align-items: center; }
        }

        .header-left h2 {
            color: var(--bordeaux-dark);
            font-size: 2rem;
            margin: 0;
        }

        /* Barre de recherche stylisée */
        .search-container {
            position: relative;
            flex-grow: 1;
            max-width: 400px;
            margin: 0 20px;
        }

        .search-container input {
            width: 100%;
            padding: 12px 20px 12px 45px;
            border-radius: 12px;
            border: 2px solid transparent;
            background: var(--white);
            box-shadow: var(--shadow);
            font-size: 1rem;
            transition: var(--transition);
            box-sizing: border-box;
        }

        .search-container input:focus {
            outline: none;
            border-color: var(--bordeaux);
            box-shadow: 0 0 0 4px rgba(128, 0, 32, 0.1);
        }

        .search-container i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #888;
        }

        .btn-add {
            background: var(--bordeaux);
            color: white;
            text-decoration: none;
            padding: 14px 28px;
            border-radius: 12px;
            font-weight: 600;
            box-shadow: 0 4px 15px rgba(128, 0, 32, 0.3);
            transition: var(--transition);
            white-space: nowrap;
        }

        .btn-add:hover { background: var(--bordeaux-dark); transform: translateY(-3px); }

        .category-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 25px;
        }

        .category-card {
            background: var(--white);
            padding: 25px;
            border-radius: 20px;
            box-shadow: var(--shadow);
            transition: var(--transition);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            border: 1px solid rgba(0,0,0,0.03);
        }

        .category-card.hidden { display: none; }

        .category-name { font-size: 1.3rem; font-weight: 700; color: #2d3436; margin-bottom: 20px; }

        .card-actions { display: flex; gap: 12px; border-top: 1px solid #f1f1f1; padding-top: 15px; }

        .btn-action { flex: 1; text-align: center; padding: 10px; border-radius: 10px; text-decoration: none; font-size: 0.9rem; font-weight: 600; transition: var(--transition); }

        .btn-edit { background: #f8f9fa; color: #636e72; }
        .btn-edit:hover { background: #dfe6e9; color: #2d3436; }

        .btn-delete { background: #fff5f5; color: #e74c3c; border: none; width: 100%; cursor: pointer; }
        .btn-delete:hover { background: #ff7675; color: white; }

        .no-result {
            display: none;
            text-align: center;
            padding: 40px;
            background: var(--white);
            border-radius: 20px;
            grid-column: 1 / -1;
            color: #888;
        }
    </style>
</head>
<body>

<header>
    <h1>JOTALI</h1>
    <nav>
        <a href="../accueil.php"><button>Accueil</button></a>
        <a href="../deconnexion.php"><button>Déconnexion</button></a>
    </nav>
</header>

<div class="main-content">
    <div class="page-header">
        <div class="header-left">
            <h2>Catégories</h2>
        </div>

        <div class="search-container">
            <span style="position: absolute; left: 18px; top: 12px; color: #888;"></span>
            <input type="text" id="searchInput" placeholder="Rechercher une catégorie...">
        </div>

        <a href="./ajouter.php" class="btn-add">+ Ajouter</a>
    </div>

    <div class="category-grid" id="categoryGrid">
        <?php foreach ($categories as $cat): ?>
        <div class="category-card" data-name="<?= strtolower(htmlspecialchars($cat['nom'])) ?>">
            <div class="category-name">
                <?= htmlspecialchars($cat['nom'], ENT_QUOTES, 'UTF-8') ?>
            </div>
            <div class="card-actions">
                <a href="modifier.php?id=<?= $cat['id'] ?>" class="btn-action btn-edit">Modifier</a>
                <a href="supprimer.php?id=<?= $cat['id'] ?>" class="delete-link" style="flex:1">
                    <button class="btn-action btn-delete">Supprimer</button>
                </a>
            </div>
        </div>
        <?php endforeach; ?>
        
        <div id="noResult" class="no-result">
            <p>Aucune catégorie ne correspond à votre recherche.</p>
        </div>
    </div>

    <div class="footer-back" style="margin-top: 50px; text-align: center;">
        <a href="../articles/index.php" style="color: #636e72; text-decoration: none;">← Retour au tableau de bord</a>
    </div>
</div>

<script>
    const searchInput = document.getElementById('searchInput');
    const cards = document.querySelectorAll('.category-card');
    const noResult = document.getElementById('noResult');

    searchInput.addEventListener('input', (e) => {
        const term = e.target.value.toLowerCase().trim();
        let hasVisibleCards = false;

        cards.forEach(card => {
            const name = card.getAttribute('data-name');
            if (name.includes(term)) {
                card.classList.remove('hidden');
                hasVisibleCards = true;
            } else {
                card.classList.add('hidden');
            }
        });

  
        noResult.style.display = hasVisibleCards ? 'none' : 'block';
    });


    document.querySelectorAll('.delete-link').forEach(link => {
        link.addEventListener('click', function(e) {
            if (!confirm("Voulez-vous vraiment supprimer cette catégorie ?")) {
                e.preventDefault(); 
            }
        });
    });

    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.has('msg')) alert(urlParams.get('msg'));
</script>

</body>
</html>