<?php 
include('authentication.php');
include('includes/header.php');
include('includes/db.php');

$today=time();
$datee1=strtotime($today);

$sql9="SELECT 
    b.CKTID,
    b.CNAME,
    b.City,
    b.Plan,
    b.IDate,
    p.pono,
    p.validityinmonth,
    SUM(i.invoiceperiod) AS total_invoiced_months,
    i.invvalid,
    i.invoiceno,
    i.invmonth
FROM 
    porecord1 p
JOIN 
    invoicerecord1 i 
    ON p.pono = i.ponumber
    AND p.inv_id = i.inv_id
    AND p.cktid = i.cktid
JOIN 
    operato o
    ON p.cktid = o.cktid
JOIN 
    bbtracker2 b
    ON p.cktid = b.CKTID
WHERE 
    LOWER(TRIM(o.paymentstatus)) != 'closed'
GROUP BY 
    b.CKTID, b.CNAME, b.City, b.Plan, b.IDate,
    p.pono, p.validityinmonth, i.invvalid
HAVING 
    SUM(i.invoiceperiod) < p.validityinmonth
    AND i.invvalid BETWEEN CURDATE() AND CURDATE() + INTERVAL 15 DAY";
$result9=mysqli_query($conn,$sql9);    

?>
<div class="container-fluid px-4">
     <h1 class="mt-4">Dashboard</h1>
     <ol class="breadcrumb mb-4">
       <li class="breadcrumb-item active">Dashboard</li>
     </ol>
     <div class="card mb-4">
		<div class="card-header">
		 <i class="fa fa-table" aria-hidden="true"></i>
          Active Link Details
		</div>
		<div class="card-body">
         <table id="myDataTable" class="table table-bordered table-striped " style="font-size:13px; font-family:Times New Roman;">

<thead>
<tr class="bg-primary text-white">
					 <th>Purchase_Order No.</th>
                     <th>Ckt Id</th>
                     <th>Customer name</th>
					 <th>City/Plan</th>
					 <th>old_inv and Month</th>
					 <th>Installation Date</th>
					 <th class="text-center">Action</th>
                  </tr>
</thead>
<tbody>
<?php
while($row=mysqli_fetch_assoc($result9))
{?>
<tr><td><?php echo $row['pono'];?></td>
	<td><?php echo $row['CKTID']; ?></td>
	<td><?php echo $row['CNAME'];?></td>
	<td><?php echo $row['City']."/".$row['Plan'];?></td>
	<td><?php echo $row['invoiceno']." /". $row['invmonth'];?></td>
	<td><?php echo $row['IDate']?></td>
                     <td align="center">
                        <a href="addinvoice2.php?updateid=<?php echo $row['pono']?>" class="text-primary"><i class="fa fa-fw fa-edit"></i></a>
                     </td>
	</tr>	   
<?php	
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