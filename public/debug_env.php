<?php
echo "Current URI: " . $_SERVER['REQUEST_URI'] . "<br>";
echo "Script Name: " . $_SERVER['SCRIPT_NAME'] . "<br>";
echo "PHP version: " . PHP_VERSION . "<br>";
echo "Installed app flag: " . (file_exists(__DIR__ . '/../storage/app/installed') ? 'Yes' : 'No') . "<br>";
echo "Document Root: " . $_SERVER['DOCUMENT_ROOT'] . "<br>";
