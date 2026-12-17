<body>
    <a href="index.php" class="back">← Retour en arriere</a>
    <H1 class="titre_login">Heureux de te revoir parmis nous !</H1>
    <p class="subtitle">Ta bibliothèque t'attend</p>
    <section class="main_login">
        <div class="img_login">
            <img src="../public/assets/img/images_paltine.jpg" alt="image login">
        </div>
        <div class="login_form">
            <?php if (!empty($error)): ?>
                <p class="error"><?= htmlspecialchars($error) ?></p>
            <?php endif; ?>
            <form action="index.php?page=login" method="POST">
                <label for="username">Identifiant</label><br>
                <input type="text" name="username" id="username" required><br>
                <label for="password">Mot de passe</label><br>
                <input type="password" name="password" id="password" required><br>
                <button type="submit" class="btn_primary">Me Connecter</button>
            </form>
            <h3 class="switch">Pas encore de compte ?</h3>
            <a href="index.php?page=signup">
                <button class="btn_primary">
                    Je m'inscrit
                </button>
            </a>
        </div>
    </section>
</body>
</html>