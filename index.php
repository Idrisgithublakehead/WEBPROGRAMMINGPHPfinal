<?php

require_once "config.php";      // API configuration
require_once "NewsApi.php";      // the NewsApi class
require_once "NewsApp.php";      //  NewsApp class

// Create a News API handler with the base URL and API key
$newsApi = new NewsApi(NEWS_BASE_URL, NEWS_API_KEY);

// Create  news app object
$newsApp = new NewsApp($newsApi);

// this Gets the current page from the URL, default to 1
$currentPage = isset($_GET['page']) ? (int)$_GET['page'] : 1;

?>

<!doctype html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>News App</title>
        <!-- Bootstrap CSS for grid and responsive design -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        
        <link rel="stylesheet" href="style.css">
    </head>
    <body class="container py-4">

        <header class="mb-4 text-center">
            <h1>Latest News</h1>
        </header>

        <main>
            <?php
                // Show top headlines using the NewsApp class
                $newsApp->showTopHeadlines('us', '', $currentPage);
            ?>
        </main>

        <footer class="mt-4 text-center">
            <p>&copy; <?= date("Y") ?> NewsApp</p>
        </footer>

    </body>
</html>


