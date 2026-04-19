<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/bootstrap.php';
require_once __DIR__ . '/uploader.php';

function open_image(string $file)
{
    $im = @imagecreatefromjpeg($file);
    if ($im !== false) {
        return $im;
    }
    $im = @imagecreatefromgif($file);
    if ($im !== false) {
        return $im;
    }
    $im = @imagecreatefrompng($file);
    if ($im !== false) {
        return $im;
    }
    return false;
}

$gallery = (int)($_REQUEST['gallery'] ?? 0);
$submitted = isset($_POST['Submit']);
$fileField = $_FILES['imagefile'] ?? null;

if ($submitted && is_array($fileField) && ($fileField['name'] ?? '') !== '') {
    $nimi = (string)($_REQUEST['nimi'] ?? '');
    $radius = (string)($_REQUEST['radius'] ?? '0');
    $hinta = (int)($_REQUEST['hinta'] ?? 0);

    $safeName = bin2hex(random_bytes(16)) . '.jpg';
    if (!do_upload($fileField, $safeName)) {
        echo 'Upload rejected (invalid file or too large). ';
        echo '<a href="index.php">Back to admin page</a>.';
    } else {
        $pysty = 1;
        $path = dirname(__DIR__) . '/images/' . $safeName;
        $dims = @getimagesize($path);
        if (is_array($dims) && ($dims[1] ?? 0) >= ($dims[0] ?? 0)) {
            $pysty = 0;
        }

        $image = open_image($path);
        if ($image === false) {
            echo 'Unable to open image';
            @unlink($path);
        } else {
            $width = imagesx($image);
            $height = imagesy($image);

            if ($height >= $width) {
                $pysty = 0;
                $new_width = 533;
                $new_height = 800;
            } else {
                $new_width = 800;
                $new_height = 533;
            }

            if ($new_width !== $width && $new_height !== $height) {
                $image_resized = imagecreatetruecolor($new_width, $new_height);
                imagecopyresampled($image_resized, $image, 0, 0, 0, 0, $new_width, $new_height, $width, $height);
                imagejpeg($image_resized, $path, 90);
                imagedestroy($image_resized);
            }
            imagedestroy($image);

            add2db2($gallery, $safeName, $nimi, $radius, $hinta, $pysty);

            echo h($safeName) . ' added. Import next picture\'s info or go <a href="gallery.php?gallery=' . $gallery . '">back to gallery admin page</a>.';
        }
    }
} else {
    echo 'Add image info or go <a href="index.php">back to admin page</a>.';
}

?><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>THFIN tool</title>
<style type="text/css">
@import 'css/index.css';
</style>
</head>
<body>

<form action="upload.php" name="upload" id="upload" enctype="multipart/form-data" method="post">
	File: <input type="file" name="imagefile" accept="image/jpeg"><br/>
	Name <input type="text" name="nimi"><br/>
	Price <input type="text" name="hinta" value="0"><br/>
	Diameter <input type="text" name="radius" value="0"><br/>
	<input type="hidden" name="gallery" value="<?php echo h((string) $gallery); ?>">
  	<input type="submit" name="Submit" value="Upload">
</form>
</body>
</html>
