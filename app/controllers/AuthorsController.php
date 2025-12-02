<?php


namespace App\Controllers;


use \App\Models\AuthorsRepository;


abstract class AuthorsController
{
    public static function showAction(int $id): void
    {
        $author = AuthorsRepository::findOneById($id);
        global $content, $firstname, $lastname;
        $firstname = $author->firstname;
        $lastname = $author->lastname;
        ob_start();
        include '../app/views/authors/show.php';
        $content = ob_get_clean();
    }
}
