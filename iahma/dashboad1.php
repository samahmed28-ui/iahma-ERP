<?php 
include('authentication.php');
include('includes/header.php');
include('includes/db.php');
?>
<div class="container-fluid px-4">
     <h1 class="mt-4">Dashboard</h1>
     <ol class="breadcrumb mb-4">
       <li class="breadcrumb-item active">Dashboard</li>
     </ol>

     
	
   
 
<div class="row">
                            <div class="col-xl-3 col-md-6"><a href="index.php">
                                <div class="card text-bg-warning text-white mb-3" style="max-width: 18rem;">
                                    <div class="card-body">RECHARGE PENDING :</br>
                                    <?php


$today=time();
$datee1=strtotime($today);
$count2=0;
$sql="select * from operato INNER JOIN bbtracker2 on operato.cktid=bbtracker2.cktid where paymentstatus!='closed' and checklist='yes' " ;
$result=mysqli_query($conn,$sql);
?>	 
<?php
if (mysqli_num_rows($result) > 0) {
	while($row = mysqli_fetch_assoc($result)) {
		$date3=$row['IDate'];
		$date4=strtotime($date3);
		$diff=$today-$date4;
		$count1=floor($diff/(60*60*24));
	if($count1<355)
	{
	$date2=$row['npdate'];
	$date1=strtotime($date2);
	$diff=$date1-$today;
	$count=floor($diff/(60*60*24));
	if($count<5){
	    global $count2;
	$count2=$count2+1;
?>		
     
 <?php	

  }
  
}

}
}?>
 <?php echo $count2;?>

                                    </div>
                                </div></div></a>
                                
                                 <div class="col-xl-3 col-md-6" ><a href="postatus.php">
                                <div class="card text-bg-secondary text-white mb-3" style="max-width: 18rem;">
                                    <div class="card-body">PENDING PO </br>
                                     <?php $sql="select count(cktid) As number from bbtracker2 where checklist='yes' and POstatus='' " ;
                                            $result=mysqli_query($conn,$sql);
                                            $arrdata=mysqli_fetch_assoc($result);
                                            echo $arrdata['number'];?>
                                   </div>
                                 </div></div></a>
                                 
                                   <div class="col-xl-3 col-md-6"><a href="index.php">
                                <div class="card text-bg-success text-white mb-3" style="max-width: 18rem;">
                                    <div class="card-body">ACTIVE SITES </br>
                                     <?php $sql="select count(cktid) As number from operato where paymentstatus!='closed' " ;
                                            $result=mysqli_query($conn,$sql);
                                            $arrdata=mysqli_fetch_assoc($result);
                                            echo $arrdata['number'];?></div>
                                 </div></div></a>
                                 
                                   <div class="col-xl-3 col-md-6"><a href="terminated.php">
                                <div class="card text-bg-danger text-white mb-3" style="max-width: 18rem;">
                                    <div class="card-body">TERMINATED SITES </br>
                                     <?php $sql="select count(linkstatus) As number from linkstatus INNER JOIN bbtracker2 on linkstatus.cktid=bbtracker2.cktid " ;
                                            $result=mysqli_query($conn,$sql);
                                            $arrdata=mysqli_fetch_assoc($result);
                                            echo $arrdata['number'];?></div>
                                 </div></div></a>
                                 
                                </div>
<div class="row">
                                   <div class="col-xl-3 col-md-6"><a href="terminated.php">
                                <div class="card text-bg-primary text-white mb-3" style="max-width: 18rem;">
                                    <div class="card-body">TERMINATED SITES </br>
                                     <?php $sql="select count(linkstatus) As number from linkstatus INNER JOIN bbtracker2 on linkstatus.cktid=bbtracker2.cktid " ;
                                            $result=mysqli_query($conn,$sql);
                                            $arrdata=mysqli_fetch_assoc($result);
                                            echo $arrdata['number'];?></div>
                                 </div></div></a>
                                 
                                                                    <div class="col-xl-3 col-md-6"><a href="terminated.php">
                                <div class="card text-bg-info text-white mb-3" style="max-width: 18rem;">
                                    <div class="card-body">TERMINATED SITES </br>
                                     <?php $sql="select count(linkstatus) As number from linkstatus INNER JOIN bbtracker2 on linkstatus.cktid=bbtracker2.cktid " ;
                                            $result=mysqli_query($conn,$sql);
                                            $arrdata=mysqli_fetch_assoc($result);
                                            echo $arrdata['number'];?></div>
                                 </div></div></a>
                                 
                                                                    <div class="col-xl-3 col-md-6"><a href="terminated.php">
                                <div class="card text-bg-dark text-white mb-3" style="max-width: 18rem;">
                                    <div class="card-body">TERMINATED SITES </br>
                                     <?php $sql="select count(linkstatus) As number from linkstatus INNER JOIN bbtracker2 on linkstatus.cktid=bbtracker2.cktid " ;
                                            $result=mysqli_query($conn,$sql);
                                            $arrdata=mysqli_fetch_assoc($result);
                                            echo $arrdata['number'];?></div>
                                 </div></div></a>
                                 
                                                                    <div class="col-xl-3 col-md-6"><a href="terminated.php">
                                <div class="card text-bg-light text-dark mb-3" style="max-width: 18rem;">
                                    <div class="card-body">TERMINATED SITES </br>
                                     <?php $sql="select count(linkstatus) As number from linkstatus INNER JOIN bbtracker2 on linkstatus.cktid=bbtracker2.cktid " ;
                                            $result=mysqli_query($conn,$sql);
                                            $arrdata=mysqli_fetch_assoc($result);
                                            echo $arrdata['number'];?></div>
                                 </div></div></a>
</div>                                
    </div> 


<?php 
include('includes/footer.php');
include('includes/scripts.php');
?>