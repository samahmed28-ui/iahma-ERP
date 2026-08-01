<?php
include('authentication.php');
include('includes/db.php');
if(isset($_POST['submit']))
{
$idate=mysqli_real_escape_string($conn,$_POST['idate']);
$cktid =mysqli_real_escape_string($conn,$_POST['cktid']);
$cname=mysqli_real_escape_string($conn,$_POST['cname']);
$caddress=mysqli_real_escape_string($conn,$_POST['caddress']);
$city=mysqli_real_escape_string($conn,$_POST['city']);
$pincode=mysqli_real_escape_string($conn,$_POST['pincode']);
$lcname=mysqli_real_escape_string($conn,$_POST['lcname']);
$plan=mysqli_real_escape_string($conn,$_POST['plan']);
$postatus=mysqli_real_escape_string($conn,$_POST['postatus']);
$lccontact=mysqli_real_escape_string($conn,$_POST['lccontact']);
$checklist=mysqli_real_escape_string($conn,$_POST['checklist']);
$company=mysqli_real_escape_string($conn,$_POST['company']);

if(mysqli_num_rows(mysqli_query($conn,"select * from bbtracker2 where cktid='$cktid'"))>0){
		 ?><script>alert ("CKTID already present");</script><?php
	}else{
	
$sql="insert into bbtracker2 (idate,cktid,cname,caddress,city,pincode,lccontact,plan,postatus,lcname,checklist,company) values('$idate','$cktid','$cname','$caddress','$city','$pincode','$lccontact','$plan','','$lcname','$checklist','$company')";
$result=mysqli_query($conn,$sql);
$sql1="insert into operato (cktid,operatorname,contact,sdeposite,city,mrc,otc,plan,psdate,pedate,ploginid,lpassword,excilationmatrix,paymentstatus,npdate) values('$cktid','','','$pincode','$city','','','$plan','$idate','','','','','','$idate')";	
$result1=mysqli_query($conn,$sql1);
$sql2="insert into fullrecord (cktid,pono,podate,validity,address,value,gst,gstvalue,company,cname,city,pincode,plan,invoiceno,invoicedate,	invoicevalidity,paymentstatus,receivingdate,idate) values('$cktid','$postatus','','','$caddress','','','','','$cname','$city','$pincode','$plan','','','','','','$idate')";
$result2=mysqli_query($conn,$sql2);
		

if($result)
	{
		
		header ('location:addlink.php');
	}
		else{
			echo "Data not inserted";
		}
		
	}
}				 
 
				  
?>