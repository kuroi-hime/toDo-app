<?php
    session_start();
    $index = $_GET['index'];
    unset($_SESSION['tasks'][$index]);
    header('location:index.php')
?>