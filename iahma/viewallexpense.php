<?php 
include('authentication.php');
include('includes/header.php');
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
    <?php
include('includes/db.php');

$today=time();
$datee1=strtotime($today);

$sql="select * from payment1 LEFT JOIN bbtracker2 ON payment1.cktid=bbtracker2.cktid" ;
$result=mysqli_query($conn,$sql);
if (mysqli_num_rows($result) > 0) {
$total=0;
	?>
  <table id="myDataTable" class="table table-striped table-bordered table-sm">
               <thead>
                  <tr class="bg-primary text-white">
                    
                     <th>Ckt Id</th>
                     <th>P_Order_Number</th>
					 <th>Customer Name</th>
					 <th>City /Plan</th>
					 <th>Payment_Date</th>
					 <th>Amount</th>
					 <th class="text-center">Action</th>
                  </tr>
               </thead>
               <tbody>
<?php	while($row = mysqli_fetch_assoc($result)) {
			?>
					<td><?php echo $row['cktid']?></td>
					 <td><?php echo $row['pono']?></td>
					 <td><?php echo $row['CNAME']?></td>	
					<td><?php echo $row['City']?>/<?php echo $row['Plan']?></td>
					<td><?php echo $row['paymentdate']?></td>
					<td><?php echo $row['amount']?></td>
	                <td align="center">
                        <a href="receivepayment.php?updateid=<?php echo $row['pono']?>" class="text-primary"><i class="fa fa-fw fa-edit"></i> Edit</a>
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