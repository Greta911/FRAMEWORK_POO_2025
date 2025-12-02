<?php

namespace App\Models;

class Book extends \Core\Model
{
    //id, title, resume, author_id, category_id, created_at
    public $isbn, $title, $cover, $resume, $author_id, $category_id;

    protected $author, $category;
}
