<?php
namespace App\Controllers;
use App\Models\User;

class UserController {
    private User $model;

    public function __construct(User $model) {
        $this->model = $model;
    }

    public function index() {
        $users = $this->model->getUsers();
        require __DIR__ . '/../views/index.php';
    }

    public function create() {
        require __DIR__ .  '/../views/CreateUser.php';
    }

    public function store() {
        $firstName = $_POST['firstName'];
        $lastName = $_POST['lastName'];
        $age = $_POST['age'];
        $this->model->createUser($firstName, $lastName, $age);
        header("Location: ../../public/users");
    }

    public function edit() {
        $id = (int)$_GET['id'];
        $user = $this->model->getId($id);
        require __DIR__ . '/../views/UpdateUser.php';
    }

    public function update() {
        $id = (int)$_POST['id'];
        $firstName = $_POST['firstName'];
        $lastName = $_POST['lastName'];
        $age = (int)($_POST['age']);
        $this->model->updateUser($firstName, $lastName, $age, $id);
        header("Location: ../../public/users");
    }

    public function delete() {
        $id = (int)$_GET['id'];
        $this->model->deleteUser($id);
        header("Location: /OOP(PHP)/crudMVC1/public/users");
    }
}
?>