<?php

declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

echo '<?xml version="1.0" encoding="UTF-8"?>';
$id = (int)($_REQUEST['id'] ?? 0);

$db = autoviewer_db();
$stmt = $db->prepare('SELECT * FROM galleriat WHERE id = ? LIMIT 1');
if ($stmt === false) {
    exit;
}
$stmt->bind_param('i', $id);
$stmt->execute();
$g = $stmt->get_result()->fetch_assoc();
$stmt->close();

if ($g === null) {
    echo '<gallery title="" frameColor="#000000" frameWidth="0" imagePadding="0" displayTime="0"></gallery>';
    exit;
}

$title = (string)($g['nimi'] ?? '');
$frameColor = (string)($g['frameColor'] ?? '#000000');
$frameWidth = (string)($g['frameWidth'] ?? '0');
$imagePadding = (string)($g['imagePadding'] ?? '0');
$displayTime = (string)($g['displayTime'] ?? ($g['displaytime'] ?? '0'));

echo '<gallery title="' . xml_attr($title) . '" frameColor="' . xml_attr($frameColor) . '" frameWidth="' . xml_attr($frameWidth) . '" imagePadding="' . xml_attr($imagePadding) . '" displayTime="' . xml_attr($displayTime) . '">';

$stmt2 = $db->prepare('SELECT * FROM kuvat WHERE galleria = ? ORDER BY jarjestys');
if ($stmt2 === false) {
    echo '</gallery>';
    exit;
}
$stmt2->bind_param('i', $id);
$stmt2->execute();
$res = $stmt2->get_result();
while ($row = $res->fetch_assoc()) {
    $file = autoviewer_image_basename((string)($row['name'] ?? ''));
    if ($file === '') {
        continue;
    }
    $nimi = (string)($row['nimi'] ?? '');
    $koko = (string)($row['lapimitta'] ?? '');
    $hinta = (string)($row['hinta'] ?? '');
    $pysty = (int)($row['pysty'] ?? 0);

    echo '<image>';
    echo '<filename>images/' . xml_text($file) . '</filename>';
    echo '<caption>';
    if (strlen($nimi) >= 1) {
        echo xml_text($nimi) . "\n";
    }
    if ($koko !== '' && (float) $koko >= 1) {
        echo xml_text(' ø ' . $koko . "cm \n");
    }
    if ($hinta !== '' && (int) $hinta >= 1) {
        echo xml_text('€' . $hinta . "\n");
    }
    echo '</caption>';

    if ($pysty === 0) {
        echo '<width>533</width><height>800</height>';
    } else {
        echo '<width>800</width><height>533</height>';
    }
    echo '</image>';
}
$stmt2->close();

echo '</gallery>';
