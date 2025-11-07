<?php
require_once __DIR__ .  "/../config/db.php";
$TitleName = "Delete";
  

$id = $_GET['id'] ?? null; 



if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $id = $_POST['id'] ?? null;

    if($id){
        $stmt = $pdo->prepare('DELETE FROM tasks WHERE id = :id');
        $stmt->execute([':id' => $id]);
        header("Location: /");
        exit;
    }
}
$stmt = $pdo->prepare("SELECT * FROM tasks WHERE id = :id");
$stmt->execute(['id' => $id]);
$task = $stmt->fetch(PDO::FETCH_ASSOC);


?>
<?php require_once __DIR__ . '/../layout/header.php';?>
<?php require_once __DIR__ . '/../layout/nav.php';?>


<div <?= $task['status'] = 'Выполнен'?>></div>
<h2><?= htmlspecialchars($task['title']) ?></h2>
<p><?= htmlspecialchars($task['description'])?></p>
<p><? htmlspecialchars($task['status'])?> </p>


<form action="/delete" method="post">
<input type="hidden" name="id" value="<?= $task['id'] ?>">
            <button type="submit" >Удалить задачу</button>
            <a href="/">Отмена</a>
</form>