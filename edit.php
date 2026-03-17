<?php
include 'dbcon.php';

$id = $_GET['id'];

$result = mysqli_query($conn, "SELECT * FROM students WHERE id=$id");
$row = mysqli_fetch_assoc($result);

if(isset($_POST['submit']))
{
    $name = $_POST['name'];
    $email = $_POST['email'];
    $mobile = $_POST['mobile'];

    $oldpassword = $_POST['oldpassword'];
    $newpassword = $_POST['newpassword'];

    if(password_verify($oldpassword, $row['Password']))
    {
        $password = password_hash($newpassword, PASSWORD_DEFAULT);

        $sql = "UPDATE students SET
                Name='$name',
                Email='$email',
                Mobilenumber='$mobile',
                Password='$password'
                WHERE id='$id'";

        mysqli_query($conn, $sql);

        header("Location:read.php");
    }
    else
    {
        echo "Old password incorrect pleae try again!";
    }
}
?>
<head>
    <link rel="stylesheet" href="css/update.css">
</head>

<form method="post">
     <h1><i>Update Student Form</i></h1>


Name: <input type="text" name="name" value="<?php echo $row['Name']; ?>"><br><br>

Email: <input type="email" name="email" value="<?php echo $row['Email']; ?>"><br><br>

Mobile: <input type="text" name="mobile" value="<?php echo $row['Mobilenumber']; ?>"><br><br>

Old Password: <input type="password" name="oldpassword"><br><br>

New Password: <input type="password" name="newpassword"><br><br>

<button type="submit" name="submit">Update</button>

</form>