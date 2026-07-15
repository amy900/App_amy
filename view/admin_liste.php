<main class="container">
    <div class="admin-header">
        <h2>Espace d'administration</h2>
        <!-- Bouton pour ajouter un nouvel article -->
        <a href="ajouter.php" class="btn btn-add">Ajouter un article</a>
    </div>

    <table class="admin-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Titre</th>
                <th>Catégorie</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($articles)): ?>
                <tr>
                    <td colspan="4" style="text-align: center;">Aucun article trouvé.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($articles as $article): ?>
                    <tr>
                        <td><?= htmlspecialchars($article['id']) ?></td>
                        <td><strong><?= htmlspecialchars($article['titre']) ?></strong></td>
                        <td><?= htmlspecialchars($article['categorie_nom']) ?></td>
                        <td>
                            <div class="action-buttons">
                                <a href="modifier.php?id=<?= $article['id'] ?>" class="btn btn-edit">Modifier</a>
                                <a href="supprimer.php?id=<?= $article['id'] ?>" class="btn btn-delete" onclick="return confirm('Es-tu sûre de vouloir supprimer cet article ?');">Supprimer</a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</main>

</body>
</html>