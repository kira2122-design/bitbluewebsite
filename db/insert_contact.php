
<?php

require_once('../db.php');

$fname   = $_POST['fname'];


$email    = $_POST['email'];

$phno  = $_POST['phno'];

$subject = $_POST['subject'];

$msg = $_POST['msg'];


$sql = "INSERT INTO `contact`( `fname`, `email`,  `phno`, `subject`, `msg`) VALUES ('{$fname}','{$email}',$phno,'{$subject}','{$msg}')";


$result = mysqli_query($con, $sql);
if ($result) {
    echo "<script>alert('Thank you for reaching out! Your message has been successfully sent. We will get back to you shortly.')</script>";
    echo "<script>window.location.href='../contactus.php'</script>";
    // header('Location: ../contact.php');
} else {
    echo "error";
    header('Location: ../contact.php');
}

?>