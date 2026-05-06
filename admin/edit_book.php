<?php
require_once '../includes/header.php';

// Get book ID from URL
if (!isset($_GET['id'])) {
    header("Location: manage_books.php");
    exit();
}

$book_id = intval($_GET['id']);

// Handle update book form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = trim($_POST['title']);
    $author = trim($_POST['author']);
    $category = trim($_POST['category']);
    $isbn = trim($_POST['isbn']);
    $quantity = intval($_POST['quantity']);
    
    // Validate inputs
    if (empty($title) || empty($author) || empty($category) || empty($isbn) || $quantity <= 0) {
        $error = "All fields are required and quantity must be greater than 0.";
    } else {
        // Check if ISBN exists for another book
        $check_isbn = $conn->prepare("SELECT id FROM books WHERE isbn = ? AND id != ?");
        $check_isbn->bind_param("si", $isbn, $book_id);
        $check_isbn->execute();
        $check_isbn->store_result();
        
        if ($check_isbn->num_rows > 0) {
            $error = "A book with this ISBN already exists.";
        } else {
            // Get current available quantity
            $current_query = $conn->prepare("SELECT available_quantity, quantity FROM books WHERE id = ?");
            $current_query->bind_param("i", $book_id);
            $current_query->execute();
            $current_result = $current_query->get_result();
            $current_data = $current_result->fetch_assoc();
            $current_query->close();
            
            // Calculate new available quantity
            $issued_qty = $current_data['quantity'] - $current_data['available_quantity'];
            $new_available = $quantity - $issued_qty;
            
            if ($new_available < 0) {
                $error = "Cannot reduce quantity below currently issued books (" . $issued_qty . ").";
            } else {
                // Update book using prepared statement
                $stmt = $conn->prepare("UPDATE books SET title = ?, author = ?, category = ?, isbn = ?, quantity = ?, available_quantity = ? WHERE id = ?");
                $stmt->bind_param("ssssiii", $title, $author, $category, $isbn, $quantity, $new_available, $book_id);
                
                if ($stmt->execute()) {
                    $success = "Book updated successfully!";
                } else {
                    $error = "Error updating book: " . $conn->error;
                }
                $stmt->close();
            }
        }
        $check_isbn->close();
    }
}

// Get book details
$stmt = $conn->prepare("SELECT * FROM books WHERE id = ?");
$stmt->bind_param("i", $book_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    echo "<div class='alert alert-danger'>Book not found.</div>";
    require_once '../includes/footer.php';
    exit();
}

$book = $result->fetch_assoc();
$stmt->close();
?>

<div class="container-fluid py-4">
    <h2 class="mb-4">
        <i class="bi bi-pencil"></i> Edit Book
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
    
    <div class="card shadow">
        <div class="card-body">
            <form method="POST" action="">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="title" class="form-label">Book Title</label>
                        <input type="text" class="form-control" id="title" name="title" value="<?php echo htmlspecialchars($book['title']); ?>" required>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label for="author" class="form-label">Author</label>
                        <input type="text" class="form-control" id="author" name="author" value="<?php echo htmlspecialchars($book['author']); ?>" required>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="category" class="form-label">Category</label>
                        <select class="form-select" id="category" name="category" required>
                            <option value="">Select Category</option>
                            <option value="Fiction" <?php echo $book['category'] == 'Fiction' ? 'selected' : ''; ?>>Fiction</option>
                            <option value="Non-Fiction" <?php echo $book['category'] == 'Non-Fiction' ? 'selected' : ''; ?>>Non-Fiction</option>
                            <option value="Science" <?php echo $book['category'] == 'Science' ? 'selected' : ''; ?>>Science</option>
                            <option value="Technology" <?php echo $book['category'] == 'Technology' ? 'selected' : ''; ?>>Technology</option>
                            <option value="History" <?php echo $book['category'] == 'History' ? 'selected' : ''; ?>>History</option>
                            <option value="Biography" <?php echo $book['category'] == 'Biography' ? 'selected' : ''; ?>>Biography</option>
                            <option value="Education" <?php echo $book['category'] == 'Education' ? 'selected' : ''; ?>>Education</option>
                            <option value="Other" <?php echo $book['category'] == 'Other' ? 'selected' : ''; ?>>Other</option>
                        </select>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label for="isbn" class="form-label">ISBN</label>
                        <input type="text" class="form-control" id="isbn" name="isbn" value="<?php echo htmlspecialchars($book['isbn']); ?>" required>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="quantity" class="form-label">Quantity</label>
                        <input type="number" class="form-control" id="quantity" name="quantity" min="<?php echo ($book['quantity'] - $book['available_quantity']); ?>" value="<?php echo htmlspecialchars($book['quantity']); ?>" required>
                        <small class="text-muted">Currently issued: <?php echo ($book['quantity'] - $book['available_quantity']); ?></small>
                    </div>
                </div>
                
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle"></i> Update Book
                    </button>
                    <a href="manage_books.php" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Back to Books
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
