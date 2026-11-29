<?php 
    declare(strict_types = 1);
    session_start();
    require __DIR__. "/config/database.php";
    require __DIR__. "/core/Router.php";
    require __DIR__. "/controllers/usercontroller.php";
    require __DIR__. "/models/usermodel.php";
    require __DIR__. "/middleware/AuthMiddleware.php";
    require __DIR__. "/middleware/GuestMiddleware.php";

    $database = new Database();
    $usermodel = new Usermodel($database->connect());
    $usercontroller = new Usercontroller($usermodel);

    $router = new Router();
    $router->get('/expensetraker/login', [$usercontroller, "showLogin"], "guest");
    $router->get('/expensetraker/signup', [$usercontroller, "showSignup"], "guest");
    $router->post('/expensetraker/store', [$usercontroller, "store"]);
    $router->post('/expensetraker/check', [$usercontroller, "check"]);
    $router->get('/expensetraker/', [$usercontroller, "dashboard"], "auth");



    $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $method = $_SERVER['REQUEST_METHOD'];

    $router->dispatch($uri, $method);   

?>