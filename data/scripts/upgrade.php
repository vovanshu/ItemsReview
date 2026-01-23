<?php

$reader = new \Laminas\Config\Reader\Ini;
$db = $reader->fromFile(OMEKA_PATH . '/config/database.ini');

$link = mysqli_connect($db['host'],$db['user'],$db['password'], $db['dbname']);
mysqli_query($link, "SET NAMES 'utf8'");

$rc = mysqli_query($link, "SHOW COLUMNS FROM items_review_status;");

while($row = mysqli_fetch_assoc($rc)){
    if($row['Field'] == 'contract'){
        mysqli_query($link, "ALTER TABLE items_review_status DROP COLUMN contract;");
    }
}

mysqli_query($link, "ALTER TABLE `items_review_queries` ADD INDEX IF NOT EXISTS `item_id` (`item_id`);");

mysqli_query($link, "ALTER TABLE `items_review_status` ADD INDEX IF NOT EXISTS `item_id` (`item_id`);");

if(empty(mysqli_fetch_assoc(mysqli_query($link, "SELECT COUNT(*) FROM information_schema.TABLE_CONSTRAINTS WHERE CONSTRAINT_SCHEMA = '{$db['dbname']}' AND TABLE_NAME = 'items_review_queries' AND CONSTRAINT_NAME = 'items_review_queries_ibfk_1';")))){
    mysqli_query($link, "ALTER TABLE `items_review_queries` ADD CONSTRAINT `items_review_queries_ibfk_1` FOREIGN KEY (`item_id`) REFERENCES `item` (`id`) ON DELETE CASCADE;");
}

if(empty(mysqli_fetch_assoc(mysqli_query($link, "SELECT COUNT(*) FROM information_schema.TABLE_CONSTRAINTS WHERE CONSTRAINT_SCHEMA = '{$db['dbname']}' AND TABLE_NAME = 'items_review_status' AND CONSTRAINT_NAME = 'items_review_status_ibfk_1';")))){
    mysqli_query($link, "ALTER TABLE `items_review_status` ADD CONSTRAINT `items_review_status_ibfk_1` FOREIGN KEY (`item_id`) REFERENCES `item` (`id`) ON DELETE CASCADE;");
}

