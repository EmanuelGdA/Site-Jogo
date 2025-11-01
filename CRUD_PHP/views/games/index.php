<?php include __DIR__ . '/../includes/header.php'; ?>

<h2 class="title-section">Jogos em Destaque</h2>

<div class="games-grid">
  <?php foreach ($games as $g): ?>
    <div class="card">
      <div class="card-image">
        <?php if (!empty($g['image']) && file_exists(__DIR__ . '/../../public/uploads/' . $g['image'])): ?>
          <img src="uploads/<?= htmlspecialchars($g['image']) ?>" alt="<?= htmlspecialchars($g['name']) ?>">
        <?php else: ?>
          <div class="placeholder">Sem imagem</div>
        <?php endif; ?>
      </div>
      <div class="card-body">
        <h3><?= htmlspecialchars($g['name']) ?></h3>
        <small class="category"><?= htmlspecialchars($g['category_name'] ?? '—') ?></small>
        <p class="price">R$ <?= number_format($g['price'], 2, ',', '.') ?></p>
        <div class="actions">
          <a class="btn edit" href="index.php?controller=game&action=edit&id=<?= $g['id'] ?>">Editar</a>
          <a class="btn del" onclick="return confirm('Remover este jogo?');" href="index.php?controller=game&action=delete&id=<?= $g['id'] ?>">Deletar</a>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
