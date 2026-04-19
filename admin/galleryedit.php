<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/bootstrap.php';

$nimi = ' ';
$link = ' ';
$bgcolor = '#000000';
$padding = 10;
$frame = 10;
$displaytime = 3;
$button = 'Create';
$id = 0;

$db = autoviewer_db();

if (isset($_REQUEST['testi'], $_REQUEST['id'])) {
    $id = (int) $_REQUEST['id'];
    $nimiIn = (string)($_REQUEST['nimi'] ?? '');
    $linkIn = (string)($_REQUEST['link'] ?? '');
    $bgcolorIn = (string)($_REQUEST['bgcolor'] ?? '#000000');
    $paddingIn = (int)($_REQUEST['padding'] ?? 0);
    $frameIn = (int)($_REQUEST['frame'] ?? 0);
    $displaytimeIn = (int)($_REQUEST['displaytime'] ?? 0);

    if ($id === 0) {
        $top = 1;
        $r = $db->query('SELECT COALESCE(MAX(jarjestys), 0) + 1 AS top FROM galleriat');
        if ($r instanceof mysqli_result) {
            $row = $r->fetch_assoc();
            $top = (int)($row['top'] ?? 1);
            $r->free();
        }
        $stmt = $db->prepare(
            'INSERT INTO galleriat (nimi, link, frameColor, imagePadding, frameWidth, displayTime, jarjestys) VALUES (?, ?, ?, ?, ?, ?, ?)'
        );
        if ($stmt !== false) {
            $stmt->bind_param(
                'sssiiii',
                $nimiIn,
                $linkIn,
                $bgcolorIn,
                $paddingIn,
                $frameIn,
                $displaytimeIn,
                $top
            );
            $stmt->execute();
            $stmt->close();
        }
        echo 'A new gallery created. ';
        echo 'Go back to <a href="index.php">admin page</a><br/>';
    } else {
        $stmt = $db->prepare(
            'UPDATE galleriat SET nimi = ?, displayTime = ?, link = ?, frameColor = ?, imagePadding = ?, frameWidth = ? WHERE id = ?'
        );
        if ($stmt !== false) {
            $stmt->bind_param(
                'sissiii',
                $nimiIn,
                $displaytimeIn,
                $linkIn,
                $bgcolorIn,
                $paddingIn,
                $frameIn,
                $id
            );
            $stmt->execute();
            $stmt->close();
        }
        echo 'Changes made, go back to <a href="index.php">admin page</a><br/>';
    }
} elseif (!isset($_REQUEST['testi']) && isset($_REQUEST['id'])) {
    $button = 'Change';
    $id = (int) ($_REQUEST['id'] ?? 0);
    $stmt = $db->prepare('SELECT * FROM galleriat WHERE id = ? LIMIT 1');
    if ($stmt !== false) {
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        if (is_array($row)) {
            $nimi = (string)($row['nimi'] ?? ' ');
            $link = (string)($row['link'] ?? ' ');
            $bgcolor = (string)($row['frameColor'] ?? '#000000');
            $padding = (int)($row['imagePadding'] ?? 10);
            $frame = (int)($row['frameWidth'] ?? 10);
            $displaytime = (int)($row['displayTime'] ?? ($row['displaytime'] ?? 3));
        }
    }
}
?><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>GALLERY EDIT</title>
<style type="text/css">
@import 'css/index.css';
@import 'css/lightbox.css';
</style>
</head>
<body>

<form method="get" action="galleryedit.php">
	<input type="hidden" name="id" value="<?php echo h((string) $id); ?>">
	<input type="hidden" name="testi" value="<?php echo h((string) $id); ?>">
	gallery title: <input type="text" name="nimi" value="<?php echo h($nimi); ?>"><br/>
	gallery link: <input type="text" name="link" value="<?php echo h($link); ?>"><br/>
	background color: <input type="text" name="bgcolor" value="<?php echo h($bgcolor); ?>"><br/>
	image padding: <input type="text" name="padding" value="<?php echo h((string) $padding); ?>"><br/>
	frame width: <input type="text" name="frame" value="<?php echo h((string) $frame); ?>"><br/>
	displayTime: <input type="text" name="displaytime" value="<?php echo h((string) $displaytime); ?>"><br/>
	<input type="submit" value="<?php echo h($button); ?>">
</form>
</body>
</html>
