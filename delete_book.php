<?php
declare(strict_types=1);
require_once "db.php";
require_once "xml_utils.php";

$id = (int) ($_GET["id"] ?? 0);
if ($id > 0) {
    $stmt = $conn->prepare("DELETE FROM books WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    generate_books_xml($conn, __DIR__ . DIRECTORY_SEPARATOR . "books.xml");
}

header("Location: view_books.php");
exit;

