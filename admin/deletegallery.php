<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/bootstrap.php';

$id = (int)($_REQUEST['gallery'] ?? 0);
delete_gallery($id);

function delete_gallery(int $id): void
{
    $db = autoviewer_db();
    $stmt = $db->prepare('SELECT name FROM kuvat WHERE galleria = ?');
    if ($stmt === false) {
        return;
    }
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $res = $stmt->get_result();
    $dir = dirname(__DIR__) . '/images/';

    while ($row = $res->fetch_assoc()) {
        $nimi = autoviewer_image_basename((string)($row['name'] ?? ''));
        if ($nimi === '') {
            continue;
        }

        $stmt2 = $db->prepare('SELECT COUNT(*) AS rec FROM kuvat WHERE name = ?');
        if ($stmt2 === false) {
            continue;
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
            echo "Image '" . h($nimi) . "' removed.<br/>";
        } else {
            echo "Image '" . h($nimi) . "' noticed in another gallery and file not removed permanently.<br/>";
        }

        $stmt3 = $db->prepare('DELETE FROM kuvat WHERE name = ? AND galleria = ?');
        if ($stmt3 !== false) {
            $stmt3->bind_param('si', $nimi, $id);
            $stmt3->execute();
            $stmt3->close();
        }
    }
    $stmt->close();

    $stmt4 = $db->prepare('DELETE FROM galleriat WHERE id = ?');
    if ($stmt4 !== false) {
        $stmt4->bind_param('i', $id);
        $stmt4->execute();
        $stmt4->close();
    }

    echo 'gallery #' . $id . ' removed. Notice that the deleted image files may have been used in other galleries also. <a href="index.php">Back to index page</a>';
}
