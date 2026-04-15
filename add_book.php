<?php
declare(strict_types=1);
require_once "db.php";
require_once "xml_utils.php";

$errors = [];
$success = "";
$title = "";
$author = "";
$price = "";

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
        $stmt = $conn->prepare("INSERT INTO books (title, author, price) VALUES (?, ?, ?)");
        $priceValue = (float) $price;
        $stmt->bind_param("ssd", $title, $author, $priceValue);
        $stmt->execute();
        $stmt->close();

        generate_books_xml($conn, __DIR__ . DIRECTORY_SEPARATOR . "books.xml");
        $success = "Book added successfully.";
        $title = "";
        $author = "";
        $price = "";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Book</title>
    <link rel="stylesheet" href="style.css">
    <script defer src="script.js"></script>
</head>
<body>
    <div class="container form-page">
        <h2>Add New Book</h2>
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

            <button type="submit">Add Book</button>
        </form>
    </div>
</body>
</html>

