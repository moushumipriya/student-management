<?php
require_once "FileManager.php";
require_once "Student.php";
require_once "SessionManager.php";

$session = new SessionManager();
$session->requireLogin();

$student = new Student("students.json");

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: index.php");
    exit;
}

$existingStudent = $student->getById($id);
if (!$existingStudent) {
    echo "Student not found.";
    exit;
}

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
        $student->update($id, $data);
        header("Location: index.php");
        exit;
    }
}
?>

<h2>Edit Student</h2>
<form method="post">
    Name: <input type="text" name="name" value="<?=htmlspecialchars($existingStudent['name'])?>" required><br><br>
    Age: <input type="number" name="age" value="<?=htmlspecialchars($existingStudent['age'])?>" required><br><br>
    Email: <input type="email" name="email" value="<?=htmlspecialchars($existingStudent['email'])?>" required><br><br>
    Course: <input type="text" name="course" value="<?=htmlspecialchars($existingStudent['course'])?>" required><br><br>
    <input type="submit" value="Update Student">
</form>
<?php if($error): ?>
    <p style="color:red;"><?=htmlspecialchars($error)?></p>
<?php endif; ?>
<a href="index.php">Back to list</a>
