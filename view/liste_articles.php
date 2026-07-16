<main class="container" style="max-width: 1000px; margin: 40px auto; padding: 20px; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;">
    <h2 class="section-title" style="color: #ffffff; text-align: center; margin-bottom: 40px; font-weight: 800; font-size: 2em; text-transform: uppercase; letter-spacing: 1px;">
        Les dernières actualités
    </h2>
    
    <div class="articles-list" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px;">
        <?php if (empty($articles)): ?>
            <p class="no-article" style="color: #cccccc; text-align: center; font-style: italic; grid-column: 1 / -1; font-size: 1.1em;">
                Aucune actualité disponible dans cette catégorie pour le moment.
            </p>
        <?php else: ?>
            <?php foreach ($articles as $article): ?>
                <div class="article-card" style="background: #1a1a1a; padding: 30px; border-radius: 12px; box-shadow: 0 8px 24px rgba(0,0,0,0.3); border: 1px solid #333; display: flex; flex-direction: column; justify-content: space-between; transition: transform 0.2s, border-color 0.2s;">
                    <div>
                        <h3 style="color: #ffffff; font-size: 1.5em; margin-top: 0; margin-bottom: 15px; font-weight: 700; line-height: 1.3;">
                            <?= htmlspecialchars($article['titre']) ?>
                        </h3>
                        
                        <p style="color: #cccccc; font-size: 1em; line-height: 1.6; margin-bottom: 20px; text-align: justify;">
                            <?= htmlspecialchars(substr($article['contenu'], 0, 180)) ?>...
                        </p>
                    </div>
                    
                    <a href="article.php?id=<?= $article['id'] ?>" class="read-more" style="display: inline-block; text-decoration: none; color: #1a1a1a; background-color: #ffffff; padding: 10px 20px; border-radius: 6px; font-weight: bold; font-size: 0.95em; text-align: center; transition: background 0.2s;">
                        Lire la suite &rarr;
                    </a>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</main>

</body>
</html>