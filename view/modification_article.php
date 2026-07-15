<main class="container">
    <div class="form-container">
        <h2>Modifier l'article</h2>
        
        <?php if (isset($erreur)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($erreur) ?></div>
        <?php endif; ?>

        <form action="modifier.php?id=<?= $article['id'] ?>" method="POST">
            <div class="form-group">
                <label for="titre">Titre de l'article :</label>
                <input type="text" id="titre" name="titre" required 
                       value="<?= htmlspecialchars($article['titre']) ?>">
            </div>

            <div class="form-group">
                <label for="categorie">Catégorie :</label>
                <select id="categorie" name="categorie" required>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat['id'] ?>" 
                            <?= $cat['id'] == $article['categorie'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($cat['libelle']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="contenu">Contenu de l'article :</label>
                <textarea id="contenu" name="contenu" rows="10" required><?= htmlspecialchars($article['contenu']) ?></textarea>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-edit">Enregistrer les modifications</button>
                <a href="admin.php" class="btn-cancel">Annuler</a>
            </div>
        </form>
    </div>
</main>

</body>
</html>