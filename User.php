<?php
class User {
    private $users;

    public function __construct($usersFile) {
        $fm = new FileManager($usersFile);
        $this->users = $fm->read();
    }

    public function authenticate($username, $password) {
        foreach ($this->users as $user) {
            if ($user['username'] === $username && $user['password'] === $password) {
                return true;
            }
        }
        return false;
    }
}
?>
