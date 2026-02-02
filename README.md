# X (Twitter) API Data Fetcher

A comprehensive PHP application for fetching, analyzing, and storing data from X (Twitter) API endpoints.

## 🚀 Quick Links

- **[Quick Start Guide](QUICKSTART.md)** - Get started in 5 minutes
- **[Full Documentation](README_X_DATA_FETCHER.md)** - Complete usage guide
- **[API Inventory](X_API_INVENTORY.md)** - All available APIs
- **[Configuration Example](config.example.php)** - Setup your credentials

## 📋 Overview

This project provides a complete solution for fetching data from X/Twitter APIs with support for:

- ✅ 12+ API endpoints (Search, Timelines, Users, Followers, Trends, etc.)
- ✅ Multiple data formats (JSON, CSV, SQLite)
- ✅ Command-line interface (CLI)
- ✅ Beautiful web interface
- ✅ Automatic logging and tracking
- ✅ Database storage and querying
- ✅ Rate limit awareness

## 🎯 Key Features

### Multiple Interfaces
- **CLI** - Command-line tool for automation and scripting
- **Web** - User-friendly web interface for interactive use
- **Library** - Use as a PHP class in your own projects

### Data Collection
Fetch data from these endpoints:
1. Search Tweets
2. User Timeline
3. Home Timeline
4. Mentions Timeline
5. User Information
6. Followers List
7. Friends/Following List
8. Favorites/Likes
9. Trending Topics
10. And more...

### Data Storage
All fetched data is automatically saved in:
- **JSON files** - Complete API responses
- **CSV files** - Spreadsheet-ready format
- **SQLite database** - Queryable with SQL

## 📦 Files Included

### Core Application
- `XDataFetcherApp.php` - Main application class with all API methods
- `TwitterAPIExchange.php` - Twitter API wrapper library

### User Interfaces
- `fetch_x_data.php` - Command-line interface (CLI)
- `fetch_x_data_web.php` - Web-based interface

### Documentation
- `README.md` - This file
- `README_X_DATA_FETCHER.md` - Comprehensive documentation
- `QUICKSTART.md` - Quick start guide
- `X_API_INVENTORY.md` - Complete API inventory

### Configuration & Examples
- `config.example.php` - Configuration template
- `example_usage.php` - Usage examples
- `composer.json` - Composer package configuration

### Original Files
- `twitterwebconnect.php` - Original search connector
- `html/twitterwebconnect.html` - Tableau Web Data Connector
- `js/twitterwebconnect.js` - Tableau WDC JavaScript

## 🚀 Getting Started

### 1. Prerequisites

```bash
# Check PHP installation
php --version

# Verify required extensions
php -m | grep curl
php -m | grep sqlite3
```

### 2. Configure API Credentials

```bash
# Copy example config
cp config.example.php config.php

# Edit with your credentials
nano config.php
```

Get your credentials at: https://developer.twitter.com/

### 3. Run Your First Fetch

```bash
# Search for tweets
php fetch_x_data.php search "artificial intelligence"

# Get user information
php fetch_x_data.php user-info github

# Fetch all data for a user
php fetch_x_data.php fetch-all openai
```

### 4. Use the Web Interface

```bash
# Start PHP server
php -S localhost:8000

# Open in browser
open http://localhost:8000/fetch_x_data_web.php
```

## 💻 Usage Examples

### Command Line

```bash
# Search tweets
php fetch_x_data.php search "#AI" 100

# Get user timeline
php fetch_x_data.php user-timeline elonmusk 50

# Get followers
php fetch_x_data.php followers twitter 200

# Get trending topics
php fetch_x_data.php trends 1  # Worldwide

# Export all data
php fetch_x_data.php export-csv

# View statistics
php fetch_x_data.php stats

# Show help
php fetch_x_data.php help
```

### As a Library

```php
<?php
require_once('XDataFetcherApp.php');

$settings = require('config.php');
$app = new XDataFetcherApp($settings);

// Search tweets
$tweets = $app->fetchSearchTweets("machine learning", 100);

// Get user info
$user = $app->fetchUserInfo("openai");

// Export database
$app->exportDatabaseToCSV();
?>
```

### Web Interface

1. Navigate to `fetch_x_data_web.php` in your browser
2. Fill in the form for your desired API endpoint
3. Click the button to fetch data
4. Download the generated files from the list

## 📊 Data Output

All fetched data is stored in the `data/` directory:

```
data/
├── twitter_data.db                    # SQLite database
├── fetch_log.txt                      # Activity log
├── search_tweets_*.json               # JSON format
├── search_tweets_*.csv                # CSV format
├── user_timeline_*.json
├── user_info_*.json
├── followers_list_*.json
├── trends_*.json
└── all_tweets_export.csv              # Full export
```

## 🔍 Query Your Data

### Using SQLite

```bash
sqlite3 data/twitter_data.db

# Count tweets
SELECT COUNT(*) FROM tweets;

# Top users by tweet count
SELECT user_screen_name, COUNT(*) as count 
FROM tweets 
GROUP BY user_screen_name 
ORDER BY count DESC 
LIMIT 10;

# Search tweets
SELECT text, user_screen_name 
FROM tweets 
WHERE text LIKE '%AI%';
```

### Using CSV

Open any `.csv` file in:
- Microsoft Excel
- Google Sheets
- LibreOffice Calc
- Python (pandas)
- R

## 📚 Documentation

| Document | Description |
|----------|-------------|
| [QUICKSTART.md](QUICKSTART.md) | Get started quickly |
| [README_X_DATA_FETCHER.md](README_X_DATA_FETCHER.md) | Full documentation |
| [X_API_INVENTORY.md](X_API_INVENTORY.md) | API reference |

## 🎨 Available APIs

The application supports these X/Twitter API endpoints:

1. **Search Tweets** - Find tweets by keyword
2. **User Timeline** - Get user's tweets
3. **Home Timeline** - Your home feed
4. **Mentions** - Tweets mentioning you
5. **User Info** - Profile details
6. **Followers** - User's followers list
7. **Friends** - Following list
8. **Favorites** - Liked tweets
9. **Trends** - Trending topics by location
10. **Lists** - Twitter list content
11. **Retweets** - Retweet information
12. **User Lookup** - Batch user info

See [X_API_INVENTORY.md](X_API_INVENTORY.md) for complete details.

## ⚙️ Requirements

- PHP 7.0 or higher
- PHP cURL extension
- PHP SQLite3 extension
- X/Twitter API credentials (OAuth 1.0a)

## 🔒 Security

- Never commit `config.php` with real credentials
- Use `.gitignore` to exclude sensitive files
- Keep your API keys secure
- Don't share your `data/` directory publicly
- Respect Twitter's Terms of Service and rate limits

## 📈 Rate Limits

Be aware of Twitter API rate limits:

| Endpoint | Limit | Window |
|----------|-------|--------|
| Search | 180 requests | 15 min |
| User Timeline | 900 requests | 15 min |
| Followers | 15 requests | 15 min |
| User Info | 900 requests | 15 min |

## 🛠️ Troubleshooting

### Common Issues

**"cURL extension not found"**
```bash
sudo apt-get install php-curl
```

**"SQLite3 extension not found"**
```bash
sudo apt-get install php-sqlite3
```

**"Permission denied on data directory"**
```bash
mkdir -p data && chmod 755 data
```

**"API Authentication Error"**
- Verify credentials in `config.php`
- Check app permissions on Twitter Developer Portal
- Ensure tokens haven't expired

## 📝 Use Cases

- **Social Media Analytics** - Analyze trends and engagement
- **Brand Monitoring** - Track mentions and sentiment
- **Research** - Collect data for academic studies
- **Competitive Analysis** - Monitor competitor activity
- **Influencer Discovery** - Find key users in your niche
- **Trend Analysis** - Track trending topics over time
- **Data Journalism** - Gather data for stories
- **Customer Service** - Track customer mentions

## 🔄 Workflow Integration

### Cron Jobs
Schedule automatic data collection:
```bash
# Crontab example - fetch every hour
0 * * * * cd /path/to/project && php fetch_x_data.php search "#myhashtag"
```

### Data Pipeline
1. Fetch data with this tool
2. Export to CSV
3. Import to data warehouse
4. Visualize in Tableau/PowerBI
5. Generate insights

## 🌟 Features

- ✅ Easy to use CLI and Web interfaces
- ✅ Multiple data export formats
- ✅ Automatic logging
- ✅ Error handling
- ✅ Rate limit awareness
- ✅ Pagination support
- ✅ Comprehensive documentation
- ✅ Example scripts included
- ✅ SQLite database for querying
- ✅ CSV exports for spreadsheets

## 📄 License

This project uses the existing TwitterAPIExchange library which is under GNU Public License.

## 🤝 Contributing

Contributions are welcome! Areas for improvement:
- Support for Twitter API v2
- Additional API endpoints
- Data visualization features
- Enhanced error handling
- More export formats
- Scheduling features

## 📞 Support

- Twitter Developer Docs: https://developer.twitter.com/
- PHP Documentation: https://www.php.net/
- SQLite Documentation: https://www.sqlite.org/

## 🎓 Learn More

- [Twitter API v1.1 Reference](https://developer.twitter.com/en/docs/api-reference-index)
- [OAuth 1.0a Documentation](https://developer.twitter.com/en/docs/authentication/oauth-1-0a)
- [Search Operators Guide](https://developer.twitter.com/en/docs/tweets/search/guides/standard-operators)

## 🚦 Project Status

✅ **Complete** - All major features implemented
- 12+ API endpoints supported
- CLI and Web interfaces working
- Multiple data formats
- Full documentation

## 🔮 Future Enhancements

- [ ] Twitter API v2 support
- [ ] Real-time streaming
- [ ] Data visualization dashboard
- [ ] Sentiment analysis
- [ ] Advanced filtering
- [ ] Multi-user support
- [ ] REST API server
- [ ] Docker container

---

**Ready to start?** Check out the [Quick Start Guide](QUICKSTART.md) or run:

```bash
php fetch_x_data.php help
```

Happy data fetching! 🐦📊
