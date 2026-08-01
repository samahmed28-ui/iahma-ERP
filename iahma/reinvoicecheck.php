<?php 
include('authentication.php');
include('includes/header.php');
include('includes/db.php');

$today=time();
$datee1=strtotime($today);

$sql="select ponumber from invoicerecord1";
$result=mysqli_query($conn,$sql);
$srno=0;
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
        <table id="myDataTable" class="table table-striped table-bordered table-sm">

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
while($row=mysqli_fetch_assoc($result)){
	
foreach($row as $value){
	$sql1="select *, sum(invoiceperiod) as invoiceperiod from invoicerecord1 where ponumber='$value' ";
	$result1=mysqli_query($conn,$sql1);
	$arrdata=mysqli_fetch_assoc($result1);
	$cktid=$arrdata['cktid'];
	$term=$arrdata['invoiceperiod'];
	$sql2="select *, sum(validityinmonth) as validityinmonth from porecord1 where pono='$value'";
	$result2=mysqli_query($conn,$sql2);
	$arrdata2=mysqli_fetch_assoc($result2);
	
	$sql3="select *,count(cktid) from bbtracker2 where POstatus='$value'";
	$result3=mysqli_query($conn,$sql3);
	$arrdata3=mysqli_fetch_assoc($result3);
	$poterm=$arrdata2['validityinmonth'];
	$invterm=$arrdata['invoiceperiod'];
	$difference2=$poterm - $invterm;
	//
	 $difference=($arrdata2['validityinmonth']-$arrdata['invoiceperiod']);
	 $difference1=$arrdata2['inv_id']==$arrdata['inv_id'];
	 	//echo $difference."/".$diffrence1."<br/>";

	 $sql4="select *,count(cktid) from linkstatus where cktid='$cktid'";
     $result4=mysqli_query($conn,$sql4);
	 $arrdata4=mysqli_fetch_assoc($result4);
	 //echo $arrdata4['linkstatus'];
	if($difference2 !=0){
		$date2=$arrdata['invvalid'];
		$date1=strtotime($date2);
		$diff=$date1-$today;
		$count1=floor($diff/(60*60*24));
		if($count1<15 && $arrdata4['linkstatus']!='closed'){

	$srno=$srno+1;?>
	
			   	
<tr><td><?php echo $arrdata['ponumber'];?></td>
	<td><?php echo $arrdata3['CKTID'] ?></td>
	<td><?php echo $arrdata3['CNAME']?>/<?php echo $difference2?></td>
					 <td><?php echo $arrdata3['City']?>/<?php echo $arrdata3['Plan']?></td>
					 
					 <td><?php echo $arrdata['invoiceno']." - : ".$arrdata['invmonth']?></td>
					 <td><?php echo $arrdata3['IDate']?></td>
                     <td align="center">
                        <a href="addinvoice2.php?updateid=<?php echo $arrdata['ponumber']?>" class="text-primary"><i class="fa fa-fw fa-edit"></i> Edit</a>
                     </td>
	</tr>	   
<?php	
		}
	 }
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