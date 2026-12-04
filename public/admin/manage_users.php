<?php
session_start();
require_once '../../app/config/db_connect.php';<?php
session_start();
require_once '../../app/config/db_connect.php';

if (!isset($_SESSION['user_id']) || strtolower($_SESSION['role']) !== 'admin') {
    header("Location: ../login.php");
    exit();
}

$message = '';
$msg_type = '';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_user'])) {
    $fullName = trim($_POST['fullName']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $role = trim($_POST['role']);
    $contact = trim($_POST['contact']);

    if (empty($fullName) || empty($email) || empty($password) || empty($role)) {
        $message = "Please fill all required fields.";
        $msg_type = "danger";
    } else {
        // check that email available or not
        $checkSql = "SELECT UserID FROM Users WHERE Email = ?";
        $checkStmt = sqlsrv_query($conn, $checkSql, array($email));
        
        if (sqlsrv_fetch_array($checkStmt, SQLSRV_FETCH_ASSOC)) {
            $message = "Email already exists!";
            $msg_type = "danger";
        } else {
            $sql = "INSERT INTO Users (FullName, Email, PasswordHash, UserRole, ContactNo) VALUES (?, ?, ?, ?, ?)";
            $params = array($fullName, $email, $password, $role, $contact);
            $stmt = sqlsrv_query($conn, $sql, $params);

            if ($stmt) {
                $message = "User added successfully!";
                $msg_type = "success";
            } else {
                $message = "Error adding user.";
                $msg_type = "danger";
            }
        }
    }
}

//i use this function for delete user
if (isset($_GET['delete_id'])) {
    $delete_id = (int)$_GET['delete_id'];
    if ($delete_id != $_SESSION['user_id']) { // 
        $delSql = "DELETE FROM Users WHERE UserID = ?";
        $delStmt = sqlsrv_query($conn, $delSql, array($delete_id));
        if ($delStmt) {
            $message = "User deleted successfully!";
            $msg_type = "success";
        }
    }
}

// get all users data
$usersSql = "SELECT * FROM Users ORDER BY CreatedAt DESC";
$usersStmt = sqlsrv_query($conn, $usersSql);


require_once '../../app/views/header.php';
require_once '../../app/views/sidebar.php';
?>

<h2>Manage Users</h2>
<p style="color: #666; margin-bottom: 20px;">View, add, or remove users from the Freelix platform.</p>

<?php if ($message): ?>
    <div class="alert alert-<?php echo $msg_type; ?>"><?php echo $message; ?></div>
<?php endif; ?>

<div class="content-grid">
    <div class="card">
        <h3>All Users</h3>
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Joined Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = sqlsrv_fetch_array($usersStmt, SQLSRV_FETCH_ASSOC)): ?>
                <tr>
                    <td><?php echo $row['UserID']; ?></td>
                    <td><?php echo htmlspecialchars($row['FullName']); ?></td>
                    <td><?php echo htmlspecialchars($row['Email']); ?></td>
                    <td>
                        <span class="badge badge-<?php echo strtolower($row['UserRole']); ?>">
                            <?php echo $row['UserRole']; ?>
                        </span>
                    </td>
                    <td><?php echo $row['CreatedAt']->format('Y-m-d'); ?></td>
                    <td>
                        <?php if($row['UserID'] != $_SESSION['user_id']): ?>
                            <a href="manage_users.php?delete_id=<?php echo $row['UserID']; ?>" 
                               class="btn btn-danger btn-sm" 
                               onclick="return confirm('Are you sure you want to delete this user?');">Delete</a>
                        <?php else: ?>
                            <span style="color:#999; font-size:12px;">(You)</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <div class="card">
        <h3>Add New User</h3>
        <form method="POST" action="">
            <div class="form-group">
                <label>Full Name *</label>
                <input type="text" name="fullName" required>
            </div>
            <div class="form-group">
                <label>Email *</label>
                <input type="email" name="email" required>
            </div>
            <div class="form-group">
                <label>Password *</label>
                <input type="text" name="password" required>
            </div>
            <div class="form-group">
                <label>Role *</label>
                <select name="role" required>
                    <option value="">-- Select Role --</option>
                    <option value="Client">Client</option>
                    <option value="Freelancer">Freelancer</option>
                    <option value="Manager">Manager</option>
                    <option value="Admin">Admin</option>
                </select>
            </div>
            <div class="form-group">
                <label>Contact No</label>
                <input type="text" name="contact">
            </div>
            <button type="submit" name="add_user" class="btn btn-primary">Add User</button>
        </form>
    </div>
</div>

<?php require_once '../../app/views/footer.php'; ?>

