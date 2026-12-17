<a href="index.php" class="back">← Retour en arriere</a>
<h1 class="titre_signup">Binvenue </h1>
<div class="form_signup">
    <?php if (!empty($error)): ?>
                <p class="error"><?= htmlspecialchars($error) ?></p>
            <?php endif; ?>
            <form action="index.php?page=signup" method="POST">
                <label for="full_name">Nom Complet</label><br>
                <input type="text" name="full_name" id="full_name" placeholder="Ex : Doe John" required><br>
                <label for="username">Identifiant</label><br>
                <input type="text" name="username" id="username" required><br>
                <label for="password">Mot de passe</label><br>
                <input type="password" name="password" id="password" required><br>
                <label for="password_confirm">Confirmer le Mot de passe</label><br>
                <input type="password" name="password_confirm" id="password_confirm"><br>
                <button type="submit" class="btn_primary">M'inscrire</button>
            </form>
</div>