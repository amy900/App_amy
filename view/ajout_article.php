<main class="container" style="max-width: 800px; margin: 40px auto; padding: 20px; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;">
    <div class="form-container" style="background: #1a1a1a; padding: 40px; border-radius: 12px; box-shadow: 0 8px 24px rgba(0,0,0,0.4); border: 1px solid #333; color: #fff;">
        <h2 style="color: #ffffff; margin-top: 0; margin-bottom: 30px; font-weight: 700; border-bottom: 1px solid #444; padding-bottom: 15px;">
            Ajouter un nouvel article
        </h2>
        
        <?php if (isset($erreur)): ?>
            <div class="alert alert-danger" style="background-color: #f8d7da; color: #721c24; padding: 15px; border-radius: 6px; margin-bottom: 20px; font-weight: 600;">
                <?= htmlspecialchars($erreur) ?>
            </div>
        <?php endif; ?>

        <form action="ajouter.php" method="POST" style="display: flex; flex-direction: column; gap: 20px;">
            <div class="form-group">
                <label for="titre" style="display: block; margin-bottom: 8px; font-weight: 600; color: #cccccc;">Titre de l'article :</label>
                <input type="text" id="titre" name="titre" required placeholder="Saisissez le titre de l'actualité..."
                       style="width: 100%; padding: 12px; border-radius: 6px; border: 1px solid #444; background-color: #2b2b2b; color: #fff; font-size: 1em; box-sizing: border-box;">
            </div>

            <div class="form-group">
                <label for="categorie" style="display: block; margin-bottom: 8px; font-weight: 600; color: #cccccc;">Catégorie :</label>
                <select id="categorie" name="categorie" required
                        style="width: 100%; padding: 12px; border-radius: 6px; border: 1px solid #444; background-color: #2b2b2b; color: #fff; font-size: 1em; box-sizing: border-box;">
                    <option value="" style="background-color: #2b2b2b;">-- Sélectionnez une catégorie --</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat['id'] ?>" style="background-color: #2b2b2b;"><?= htmlspecialchars($cat['libelle']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="contenu" style="display: block; margin-bottom: 8px; font-weight: 600; color: #cccccc;">Contenu de l'article :</label>
                <textarea id="contenu" name="contenu" rows="10" required placeholder="Écrivez le contenu de votre article ici..."
                          style="width: 100%; padding: 12px; border-radius: 6px; border: 1px solid #444; background-color: #2b2b2b; color: #fff; font-size: 1em; font-family: inherit; line-height: 1.6; resize: vertical; box-sizing: border-box;"></textarea>
            </div>

            <div class="form-actions" style="display: flex; gap: 15px; margin-top: 10px;">
                <button type="submit" class="btn btn-add" style="flex: 1; background-color: #ffffff; color: #1a1a1a; padding: 14px; border: none; border-radius: 6px; font-weight: bold; font-size: 1em; cursor: pointer; transition: background 0.2s;">
                    Publier l'article
                </button>
                <a href="admin.php" class="btn-cancel" style="display: inline-block; text-decoration: none; text-align: center; background-color: #343a40; color: #ffffff; padding: 14px 24px; border-radius: 6px; font-weight: bold; font-size: 1em; transition: background 0.2s; width: auto;">
                    Annuler
                </a>
            </div>
        </form>
    </div>
</main>

</body>
</html>