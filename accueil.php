<?php
require_once 'config/init.php';

// 1. RÉCUPÉRATION DES PARAMÈTRES (Pagination, Catégorie, Recherche)
$articlesParPage = 5;
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int) $_GET['page'] : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $articlesParPage;

$cat_id = isset($_GET['categorie']) && is_numeric($_GET['categorie']) ? (int)$_GET['categorie'] : null;
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

// Construction des liens pour la pagination
$cat_param = $cat_id ? '&categorie=' . $cat_id : '';
$search_param = $search ? '&search=' . urlencode($search) : '';

// 2. RÉCUPÉRATION DES ARTICLES AVEC FILTRES
$sql = "SELECT a.*, u.nom AS auteur_nom, u.prenom AS auteur_prenom, c.nom AS categorie_nom
        FROM articles a
        LEFT JOIN utilisateurs u ON a.utilisateur_id = u.id
        LEFT JOIN categories c ON a.categorie_id = c.id
        WHERE 1=1";

if ($cat_id) { $sql .= " AND a.categorie_id = :categorie"; }
if ($search) { $sql .= " AND a.titre LIKE :search"; }

$sql .= " ORDER BY a.date_publication DESC LIMIT :limit OFFSET :offset";

$stmt = $pdo->prepare($sql);
$stmt->bindValue(':limit', $articlesParPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
if ($cat_id) { $stmt->bindValue(':categorie', $cat_id, PDO::PARAM_INT); }
if ($search) { $stmt->bindValue(':search', "%$search%", PDO::PARAM_STR); }
$stmt->execute();
$articles = $stmt->fetchAll(PDO::FETCH_ASSOC);

// 3. CALCUL DU TOTAL POUR LA PAGINATION
$sqlTotal = "SELECT COUNT(*) FROM articles WHERE 1=1";
if ($cat_id) $sqlTotal .= " AND categorie_id = :categorie";
if ($search) $sqlTotal .= " AND titre LIKE :search";

$stmtTotal = $pdo->prepare($sqlTotal);
if ($cat_id) $stmtTotal->bindValue(':categorie', $cat_id, PDO::PARAM_INT);
if ($search) $stmtTotal->bindValue(':search', "%$search%", PDO::PARAM_STR);
$stmtTotal->execute();
$totalArticles = $stmtTotal->fetchColumn();
$totalPages = ceil($totalArticles / $articlesParPage);

// On inclut l'entête (qui contient les balises <html> et le menu du haut)
include("entete.php");
?>

<style>
    /* STRUCTURE GLOBALE */
    .page-layout {
        max-width: 1200px; 
        margin: 40px auto;
        display: grid;
        grid-template-columns: 280px 1fr;
        gap: 40px;
        padding: 0 20px;
    }

    /* BARRE DE RECHERCHE MODERNE */
    .search-container {
        background: var(--white);
        padding: 15px;
        border-radius: var(--radius);
        box-shadow: var(--shadow-sm);
        margin-bottom: 30px;
        display: flex;
        align-items: center;
        border: 1px solid rgba(0,0,0,0.05);
    }

    .search-form {
        display: flex;
        width: 100%;
        gap: 10px;
    }

    .search-input {
        flex: 1;
        padding: 12px 15px;
        border: 1px solid #ddd;
        border-radius: 8px;
        font-size: 0.95rem;
        transition: all 0.3s;
    }

    .search-input:focus {
        outline: none;
        border-color: var(--bordeaux);
        box-shadow: 0 0 0 3px rgba(99, 13, 22, 0.1);
    }

    .btn-search {
        background: var(--bordeaux);
        color: white;
        border: none;
        padding: 0 25px;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        transition: 0.3s;
    }

    .btn-search:hover { background: var(--bordeaux-light); }

    /* TITRE ET ARTICLES */
    .main-title {
        font-family: 'Playfair Display', serif;
        font-size: 2.2rem;
        color: var(--text-main);
        margin-bottom: 30px;
    }

    article {
        background: var(--white);
        padding: 30px;
        margin-bottom: 25px;
        border-radius: var(--radius);
        box-shadow: var(--shadow-sm);
        transition: transform 0.3s, box-shadow 0.3s;
        animation: fadeIn 0.5s ease-out;
    }

    article:hover {
        transform: translateY(-4px);
        box-shadow: var(--shadow-md);
    }

    .meta {
        background: #fdf2f3;
        color: var(--bordeaux);
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        margin-bottom: 15px;
        display: inline-block;
    }

    .article-excerpt {
        color: var(--text-muted);
        line-height: 1.7;
        margin: 15px 0 25px 0;
    }

    .read-more {
        color: var(--bordeaux);
        text-decoration: none;
        font-weight: 800;
        font-size: 0.85rem;
        letter-spacing: 0.5px;
    }

    /* PAGINATION */
    .pagination {
        margin: 40px 0;
        display: flex;
        justify-content: center;
        gap: 8px;
    }

    .pagination a, .pagination strong {
        padding: 10px 18px;
        border-radius: 6px;
        text-decoration: none;
        background: white;
        color: var(--bordeaux);
        box-shadow: var(--shadow-sm);
        transition: 0.3s;
    }

    .pagination strong { background: var(--bordeaux); color: white; }
    .pagination a:hover { background: #fff0f1; }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(15px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @media (max-width: 900px) {
        .page-layout { grid-template-columns: 1fr; }
        .sidebar-container { order: 2; }
    }
</style>

<div class="page-layout">
    <aside class="sidebar-container">
        <?php include("menu.php"); ?>
    </aside>

    <main class="content-container">
        
        <div class="search-container">
            <form action="accueil.php" method="GET" class="search-form">
                <?php if($cat_id): ?>
                    <input type="hidden" name="categorie" value="<?= $cat_id ?>">
                <?php endif; ?>
                <input type="text" name="search" class="search-input" 
                       placeholder="Quel sujet vous intéresse ?" 
                       value="<?= htmlspecialchars($search) ?>">
                <button type="submit" class="btn-search">Rechercher</button>
                <?php if($search): ?>
                    <a href="accueil.php<?= $cat_id ? '?categorie='.$cat_id : '' ?>" 
                       style="display: flex; align-items: center; text-decoration: none; color: #999; margin-left:10px;">
                       ✕
                    </a>
                <?php endif; ?>
            </form>
        </div>

        <h1 class="main-title">
            <?php 
                if ($search) echo "Résultats pour : « " . htmlspecialchars($search) . " »";
                elseif ($cat_id) echo htmlspecialchars($articles[0]['categorie_nom'] ?? 'Catégorie');
                else echo "Dernières actualités";
            ?>
        </h1>

        <?php if (empty($articles)): ?>
            <div style="background: white; padding: 40px; border-radius: 12px; text-align: center;">
                <p style="color: #666;">Aucun article ne correspond à votre demande.</p>
                <a href="accueil.php" class="read-more">Retourner à l'accueil</a>
            </div>
        <?php else: ?>
            <?php foreach ($articles as $article): ?>
                <article>
                    <div class="meta">
                        <?= htmlspecialchars($article['categorie_nom'] ?? 'Général') ?> • 
                        <?= date("d M Y", strtotime($article['date_publication'])) ?>
                    </div>
                    
                    <h2 style="margin: 0; font-family: 'Playfair Display', serif;"><?= htmlspecialchars($article['titre']) ?></h2>
                    
                    <p class="article-excerpt">
                        <?= mb_substr(strip_tags($article['contenu']), 0, 180, 'UTF-8') ?>...
                    </p>

                    <div style="display: flex; justify-content: space-between; align-items: center; border-top: 1px solid #f0f0f0; padding-top: 20px;">
                        <span style="font-size: 0.85rem; color: #888;">Par <strong><?= htmlspecialchars($article['auteur_prenom'] . ' ' . $article['auteur_nom']) ?></strong></span>
                        <a href="articles/article.php?id=<?= $article['id'] ?>" class="read-more">LIRE LA SUITE →</a>
                    </div>
                </article>
            <?php endforeach; ?>

            <div class="pagination">
                <?php if ($page > 1): ?>
                    <a href="?page=<?= ($page - 1) . $cat_param . $search_param ?>">Précédent</a>
                <?php endif; ?>

                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <?php if ($i == $page): ?>
                        <strong><?= $i ?></strong>
                    <?php else: ?>
                        <a href="?page=<?= $i . $cat_param . $search_param ?>"><?= $i ?></a>
                    <?php endif; ?>
                <?php endfor; ?>

                <?php if ($page < $totalPages): ?>
                    <a href="?page=<?= ($page + 1) . $cat_param . $search_param ?>">Suivant</a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </main>
</div>

</body>
</html>