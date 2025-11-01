<?php include __DIR__ . '/../includes/header.php'; ?>

<h2 class="title-section">Adicionar Jogo</h2>

<form action="index.php?controller=game&action=create" method="post" enctype="multipart/form-data" class="form-card">
  <label>Nome</label>
  <input type="text" name="name" required>

  <label>Descrição</label>
  <textarea name="description" rows="4"></textarea>

  <label>Preço (ex: 99.90)</label>
  <input type="text" name="price" required>

  <label>Categoria</label>
  <select name="category_id" required>
    <option value="">-- Selecionar --</option>
    <?php foreach ($categories as $c): ?>
      <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['name']) ?></option>
    <?php endforeach; ?>
  </select>

  <label>Imagem</label>
  <input type="file" name="image" accept="image/*">

  <button class="btn primary" type="submit">Salvar Jogo</button>
</form>

<?php include __DIR__ . '/../includes/footer.php'; ?>
