<?php
require_once "FileManager.php";
require_once "Student.php";
require_once "SessionManager.php";

$session = new SessionManager();
$session->requireLogin();

$id = $_GET['id'] ?? null;
if ($id) {
    $student = new Student("students.json");
    $student->delete($id);
}

header("Location: index.php");
exit;
?>
