<?php
include('authentication.php');
auth_require_role(['2', '3']);
include('includes/header.php');
include('includes/db.php');
$today=time();
$datee1=strtotime($today);
$count2=0;
$sql="select b.CKTID,b.CNAME,b.CADDRESS,b.IDate,po.pono,po.gstvalue,inv.invoiceno,inv.invtotalamount,payr.total_receive from operato o INNER JOIN bbtracker2 b on o.cktid=b.cktid INNER JOIN porecord1 po ON o.cktid=po.cktid INNER JOIN invoicerecord1 inv ON po.pono=inv.ponumber INNER JOIN paymentreceive payr ON inv.invoiceno=payr.invoiceno INNER JOIN payment1 pay ON po.pono=pay.pono" ;
$result=mysqli_query($conn,$sql);

?>
<div class="container-fluid px-4">
     <h1 class="mt-4">Dashboard</h1>
     <ol class="breadcrumb mb-4">
       <li class="breadcrumb-item active">Dashboard</li>
     </ol>
	 <hr/><br/>
	 <table id="myDataTable" class="table table-striped">
	 <thead>
                  <tr class="bg-primary text-white">
                    
                     			<th>Ckt Id</th>
					 <th>I_date</th>
                    			 <th>Po_No.</th>
					 <th>Value</th>
					 <th>Invoice</th>
					 <th>Inv_amount</th>
					<th>Received_@</th>
					 <th>Customer </th>
					 <th></th>
					 <th>P/L</th>
					 <th class="text-center">Action</th>
                  </tr>
               </thead>

               <tbody>
<?php 
if (mysqli_num_rows($result) > 0) {	
while($row = mysqli_fetch_assoc($result)){
	?>			   
			   <tr class="">
                    
                     			<td><?php echo $row['CKTID']?></td>
					 <td><?php echo $row['IDate']?></td>
                     			<td><?php echo $row['pono']?></td>
					 <td><?php echo $row['gstvalue']?></td>
					 <td><?php echo $row['invoiceno']?></td>
					 <td><?php echo $row['invtotalamount']?></td>
					<td><?php echo $row['total_receive']?></td>
					 <td><?php echo $row['CNAME']."/ ".$row['CADDRESS']?></td>
					 <td></td>
					 <td>P/L</td>
					 <td class="text-center">Action</td>
                  </tr>
<?php 
}
}
?>
			</tbody>		   
	</table>
<?php 
include('includes/footer.php');
include('includes/scripts.php');
?>            