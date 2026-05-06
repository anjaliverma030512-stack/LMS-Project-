<?php
require_once '../includes/header.php';

// Get issued books
$issued_query = "SELECT ib.*, b.title, b.author, s.name as student_name 
                FROM issued_books ib 
                JOIN books b ON ib.book_id = b.id 
                JOIN students s ON ib.student_id = s.id 
                WHERE ib.status = 'issued' 
                ORDER BY ib.issue_date DESC";
$issued_result = $conn->query($issued_query);

// Get returned books
$returned_query = "SELECT ib.*, b.title, b.author, s.name as student_name 
                  FROM issued_books ib 
                  JOIN books b ON ib.book_id = b.id 
                  JOIN students s ON ib.student_id = s.id 
                  WHERE ib.status = 'returned' 
                  ORDER BY ib.return_date DESC";
$returned_result = $conn->query($returned_query);

// Get overdue books (return date passed and still issued)
$today = date('Y-m-d');
$overdue_query = "SELECT ib.*, b.title, b.author, s.name as student_name 
                 FROM issued_books ib 
                 JOIN books b ON ib.book_id = b.id 
                 JOIN students s ON ib.student_id = s.id 
                 WHERE ib.status = 'issued' AND ib.return_date < ? 
                 ORDER BY ib.return_date ASC";
$overdue_stmt = $conn->prepare($overdue_query);
$overdue_stmt->bind_param("s", $today);
$overdue_stmt->execute();
$overdue_result = $overdue_stmt->get_result();
?>

<div class="container-fluid py-4">
    <h2 class="mb-4">
        <i class="bi bi-file-earmark-text"></i> Reports
    </h2>
    
    <!-- Tabs -->
    <ul class="nav nav-tabs mb-4" id="reportsTab" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="issued-tab" data-bs-toggle="tab" data-bs-target="#issued" type="button">
                <i class="bi bi-box-arrow-right"></i> Issued Books
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="returned-tab" data-bs-toggle="tab" data-bs-target="#returned" type="button">
                <i class="bi bi-box-arrow-in-left"></i> Returned Books
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="overdue-tab" data-bs-toggle="tab" data-bs-target="#overdue" type="button">
                <i class="bi bi-exclamation-triangle"></i> Overdue Books
            </button>
        </li>
    </ul>
    
    <!-- Tab Content -->
    <div class="tab-content" id="reportsTabContent">
        <!-- Issued Books Tab -->
        <div class="tab-pane fade show active" id="issued" role="tabpanel">
            <div class="card shadow">
                <div class="card-header bg-warning">
                    <h5 class="mb-0">
                        <i class="bi bi-box-arrow-right"></i> Currently Issued Books
                        <span class="badge bg-white text-dark ms-2"><?php echo $issued_result->num_rows; ?></span>
                    </h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Book Title</th>
                                    <th>Author</th>
                                    <th>Student</th>
                                    <th>Issue Date</th>
                                    <th>Due Date</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                if ($issued_result->num_rows > 0) {
                                    while ($row = $issued_result->fetch_assoc()) {
                                        $is_overdue = $row['return_date'] < $today;
                                        echo '<tr class="' . ($is_overdue ? 'table-danger' : '') . '">';
                                        echo '<td>' . htmlspecialchars($row['id']) . '</td>';
                                        echo '<td>' . htmlspecialchars($row['title']) . '</td>';
                                        echo '<td>' . htmlspecialchars($row['author']) . '</td>';
                                        echo '<td>' . htmlspecialchars($row['student_name']) . '</td>';
                                        echo '<td>' . htmlspecialchars($row['issue_date']) . '</td>';
                                        echo '<td>' . htmlspecialchars($row['return_date']) . '</td>';
                                        echo '<td>';
                                        if ($is_overdue) {
                                            echo '<span class="badge bg-danger">Overdue</span>';
                                        } else {
                                            echo '<span class="badge bg-warning text-dark">Issued</span>';
                                        }
                                        echo '</td>';
                                        echo '</tr>';
                                    }
                                } else {
                                    echo '<tr><td colspan="7" class="text-center">No books currently issued.</td></tr>';
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Returned Books Tab -->
        <div class="tab-pane fade" id="returned" role="tabpanel">
            <div class="card shadow">
                <div class="card-header bg-success">
                    <h5 class="mb-0">
                        <i class="bi bi-box-arrow-in-left"></i> Returned Books
                        <span class="badge bg-white text-dark ms-2"><?php echo $returned_result->num_rows; ?></span>
                    </h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Book Title</th>
                                    <th>Author</th>
                                    <th>Student</th>
                                    <th>Issue Date</th>
                                    <th>Return Date</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                if ($returned_result->num_rows > 0) {
                                    while ($row = $returned_result->fetch_assoc()) {
                                        echo '<tr>';
                                        echo '<td>' . htmlspecialchars($row['id']) . '</td>';
                                        echo '<td>' . htmlspecialchars($row['title']) . '</td>';
                                        echo '<td>' . htmlspecialchars($row['author']) . '</td>';
                                        echo '<td>' . htmlspecialchars($row['student_name']) . '</td>';
                                        echo '<td>' . htmlspecialchars($row['issue_date']) . '</td>';
                                        echo '<td>' . htmlspecialchars($row['return_date']) . '</td>';
                                        echo '<td><span class="badge bg-success">Returned</span></td>';
                                        echo '</tr>';
                                    }
                                } else {
                                    echo '<tr><td colspan="7" class="text-center">No returned books yet.</td></tr>';
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Overdue Books Tab -->
        <div class="tab-pane fade" id="overdue" role="tabpanel">
            <div class="card shadow">
                <div class="card-header bg-danger">
                    <h5 class="mb-0">
                        <i class="bi bi-exclamation-triangle"></i> Overdue Books
                        <span class="badge bg-white text-dark ms-2"><?php echo $overdue_result->num_rows; ?></span>
                    </h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Book Title</th>
                                    <th>Author</th>
                                    <th>Student</th>
                                    <th>Issue Date</th>
                                    <th>Due Date</th>
                                    <th>Days Overdue</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                if ($overdue_result->num_rows > 0) {
                                    while ($row = $overdue_result->fetch_assoc()) {
                                        $due_date = new DateTime($row['return_date']);
                                        $today_date = new DateTime($today);
                                        $days_overdue = $today_date->diff($due_date)->days;
                                        
                                        echo '<tr class="table-danger">';
                                        echo '<td>' . htmlspecialchars($row['id']) . '</td>';
                                        echo '<td>' . htmlspecialchars($row['title']) . '</td>';
                                        echo '<td>' . htmlspecialchars($row['author']) . '</td>';
                                        echo '<td>' . htmlspecialchars($row['student_name']) . '</td>';
                                        echo '<td>' . htmlspecialchars($row['issue_date']) . '</td>';
                                        echo '<td>' . htmlspecialchars($row['return_date']) . '</td>';
                                        echo '<td><strong>' . $days_overdue . ' days</strong></td>';
                                        echo '</tr>';
                                    }
                                } else {
                                    echo '<tr><td colspan="7" class="text-center">No overdue books. Great job!</td></tr>';
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php 
$overdue_stmt->close();
require_once '../includes/footer.php'; 
?>
