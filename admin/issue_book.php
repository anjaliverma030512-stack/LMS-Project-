<?php
require_once '../includes/header.php';

// Handle issue book form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $book_id = intval($_POST['book_id']);
    $student_id = intval($_POST['student_id']);
    $issue_date = $_POST['issue_date'];
    $return_date = $_POST['return_date'];
    
    // Validate inputs
    if (empty($book_id) || empty($student_id) || empty($issue_date) || empty($return_date)) {
        $error = "All fields are required.";
    } elseif ($return_date <= $issue_date) {
        $error = "Return date must be after issue date.";
    } else {
        // Check if book is available
        $check_book = $conn->prepare("SELECT available_quantity FROM books WHERE id = ?");
        $check_book->bind_param("i", $book_id);
        $check_book->execute();
        $book_result = $check_book->get_result();
        $book_data = $book_result->fetch_assoc();
        $check_book->close();
        
        if ($book_data['available_quantity'] <= 0) {
            $error = "This book is not available for issue.";
        } else {
            // Insert issue record using prepared statement
            $stmt = $conn->prepare("INSERT INTO issued_books (book_id, student_id, issue_date, return_date, status) VALUES (?, ?, ?, ?, 'issued')");
            $stmt->bind_param("iiss", $book_id, $student_id, $issue_date, $return_date);
            
            if ($stmt->execute()) {
                // Decrease available quantity
                $update_stmt = $conn->prepare("UPDATE books SET available_quantity = available_quantity - 1 WHERE id = ?");
                $update_stmt->bind_param("i", $book_id);
                $update_stmt->execute();
                $update_stmt->close();
                
                $success = "Book issued successfully!";
            } else {
                $error = "Error issuing book: " . $conn->error;
            }
            $stmt->close();
        }
    }
}

// Get all available books
$books_query = "SELECT id, title, author, available_quantity FROM books WHERE available_quantity > 0 ORDER BY title";
$books_result = $conn->query($books_query);

// Get all students
$students_query = "SELECT id, name, email FROM students ORDER BY name";
$students_result = $conn->query($students_query);
?>

<div class="container-fluid py-4">
    <h2 class="mb-4">
        <i class="bi bi-box-arrow-right"></i> Issue Book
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
                        <label for="student_id" class="form-label">Select Student</label>
                        <select class="form-select" id="student_id" name="student_id" required>
                            <option value="">Select Student</option>
                            <?php
                            if ($students_result->num_rows > 0) {
                                while ($student = $students_result->fetch_assoc()) {
                                    echo '<option value="' . $student['id'] . '">' . 
                                         htmlspecialchars($student['name']) . ' (' . 
                                         htmlspecialchars($student['email']) . ')</option>';
                                }
                            }
                            ?>
                        </select>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label for="book_id" class="form-label">Select Book</label>
                        <select class="form-select" id="book_id" name="book_id" required>
                            <option value="">Select Book</option>
                            <?php
                            if ($books_result->num_rows > 0) {
                                while ($book = $books_result->fetch_assoc()) {
                                    echo '<option value="' . $book['id'] . '">' . 
                                         htmlspecialchars($book['title']) . ' by ' . 
                                         htmlspecialchars($book['author']) . ' (Available: ' . 
                                         $book['available_quantity'] . ')</option>';
                                }
                            }
                            ?>
                        </select>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="issue_date" class="form-label">Issue Date</label>
                        <input type="date" class="form-control" id="issue_date" name="issue_date" value="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label for="return_date" class="form-label">Expected Return Date</label>
                        <input type="date" class="form-control" id="return_date" name="return_date" required>
                    </div>
                </div>
                
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-box-arrow-right"></i> Issue Book
                    </button>
                    <a href="dashboard.php" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Back to Dashboard
                    </a>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Currently Issued Books -->
    <div class="card shadow mt-4">
        <div class="card-header bg-warning">
            <h5 class="mb-0">
                <i class="bi bi-book"></i> Currently Issued Books
            </h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>Book</th>
                            <th>Student</th>
                            <th>Issue Date</th>
                            <th>Expected Return</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $issued_query = "SELECT ib.*, b.title, s.name as student_name 
                                        FROM issued_books ib 
                                        JOIN books b ON ib.book_id = b.id 
                                        JOIN students s ON ib.student_id = s.id 
                                        WHERE ib.status = 'issued' 
                                        ORDER BY ib.issue_date DESC";
                        $issued_result = $conn->query($issued_query);
                        
                        if ($issued_result->num_rows > 0) {
                            while ($row = $issued_result->fetch_assoc()) {
                                echo '<tr>';
                                echo '<td>' . htmlspecialchars($row['title']) . '</td>';
                                echo '<td>' . htmlspecialchars($row['student_name']) . '</td>';
                                echo '<td>' . htmlspecialchars($row['issue_date']) . '</td>';
                                echo '<td>' . htmlspecialchars($row['return_date']) . '</td>';
                                echo '</tr>';
                            }
                        } else {
                            echo '<tr><td colspan="4" class="text-center">No books currently issued.</td></tr>';
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
