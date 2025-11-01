<?php
// views/includes/header.php
if (session_status() == PHP_SESSION_NONE) session_start();
?>
<!doctype html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>GameVerse</title>
<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<header class="gv-header">
  <div class="container">
    <div class="logo">
      <span class="icon">🎮</span>
      <div>
        <h1>GameVerse</h1>
        <small>Sua loja gamer favorita</small>
      </div>
    </div>
    <nav class="main-nav">
      <a href="index.php?controller=game&action=index">Home</a>
      <a href="index.php?controller=game&action=index">Jogos</a>
      <a href="index.php?controller=category&action=index">Categorias</a>
      <a class="btn" href="index.php?controller=game&action=create">Adicionar Jogo</a>
    </nav>
  </div>
</header>

<main class="container">
<?php if (!empty($_SESSION['flash'])): ?>
  <div class="flash"><?= htmlspecialchars($_SESSION['flash']); ?></div>
  <?php unset($_SESSION['flash']); ?>
<?php endif; ?>
