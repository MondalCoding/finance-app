<?php
include("includes/auth_check.php");
checkLogin();
checkActive();
checkRole(['admin']);
?>
<!DOCTYPE html>
<html>
<head>
<title>Add Record</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/jquery.validation/1.16.0/jquery.validate.min.js"></script>
</head>
<body class="container mt-5">

<h3>Add Record</h3>

<form id="recordForm" method="POST" action="record_action.php">
    <input type="hidden" name="action" value="add">

    <input type="number" step="0.01" name="amount" class="form-control mb-2" placeholder="Amount">

    <select name="type" class="form-control mb-2">
        <option value="">Select Type</option>
        <option value="income">Income</option>
        <option value="expense">Expense</option>
    </select>

    <input type="text" name="category" class="form-control mb-2" placeholder="Category">

    <input type="date" name="date" class="form-control mb-2">

    <textarea name="notes" class="form-control mb-2" placeholder="Notes"></textarea>

    <button class="btn btn-primary">Save</button>
</form>

<script>
$("#recordForm").validate({
    rules: {
        amount: { required: true, number: true },
        type: { required: true },
        category: { required: true },
        date: { required: true },
        notes: { required: true }
    },
    messages: {
        amount: "Enter valid amount",
        type: "Select type",
        category: "Enter category",
        date: "Select date",
        notes: "Enter notes"
    }
});
</script>

</body>
</html>
