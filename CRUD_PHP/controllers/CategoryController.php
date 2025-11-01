<?php
// controllers/CategoryController.php
require_once __DIR__ . '/../models/Category.php';
session_start();

$categoryModel = new Category();

$action = $_GET['action'] ?? 'index';

if ($action == 'index') {
    $categories = $categoryModel->all();
    include __DIR__ . '/../views/categories/index.php';
    exit;
}

if ($action == 'create' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $categoryModel->create($name);
    $_SESSION['flash'] = "Categoria criada com sucesso.";
    header('Location: index.php?controller=category&action=index');
    exit;
}

if ($action == 'create') {
    include __DIR__ . '/../views/categories/create.php';
    exit;
}

if ($action == 'edit' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $name = trim($_POST['name']);
        $categoryModel->update($id, $name);
        $_SESSION['flash'] = "Categoria atualizada.";
        header('Location: index.php?controller=category&action=index');
        exit;
    }
    $category = $categoryModel->find($id);
    include __DIR__ . '/../views/categories/edit.php';
    exit;
}

if ($action == 'delete' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $categoryModel->delete($id);
    $_SESSION['flash'] = "Categoria removida.";
    header('Location: index.php?controller=category&action=index');
    exit;
}
