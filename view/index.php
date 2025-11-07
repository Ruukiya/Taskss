<?php
$TitleName = "Taskss";
require_once __DIR__ . '/../config/db.php';


if($_SERVER['REQUEST_METHOD'] === 'GET'){
    $sql = "SELECT * FROM tasks";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);
}


?>

<?php require_once __DIR__ . '/../layout/header.php';?>
<?php require_once __DIR__ . '/../layout/nav.php';?>

<form method="post" >
        <div>
       <div>
         <span>Список задач</span>
       </div>

    <div>
        <a href="/create" >Создать задачу</a>
    </div>
        <?php foreach ($tasks as $task): ?>
            <div s<?= $task['status'] === 'Выполнен' ? 'completed' : '' ?>">
                <h2 ><?= htmlspecialchars($task['title']) ?></h2>
                <p><?= htmlspecialchars($task['description']) ?></p>
                <span ><?= htmlspecialchars($task['status']) ?></span>
                <a href="/edit?id=<?= htmlspecialchars($task['id']) ?>" >Редактировать</a>
                <a href="/delete?id=<?= htmlspecialchars($task['id']) ?>" >Удалить</a>
            </div>
        <?php endforeach; ?>
    </div>
</form>



