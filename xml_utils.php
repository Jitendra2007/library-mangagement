<?php
declare(strict_types=1);

function generate_books_xml(mysqli $conn, string $xmlPath): void
{
    $result = $conn->query("SELECT id, title, author, price FROM books ORDER BY id ASC");

    $dom = new DOMDocument("1.0", "UTF-8");
    $dom->formatOutput = true;

    $library = $dom->createElement("library");
    $dom->appendChild($library);

    while ($row = $result->fetch_assoc()) {
        $book = $dom->createElement("book");
        $book->setAttribute("id", (string) $row["id"]);

        $title = $dom->createElement("title");
        $title->appendChild($dom->createTextNode((string) $row["title"]));

        $author = $dom->createElement("author");
        $author->appendChild($dom->createTextNode((string) $row["author"]));

        $price = $dom->createElement("price");
        $price->appendChild($dom->createTextNode((string) $row["price"]));

        $book->appendChild($title);
        $book->appendChild($author);
        $book->appendChild($price);
        $library->appendChild($book);
    }

    $dom->save($xmlPath);
}

