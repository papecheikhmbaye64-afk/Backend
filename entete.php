<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JOTALI</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bordeaux: #630d16;
            --bordeaux-light: #a21a28;
            --bg-gray: #f8f9fa;
            --text-main: #2c3e50;
            --text-muted: #6c757d;
            --white: #ffffff;
            --radius: 12px;
            --shadow-sm: 0 2px 8px rgba(0,0,0,0.06);
            --shadow-md: 0 10px 15px -3px rgba(0,0,0,0.1);
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-gray);
            color: var(--text-main);
            margin: 0;
            line-height: 1.6;
        }

        .main-header {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: var(--shadow-sm);
            padding: 0.8rem 0;
            position: sticky;
            top: 0;
            z-index: 1000;
            border-bottom: 1px solid rgba(0,0,0,0.05);
        }

        .header-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-family: 'Playfair Display', serif;
            font-size: 2.2rem;
            font-weight: 700;
            text-decoration: none;
            background: linear-gradient(45deg, var(--bordeaux), var(--bordeaux-light));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .nav-menu {
            display: flex;
            align-items: center;
            list-style: none;
            margin: 0;
            padding: 0;
            gap: 20px;
        }

        .nav-link {
            text-decoration: none;
            color: var(--text-main);
            font-weight: 600;
            transition: color 0.3s;
        }

        .nav-link:hover { color: var(--bordeaux); }

        .btn {
            text-decoration: none;
            padding: 10px 24px;
            border-radius: 50px; /* Style pilule plus moderne */
            font-weight: 600;
            transition: all 0.3s;
            display: inline-block;
            border: 2px solid var(--bordeaux);
        }

        .btn-fill {
            background-color: var(--bordeaux);
            color: var(--white) !important;
        }

        .btn-fill:hover {
            background-color: var(--bordeaux-light);
            transform: scale(1.05);
        }

        .btn-outline {
            color: var(--bordeaux);
            background-color: transparent;
        }

        .btn-outline:hover { background-color: #fff0f1; }

        .user-tag {
            font-size: 0.85rem;
            padding-left: 15px;
            border-left: 1px solid #ddd;
            color: var(--text-muted);
        }
    </style>
</head>
<body>
    <header class="main-header">
        <div class="header-container">
            <a href="accueil.php" class="logo">Jotali</a>
            <nav>
                <ul class="nav-menu">
                    <li><a href="http://localhost/Backend/accueil.php" class="nav-link">Accueil</a></li>
                    <?php if(isset($_SESSION['user'])): ?>
                        <li><a href="http://localhost/Backend/articles/index.php" class="nav-link">Éditer</a></li>
                        <li><a href="deconnexion.php" class="btn btn-outline">Déconnexion</a></li>
                        <li class="user-tag">
                             <strong><?= htmlspecialchars($_SESSION['user']['login']) ?></strong>
                        </li>
                    <?php else: ?>
                        <li><a href="http://localhost/Backend/connexion.php" class="btn btn-fill">Connexion</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </header>