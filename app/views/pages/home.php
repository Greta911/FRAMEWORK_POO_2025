<h2>Recent books</h2>
<ul>
    <?php foreach ($books as $book): ?>
        <li>
            <?php echo $book['title']; ?>
            <!--tronquer le resume à 30 caractères -->
            <!--1. Traduire la classe -->
            <!--2. Changer le PSR-4 -->
            <!--composer dump-autoload -->
            <?php echo \Core\Helpers::truncate($book['resume'], 30); ?>
        </li>
    <?php endforeach; ?>
</ul>