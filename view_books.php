<?php
declare(strict_types=1);
require_once "db.php";

$search = trim($_GET["search"] ?? "");

if ($search !== "") {
    $stmt = $conn->prepare("SELECT id, title, author, price FROM books WHERE title LIKE ? OR author LIKE ? ORDER BY id DESC");
    $like = "%" . $search . "%";
    $stmt->bind_param("ss", $like, $like);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $conn->query("SELECT id, title, author, price FROM books ORDER BY id DESC");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Books</title>
    <link rel="stylesheet" href="style.css">
    <script defer src="script.js"></script>
</head>
<body>
    <div class="container">
        <h2>Book List</h2>
        <p><a href="index.php">Home</a> | <a href="add_book.php">Add Book</a></p>

        <form class="search-form" method="get" action="view_books.php">
            <input type="text" name="search" placeholder="Search by title or author" value="<?= htmlspecialchars($search) ?>">
            <button type="submit">Search</button>
            <?php if ($search !== ""): ?>
                <a class="secondary-btn" href="view_books.php">Clear</a>
            <?php endif; ?>
        </form>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Author</th>
                        <th>Price</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php if ($result->num_rows === 0): ?>
                    <tr>
                        <td colspan="5">No books found.</td>
                    </tr>
                <?php else: ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= (int) $row["id"] ?></td>
                            <td><?= htmlspecialchars((string) $row["title"]) ?></td>
                            <td><?= htmlspecialchars((string) $row["author"]) ?></td>
                            <td><?= number_format((float) $row["price"], 2) ?></td>
                            <td class="actions">
                                <a href="edit_book.php?id=<?= (int) $row["id"] ?>">Edit</a>
                                <a href="delete_book.php?id=<?= (int) $row["id"] ?>" onclick="return confirmDelete();">Delete</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
<?php
if (isset($stmt) && $stmt instanceof mysqli_stmt) {
    $stmt->close();
}

