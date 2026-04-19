<?php

declare(strict_types=1);

if (file_exists(__DIR__ . '/gdb.php')) {
    include __DIR__ . '/gdb.php';
}
$list = getList();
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
var url = 'gajax.php';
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
<div id="menu">
<b>ADMIN</b><br/>
<a href="galleryedit.php">Add new gallery</a>
</div>
<div id="workingMsg" style="display:none;">Updating database...</div>
<div id="listContainer">
	<?php
    foreach ($list as $item) {
        $gid = (int)($item['id'] ?? 0);
        ?>
		<div id="item_<?php echo h((string) $gid); ?>">
		<a href="gallery.php?gallery=<?php echo h((string) $gid); ?>">
		<?php
        echo h((string)($item['nimi'] ?? '')) . '</a>';
        echo '<br/><a href="galleryedit.php?id=' . $gid . '&amp;gallery=' . $gid . '"><img src="icons/change.gif" width="16" height="16" alt="edit"></a>';
        echo '<a href="deletegallery.php?gallery=' . $gid . '"><img src="icons/close.gif" width="16" height="16" alt="delete"></a>';
        ?>
		</div>
		<?php
    }
    ?>
</div>
<div id="todo">
<b>Sprint list ie. bugs to fix:</b>
<ul>
<li>full list of galleries with first pictures (use join statement?)
</ul>
<b>Backlog eg. Nice to have additional features still missing:</b>
<ul>
<li>do not show empty galleries in the public list
<li>move image from gallery to another
<li>show image before detail input
<li>Batch image import
<li>enableRightClickOpen variable for gallery update and creation
<li>don't show gallery if there are no images associated with it
<li>highlight selected gallery
<li> gallery red color if there are no images (add images to publish the gallery)
<li>dynamic AJAX update interface with functions in containers, functions separated from frontend, showing selected gallery
</ul>
</div>
</body></html>
