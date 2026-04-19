<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/bootstrap.php';

function getList(int $gallery): array
{
    $db = autoviewer_db();
    $stmt = $db->prepare('SELECT * FROM kuvat WHERE galleria = ? ORDER BY jarjestys');
    if ($stmt === false) {
        return [];
    }
    $stmt->bind_param('i', $gallery);
    $stmt->execute();
    $res = $stmt->get_result();
    $results = [];
    while ($row = $res->fetch_assoc()) {
        $results[] = $row;
    }
    $stmt->close();
    return $results;
}

/**
 * @param list<int|string> $orderArray
 */
function updateList(array $orderArray): void
{
    $db = autoviewer_db();
    $orderid = 1;
    $stmt = $db->prepare('UPDATE kuvat SET jarjestys = ? WHERE id = ?');
    if ($stmt === false) {
        return;
    }
    foreach ($orderArray as $catid) {
        $cid = (int) $catid;
        $stmt->bind_param('ii', $orderid, $cid);
        $stmt->execute();
        $orderid++;
    }
    $stmt->close();
}
