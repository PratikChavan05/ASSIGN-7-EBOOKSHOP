<?php

include 'db_connect.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $stmt = $conn->prepare("DELETE FROM books WHERE book_id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        $stmt->close();
        $conn->close();
        header("Location: index.php?msg=Book deleted successfully!");
        exit;
    }
    else {
        $stmt->close();
        $conn->close();
        header("Location: index.php?msg=Error deleting book.");
        exit;
    }
}
else {
    header("Location: index.php");
    exit;
}
?>