<?php

include 'db_connect.php';

// Fetch all books
$sql = "SELECT * FROM books ORDER BY book_id ASC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="E-Bookshop — manage your book inventory with ease.">
    <title>E-Bookshop — Book Inventory</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container">
        <h1>E-Bookshop</h1>

        <?php if (isset($_GET['msg'])): ?>
        <div class="alert alert-success">
            <?php echo htmlspecialchars($_GET['msg']); ?>
        </div>
        <?php
endif; ?>

        <div class="action-bar">
            <span style="font-size:0.95rem; color:#aaa;">Total Books:
                <?php echo $result->num_rows; ?>
            </span>
            <a href="add.php" class="btn btn-success">+ Add New Book</a>
        </div>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Author</th>
                    <th>Price (₹)</th>
                    <th>Qty</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td>
                        <?php echo $row['book_id']; ?>
                    </td>
                    <td>
                        <?php echo htmlspecialchars($row['book_title']); ?>
                    </td>
                    <td>
                        <?php echo htmlspecialchars($row['book_author']); ?>
                    </td>
                    <td>
                        <?php echo number_format($row['book_price'], 2); ?>
                    </td>
                    <td>
                        <?php echo $row['quantity']; ?>
                    </td>
                    <td>
                        <a href="update.php?id=<?php echo $row['book_id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                        <a href="delete.php?id=<?php echo $row['book_id']; ?>" class="btn btn-danger btn-sm"
                            onclick="return confirm('Delete this book?');">Delete</a>
                    </td>
                </tr>
                <?php
    endwhile; ?>
                <?php
else: ?>
                <tr>
                    <td colspan="6" style="text-align:center; padding:30px; color:#888;">No books found.</td>
                </tr>
                <?php
endif; ?>
            </tbody>
        </table>
    </div>
</body>

</html>
<?php $conn->close(); ?>