<?php
$folder = 'C:/xampp/htdocs/MyAssignment/uploads/';
$url = '/MyAssignment/uploads/';

echo "<h2>Testing Image Access</h2>";

if (is_dir($folder)) {
    $files = scandir($folder);
    $count = 0;
    foreach ($files as $file) {
        if (preg_match('/\.(jpg|jpeg|png|gif)$/i', $file)) {
            $count++;
            echo "<div style='float:left; margin:10px; text-align:center;'>";
            echo "<img src='$url$file' width='100' height='100' style='object-fit:cover; border:1px solid #ddd;'><br>";
            echo "<small>" . htmlspecialchars($file) . "</small>";
            echo "</div>";
            if ($count >= 20) break;
        }
    }
    echo "<div style='clear:both;'></div>";
    echo "<p>Total $count images found</p>";
} else {
    echo "Folder not found!";
}
?>