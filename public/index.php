<?php
require_once '../app/config/Database.php';
require_once '../app/models/User.php';
require_once '../app/controllers/UserController.php';
require_once '../core/Router.php';
use App\Config\Database;
use App\Models\User;
use App\Controllers\UserController;

$db = Database::connect();
$model = new User();
$controller = new UserController($model);
$router = new Router('/OOP(PHP)/crudMVC1/public');
require '../routes.php';
$router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
?>