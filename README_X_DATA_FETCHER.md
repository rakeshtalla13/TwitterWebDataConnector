# X (Twitter) Data Fetcher Application

A comprehensive PHP application for fetching data from X/Twitter API endpoints and saving them in multiple formats (JSON, CSV, SQLite).

## Features

- ✅ Fetch data from 12+ X/Twitter API endpoints
- ✅ Save data in JSON, CSV, and SQLite formats
- ✅ Command-line interface (CLI)
- ✅ Web-based user interface
- ✅ Automatic data logging and tracking
- ✅ Export database to CSV
- ✅ Statistics and analytics

## Available API Endpoints

This application supports the following X/Twitter API v1.1 endpoints:

1. **Search Tweets** - `GET search/tweets.json`
   - Search for tweets by keyword, hashtag, or user
   - Up to 100 tweets per request

2. **User Timeline** - `GET statuses/user_timeline.json`
   - Get tweets from a specific user's timeline
   - Up to 100 tweets per request

3. **Home Timeline** - `GET statuses/home_timeline.json`
   - Get tweets from your home timeline
   - Up to 100 tweets per request

4. **Mentions Timeline** - `GET statuses/mentions_timeline.json`
   - Get tweets mentioning the authenticated user
   - Up to 100 tweets per request

5. **Retweets of Me** - `GET statuses/retweets_of_me.json`
   - Get retweets of the authenticated user's tweets
   - Up to 100 tweets per request

6. **User Information** - `GET users/show.json`
   - Get detailed user profile information
   - Single user per request

7. **User Lookup** - `GET users/lookup.json`
   - Look up multiple users by ID or screen name
   - Up to 100 users per request

8. **Followers List** - `GET followers/list.json`
   - Get a user's followers
   - Up to 200 followers per request

9. **Friends List** - `GET friends/list.json`
   - Get users that a user is following
   - Up to 200 friends per request

10. **Favorites List** - `GET favorites/list.json`
    - Get a user's favorite/liked tweets
    - Up to 200 tweets per request

11. **Lists Statuses** - `GET lists/statuses.json`
    - Get tweets from a specific list
    - Up to 100 tweets per request

12. **Trends Place** - `GET trends/place.json`
    - Get trending topics by location
    - Worldwide or specific WOEID

## Installation

1. Ensure PHP is installed (PHP 7.0 or higher recommended)
2. Ensure PHP has cURL and SQLite3 extensions enabled
3. Clone or download this repository
4. Update API credentials in the configuration files

### Check PHP Extensions

```bash
php -m | grep curl
php -m | grep sqlite3
```

## Configuration

Update your X/Twitter API credentials in the following files:

- `fetch_x_data.php` - CLI script
- `fetch_x_data_web.php` - Web interface
- `XDataFetcherApp.php` - Main application class

```php
$settings = array(
    "oauth_access_token" => "YOUR_ACCESS_TOKEN",
    "oauth_access_token_secret" => "YOUR_ACCESS_TOKEN_SECRET",
    "consumer_key" => "YOUR_CONSUMER_KEY",
    "consumer_secret" => "YOUR_CONSUMER_SECRET"
);
```

## Usage

### Command-Line Interface (CLI)

Make the script executable:

```bash
chmod +x fetch_x_data.php
```

#### Basic Commands

**Search for tweets:**
```bash
php fetch_x_data.php search "artificial intelligence"
php fetch_x_data.php search "#AI" 100
```

**Get user timeline:**
```bash
php fetch_x_data.php user-timeline elonmusk
php fetch_x_data.php user-timeline openai 50
```

**Get user information:**
```bash
php fetch_x_data.php user-info github
```

**Get followers:**
```bash
php fetch_x_data.php followers twitter
php fetch_x_data.php followers openai 100
```

**Get friends/following:**
```bash
php fetch_x_data.php friends google
```

**Get favorites:**
```bash
php fetch_x_data.php favorites tableau
```

**Get trending topics:**
```bash
php fetch_x_data.php trends          # Worldwide
php fetch_x_data.php trends 2459115  # New York
php fetch_x_data.php trends 44418    # London
```

**Get home timeline:**
```bash
php fetch_x_data.php home-timeline
php fetch_x_data.php home-timeline 50
```

**Get mentions:**
```bash
php fetch_x_data.php mentions
```

**Fetch all data for a user:**
```bash
php fetch_x_data.php fetch-all openai
```

**Export database to CSV:**
```bash
php fetch_x_data.php export-csv
```

**View statistics:**
```bash
php fetch_x_data.php stats
```

**Show help:**
```bash
php fetch_x_data.php help
```

### Web Interface

1. Start a PHP development server:

```bash
php -S localhost:8000
```

2. Open your browser and navigate to:

```
http://localhost:8000/fetch_x_data_web.php
```

3. Use the web forms to fetch data from various endpoints

4. Download the generated files from the "Downloaded Files" section

## Output Formats

### JSON Format

All data is saved as JSON files in the `data/` directory:

```
data/search_tweets_artificial_intelligence_20240202_143022.json
data/user_timeline_elonmusk_20240202_143045.json
data/user_info_openai_20240202_143100.json
```

### CSV Format

Data is also saved as CSV files for easy import into spreadsheets:

```
data/search_tweets_artificial_intelligence_20240202_143022.csv
data/user_timeline_elonmusk_20240202_143045.csv
```

### SQLite Database

All fetched data is stored in a SQLite database:

```
data/twitter_data.db
```

Database schema:

**tweets table:**
- id (INTEGER PRIMARY KEY)
- id_str (TEXT)
- text (TEXT)
- created_at (TEXT)
- user_screen_name (TEXT)
- user_name (TEXT)
- retweet_count (INTEGER)
- favorite_count (INTEGER)
- lang (TEXT)
- source (TEXT)
- raw_json (TEXT)
- fetched_at (TEXT)

**users table:**
- id (INTEGER PRIMARY KEY)
- id_str (TEXT)
- screen_name (TEXT)
- name (TEXT)
- description (TEXT)
- followers_count (INTEGER)
- friends_count (INTEGER)
- statuses_count (INTEGER)
- created_at (TEXT)
- verified (INTEGER)
- raw_json (TEXT)
- fetched_at (TEXT)

## Data Directory Structure

```
data/
├── twitter_data.db                    # SQLite database
├── fetch_log.txt                      # Activity log
├── search_tweets_*.json               # Search results (JSON)
├── search_tweets_*.csv                # Search results (CSV)
├── user_timeline_*.json               # User timelines (JSON)
├── user_timeline_*.csv                # User timelines (CSV)
├── user_info_*.json                   # User information (JSON)
├── followers_list_*.json              # Followers lists (JSON)
├── friends_list_*.json                # Friends lists (JSON)
├── favorites_list_*.json              # Favorites (JSON)
├── trends_*.json                      # Trending topics (JSON)
└── all_tweets_export.csv              # Full database export
```

## Popular WOEIDs for Trends

| WOEID | Location |
|-------|----------|
| 1 | Worldwide |
| 23424977 | United States |
| 2459115 | New York |
| 2487956 | San Francisco |
| 2471217 | Los Angeles |
| 2487889 | San Diego |
| 44418 | London |
| 23424975 | United Kingdom |
| 23424856 | Japan |
| 23424848 | India |

## Logging

All API requests are logged to `data/fetch_log.txt`:

```
[2024-02-02 14:30:22] Fetching search tweets for query: artificial intelligence
[2024-02-02 14:30:25] Saved JSON: data/search_tweets_artificial_intelligence_20240202_143022.json
[2024-02-02 14:30:25] Saved CSV: data/search_tweets_artificial_intelligence_20240202_143022.csv
[2024-02-02 14:30:26] Saved to database: data/twitter_data.db
```

## Error Handling

The application handles various API errors:

- Rate limiting (429 Too Many Requests)
- Authentication errors (401 Unauthorized)
- Not found errors (404 Not Found)
- Invalid parameters (400 Bad Request)

Errors are logged to the console and log file.

## Rate Limits

Be aware of X/Twitter API rate limits:

- Search API: 180 requests per 15-minute window
- User Timeline: 900 requests per 15-minute window
- Followers/Friends: 15 requests per 15-minute window
- User Show: 900 requests per 15-minute window

## Advanced Usage

### Using the Application Class Directly

```php
<?php
require_once('XDataFetcherApp.php');

$settings = array(
    "oauth_access_token" => "YOUR_TOKEN",
    "oauth_access_token_secret" => "YOUR_SECRET",
    "consumer_key" => "YOUR_KEY",
    "consumer_secret" => "YOUR_SECRET"
);

$app = new XDataFetcherApp($settings);

// Fetch search tweets
$tweets = $app->fetchSearchTweets("machine learning", 100);

// Fetch user info
$userInfo = $app->fetchUserInfo("openai");

// Export database
$app->exportDatabaseToCSV();

// Get statistics
$app->getStatistics();
?>
```

### Querying the SQLite Database

```bash
sqlite3 data/twitter_data.db

# Get all tweets
SELECT * FROM tweets;

# Count tweets by user
SELECT user_screen_name, COUNT(*) as count 
FROM tweets 
GROUP BY user_screen_name 
ORDER BY count DESC;

# Get recent tweets
SELECT text, created_at, user_screen_name 
FROM tweets 
ORDER BY created_at DESC 
LIMIT 10;

# Search tweets by keyword
SELECT text, user_screen_name, created_at 
FROM tweets 
WHERE text LIKE '%AI%';
```

## Troubleshooting

### cURL Extension Not Found

Install PHP cURL:

```bash
# Ubuntu/Debian
sudo apt-get install php-curl

# CentOS/RHEL
sudo yum install php-curl

# macOS
brew install php
```

### SQLite3 Extension Not Found

Install PHP SQLite3:

```bash
# Ubuntu/Debian
sudo apt-get install php-sqlite3

# CentOS/RHEL
sudo yum install php-pdo

# macOS (usually included)
brew install php
```

### Permission Denied

Ensure the data directory is writable:

```bash
mkdir -p data
chmod 755 data
```

### API Authentication Errors

- Verify your API credentials are correct
- Ensure your app has the necessary permissions
- Check if your API keys are still valid

## Files Included

- `XDataFetcherApp.php` - Main application class
- `fetch_x_data.php` - Command-line interface
- `fetch_x_data_web.php` - Web interface
- `TwitterAPIExchange.php` - Twitter API wrapper (existing)
- `twitterwebconnect.php` - Original search connector (existing)
- `README_X_DATA_FETCHER.md` - This documentation

## Requirements

- PHP 7.0 or higher
- PHP cURL extension
- PHP SQLite3 extension
- X/Twitter API credentials (OAuth 1.0a)

## License

This application uses the existing TwitterAPIExchange library which is under GNU Public License.

## Support

For issues related to:
- X/Twitter API: https://developer.twitter.com/
- PHP: https://www.php.net/
- SQLite: https://www.sqlite.org/

## Notes

- Always respect X/Twitter's Terms of Service
- Be mindful of API rate limits
- Do not share your API credentials
- Store sensitive data securely
- This uses Twitter API v1.1 (older version, may have limitations)

## Future Enhancements

Potential improvements:
- Support for Twitter API v2
- Pagination for large datasets
- Real-time streaming
- Data visualization
- Sentiment analysis
- Advanced filtering
- Scheduled fetching (cron jobs)
- Multi-user support
- Data export to other formats (Excel, PDF)
