<div class="container mt-5" style="max-width: 900px; margin: 40px auto; padding: 20px; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;">
    
    <nav style="margin-bottom: 25px;">
        <a href="index.php" style="text-decoration: none; color: #fff; background-color: #343a40; padding: 10px 18px; border-radius: 5px; font-weight: bold; transition: background 0.3s;">
            &larr; Retour à l'accueil
        </a>
    </nav>

    <article style="background: #1a1a1a; padding: 40px; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.5); color: #fff; border: 1px solid #333;">
        
        <header style="margin-bottom: 30px; border-bottom: 1px solid #444; padding-bottom: 20px;">
            <span style="background: #e9ecef; color: #212529; padding: 6px 12px; border-radius: 4px; font-size: 0.85em; font-weight: 700; text-transform: uppercase; letter-spacing: 1px;">
                <?php echo htmlspecialchars($article['categorie_nom']); ?>
            </span>
            
            <h1 style="font-size: 2.8em; color: #ffffff; margin-top: 20px; margin-bottom: 10px; line-height: 1.2; font-weight: 800;">
                <?php echo htmlspecialchars($article['titre']); ?>
            </h1>
        </header>

        <div style="font-size: 1.2em; line-height: 1.9; color: #e0e0e0; text-align: justify; white-space: pre-line;">
            <?php echo htmlspecialchars($article['contenu']); ?>
        </div>
        
    </article>
</div>