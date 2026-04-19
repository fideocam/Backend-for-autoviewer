<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/config.php';

if (!preg_match('/^[a-zA-Z0-9_]+$/', $database)) {
    exit('Invalid database name in config.');
}

echo 'Creating database: ' . htmlspecialchars($database, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '....';

$conn = new mysqli($host, $username, $password);
if ($conn->connect_errno) {
    exit('Could not connect: ' . $conn->connect_error);
}

$dbEsc = str_replace('`', '``', $database);
$sql = 'CREATE DATABASE IF NOT EXISTS `' . $dbEsc . '`';
if (!$conn->query($sql)) {
    exit('Error creating database: ' . $conn->error);
}

if (!$conn->select_db($database)) {
    exit('Unable to select database: ' . $conn->error);
}

$sql = 'DROP TABLE IF EXISTS `kuvat`';
$conn->query($sql);

$sql = 'CREATE TABLE `kuvat` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(120) NOT NULL,
  `nimi` varchar(120) NOT NULL,
  `lapimitta` varchar(45) NOT NULL,
  `hinta` int(10) unsigned NOT NULL,
  `pysty` int(10) unsigned NOT NULL,
  `galleria` int(10) unsigned NOT NULL,
  `jarjestys` int(10) unsigned NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4';

echo "Creating table: 'images'....";
if (!$conn->query($sql)) {
    exit('Error creating kuvat: ' . $conn->error);
}

$sql = 'DROP TABLE IF EXISTS `galleriat`';
$conn->query($sql);

$sql = 'CREATE TABLE `galleriat` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `link` varchar(120) NOT NULL,
  `frameColor` varchar(120) NOT NULL,
  `frameWidth` int(10) unsigned NOT NULL,
  `imagePadding` int(10) unsigned NOT NULL,
  `displayTime` int(10) unsigned NOT NULL,
  `nimi` varchar(120) NOT NULL,
  `jarjestys` int(10) unsigned NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4';

echo "Creating table: 'gallery'....";
if (!$conn->query($sql)) {
    exit('Error creating galleriat: ' . $conn->error);
}

$conn->close();
echo ' Done.';
