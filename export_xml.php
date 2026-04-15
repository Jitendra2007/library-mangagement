<?php
declare(strict_types=1);
require_once "db.php";
require_once "xml_utils.php";

$xmlFile = __DIR__ . DIRECTORY_SEPARATOR . "books.xml";
generate_books_xml($conn, $xmlFile);

header("Content-Type: application/xml; charset=UTF-8");
readfile($xmlFile);
exit;

