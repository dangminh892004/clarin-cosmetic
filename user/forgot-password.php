<?php

use Src\DAO\DatabaseConnector;
use Src\DAO\UserDAO;

$email = $_POST['email'] ?? null;
if (!isset($email) || empty($email)) {
    http_response_code(400);
    echo json_encode([
        "code" => 400,
        "message" => "Email is required"
    ]);
    return;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode([
        "code" => 400,
        "message" => "Invalid email format"
    ]);
    return;
}

require_once dirname(__DIR__) . "/utils/forgot-password/ForgotPasswordMailerTemplate.php";

$mailer = new ForgotPasswordMailerTemplate($email);

if ($mailer->sendEmail()) {
    http_response_code(200);
    echo json_encode([
        "code" => 200,
        "message" => "An email with a new password has been sent to " . $mailer->getEmail()
    ]);

    // Optionally, you can log the new password or take further actions
    $database = new DatabaseConnector();
    $connection = $database->get_connection();
    $dao = new UserDAO($connection);
    $rows = $dao->changePassword($email, $mailer->getNewPassword());

    if ($rows === 0) {
        http_response_code(500);
        echo json_encode([
            "code" => 500,
            "message" => "Failed to update password in the database"
        ]);
        return;
    }
} else {
    http_response_code(500);
    echo json_encode([
        "code" => 500,
        "message" => "Failed to send email"
    ]);
}
