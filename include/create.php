<?php

require_once __DIR__ .  "/../config/db.php";
$TitleName = "Создание задачи";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $title = trim($_POST["title"]);
    $description = trim($_POST["description"]);
    $status = "Новая";

    if (!empty($title) && !empty($description)) {
        $stmt = $pdo->prepare("
            INSERT INTO tasks (title, description, status)
            VALUES (:title, :description, :status)
        ");
        $stmt->execute([
            "title" => $title,
            "description" => $description,
            "status" => $status
        ]);


       

        echo "Задача приянята в обработку и отправлен в личное письмо Человеку-Пауку";
    } else {
        echo "Заполните все поля плиз";
    }
}



?>
<?php require_once __DIR__ . '/../layout/header.php'; ?>
<?php require_once __DIR__ . '/../layout/nav.php'; ?>

<a href="/">Назад</a>

<form method="post">
    <input type="text" name="title" placeholder="Название задачи" required>
    <input type="text" name="description" placeholder="опИсание задачи" required>
    <select name="status" class="task-select" required>
            <option value="">Выберите статус</option>
            <option value="В процессе">В процессе</option>
            <option value="Выполнен">Выполнен</option>
        </select>
    <!-- <button type="text" name="edit"> <a href="/include/edit.php?id=<?= $task['id'] ?>">Редактировать</a> </button> -->

    <button type="submit">Создать задачу</button>
</form>
