<?php
session_start();
$_SESSION['todos'] ??= [];
$error = "";

function e(string $s): string {
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');   // chống XSS
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $id = (int)($_POST['id'] ?? -1);

    if ($action === 'add') {
        $title = trim($_POST['title'] ?? '');
        if ($title === '') {
            $error = "Không được để trống";
        } elseif (mb_strlen($title) > 100) {
            $error = "Tối đa 100 ký tự";
        } else {
            $_SESSION['todos'][] = ['title' => $title, 'done' => false];
        }
    } elseif ($action === 'toggle' && isset($_SESSION['todos'][$id])) {
        $_SESSION['todos'][$id]['done'] = !$_SESSION['todos'][$id]['done'];
    } elseif ($action === 'delete') {
        unset($_SESSION['todos'][$id]);
    }

    if ($error === '') {
        header('Location: index.php');   // tránh gửi lại form khi F5
        exit;
    }
}

$todos = $_SESSION['todos'];
$doneCount = count(array_filter($todos, fn($t) => $t['done']));
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Todo PHP</title>
    <style>
        body { font-family: sans-serif; max-width: 480px; margin: 40px auto; }
        .done { text-decoration: line-through; color: #888; }
        .error { color: #c00; }
        li { margin: 6px 0; display: flex; gap: 8px; align-items: center; }
        form { display: inline; }
    </style>
</head>
<body>
    <h1>Todo list</h1>
    <p>Hoàn thành <?= $doneCount ?>/<?= count($todos) ?></p>

    <form method="post">
        <input type="hidden" name="action" value="add">
        <input name="title" placeholder="Việc cần làm..." required>
        <button>Thêm</button>
    </form>
    <?php if ($error !== ''): ?>
        <p class="error"><?= e($error) ?></p>
    <?php endif; ?>

    <ul>
        <?php foreach ($todos as $id => $todo): ?>
            <li>
                <form method="post">
                    <input type="hidden" name="action" value="toggle">
                    <input type="hidden" name="id" value="<?= $id ?>">
                    <button><?= $todo['done'] ? '↩' : '✓' ?></button>
                </form>
                <span class="<?= $todo['done'] ? 'done' : '' ?>"><?= e($todo['title']) ?></span>
                <form method="post">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" value="<?= $id ?>">
                    <button>🗑</button>
                </form>
            </li>
        <?php endforeach; ?>
    </ul>
</body>
</html>