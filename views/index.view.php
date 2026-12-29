<?php /* VIEW for the Home page: only the HTML the visitor sees.
         The shared parts (head, nav, banner, footer) come from views/partials. */ ?>
<?php require('partials/head.php') ?>
<?php require('partials/nav.php') ?>
<?php require('partials/banner.php') ?>

<!-- Main content: change this part for each page -->
<main>
    <div class="mx-auto max-w-7xl py-6 px-4 sm:px-6 lg:px-8">
        <p>Hello. Welcome to the home page.</p>

        <h2 class="mt-6 text-xl font-bold">Posts</h2>

        <?php /* $posts comes from controllers/index.php. */ ?>
        <?php if (empty($posts)) : ?>
            <p class="mt-4">There are no posts yet.</p>
        <?php else : ?>
            <ul class="mt-4 list-disc pl-6">
                <?php /* Repeat the <li> once for every post.
                         SECURITY: htmlspecialchars() shows the title as plain text,
                         so HTML or JavaScript saved in the database cannot run. */ ?>
                <?php foreach ($posts as $post) : ?>
                    <li><?= htmlspecialchars($post['title']) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>
</main>

<?php require('partials/footer.php') ?>
