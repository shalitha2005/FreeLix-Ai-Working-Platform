<?php
session_start();
require_once '../../app/config/db_connect.php';

if (!isset($_SESSION['user_id']) || strtolower($_SESSION['role']) !== 'freelancer') {
    header("Location: ../login.php");
    exit();
}

$message = '';
$msg_type = '';
$freelancerID = $_SESSION['user_id'];

// update in hourly rate
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_profile'])) {
    $bio = trim($_POST['bio']);
    $hourlyRate = trim($_POST['hourlyRate']);

    $sql = "UPDATE FreelancerProfiles SET Bio = ?, HourlyRate = ? WHERE UserID = ?";
    $params = array($bio, $hourlyRate, $freelancerID);
    $stmt = sqlsrv_query($conn, $sql, $params);

    if ($stmt) {
        $message = "Profile updated successfully!";
        $msg_type = "success";
    } else {
        $message = "Error updating profile.";
        $msg_type = "danger";
    }
}

// add new skill
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_skill'])) {
    $skillID = (int)$_POST['skillID'];

    // check that skill
    $checkSql = "SELECT * FROM FreelancerSkills fs 
                 JOIN FreelancerProfiles fp ON fs.ProfileID = fp.ProfileID 
                 WHERE fp.UserID = ? AND fs.SkillID = ?";
    $checkStmt = sqlsrv_query($conn, $checkSql, array($freelancerID, $skillID));

    if (sqlsrv_fetch_array($checkStmt, SQLSRV_FETCH_ASSOC)) {
        $message = "You already have this skill!";
        $msg_type = "danger";
    } else {

        $profSql = "SELECT ProfileID FROM FreelancerProfiles WHERE UserID = ?";
        $profStmt = sqlsrv_query($conn, $profSql, array($freelancerID));
        $profRow = sqlsrv_fetch_array($profStmt, SQLSRV_FETCH_ASSOC);

        if ($profRow) {
            $sql = "INSERT INTO FreelancerSkills (ProfileID, SkillID) VALUES (?, ?)";
            $stmt = sqlsrv_query($conn, $sql, array($profRow['ProfileID'], $skillID));
            if ($stmt) {
                $message = "Skill added successfully!";
                $msg_type = "success";
            }
        }
    }
}

if (isset($_GET['remove_skill'])) {
    $skillID = (int)$_GET['remove_skill'];
    
    $profSql = "SELECT ProfileID FROM FreelancerProfiles WHERE UserID = ?";
    $profStmt = sqlsrv_query($conn, $profSql, array($freelancerID));
    $profRow = sqlsrv_fetch_array($profStmt, SQLSRV_FETCH_ASSOC);

    if ($profRow) {
        $sql = "DELETE FROM FreelancerSkills WHERE ProfileID = ? AND SkillID = ?";
        sqlsrv_query($conn, $sql, array($profRow['ProfileID'], $skillID));
        $message = "Skill removed successfully!";
        $msg_type = "success";
    }
}


$profileSql = "SELECT * FROM FreelancerProfiles WHERE UserID = ?";
$profileStmt = sqlsrv_query($conn, $profileSql, array($freelancerID));
$profile = sqlsrv_fetch_array($profileStmt, SQLSRV_FETCH_ASSOC);


$mySkillsSql = "SELECT s.SkillID, s.SkillName FROM FreelancerSkills fs 
                JOIN AISkills s ON fs.SkillID = s.SkillID 
                JOIN FreelancerProfiles fp ON fs.ProfileID = fp.ProfileID 
                WHERE fp.UserID = ?";
$mySkillsStmt = sqlsrv_query($conn, $mySkillsSql, array($freelancerID));


$allSkillsSql = "SELECT * FROM AISkills ORDER BY SkillName";
$allSkillsStmt = sqlsrv_query($conn, $allSkillsSql);

require_once '../../app/views/header.php';
require_once '../../app/views/sidebar.php';
?>

<h2>My Profile & Skills</h2>
<p style="color: #666; margin-bottom: 20px;">Update your professional details and add the AI skills you specialize in.</p>

<?php if ($message): ?>
    <div class="alert alert-<?php echo $msg_type; ?>"><?php echo $message; ?></div>
<?php endif; ?>

<div class="content-grid">
    <!-- update profile-->
    <div class="card">
        <h3>Professional Overview</h3>
        <?php if ($profile): ?>
        <form method="POST" action="">
            <div class="form-group">
                <label>Bio / About Me</label>
                <textarea name="bio" rows="5" style="width:100%; padding:10px; border:1px solid #ccc; border-radius:5px;"><?php echo htmlspecialchars($profile['Bio']); ?></textarea>
            </div>
            <div class="form-group">
                <label>Hourly Rate (LKR)</label>
                <input type="number" name="hourlyRate" step="0.01" value="<?php echo $profile['HourlyRate']; ?>" required>
            </div>
            <button type="submit" name="update_profile" class="btn btn-primary">Update Profile</button>
        </form>
        <?php else: ?>
            <p>Error: Profile not found.</p>
        <?php endif; ?>
    </div>

    <!-- skill management-->
    <div class="card">
        <h3>My AI Skills</h3>
        >
        <div style="margin-bottom: 20px;">
            <?php 
            $hasSkills = false;
            while($skill = sqlsrv_fetch_array($mySkillsStmt, SQLSRV_FETCH_ASSOC)): 
                $hasSkills = true;
            ?>
                <span class="badge badge-manager" style="padding: 8px 12px; margin: 0 5px 5px 0; display:inline-block;">
                    <?php echo htmlspecialchars($skill['SkillName']); ?>
                    <a href="profile.php?remove_skill=<?php echo $skill['SkillID']; ?>" style="color: #dc3545; text-decoration: none; margin-left: 8px;" onclick="return confirm('Remove this skill?');">×</a>
                </span>
            <?php endwhile; ?>
            <?php if (!$hasSkills): ?>
                <p style="color: #999; font-size: 14px;">You haven't added any skills yet.</p>
            <?php endif; ?>
        </div>

        <!--add new skill-->
        <form method="POST" action="" style="border-top: 1px solid #eee; padding-top: 20px;">
            <div class="form-group">
                <label>Add a new skill</label>
                <select name="skillID" required style="width:100%; padding:10px; border:1px solid #ccc; border-radius:5px;">
                    <option value="">-- Select Skill --</option>
                    <?php while($all = sqlsrv_fetch_array($allSkillsStmt, SQLSRV_FETCH_ASSOC)): ?>
                        <option value="<?php echo $all['SkillID']; ?>"><?php echo htmlspecialchars($all['SkillName']); ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <button type="submit" name="add_skill" class="btn btn-primary">Add Skill</button>
        </form>
    </div>
</div>

<?php require_once '../../app/views/footer.php'; ?>