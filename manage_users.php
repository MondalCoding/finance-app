<?php
include("includes/auth_check.php");
include("config/db.php");

checkLogin();
checkActive();
checkRole(['admin']);

// ================= HANDLE ROLE UPDATE =================
if (isset($_POST['update_role'])) {
    $id = $_POST['user_id'];
    $role = $_POST['role'];
    $status = $_POST['status'];

    $stmt = $conn->prepare("UPDATE users SET role=?, status=? WHERE id=?");
    $stmt->bind_param("ssi", $role, $status, $id);
    $stmt->execute();

    header("Location: manage_users.php");
    exit();
}

// ================= HANDLE DELETE =================
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];

    // Prevent admin from deleting themselves
    if ($id == $_SESSION['user']['id']) {
        die("You cannot delete your own account!");
    }

    $stmt = $conn->prepare("DELETE FROM users WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    header("Location: manage_users.php");
    exit();
}

// ================= FETCH USERS =================
$res = $conn->query("SELECT * FROM users");
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Users</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-5">

<h3>User Management</h3>

<table class="table table-bordered table-striped">
<tr>
    <th>Name</th>
    <th>Email</th>
    <th>Role</th>
    <th>Status</th>
    <th>Actions</th>
</tr>

<?php while($u = $res->fetch_assoc()) { ?>
<tr>

<form method="POST">

<td><?= htmlspecialchars($u['name']) ?></td>
<td><?= htmlspecialchars($u['email']) ?></td>

<td>
    <select name="role" class="form-control">
        <option value="viewer" <?= ($u['role']=='viewer')?'selected':'' ?>>Viewer</option>
        <option value="analyst" <?= ($u['role']=='analyst')?'selected':'' ?>>Analyst</option>
        <option value="admin" <?= ($u['role']=='admin')?'selected':'' ?>>Admin</option>
    </select>
</td>

<td>
    <select name="status" class="form-control">
        <option value="active" <?= ($u['status']=='active')?'selected':'' ?>>Active</option>
        <option value="inactive" <?= ($u['status']=='inactive')?'selected':'' ?>>Inactive</option>
    </select>
</td>

<td>
    <input type="hidden" name="user_id" value="<?= $u['id'] ?>">

    <button type="submit" name="update_role" class="btn btn-sm btn-primary">
        Update
    </button>

    <?php if ($u['id'] != $_SESSION['user']['id']) { ?>
        <a href="manage_users.php?delete=<?= $u['id'] ?>"
           class="btn btn-sm btn-danger"
           onclick="return confirm('Delete this user?')">
           Delete
        </a>
    <?php } else { ?>
        <span class="text-muted">Self</span>
    <?php } ?>

</td>

</form>

</tr>
<?php } ?>

</table>

<a href="dashboard.php" class="btn btn-secondary">Back</a>

</body>
</html>