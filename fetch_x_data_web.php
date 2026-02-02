<?php
/**
 * X (Twitter) Data Fetcher - Web Interface
 * 
 * A web-based interface to fetch and download X/Twitter data
 */

require_once('XDataFetcherApp.php');

$settings = array(
    "oauth_access_token" => "2893911603-hsA4epq68AaVTPca8Sfcexanbm0nmOJKoiXKnNv",
    "oauth_access_token_secret" => "LpOC6ybRmzKeADIiIfuEJN38sSxsu7EnsggrVhLXQejaC",
    "consumer_key" => "bWpHemFYCVNPH9pl4BUgEUklN",
    "consumer_secret" => "kNdppRwWCM8XMFm4LWYUqLJoxt8SZBDH9Xg8VVuJANV0xzb12V"
);

$app = new XDataFetcherApp($settings);
$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    try {
        switch ($action) {
            case 'search':
                $query = $_POST['query'] ?? '';
                $count = (int)($_POST['count'] ?? 100);
                if ($query) {
                    $app->fetchSearchTweets($query, $count);
                    $message = "Search completed for: $query";
                } else {
                    $error = "Please enter a search query";
                }
                break;
                
            case 'user_timeline':
                $username = $_POST['username'] ?? '';
                $count = (int)($_POST['count'] ?? 100);
                if ($username) {
                    $app->fetchUserTimeline($username, $count);
                    $message = "User timeline fetched for: $username";
                } else {
                    $error = "Please enter a username";
                }
                break;
                
            case 'user_info':
                $username = $_POST['username'] ?? '';
                if ($username) {
                    $app->fetchUserInfo($username);
                    $message = "User info fetched for: $username";
                } else {
                    $error = "Please enter a username";
                }
                break;
                
            case 'followers':
                $username = $_POST['username'] ?? '';
                $count = (int)($_POST['count'] ?? 200);
                if ($username) {
                    $app->fetchFollowersList($username, $count);
                    $message = "Followers list fetched for: $username";
                } else {
                    $error = "Please enter a username";
                }
                break;
                
            case 'friends':
                $username = $_POST['username'] ?? '';
                $count = (int)($_POST['count'] ?? 200);
                if ($username) {
                    $app->fetchFriendsList($username, $count);
                    $message = "Friends list fetched for: $username";
                } else {
                    $error = "Please enter a username";
                }
                break;
                
            case 'favorites':
                $username = $_POST['username'] ?? '';
                $count = (int)($_POST['count'] ?? 200);
                if ($username) {
                    $app->fetchFavoritesList($username, $count);
                    $message = "Favorites fetched for: $username";
                } else {
                    $error = "Please enter a username";
                }
                break;
                
            case 'trends':
                $woeid = (int)($_POST['woeid'] ?? 1);
                $app->fetchTrends($woeid);
                $message = "Trends fetched for WOEID: $woeid";
                break;
                
            case 'home_timeline':
                $count = (int)($_POST['count'] ?? 100);
                $app->fetchHomeTimeline($count);
                $message = "Home timeline fetched";
                break;
                
            case 'mentions':
                $count = (int)($_POST['count'] ?? 100);
                $app->fetchMentionsTimeline($count);
                $message = "Mentions timeline fetched";
                break;
                
            case 'export_csv':
                $app->exportDatabaseToCSV();
                $message = "Database exported to CSV";
                break;
        }
    } catch (Exception $e) {
        $error = "Error: " . $e->getMessage();
    }
}

$dataFiles = [];
if (is_dir('data')) {
    $files = scandir('data');
    foreach ($files as $file) {
        if ($file !== '.' && $file !== '..' && (pathinfo($file, PATHINFO_EXTENSION) === 'json' || pathinfo($file, PATHINFO_EXTENSION) === 'csv')) {
            $dataFiles[] = [
                'name' => $file,
                'size' => filesize('data/' . $file),
                'modified' => filemtime('data/' . $file)
            ];
        }
    }
    usort($dataFiles, function($a, $b) {
        return $b['modified'] - $a['modified'];
    });
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>X (Twitter) Data Fetcher</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .header {
            text-align: center;
            color: white;
            margin-bottom: 30px;
        }
        
        .header h1 {
            font-size: 2.5em;
            margin-bottom: 10px;
        }
        
        .header p {
            font-size: 1.1em;
            opacity: 0.9;
        }
        
        .message {
            background: #4caf50;
            color: white;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        
        .error {
            background: #f44336;
            color: white;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .card {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        
        .card h2 {
            color: #667eea;
            margin-bottom: 15px;
            font-size: 1.5em;
            border-bottom: 2px solid #667eea;
            padding-bottom: 10px;
        }
        
        .card p {
            color: #666;
            margin-bottom: 15px;
            line-height: 1.5;
        }
        
        .form-group {
            margin-bottom: 15px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 5px;
            color: #333;
            font-weight: 500;
        }
        
        .form-group input,
        .form-group select {
            width: 100%;
            padding: 10px;
            border: 2px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
            transition: border-color 0.3s;
        }
        
        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: #667eea;
        }
        
        button {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            width: 100%;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        
        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        
        button:active {
            transform: translateY(0);
        }
        
        .files-section {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        
        .files-section h2 {
            color: #667eea;
            margin-bottom: 20px;
            font-size: 1.8em;
            border-bottom: 2px solid #667eea;
            padding-bottom: 10px;
        }
        
        .file-list {
            list-style: none;
        }
        
        .file-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px;
            border-bottom: 1px solid #eee;
            transition: background 0.2s;
        }
        
        .file-item:hover {
            background: #f5f5f5;
        }
        
        .file-info {
            flex: 1;
        }
        
        .file-name {
            font-weight: 600;
            color: #333;
            margin-bottom: 5px;
        }
        
        .file-meta {
            font-size: 12px;
            color: #999;
        }
        
        .file-download {
            padding: 8px 16px;
            background: #667eea;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-size: 14px;
            transition: background 0.2s;
        }
        
        .file-download:hover {
            background: #5568d3;
        }
        
        .api-docs {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            margin-top: 30px;
        }
        
        .api-docs h2 {
            color: #667eea;
            margin-bottom: 20px;
            font-size: 1.8em;
        }
        
        .api-list {
            list-style: none;
        }
        
        .api-item {
            padding: 10px;
            margin-bottom: 5px;
            background: #f5f5f5;
            border-radius: 6px;
            font-family: monospace;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🐦 X (Twitter) Data Fetcher</h1>
            <p>Fetch and save data from X/Twitter API in multiple formats</p>
        </div>
        
        <?php if ($message): ?>
            <div class="message">✓ <?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="error">✗ <?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <div class="grid">
            <div class="card">
                <h2>Search Tweets</h2>
                <p>Search for tweets by keyword or hashtag</p>
                <form method="post">
                    <input type="hidden" name="action" value="search">
                    <div class="form-group">
                        <label>Search Query</label>
                        <input type="text" name="query" placeholder="e.g. #AI or @username" required>
                    </div>
                    <div class="form-group">
                        <label>Count (max 100)</label>
                        <input type="number" name="count" value="100" min="1" max="100">
                    </div>
                    <button type="submit">Search</button>
                </form>
            </div>
            
            <div class="card">
                <h2>User Timeline</h2>
                <p>Fetch tweets from a specific user</p>
                <form method="post">
                    <input type="hidden" name="action" value="user_timeline">
                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" name="username" placeholder="e.g. elonmusk" required>
                    </div>
                    <div class="form-group">
                        <label>Count (max 100)</label>
                        <input type="number" name="count" value="100" min="1" max="100">
                    </div>
                    <button type="submit">Fetch Timeline</button>
                </form>
            </div>
            
            <div class="card">
                <h2>User Information</h2>
                <p>Get detailed user profile data</p>
                <form method="post">
                    <input type="hidden" name="action" value="user_info">
                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" name="username" placeholder="e.g. openai" required>
                    </div>
                    <button type="submit">Get User Info</button>
                </form>
            </div>
            
            <div class="card">
                <h2>Followers List</h2>
                <p>Get list of user's followers</p>
                <form method="post">
                    <input type="hidden" name="action" value="followers">
                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" name="username" placeholder="e.g. twitter" required>
                    </div>
                    <div class="form-group">
                        <label>Count (max 200)</label>
                        <input type="number" name="count" value="200" min="1" max="200">
                    </div>
                    <button type="submit">Get Followers</button>
                </form>
            </div>
            
            <div class="card">
                <h2>Friends List</h2>
                <p>Get list of user's following</p>
                <form method="post">
                    <input type="hidden" name="action" value="friends">
                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" name="username" placeholder="e.g. github" required>
                    </div>
                    <div class="form-group">
                        <label>Count (max 200)</label>
                        <input type="number" name="count" value="200" min="1" max="200">
                    </div>
                    <button type="submit">Get Friends</button>
                </form>
            </div>
            
            <div class="card">
                <h2>Favorites/Likes</h2>
                <p>Get user's favorite tweets</p>
                <form method="post">
                    <input type="hidden" name="action" value="favorites">
                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" name="username" placeholder="e.g. google" required>
                    </div>
                    <div class="form-group">
                        <label>Count (max 200)</label>
                        <input type="number" name="count" value="200" min="1" max="200">
                    </div>
                    <button type="submit">Get Favorites</button>
                </form>
            </div>
            
            <div class="card">
                <h2>Trending Topics</h2>
                <p>Get trending topics by location</p>
                <form method="post">
                    <input type="hidden" name="action" value="trends">
                    <div class="form-group">
                        <label>Location WOEID</label>
                        <select name="woeid">
                            <option value="1">Worldwide</option>
                            <option value="23424977">United States</option>
                            <option value="2459115">New York</option>
                            <option value="2487956">San Francisco</option>
                            <option value="2471217">Los Angeles</option>
                            <option value="44418">London</option>
                            <option value="23424975">United Kingdom</option>
                        </select>
                    </div>
                    <button type="submit">Get Trends</button>
                </form>
            </div>
            
            <div class="card">
                <h2>Home Timeline</h2>
                <p>Get your home timeline tweets</p>
                <form method="post">
                    <input type="hidden" name="action" value="home_timeline">
                    <div class="form-group">
                        <label>Count (max 100)</label>
                        <input type="number" name="count" value="100" min="1" max="100">
                    </div>
                    <button type="submit">Fetch Home Timeline</button>
                </form>
            </div>
            
            <div class="card">
                <h2>Mentions Timeline</h2>
                <p>Get tweets mentioning you</p>
                <form method="post">
                    <input type="hidden" name="action" value="mentions">
                    <div class="form-group">
                        <label>Count (max 100)</label>
                        <input type="number" name="count" value="100" min="1" max="100">
                    </div>
                    <button type="submit">Get Mentions</button>
                </form>
            </div>
            
            <div class="card">
                <h2>Export Database</h2>
                <p>Export all fetched data to CSV</p>
                <form method="post">
                    <input type="hidden" name="action" value="export_csv">
                    <button type="submit">Export to CSV</button>
                </form>
            </div>
        </div>
        
        <div class="files-section">
            <h2>Downloaded Files</h2>
            <?php if (empty($dataFiles)): ?>
                <p>No files yet. Use the forms above to fetch data.</p>
            <?php else: ?>
                <ul class="file-list">
                    <?php foreach ($dataFiles as $file): ?>
                        <li class="file-item">
                            <div class="file-info">
                                <div class="file-name"><?php echo htmlspecialchars($file['name']); ?></div>
                                <div class="file-meta">
                                    <?php echo number_format($file['size'] / 1024, 2); ?> KB | 
                                    <?php echo date('Y-m-d H:i:s', $file['modified']); ?>
                                </div>
                            </div>
                            <a href="data/<?php echo urlencode($file['name']); ?>" class="file-download" download>Download</a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>
        
        <div class="api-docs">
            <h2>Available X/Twitter API Endpoints</h2>
            <ul class="api-list">
                <li class="api-item">GET search/tweets.json - Search for tweets</li>
                <li class="api-item">GET statuses/user_timeline.json - User's timeline</li>
                <li class="api-item">GET statuses/home_timeline.json - Home timeline</li>
                <li class="api-item">GET statuses/mentions_timeline.json - Mentions</li>
                <li class="api-item">GET statuses/retweets_of_me.json - Retweets of your tweets</li>
                <li class="api-item">GET users/show.json - User information</li>
                <li class="api-item">GET users/lookup.json - Multiple users lookup</li>
                <li class="api-item">GET followers/list.json - Followers list</li>
                <li class="api-item">GET friends/list.json - Friends/following list</li>
                <li class="api-item">GET favorites/list.json - Favorite tweets</li>
                <li class="api-item">GET lists/statuses.json - List timeline</li>
                <li class="api-item">GET trends/place.json - Trending topics</li>
            </ul>
        </div>
    </div>
</body>
</html>
