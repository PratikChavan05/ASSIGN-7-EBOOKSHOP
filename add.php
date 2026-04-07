<?php

include 'db_connect.php';

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['book_title']);
    $author = trim($_POST['book_author']);
    $price = floatval($_POST['book_price']);
    $quantity = intval($_POST['quantity']);

    if ($title === '' || $author === '' || $price <= 0 || $quantity < 0) {
        $error = "Please fill in all fields with valid values.";
    }
    else {
        $stmt = $conn->prepare("INSERT INTO books (book_title, book_author, book_price, quantity) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssdi", $title, $author, $price, $quantity);

        if ($stmt->execute()) {
            $stmt->close();
            $conn->close();
            header("Location: index.php?msg=Book added successfully!");
            exit;
        }
        else {
            $error = "Error: " . $stmt->error;
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Book — E-Bookshop</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container">
        <h2>Add New Book</h2>

        <?php if ($error): ?>
        <div class="alert alert-danger">
            <?php echo htmlspecialchars($error); ?>
        </div>
        <?php
endif; ?>

        <div class="form-card">
            <form method="POST" action="add.php">
                <div class="form-group">
                    <label for="book_title">Book Title</label>
                    <input type="text" id="book_title" name="book_title" placeholder="Enter book title" required>
                </div>
                <div class="form-group">
                    <label for="book_author">Author</label>
                    <input type="text" id="book_author" name="book_author" placeholder="Enter author name" required>
                </div>
                <div class="form-group">
                    <label for="book_price">Price</label>
                    <input type="number" id="book_price" name="book_price" placeholder="9.99" step="0.01" min="0.01"
                        required>
                </div>
                <div class="form-group">
                    <label for="quantity">Quantity</label>
                    <input type="number" id="quantity" name="quantity" placeholder="1" min="0" required>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn btn-success">Add Book</button>
                    <a href="index.php" class="btn btn-primary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</body>

</html>
<?php $conn->close(); ?>