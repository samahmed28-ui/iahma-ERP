<!DOCTYPE html>
<html lang="en">
     <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>IAHMA TECH</title>
        
        <link href="css/styles.css" rel="stylesheet" />
        <link href="css/jquery.dataTables.min.css" rel="stylesheet" />
        <link href="css/dataTables.bootstrap5.min.css" rel="stylesheet" />

        <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    </head>
<?php 
include('includes/db.php');
$today=time();
$datee1=strtotime($today);
$count2=0;
$sql="select * from newsites " ;
$result=mysqli_query($conn,$sql);
?>
<div class="container-fluid px-4">
     <h1 class="mt-4">Dashboard</h1>
     <ol class="breadcrumb mb-4">
       <li class="breadcrumb-item active">Dashboard</li>
     </ol>
     <div class="card mb-4">
		<div class="card-header">
		 <i class="fas fa-table me-1"></i>
          Active Link Details
		</div>
		<div class="card-body">
    
       <table id="myDataTable" class="table table-striped table-bordered table-sm">
               <thead>
                  <tr class="bg-primary text-white">
                    
                     <th>Ckt Id</th>
					 <th>Customer Name</th>
					 <th>City</th>
					 <th>Receive_Date</th>
					 <th>Days</th>
					 <th>LC_Details</th>
					 <th class="text-center">Action</th>
                  </tr>
               </thead>
               <tbody>
<?php
if (mysqli_num_rows($result) > 0) {
	while($row = mysqli_fetch_assoc($result)) {
	$date2=$row['rcv_date'];
	$date1=strtotime($date2);
	$diff=$today-$date1;
	$count=floor($diff/(60*60*24));
	
?>		
       <tr>
					 <td><?php echo $row['cktid']?></td>
					 <td><?php echo $row['c_name']?></td>
					 <td><?php echo $row['city']?></td>
					 <td><?php echo $row['rcv_date']?></td>
					 <td ><?php echo $count?></td>
					 <td><?php echo $row['lc_name']?></td>
                     <td align="center">
                        <a href="status.php?updateid=<?php echo $row['cktid']?>" class="text-primary"><i class="fa fa-fw fa-edit"></i> Edit</a> 
                         </td>
                  </tr>
 <?php	
  }
  
}


?>	
             </tbody>
            </table>
            </div> 
</div>
<?php 
include('includes/footer.php');
include('includes/scripts.php');
?>