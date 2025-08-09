<?php
require_once "FileManager.php";
require_once "Student.php";
require_once "SessionManager.php";

$session = new SessionManager();
$session->requireLogin();

$student = new Student("students.json");
$students = $student->getAll();
?>

<h2>Welcome, <?=htmlspecialchars($session->getUsername())?></h2>
<a href="logout.php">Logout</a> | <a href="add_student.php">Add Student</a>
<hr>

<h3>Students List</h3>
<table border="1" cellpadding="5" cellspacing="0">
    <tr>
        <th>ID</th><th>Name</th><th>Age</th><th>Email</th><th>Course</th><th>Actions</th>
    </tr>
    <?php foreach ($students as $s): ?>
    <tr>
        <td><?=htmlspecialchars($s['id'])?></td>
        <td><?=htmlspecialchars($s['name'])?></td>
        <td><?=htmlspecialchars($s['age'])?></td>
        <td><?=htmlspecialchars($s['email'])?></td>
        <td><?=htmlspecialchars($s['course'])?></td>
        <td>
            <a href="edit_student.php?id=<?=$s['id']?>">Edit</a> |
            <a href="delete_student.php?id=<?=$s['id']?>" onclick="return confirm('Delete this student?');">Delete</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
