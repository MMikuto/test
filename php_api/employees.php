<?php

include 'condb.php';

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $stmt = $conn->prepare("SELECT emp_id, first_name, last_name, address, phone, image, username
                            FROM employees
                            ORDER BY emp_id DESC");
    $stmt->execute();
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC), JSON_UNESCAPED_UNICODE);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    if (!is_array($input)) {
        $input = $_POST;
    }

    $emp_id = $input['emp_id'] ?? null;
    if (!$emp_id) {
        http_response_code(400);
        echo json_encode([
            "success" => false,
            "message" => "ไม่พบรหัสพนักงาน"
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $stmt = $conn->prepare("DELETE FROM employees WHERE emp_id = :emp_id");
    $stmt->bindParam(':emp_id', $emp_id, PDO::PARAM_INT);

    if ($stmt->execute()) {
        echo json_encode([
            "success" => true,
            "message" => "ลบข้อมูลพนักงานสำเร็จ"
        ], JSON_UNESCAPED_UNICODE);
    } else {
        http_response_code(500);
        echo json_encode([
            "success" => false,
            "message" => "ลบข้อมูลพนักงานล้มเหลว"
        ], JSON_UNESCAPED_UNICODE);
    }
}
?>