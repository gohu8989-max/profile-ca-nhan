<?php
namespace App\Controllers\Client;

use App\Models\User;

class AuthController {

    public function loginForm() {
        require __DIR__ . '/../../../views/client/auth/login.php';
    }

    public function login() {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $user = User::findByEmail($email);

    echo '<pre>';
    var_dump($email);
    var_dump($password);
    var_dump($user);
    if ($user) {
        var_dump(password_verify($password, $user['password']));
    }
    echo '</pre>';
    exit;
}


    public function logout() {
        unset($_SESSION['user']);
        session_destroy();
        header('Location: login');
        exit;
    }
}
