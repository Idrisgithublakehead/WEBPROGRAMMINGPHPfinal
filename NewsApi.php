<?php
/**
 * this is the news api Handles the main logic of the news app
 */

class NewsApp {
    private $api; // this Property is  to hold the NewsApi instance

    // Constructor method injects the NewsApi object
    public function __construct(NewsApi $api){
        $this->api = $api; 
    }

    // Function to display top headlines for news 
    public function showTopHeadlines($country = 'us', $category = '', $page = 1){
        // Call the API to get articles for the given country, category, and page
        $articles = $this->api->getTopHeadlines($country, $category, $page); 

        // this Checks if no articles were returned and returns no articles found
        if(empty($articles)){
            echo "<p>No news articles found.</p>"; // Inform the user
            return; // Exit function early
        }

        // this starts  HTML output for top headlines
        ?>
        <section class="row">
            <h2>Top Headlines</h2> 
        </section>

        <section class="row">
            <?php 
            // no we can Loop through each article and display its content
            foreach($articles as $article):  
                $title = htmlspecialchars($article['title'] ?? 'No Title'); // Sanitize title
                $description = htmlspecialchars($article['description'] ?? ''); // Sanitize description
                $imageUrl = $article['urlToImage'] ?? 'https://via.placeholder.com/150x100.png?text=No+Image'; // Use placeholder if no image
                $publishedAt = htmlspecialchars($article['publishedAt'] ?? ''); // Sanitize publish date
            ?>
            <div class="col-sm-12 col-md-4 col-lg-3"> <!-- Article container -->
                <img class="news-img" src="<?= $imageUrl ?>" alt="<?= $title ?>"> <!-- Display article image -->
                <h3><?= $title ?></h3> 
                <p><?= $description ?></p> 
                <small><?= $publishedAt ?></small> <!-- Display published date -->
            </div>
            <?php endforeach; ?>
        </section>

        <?php
        // now we Calculate pagination variables
        $prevPage = max(1, $page - 1); // Previous page, minimum 1
        $nextPage = $page + 1; // goes to next page 

        // Display pagination links
        echo "<div class='pagination'>"; // Container for pagination links
        if($page > 1){
            echo "<a href='?page={$prevPage}'>Previous Page</a> "; // this Links to previous page
        }
        echo "<a href='?page={$nextPage}'>Next Page</a>"; // Link to next page
        echo "</div>"; // Close pagination container
    }

    // this Function is to  to display news filtered by sources, language, and date range
    public function showNewsBySource($sources, $language = 'en', $from = '', $to = '', $page = 1){
        // Call the API to get articles with specific filters
        $articles = $this->api->getNewsBySource($sources, $language, $from, $to, $page); 

        // now we can Check if no articles were returned
        if(empty($articles)){
            echo "<p>No news articles found for these sources.</p>"; // Inform user
            return; // Exit function early
        }

        // Start HTML output for filtered news
        ?>
        <section class="row">
            <h2>News from Sources</h2> <!-- Section header -->
        </section>

        <section class="row">
            <?php 
            // Loop through each article and display its content
            foreach($articles as $article):  
                $title = htmlspecialchars($article['title'] ?? 'No Title'); // Sanitize title
                $description = htmlspecialchars($article['description'] ?? ''); // Sanitize description
                $imageUrl = $article['urlToImage'] ?? 'https://via.placeholder.com/150x100.png?text=No+Image'; // Fallback image
                $publishedAt = htmlspecialchars($article['publishedAt'] ?? ''); // Sanitize published date
            ?>
            <div class="col-sm-12 col-md-4 col-lg-3"> <!-- Article container -->
                <img class="news-img" src="<?= $imageUrl ?>" alt="<?= $title ?>"> <!-- Article image -->
                <h3><?= $title ?></h3> 
                <p><?= $description ?></p> 
                <small><?= $publishedAt ?></small> <!-- Published date -->
            </div>
            <?php endforeach; ?>
        </section>

        <?php
        // Calculate pagination
        $prevPage = max(1, $page - 1); // goes to  Previous page
        $nextPage = $page + 1; // Next page

        // Display pagination links
        echo "<div class='pagination'>"; // Pagination container
        if($page > 1){
            echo "<a href='?page={$prevPage}'>Previous Page</a> "; // Previous link
        }
        echo "<a href='?page={$nextPage}'>Next Page</a>"; // Next link
        echo "</div>"; //  finally Close pagination container
    }
}
?>

