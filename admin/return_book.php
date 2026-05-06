<?php
require_once '../includes/header.php';

// Handle return book form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $issue_id = intval($_POST['issue_id']);
    $return_date = $_POST['return_date'];
    
    // Validate inputs
    if (empty($issue_id) || empty($return_date)) {
        $error = "All fields are required.";
    } else {
        // Get issue details
        $get_issue = $conn->prepare("SELECT book_id, status FROM issued_books WHERE id = ?");
        $get_issue->bind_param("i", $issue_id);
        $get_issue->execute();
        $issue_result = $get_issue->get_result();
        $issue_data = $issue_result->fetch_assoc();
        $get_issue->close();
        
        if (!$issue_data) {
            $error = "Invalid issue record.";
        } elseif ($issue_data['status'] == 'returned') {
            $error = "This book has already been returned.";
        } else {
            // Update issue record using prepared statement
            $stmt = $conn->prepare("UPDATE issued_books SET return_date = ?, status = 'returned' WHERE id = ?");
            $stmt->bind_param("si", $return_date, $issue_id);
            
            if ($stmt->execute()) {
                // Increase available quantity
                $update_stmt = $conn->prepare("UPDATE books SET available_quantity = available_quantity + 1 WHERE id = ?");
                $update_stmt->bind_param("i", $issue_data['book_id']);
                $update_stmt->execute();
                $update_stmt->close();
                
                $success = "Book returned successfully!";
            } else {
                $error = "Error returning book: " . $conn->error;
            }
            $stmt->close();
        }
    }
}

// Get all currently issued books
$issued_query = "SELECT ib.*, b.title, s.name as student_name 
                FROM issued_books ib 
                JOIN books b ON ib.book_id = b.id 
                JOIN students s ON ib.student_id = s.id 
                WHERE ib.status = 'issued' 
                ORDER BY ib.issue_date DESC";
$issued_result = $conn->query($issued_query);
?>

<div class="container-fluid py-4">
    <h2 class="mb-4">
        <i class="bi bi-box-arrow-in-left"></i> Return Book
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
                        <label for="issue_id" class="form-label">Select Issued Book</label>
                        <select class="form-select" id="issue_id" name="issue_id" required>
                            <option value="">Select Book to Return</option>
                            <?php
                            if ($issued_result->num_rows > 0) {
                                while ($row = $issued_result->fetch_assoc()) {
                                    echo '<option value="' . $row['id'] . '">' . 
                                         htmlspecialchars($row['title']) . ' - ' . 
                                         htmlspecialchars($row['student_name']) . 
                                         ' (Issued: ' . htmlspecialchars($row['issue_date']) . 
                                         ', Due: ' . htmlspecialchars($row['return_date']) . ')</option>';
                                }
                            }
                            ?>
                        </select>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label for="return_date" class="form-label">Actual Return Date</label>
                        <input type="date" class="form-control" id="return_date" name="return_date" value="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                </div>
                
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-box-arrow-in-left"></i> Return Book
                    </button>
                    <a href="dashboard.php" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Back to Dashboard
                    </a>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Recently Returned Books -->
    <div class="card shadow mt-4">
        <div class="card-header bg-success">
            <h5 class="mb-0">
                <i class="bi bi-check-circle"></i> Recently Returned Books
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
                            <th>Return Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $returned_query = "SELECT ib.*, b.title, s.name as student_name 
                                        FROM issued_books ib 
                                        JOIN books b ON ib.book_id = b.id 
                                        JOIN students s ON ib.student_id = s.id 
                                        WHERE ib.status = 'returned' 
                                        ORDER BY ib.return_date DESC 
                                        LIMIT 10";
                        $returned_result = $conn->query($returned_query);
                        
                        if ($returned_result->num_rows > 0) {
                            while ($row = $returned_result->fetch_assoc()) {
                                echo '<tr>';
                                echo '<td>' . htmlspecialchars($row['title']) . '</td>';
                                echo '<td>' . htmlspecialchars($row['student_name']) . '</td>';
                                echo '<td>' . htmlspecialchars($row['issue_date']) . '</td>';
                                echo '<td>' . htmlspecialchars($row['return_date']) . '</td>';
                                echo '</tr>';
                            }
                        } else {
                            echo '<tr><td colspan="4" class="text-center">No returned books yet.</td></tr>';
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
