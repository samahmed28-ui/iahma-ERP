<?php 
include('authentication.php');
include('includes/header.php');
include('includes/db.php');
$start_date="";
$end_date="";
$monthlypayment=0;
$totalreceive=0;
//


?>
<div class="container-fluid px-4">
     
     
     
     <hr/>
    <form method="post" action="">
		<div class="row"><div class="col-1"></div>
		 <div class="form-group col-md-4"><br/>
		       <h6>Search result <span class="text-danger">*</h6></span>
                         <input type="date" name="sdate" id="sdate" class="text form-control" placeholder="Enter Completion/Installation Date" >
                  
		 </div>
		  <div class="form-group col-md-4"><br/><br/>
                         <input type="date" name="edate" id="edate" class="text form-control" placeholder="Enter Completion/Installation Date" >
                  
		 </div>
		 <div class="form-group col-md-3"><br/><br/>
                        <button type="submit" name="submit" value="submit" id="submit" class="btn btn-primary"><i class="fa fa-fw fa-search"></i> Search Record</button>
		 </div>
		 </div>
		 </form>
     <hr/>
     <table id="myDataTable" class="table table-striped table-bordered" style="font-size:13px; font-family:Times New Roman;">
               <thead>
                  <tr class="bg-primary text-white">
                    
                     <th>Ckt Id</th>
                     <th>Customer name</th>
					 <th>City / Plan</th>
					<th>PO</th>
					 <th> @ Receive</th>
					 <th class="text-danger">Future@</th>
					 <th>Current@ </th>
					 <th>P.Date </th>
					 <th>total@</th>
					 <th>P/L</th>
					 <th class="text-center">Action</th>
                  </tr>
               </thead>
               <tbody>
<?php
if(isset($_POST['submit']))
{
	 $start_date=mysqli_real_escape_string($conn,$_POST['sdate']);
	 $end_date=mysqli_real_escape_string($conn,$_POST['edate']);
	$sql="select DISTINCT(cktid) from payment1 where paymentdate BETWEEN '$start_date' AND '$end_date' " ;
	$sql4="select sum(gstvalue) as pototal from porecord1 where podate BETWEEN '$start_date' AND '$end_date' ";
	$sql4_1="select sum(invtotalamount) as invtotal from invoicerecord1 where invdate BETWEEN '$start_date' AND '$end_date' ";
	$result4_1=mysqli_query($conn,$sql4_1) or die('query failed'.mysqli_error($conn));
	$arrdata=mysqli_fetch_array($result4_1);
	$totalinv=$arrdata['invtotal'];
	$sql4_2="select sum(total_receive) as receivetotal from paymentreceive where receivingdate BETWEEN '$start_date' AND '$end_date' ";
	$resultr=mysqli_query($conn,$sql4_2) or die('query failed'.mysqli_error($conn));
	$arrdatar=mysqli_fetch_array($resultr);
	$sql4_2_1="select sum(payment_receive) as receive from paymentreceive where receivingdate BETWEEN '$start_date' AND '$end_date' ";
	$resultr1=mysqli_query($conn,$sql4_2_1) or die('query failed'.mysqli_error($conn));
	$arrdatar1=mysqli_fetch_array($resultr1);
	$totalreceive=$arrdatar['receivetotal'];
	$withoutgstreceivetotal=$totalreceive-($totalreceive*.18);
	$sql4_3="select sum(amount) as expensetotal from payment1 where pdate BETWEEN '$start_date' AND '$end_date' ";	


$result=mysqli_query($conn,$sql);

if (mysqli_num_rows($result) > 0) {
	$pototal=0;
	$totalreceive=0;
	
while($row = mysqli_fetch_assoc($result)){
foreach($row as $value)
{
	$sqlm="select 	paymentdate,sum(amount) as amount from payment1 where paymentdate BETWEEN '$start_date' AND '$end_date' AND cktid='$value'" ;
	$resultm=mysqli_query($conn,$sqlm);
	$arrdatam=mysqli_fetch_assoc($resultm);
//all record	
$sql1="select * from bbtracker2 where cktid='$value'";
$result1=mysqli_query($conn,$sql1) or die('query failed'.mysqli_error($conn));
$arrdata1=mysqli_fetch_assoc($result1);
//
$posql1="select *,sum(validityinmonth) AS peroid from porecord1 where cktid='$value'";
$poresult1=mysqli_query($conn,$posql1) or die('query failed'.mysqli_error($conn));
$poarrdata1=mysqli_fetch_assoc($poresult1);
//
$pono=$arrdata1['POstatus'];
$sql1_1="select count(cktid),pono_old from porenew where pono_new='$pono'";
$result1_1=mysqli_query($conn,$sql1_1) or die('query failed'.mysqli_error($conn));
$arrdata1_1=mysqli_fetch_assoc($result1_1);
$oldpono=$arrdata1_1['pono_old'];
//to be expense
$sql2="select * from OPERATO where cktid='$value'";
$result2=mysqli_query($conn,$sql2) or die('query failed'.mysqli_error($conn));
$arrdata2=mysqli_fetch_assoc($result2);
//paid
$sql3="select sum(amount) as paid from payment1 where cktid='$value'";
$result3=mysqli_query($conn,$sql3) or die('query failed'.mysqli_error($conn));
$arrdata3=mysqli_fetch_assoc($result3);
//po
$sql4="select sum(gstvalue) as pototal from porecord1 where pono='$pono'";
$result4=mysqli_query($conn,$sql4) or die('query failed'.mysqli_error($conn));
$arrdata4=mysqli_fetch_assoc($result4);
$sql4_1="select sum(otcvalue) as otc, sum(mrcvalue) as mrc from porecord1 where pono='$pono'";
$result4_1=mysqli_query($conn,$sql4_1) or die('query failed'.mysqli_error($conn));
$arrdata4_1=mysqli_fetch_assoc($result4_1);
// invoice
$sql5="select sum(invoiceperiod) AS term,sum(invtotalamount) as invtotal,sum(invgst) as gst from invoicerecord1 where cktid='$value'";
$result5=mysqli_query($conn,$sql5) or die('query failed'.mysqli_error($conn));
$arrdata5=mysqli_fetch_assoc($result5);
//receive
$sql6="select sum(payment_receive) AS receive,sum(tdsdeduction) as tds from paymentreceive where cktid='$value' ";
$result6=mysqli_query($conn,$sql6) or die('query failed'.mysqli_error($conn));
$arrdata6=mysqli_fetch_assoc($result6);


?>
<?php 
$pl=($arrdata6['receive']+$arrdata6['tds'])-$future=$arrdata2['mrc']*$arrdata5['term']+$arrdata2['otc'];
$pototal=$pototal+$pl;
$receive=$arrdata6['receive']+$arrdata6['tds'];
$totalreceive=$totalreceive+$receive;
$monthlypayment=$monthlypayment+$arrdatam['amount'];
//$inv=$arrdata4_1['invtotal'];
?>
<tr style="background-color:<?php if($pl<-1){echo "red";}?>" class=text-<?php if($pl<-1){echo "white";}?>>
					 <td style="padding:2px"><?php echo $value;?></td>
					 <td style="padding:2px"><?php echo $arrdata1['CNAME']?></td>
					 <td style="padding:2px"><?php echo $arrdata1['City']?>/ <?php echo $arrdata1['Plan']?></td>
					 <td style="padding:2px"><?php echo $poarrdata1['mrcvalue']*$poarrdata1['peroid']+$poarrdata1['otcvalue']?></td>
					 <td style="padding:2px"><?php echo $receive=$arrdata6['receive']+$arrdata6['tds'];?></td>
					 <td style="padding:2px; background-color:green" class="text-white"><?php echo $future=($arrdata2['mrc']*$arrdata5['term'])+$arrdata2['otc']?></td>
					 <td style="padding:2px"><?php echo $arrdatam['amount']?></td>
					 <td style="padding:2px"><?php echo $arrdatam['paymentdate']?></td>
					 <td style="padding:2px"STYLE="background-color:red" class="text-green"><?php echo $paid=$arrdata3['paid']?></td>
					 <td style="padding:2px"><?php echo $pl;?></td>
                     <td align="center">
                        <a href="viewall.php?updateid=<?php echo $value?>" class="text-primary"><i class="fa fa-fw fa-edit"></i> Edit</a>
                        </td>
                  </tr>

<?php
}
}
}
}
?>
			   <thead></thead>
               </tbody>
            </table>
			<div class="row">
                            <div class="col-xl-3 col-md-6">
                                <div class="card bg-primary text-white mb-4">
                                    <div class="card-body"><?php echo $totalinv;?></div>
                                    
                                </div>
                            </div>
                            <div class="col-xl-3 col-md-6">
                                <div class="card bg-warning text-white mb-4">
                                    <div class="card-body"><?php echo $monthlypayment;?></div>
                                   
                                </div>
                            </div>
                            <div class="col-xl-3 col-md-6">
                                <div class="card bg-success text-white mb-4">
                                    <div class="card-body"><?php echo $arrdatar['receivetotal'];?></div>
                                    
                                </div>
                            </div>
                             <div class="col-xl-3 col-md-6">
                                <div class="card bg-primary text-white mb-4">
                                    <div class="card-body"><?php echo $arrdatar1['receive'];?></div>
                                   
                                </div>
                            </div>
                            <div class="col-xl-3 col-md-6">
                                <div class="card bg-success text-white mb-4">
                                    <div class="card-body"><?php echo $diff=$arrdatar1['receive']-$monthlypayment;?></div>
                                    
                                </div>
                            </div>
                        </div>
   
<?php 
include('includes/footer.php');
include('includes/scripts.php');
?>