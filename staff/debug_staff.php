<?php
require_once "config.php";

echo "<h1>Staff Database Debug</h1>";

// Check database connection
echo "<h2>Database Connection:</h2>";
if ($pdo) {
    echo "✅ Connected successfully<br>";
} else {
    echo "❌ Connection failed<br>";
}

// Show table structure
echo "<h2>Staff Table Structure:</h2>";
try {
    $stmt = $pdo->query("DESCRIBE staff");
    $columns = $stmt->fetchAll();
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th></tr>";
    foreach ($columns as $column) {
        echo "<tr>";
        echo "<td>" . $column['Field'] . "</td>";
        echo "<td>" . $column['Type'] . "</td>";
        echo "<td>" . $column['Null'] . "</td>";
        echo "<td>" . ($column['Key'] ?? '') . "</td>";
        echo "<td>" . ($column['Default'] ?? 'NULL') . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "<br>";
}

// Show all staff records
echo "<h2>Staff Records:</h2>";
try {
    $stmt = $pdo->query("SELECT * FROM staff");
    $records = $stmt->fetchAll();
    
    if (empty($records)) {
        echo "No records found in staff table.<br>";
    } else {
        echo "<table border='1' cellpadding='5'>";
        // Header row
        if (!empty($records[0])) {
            echo "<tr>";
            foreach (array_keys($records[0]) as $key) {
                echo "<th>" . htmlspecialchars($key) . "</th>";
            }
            echo "</tr>";
        }
        
        // Data rows
        foreach ($records as $record) {
            echo "<tr>";
            foreach ($record as $key => $value) {
                echo "<td>";
                if ($key == 'image' && !empty($value)) {
                    echo htmlspecialchars($value) . "<br>";
                    // Check if file exists
                    $filePath = UPLOAD_SERVER_PATH . $value;
                    if (file_exists($filePath)) {
                        echo "✅ File exists on server<br>";
                        echo "<img src='" . UPLOAD_URL_PATH . rawurlencode($value) . "' width='100'><br>";
                    } else {
                        echo "❌ File missing: " . $filePath . "<br>";
                    }
                } else {
                    echo htmlspecialchars($value ?? 'NULL');
                }
                echo "</td>";
            }
            echo "</tr>";
        }
        echo "</table>";
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "<br>";
}

// Check upload directory
echo "<h2>Upload Directory:</h2>";
echo "Path: " . UPLOAD_SERVER_PATH . "<br>";
if (is_dir(UPLOAD_SERVER_PATH)) {
    echo "✅ Directory exists<br>";
    echo "Writable: " . (is_writable(UPLOAD_SERVER_PATH) ? '✅ Yes' : '❌ No') . "<br>";
    
    $files = scandir(UPLOAD_SERVER_PATH);
    $imageFiles = array_filter($files, function($file) {
        return !in_array($file, ['.', '..']) && !is_dir(UPLOAD_SERVER_PATH . $file);
    });
    
    if (empty($imageFiles)) {
        echo "No files in upload directory<br>";
    } else {
        echo "<h3>Files in upload directory:</h3>";
        echo "<ul>";
        foreach ($imageFiles as $file) {
            $filePath = UPLOAD_SERVER_PATH . $file;
            echo "<li>";
            echo "$file - " . filesize($filePath) . " bytes<br>";
            echo "<img src='" . UPLOAD_URL_PATH . rawurlencode($file) . "' width='100'><br>";
            echo "</li>";
        }
        echo "</ul>";
    }
} else {
    echo "❌ Directory does not exist<br>";
    // Try to create it
    if (mkdir(UPLOAD_SERVER_PATH, 0777, true)) {
        echo "✅ Directory created successfully<br>";
    } else {
        echo "❌ Failed to create directory<br>";
    }
}
?>