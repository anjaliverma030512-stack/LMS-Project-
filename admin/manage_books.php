<?php
require_once '../includes/header.php';

// Handle delete book
if (isset($_GET['delete'])) {
    $book_id = intval($_GET['delete']);
    
    // Check if book is issued
    $check_issued = $conn->prepare("SELECT COUNT(*) as count FROM issued_books WHERE book_id = ? AND status = 'issued'");
    $check_issued->bind_param("i", $book_id);
    $check_issued->execute();
    $result = $check_issued->get_result();
    $issued_count = $result->fetch_assoc()['count'];
    $check_issued->close();
    
    if ($issued_count > 0) {
        $error = "Cannot delete book. It is currently issued to a student.";
    } else {
        // Delete book using prepared statement
        $stmt = $conn->prepare("DELETE FROM books WHERE id = ?");
        $stmt->bind_param("i", $book_id);
        
        if ($stmt->execute()) {
            $success = "Book deleted successfully!";
        } else {
            $error = "Error deleting book: " . $conn->error;
        }
        $stmt->close();
    }
}

// Handle search
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

// Build query based on search
if ($search) {
    $query = "SELECT * FROM books WHERE title LIKE ? OR author LIKE ? OR isbn LIKE ? OR category LIKE ?";
    $search_param = "%$search%";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ssss", $search_param, $search_param, $search_param, $search_param);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $query = "SELECT * FROM books ORDER BY added_date DESC";
    $result = $conn->query($query);
}
?>

<div class="container-fluid py-4">
    <h2 class="mb-4">
        <i class="bi bi-book"></i> Manage Books
    </h2>
    
    <?php if (isset($error)): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?php echo htmlspecialchars($error); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    
    <?php if (isset($success)): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?php echo htmlspecialchars($success); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    
    <!-- Search and Add Button -->
    <div class="row mb-4">
        <div class="col-md-6">
            <form method="GET" action="" class="d-flex gap-2">
                <input type="text" class="form-control" name="search" placeholder="Search books..." value="<?php echo htmlspecialchars($search); ?>">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-search"></i> Search
                </button>
                <?php if ($search): ?>
                    <a href="manage_books.php" class="btn btn-secondary">
                        <i class="bi bi-x-circle"></i> Clear
                    </a>
                <?php endif; ?>
            </form>
        </div>
        <div class="col-md-6 text-end">
            <a href="add_book.php" class="btn btn-success">
                <i class="bi bi-plus-circle"></i> Add New Book
            </a>
        </div>
    </div>
    
    <!-- Books Table -->
    <div class="card shadow">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Title</th>
                            <th>Author</th>
                            <th>Category</th>
                            <th>ISBN</th>
                            <th>Total Qty</th>
                            <th>Available</th>
                            <th>Added Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if ($result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                echo '<tr>';
                                echo '<td>' . htmlspecialchars($row['id']) . '</td>';
                                echo '<td>' . htmlspecialchars($row['title']) . '</td>';
                                echo '<td>' . htmlspecialchars($row['author']) . '</td>';
                                echo '<td>' . htmlspecialchars($row['category']) . '</td>';
                                echo '<td>' . htmlspecialchars($row['isbn']) . '</td>';
                                echo '<td>' . htmlspecialchars($row['quantity']) . '</td>';
                                echo '<td>' . htmlspecialchars($row['available_quantity']) . '</td>';
                                echo '<td>' . htmlspecialchars($row['added_date']) . '</td>';
                                echo '<td>';
                                echo '<a href="edit_book.php?id=' . $row['id'] . '" class="btn btn-sm btn-primary me-1">';
                                echo '<i class="bi bi-pencil"></i> Edit';
                                echo '</a>';
                                echo '<a href="manage_books.php?delete=' . $row['id'] . '" class="btn btn-sm btn-danger" onclick="return confirm(\'Are you sure you want to delete this book?\')">';
                                echo '<i class="bi bi-trash"></i> Delete';
                                echo '</a>';
                                echo '</td>';
                                echo '</tr>';
                            }
                        } else {
                            echo '<tr><td colspan="9" class="text-center">No books found.</td></tr>';
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php 
if (isset($stmt)) {
    $stmt->close();
}
require_once '../includes/footer.php'; 
?>
