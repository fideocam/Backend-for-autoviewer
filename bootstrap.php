<?php

declare(strict_types=1);

/**
 * Shared mysqli connection for Autoviewer backend (PHP 8.2+).
 */
function autoviewer_db(): mysqli
{
    static $conn = null;
    if ($conn instanceof mysqli) {
        return $conn;
    }
    $config = __DIR__ . '/config.php';
    if (!is_file($config)) {
        http_response_code(500);
        exit('Configuration missing.');
    }
    require $config;
    $conn = new mysqli($host, $username, $password, $database);
    if ($conn->connect_errno) {
        http_response_code(500);
        exit('Unable to connect to database.');
    }
    $conn->set_charset('utf8mb4');
    return $conn;
}

function h(string $s): string
{
    return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function xml_attr(string $s): string
{
    return htmlspecialchars($s, ENT_QUOTES | ENT_XML1 | ENT_SUBSTITUTE, 'UTF-8');
}

function xml_text(string $s): string
{
    return htmlspecialchars($s, ENT_NOQUOTES | ENT_XML1 | ENT_SUBSTITUTE, 'UTF-8');
}

/** Basename-only image keys allowed in DB and on disk (upload uses random hex names). */
function autoviewer_image_basename(string $filename): string
{
    $b = basename(str_replace("\0", '', $filename));
    if ($b === '' || str_contains($b, '..')) {
        return '';
    }
    return preg_match('/^[A-Za-z0-9._-]+$/', $b) === 1 ? $b : '';
}
