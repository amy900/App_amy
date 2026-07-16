<main class="container">
    <div class="form-container" style="max-width: 450px;">
        <h2>Connexion Administrateur</h2>
        
        <?php if (isset($erreur)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($erreur) ?></div>
        <?php endif; ?>

        <form action="login.php" method="POST">
            <div class="form-group">
                <label for="username">Nom d'utilisateur :</label>
                <input type="text" id="username" name="username" required placeholder="Ex: admin">
            </div>

            <div class="form-group">
                <label for="password">Mot de passe :</label>
                <input type="password" id="password" name="password" required placeholder="Votre mot de passe">
            </div>

            <div class="form-actions" style="margin-top: 15px;">
                <button type="submit" class="btn btn-add" style="width: 100%; text-align: center;">Se connecter</button>
            </div>
        </form>
    </div>
</main>

</body>
</html>
