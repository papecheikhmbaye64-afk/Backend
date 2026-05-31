<?php
require_once '../config/init.php';
if (session_status() == PHP_SESSION_NONE) session_start();

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header('Location: ../index.php?err=' . urlencode("Zone réservée à l'administration."));
    exit;
}

$stmt = $pdo->query("SELECT id, nom, prenom, login, role FROM utilisateurs ORDER BY nom ASC");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Utilisateurs - Jotali</title>
    <style>
        :root {
            --bordeaux: #800020;
            --bordeaux-dark: #4d0013;
            --bg: #f4f7f6;
            --white: #ffffff;
            --shadow: 0 10px 30px rgba(0,0,0,0.08);
            --transition: all 0.3s ease;
        }

        body {
            font-family: 'Inter', -apple-system, sans-serif;
            background-color: var(--bg);
            color: #333;
            margin: 0;
            line-height: 1.6;
        }

        /* Header Somptueux */
        header {
            background: var(--bordeaux-dark);
            padding: 20px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: white;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }

        header h1 {
            margin: 0;
            font-size: 1.6rem;
            letter-spacing: 2px;
            text-transform: uppercase;
            font-weight: 800;
        }

        header nav a button {
            background: rgba(255,255,255,0.1);
            border: 1px solid rgba(255,255,255,0.2);
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            cursor: pointer;
            transition: var(--transition);
        }

        header nav a button:hover {
            background: var(--white);
            color: var(--bordeaux-dark);
        }

        .container {
            max-width: 1100px;
            margin: 50px auto;
            padding: 0 20px;
        }

        /* Barre d'outils (Recherche + Ajout) */
        .toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
            gap: 20px;
            flex-wrap: wrap;
        }

        .search-box {
            flex: 1;
            min-width: 300px;
            position: relative;
        }

        .search-box input {
            width: 100%;
            padding: 15px 20px;
            border-radius: 12px;
            border: none;
            box-shadow: var(--shadow);
            font-size: 1rem;
            outline: none;
        }

        .btn-add {
            background: var(--bordeaux);
            color: white;
            text-decoration: none;
            padding: 15px 30px;
            border-radius: 12px;
            font-weight: 700;
            transition: var(--transition);
            box-shadow: 0 4px 15px rgba(128, 0, 32, 0.2);
        }

        .btn-add:hover {
            background: var(--bordeaux-dark);
            transform: translateY(-2px);
        }

        /* Grille des Utilisateurs */
        .user-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 25px;
        }

        .user-card {
            background: var(--white);
            border-radius: 20px;
            padding: 30px;
            box-shadow: var(--shadow);
            transition: var(--transition);
            border: 1px solid rgba(0,0,0,0.02);
            position: relative;
            overflow: hidden;
        }

        .user-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.12);
        }

        .user-card.hidden { display: none; }

        /* Badge de rôle */
        .role-badge {
            position: absolute;
            top: 20px;
            right: 20px;
            font-size: 0.7rem;
            font-weight: 800;
            padding: 5px 12px;
            border-radius: 50px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .role-admin { background: #fff0f3; color: var(--bordeaux); }
        .role-user { background: #f0f4ff; color: #304ffd; }

        .user-info h3 {
            margin: 0 0 5px 0;
            font-size: 1.3rem;
            color: #1a1a1a;
        }

        .user-login {
            color: #888;
            font-size: 0.9rem;
            margin-bottom: 25px;
            display: block;
        }

        /* Actions sur la carte */
        .user-actions {
            display: flex;
            gap: 10px;
            border-top: 1px solid #f0f0f0;
            padding-top: 20px;
        }

        .action-link {
            flex: 1;
            text-align: center;
            text-decoration: none;
            padding: 10px;
            border-radius: 8px;
            font-size: 0.85rem;
            font-weight: 600;
            transition: var(--transition);
        }

        .btn-edit { background: #f8f9fa; color: #555; }
        .btn-edit:hover { background: #eee; }

        .btn-delete { background: #fff5f5; color: #e74c3c; border: none; cursor: pointer; width: 100%; font-family: inherit; }
        .btn-delete:hover { background: #e74c3c; color: white; }

        .no-result {
            grid-column: 1 / -1;
            text-align: center;
            padding: 50px;
            background: white;
            border-radius: 20px;
            color: #888;
            display: none;
        }
    </style>
</head>
<body>

<header>
    <h1>JOTALI <span style="font-weight: 300; font-size: 0.8rem; vertical-align: middle; margin-left: 10px;">• ADMIN</span></h1>
    <nav>
        <a href="../accueil.php"><button>Accueil</button></a>
        <a href="../deconnexion.php"><button>Déconnexion</button></a>
    </nav>
</header>

<div class="container">
    <div class="toolbar">
        <div class="search-box">
            <input type="text" id="userSearch" placeholder="Rechercher un membre par nom ou login...">
        </div>
        <a href="ajouter.php" class="btn-add">Nouvel Utilisateur</a>
    </div>

    <div class="user-grid" id="userGrid">
        <?php foreach ($users as $u): ?>
        <div class="user-card" data-search="<?= strtolower(htmlspecialchars($u['prenom'].' '.$u['nom'].' '.$u['login'])) ?>">
            <span class="role-badge role-<?= $u['role'] ?>"><?= $u['role'] ?></span>
            
            <div class="user-info">
                <h3><?= htmlspecialchars($u['prenom'] . ' ' . $u['nom']) ?></h3>
                <span class="user-login">@<?= htmlspecialchars($u['login']) ?></span>
            </div>

            <div class="user-actions">
                <a href="modifier.php?id=<?= $u['id'] ?>" class="action-link btn-edit">Modifier profil</a>
                
                <?php if ($u['id'] != $_SESSION['user']['id']): ?>
                    <a href="supprimer.php?id=<?= $u['id'] ?>" class="delete-btn action-link" style="flex:1" 
                       data-name="<?= htmlspecialchars($u['prenom'] . ' ' . $u['nom']) ?>">
                        <button class="btn-delete action-link" style="padding:0">Supprimer</button>
                    </a>
                <?php else: ?>
                    <span class="action-link" style="background: #fdfdfd; color: #ccc; cursor: not-allowed;">Session active</span>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>

        <div id="noResult" class="no-result">
            Aucun utilisateur trouvé pour cette recherche.
        </div>
    </div>

    <div style="margin-top: 40px; text-align: center;">
        <a href="../articles/index.php" style="color: #888; text-decoration: none; font-size: 0.9rem;">← Retour au Dashboard</a>
    </div>
</div>

<script>
    // Recherche dynamique
    const searchInput = document.getElementById('userSearch');
    const userCards = document.querySelectorAll('.user-card');
    const noResult = document.getElementById('noResult');

    searchInput.addEventListener('input', (e) => {
        const value = e.target.value.toLowerCase().trim();
        let count = 0;

        userCards.forEach(card => {
            const searchable = card.getAttribute('data-search');
            if (searchable.includes(value)) {
                card.classList.remove('hidden');
                count++;
            } else {
                card.classList.add('hidden');
            }
        });

        noResult.style.display = count === 0 ? 'block' : 'none';
    });

    // Confirmation de suppression
    document.querySelectorAll('.delete-btn').forEach(link => {
        link.addEventListener('click', function(e) {
            const userName = this.getAttribute('data-name');
            if (!confirm(`Confirmez-vous la suppression définitive de l'utilisateur ${userName} ?`)) {
                e.preventDefault();
            }
        });
    });

    // Gestion des messages URL
    const msg = new URLSearchParams(window.location.search).get('msg');
    if (msg) alert(msg);
</script>

</body>
</html>