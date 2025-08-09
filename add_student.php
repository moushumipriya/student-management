<?php
require_once "FileManager.php";
require_once "Student.php";
require_once "SessionManager.php";

$session = new SessionManager();
$session->requireLogin();

$student = new Student("students.json");

$error = "";
if($_SERVER['REQUEST_METHOD'] == "POST") {
    $data = [
        'name' => $_POST['name'] ?? '',
        'age' => $_POST['age'] ?? '',
        'email' => $_POST['email'] ?? '',
        'course' => $_POST['course'] ?? ''
    ];

    if (!$data['name'] || !$data['age'] || !$data['email'] || !$data['course']) {
        $error = "All fields are required.";
    } else {
        $student->add($data);
        header("Location: index.php");
        exit;
    }
}
?>

<h2>Add Student</h2>
<form method="post">
    Name: <input type="text" name="name" required><br><br>
    Age: <input type="number" name="age" required><br><br>
    Email: <input type="email" name="email" required><br><br>
    Course: <input type="text" name="course" required><br><br>
    <input type="submit" value="Add Student">
</form>
<?php if($error): ?>
    <p style="color:red;"><?=htmlspecialchars($error)?></p>
<?php endif; ?>
<a href="index.php">Back to list</a>
