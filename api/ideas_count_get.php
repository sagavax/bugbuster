<?php

    include "../includes/dbconnect.php";
    include "../includes/functions.php";

    // pocet napadov pre aplikaciu: api.php?endpoint=ideas_count&app_name=passwords
    $app_name = $_GET['app_name'] ?? '';

    $stmt = mysqli_prepare($link, "SELECT COUNT(*) FROM ideas WHERE idea_application = ?");
    mysqli_stmt_bind_param($stmt, "s", $app_name);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $count);
    mysqli_stmt_fetch($stmt);
    mysqli_stmt_close($stmt);

    echo json_encode(['count' => (int)$count]);
