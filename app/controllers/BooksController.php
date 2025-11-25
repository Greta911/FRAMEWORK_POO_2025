<?php

namespace App\Controllers;


use \PDO, \App\Models\BooksRepository, App\Models\AuthorsRepository, Core\DB;

abstract class BooksController
{
    public static function showAction(int $id)
    {
        $books = BooksRepository::findOneById($id);

        global $content, $title;
        $title = $book->title;
        ob_start();
        include '../app/views/books/show.php';
        $content = ob_get_clean();
    }
}
