<?php /* 404 PAGE: shown by abort() in router.php when a URL is not in the routes list.
         There is no banner here because no controller has set $heading. */ ?>
<?php require('partials/head.php') ?>
<?php require('partials/nav.php') ?>

<main>
    <div class="mx-auto max-w-7xl py-6 px-4 sm:px-6 lg:px-8">
        <h1 class="text-2xl font-bold">Sorry. Page Not Found.</h1>

        <p class="mt-4">
            <a href="/" class="text-blue-500 underline">Go back home.</a>
        </p>
    </div>
</main>

<?php require('partials/footer.php') ?>
