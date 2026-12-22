<?php

    include "../includes/dbconnect.php";
    include "../includes/functions.php";

    // pocet komentarov napadu: api.php?endpoint=idea_comments_count&idea_id=5
    $idea_id = (int)($_GET['idea_id'] ?? 0);

    $stmt = mysqli_prepare($link, "SELECT COUNT(*) FROM ideas_comments WHERE idea_id = ?");
    mysqli_stmt_bind_param($stmt, "i", $idea_id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $count);
    mysqli_stmt_fetch($stmt);
    mysqli_stmt_close($stmt);

    echo json_encode(['count' => (int)$count]);
