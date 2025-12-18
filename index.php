<?php 
include 'connect.php';

// Handle form submissions
if(isset($_POST['submit'])){
    $task = $_POST['task'];
    if(empty($task)){
        $error = "Entrez une tâche";
    } else {
        $sql = "INSERT INTO todo(title) VALUES('$task')";
        mysqli_query($connect, $sql);
        header("Location: index.php");
        exit();
    }
}

// Handle task deletion
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    $sql = "DELETE FROM todo WHERE id=$id";
    mysqli_query($connect, $sql);
    header("Location: index.php");
    exit();
}

// Handle task status toggle
if(isset($_GET['toggle'])){
    $id = $_GET['toggle'];
    // Get current status
    $result = mysqli_query($connect, "SELECT done FROM todo WHERE id=$id");
    $task = mysqli_fetch_assoc($result);
    $new_status = $task['done'] ? 0 : 1;
    
    $sql = "UPDATE todo SET done=$new_status WHERE id=$id";
    mysqli_query($connect, $sql);
    header("Location: index.php");
    exit();
}

// Fetch all tasks
$sql = "SELECT * FROM todo ORDER BY created_at DESC";
$result = mysqli_query($connect, $sql);
$tasks = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Todolist</title>
</head>
<style>
    *{
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }
    body{
        display: flex;
        flex-direction: column;
        min-height: 100vh;
        background-color: #f5f5f5;
        font-family: Arial, Helvetica, sans-serif;
    }
    .container{
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        gap: 20px;
        padding: 20px;
        flex: 1;
    }
    .ajout-un-tache{
        display: flex;
        margin-top: 20px;
        justify-content: space-between;
        gap: 10px;
        height: 40px;
        width: 45%;
    }
    .input{
        border-radius: 5px;
        width: 100%;
        padding-left: 15px;
        border: 1px solid #ddd;
        font-size: 16px;
    }
    .add-btn{
        width: fit-content;
        padding: 0px 25px;
        background: #197cd9ff;
        border: none;
        cursor: pointer;
        color: #fff;
        border-radius: 5px;
        font-size: 16px;
        transition: background 0.3s;
    }
    .add-btn:hover {
        background: #1565c0;
    }

    .task-container{
        display: flex;
        flex-direction: column;
        gap: 10px;
        height: fit-content;
        background: #ffffff;
        padding: 20px;
        border-radius: 10px;
        width: 45%;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }
    .task{
        display: flex;
        padding: 15px 20px;
        background: #ad770ddb;
        border-radius: 8px;
        width: 100%;
        gap: 10px;
        align-items: center;
        transition: all 0.3s;
    }
    .task.done {
        background: #28a745;
        opacity: 0.8;
    }
    .task-name{
        width: 100%;
        color: white;
        font-size: 16px;
    }
    .cta{
        display: flex;
        gap: 0px;
    }
    .cta-btn{
        padding: 8px 15px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        font-size: 14px;
        transition: all 0.3s;
    }
    .undo {
        background: #3251c1ff;
        color: #000;
    }
    .undo:hover {
        background: #2337ccff;
    }
    .close {
        background: #e5273ae6;
        color: white;
    }
    .close:hover {
        background: #a00918ad;
    }
    .error {
        color: #dc3545;
        background: #f8d7da;
        padding: 10px;
        border-radius: 5px;
        border: 1px solid #f5c6cb;
        width: 60%;
        text-align: center;
    }
    .empty-message {
        text-align: center;
        color: #6c757d;
        padding: 20px;
        font-style: italic;
    }

    nav{
        width: 100%;
        height: 60px;
        background-color: #080808ff;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0 20px;
    }
    .nav-bar h2{
        color: white;
        font-family: Arial, Helvetica, sans-serif;
    }
</style>
<body>
    <nav>
        <div class="nav-bar">
            <h2>Todolist</h2>
        </div>
    </nav>
    
    <form action="" method="POST">
        <div class="container">
            <div class="ajout-un-tache">
                <input type="text" placeholder="Task title" class="input" name="task" required>
                <button type="submit" class="add-btn" name="submit">Add</button>
            </div>

            <?php if(isset($error)): ?>
                <div class="error"><?php echo $error; ?></div>
            <?php endif; ?>

            <!-- Tasks container -->
            <div class="task-container">
                <?php if(empty($tasks)): ?>
                    <div class="empty-message">Aucune tâche pour le moment. Ajoutez votre première tâche !</div>
                <?php else: ?>
                    <?php foreach($tasks as $task): ?>
                        <div class="task <?php echo $task['done'] ? 'done' : ''; ?>">
                            <div class="task-name"><?php echo htmlspecialchars($task['title']); ?></div>
                            <div class="cta">
                                <a href="?toggle=<?php echo $task['id']; ?>" class="cta-btn undo">
                                    <?php echo $task['done'] ? 'Undo' : 'Done'; ?>
                                </a>
                                <a href="?delete=<?php echo $task['id']; ?>" class="cta-btn close" 
                                   onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette tâche?')">❌</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </form>
</body>
</html>