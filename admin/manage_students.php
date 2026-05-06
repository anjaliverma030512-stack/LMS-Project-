<?php
require_once '../includes/header.php';

// Handle delete student
if (isset($_GET['delete'])) {
    $student_id = intval($_GET['delete']);
    
    // Check if student has issued books
    $check_issued = $conn->prepare("SELECT COUNT(*) as count FROM issued_books WHERE student_id = ? AND status = 'issued'");
    $check_issued->bind_param("i", $student_id);
    $check_issued->execute();
    $result = $check_issued->get_result();
    $issued_count = $result->fetch_assoc()['count'];
    $check_issued->close();
    
    if ($issued_count > 0) {
        $error = "Cannot delete student. They have currently issued books.";
    } else {
        // Delete student using prepared statement
        $stmt = $conn->prepare("DELETE FROM students WHERE id = ?");
        $stmt->bind_param("i", $student_id);
        
        if ($stmt->execute()) {
            $success = "Student deleted successfully!";
        } else {
            $error = "Error deleting student: " . $conn->error;
        }
        $stmt->close();
    }
}

// Handle search
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

// Build query based on search
if ($search) {
    $query = "SELECT * FROM students WHERE name LIKE ? OR email LIKE ? OR phone LIKE ?";
    $search_param = "%$search%";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("sss", $search_param, $search_param, $search_param);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $query = "SELECT * FROM students ORDER BY created_at DESC";
    $result = $conn->query($query);
}
?>

<div class="container-fluid py-4">
    <h2 class="mb-4">
        <i class="bi bi-people"></i> Manage Students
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
                <input type="text" class="form-control" name="search" placeholder="Search students..." value="<?php echo htmlspecialchars($search); ?>">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-search"></i> Search
                </button>
                <?php if ($search): ?>
                    <a href="manage_students.php" class="btn btn-secondary">
                        <i class="bi bi-x-circle"></i> Clear
                    </a>
                <?php endif; ?>
            </form>
        </div>
        <div class="col-md-6 text-end">
            <a href="add_student.php" class="btn btn-success">
                <i class="bi bi-person-plus"></i> Add New Student
            </a>
        </div>
    </div>
    
    <!-- Students Table -->
    <div class="card shadow">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Registered Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if ($result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                echo '<tr>';
                                echo '<td>' . htmlspecialchars($row['id']) . '</td>';
                                echo '<td>' . htmlspecialchars($row['name']) . '</td>';
                                echo '<td>' . htmlspecialchars($row['email']) . '</td>';
                                echo '<td>' . htmlspecialchars($row['phone']) . '</td>';
                                echo '<td>' . htmlspecialchars($row['created_at']) . '</td>';
                                echo '<td>';
                                echo '<a href="manage_students.php?delete=' . $row['id'] . '" class="btn btn-sm btn-danger" onclick="return confirm(\'Are you sure you want to delete this student?\')">';
                                echo '<i class="bi bi-trash"></i> Delete';
                                echo '</a>';
                                echo '</td>';
                                echo '</tr>';
                            }
                        } else {
                            echo '<tr><td colspan="6" class="text-center">No students found.</td></tr>';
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
