<?php
class NewsApi {
    private $baseUrl; 
    private $apiKey;  // my news News API key

    // the Constructor here just initializes the class with base URL and API key
    public function __construct($baseUrl, $apiKey){
        $this->baseUrl = $baseUrl; 
        $this->apiKey = $apiKey;   
    }

    private function request($endpoint){
        // now we Construct full URL including API key
        $url = $this->baseUrl . $endpoint . "&apiKey=" . $this->apiKey;

        // start the  curl session
        $ch = curl_init($url);

        // now we can Return the transfer as a string instead of printing it
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);

        // run the curl request
        $response = curl_exec($ch);

        // Check for curl errors
        if(curl_errno($ch)){
            http_response_code(404); // Set HTTP response code
            throw new Exception("cURL Error: " . curl_error($ch));
        }

        //  HTTP status code from curl response
        $statusCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

        // this closes curl session
        curl_close($ch);

        // Throw exception if HTTP status code is 404
        if($statusCode == 404){
            throw new Exception("Resource not found");
        }

        // Decode JSON response into associative array
        $data = json_decode($response, true);

        // this  Handles NewsAPI error responses
        if(isset($data['status']) && $data['status'] == 'error'){
            throw new Exception("NewsAPI Error: " . $data['message']);
        }

        // now we Return decoded data
        return $data;
    }

    public function getTopHeadlines($country = 'us', $category = '', $page = 1){
        try{
            // Build endpoint string for top headlines
            $endpoint = "/top-headlines?country={$country}&page=" . intval($page);
            if(!empty($category)){
                $endpoint .= "&category={$category}";
            }

            // Call private request method
            $data = $this->request($endpoint);

            // Return articles array or empty if none
            return $data['articles'] ?? [];
        }catch(Exception $e){
            echo "<p>API ERROR: " . $e->getMessage() . "</p>";
            return [];
        }
    }

    public function getNewsBySource($sources, $language = 'en', $from = '', $to = '', $page = 1){
        try{
            // Build endpoint for news by source
            $endpoint = "/everything?sources={$sources}&language={$language}&page=" . intval($page);

            // Add date filters if provided
            if(!empty($from)) $endpoint .= "&from={$from}";
            if(!empty($to)) $endpoint .= "&to={$to}";

            // can Call the  private request method
            $data = $this->request($endpoint);

            //  articles array or empty if none
            return $data['articles'] ?? [];
        }catch(Exception $e){
            echo "<p>API ERROR: " . $e->getMessage() . "</p>";
            return [];
        }
    }
}
?>

