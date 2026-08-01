<?php 
include('authentication.php');
include('includes/db.php');
session_start();
if(isset($_POST['submit']))
{
$cktid =mysqli_real_escape_string($conn,$_POST['cktid']);
$pono=mysqli_real_escape_string($conn,$_POST['pono']);
$pdate=mysqli_real_escape_string($conn,$_POST['pdate']);
$particular=mysqli_real_escape_string($conn,$_POST['particular']);
$amount=mysqli_real_escape_string($conn,$_POST['amount']);
$mode=mysqli_real_escape_string($conn,$_POST['mode']);
$image=$_FILES['image'];
$npdate=mysqli_real_escape_string($conn,$_POST['npdate']);	
$npdate=mysqli_real_escape_string($conn,$_POST['npdate']);	
$filename=$image['name'];
$fileerror=$image['error'];
$filepath=$image['tmp_name'];

if($fileerror==0){
    $destfile='upload-image/'.$filename;
    //echo $destfile;
    move_uploaded_file($filepath,$destfile);
    if(mysqli_num_rows(mysqli_query($conn,"select * from payment1 where image='$destfile'"))>0){
             ?><script>alert ("Image already present");</script><?php
        }else{
            $sql11="update operato set npdate='$npdate' where cktid='$cktid' ";
            $result2 = mysqli_query($conn,$sql11);
         $sql="insert into payment1 (cktid,pono,paymentdate,particular,amount,mode,image) values('$cktid','$pono','$pdate','$particular','$amount','$mode','$destfile')";
         $result=mysqli_query($conn,$sql);
            if($result){
            header ('location:index.php');
            }
            else{
            die(myswqli_error($conn));
            }
        }
    }
}
?>