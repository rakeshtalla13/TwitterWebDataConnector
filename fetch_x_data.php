#!/usr/bin/env php
<?php
/**
 * X (Twitter) Data Fetcher - Command Line Interface
 * 
 * Usage: php fetch_x_data.php [command] [options]
 * 
 * Commands:
 *   search <query>              - Search for tweets
 *   user-timeline <username>    - Get user's timeline
 *   home-timeline               - Get home timeline
 *   mentions                    - Get mentions timeline
 *   user-info <username>        - Get user information
 *   followers <username>        - Get followers list
 *   friends <username>          - Get friends list
 *   favorites <username>        - Get favorites list
 *   trends [woeid]              - Get trending topics
 *   export-csv                  - Export database to CSV
 *   stats                       - Show statistics
 *   fetch-all <username>        - Fetch all data for a user
 *   help                        - Show this help
 * 
 * Examples:
 *   php fetch_x_data.php search "artificial intelligence"
 *   php fetch_x_data.php user-timeline elonmusk
 *   php fetch_x_data.php fetch-all openai
 */

require_once('XDataFetcherApp.php');

$settings = array(
    "oauth_access_token" => "2893911603-hsA4epq68AaVTPca8Sfcexanbm0nmOJKoiXKnNv",
    "oauth_access_token_secret" => "LpOC6ybRmzKeADIiIfuEJN38sSxsu7EnsggrVhLXQejaC",
    "consumer_key" => "bWpHemFYCVNPH9pl4BUgEUklN",
    "consumer_secret" => "kNdppRwWCM8XMFm4LWYUqLJoxt8SZBDH9Xg8VVuJANV0xzb12V"
);

$app = new XDataFetcherApp($settings);

function showHelp()
{
    echo "\n";
    echo "=== X (Twitter) Data Fetcher - CLI ===\n";
    echo "\n";
    echo "Usage: php fetch_x_data.php [command] [options]\n";
    echo "\n";
    echo "Commands:\n";
    echo "  search <query>              - Search for tweets\n";
    echo "  user-timeline <username>    - Get user's timeline\n";
    echo "  home-timeline               - Get home timeline\n";
    echo "  mentions                    - Get mentions timeline\n";
    echo "  user-info <username>        - Get user information\n";
    echo "  followers <username>        - Get followers list\n";
    echo "  friends <username>          - Get friends list\n";
    echo "  favorites <username>        - Get favorites list\n";
    echo "  trends [woeid]              - Get trending topics (default: worldwide)\n";
    echo "  export-csv                  - Export database to CSV\n";
    echo "  stats                       - Show statistics\n";
    echo "  fetch-all <username>        - Fetch all data for a user\n";
    echo "  help                        - Show this help\n";
    echo "\n";
    echo "Examples:\n";
    echo "  php fetch_x_data.php search \"artificial intelligence\"\n";
    echo "  php fetch_x_data.php user-timeline elonmusk\n";
    echo "  php fetch_x_data.php fetch-all openai\n";
    echo "\n";
    echo "Popular WOEIDs for trends:\n";
    echo "  1        - Worldwide\n";
    echo "  2459115  - New York\n";
    echo "  2487956  - San Francisco\n";
    echo "  2471217  - Los Angeles\n";
    echo "  2487889  - San Diego\n";
    echo "  44418    - London\n";
    echo "  23424977 - United States\n";
    echo "\n";
}

if ($argc < 2) {
    showHelp();
    exit(0);
}

$command = $argv[1];

echo "\n=== X Data Fetcher Started ===\n\n";

switch ($command) {
    case 'search':
        if ($argc < 3) {
            echo "Error: Please provide a search query\n";
            echo "Usage: php fetch_x_data.php search <query>\n";
            exit(1);
        }
        $query = $argv[2];
        $count = isset($argv[3]) ? (int)$argv[3] : 100;
        echo "Searching for: $query\n";
        $app->fetchSearchTweets($query, $count);
        break;
        
    case 'user-timeline':
        if ($argc < 3) {
            echo "Error: Please provide a username\n";
            echo "Usage: php fetch_x_data.php user-timeline <username>\n";
            exit(1);
        }
        $username = $argv[2];
        $count = isset($argv[3]) ? (int)$argv[3] : 100;
        echo "Fetching timeline for: $username\n";
        $app->fetchUserTimeline($username, $count);
        break;
        
    case 'home-timeline':
        $count = isset($argv[2]) ? (int)$argv[2] : 100;
        echo "Fetching home timeline\n";
        $app->fetchHomeTimeline($count);
        break;
        
    case 'mentions':
        $count = isset($argv[2]) ? (int)$argv[2] : 100;
        echo "Fetching mentions timeline\n";
        $app->fetchMentionsTimeline($count);
        break;
        
    case 'user-info':
        if ($argc < 3) {
            echo "Error: Please provide a username\n";
            echo "Usage: php fetch_x_data.php user-info <username>\n";
            exit(1);
        }
        $username = $argv[2];
        echo "Fetching user info for: $username\n";
        $app->fetchUserInfo($username);
        break;
        
    case 'followers':
        if ($argc < 3) {
            echo "Error: Please provide a username\n";
            echo "Usage: php fetch_x_data.php followers <username>\n";
            exit(1);
        }
        $username = $argv[2];
        $count = isset($argv[3]) ? (int)$argv[3] : 200;
        echo "Fetching followers for: $username\n";
        $app->fetchFollowersList($username, $count);
        break;
        
    case 'friends':
        if ($argc < 3) {
            echo "Error: Please provide a username\n";
            echo "Usage: php fetch_x_data.php friends <username>\n";
            exit(1);
        }
        $username = $argv[2];
        $count = isset($argv[3]) ? (int)$argv[3] : 200;
        echo "Fetching friends for: $username\n";
        $app->fetchFriendsList($username, $count);
        break;
        
    case 'favorites':
        if ($argc < 3) {
            echo "Error: Please provide a username\n";
            echo "Usage: php fetch_x_data.php favorites <username>\n";
            exit(1);
        }
        $username = $argv[2];
        $count = isset($argv[3]) ? (int)$argv[3] : 200;
        echo "Fetching favorites for: $username\n";
        $app->fetchFavoritesList($username, $count);
        break;
        
    case 'trends':
        $woeid = isset($argv[2]) ? (int)$argv[2] : 1;
        echo "Fetching trends for WOEID: $woeid\n";
        $app->fetchTrends($woeid);
        break;
        
    case 'export-csv':
        echo "Exporting database to CSV\n";
        $app->exportDatabaseToCSV();
        break;
        
    case 'stats':
        echo "Fetching statistics\n";
        $app->getStatistics();
        break;
        
    case 'fetch-all':
        if ($argc < 3) {
            echo "Error: Please provide a username\n";
            echo "Usage: php fetch_x_data.php fetch-all <username>\n";
            exit(1);
        }
        $username = $argv[2];
        echo "Fetching all data for: $username\n\n";
        
        echo "1. User Info...\n";
        $app->fetchUserInfo($username);
        
        echo "\n2. User Timeline...\n";
        $app->fetchUserTimeline($username);
        
        echo "\n3. Favorites...\n";
        $app->fetchFavoritesList($username);
        
        echo "\n4. Followers...\n";
        $app->fetchFollowersList($username);
        
        echo "\n5. Friends...\n";
        $app->fetchFriendsList($username);
        
        echo "\nAll data fetched successfully!\n";
        break;
        
    case 'help':
        showHelp();
        break;
        
    default:
        echo "Error: Unknown command '$command'\n";
        echo "Use 'php fetch_x_data.php help' for usage information\n";
        exit(1);
}

echo "\n=== X Data Fetcher Completed ===\n\n";
