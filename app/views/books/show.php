<h2>
    <?php echo $book->title; ?>
</h2>

<div class="">
    <?php echo $book->resume; ?>
</div>

<ul class="border-t-4 border-gray-400">
    <li>Author: <?php echo $book->author->firstname; ?>
        <?php echo $book->author->lastname; ?></li>
    <li>ISBN:<?php echo $book->isbn; ?></li>
    <li>Categories:<?php echo $book->category->name; ?></li>
</ul>