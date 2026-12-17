<a href="?page=collection" class="back">← Retour</a>
<h1>Ajouter un album</h1>

<?php if (empty($list)): ?>
    <p>Tu possèdes déjà tous les albums du catalogue.</p>
<?php else: ?>
<div class="grid">
    <?php foreach ($list as $v): ?>
        <article class="album">
            <img src="<?= htmlspecialchars(!empty($v['cover']) ? $v['cover'] : 'assets/img/covers/default.jpg') ?>" alt="<?= htmlspecialchars($v['title']) ?>">
            <h3><?= htmlspecialchars($v['title']) ?></h3>
            <p><?= htmlspecialchars($v['author']) ?></p>

            <form action="index.php?page=add" method="POST">
                <input type="hidden" name="vinyle_id" value="<?= (int) $v['vinyle_id'] ?>">
                <button type="submit" class="add">Ajouter à ma collection</button>
            </form>
        </article>
    <?php endforeach; ?>
</div>
<?php endif; ?>