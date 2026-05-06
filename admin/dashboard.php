<?php
require_once '../includes/header.php';

// Get statistics from database
// Total books
$total_books_query = "SELECT COUNT(*) as count FROM books";
$total_books_result = $conn->query($total_books_query);
$total_books = $total_books_result->fetch_assoc()['count'];

// Total students
$total_students_query = "SELECT COUNT(*) as count FROM students";
$total_students_result = $conn->query($total_students_query);
$total_students = $total_students_result->fetch_assoc()['count'];

// Issued books count
$issued_books_query = "SELECT COUNT(*) as count FROM issued_books WHERE status = 'issued'";
$issued_books_result = $conn->query($issued_books_query);
$issued_books = $issued_books_result->fetch_assoc()['count'];

// Returned books count
$returned_books_query = "SELECT COUNT(*) as count FROM issued_books WHERE status = 'returned'";
$returned_books_result = $conn->query($returned_books_query);
$returned_books = $returned_books_result->fetch_assoc()['count'];

// Available books
$available_books_query = "SELECT SUM(available_quantity) as count FROM books";
$available_books_result = $conn->query($available_books_query);
$available_books = $available_books_result->fetch_assoc()['count'] ?? 0;
?>

<div class="container-fluid py-4">
    <h2 class="mb-4">
        <i class="bi bi-speedometer2"></i> Dashboard
    </h2>
    
    <!-- Statistics Cards -->
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white shadow">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="card-title">Total Books</h5>
                            <h2 class="mb-0"><?php echo $total_books; ?></h2>
                        </div>
                        <i class="bi bi-book fs-1 opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card bg-success text-white shadow">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="card-title">Total Students</h5>
                            <h2 class="mb-0"><?php echo $total_students; ?></h2>
                        </div>
                        <i class="bi bi-people fs-1 opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card bg-warning text-white shadow">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="card-title">Issued Books</h5>
                            <h2 class="mb-0"><?php echo $issued_books; ?></h2>
                        </div>
                        <i class="bi bi-box-arrow-right fs-1 opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card bg-info text-white shadow">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="card-title">Returned Books</h5>
                            <h2 class="mb-0"><?php echo $returned_books; ?></h2>
                        </div>
                        <i class="bi bi-box-arrow-in-left fs-1 opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Available Books Card -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card bg-secondary text-white shadow">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="card-title">Available Books</h5>
                            <h2 class="mb-0"><?php echo $available_books; ?></h2>
                        </div>
                        <i class="bi bi-book-check fs-1 opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Recent Activity -->
    <div class="row">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="bi bi-clock-history"></i> Recently Issued Books
                    </h5>
                </div>
                <div class="card-body">
                    <?php
                    $recent_issued_query = "SELECT ib.*, b.title, s.name as student_name 
                                          FROM issued_books ib 
                                          JOIN books b ON ib.book_id = b.id 
                                          JOIN students s ON ib.student_id = s.id 
                                          WHERE ib.status = 'issued' 
                                          ORDER BY ib.issue_date DESC 
                                          LIMIT 5";
                    $recent_issued_result = $conn->query($recent_issued_query);
                    
                    if ($recent_issued_result->num_rows > 0) {
                        echo '<table class="table table-sm">';
                        echo '<thead><tr><th>Book</th><th>Student</th><th>Issue Date</th></tr></thead>';
                        echo '<tbody>';
                        while ($row = $recent_issued_result->fetch_assoc()) {
                            echo '<tr>';
                            echo '<td>' . htmlspecialchars($row['title']) . '</td>';
                            echo '<td>' . htmlspecialchars($row['student_name']) . '</td>';
                            echo '<td>' . htmlspecialchars($row['issue_date']) . '</td>';
                            echo '</tr>';
                        }
                        echo '</tbody></table>';
                    } else {
                        echo '<p class="text-muted">No recently issued books.</p>';
                    }
                    ?>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">
                        <i class="bi bi-check-circle"></i> Recently Returned Books
                    </h5>
                </div>
                <div class="card-body">
                    <?php
                    $recent_returned_query = "SELECT ib.*, b.title, s.name as student_name 
                                             FROM issued_books ib 
                                             JOIN books b ON ib.book_id = b.id 
                                             JOIN students s ON ib.student_id = s.id 
                                             WHERE ib.status = 'returned' 
                                             ORDER BY ib.return_date DESC 
                                             LIMIT 5";
                    $recent_returned_result = $conn->query($recent_returned_query);
                    
                    if ($recent_returned_result->num_rows > 0) {
                        echo '<table class="table table-sm">';
                        echo '<thead><tr><th>Book</th><th>Student</th><th>Return Date</th></tr></thead>';
                        echo '<tbody>';
                        while ($row = $recent_returned_result->fetch_assoc()) {
                            echo '<tr>';
                            echo '<td>' . htmlspecialchars($row['title']) . '</td>';
                            echo '<td>' . htmlspecialchars($row['student_name']) . '</td>';
                            echo '<td>' . htmlspecialchars($row['return_date']) . '</td>';
                            echo '</tr>';
                        }
                        echo '</tbody></table>';
                    } else {
                        echo '<p class="text-muted">No recently returned books.</p>';
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
