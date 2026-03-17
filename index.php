<?php
include 'dbcon.php';

if(isset($_POST['submit']))
{
    $name = $_POST['name'];
    $email = $_POST['email'];
    $mobile = $_POST['mobile'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO students (Name, Email, mobilenumber, password)
            VALUES('$name', '$email', '$mobile', '$password')";

    mysqli_query($conn, $sql);

    header("Location:read.php");
}
?>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Form</title>
    
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        .error {
            border: 2px solid red;
        }
    </style>
    <link rel="stylesheet" href="css/form.css">
</head>
<body>
    

    <form id="registrationForm" method="post" autocomplete="off">
        <h1>Registration Form</h1>

        Name:<input type="text" name="name" id="name"><br><br>
        Email-id: <input type="email" name="email" id="email"><br><br>
        Mobilenumber: <input type="text" name="mobile" id="mobile" maxlength="10"><br><br>
        Password: <input type="password" name="password" id="password"><br><br>

        <button type="submit" name="submit">Save</button>

    </form>

<script>
$(document).ready(function() {
    $('#registrationForm').on('submit', function(e) {
        let valid = true;

        // Remove previous error borders
        $('#name, #email, #mobile, #password').removeClass('error');

        // Check empty fields
        $('#name, #email, #mobile, #password').each(function() {
            if($(this).val().trim() === '') {
                $(this).addClass('error');
                valid = false;
            }
        });

        if(!valid) {
            e.preventDefault(); // stop form submission
            alert('Please fill all required fields!');
        }
    });
});
</script>

</body>