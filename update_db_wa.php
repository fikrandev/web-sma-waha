<?php
require_once __DIR__ . '/includes/config.php';
requireAuth();
try {
    $db = getDB();
    // Add wa column if it doesn't exist
    $db->exec("ALTER TABLE contact_messages ADD COLUMN wa VARCHAR(50) DEFAULT NULL AFTER email");
    echo "Column 'wa' added successfully.";
} catch (Exception $e) {
    if (strpos($e->getMessage(), 'Duplicate column name') !== false) {
        echo "Column 'wa' already exists.";
    } else {
        echo "Error: " . $e->getMessage();
    }
}
