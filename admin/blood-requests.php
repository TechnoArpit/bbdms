<?php
session_start();
error_reporting(0);
include('includes/config.php');
if(strlen($_SESSION['alogin'])==0)
	{	
header('location:index.php');
}
else{
	$statusFilter = isset($_GET['status']) && is_string($_GET['status'])
		&& in_array($_GET['status'], array('Pending', 'Accepted', 'Declined', 'Completed'), true)
		? $_GET['status']
		: '';


 ?>

<!doctype html>
<html lang="en" class="no-js">

<head>
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1">
	<meta name="description" content="">
	<meta name="author" content="">
	<meta name="theme-color" content="#3e454c">
	
	<title>BBDMS | Donor List  </title>

	<!-- Font awesome -->
	<link rel="stylesheet" href="css/font-awesome.min.css">
	<!-- Sandstone Bootstrap CSS -->
	<link rel="stylesheet" href="css/bootstrap.min.css">
	<!-- Bootstrap Datatables -->
	<link rel="stylesheet" href="css/dataTables.bootstrap.min.css">
	<!-- Bootstrap social button library -->
	<link rel="stylesheet" href="css/bootstrap-social.css">
	<!-- Bootstrap select -->
	<link rel="stylesheet" href="css/bootstrap-select.css">
	<!-- Bootstrap file input -->
	<link rel="stylesheet" href="css/fileinput.min.css">
	<!-- Awesome Bootstrap checkbox -->
	<link rel="stylesheet" href="css/awesome-bootstrap-checkbox.css">
	<!-- Admin Stye -->
	<link rel="stylesheet" href="css/style.css">
  <style>
		.errorWrap {
    padding: 10px;
    margin: 0 0 20px 0;
    background: #fff;
    border-left: 4px solid #dd3d36;
    -webkit-box-shadow: 0 1px 1px 0 rgba(0,0,0,.1);
    box-shadow: 0 1px 1px 0 rgba(0,0,0,.1);
}
.succWrap{
    padding: 10px;
    margin: 0 0 20px 0;
    background: #fff;
    border-left: 4px solid #5cb85c;
    -webkit-box-shadow: 0 1px 1px 0 rgba(0,0,0,.1);
    box-shadow: 0 1px 1px 0 rgba(0,0,0,.1);
}
		</style>

</head>

<body>
	<?php include('includes/header.php');?>

	<div class="ts-main-content">
		<?php include('includes/leftbar.php');?>
		<div class="content-wrapper">
			<div class="container-fluid">

				

					
					<div class="col-md-12">



						<!-- Zero Configuration Table -->
						<div class="panel panel-default">
							<div class="panel-heading">Blood Info<?php if ($statusFilter !== '') { ?> - <?php echo htmlentities($statusFilter, ENT_QUOTES, 'UTF-8'); ?><?php } ?></div>
							<div class="panel-body">
							
								<table border="1" class="table table-responsive">
                                    <thead>
                                         <tr>
                                         	<th>S.No</th>
                                          <th>Name of Donar</th>
                                          <th>Conatact Number of Donar</th>
                                          <th>Blood Group</th>
                                            <th>Name of Requirer</th>
                                            <th>Mobile Number of Requirer</th>
                                            <th>Email of Requirer</th>
                                            <th>Blood Require For</th>
                                            <th>Message of Requirer</th>
                                            <th>Apply Date</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                   
                                    <tbody>
                                       
                                        <?php
                                          
$sql = 'SELECT r.BloodDonarID, r.name, r.EmailId, r.ContactNumber, r.BloodRequirefor,
		r.Message, r.ApplyDate, r.Status, d.id AS donid, d.FullName, d.MobileNumber, d.BloodGroup
	FROM tblbloodrequirer AS r
	INNER JOIN tblblooddonars AS d ON d.id = r.BloodDonarID';
if ($statusFilter !== '') {
	$sql .= ' WHERE r.Status = :status';
}
$sql .= ' ORDER BY r.ApplyDate DESC';
$query = $dbh->prepare($sql);
if ($statusFilter !== '') {
	$query->bindValue(':status', $statusFilter, PDO::PARAM_STR);
}
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
$cnt=1;
if($query->rowCount() > 0)
{
foreach($results as $row)
{               ?>
                                            <td><?php echo htmlentities($cnt);?></td>
                                            <td><?php  echo htmlentities($row->FullName);?></td>
                                            <td><?php  echo htmlentities($row->MobileNumber);?></td>
                                            <td><?php  echo htmlentities($row->BloodGroup);?></td>
                                        <td><?php  echo htmlentities($row->name);?></td>
                                             <td><?php  echo htmlentities($row->ContactNumber);?></td>
                                             <td><?php  echo htmlentities($row->EmailId);?></td>
                                          <td><?php  echo htmlentities($row->BloodRequirefor);?></td>
                                          
                     
                 <td><?php  echo htmlentities($row->Message);?> 
                  </td>
                               
                                            <td>
                                              <?php  echo htmlentities($row->ApplyDate);?>  
                                            </td>
                                            <td>
												<?php
												$statusClasses = array(
													'Pending' => 'warning',
													'Accepted' => 'success',
													'Declined' => 'danger',
													'Completed' => 'primary'
												);
												$statusClass = isset($statusClasses[$row->Status]) ? $statusClasses[$row->Status] : 'default';
												?>
												<span class="label label-<?php echo htmlentities($statusClass, ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlentities($row->Status, ENT_QUOTES, 'UTF-8'); ?></span>
											</td>
                                        </tr>
                                    <?php $cnt=$cnt+1;}} else {?>
                                        <tr>
                                            <th colspan="11" style="color:red;"> No Record found</th>
                                        </tr>
                                    <?php } ?>
                                    </tbody>
                                </table>

						

							</div>
						</div>

					

					</div>
				</div>

			</div>
		</div>
	</div>

	<!-- Loading Scripts -->
	<script src="js/jquery.min.js"></script>
	<script src="js/bootstrap-select.min.js"></script>
	<script src="js/bootstrap.min.js"></script>
	<script src="js/jquery.dataTables.min.js"></script>
	<script src="js/dataTables.bootstrap.min.js"></script>
	<script src="js/Chart.min.js"></script>
	<script src="js/fileinput.js"></script>
	<script src="js/chartData.js"></script>
	<script src="js/main.js"></script>
</body>
</html>
<?php } ?>
