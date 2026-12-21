<?php 
session_start();
session_regenerate_id(true);
include('includes/config.php');

if(strlen($_SESSION['alogin'])==0)
	{	
	header("Location: index.php"); //
	}
	else{?>
<div class="table-responsive" style="overflow-x: auto; -webkit-overflow-scrolling: touch;">
<table border="1">
									<thead>
										<tr>
										<th>#</th>
											<th>Name</th>
											<th>Mobile No</th>
											<th>Email</th>
											<th>Age</th>
											<th>Gender</th>
											<th>Blood Group</th>
											<th>address</th>
											<th>Message </th>
											<th>posting date </th>
										</tr>
									</thead>

<?php 
$filename="Donor list";
$sql = "SELECT * from  tblblooddonars ";
$query = $dbh -> prepare($sql);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
$cnt=1;
if($query->rowCount() > 0)
{
foreach($results as $result)
{				

echo '  
<tr>  
<td>'.$cnt.'</td>
<td>'.$result->FullName.'</td>
<td>'.$result->MobileNumber.'</td>
<td>'.$result->EmailId.'</td>
<td>'.$result->Gender.'</td>
<td>'.$result->Age.'</td>
 <td>'.$result->BloodGroup.'</td>
  <td>'.$result->Address.'</td>
   <td>'.$result->Message.'</td>
  <td>'.$result->PostingDate.'</td>
</tr>  
';
header("Content-type: application/octet-stream");
header("Content-Disposition: attachment; filename=".$filename."-report.xls");
header("Pragma: no-cache");
header("Expires: 0");
			$cnt++;
			}
	}
?>
</table>
</div>
<?php } ?>