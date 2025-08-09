<?php
require_once "FileManager.php";
require_once "User.php";
require_once "SessionManager.php";

$session = new SessionManager();
if($session->isLoggedIn()) {
    header("Location: index.php");
    exit;
}

$error = "";
if($_SERVER['REQUEST_METHOD'] == "POST") {
    $username = $_POST['username'] ?? "";
    $password = $_POST['password'] ?? "";

    $user = new User("users.json");
    if($user->authenticate($username, $password)) {
        $session->login($username);
        header("Location: index.php");
        exit;
    } else {
        $error = "Invalid username or password.";
    }
}
?>

<h2>Login</h2>
<form method="post">
    Username: <input type="text" name="username" required><br><br>
    Password: <input type="password" name="password" required><br><br>
    <input type="submit" value="Login">
</form>
<?php if($error): ?>
    <p style="color:red;"><?=htmlspecialchars($error)?></p>
<?php endif; ?>
