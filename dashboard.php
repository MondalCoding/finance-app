<?php
include("includes/auth_check.php");
include("config/db.php");

checkLogin();
checkActive();

$user = $_SESSION['user'];
$role = $user['role'];

$income = $conn->query("SELECT SUM(amount) as t FROM records")->fetch_assoc()['t'] ?? 0;
$expense = $conn->query("SELECT SUM(amount) as t FROM records WHERE type='expense'")->fetch_assoc()['t'] ?? 0;
$balance = $income - $expense;
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-4">

<!-- TOP BAR -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3>Dashboard</h3>

    <a href="logout.php" class="btn btn-danger">
        Logout
    </a>
</div>

<p class="mb-4">
    Welcome <strong><?= htmlspecialchars($user['name']) ?></strong>
    (<span class="text-primary"><?= ucfirst($role) ?></span>)
</p>

<!-- ACTION BUTTONS -->
<div class="mb-4">

<?php if ($role == 'admin'): ?>

    <a href="add_record.php" class="btn btn-success me-2 mb-2">
        Add Record
    </a>

    <a href="records.php" class="btn btn-primary me-2 mb-2">
        Manage Records
    </a>

    <a href="manage_users.php" class="btn btn-dark me-2 mb-2">
        Manage Users
    </a>

<?php elseif ($role == 'analyst'): ?>

    <a href="records.php" class="btn btn-primary me-2 mb-2">
        View Records
    </a>

<?php else: ?>

    <div class="alert alert-info">
        Viewer: Read-only access
    </div>

    <a href="records.php" class="btn btn-secondary me-2 mb-2">
        View Records
    </a>

<?php endif; ?>

</div>

<!-- DASHBOARD CARDS -->
<div class="row text-center">

    <div class="col-md-4 mb-3">
        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="card-title text-success">Income</h5>
                <h3><?= $income ?></h3>
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="card-title text-danger">Expense</h5>
                <h3><?= $expense ?></h3>
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="card-title text-primary">Balance</h5>
                <h3><?= $balance ?></h3>
            </div>
        </div>
    </div>

</div>

</body>
</html>