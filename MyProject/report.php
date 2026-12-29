<?php
$conn = mysqli_connect("localhost", "root", "", "emp_mst");
$result = mysqli_query($conn, "SELECT id, name, phone, email, qualification FROM EMP_MST ORDER BY id");
?>
<h2>Employee Report</h2>
<a href="form.php">Add New</a><br><br>
<table border="1" cellpadding="8">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Phone</th>
        <th>Email</th>
        <th>Qualification</th>
    </tr>
    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
    <tr>
        <?php foreach ($row as $value) { ?>
        <td><?php echo htmlspecialchars($value ?? ''); ?></td>
        <?php } ?>
    </tr>
    <?php } ?>
</table>

