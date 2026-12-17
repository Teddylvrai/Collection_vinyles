<div class="collection_header">
    <h1>Ma collection</h1>
    <div class="cta">
        <a href="index.php?page=add" class="btn_primary">Ajouter un album</a>
        <a href="index.php?page=logout" class="btn-secondary">Se déconnecter</a>
    </div>
</div>

<?php if (empty($vinyles)): ?>
    <p>Ta collection est vide. Ajoute ton premier album !</p>
<?php else: ?>
    <div class="grid">
        <?php foreach ($vinyles as $v): ?>
            <article class="album">
                <img src="<?= htmlspecialchars(!empty($v['cover']) ? $v['cover'] : 'assets/img/covers/default.jpg') ?>"
                     alt="<?= htmlspecialchars($v['title']) ?>">
                <h3><?= htmlspecialchars($v['title']) ?></h3>
                <p><?= htmlspecialchars($v['author']) ?></p>
                <form action="index.php?page=remove" method="POST">
                    <input type="hidden" name="vinyle_id" value="<?= (int) $v['vinyle_id'] ?>">
                    <button type="submit" class="remove">Retirer</button>
                </form>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>