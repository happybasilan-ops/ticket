<!DOCTYPE html>
<head>
  <link rel="stylesheet" href="crtuser.css">
</head>
<body>
    <?php include 'navbar.php'; ?>
  <div class="container">
    <h2>CREATE A USER</h2>
    <form action="conn.php" method="POST">
        <label>FIRSTNAME</label>
        <input type = "text" name="fname" placeholder="FIRST NAME"></input>
        <label>LASTNAME</label>
        <input type = "text" name="lname" placeholder="LASTNAME"></input>
    <label>DEPARTMENT</label>
        <select name="dept" required>
            <option value="">-- Select Department --</option>
            <option value="IT">IT</option>
            <option value="HR">HR</option>
            <option value="Accounting">Accounting</option>
            <option value="Marketing">Marketing</option>
            <option value="Admin">Admin</option>
        </select>

        <label>AGE</label> 
        <input type="number" name="age" placeholder="AGE" min="18" max="120"></input>
        <label>USERNAME</label>
        <input type = "text" name="username" placeholder="USERNAME"></input>
        <label>PASSWORD</label>
        <input type="password" name="pass" placeholder="PASSWORD"></input>
        <br>
        <button type = "submit" name="save">save</button>
        </form>
    </div>
</body>
</html>