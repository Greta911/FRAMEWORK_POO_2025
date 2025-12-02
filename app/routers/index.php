<?php
if (isset($_GET['books'])):
    include_once '../app/routers/books.php';

elseif (isset($_GET['authors'])):
    include_once '../app/routers/authors.php';

//ROUTE PAR DEFAUT
//PATTERN/ /
//CTRL: pagesController
//ACTION: home

//version 1 on n'utilise ça cela quand on a besoin d'instancier la methode et avoir différent 
//$pagesController = new \App\Controllers\PagesController();
//$pagesController->homeAction($conn);

//version 2 on utilise cela parce que on n'a pas besoin d'instancier la methode,
// plutôt on utilise ce methode statique(static: ça devient la methode de la classe)
else:
    \App\Controllers\PagesController::homeAction();
endif;
