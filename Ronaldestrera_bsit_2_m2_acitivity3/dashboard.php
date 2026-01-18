<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

include "db.php";

// Function to get remark based on Philippine 1.00–5.00 scale
function getRemark($grade) {
    if ($grade >= 1.00 && $grade <= 1.24) return "Excellent";
    if ($grade <= 1.49) return "Very Good";
    if ($grade <= 1.74) return "Good";
    if ($grade <= 1.99) return "Very Satisfactory";
    if ($grade <= 2.24) return "Satisfactory";
    if ($grade <= 2.49) return "Fairly Satisfactory";
    if ($grade <= 2.74) return "Fair";
    if ($grade <= 3.00) return "Passing";
    return "Failed";
}

// ---------- HANDLE STUDENT CRUD ----------

// Add student
if (isset($_POST['add_student'])) {
    $name   = trim($_POST['name']);
    $course = trim($_POST['course']);
    $stmt = $conn->prepare("INSERT INTO students (name, course) VALUES (?, ?)");
    $stmt->bind_param("ss", $name, $course);
    $stmt->execute();
    header("Location: dashboard.php" . (isset($_GET['search']) ? "?search=" . urlencode($_GET['search']) : ""));
    exit();
}

// Update student (this was missing proper redirect handling)
if (isset($_POST['update_student'])) {
    $id     = (int)$_POST['id'];
    $name   = trim($_POST['name']);
    $course = trim($_POST['course']);
    $stmt = $conn->prepare("UPDATE students SET name=?, course=? WHERE id=?");
    $stmt->bind_param("ssi", $name, $course, $id);
    $stmt->execute();
    header("Location: dashboard.php" . (isset($_GET['search']) ? "?search=" . urlencode($_GET['search']) : ""));
    exit();
}

// Delete student
if (isset($_GET['delete_student'])) {
    $id = (int)$_GET['delete_student'];
    $stmt = $conn->prepare("DELETE FROM students WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: dashboard.php" . (isset($_GET['search']) ? "?search=" . urlencode($_GET['search']) : ""));
    exit();
}

// Add grade
if (isset($_POST['add_grade'])) {
    $student_id = (int)$_POST['student_id'];
    $subject    = trim($_POST['subject']);
    $grade      = floatval($_POST['grade']);
    $stmt = $conn->prepare("INSERT INTO grades (student_id, subject, grade) VALUES (?, ?, ?)");
    $stmt->bind_param("isd", $student_id, $subject, $grade);
    $stmt->execute();
    header("Location: dashboard.php" . (isset($_GET['search']) ? "?search=" . urlencode($_GET['search']) : ""));
    exit();
}

// Delete grade
if (isset($_GET['delete_grade'])) {
    $id = (int)$_GET['delete_grade'];
    $stmt = $conn->prepare("DELETE FROM grades WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: dashboard.php" . (isset($_GET['search']) ? "?search=" . urlencode($_GET['search']) : ""));
    exit();
}

// Update grade
if (isset($_POST['update_grade'])) {
    $grade_id   = (int)$_POST['grade_id'];
    $subject    = trim($_POST['subject']);
    $grade      = floatval($_POST['grade']);
    $stmt = $conn->prepare("UPDATE grades SET subject=?, grade=? WHERE id=?");
    $stmt->bind_param("sdi", $subject, $grade, $grade_id);
    $stmt->execute();
    header("Location: dashboard.php" . (isset($_GET['search']) ? "?search=" . urlencode($_GET['search']) : ""));
    exit();
}

// Search logic
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$searchEsc = $conn->real_escape_string($search);

$where = "";
if ($search !== '') {
    $where = " WHERE id LIKE '%$searchEsc%' OR name LIKE '%$searchEsc%' OR course LIKE '%$searchEsc%' ";
}

$students = $conn->query("SELECT * FROM students $where ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Grading System - Dashboard</title>
    <style>
        /* Your existing CSS remains unchanged */
        * { margin:0; padding:0; box-sizing:border-box; }
        body { background:#0a0f1a; color:#d0f0ff; font-family:system-ui, sans-serif; line-height:1.5; padding:20px; }
        .dashboard-container { max-width:1200px; margin:0 auto; background:#111827; border-radius:12px; padding:28px; box-shadow:0 10px 30px rgba(0,0,0,0.6); }
        h1, h2 { color:#7df9ff; }
        h1 { font-size:2.1rem; margin-bottom:0.5rem; }
        .header { display:flex; justify-content:space-between; align-items:center; margin-bottom:32px; padding-bottom:16px; border-bottom:1px solid #7df9ff22; }
        .user-info { display:flex; align-items:center; gap:24px; font-size:1.05rem; }
        a.btn.logout { background:#ef4444; color:white; padding:8px 18px; border-radius:6px; text-decoration:none; font-weight:600; }
        a.btn.logout:hover { background:#dc2626; }
        .section { margin-bottom:48px; }
        .search-container { margin-bottom:24px; max-width:500px; }
        .search-form { display:flex; gap:10px; flex-wrap:wrap; }
        .search-form input { flex:1; min-width:220px; padding:12px 16px; background:#1f2937; border:1px solid #4b5563; color:#e5e7eb; border-radius:6px; font-size:1rem; }
        .search-form input:focus { border-color:#7df9ff; box-shadow:0 0 0 3px rgba(125,249,255,0.2); outline:none; }
        .search-form button { background:#7df9ff; color:#111827; border:none; padding:0 24px; border-radius:6px; font-weight:600; cursor:pointer; }
        .search-form button:hover { background:#5ee0ff; }
        .clear-search { background:#374151; color:#e5e7eb; padding:12px 20px; border-radius:6px; text-decoration:none; }
        .clear-search:hover { background:#4b5563; }
        .form-grid { display:grid; grid-template-columns:1fr 1fr auto; gap:16px; max-width:720px; }
        select, input { padding:12px 16px; background:#1f2937; border:1px solid #4b5563; color:#e5e7eb; border-radius:6px; font-size:1rem; }
        select:focus, input:focus { border-color:#7df9ff; box-shadow:0 0 0 3px rgba(125,249,255,0.2); outline:none; }
        button.btn.primary { background:#7df9ff; color:#111827; border:none; padding:12px 24px; border-radius:6px; font-weight:600; cursor:pointer; }
        button.btn.primary:hover { background:#5ee0ff; }
        button.btn.small { background:#7df9ff; color:#111827; border:none; padding:8px 16px; border-radius:6px; font-size:0.95rem; cursor:pointer; }
        button.btn.small:hover { background:#5ee0ff; }
        .table-wrapper { overflow-x:auto; border:1px solid #374151; border-radius:8px; }
        table { width:100%; min-width:1000px; border-collapse:collapse; }
        th { background:#1f2937; color:#7df9ff; text-align:left; padding:14px 16px; font-weight:600; text-transform:uppercase; font-size:0.85rem; letter-spacing:0.5px; }
        td { padding:14px 16px; border-top:1px solid #374151; vertical-align:top; }
        tr:hover { background:#1f2937; }
        .id-cell { width:70px; text-align:center; font-weight:bold; }
        .actions { white-space:nowrap; text-align:right; }
        .edit-link { color:#7df9ff; margin-right:12px; text-decoration:none; }
        .delete-link { color:#f87171; text-decoration:none; }
        .no-grades { color:#9ca3af; font-style:italic; margin:8px 0 20px 0; }
        .grade-item { margin:8px 0; display:flex; justify-content:space-between; align-items:center; padding-bottom:6px; border-bottom:1px dashed #4b5563; }
        .grade-item:last-child { border-bottom:none; }
        .delete-link.grade-delete { color:#f87171; font-weight:bold; margin-left:10px; }
        .grade-item.failed span { color:#f87171; font-weight:bold; }
        .add-grade-centered { margin-top:28px; display:flex; justify-content:center; }
        .add-grade-form { width:100%; max-width:480px; display:flex; flex-direction:column; align-items:center; gap:14px; }
        .add-grade-row { display:flex; width:100%; gap:12px; flex-wrap:wrap; justify-content:center; }
        .add-grade-row input[type="text"] { flex:3; min-width:180px; }
        .add-grade-row input[type="number"] { flex:1; max-width:120px; }
        .edit-grade-form { display:flex; gap:10px; flex-wrap:wrap; margin-top:8px; align-items:center; }
        .edit-grade-form input[type="text"] { flex:2; min-width:140px; }
        .edit-grade-form input[type="number"] { width:100px; }
        .edit-grade-form button { padding:6px 14px; font-size:0.9rem; }
        .back-link { display:block; margin:20px 0; color:#7df9ff; text-decoration:none; font-weight:500; }
        .back-link:hover { text-decoration:underline; }
        @media (max-width:768px) {
            .form-grid { grid-template-columns:1fr; }
            .add-grade-row, .edit-grade-form { flex-direction:column; }
            .add-grade-row input, .edit-grade-form input { width:100%; }
            .search-form input { min-width:100%; }
            .actions { text-align:center; }
        }
    </style>
</head>
<body class="dashboard">

<div class="dashboard-container">

    <div class="header">
        <h1>Student Grading System</h1>
        <div class="user-info">
            <span>Welcome, <strong><?= htmlspecialchars($_SESSION['user']) ?></strong>!</span>
            <a href="logout.php" class="btn logout">Logout</a>
        </div>
    </div>

    <!-- Add Student -->
    <section class="section add-student">
        <h2>Add New Student</h2>
        <form method="post" class="form-grid">
            <input type="text" name="name" placeholder="Student Name" required>
            <select name="course" required>
                <option value="" disabled selected>Select Course</option>
                <option value="BSIT">BSIT</option>
                <option value="BSHM">BSHM</option>
                <option value="BEED">BEED</option>
                <option value="BSBA">BSBA</option>
            </select>
            <button type="submit" name="add_student" class="btn primary">Add Student</button>
        </form>
    </section>

    <!-- Students List -->
    <section class="section students-list">
        <h2>Students List</h2>

        <div class="search-container">
            <form method="get" class="search-form">
                <input type="text" name="search" placeholder="Search by ID, Name or Course..." value="<?= htmlspecialchars($search) ?>">
                <button type="submit">Search</button>
                <?php if ($search !== ''): ?>
                    <a href="dashboard.php" class="clear-search">Clear</a>
                <?php endif; ?>
            </form>
        </div>

        <?php if ($students->num_rows === 0): ?>
            <p style="text-align:center; color:#9ca3af; padding:40px 0;">
                <?= $search ? "No students found matching '$search'" : "No students added yet." ?>
            </p>
        <?php else: ?>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Course</th>
                        <th>Grades & Remarks</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php while ($student = $students->fetch_assoc()): ?>
                    <tr>
                        <td class="id-cell"><?= $student['id'] ?></td>
                        <td><?= htmlspecialchars($student['name']) ?></td>
                        <td><?= htmlspecialchars($student['course']) ?></td>

                        <td class="grades-column">
                            <?php
                            $grades = $conn->query("SELECT * FROM grades WHERE student_id = " . $student['id']);
                            if ($grades->num_rows === 0) {
                                echo "<div class='no-grades'>No grades yet</div>";
                            } else {
                                while ($g = $grades->fetch_assoc()) {
                                    $remark = getRemark($g['grade']);
                                    $failedClass = ($remark === 'Failed') ? ' class="failed"' : '';
                                    echo "<div class='grade-item'$failedClass>";
                                    echo "<span>" . htmlspecialchars($g['subject']) . ": " 
                                       . number_format($g['grade'], 2) 
                                       . " - <strong>$remark</strong></span>";
                                    echo "<a href='?edit_grade=" . $g['id'] . "' class='edit-link' style='margin-left:12px;'>Edit</a>";
                                    echo "<a href='?delete_grade=" . $g['id'] . ($search ? "&search=" . urlencode($search) : "") . "' class='delete-link grade-delete' onclick='return confirm(\"Delete this grade?\")'>[x]</a>";
                                    echo "</div>";
                                }
                            }
                            ?>

                            <div class="add-grade-centered">
                                <form method="post" class="add-grade-form">
                                    <input type="hidden" name="student_id" value="<?= $student['id'] ?>">
                                    <div class="add-grade-row">
                                        <input type="text" name="subject" placeholder="Subject" required>
                                        <input type="number" step="0.25" min="1.00" max="5.00" name="grade" placeholder="Grade (1.00-5.00)" required>
                                    </div>
                                    <button type="submit" name="add_grade" class="btn small">Add Grade</button>
                                </form>
                            </div>
                        </td>

                        <td class="actions">
                            <!-- Edit on left, Delete on right -->
                            <a href="?edit_student=<?= $student['id'] . ($search ? "&search=" . urlencode($search) : "") ?>" class="edit-link">Edit</a> |
                            <a href="?delete_student=<?= $student['id'] . ($search ? "&search=" . urlencode($search) : "") ?>" class="delete-link" onclick="return confirm('Delete this student and all grades?');">Delete</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </section>

    <!-- Edit Student Form -->
    <?php if (isset($_GET['edit_student'])):
        $id = (int)$_GET['edit_student'];
        $stmt = $conn->prepare("SELECT * FROM students WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $edit = $stmt->get_result()->fetch_assoc();
        if ($edit):
    ?>
    <section class="section edit-student">
        <h2>Edit Student</h2>
        <p><a href="dashboard.php<?= $search ? '?search=' . urlencode($search) : '' ?>" class="back-link">← Back to List</a></p>
        <form method="post" class="form-grid">
            <input type="hidden" name="id" value="<?= $edit['id'] ?>">
            <input type="text" name="name" value="<?= htmlspecialchars($edit['name']) ?>" required placeholder="Student Name">
            <select name="course" required>
                <option value="BSIT"  <?= $edit['course'] === 'BSIT' ? 'selected' : '' ?>>BSIT</option>
                <option value="BSHM"  <?= $edit['course'] === 'BSHM' ? 'selected' : '' ?>>BSHM</option>
                <option value="BEED"  <?= $edit['course'] === 'BEED' ? 'selected' : '' ?>>BEED</option>
                <option value="BSBA"  <?= $edit['course'] === 'BSBA' ? 'selected' : '' ?>>BSBA</option>
            </select>
            <div style="display:flex; gap:12px;">
                <button type="submit" name="update_student" class="btn primary">Update Student</button>
                <a href="dashboard.php<?= $search ? '?search=' . urlencode($search) : '' ?>" style="background:#374151; color:#e5e7eb; padding:12px 24px; border-radius:6px; text-decoration:none;">Cancel</a>
            </div>
        </form>
    </section>
    <?php endif; endif; ?>

    <!-- Edit Grade Form -->
    <?php if (isset($_GET['edit_grade'])):
        $grade_id = (int)$_GET['edit_grade'];
        $stmt = $conn->prepare("SELECT * FROM grades WHERE id = ?");
        $stmt->bind_param("i", $grade_id);
        $stmt->execute();
        $grade = $stmt->get_result()->fetch_assoc();
        if ($grade):
    ?>
    <section class="section edit-grade">
        <h2>Edit Grade</h2>
        <p><a href="dashboard.php<?= $search ? '?search=' . urlencode($search) : '' ?>" class="back-link">← Back to List</a></p>
        <form method="post" class="form-grid" style="max-width:600px;">
            <input type="hidden" name="grade_id" value="<?= $grade['id'] ?>">
            <input type="text" name="subject" value="<?= htmlspecialchars($grade['subject']) ?>" required placeholder="Subject">
            <input type="number" step="0.25" min="1.00" max="5.00" name="grade" value="<?= $grade['grade'] ?>" required placeholder="Grade (1.00-5.00)">
            <div style="display:flex; gap:12px;">
                <button type="submit" name="update_grade" class="btn primary">Update Grade</button>
                <a href="dashboard.php<?= $search ? '?search=' . urlencode($search) : '' ?>" style="background:#374151; color:#e5e7eb; padding:12px 24px; border-radius:6px; text-decoration:none;">Cancel</a>
            </div>
        </form>
    </section>
    <?php endif; endif; ?>

</div>

</body>
</html>