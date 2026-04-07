<?php

include 'db_connect.php';

$error = "";
$book = null;

// Fetch current book data
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $stmt = $conn->prepare("SELECT * FROM books WHERE book_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $book = $result->fetch_assoc();
    $stmt->close();

    if (!$book) {
        header("Location: index.php?msg=Book not found.");
        exit;
    }
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['book_id']);
    $title = trim($_POST['book_title']);
    $author = trim($_POST['book_author']);
    $price = floatval($_POST['book_price']);
    $quantity = intval($_POST['quantity']);

    if ($title === '' || $author === '' || $price <= 0 || $quantity < 0) {
        $error = "Please fill in all fields with valid values.";
        $book = [
            'book_id' => $id,
            'book_title' => $title,
            'book_author' => $author,
            'book_price' => $price,
            'quantity' => $quantity
        ];
    } else {
        $stmt = $conn->prepare("UPDATE books SET book_title=?, book_author=?, book_price=?, quantity=? WHERE book_id=?");
        $stmt->bind_param("ssdii", $title, $author, $price, $quantity, $id);

        if ($stmt->execute()) {
            $stmt->close();
            $conn->close();
            header("Location: index.php?msg=Book updated successfully!");
            exit;
        } else {
            $error = "Error: " . $stmt->error;
        }
        $stmt->close();
    }
}

if (!$book) {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Book — E-Bookshop</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container">
        <h2>✏️ Edit Book</h2>

        <?php if ($error): ?>
            <div class="alert alert-danger">
                <?php echo htmlspecialchars($error); ?>
            </div>
            <?php
        endif; ?>

        <div class="form-card">
            <form method="POST" action="update.php">
                <input type="hidden" name="book_id" value="<?php echo $book['book_id']; ?>">
                <div class="form-group">
                    <label for="book_title">Book Title</label>
                    <input type="text" id="book_title" name="book_title"
                        value="<?php echo htmlspecialchars($book['book_title']); ?>" required>
                </div>
                <div class="form-group">
                    <label for="book_author">Author</label>
                    <input type="text" id="book_author" name="book_author"
                        value="<?php echo htmlspecialchars($book['book_author']); ?>" required>
                </div>
                <div class="form-group">
                    <label for="book_price">Price (₹)</label>
                    <input type="number" id="book_price" name="book_price" value="<?php echo $book['book_price']; ?>"
                        step="0.01" min="0.01" required>
                </div>
                <div class="form-group">
                    <label for="quantity">Quantity</label>
                    <input type="number" id="quantity" name="quantity" value="<?php echo $book['quantity']; ?>" min="0"
                        required>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn btn-warning">Update Book</button>
                    <a href="index.php" class="btn btn-primary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</body>

</html>
<?php $conn->close(); ?>