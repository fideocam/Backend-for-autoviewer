<?php

declare(strict_types=1);

$id = (int) ($_REQUEST['gallery'] ?? 0);
if (file_exists(__DIR__ . '/db.php')) {
    include __DIR__ . '/db.php';
}
$list = getList($id);
?><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>GALLERY ADMIN</title>
<link rel="stylesheet" type="text/css" href="style.css">
<script src="js/prototype.js"></script>
<script src="js/scriptaculous.js"></script>
<script>
Event.observe(window,'load',init,false);
function init() {
Sortable.create('listContainer',{tag:'div',onUpdate:updateList});
}
function updateList(container) {
var url = 'ajax.php';
var params = Sortable.serialize(container.id);
var ajax = new Ajax.Request(url,{
method: 'post',
parameters: params,
onLoading: function(){$('workingMsg').show()},
onLoaded: function(){$('workingMsg').hide()}
});
}
</script>
</head>
<body>

<h2>MANAGE</h2>
<div id="valikko">
<a href="upload.php?gallery=<?php echo h((string) $id); ?>">Add image</a>
<a href="galleryedit.php?id=<?php echo h((string) $id); ?>">Edit parameters</a>
<a href="index.php">Back to galleries</a>
</div>
<div id="listContainer">
	<?php
    foreach ($list as $item) {
        $img = autoviewer_image_basename((string)($item['name'] ?? ''));
        $iid = (int)($item['id'] ?? 0);
        ?>
		<div id="item_<?php echo h((string) $iid); ?>"><?php
        if ($img !== '') {
            ?><img src="../images/<?php echo h($img); ?>" width="200" alt=""><?php
        }
        echo h((string)($item['nimi'] ?? ''));
        echo '<br/><a href="edit.php?id=' . $iid . '&amp;gallery=' . $id . '"><img src="icons/change.gif" width="16" height="16" alt="edit"></a>';
        echo '<a href="delete.php?id=' . $iid . '"><img src="icons/close.gif" width="16" height="16" alt="poista"></a>';
        ?>
		</div>
		<?php
    }
    ?>
</div>
<div id="workingMsg" style="display:none;">Updating database...</div>

</body>
</html>
