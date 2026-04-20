<?php

declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

require_once dirname(__DIR__) . '/bootstrap.php';

$db = autoviewer_db();
$result = $db->query('SELECT id, link, nimi FROM galleriat ORDER BY jarjestys');
$list = [];
if ($result instanceof mysqli_result) {
    while ($row = $result->fetch_assoc()) {
        $list[] = [
            'id' => (int)($row['id'] ?? 0),
            'link' => (string)($row['link'] ?? ''),
            'nimi' => (string)($row['nimi'] ?? ''),
        ];
    }
    $result->free();
}

echo json_encode($list, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
