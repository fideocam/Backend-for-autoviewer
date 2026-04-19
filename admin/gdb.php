<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/bootstrap.php';

function getList(): array
{
    $db = autoviewer_db();
    $sql = 'SELECT * FROM galleriat ORDER BY jarjestys';
    $recordSet = $db->query($sql);
    if ($recordSet === false) {
        return [];
    }
    $results = [];
    while ($row = $recordSet->fetch_assoc()) {
        $results[] = $row;
    }
    $recordSet->free();
    return $results;
}

/**
 * @param list<int|string> $orderArray
 */
function updateList(array $orderArray): void
{
    $db = autoviewer_db();
    $orderid = 1;
    $stmt = $db->prepare('UPDATE galleriat SET jarjestys = ? WHERE id = ?');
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
