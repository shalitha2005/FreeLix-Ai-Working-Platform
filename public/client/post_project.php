<?php
session_start();
require_once '../../app/config/db_connect.php';

if (!isset($_SESSION['user_id']) || strtolower($_SESSION['role']) !== 'client') {
    header("Location: ../login.php");
    exit();
}

$message = '';
$msg_type = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $budget = trim($_POST['budget']);
    $clientID = $_SESSION['user_id'];
    $selected_skills = isset($_POST['skills']) ? $_POST['skills'] : [];

    if (empty($title) || empty($budget)) {
        $message = "Please fill all required fields.";
        $msg_type = "danger";
    } else {
       
        $sql = "{CALL sp_CreateProject(?, ?, ?, ?)}";
        $params = array($clientID, $title, $description, $budget);
        $stmt = sqlsrv_query($conn, $sql, $params);

        if ($stmt) {
            
            $getID = sqlsrv_query($conn, "SELECT MAX(ProjectID) as newID FROM Projects WHERE ClientID = ?", array($clientID));
            $rowID = sqlsrv_fetch_array($getID, SQLSRV_FETCH_ASSOC);
            $newProjectID = $rowID['newID'];

       
            if (!empty($selected_skills)) {
                foreach ($selected_skills as $skillID) {
                    $reqSql = "INSERT INTO ProjectRequirements (ProjectID, SkillID) VALUES (?, ?)";
                    sqlsrv_query($conn, $reqSql, array($newProjectID, $skillID));
                }
            }

            $message = "Project posted successfully!";
            $msg_type = "success";
        } else {
            $message = "Error posting project.";
            $msg_type = "danger";
        }
    }
}


$skillsSql = "SELECT * FROM AISkills ORDER BY SkillName ASC";
$skillsStmt = sqlsrv_query($conn, $skillsSql);

require_once '../../app/views/header.php';
require_once '../../app/views/sidebar.php';
?>

<h2>Post a New AI Project</h2>
<p style="color: #666; margin-bottom: 20px;">Describe your project requirements and let freelancers bid on it.</p>

<?php if ($message): ?>
    <div class="alert alert-<?php echo $msg_type; ?>"><?php echo $message; ?></div>
<?php endif; ?>

<div class="card" style="max-width: 800px;">
    <form method="POST" action="">
        <div class="form-group">
            <label>Project Title *</label>
            <input type="text" name="title" placeholder="e.g. Build a Customer Support Chatbot" required>
        </div>
        
        <div class="form-group">
            <label>Project Description</label>
            <textarea name="description" rows="5" style="width:100%; padding:10px; border:1px solid #ccc; border-radius:5px; font-family:inherit;"></textarea>
        </div>

        <div class="form-group">
            <label>Budget (LKR) *</label>
            <input type="number" name="budget" step="0.01" placeholder="e.g. 50000" required>
        </div>

        <div class="form-group">
            <label>Required AI Skills</label>
            
            <div class="skills-grid">
                <?php while($skill = sqlsrv_fetch_array($skillsStmt, SQLSRV_FETCH_ASSOC)): ?>
                    <label class="skill-checkbox">
                        <input type="checkbox" name="skills[]" value="<?php echo $skill['SkillID']; ?>">
                        <?php echo htmlspecialchars($skill['SkillName']); ?>
                    </label>
                <?php endwhile; ?>
            </div>
        </div>

        <button type="submit" class="btn btn-primary" style="margin-top: 20px;">Post Project</button>
    </form>
</div>

<?php require_once '../../app/views/footer.php'; ?>