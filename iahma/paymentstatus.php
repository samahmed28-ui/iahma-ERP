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

     <div class="card mb-4">
		<div class="card-header">
		 <i class="fas fa-table me-1"></i>
          Active Link Details
		</div>
		<div class="card-body">
    <?php


$today=time();
$datee1=strtotime($today);

$sql="select * from invoicerecord1 INNER JOIN bbtracker2 ON invoicerecord1.cktid=bbtracker2.cktid where receive_id='' " ;
$result=mysqli_query($conn,$sql);
if (mysqli_num_rows($result) > 0) {
$total=0;
	?>
     <table id="myDataTable" class="table table-striped table-bordered" style="font-size:13px; font-family:Times New Roman;">
               <thead>
                  <tr class="bg-primary text-white">
                    
                     <th>Ckt Id</th>
                     <th>Inv_Number</th>
		<th>PO No.</th>
					
					 <th>City /Plan</th>
					 <th>Submitted</th>
					 <th>Amount</th>
					 <th>Status</th>
					 <th class="text-center">Action</th>
                  </tr>
               </thead>
               <tbody>
<?php	while($row = mysqli_fetch_assoc($result)) {

	$total=$total+$row['invtotalamount'];
			?>
					<td><?php echo $row['cktid']?></td>
					 <td><?php echo $row['invoiceno']?></td>
					 <td><?php echo $row['ponumber']?></td>
					 
					<td><?php echo $row['City']?>/<?php echo $row['Plan']?></td>
					<td><?php echo $row['invsubmit']?></td>
					<td><?php echo $row['invtotalamount']?></td>
					<td><?php echo $row['invprocess']?></td>
	                <td align="center">
                        <a href="receivepayment.php?updateid=<?php echo $row['invoiceno']?>" class="text-primary"><i class="fa fa-fw fa-edit"></i> Edit</a>
                         </td>
                  </tr>
	<?php	
		
	
		
}


}

?>		   
			   
			   
			   
			   
               </tbody>
            </table>
<div class="row">
                            <div class="col-xl-3 col-md-6">
                                <div class="card bg-danger text-white mb-4">
                                    <div class="card-body"><?php 
$sql="select sum(invtotalamount) as total,sum(invgst) as gst from invoicerecord1 where receive_id='' " ;
$result=mysqli_query($conn,$sql);
$arrdata=mysqli_fetch_assoc($result);
echo $arrdata['total']?></div>
                                    
                                </div></div></div>
    </div> 

</div>
<?php 
include('includes/footer.php');
include('includes/scripts.php');
?>