<?php

    include "../includes/dbconnect.php";
    include "../includes/functions.php";

    // pocet komentarov bugu: api.php?endpoint=bug_comments_count&bug_id=5
    $bug_id = (int)($_GET['bug_id'] ?? 0);

    $stmt = mysqli_prepare($link, "SELECT COUNT(*) FROM bugs_comments WHERE bug_id = ?");
    mysqli_stmt_bind_param($stmt, "i", $bug_id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $count);
    mysqli_stmt_fetch($stmt);
    mysqli_stmt_close($stmt);

    echo json_encode(['count' => (int)$count]);
