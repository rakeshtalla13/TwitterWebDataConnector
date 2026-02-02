<?php
/**
 * X (Twitter) Data Fetcher - Example Usage
 * 
 * This file demonstrates how to use the XDataFetcherApp class
 * to fetch data from various X/Twitter API endpoints
 */

require_once('XDataFetcherApp.php');

// Load configuration
// You can use config.php if you created it, or hardcode settings here
if (file_exists('config.php')) {
    $settings = require('config.php');
} else {
    $settings = array(
        "oauth_access_token" => "2893911603-hsA4epq68AaVTPca8Sfcexanbm0nmOJKoiXKnNv",
        "oauth_access_token_secret" => "LpOC6ybRmzKeADIiIfuEJN38sSxsu7EnsggrVhLXQejaC",
        "consumer_key" => "bWpHemFYCVNPH9pl4BUgEUklN",
        "consumer_secret" => "kNdppRwWCM8XMFm4LWYUqLJoxt8SZBDH9Xg8VVuJANV0xzb12V"
    );
}

echo "=== X Data Fetcher - Example Usage ===\n\n";

// Create app instance
$app = new XDataFetcherApp($settings);

// Example 1: Search for tweets
echo "Example 1: Searching for tweets about 'artificial intelligence'\n";
echo "-----------------------------------------------------------\n";
$tweets = $app->fetchSearchTweets("artificial intelligence", 10);
if ($tweets) {
    echo "✓ Successfully fetched search results\n";
    if (isset($tweets['statuses'])) {
        echo "  Found " . count($tweets['statuses']) . " tweets\n";
    }
} else {
    echo "✗ Failed to fetch search results\n";
}
echo "\n";

// Example 2: Get user timeline
echo "Example 2: Fetching user timeline for 'twitter'\n";
echo "-----------------------------------------------------------\n";
$timeline = $app->fetchUserTimeline("twitter", 10);
if ($timeline) {
    echo "✓ Successfully fetched user timeline\n";
    echo "  Found " . count($timeline) . " tweets\n";
} else {
    echo "✗ Failed to fetch user timeline\n";
}
echo "\n";

// Example 3: Get user information
echo "Example 3: Getting user info for 'github'\n";
echo "-----------------------------------------------------------\n";
$userInfo = $app->fetchUserInfo("github");
if ($userInfo) {
    echo "✓ Successfully fetched user info\n";
    if (isset($userInfo['name'])) {
        echo "  Name: " . $userInfo['name'] . "\n";
        echo "  Screen Name: @" . $userInfo['screen_name'] . "\n";
        echo "  Followers: " . number_format($userInfo['followers_count']) . "\n";
        echo "  Following: " . number_format($userInfo['friends_count']) . "\n";
    }
} else {
    echo "✗ Failed to fetch user info\n";
}
echo "\n";

// Example 4: Get trending topics
echo "Example 4: Fetching worldwide trends\n";
echo "-----------------------------------------------------------\n";
$trends = $app->fetchTrends(1);
if ($trends) {
    echo "✓ Successfully fetched trends\n";
    if (isset($trends[0]['trends'])) {
        echo "  Found " . count($trends[0]['trends']) . " trending topics\n";
        echo "  Top 5 trends:\n";
        for ($i = 0; $i < min(5, count($trends[0]['trends'])); $i++) {
            echo "  " . ($i + 1) . ". " . $trends[0]['trends'][$i]['name'] . "\n";
        }
    }
} else {
    echo "✗ Failed to fetch trends\n";
}
echo "\n";

// Example 5: Get statistics
echo "Example 5: Database statistics\n";
echo "-----------------------------------------------------------\n";
$app->getStatistics();
echo "\n";

// Example 6: Export to CSV
echo "Example 6: Exporting database to CSV\n";
echo "-----------------------------------------------------------\n";
$app->exportDatabaseToCSV();
echo "\n";

echo "=== Examples Complete ===\n";
echo "\nCheck the 'data/' directory for generated files.\n";
echo "Files include JSON, CSV, and SQLite database formats.\n\n";

// Display list of generated files
if (is_dir('data')) {
    echo "Generated files:\n";
    $files = scandir('data');
    $count = 0;
    foreach ($files as $file) {
        if ($file !== '.' && $file !== '..' && is_file('data/' . $file)) {
            $size = filesize('data/' . $file);
            echo "  - $file (" . number_format($size / 1024, 2) . " KB)\n";
            $count++;
        }
    }
    echo "\nTotal files: $count\n";
}
