<ul class="divide-y divide-slate-200 rounded-xl border bg-white">
    <?php foreach ($books as $book): ?>
        <li class="flex items-center justify-between px-4 py-3 text-sm font-medium text-slate-900">
            <a href="books/<?php echo $book->id; ?>" class="text-blue-500 hover:underline">
                <?php echo $book->title; ?>
            </a>

            <!--tronquer le resume à 30 caractères -->
            <!--1. Traduire la classe -->
            <!--2. Changer le PSR-4 -->
            <!--composer dump-autoload -->
            <?php echo \Core\Helpers::truncate($book->resume, 30); ?>
        </li>
    <?php endforeach; ?>
</ul>