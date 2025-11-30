<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>workshop PHP</title>
    </head>
    <body>
        <?php
            session_start();
            if(!empty($_SESSION['tasks'])){
                foreach($_SESSION['tasks'] as $i => $task) {
                    echo "<li>$task <button><a href='delete.php?index=$i'>Delete</a></button></li>";
                }
            }
        ?>
        <form action="add_task.php" method="POST">
            <input type="text" name="task">
            <button type="submit">Add</button>
        </form>
    </body>
</html>