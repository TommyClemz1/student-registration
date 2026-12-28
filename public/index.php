<?php

require_once __DIR__ . '/../src/Database.php';
require_once __DIR__ . '/../src/StudentService.php';

$admissionNumber = $_POST['admission_number'] ?? '';
$firstName = $_POST['first_name'] ?? '';
$surname = $_POST['surname'] ?? '';
$action = $_POST['action'] ?? '';
$message = '';

try {
    if ($action !== '') {
        $service = new StudentService(new StudentRepository(Database::connect()));

        if ($action === 'register') {
            $service->register($admissionNumber, $firstName, $surname);
            $message = 'Student registered successfully.';
        } elseif ($action === 'update') {
            $service->update($admissionNumber, $firstName, $surname);
            $message = 'Student updated successfully.';
        } elseif ($action === 'find') {
            $student = $service->find($admissionNumber);
            $firstName = $student->firstName;
            $surname = $student->surname;
            $message = 'Student found.';
        }
    }
} catch (InvalidArgumentException | DomainException $error) {
    // Expected problems: safe to show to the user.
    $message = $error->getMessage();
} catch (PDOException $error) {
    // Database details go to the log, not to the user.
    error_log($error->getMessage());
    $message = 'Something went wrong. Please try again.';
}

// Escapes text so that user input cannot run as HTML.
function escape(string $text): string
{
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Registration</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Student Registration</h1>
    <p><strong><?= escape($message) ?></strong></p>

    <form method="post">
        <p><label>Admission number<br>
            <input name="admission_number" maxlength="30" value="<?= escape($admissionNumber) ?>"></label></p>
        <p><label>First name<br>
            <input name="first_name" maxlength="100" value="<?= escape($firstName) ?>"></label></p>
        <p><label>Surname<br>
            <input name="surname" maxlength="100" value="<?= escape($surname) ?>"></label></p>

        <button name="action" value="register">Register</button>
        <button name="action" value="find">Find</button>
        <button name="action" value="update">Update</button>
    </form>
</body>
</html>