<?php
$host='https://stu.rbru.ac.th/~s6314421019';
$Databasename='learning';
$Hostuser='root';
$Hostpass='';

$connect = mysqli_connect($host,$Hostuser,$Hostpass,$databasename) or die ("Could not connect");

if(isset($_POST['submitname'])){
    $username = $_POST['username'];
    $email = $_POST['email'];

    if ($username != "") {
      $createuser = "INSERT INTO user (username, email) VALUES ('$username', '$email')";
      mysqli_query($connect,$createuser) or die("Could not createuser"); 

           print "<script type='text/javascript'>alert('Save successfully')</script>";
           print "<meta HTTP-EQUIV='Refresh' CONTENT='0; URL=form.php'>";
    } else {
           print "<script type='text/javascript'>alert('Error. Please save again.') </script>";
           print "<meta HTTP-EQUIV='Refresh' CONTENT='0; URL=form.php'>";
    }

}
?>
<form action="index.php" method="POST">
    <p>usernane</p>
    <input type+"text" name="usernane" value="" style="width: 50%; height:40px;"><p>
    <P>email</P>
    <input type+"email" name="email" value="" style="width: 50%; height:40px;"><p>
    <button type="summit" name="submitname"
            style="width: fit-content;padding: 10%;
            background-color:#1a98ff; border-radius: 5px;
            color:#ffffff; font-size:20px;">
            register
    </button>
</form>