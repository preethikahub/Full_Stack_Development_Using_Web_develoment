<?php
$name=trim($_POST['student_name']??'');
$department=trim($_POST['department']??'');

if ($name===''||$department===''){
    exit("please provide all student detalis");
}
echo"Student name:".htmlspecialchars($name)."<br>";
echo"Department:".htmlspecialchars($department);
?>
