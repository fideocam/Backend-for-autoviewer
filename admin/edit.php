<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/bootstrap.php';

$db = autoviewer_db();
$id = (int)($_REQUEST['id'] ?? 0);
$file = '';
$nimi = '';
$radius = '';
$hinta = '';
$pysty = 0;

if (isset($_REQUEST['testi'])) {
    $id = (int) $_REQUEST['testi'];
    $nimiIn = (string)($_REQUEST['nimi'] ?? '');
    $pystyarvo = (int)($_REQUEST['pysty'] ?? 0);
    $radiusIn = (string)($_REQUEST['radius'] ?? '0');
    $hintaIn = (int)($_REQUEST['hinta'] ?? 0);

    $stmt = $db->prepare('UPDATE kuvat SET nimi = ?, pysty = ?, lapimitta = ?, hinta = ? WHERE id = ?');
    if ($stmt !== false) {
        $stmt->bind_param('sisii', $nimiIn, $pystyarvo, $radiusIn, $hintaIn, $id);
        $stmt->execute();
        $stmt->close();
    }
    echo 'Changes made, go back to <a href="index.php">admin page</a><br/>';
} else {
    $id = (int)($_REQUEST['id'] ?? 0);
}

$stmt2 = $db->prepare('SELECT * FROM kuvat WHERE id = ? LIMIT 1');
if ($stmt2 !== false) {
    $stmt2->bind_param('i', $id);
    $stmt2->execute();
    $row = $stmt2->get_result()->fetch_assoc();
    $stmt2->close();
    if (is_array($row)) {
        $file = autoviewer_image_basename((string)($row['name'] ?? ''));
        $nimi = (string)($row['nimi'] ?? '');
        $radius = (string)($row['lapimitta'] ?? '');
        $hinta = (string)($row['hinta'] ?? '');
        $pysty = (int)($row['pysty'] ?? 0);
    }
}
?><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>IMAGE EDIT</title>
<style type="text/css">
@import 'css/index.css';
@import 'css/lightbox.css';
</style>
<script type="text/javascript" src="js/prototype.js"></script>
<script type="text/javascript" src="js/scriptaculous.js?load=effects"></script>
<script type="text/javascript" src="js/lightbox.js"></script>
</head>
<body>
<?php if ($file !== '') { ?>
<img src="../images/<?php echo h($file); ?>" width="100" alt="">
<?php } ?>
<form method="get" action="edit.php">
	name: <input type="text" name="nimi" value="<?php echo h($nimi); ?>"><br/>
	price: <input type="text" name="hinta" value="<?php echo h($hinta); ?>"><br/>
	diameter: <input type="text" name="radius" value="<?php echo h($radius); ?>"><br/>
	orientation<SELECT name="pysty" id="pysty">
		<OPTION value="1" <?php if ($pysty === 1) {
		    echo 'selected';
		} ?>>horizontal</OPTION>
      		<OPTION value="0" <?php if ($pysty === 0) {
      		    echo 'selected';
      		} ?>>vertical</OPTION>
   	</SELECT><br/>
	<input type="hidden" name="testi" value="<?php echo h((string) $id); ?>">
	<input type="hidden" name="id" value="<?php echo h((string) $id); ?>">
	<input type="submit" value="Change">
</form>
</body>
</html>
