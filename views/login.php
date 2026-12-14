<body>
    <a href="index.php" class="back"><- Retour en arriere</a>
    <H1>Heureux de te revoir parmis nous !</H1>
    <p>Ta bibliothèque t'attend</p>
    <section class="main_login">
        <div class="img_login">
            <img src="" alt="image login">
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
                <button type="submit">Me Connecter</button>
            </form>
            <h3>Pas encore de compte ?</h3>
            <a href="index.php?page=signup">
                <button>
                    Je m'inscrit
                </button>
            </a>
        </div>
    </section>
</body>
</html>