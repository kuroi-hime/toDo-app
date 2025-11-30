<?php
    session_start();
    $task_input = $_POST['task'];
    $_SESSION['tasks'][] = $task_input;
    file_put_contents("tasks.txt", $task_input);
    header("location:index.php")
?>