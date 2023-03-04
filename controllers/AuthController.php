<?php
session_start();

class Logout
{

    public function __construct()
    {
        $this->logout();
    }

    private function logout()
    {
        // Unset all session variables
        $_SESSION = array();

        // Destroy the session
        session_destroy();

        // Redirect to login page
        header("Location: ../views/login.php");
        exit();
    }

}

new Logout();
