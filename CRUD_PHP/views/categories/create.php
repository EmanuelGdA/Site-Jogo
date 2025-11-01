<?php include __DIR__ . '/../includes/header.php'; ?>

<h2 class="title-section">Nova Categoria</h2>

<form action="index.php?controller=category&action=create" method="post" class="form-card">
  <label>Nome</label>
  <input type="text" name="name" required>
  <button class="btn primary" type="submit">Salvar Categoria</button>
</form>

<?php include __DIR__ . '/../includes/footer.php'; ?>
