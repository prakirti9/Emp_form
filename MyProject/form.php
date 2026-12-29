
  <?php

  $conn = mysqli_connect("localhost", "root", "", "emp_mst");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $stmt = mysqli_prepare($conn, "INSERT INTO EMP_MST (id, name, phone, email, qualification) VALUES (?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "issss", $_POST['id'], $_POST['name'], $_POST['phone'], $_POST['email'], $_POST['qualification']);
    mysqli_stmt_execute($stmt);
    header("Location: report.php");
    exit;
}
?>
<form method="post">
    ID: <input type="number" name="id" required><br><br>
    Name: <input type="text" name="name" required><br><br>
    Phone: <input type="text" name="phone"><br><br>
    Email: <input type="email" name="email"><br><br>
    Qualification: <input type="text" name="qualification"><br><br>
    <button type="submit">Save</button>
</form>

