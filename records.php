<?php
//session_start();
include("includes/auth_check.php");
include("config/db.php");

checkLogin();
checkActive();
checkRole(['admin', 'analyst']); // Viewer NOT allowed

// Filters
$type = $_GET['type'] ?? '';
$category = $_GET['category'] ?? '';

// Query with filters
$query = "SELECT * FROM records WHERE 1=1";

if ($type) {
    $query .= " AND type = '" . $conn->real_escape_string($type) . "'";
}

if ($category) {
    $query .= " AND category LIKE '%" . $conn->real_escape_string($category) . "%'";
}

$query .= " ORDER BY date DESC";

$res = $conn->query($query);
?>

<!DOCTYPE html>
<html>
<head>
<title>Records</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-5">

<h3>Records</h3>

<!-- FILTER FORM -->
<form method="GET" class="row mb-3">
    <div class="col">
        <select name="type" class="form-control">
            <option value="">All Types</option>
            <option value="income" <?= ($type=='income')?'selected':'' ?>>Income</option>
            <option value="expense" <?= ($type=='expense')?'selected':'' ?>>Expense</option>
        </select>
    </div>

    <div class="col">
        <input type="text" name="category" value="<?= htmlspecialchars($category) ?>" class="form-control" placeholder="Category">
    </div>

    <div class="col">
        <button class="btn btn-primary">Filter</button>
    </div>
</form>

<table class="table table-bordered table-striped">
<tr>
    <th>ID</th>
    <th>Amount</th>
    <th>Type</th>
    <th>Category</th>
    <th>Date</th>
    <?php if ($_SESSION['user']['role'] == 'admin'): ?>
        <th>Actions</th>
    <?php endif; ?>
</tr>

<?php if ($res && $res->num_rows > 0): ?>
    <?php while($r = $res->fetch_assoc()): ?>
    <tr>
        <td><?= $r['id'] ?></td>
        <td><?= $r['amount'] ?></td>
        <td><?= ucfirst($r['type']) ?></td>
        <td><?= htmlspecialchars($r['category']) ?></td>
        <td><?= $r['date'] ?></td>

        <?php if ($_SESSION['user']['role'] == 'admin'): ?>
        <td>
            <a href="edit_record.php?id=<?= $r['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
            <a href="delete_record.php?id=<?= $r['id'] ?>" class="btn btn-sm btn-danger"
               onclick="return confirm('Are you sure?')">Delete</a>
        </td>
        <?php endif; ?>
    </tr>
    <?php endwhile; ?>
<?php else: ?>
<tr>
    <td colspan="6" class="text-center">No records found</td>
</tr>
<?php endif; ?>

</table>

<a href="dashboard.php" class="btn btn-secondary">Back</a>

</body>
</html>