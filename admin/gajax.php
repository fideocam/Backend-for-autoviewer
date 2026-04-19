<?php

declare(strict_types=1);

session_start();
require_once dirname(__DIR__) . '/bootstrap.php';
require_once __DIR__ . '/gdb.php';

$list = $_POST['listContainer'] ?? null;
if (!is_array($list)) {
    http_response_code(400);
    exit;
}
/** @var list<int|string> $list */
updateList($list);
