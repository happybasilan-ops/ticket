<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HR Ticket</title>
    <link rel="stylesheet" href="./index.css">
    
</head>
<body>
<?php include 'navbar.php'; ?>

<div class="container">
    <div class="ticket-card">

        <h2>Create Ticket</h2>

        <form action="connect.php" method="POST">

            <label>Firstname</label>
            <input type="text" name="fname" placeholder="Firstname" required>

            <label>Last Name</label>
            <input type="text" name="lname" placeholder="Last Name" required>

            <input type="hidden" id="ticket_number" name="ticket_number">

            <label>Department</label>
            <select name="department" required>
                <option value="">Select Department</option>
                <option value="HR">Human Resources</option>
                <option value="IT">IT Department</option>
                <option value="Act">Accounting</option>
            </select>

            <label>Request Type</label>
            <select name="request_type" required>
                <option value="">Select</option>
                <option value="COE">COE</option>
                <option value="Payslip">Payslip</option>
                <option value="Leave">Leave</option>
            </select>

            <button type="submit" name="save">Submit</button>

        </form>

    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    document.getElementById("ticket_number").value = Date.now();
});
</script>

</body>
</html>