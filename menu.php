<?php
if (!isset($categoriesMenu)) {
    $stmtMenu = $pdo->query("SELECT * FROM categories ORDER BY nom ASC");
    $categoriesMenu = $stmtMenu->fetchAll(PDO::FETCH_ASSOC);
}
?>
<style>
    .sidebar-menu {
        background: var(--white);
        border-radius: var(--radius);
        box-shadow: var(--shadow-sm);
        overflow: hidden;
        position: sticky;
        top: 100px;
    }

    .sidebar-menu h3 {
        background: var(--bordeaux);
        color: white;
        margin: 0;
        padding: 15px 20px;
        font-size: 1rem;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .nav-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .nav-item a {
        display: block;
        padding: 15px 20px;
        text-decoration: none;
        color: var(--text-main);
        border-bottom: 1px solid #f8f9fa;
        transition: all 0.3s ease;
        font-weight: 500;
    }

    .nav-item a:hover {
        background-color: #fff5f6;
        padding-left: 28px;
        color: var(--bordeaux);
    }

    .nav-item a.active {
        background-color: var(--bordeaux) !important;
        color: white !important;
    }
</style>

<div class="sidebar-menu">
    <h3>Catégories</h3>
    <ul class="nav-list">
        <li class="nav-item">
            <a href="accueil.php" class="<?= !isset($_GET['categorie']) ? 'active' : '' ?>">
                Toutes les actus
            </a>
        </li>
        <?php foreach ($categoriesMenu as $cat): ?>
            <?php $isActive = (isset($_GET['categorie']) && $_GET['categorie'] == $cat['id']) ? 'active' : ''; ?>
            <li class="nav-item">
                <a href="accueil.php?categorie=<?= $cat['id'] ?>" class="<?= $isActive ?>">
                     <?= htmlspecialchars($cat['nom']) ?>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
</div>