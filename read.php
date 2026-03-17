<?php include 'dbcon.php'; ?>
<head>
    <link rel="stylesheet" href="css/read.css">
</head>

<a href="index.php">Add User</a><br>

<table border="1" cellpadding="10">
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Mobile</th>
    <th>Password</th>
    <th>Action</th>
</tr>

<?php
$result = mysqli_query($conn, "SELECT * FROM students");

while($row = mysqli_fetch_assoc($result)) {
?>
<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['Name']; ?></td>
    <td><?php echo $row['Email']; ?></td>
    <td><?php echo $row['Mobilenumber']; ?></td>
    <td><?php echo $row['Password']; ?></td>
    
    <td>
        <a href="edit.php?id=<?php echo $row['id']; ?>">Edit</a> |
        <a href="delete.php?id=<?php echo $row['id']; ?>" 
   onclick="return confirm('Are you sure this student Account?')">
   Delete
</a>
    </td>
</tr>
<?php } ?>
</table>