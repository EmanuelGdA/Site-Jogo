<?php
// controllers/GameController.php
require_once __DIR__ . '/../models/Game.php';
require_once __DIR__ . '/../models/Category.php';
session_start();

$gameModel = new Game();
$categoryModel = new Category();

$action = $_GET['action'] ?? 'index';

if ($action == 'index') {
    $games = $gameModel->all();
    include __DIR__ . '/../views/games/index.php';
    exit;
}

if ($action == 'create' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $price = floatval(str_replace(',', '.', $_POST['price']));
    $category_id = (int)$_POST['category_id'];

    // image upload
    $imageName = null;
    if (!empty($_FILES['image']['name'])) {
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $imageName = uniqid() . '.' . $ext;
        move_uploaded_file($_FILES['image']['tmp_name'], __DIR__ . '/../public/uploads/' . $imageName);
    }

    $gameModel->create([
        'name' => $name,
        'description' => $description,
        'price' => $price,
        'category_id' => $category_id,
        'image' => $imageName
    ]);

    $_SESSION['flash'] = "Jogo criado com sucesso.";
    header('Location: ../public/index.php?controller=game&action=index');
    exit;
}

if ($action == 'create') {
    $categories = $categoryModel->all();
    include __DIR__ . '/../views/games/create.php';
    exit;
}

if ($action == 'edit' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $game = $gameModel->find($id);
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $name = trim($_POST['name']);
        $description = trim($_POST['description']);
        $price = floatval(str_replace(',', '.', $_POST['price']));
        $category_id = (int)$_POST['category_id'];

        // handle image
        if (!empty($_FILES['image']['name'])) {
            $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $imageName = uniqid() . '.' . $ext;
            move_uploaded_file($_FILES['image']['tmp_name'], __DIR__ . '/../public/uploads/' . $imageName);
            // remove previous
            if ($game && $game['image']) {
                $prev = __DIR__ . '/../public/uploads/' . $game['image'];
                if (file_exists($prev)) @unlink($prev);
            }
            $gameModel->update($id, [
                'name'=>$name,
                'description'=>$description,
                'price'=>$price,
                'category_id'=>$category_id,
                'image'=>$imageName
            ]);
        } else {
            $gameModel->updateWithoutImage($id, [
                'name'=>$name,
                'description'=>$description,
                'price'=>$price,
                'category_id'=>$category_id
            ]);
        }

        $_SESSION['flash'] = "Jogo atualizado.";
        header('Location: ../public/index.php?controller=game&action=index');
        exit;
    }
    $categories = $categoryModel->all();
    include __DIR__ . '/../views/games/edit.php';
    exit;
}

if ($action == 'delete' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $gameModel->delete($id);
    $_SESSION['flash'] = "Jogo removido.";
    header('Location: ../public/index.php?controller=game&action=index');
    exit;
}
