<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/bootstrap.php';

function add2db2(int $gallery, string $fname, string $nimi, string $lapimitta, int $hinta, int $pysty): void
{
    $db = autoviewer_db();
    $top = 1;
    $stmt = $db->prepare('SELECT COALESCE(MAX(jarjestys), 0) + 1 AS top FROM kuvat WHERE galleria = ?');
    if ($stmt !== false) {
        $stmt->bind_param('i', $gallery);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        if (is_array($row)) {
            $top = (int)($row['top'] ?? 1);
        }
    }

    $stmt2 = $db->prepare(
        'INSERT INTO kuvat (galleria, name, nimi, lapimitta, hinta, pysty, jarjestys) VALUES (?, ?, ?, ?, ?, ?, ?)'
    );
    if ($stmt2 !== false) {
        $stmt2->bind_param('isssiii', $gallery, $fname, $nimi, $lapimitta, $hinta, $pysty, $top);
        $stmt2->execute();
        $stmt2->close();
    }
}

/**
 * Move validated JPEG upload to ../images/ under a server-chosen filename.
 *
 * @param array{name: string, type: string, tmp_name: string, error: int, size: int} $file
 */
function do_upload(array $file, string $targetBasename): bool
{
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return false;
    }
    $temp_name = $file['tmp_name'];
    if ($temp_name === '' || !is_uploaded_file($temp_name)) {
        return false;
    }
    $file_size = (int) $file['size'];
    if ($file_size > 3_000_000) {
        return false;
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($temp_name);
    if (!in_array($mime, ['image/jpeg', 'image/jpg'], true)) {
        return false;
    }

    if (!is_array(getimagesize($temp_name))) {
        return false;
    }

    $image_upload_dir = dirname(__DIR__) . '/images/';
    if (!is_dir($image_upload_dir) && !mkdir($image_upload_dir, 0755, true) && !is_dir($image_upload_dir)) {
        return false;
    }

    $file_path = $image_upload_dir . $targetBasename;

    return move_uploaded_file($temp_name, $file_path);
}
