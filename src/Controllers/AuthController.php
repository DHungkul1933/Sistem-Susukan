<?php

class AuthController {
    private $model;

    public function __construct($model) {
        $this->model = $model;
    }

    public function login() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $user = $_POST['username'];
            $pass = $_POST['password'];

            $dataAdmin = $this->model->checkLogin($user, $pass);

            if ($dataAdmin) {
                $_SESSION['admin_id'] = $dataAdmin['id_admin'];
                $_SESSION['nama']     = $dataAdmin['nama_lengkap'];
                $_SESSION['role']     = $dataAdmin['role']; 

                header("Location: dashboard.php");
                exit();
            } else {
                $_SESSION['msg'] = "Username atau Password salah!";
                $_SESSION['msg_type'] = "danger";
                
                header("Location: login.php");
                exit();
            }
        }
    }
}