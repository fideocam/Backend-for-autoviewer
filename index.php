<?php

declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

$db = autoviewer_db();
$result = $db->query('SELECT * FROM galleriat ORDER BY jarjestys');
$rows = [];
if ($result instanceof mysqli_result) {
    $rows = $result->fetch_all(MYSQLI_ASSOC);
    $result->free();
}
?><html><head><title>Gallery</title>
<style type="text/css">
@import 'index.css';
@import 'layout1.css';
</style>
</head><body><div id="lista">
<?php
if (count($rows) < 1) {
    echo 'Log-in as admin to add the first images';
} else {
    foreach ($rows as $row) {
        $title = (string)($row['link'] ?? '');
        $id = (int)($row['id'] ?? 0);
        echo '<div><a href="gallery.php?id=' . $id . '">';
        echo h($title);
        echo '</a></div>';
    }
}
echo '</div>';
echo '</body></html>';
