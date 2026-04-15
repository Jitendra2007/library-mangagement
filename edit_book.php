<?php
declare(strict_types=1);
require_once "db.php";
require_once "xml_utils.php";

$id = (int) ($_GET["id"] ?? 0);
if ($id <= 0) {
    header("Location: view_books.php");
    exit;
}

$stmt = $conn->prepare("SELECT id, title, author, price FROM books WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$book = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$book) {
    header("Location: view_books.php");
    exit;
}

$errors = [];
$success = "";
$title = (string) $book["title"];
$author = (string) $book["author"];
$price = (string) $book["price"];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $title = trim($_POST["title"] ?? "");
    $author = trim($_POST["author"] ?? "");
    $price = trim($_POST["price"] ?? "");

    if ($title === "") {
        $errors[] = "Title is required.";
    }
    if ($author === "") {
        $errors[] = "Author is required.";
    }
    if ($price === "" || !is_numeric($price) || (float) $price < 0) {
        $errors[] = "Price must be a valid non-negative number.";
    }

    if ($errors === []) {
        $update = $conn->prepare("UPDATE books SET title = ?, author = ?, price = ? WHERE id = ?");
        $priceValue = (float) $price;
        $update->bind_param("ssdi", $title, $author, $priceValue, $id);
        $update->execute();
        $update->close();

        generate_books_xml($conn, __DIR__ . DIRECTORY_SEPARATOR . "books.xml");
        $success = "Book updated successfully.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Book</title>
    <link rel="stylesheet" href="style.css">
    <script defer src="script.js"></script>
</head>
<body>
    <div class="container form-page">
        <h2>Edit Book</h2>
        <p><a href="index.php">Home</a> | <a href="view_books.php">View Books</a></p>

        <?php if ($success !== ""): ?>
            <div class="alert success"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>

        <?php if ($errors !== []): ?>
            <div class="alert error">
                <?php foreach ($errors as $error): ?>
                    <div><?= htmlspecialchars($error) ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="post" id="bookForm" onsubmit="return validateBookForm();">
            <label for="title">Title</label>
            <input type="text" id="title" name="title" value="<?= htmlspecialchars($title) ?>" required>

            <label for="author">Author</label>
            <input type="text" id="author" name="author" value="<?= htmlspecialchars($author) ?>" required>

            <label for="price">Price</label>
            <input type="number" id="price" name="price" step="0.01" min="0" value="<?= htmlspecialchars($price) ?>" required>

            <button type="submit">Update Book</button>
        </form>
    </div>
</body>
</html>

