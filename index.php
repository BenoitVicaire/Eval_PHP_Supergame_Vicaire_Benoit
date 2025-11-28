<?php
//CONTROLLER DE LA PAGE D'ACCUEIL
include_once __DIR__ . '/Controller/home.php'; 
include_once __DIR__ . '/utils/utils.php'; 
include_once __DIR__ . '/model/Model_players.php';

$controller= new HomeController();
$controller->signUp();
$message = $controller->getMessage();
$players = $controller->getModel()->getPlayers();


include_once 'view/header.php';
include_once 'view/view_home.php';
include_once 'view/footer.php';

$header = new Header();
$header->setTitle('SuperGame');
$header->setStyle('/supergame/style/style.css');
echo $header->renderHeader();

$viewHome = new viewHome($message, $players);
$viewHome->render();

$footer = new Footer();
echo $footer->renderFooter();
?>

