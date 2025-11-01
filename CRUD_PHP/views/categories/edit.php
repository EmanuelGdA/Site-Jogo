<?php include __DIR__ . '/../includes/header.php'; ?>

<h2 class="title-section">Editar Categoria</h2>

<form action="index.php?controller=category&action=edit&id=<?= $category['id'] ?>" method="post" class="form-card">
  <label>Nome</label>
  <input type="text" name="name" required value="<?= htmlspecialchars($category['name']) ?>">
  <button class="btn primary" type="submit">Atualizar</button>
</form>

<?php include __DIR__ . '/../includes/footer.php'; ?>
