<?php
require_once __DIR__ .  "/../config/db.php";
$TitleName = "Edit epta";
$id = (int)$_GET['id'] ?? null;

// if (!isset($_GET['id']))




if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $title = trim($_POST["title"]);
    $description = trim($_POST["description"]);
    $status = trim($_POST["status"]);

    if (!empty($title) && !empty($description) && !empty($status)) {
        $stmt = $pdo->prepare("
            UPDATE tasks
            SET title = :title, description = :description, status = :status
            WHERE id = :id
        ");
        $stmt->execute([
            "title" => $title,
            "description" => $description,
            "status" => $status,
            "id" => $id
        ]);

        header("Location: /");
    } else {
        echo "Заполните все поля плизз";
    }
}


$stmt = $pdo->prepare("SELECT * FROM tasks WHERE id = :id");
$stmt->execute(['id' => $id]);
$task = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$task) {
    echo "Задача не найдена хз";
    exit;
}
?>
<?php require_once __DIR__ . '/../layout/header.php'; ?>
<?php require_once __DIR__ . '/../layout/nav.php'; ?>



<h2>Редактировать задачу</h2>
<form method="post">
    <input type="text" name="title" value="<?= htmlspecialchars($task['title']) ?>" required>
    <input type="text" name="description" value="<?= htmlspecialchars($task['description']) ?>" required>
    <select name="status" required>
        <option value="Новая" <?= $task['status'] === 'Новая' ? 'selected' : '' ?>>Новая</option>
        <option value="В процессе" <?= $task['status'] === 'В процессе' ? 'selected' : '' ?>>В процессе</option>
        <option value="Выполнена" <?= $task['status'] === 'Выполнена' ? 'selected' : '' ?>>Выполнена</option>
    </select>
    <button type="submit">Сохранить изменения</button>
</form>

<p><a href="index.php">Вернуться к списку задач</a></p>
