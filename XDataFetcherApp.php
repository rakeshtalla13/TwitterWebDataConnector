<?php
/**
 * X (Twitter) API Data Fetcher Application
 * 
 * This application provides a comprehensive interface to fetch data from various
 * X/Twitter API endpoints and save them in multiple formats (JSON, CSV, SQLite).
 * 
 * Available API Endpoints:
 * 1. Search Tweets - GET search/tweets.json
 * 2. User Timeline - GET statuses/user_timeline.json
 * 3. Home Timeline - GET statuses/home_timeline.json
 * 4. Mentions Timeline - GET statuses/mentions_timeline.json
 * 5. Retweets of Me - GET statuses/retweets_of_me.json
 * 6. User Info - GET users/show.json
 * 7. User Lookup - GET users/lookup.json
 * 8. Followers List - GET followers/list.json
 * 9. Friends List - GET friends/list.json
 * 10. Favorites List - GET favorites/list.json
 * 11. Lists Statuses - GET lists/statuses.json
 * 12. Trends Place - GET trends/place.json
 */

require_once('TwitterAPIExchange.php');

class XDataFetcherApp
{
    private $twitter;
    private $settings;
    private $dataDir = 'data';
    private $logFile = 'data/fetch_log.txt';
    
    /**
     * Constructor
     * @param array $settings Twitter API credentials
     */
    public function __construct(array $settings)
    {
        $this->settings = $settings;
        $this->twitter = new TwitterAPIExchange($settings);
        
        if (!file_exists($this->dataDir)) {
            mkdir($this->dataDir, 0755, true);
        }
    }
    
    /**
     * Log messages to file
     */
    private function log($message)
    {
        $timestamp = date('Y-m-d H:i:s');
        $logMessage = "[$timestamp] $message\n";
        file_put_contents($this->logFile, $logMessage, FILE_APPEND);
        echo $logMessage;
    }
    
    /**
     * Fetch and save search tweets
     * @param string $query Search query
     * @param int $count Number of tweets to fetch
     * @param string $resultType Type of results (mixed, recent, popular)
     */
    public function fetchSearchTweets($query, $count = 100, $resultType = 'recent')
    {
        $this->log("Fetching search tweets for query: $query");
        
        $url = 'https://api.twitter.com/1.1/search/tweets.json';
        $requestMethod = 'GET';
        $getfield = "?q=" . urlencode($query) . "&count=$count&result_type=$resultType&tweet_mode=extended";
        
        $data = $this->makeRequest($url, $requestMethod, $getfield);
        
        if ($data) {
            $filename = "search_tweets_" . preg_replace('/[^a-z0-9]/i', '_', $query) . "_" . date('Ymd_His');
            $this->saveData($data, $filename, 'search_tweets');
            return $data;
        }
        
        return null;
    }
    
    /**
     * Fetch user timeline
     * @param string $screenName Username
     * @param int $count Number of tweets
     */
    public function fetchUserTimeline($screenName, $count = 100)
    {
        $this->log("Fetching user timeline for: $screenName");
        
        $url = 'https://api.twitter.com/1.1/statuses/user_timeline.json';
        $requestMethod = 'GET';
        $getfield = "?screen_name=$screenName&count=$count&tweet_mode=extended";
        
        $data = $this->makeRequest($url, $requestMethod, $getfield);
        
        if ($data) {
            $filename = "user_timeline_" . $screenName . "_" . date('Ymd_His');
            $this->saveData($data, $filename, 'user_timeline');
            return $data;
        }
        
        return null;
    }
    
    /**
     * Fetch home timeline
     * @param int $count Number of tweets
     */
    public function fetchHomeTimeline($count = 100)
    {
        $this->log("Fetching home timeline");
        
        $url = 'https://api.twitter.com/1.1/statuses/home_timeline.json';
        $requestMethod = 'GET';
        $getfield = "?count=$count&tweet_mode=extended";
        
        $data = $this->makeRequest($url, $requestMethod, $getfield);
        
        if ($data) {
            $filename = "home_timeline_" . date('Ymd_His');
            $this->saveData($data, $filename, 'home_timeline');
            return $data;
        }
        
        return null;
    }
    
    /**
     * Fetch mentions timeline
     * @param int $count Number of tweets
     */
    public function fetchMentionsTimeline($count = 100)
    {
        $this->log("Fetching mentions timeline");
        
        $url = 'https://api.twitter.com/1.1/statuses/mentions_timeline.json';
        $requestMethod = 'GET';
        $getfield = "?count=$count&tweet_mode=extended";
        
        $data = $this->makeRequest($url, $requestMethod, $getfield);
        
        if ($data) {
            $filename = "mentions_timeline_" . date('Ymd_His');
            $this->saveData($data, $filename, 'mentions_timeline');
            return $data;
        }
        
        return null;
    }
    
    /**
     * Fetch user info
     * @param string $screenName Username
     */
    public function fetchUserInfo($screenName)
    {
        $this->log("Fetching user info for: $screenName");
        
        $url = 'https://api.twitter.com/1.1/users/show.json';
        $requestMethod = 'GET';
        $getfield = "?screen_name=$screenName";
        
        $data = $this->makeRequest($url, $requestMethod, $getfield);
        
        if ($data) {
            $filename = "user_info_" . $screenName . "_" . date('Ymd_His');
            $this->saveData($data, $filename, 'user_info');
            return $data;
        }
        
        return null;
    }
    
    /**
     * Fetch followers list
     * @param string $screenName Username
     * @param int $count Number of followers
     */
    public function fetchFollowersList($screenName, $count = 200)
    {
        $this->log("Fetching followers list for: $screenName");
        
        $url = 'https://api.twitter.com/1.1/followers/list.json';
        $requestMethod = 'GET';
        $getfield = "?screen_name=$screenName&count=$count";
        
        $data = $this->makeRequest($url, $requestMethod, $getfield);
        
        if ($data) {
            $filename = "followers_list_" . $screenName . "_" . date('Ymd_His');
            $this->saveData($data, $filename, 'followers_list');
            return $data;
        }
        
        return null;
    }
    
    /**
     * Fetch friends list
     * @param string $screenName Username
     * @param int $count Number of friends
     */
    public function fetchFriendsList($screenName, $count = 200)
    {
        $this->log("Fetching friends list for: $screenName");
        
        $url = 'https://api.twitter.com/1.1/friends/list.json';
        $requestMethod = 'GET';
        $getfield = "?screen_name=$screenName&count=$count";
        
        $data = $this->makeRequest($url, $requestMethod, $getfield);
        
        if ($data) {
            $filename = "friends_list_" . $screenName . "_" . date('Ymd_His');
            $this->saveData($data, $filename, 'friends_list');
            return $data;
        }
        
        return null;
    }
    
    /**
     * Fetch favorites list
     * @param string $screenName Username
     * @param int $count Number of favorites
     */
    public function fetchFavoritesList($screenName, $count = 200)
    {
        $this->log("Fetching favorites list for: $screenName");
        
        $url = 'https://api.twitter.com/1.1/favorites/list.json';
        $requestMethod = 'GET';
        $getfield = "?screen_name=$screenName&count=$count&tweet_mode=extended";
        
        $data = $this->makeRequest($url, $requestMethod, $getfield);
        
        if ($data) {
            $filename = "favorites_list_" . $screenName . "_" . date('Ymd_His');
            $this->saveData($data, $filename, 'favorites_list');
            return $data;
        }
        
        return null;
    }
    
    /**
     * Fetch trends by location
     * @param int $woeid Where On Earth ID (1 = worldwide)
     */
    public function fetchTrends($woeid = 1)
    {
        $this->log("Fetching trends for WOEID: $woeid");
        
        $url = 'https://api.twitter.com/1.1/trends/place.json';
        $requestMethod = 'GET';
        $getfield = "?id=$woeid";
        
        $data = $this->makeRequest($url, $requestMethod, $getfield);
        
        if ($data) {
            $filename = "trends_" . $woeid . "_" . date('Ymd_His');
            $this->saveData($data, $filename, 'trends');
            return $data;
        }
        
        return null;
    }
    
    /**
     * Make API request
     */
    private function makeRequest($url, $requestMethod, $getfield, $postfields = null)
    {
        try {
            $twitter = new TwitterAPIExchange($this->settings);
            
            if ($postfields) {
                $twitter->setPostfields($postfields);
            } else {
                $twitter->setGetfield($getfield);
            }
            
            $response = $twitter->buildOauth($url, $requestMethod)
                               ->performRequest();
            
            $data = json_decode($response, true);
            
            if (isset($data['errors'])) {
                $this->log("API Error: " . $data['errors'][0]['message']);
                return null;
            }
            
            return $data;
            
        } catch (Exception $e) {
            $this->log("Exception: " . $e->getMessage());
            return null;
        }
    }
    
    /**
     * Save data in multiple formats
     */
    private function saveData($data, $filename, $type)
    {
        $this->saveAsJSON($data, $filename);
        $this->saveAsCSV($data, $filename, $type);
        $this->saveToDatabase($data, $filename, $type);
    }
    
    /**
     * Save data as JSON
     */
    private function saveAsJSON($data, $filename)
    {
        $filepath = $this->dataDir . '/' . $filename . '.json';
        file_put_contents($filepath, json_encode($data, JSON_PRETTY_PRINT));
        $this->log("Saved JSON: $filepath");
    }
    
    /**
     * Save data as CSV
     */
    private function saveAsCSV($data, $filename, $type)
    {
        $filepath = $this->dataDir . '/' . $filename . '.csv';
        $file = fopen($filepath, 'w');
        
        if ($type === 'search_tweets' && isset($data['statuses'])) {
            $tweets = $data['statuses'];
            if (count($tweets) > 0) {
                fputcsv($file, array_keys($this->flattenTweet($tweets[0])));
                foreach ($tweets as $tweet) {
                    fputcsv($file, $this->flattenTweet($tweet));
                }
            }
        } elseif (is_array($data) && isset($data[0])) {
            if (count($data) > 0) {
                fputcsv($file, array_keys($this->flattenTweet($data[0])));
                foreach ($data as $item) {
                    fputcsv($file, $this->flattenTweet($item));
                }
            }
        }
        
        fclose($file);
        $this->log("Saved CSV: $filepath");
    }
    
    /**
     * Flatten tweet data for CSV
     */
    private function flattenTweet($tweet)
    {
        $flat = [];
        
        if (isset($tweet['id'])) $flat['id'] = $tweet['id'];
        if (isset($tweet['id_str'])) $flat['id_str'] = $tweet['id_str'];
        if (isset($tweet['full_text'])) $flat['text'] = $tweet['full_text'];
        elseif (isset($tweet['text'])) $flat['text'] = $tweet['text'];
        if (isset($tweet['created_at'])) $flat['created_at'] = $tweet['created_at'];
        if (isset($tweet['user']['screen_name'])) $flat['user_screen_name'] = $tweet['user']['screen_name'];
        if (isset($tweet['user']['name'])) $flat['user_name'] = $tweet['user']['name'];
        if (isset($tweet['retweet_count'])) $flat['retweet_count'] = $tweet['retweet_count'];
        if (isset($tweet['favorite_count'])) $flat['favorite_count'] = $tweet['favorite_count'];
        if (isset($tweet['lang'])) $flat['lang'] = $tweet['lang'];
        
        if (isset($tweet['screen_name'])) $flat['screen_name'] = $tweet['screen_name'];
        if (isset($tweet['name'])) $flat['name'] = $tweet['name'];
        if (isset($tweet['description'])) $flat['description'] = $tweet['description'];
        if (isset($tweet['followers_count'])) $flat['followers_count'] = $tweet['followers_count'];
        if (isset($tweet['friends_count'])) $flat['friends_count'] = $tweet['friends_count'];
        
        return $flat;
    }
    
    /**
     * Save to SQLite database
     */
    private function saveToDatabase($data, $filename, $type)
    {
        $dbPath = $this->dataDir . '/twitter_data.db';
        
        try {
            $db = new SQLite3($dbPath);
            
            $this->createTables($db);
            
            if ($type === 'search_tweets' && isset($data['statuses'])) {
                foreach ($data['statuses'] as $tweet) {
                    $this->insertTweet($db, $tweet);
                }
            } elseif (is_array($data) && isset($data[0])) {
                foreach ($data as $item) {
                    if (isset($item['id_str']) || isset($item['id'])) {
                        $this->insertTweet($db, $item);
                    }
                }
            }
            
            $db->close();
            $this->log("Saved to database: $dbPath");
            
        } catch (Exception $e) {
            $this->log("Database error: " . $e->getMessage());
        }
    }
    
    /**
     * Create database tables
     */
    private function createTables($db)
    {
        $db->exec('CREATE TABLE IF NOT EXISTS tweets (
            id INTEGER PRIMARY KEY,
            id_str TEXT,
            text TEXT,
            created_at TEXT,
            user_screen_name TEXT,
            user_name TEXT,
            retweet_count INTEGER,
            favorite_count INTEGER,
            lang TEXT,
            source TEXT,
            raw_json TEXT,
            fetched_at TEXT
        )');
        
        $db->exec('CREATE TABLE IF NOT EXISTS users (
            id INTEGER PRIMARY KEY,
            id_str TEXT,
            screen_name TEXT,
            name TEXT,
            description TEXT,
            followers_count INTEGER,
            friends_count INTEGER,
            statuses_count INTEGER,
            created_at TEXT,
            verified INTEGER,
            raw_json TEXT,
            fetched_at TEXT
        )');
    }
    
    /**
     * Insert tweet into database
     */
    private function insertTweet($db, $tweet)
    {
        if (!isset($tweet['id'])) return;
        
        $stmt = $db->prepare('INSERT OR REPLACE INTO tweets 
            (id, id_str, text, created_at, user_screen_name, user_name, 
             retweet_count, favorite_count, lang, source, raw_json, fetched_at) 
            VALUES (:id, :id_str, :text, :created_at, :user_screen_name, :user_name,
                    :retweet_count, :favorite_count, :lang, :source, :raw_json, :fetched_at)');
        
        $stmt->bindValue(':id', $tweet['id'] ?? null, SQLITE3_INTEGER);
        $stmt->bindValue(':id_str', $tweet['id_str'] ?? '', SQLITE3_TEXT);
        $stmt->bindValue(':text', $tweet['full_text'] ?? $tweet['text'] ?? '', SQLITE3_TEXT);
        $stmt->bindValue(':created_at', $tweet['created_at'] ?? '', SQLITE3_TEXT);
        $stmt->bindValue(':user_screen_name', $tweet['user']['screen_name'] ?? '', SQLITE3_TEXT);
        $stmt->bindValue(':user_name', $tweet['user']['name'] ?? '', SQLITE3_TEXT);
        $stmt->bindValue(':retweet_count', $tweet['retweet_count'] ?? 0, SQLITE3_INTEGER);
        $stmt->bindValue(':favorite_count', $tweet['favorite_count'] ?? 0, SQLITE3_INTEGER);
        $stmt->bindValue(':lang', $tweet['lang'] ?? '', SQLITE3_TEXT);
        $stmt->bindValue(':source', $tweet['source'] ?? '', SQLITE3_TEXT);
        $stmt->bindValue(':raw_json', json_encode($tweet), SQLITE3_TEXT);
        $stmt->bindValue(':fetched_at', date('Y-m-d H:i:s'), SQLITE3_TEXT);
        
        $stmt->execute();
    }
    
    /**
     * Export database to CSV
     */
    public function exportDatabaseToCSV()
    {
        $dbPath = $this->dataDir . '/twitter_data.db';
        
        if (!file_exists($dbPath)) {
            $this->log("Database not found");
            return;
        }
        
        $db = new SQLite3($dbPath);
        
        $tweetsFile = fopen($this->dataDir . '/all_tweets_export.csv', 'w');
        $result = $db->query('SELECT * FROM tweets');
        
        $firstRow = true;
        while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
            if ($firstRow) {
                fputcsv($tweetsFile, array_keys($row));
                $firstRow = false;
            }
            fputcsv($tweetsFile, $row);
        }
        fclose($tweetsFile);
        
        $db->close();
        $this->log("Exported database to CSV");
    }
    
    /**
     * Get statistics from database
     */
    public function getStatistics()
    {
        $dbPath = $this->dataDir . '/twitter_data.db';
        
        if (!file_exists($dbPath)) {
            $this->log("Database not found");
            return;
        }
        
        $db = new SQLite3($dbPath);
        
        $result = $db->querySingle('SELECT COUNT(*) FROM tweets');
        $this->log("Total tweets in database: $result");
        
        $result = $db->querySingle('SELECT COUNT(DISTINCT user_screen_name) FROM tweets');
        $this->log("Unique users in database: $result");
        
        $db->close();
    }
}
