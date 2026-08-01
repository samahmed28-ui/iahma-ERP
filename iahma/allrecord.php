<?php 
include('authentication.php');
include('includes/header.php');
include('includes/db.php');

$today=time();
$datee1=strtotime($today);
$count2=0;
$sql="select * from operato INNER JOIN bbtracker2 on operato.cktid=bbtracker2.cktid INNER JOIN porecord1 ON operato.cktid=porecord1.cktid INNER JOIN invoicerecord1 ON porecord1.pono=invoicerecord1.ponumber INNER JOIN paymentreceive ON invoicerecord1.invoiceno=paymentreceive.invoiceno" ;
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
                     <th>Po No.</th>
					 <th>Value</th>
					 <th>Invoice</th>
					 <th>Receive</th>
					 <th>Customer </th>
					 <th></th>
					 <th>P/L</th>
					 <th class="text-center">Action</th>
                  </tr>
               </thead>

               <tbody>
<?php if (mysqli_num_rows($result) > 0) {	
while($row = mysqli_fetch_assoc($result)){
	?>			   
			   <tr class="">
                    
                     <td><?php echo $row['CKTID']?></td>
					 <td><?php echo $row['IDate']?></td>
                     <td><?php echo $row['pono']?></td>
					 <td><?php echo $row['gstvalue']?></td>
					 <td><?php echo $row['invoiceno']?></td>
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