# X (Twitter) API Inventory

This document provides a complete inventory of all X/Twitter API endpoints found in the codebase and implemented in the data fetcher application.

## APIs Found in Original Codebase

### 1. Search API
**File:** `twitterwebconnect.php`, `js/twitterwebconnect.js`

**Endpoint:** `GET search/tweets.json`

**Description:** Search for tweets using keywords, hashtags, or mentions

**Parameters:**
- `q` - Search query
- `count` - Number of results (max 100)
- `result_type` - Type of results (recent, popular, mixed)
- `max_id` - Returns results with ID less than this
- `include_entities` - Include entities in response
- `tweet_mode` - extended for full text

**Usage in Original Code:**
```javascript
var url = '../twitterwebconnect.php' + next_results;
```

**Data Collected:**
- Tweet ID and text
- User information
- Engagement metrics (favorites, retweets)
- Hashtags
- URLs
- Timestamps

## APIs Implemented in New Application

### 2. User Timeline API
**Endpoint:** `GET statuses/user_timeline.json`

**Description:** Get tweets from a specific user's timeline

**Parameters:**
- `screen_name` - Username
- `count` - Number of tweets (max 200)
- `tweet_mode` - extended for full text

### 3. Home Timeline API
**Endpoint:** `GET statuses/home_timeline.json`

**Description:** Get tweets from authenticated user's home timeline

**Parameters:**
- `count` - Number of tweets (max 200)
- `tweet_mode` - extended for full text

### 4. Mentions Timeline API
**Endpoint:** `GET statuses/mentions_timeline.json`

**Description:** Get tweets mentioning the authenticated user

**Parameters:**
- `count` - Number of tweets (max 200)
- `tweet_mode` - extended for full text

### 5. Retweets of Me API
**Endpoint:** `GET statuses/retweets_of_me.json`

**Description:** Get most recent tweets authored by the authenticated user that have been retweeted

**Parameters:**
- `count` - Number of tweets (max 100)
- `tweet_mode` - extended for full text

### 6. User Show API
**Endpoint:** `GET users/show.json`

**Description:** Get detailed information about a specific user

**Parameters:**
- `screen_name` - Username
- `user_id` - User ID (alternative to screen_name)

**Data Returned:**
- User profile information
- Follower/following counts
- Tweet counts
- Verification status
- Profile images
- Bio/description

### 7. User Lookup API
**Endpoint:** `GET users/lookup.json`

**Description:** Look up multiple users at once

**Parameters:**
- `screen_name` - Comma-separated usernames (up to 100)
- `user_id` - Comma-separated user IDs (up to 100)

### 8. Followers List API
**Endpoint:** `GET followers/list.json`

**Description:** Get list of users following a specific user

**Parameters:**
- `screen_name` - Username
- `count` - Number of results (max 200)
- `cursor` - For pagination

### 9. Friends List API
**Endpoint:** `GET friends/list.json`

**Description:** Get list of users that a specific user is following

**Parameters:**
- `screen_name` - Username
- `count` - Number of results (max 200)
- `cursor` - For pagination

### 10. Favorites List API
**Endpoint:** `GET favorites/list.json`

**Description:** Get tweets favorited/liked by a user

**Parameters:**
- `screen_name` - Username
- `count` - Number of tweets (max 200)
- `tweet_mode` - extended for full text

### 11. Lists Statuses API
**Endpoint:** `GET lists/statuses.json`

**Description:** Get tweets from a Twitter list

**Parameters:**
- `list_id` - List ID
- `slug` - List slug
- `owner_screen_name` - List owner's username
- `count` - Number of tweets (max 200)
- `tweet_mode` - extended for full text

### 12. Trends Place API
**Endpoint:** `GET trends/place.json`

**Description:** Get trending topics for a specific location

**Parameters:**
- `id` - Where On Earth ID (WOEID)

**Popular WOEIDs:**
- 1 - Worldwide
- 23424977 - United States
- 2459115 - New York
- 2487956 - San Francisco
- 44418 - London

## Additional APIs Available (Not Yet Implemented)

### Potential Future Additions

1. **POST statuses/update.json** - Post tweets
2. **POST statuses/destroy/:id.json** - Delete tweets
3. **POST statuses/retweet/:id.json** - Retweet
4. **POST favorites/create.json** - Like a tweet
5. **POST favorites/destroy.json** - Unlike a tweet
6. **GET statuses/show/:id.json** - Get single tweet
7. **GET statuses/retweets/:id.json** - Get retweets of a tweet
8. **GET followers/ids.json** - Get follower IDs only
9. **GET friends/ids.json** - Get friend IDs only
10. **POST friendships/create.json** - Follow user
11. **POST friendships/destroy.json** - Unfollow user
12. **GET direct_messages/events/list.json** - Get DMs
13. **GET account/verify_credentials.json** - Verify auth
14. **POST account/update_profile.json** - Update profile
15. **GET lists/list.json** - Get user's lists
16. **GET lists/members.json** - Get list members
17. **GET saved_searches/list.json** - Get saved searches
18. **GET geo/search.json** - Search locations
19. **GET help/configuration.json** - Get Twitter config
20. **GET application/rate_limit_status.json** - Check rate limits

## API Rate Limits (Twitter API v1.1)

| Endpoint | Rate Limit | Window |
|----------|------------|--------|
| search/tweets | 180 requests | 15 minutes |
| statuses/user_timeline | 900 requests | 15 minutes |
| statuses/home_timeline | 15 requests | 15 minutes |
| statuses/mentions_timeline | 75 requests | 15 minutes |
| users/show | 900 requests | 15 minutes |
| users/lookup | 900 requests | 15 minutes |
| followers/list | 15 requests | 15 minutes |
| friends/list | 15 requests | 15 minutes |
| favorites/list | 75 requests | 15 minutes |
| trends/place | 75 requests | 15 minutes |

## Data Schema Collected

### Tweet Object Fields
- id, id_str
- full_text / text
- created_at
- source
- user (nested object)
- entities (hashtags, urls, mentions)
- retweet_count
- favorite_count
- lang
- coordinates, geo
- in_reply_to_*

### User Object Fields
- id, id_str
- screen_name
- name
- description
- followers_count
- friends_count
- statuses_count
- created_at
- verified
- profile_image_url
- profile_banner_url
- location
- url

## Implementation Files

| File | Purpose |
|------|---------|
| `TwitterAPIExchange.php` | Core API wrapper library |
| `XDataFetcherApp.php` | Main application class |
| `fetch_x_data.php` | CLI interface |
| `fetch_x_data_web.php` | Web interface |
| `twitterwebconnect.php` | Original search connector |
| `js/twitterwebconnect.js` | Tableau connector |

## Data Storage Formats

1. **JSON** - Complete API responses
2. **CSV** - Flattened data for spreadsheets
3. **SQLite** - Queryable relational database

## Authentication

All APIs use OAuth 1.0a authentication with the following credentials:
- Consumer Key
- Consumer Secret
- Access Token
- Access Token Secret

## API Documentation References

- Twitter API v1.1 Docs: https://developer.twitter.com/en/docs/api-reference-index
- OAuth 1.0a: https://developer.twitter.com/en/docs/authentication/oauth-1-0a
- Rate Limiting: https://developer.twitter.com/en/docs/rate-limits
- Search Operators: https://developer.twitter.com/en/docs/tweets/search/guides/standard-operators

## Notes

- The original codebase uses Twitter API v1.1
- Twitter has since released API v2 with different endpoints
- Some v1.1 endpoints may be deprecated or have limitations
- Rate limits apply per authentication credential
- Extended tweet mode is recommended for full text content
- Pagination is available via cursor or max_id parameters

## Migration to Twitter API v2

If migrating to API v2, the equivalent endpoints would be:
- Search: `GET /2/tweets/search/recent`
- User Timeline: `GET /2/users/:id/tweets`
- User Info: `GET /2/users/by/username/:username`
- Followers: `GET /2/users/:id/followers`
- Following: `GET /2/users/:id/following`
- Likes: `GET /2/users/:id/liked_tweets`

## Summary

**Total APIs Found in Original Code:** 1 (Search API)

**Total APIs Implemented in New App:** 12

**Available for Future Implementation:** 20+

**Supported Data Formats:** 3 (JSON, CSV, SQLite)

**Interfaces Available:** 2 (CLI, Web)
