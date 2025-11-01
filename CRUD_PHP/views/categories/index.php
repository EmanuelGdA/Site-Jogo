<?php include __DIR__ . '/../includes/header.php'; ?>

<h2 class="title-section">Categorias</h2>
<a class="btn primary" href="index.php?controller=category&action=create">Nova Categoria</a>

<table class="table">
  <thead><tr><th>ID</th><th>Nome</th><th>Ações</th></tr></thead>
  <tbody>
    <?php foreach ($categories as $c): ?>
      <tr>
        <td><?= $c['id'] ?></td>
        <td><?= htmlspecialchars($c['name']) ?></td>
        <td>
          <a class="btn edit" href="index.php?controller=category&action=edit&id=<?= $c['id'] ?>">Editar</a>
          <a class="btn del" onclick="return confirm('Remover?');" href="index.php?controller=category&action=delete&id=<?= $c['id'] ?>">Deletar</a>
        </td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>

<?php include __DIR__ . '/../includes/footer.php'; ?>
