<?php
// syntax_app/public/symlink.php
// A fallback script to create the Laravel storage symlink on shared hosting without SSH.
// Upload this to your public_html folder and visit it in your browser: https://yourdomain.com/symlink.php

$targetFolder = __DIR__ . '/../syntax_app/storage/app/public';
$linkFolder = __DIR__ . '/storage';

if (file_exists($linkFolder)) {
    echo "Symlink already exists or a folder named 'storage' exists. Please remove it first.<br>";
} else {
    try {
        if (symlink($targetFolder, $linkFolder)) {
            echo "Symlink created successfully!<br>";
            echo "Target: " . $targetFolder . "<br>";
            echo "Link: " . $linkFolder . "<br>";
            echo "<strong>Important:</strong> Please delete this file (symlink.php) now for security.";
        } else {
            echo "Failed to create symlink. The server might have disabled the symlink() function.";
        }
    } catch (Exception $e) {
        echo "Error: " . $e->getMessage();
    }
}
