<?php include __DIR__ . '/../includes/header.php'; ?>

<h2 class="title-section">Editar Jogo</h2>

<form action="index.php?controller=game&action=edit&id=<?= $game['id'] ?>" method="post" enctype="multipart/form-data" class="form-card">
  <label>Nome</label>
  <input type="text" name="name" required value="<?= htmlspecialchars($game['name']) ?>">

  <label>Descrição</label>
  <textarea name="description" rows="4"><?= htmlspecialchars($game['description']) ?></textarea>

  <label>Preço (ex: 99.90)</label>
  <input type="text" name="price" required value="<?= number_format($game['price'], 2, '.', '') ?>">

  <label>Categoria</label>
  <select name="category_id" required>
    <option value="">-- Selecionar --</option>
    <?php foreach ($categories as $c): ?>
      <option value="<?= $c['id'] ?>" <?= $c['id'] == $game['category_id'] ? 'selected' : '' ?>><?= htmlspecialchars($c['name']) ?></option>
    <?php endforeach; ?>
  </select>

  <label>Imagem (deixe vazio para manter)</label>
  <?php if ($game['image'] && file_exists(__DIR__ . '/../../public/uploads/' . $game['image'])): ?>
    <img src="uploads/<?= htmlspecialchars($game['image']) ?>" class="thumb">
  <?php endif; ?>
  <input type="file" name="image" accept="image/*">

  <button class="btn primary" type="submit">Atualizar Jogo</button>
</form>

<?php include __DIR__ . '/../includes/footer.php'; ?>
