<?php 
include('authentication.php');
include('includes/header.php');
?>
<div class="container-fluid px-4">
     <h1 class="mt-4">Dashboard</h1>
     <ol class="breadcrumb mb-4">
       <li class="breadcrumb-item active">Dashboard</li>
     </ol>
   
   <?php include('includes/db.php');
$today=time();
$datee1=strtotime($today);

$sql="SELECT rcd.cktid, inv.invoiceno,inv.invdate,inv.invservicecharge,inv.invoiceperiod,inv.invotc, porcd.pono,porcd.podate,prcv.receivingdate, prcv.total_receive, prcv.tdsdeduction, prcv.balanceamount FROM invoicerecord1 inv INNER JOIN bbtracker2 rcd ON inv.cktid=rcd.cktid INNER JOIN porecord1 porcd ON inv.ponumber=porcd.pono INNER JOIN paymentreceive prcv ON inv.invoiceno=prcv.invoiceno" ;
$result=mysqli_query($conn,$sql);
?>
<table id="myDataTable" class="table table-bordered table-striped table-sm">
        <thead>
		<tr class="bg-primary text-white">
                <th>Ckt Id</th>
                <th>Invoice_no</th>
                <th>Inv_Date</th>
				<th>Service charge</th>
				<th>PO_no</th>
				<th>PO_date</th>
				<th>Received</th>
				<th>Received @</th>
				<th>Tds</th>
				<th>Balance @</th>
				<th>Peroid</th>
				<th>valid_upto</th>
					 <th>checklist</th>
					 <th>Customer</th>
					 <th class="text-center">Action</th>
                  </tr>
                  </tr>
		</thead>
		<tbody>
<?php
if (mysqli_num_rows($result) > 0) {
	$count=0;
	while($row = mysqli_fetch_assoc($result)) {
		$count=$count+1;
?>		
      <tr>
					<td><?php echo $row['cktid']?></td>
               		<td><?php echo $row['invoiceno']?></td>
					 <td><?php echo $row['invdate']?></td>
					 <td><?php echo ($row['invservicecharge']*$row['invoiceperiod']+$row['invotc'])?></td>
					 	<td><?php echo $row['pono']?></td>
						<td><?php echo $row['podate']?></td>
					<td><?php echo $row['receivingdate']?></td>
					<td><?php echo $row['total_receive']?></td>
					<td><?php echo $row['tdsdeduction']?></td>
					<td><?php echo $row['balanceamount']?></td>
					<td><?php echo $row['invoiceperiod']?></td>
					<td><?php echo $row['invvalid']?></td>
					 <td><?php echo $row['IDate']?></td>
					 <td><?php //echo $row['CNAME']?>/<?php //echo $row['CADDRESS']?>/<?php //echo $row['City']?></td>
					 
                     <td align="center">
                        <a href="addpo.php?updateid=<?php echo $row['CKTID']?>" class="text-primary"><i class="fa fa-fw fa-edit"></i> Edit</a>
                     </td>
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