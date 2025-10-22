<?php

include 'connection.php';
$q1=$_POST['q1'];
$ans=$_POST['ans'];

$sql="SELECT * FROM numsandans WHERE q1='$q1' and ans='$ans'";
$result=mysqli_query($conn,$sql);
$count= mysqli_num_rows($result);

if($count==1)
{
    header("Location: cong.php");
}
else{
    header("Location: sorry.php");
}

?>