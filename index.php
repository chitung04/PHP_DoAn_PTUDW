<?php
session_start();

require_once "controllers/HomeController.php";

$controller = new HomeController();

$page = isset($_GET['page']) ? $_GET['page'] : 'home';

switch ($page) {

    case 'login':
        $controller->login();
    break;

    case 'register':
        $controller->register();
    break;

    case 'logout':
        $controller->logout();
    break;

    case 'chitietsanpham':
        $controller->chitietsanpham();
    break;

    case 'addcart':
        $controller->addcart();
    break;

    case 'muangay':
        $controller->muangay();
    break;

    case 'giohang':
        include "views/giohang.php";
    break;

    case 'thanhtoan':
        require "config/database.php";
        include "views/checkout.php";
    break;

    case 'xoagiohang':
        $controller->xoagiohang();
    break;

    case 'gioithieu':
        $controller->gioithieu();
    break;

    case 'post-detail':
        $controller->postDetail();
    break;
    case "forum":
    $controller->forum();
    break;

case "post-forum":
    $controller->postForum();
    break;

case "forum-detail":
    $controller->forumDetail();
break;

case "addComment":
    $controller->addComment();
break;

case "like":
    $controller->like();
    break;

    case 'home':
    default:
        $controller->home();
    break;
    
}