<?php
$rootDir = realpath(__DIR__ . '/../'); // points to public_html

if (isset($_GET['delete'])) {
    $target = realpath($_GET['delete']);
    if ($target && strpos($target, $rootDir) === 0) {
        deleteRecursive($target);
        header("Location: " . basename(__FILE__));
        exit;
    }
}

function deleteRecursive($path) {
    if (is_file($path)) {
        unlink($path);
    } elseif (is_dir($path)) {
        $files = scandir($path);
        foreach ($files as $file) {
            if ($file != "." && $file != "..") {
                deleteRecursive($path . DIRECTORY_SEPARATOR . $file);
            }
        }
        rmdir($path);
    }
}

function listFiles($dir, $base) {
    $items = scandir($dir);
    foreach ($items as $item) {
        if ($item === '.' || $item === '..') continue;

        $fullPath = $dir . DIRECTORY_SEPARATOR . $item;
        $relativePath = substr($fullPath, strlen($base) + 1);

        echo '<li>' . htmlspecialchars($relativePath);
        echo ' - <a href="?delete=' . urlencode($fullPath) . '" onclick="return confirm(\'Delete ' . $item . '?\')">Delete</a>';

        if (is_dir($fullPath)) {
            echo '<ul>';
            listFiles($fullPath, $base);
            echo '</ul>';
        }

        echo '</li>';
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>PHP File Manager</title>
</head>
<body>
    <h2>File Manager - Root: <?= htmlspecialchars($rootDir) ?></h2>
    <ul>
        <?php listFiles($rootDir, $rootDir); ?>
    </ul>
</body>
</html>
