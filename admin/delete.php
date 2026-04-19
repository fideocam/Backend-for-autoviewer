<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/bootstrap.php';

$id = (int)($_REQUEST['id'] ?? 0);
delete_image($id);

function delete_image(int $id): void
{
    $db = autoviewer_db();
    $stmt = $db->prepare('SELECT name FROM kuvat WHERE id = ? LIMIT 1');
    if ($stmt === false) {
        return;
    }
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if ($row === null) {
        echo '<a href="index.php">Back</a>';
        return;
    }

    $nimi = autoviewer_image_basename((string)($row['name'] ?? ''));
    if ($nimi === '') {
        echo '<a href="index.php">Back</a>';
        return;
    }

    $dir = dirname(__DIR__) . '/images/';

    $stmt2 = $db->prepare('SELECT COUNT(*) AS rec FROM kuvat WHERE name = ?');
    if ($stmt2 === false) {
        return;
    }
    $stmt2->bind_param('s', $nimi);
    $stmt2->execute();
    $cntRow = $stmt2->get_result()->fetch_assoc();
    $stmt2->close();
    $rec = (int)($cntRow['rec'] ?? 0);

    if ($rec < 2) {
        $path = $dir . $nimi;
        if (is_file($path)) {
            unlink($path);
        }
        echo 'Image #' . $id . ' removed. ';
    } else {
        echo 'Image ' . $id . ' noticed in another gallery and file not removed permanently. ';
    }

    $stmt3 = $db->prepare('DELETE FROM kuvat WHERE id = ?');
    if ($stmt3 !== false) {
        $stmt3->bind_param('i', $id);
        $stmt3->execute();
        $stmt3->close();
    }

    echo '<a href="index.php">Takaisin etusivulle</a>';
}
