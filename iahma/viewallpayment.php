<?php 
include('authentication.php');
include('includes/header.php');
include('includes/db.php');

$today=time();
$datee1=strtotime($today);

$sql="select * from paymentreceive pr LEFT JOIN bbtracker2 bb ON pr.cktid=bb.cktid LEFT JOIN invoicerecord1 inv ON pr.invoiceno=inv.invoiceno " ;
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
                     <th>Customer_Name</th>
                     <th>Invoice_Number</th>
					 <th>P_Order_Number</th>
                     <th>B_Value</th>
					 <th>Rcv_DATE</th>
					 <th>Amount</th>
					 <th>Balance</th>
					 <th class="text-center">Action</th>
                  </tr>
               </thead>
               <tbody>
<?php	
if (mysqli_num_rows($result) > 0) {
   $total=0;
while($row = mysqli_fetch_assoc($result)) {

	$total=$total+$row['payment_receive'];
			?>
					<td><?php echo $row['cktid']?></td>
					<td><?php echo $row['CNAME']?></td>
					 <td><?php echo $row['invoiceno']?></td>
					<td><?php echo $row['pono']?></td>
					 <td><?php echo ($row['invservicecharge']*$row['invoiceperiod'])+$row['invotc']+$row['gst_receive']?></td>	
					<td><?php echo $row['receivingdate']?></td>
					<td><?php echo $row['total_receive']?></td>
					<td><?php echo $row['balanceamount']?></td>
	                <td align="center">
                        <a href="receivepayment.php?updateid=<?php echo $row['invoiceno']?>" class="text-primary"><i class="fa fa-fw fa-edit"></i></a>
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