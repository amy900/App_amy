<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Actualités Polytechniciennes</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header>
    <div class="logo-area">
        <h1>ACTUALITÉS POLYTECHNICIENNES</h1>
    </div>
    
    <nav class="nav-bar">
        <ul>
            <li>
                <a href="index.php" class="<?= $categorie_active === 'accueil' ? 'active-accueil' : '' ?>">
                    Accueil
                </a>
            </li>
            
            <?php foreach ($categories as $cat): ?>
                <li>
                    <a href="index.php?categorie=<?= $cat['id'] ?>" 
                       class="<?= $categorie_active == $cat['id'] ? 'active-categorie' : '' ?>">
                        <?= htmlspecialchars($cat['libelle']) ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </nav>
</header>