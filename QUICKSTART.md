# Quick Start Guide - X Data Fetcher

Get started with the X (Twitter) Data Fetcher in under 5 minutes!

## Prerequisites

```bash
# Check if PHP is installed
php --version

# Check required extensions
php -m | grep curl
php -m | grep sqlite3
```

If extensions are missing, install them:
```bash
# Ubuntu/Debian
sudo apt-get install php-curl php-sqlite3

# macOS (usually included with PHP)
brew install php
```

## Step 1: Configure API Credentials

Copy the example config and add your credentials:

```bash
cp config.example.php config.php
```

Edit `config.php` with your X/Twitter API credentials.

**Don't have credentials?**
1. Go to https://developer.twitter.com/
2. Create a developer account
3. Create a new app
4. Get your keys from the "Keys and tokens" section

## Step 2: Run Examples

Try the example script to test everything works:

```bash
php example_usage.php
```

This will:
- Search for tweets about AI
- Fetch a user's timeline
- Get user information
- Fetch trending topics
- Save all data to the `data/` directory

## Step 3: Use the CLI

### Search for tweets
```bash
php fetch_x_data.php search "machine learning"
```

### Get user timeline
```bash
php fetch_x_data.php user-timeline elonmusk
```

### Get all data for a user
```bash
php fetch_x_data.php fetch-all openai
```

### View help
```bash
php fetch_x_data.php help
```

## Step 4: Use the Web Interface

Start the PHP development server:

```bash
php -S localhost:8000
```

Open your browser:
```
http://localhost:8000/fetch_x_data_web.php
```

Use the beautiful web interface to:
- Search tweets
- Fetch user data
- Download files
- View all fetched data

## Step 5: Explore Your Data

### Check the data directory
```bash
ls -lh data/
```

### View JSON files
```bash
cat data/search_tweets_*.json | jq
```

### Query the SQLite database
```bash
sqlite3 data/twitter_data.db
```

```sql
-- Count total tweets
SELECT COUNT(*) FROM tweets;

-- Get recent tweets
SELECT text, user_screen_name FROM tweets LIMIT 10;

-- Find tweets by keyword
SELECT text FROM tweets WHERE text LIKE '%AI%';
```

### Open CSV files
```bash
# View in terminal
cat data/*.csv

# Or open in Excel/Google Sheets
```

## Quick Commands Reference

| Command | Description |
|---------|-------------|
| `php fetch_x_data.php search "query"` | Search tweets |
| `php fetch_x_data.php user-timeline <user>` | User's tweets |
| `php fetch_x_data.php user-info <user>` | User profile |
| `php fetch_x_data.php followers <user>` | User's followers |
| `php fetch_x_data.php friends <user>` | User's following |
| `php fetch_x_data.php favorites <user>` | User's likes |
| `php fetch_x_data.php trends` | Trending topics |
| `php fetch_x_data.php fetch-all <user>` | Everything for user |
| `php fetch_x_data.php export-csv` | Export database |
| `php fetch_x_data.php stats` | View statistics |

## Common Use Cases

### 1. Monitor Brand Mentions
```bash
php fetch_x_data.php search "your_brand_name"
```

### 2. Analyze Competitor
```bash
php fetch_x_data.php fetch-all competitor_username
```

### 3. Track Trending Topics
```bash
php fetch_x_data.php trends 1  # Worldwide
php fetch_x_data.php trends 2459115  # New York
```

### 4. Build User Database
```bash
php fetch_x_data.php followers popular_account
php fetch_x_data.php export-csv
```

### 5. Research Hashtag Campaign
```bash
php fetch_x_data.php search "#your_hashtag" 100
```

## Output Formats

All data is saved in three formats:

1. **JSON** - Full API response
   - `data/search_tweets_*.json`
   - Human-readable with formatting
   
2. **CSV** - Spreadsheet-friendly
   - `data/search_tweets_*.csv`
   - Open in Excel, Google Sheets, etc.
   
3. **SQLite** - Queryable database
   - `data/twitter_data.db`
   - Query with SQL

## Troubleshooting

### "cURL extension not found"
```bash
sudo apt-get install php-curl
```

### "SQLite3 extension not found"
```bash
sudo apt-get install php-sqlite3
```

### "Permission denied" on data directory
```bash
mkdir -p data
chmod 755 data
```

### API Authentication Error
- Verify credentials in config.php
- Check if app has proper permissions
- Ensure keys are not expired

### Rate Limit Exceeded
- Wait 15 minutes before trying again
- Reduce count parameter
- Use different API endpoints

## Next Steps

1. Read the full documentation: `README_X_DATA_FETCHER.md`
2. Customize the code in `XDataFetcherApp.php`
3. Schedule regular fetches with cron
4. Build visualizations with your data
5. Integrate with other tools

## Support

- Documentation: See README_X_DATA_FETCHER.md
- Examples: Check example_usage.php
- X/Twitter API Docs: https://developer.twitter.com/
- PHP Manual: https://www.php.net/

## Tips

- Start with small counts to test (e.g., 10 tweets)
- Use specific search queries for better results
- Check rate limits before bulk fetching
- Backup your data directory regularly
- Don't commit config.php to git (already in .gitignore)

Happy data fetching! 🐦📊
