<?php
session_start();
require_once '../../app/config/db_connect.php';

if (!isset($_SESSION['user_id']) || strtolower($_SESSION['role']) !== 'client') {
    header("Location: ../login.php");
    exit();
}

$message = '';
$msg_type = '';
$clientID = $_SESSION['user_id'];


if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['accept_proposal'])) {
    $proposalID = (int)$_POST['proposalID'];
    $projectID = (int)$_POST['projectID'];
    $freelancerID = (int)$_POST['freelancerID'];

    // check that project unique client
    $verifySql = "SELECT ProjectID FROM Projects WHERE ProjectID = ? AND ClientID = ? AND Status = 'Open'";
    $verifyStmt = sqlsrv_query($conn, $verifySql, array($projectID, $clientID));
    
    if (sqlsrv_fetch_array($verifyStmt, SQLSRV_FETCH_ASSOC)) {

        $sql1 = "UPDATE Proposals SET Status = 'Accepted' WHERE ProposalID = ?";
        sqlsrv_query($conn, $sql1, array($proposalID));

        $sql2 = "UPDATE Proposals SET Status = 'Rejected' WHERE ProjectID = ? AND ProposalID != ?";
        sqlsrv_query($conn, $sql2, array($projectID, $proposalID));

        $sql3 = "INSERT INTO ProjectAssignments (ProjectID, FreelancerID) VALUES (?, ?)";
        $assignStmt = sqlsrv_query($conn, $sql3, array($projectID, $freelancerID));

        if ($assignStmt) {
            $message = "Proposal accepted! The project has been assigned. (Database Trigger updated the status to 'In Progress')";
            $msg_type = "success";
        } else {
            $message = "Error assigning project.";
            $msg_type = "danger";
        }
    } else {
        $message = "Invalid request or project is no longer open.";
        $msg_type = "danger";
    }
}

$sql = "SELECT p.ProjectID, p.Title AS ProjectTitle, 
               pr.ProposalID, pr.BidAmount, pr.CoverLetter, pr.Status AS ProposalStatus, pr.SubmittedDate,
               u.UserID AS FreelancerID, u.FullName AS FreelancerName, u.Email AS FreelancerEmail
        FROM Projects p
        JOIN Proposals pr ON p.ProjectID = pr.ProjectID
        JOIN Users u ON pr.FreelancerID = u.UserID
        WHERE p.ClientID = ?
        ORDER BY p.ProjectID DESC, pr.SubmittedDate DESC";
$stmt = sqlsrv_query($conn, $sql, array($clientID));

require_once '../../app/views/header.php';
require_once '../../app/views/sidebar.php';
?>

<h2>Review Proposals</h2>
<p style="color: #666; margin-bottom: 20px;">Review proposals submitted by freelancers for your projects.</p>

<?php if ($message): ?>
    <div class="alert alert-<?php echo $msg_type; ?>"><?php echo $message; ?></div>
<?php endif; ?>

<div class="card">
    <table class="data-table">
        <thead>
            <tr>
                <th>Project</th>
                <th>Freelancer</th>
                <th>Bid Amount</th>
                <th>Cover Letter</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $hasProposals = false;
            while($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)): 
                $hasProposals = true;
            ?>
            <tr>
                <td><strong><?php echo htmlspecialchars($row['ProjectTitle']); ?></strong></td>
                <td>
                    <?php echo htmlspecialchars($row['FreelancerName']); ?><br>
                    <small style="color:#666;"><?php echo htmlspecialchars($row['FreelancerEmail']); ?></small>
                </td>
                <td>LKR <?php echo number_format($row['BidAmount'], 2); ?></td>
                <td><small><?php echo nl2br(htmlspecialchars($row['CoverLetter'])); ?></small></td>
                <td>
                    <?php 
                        $badgeClass = 'badge-freelancer'; 
                        if ($row['ProposalStatus'] == 'Accepted') $badgeClass = 'badge-client'; 
                        if ($row['ProposalStatus'] == 'Rejected') $badgeClass = 'badge-admin'; 
                    ?>
                    <span class="badge <?php echo $badgeClass; ?>"><?php echo $row['ProposalStatus']; ?></span>
                </td>
                <td>
                    <?php if ($row['ProposalStatus'] == 'Pending'): ?>
                        <form method="POST" action="" style="display:inline;">
                            <input type="hidden" name="proposalID" value="<?php echo $row['ProposalID']; ?>">
                            <input type="hidden" name="projectID" value="<?php echo $row['ProjectID']; ?>">
                            <input type="hidden" name="freelancerID" value="<?php echo $row['FreelancerID']; ?>">
                            <button type="submit" name="accept_proposal" class="btn btn-primary btn-sm" onclick="return confirm('Are you sure you want to accept this proposal? All other proposals for this project will be rejected.');">Accept</button>
                        </form>
                    <?php else: ?>
                        <span style="color:#999; font-size:12px;">No actions</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endwhile; ?>

            <?php if (!$hasProposals): ?>
                <tr>
                    <td colspan="6" style="text-align: center; color: #999;">No proposals received yet.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require_once '../../app/views/footer.php'; ?>
