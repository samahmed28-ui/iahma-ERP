<?php 
include('authentication.php');
include('includes/header.php');
include('includes/db.php');

$sql="SELECT p2.cktid, p2.pono, p2.gstvalue, l.linkstatus, l.date, inv.invoiceno, inv.invtotalamount, p1.total_receive, sum(p.amount) as total_amount FROM invoicerecord1 inv LEFT JOIN payment1 p ON inv.ponumber=p.pono LEFT JOIN paymentreceive p1 ON inv.invoiceno=p1.invoiceno LEFT JOIN porecord1 p2 ON inv.ponumber=p2.pono LEFT JOIN linkstatus l ON inv.cktid=l.cktid GROUP BY inv.invoiceno,inv.cktid ";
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
                     <th>PO_NO</th>
					 <th>VALUE</th>
					 <th>Invoice_NO</th>
					 <th>Value</th>
					 <th>P. receive</th>
					 <th>Paid @</th>
					 <th>L.Status</th>
					 
					 <th>P/L</th>
					 <th class="text-center">Action</th>
                  </tr>
               </thead>
               <tbody>
<?php
if (mysqli_num_rows($result) > 0) {
	
while($row = mysqli_fetch_assoc($result)){


?>

<tr style="background-color:">
					 <td><?php echo $row['cktid'];?></td>
					 <td><?php echo $row['pono']?></td>
					 <td><?php echo $row['gstvalue']?></td>
					 <td><?php echo $row['invoiceno']?> <?php //echo $arrdata1['Plan']?></td>
					 <td><?php echo $row['invtotalamount']?></td>
					 <td><?php echo $row['total_receive'];?></td>
					  <td><?php echo $row['total_amount']?></td>
					 <td ><?php echo $row['linkstatus']?></td>
					 <td ><?php //echo $pl;?></td>
                     <td align="center">
                        <a href="viewall.php?updateid=<?php echo $value?>" class="text-primary"><i class="fa fa-fw fa-edit"></i> Edit</a>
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