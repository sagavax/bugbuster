<?php

    include '../includes/dbconnect.php';

    $data = json_decode(file_get_contents('php://input'), true);

    $app_name = trim($data['app_name'] ?? '');
    $app_short_name = trim($data['app_short_name'] ?? '');
    $app_descr = trim($data['app_descr'] ?? '');

    if ($app_name === '' || mb_strlen($app_name) > 50 || mb_strlen($app_short_name) > 50) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid app_name or app_short_name']);
        exit;
    }

    try {
        // bugs and ideas refer to the application by its name, so do not create it twice
        $stmt = mysqli_prepare($link, "SELECT app_id FROM apps WHERE app_name = ? LIMIT 1");
        mysqli_stmt_bind_param($stmt, "s", $app_name);
        mysqli_stmt_execute($stmt);
        $existing = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

        if ($existing) {
            echo json_encode(['success' => true, 'created' => false, 'app_id' => (int)$existing['app_id']]);
            exit;
        }

        $stmt = mysqli_prepare($link, "INSERT INTO apps (app_name, app_short_name, app_descr, added_date) VALUES (?, ?, ?, now())");
        mysqli_stmt_bind_param($stmt, "sss", $app_name, $app_short_name, $app_descr);
        mysqli_stmt_execute($stmt);
        $app_id = mysqli_insert_id($link);

        $diary_text = "Aplikacia <strong>" . htmlspecialchars($app_name) . "</strong> bola vytvorena";
        $stmt = mysqli_prepare($link, "INSERT INTO app_log (diary_text, date_added) VALUES (?, now())");
        mysqli_stmt_bind_param($stmt, "s", $diary_text);
        mysqli_stmt_execute($stmt);

        http_response_code(201);
        echo json_encode(['success' => true, 'created' => true, 'app_id' => $app_id]);
    } catch (mysqli_sql_exception $e) {
        error_log($e->getMessage());
        http_response_code(500);
        echo json_encode(['error' => 'Error creating application']);
    }
