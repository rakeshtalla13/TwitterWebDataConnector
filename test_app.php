<?php
/**
 * X Data Fetcher - Test Script
 * 
 * This script tests the basic functionality of the XDataFetcherApp
 * without making actual API calls (to avoid rate limits during testing)
 */

echo "=== X Data Fetcher - Test Script ===\n\n";

// Test 1: Check file existence
echo "Test 1: Checking required files...\n";
echo "-----------------------------------\n";

$requiredFiles = [
    'TwitterAPIExchange.php' => 'Twitter API wrapper',
    'XDataFetcherApp.php' => 'Main application class',
    'fetch_x_data.php' => 'CLI interface',
    'fetch_x_data_web.php' => 'Web interface',
    'config.example.php' => 'Configuration example'
];

$allFilesExist = true;
foreach ($requiredFiles as $file => $description) {
    if (file_exists($file)) {
        echo "✓ $file - $description\n";
    } else {
        echo "✗ $file - MISSING\n";
        $allFilesExist = false;
    }
}
echo "\n";

if (!$allFilesExist) {
    echo "ERROR: Some required files are missing!\n";
    exit(1);
}

// Test 2: Check PHP extensions
echo "Test 2: Checking PHP extensions...\n";
echo "-----------------------------------\n";

$requiredExtensions = [
    'curl' => 'Required for API calls',
    'sqlite3' => 'Required for database storage',
    'json' => 'Required for JSON parsing'
];

$allExtensionsLoaded = true;
foreach ($requiredExtensions as $ext => $description) {
    if (extension_loaded($ext)) {
        echo "✓ $ext - $description\n";
    } else {
        echo "✗ $ext - NOT LOADED - $description\n";
        $allExtensionsLoaded = false;
    }
}
echo "\n";

// Test 3: Check class loading
echo "Test 3: Loading application classes...\n";
echo "---------------------------------------\n";

try {
    require_once('TwitterAPIExchange.php');
    echo "✓ TwitterAPIExchange class loaded\n";
} catch (Exception $e) {
    echo "✗ Failed to load TwitterAPIExchange: " . $e->getMessage() . "\n";
}

try {
    require_once('XDataFetcherApp.php');
    echo "✓ XDataFetcherApp class loaded\n";
} catch (Exception $e) {
    echo "✗ Failed to load XDataFetcherApp: " . $e->getMessage() . "\n";
}
echo "\n";

// Test 4: Check class existence
echo "Test 4: Verifying classes...\n";
echo "-----------------------------\n";

if (class_exists('TwitterAPIExchange')) {
    echo "✓ TwitterAPIExchange class exists\n";
    
    // Check methods
    $methods = get_class_methods('TwitterAPIExchange');
    echo "  Available methods: " . count($methods) . "\n";
    echo "  - " . implode("\n  - ", array_slice($methods, 0, 5)) . "\n";
} else {
    echo "✗ TwitterAPIExchange class not found\n";
}

if (class_exists('XDataFetcherApp')) {
    echo "✓ XDataFetcherApp class exists\n";
    
    // Check methods
    $methods = get_class_methods('XDataFetcherApp');
    echo "  Available methods: " . count($methods) . "\n";
    $publicMethods = array_filter($methods, function($method) {
        return strpos($method, 'fetch') === 0;
    });
    echo "  Fetch methods: " . count($publicMethods) . "\n";
    foreach ($publicMethods as $method) {
        echo "  - $method\n";
    }
} else {
    echo "✗ XDataFetcherApp class not found\n";
}
echo "\n";

// Test 5: Check data directory
echo "Test 5: Checking data directory...\n";
echo "-----------------------------------\n";

if (!is_dir('data')) {
    echo "⚠ Data directory doesn't exist yet (will be created on first use)\n";
} else {
    echo "✓ Data directory exists\n";
    echo "  Path: " . realpath('data') . "\n";
    
    $files = glob('data/*');
    echo "  Files: " . count($files) . "\n";
    
    if (count($files) > 0) {
        echo "  Recent files:\n";
        usort($files, function($a, $b) {
            return filemtime($b) - filemtime($a);
        });
        foreach (array_slice($files, 0, 5) as $file) {
            $size = filesize($file);
            $modified = date('Y-m-d H:i:s', filemtime($file));
            echo "  - " . basename($file) . " (" . number_format($size/1024, 2) . " KB, $modified)\n";
        }
    }
}
echo "\n";

// Test 6: Configuration check
echo "Test 6: Checking configuration...\n";
echo "-----------------------------------\n";

if (file_exists('config.php')) {
    echo "✓ config.php exists\n";
    $config = require('config.php');
    
    if (is_array($config)) {
        echo "  Configuration is valid array\n";
        
        $requiredKeys = ['oauth_access_token', 'oauth_access_token_secret', 
                        'consumer_key', 'consumer_secret'];
        $missingKeys = [];
        
        foreach ($requiredKeys as $key) {
            if (!isset($config[$key]) || empty($config[$key])) {
                $missingKeys[] = $key;
            }
        }
        
        if (empty($missingKeys)) {
            echo "  ✓ All required keys present\n";
        } else {
            echo "  ⚠ Missing keys: " . implode(', ', $missingKeys) . "\n";
        }
    } else {
        echo "  ⚠ Configuration is not an array\n";
    }
} else {
    echo "⚠ config.php not found (using example config for testing)\n";
    echo "  To create: cp config.example.php config.php\n";
}
echo "\n";

// Test 7: Test instance creation (without API call)
echo "Test 7: Testing instance creation...\n";
echo "-------------------------------------\n";

$testSettings = array(
    "oauth_access_token" => "test_token",
    "oauth_access_token_secret" => "test_secret",
    "consumer_key" => "test_key",
    "consumer_secret" => "test_secret"
);

try {
    $app = new XDataFetcherApp($testSettings);
    echo "✓ XDataFetcherApp instance created successfully\n";
    echo "  Instance type: " . get_class($app) . "\n";
} catch (Exception $e) {
    echo "✗ Failed to create instance: " . $e->getMessage() . "\n";
}
echo "\n";

// Test 8: Documentation check
echo "Test 8: Checking documentation...\n";
echo "----------------------------------\n";

$docFiles = [
    'README.md' => 'Main README',
    'README_X_DATA_FETCHER.md' => 'Full documentation',
    'QUICKSTART.md' => 'Quick start guide',
    'X_API_INVENTORY.md' => 'API inventory'
];

foreach ($docFiles as $file => $description) {
    if (file_exists($file)) {
        $size = filesize($file);
        $lines = count(file($file));
        echo "✓ $file - $description ($lines lines, " . number_format($size/1024, 1) . " KB)\n";
    } else {
        echo "⚠ $file - NOT FOUND\n";
    }
}
echo "\n";

// Summary
echo "=== Test Summary ===\n";
echo "\n";

$issues = [];

if (!$allFilesExist) {
    $issues[] = "Some required files are missing";
}

if (!$allExtensionsLoaded) {
    $issues[] = "Some PHP extensions are not loaded";
}

if (!file_exists('config.php')) {
    $issues[] = "Configuration file not set up (config.php)";
}

if (empty($issues)) {
    echo "✓ All tests passed!\n";
    echo "\n";
    echo "Your X Data Fetcher installation is ready to use.\n";
    echo "\n";
    echo "Next steps:\n";
    echo "1. Set up config.php with your API credentials\n";
    echo "2. Run: php fetch_x_data.php help\n";
    echo "3. Try: php fetch_x_data.php search \"test query\"\n";
    echo "4. Or start web server: php -S localhost:8000\n";
} else {
    echo "⚠ Issues found:\n";
    foreach ($issues as $issue) {
        echo "  - $issue\n";
    }
    echo "\n";
    echo "Please address these issues before using the application.\n";
}

echo "\n";
echo "=== Test Complete ===\n";
