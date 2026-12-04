<?php
session_start();
require_once '../../app/config/db_connect.php';

if (!isset($_SESSION['user_id']) || strtolower($_SESSION['role']) !== 'admin') {
    header("Location: ../login.php");
    exit();
}

$message = '';
$msg_type = '';

// add new skill
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_skill'])) {
    $skillName = trim($_POST['skillName']);
    $description = trim($_POST['description']);

    if (empty($skillName)) {
        $message = "Skill name is required.";
        $msg_type = "danger";
    } else {
        // chechk now is have or not
        $checkSql = "SELECT SkillID FROM AISkills WHERE SkillName = ?";
        $checkStmt = sqlsrv_query($conn, $checkSql, array($skillName));
        
        if (sqlsrv_fetch_array($checkStmt, SQLSRV_FETCH_ASSOC)) {
            $message = "This skill already exists!";
            $msg_type = "danger";
        } else {
            $sql = "INSERT INTO AISkills (SkillName, Description) VALUES (?, ?)";
            $params = array($skillName, $description);
            $stmt = sqlsrv_query($conn, $sql, $params);

            if ($stmt) {
                $message = "Skill added successfully!";
                $msg_type = "success";
            } else {
                $message = "Error adding skill.";
                $msg_type = "danger";
            }
        }
    }
}


if (isset($_GET['delete_id'])) {
    $delete_id = (int)$_GET['delete_id'];
    
    // check that skill used on freelancer
    $checkUseSql = "SELECT COUNT(*) as cnt FROM FreelancerSkills WHERE SkillID = ?";
    $checkUseStmt = sqlsrv_query($conn, $checkUseSql, array($delete_id));
    $usage = sqlsrv_fetch_array($checkUseStmt, SQLSRV_FETCH_ASSOC);

    if ($usage['cnt'] > 0) {
        $message = "Cannot delete! This skill is assigned to one or more freelancers.";
        $msg_type = "danger";
    } else {
        $delSql = "DELETE FROM AISkills WHERE SkillID = ?";
        $delStmt = sqlsrv_query($conn, $delSql, array($delete_id));
        if ($delStmt) {
            $message = "Skill deleted successfully!";
            $msg_type = "success";
        }
    }
}

// get databse all skill
$skillsSql = "SELECT * FROM AISkills ORDER BY SkillName ASC";
$skillsStmt = sqlsrv_query($conn, $skillsSql);

require_once '../../app/views/header.php';
require_once '../../app/views/sidebar.php';
?>

<h2>Manage AI Skills</h2>
<p style="color: #666; margin-bottom: 20px;">Add, view, or remove AI skills available on the platform.</p>

<?php if ($message): ?>
    <div class="alert alert-<?php echo $msg_type; ?>"><?php echo $message; ?></div>
<?php endif; ?>

<div class="content-grid">
    <div class="card">
        <h3>AI Skill Categories</h3>
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Skill Name</th>
                    <th>Description</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = sqlsrv_fetch_array($skillsStmt, SQLSRV_FETCH_ASSOC)): ?>
                <tr>
                    <td><?php echo $row['SkillID']; ?></td>
                    <td><strong><?php echo htmlspecialchars($row['SkillName']); ?></strong></td>
                    <td><?php echo htmlspecialchars($row['Description']); ?></td>
                    <td>
                        <a href="manage_skills.php?delete_id=<?php echo $row['SkillID']; ?>" 
                           class="btn btn-danger btn-sm" 
                           onclick="return confirm('Are you sure you want to delete this skill?');">Delete</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>


    <div class="card">
        <h3>Add New Skill</h3>
        <form method="POST" action="">
            <div class="form-group">
                <label>Skill Name *</label>
                <input type="text" name="skillName" placeholder="e.g. Machine Learning" required>
            </div>
            <div class="form-group">
                <label>Description</label>
                <textarea name="description" rows="4" style="width:100%; padding:10px; border:1px solid #ccc; border-radius:5px; font-family:inherit;"></textarea>
            </div>
            <button type="submit" name="add_skill" class="btn btn-primary">Add Skill</button>
        </form>
    </div>
</div>

<?php require_once '../../app/views/footer.php'; ?>