<?php
require_once __DIR__ . '/../db/db.php';

$id = $_GET['id'] ?? null;
$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET' && $id !== null) {
    // 編集フォーム表示
    $stmt = $pdo->prepare("SELECT * FROM todos WHERE id = :id");
    $stmt->execute(['id' => $id]);
    $todo = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$todo) {
        echo "TODOが見つかりませんでした。";
        exit;
    }
} elseif ($method === 'POST') {
    // フォーム送信（更新処理）
    $id = $_POST['id'] ?? null;
    $task = $_POST['task'] ?? '';
    $dueDate = $_POST['due_date'] ?? null;

    if ($id !== null && trim($task) !== '') {
        $stmt = $pdo->prepare("UPDATE todos SET task = :task, due_date = :due_date WHERE id = :id");
        $stmt->execute([
            'task' => $task,
            'due_date' => $dueDate !== '' ? $dueDate : null,
            'id' => $id
        ]);
    }

    header('Location: /');
    exit;
}
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>TODO編集</title>
</head>
<style>
    /* Reset and base styles */
body {
    font-family: 'Helvetica Neue', Arial, sans-serif;
    margin: 20px;
    background-color: #f9f9f9;
    color: #333;
}

h1 {
    text-align: center;
    margin-bottom: 30px;
}

/* Form container */
form {
    max-width: 500px;
    margin: 0 auto;
    background-color: white;
    padding: 25px 30px;
    border-radius: 8px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
}

p {
    margin-bottom: 15px;
}

input[type="text"],
input[type="date"] {
    width: 100%;
    padding: 8px 10px;
    border: 1px solid #ccc;
    border-radius: 4px;
    box-sizing: border-box;
}

/* Buttons */
button {
    padding: 10px 15px;
    background-color: #4CAF50;
    color: white;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    font-weight: bold;
    margin-right: 10px;
}

button:hover {
    background-color: #45a049;
}

/* Cancel link */
a {
    color: #555;
    text-decoration: none;
    font-weight: bold;
}

a:hover {
    text-decoration: underline;
}

/* Responsive adjustment */
@media (max-width: 600px) {
    form {
        padding: 20px;
    }
    button {
        width: 100%;
        margin-bottom: 10px;
    }
    a {
        display: inline-block;
        width: 100%;
        text-align: center;
    }
}

</style>
<body>
    <h1>TODO編集</h1>

    <form action="/edit" method="POST">
        <input type="hidden" name="id" value="<?= htmlspecialchars($todo['id']) ?>">
        <p>
            内容：<input type="text" name="task" value="<?= htmlspecialchars($todo['task']) ?>" required>
        </p>
        <p>
            期限：<input type="date" name="due_date" value="<?= htmlspecialchars($todo['due_date'] ?? '') ?>">
        </p>
        <button type="submit">更新</button>
        <a href="/">キャンセル</a>
    </form>
</body>
</html>