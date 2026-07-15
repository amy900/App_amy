<main class="container">
    <h2 class="section-title">Les dernières actualités</h2>
    
    <div class="articles-list">
        <?php if (empty($articles)): ?>
            <p class="no-article">Aucune actualité disponible dans cette catégorie pour le moment.</p>
        <?php else: ?>
            <?php foreach ($articles as $article): ?>
                <div class="article-card">
                    <h3><?= htmlspecialchars($article['titre']) ?></h3>
                    
                    <p><?= htmlspecialchars(substr($article['contenu'], 0, 250)) ?>...</p>
                    
                    <a href="article.php?id=<?= $article['id'] ?>" class="read-more">Lire la suite</a>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</main>

</body>
</html>