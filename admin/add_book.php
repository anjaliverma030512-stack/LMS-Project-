<?php
require_once '../includes/header.php';

// Handle add book form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = trim($_POST['title']);
    $author = trim($_POST['author']);
    $category = trim($_POST['category']);
    $isbn = trim($_POST['isbn']);
    $quantity = intval($_POST['quantity']);
    $added_date = date('Y-m-d');
    
    // Validate inputs
    if (empty($title) || empty($author) || empty($category) || empty($isbn) || $quantity <= 0) {
        $error = "All fields are required and quantity must be greater than 0.";
    } else {
        // Check if ISBN already exists
        $check_isbn = $conn->prepare("SELECT id FROM books WHERE isbn = ?");
        $check_isbn->bind_param("s", $isbn);
        $check_isbn->execute();
        $check_isbn->store_result();
        
        if ($check_isbn->num_rows > 0) {
            $error = "A book with this ISBN already exists.";
        } else {
            // Insert new book using prepared statement
            $stmt = $conn->prepare("INSERT INTO books (title, author, category, isbn, quantity, available_quantity, added_date) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssiis", $title, $author, $category, $isbn, $quantity, $quantity, $added_date);
            
            if ($stmt->execute()) {
                $success = "Book added successfully!";
            } else {
                $error = "Error adding book: " . $conn->error;
            }
            $stmt->close();
        }
        $check_isbn->close();
    }
}
?>

<div class="container-fluid py-4">
    <h2 class="mb-4">
        <i class="bi bi-plus-circle"></i> Add New Book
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
                        <input type="text" class="form-control" id="title" name="title" required>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label for="author" class="form-label">Author</label>
                        <input type="text" class="form-control" id="author" name="author" required>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="category" class="form-label">Category</label>
                        <select class="form-select" id="category" name="category" required>
                            <option value="">Select Category</option>
                            <option value="Fiction">Fiction</option>
                            <option value="Non-Fiction">Non-Fiction</option>
                            <option value="Science">Science</option>
                            <option value="Technology">Technology</option>
                            <option value="History">History</option>
                            <option value="Biography">Biography</option>
                            <option value="Education">Education</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label for="isbn" class="form-label">ISBN</label>
                        <input type="text" class="form-control" id="isbn" name="isbn" required>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="quantity" class="form-label">Quantity</label>
                        <input type="number" class="form-control" id="quantity" name="quantity" min="1" required>
                    </div>
                </div>
                
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-plus-circle"></i> Add Book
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
