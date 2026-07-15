<main class="container">
    <div class="form-container">
        <h2>Ajouter un nouvel article</h2>
        
        <?php if (isset($erreur)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($erreur) ?></div>
        <?php endif; ?>

        <form action="ajouter.php" method="POST">
            <div class="form-group">
                <label for="titre">Titre de l'article :</label>
                <input type="text" id="titre" name="titre" required placeholder="Saisissez le titre de l'actualité...">
            </div>

            <div class="form-group">
                <label for="categorie">Catégorie :</label>
                <select id="categorie" name="categorie" required>
                    <option value="">-- Sélectionnez une catégorie --</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['libelle']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="contenu">Contenu de l'article :</label>
                <textarea id="contenu" name="contenu" rows="10" required placeholder="Écrivez le contenu de votre article ici..."></textarea>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-add">Publier l'article</button>
                <a href="admin.php" class="btn-cancel">Annuler</a>
            </div>
        </form>
    </div>
</main>

</body>
</html>