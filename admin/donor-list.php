<?php
session_start();
error_reporting(0);
include('includes/config.php');
if(strlen($_SESSION['alogin'])==0)
	{	
header('location:index.php');
}
else{
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['toggle_location'])) {
	$locationDonorId = isset($_POST['donor_id']) && is_string($_POST['donor_id']) && ctype_digit($_POST['donor_id'])
		? (int) $_POST['donor_id']
		: 0;
	if ($locationDonorId <= 0) {
		$error = 'Invalid donor selected for location update.';
	} else {
		$locationToggleQuery = $dbh->prepare('UPDATE tblblooddonars
			SET is_location_enabled = IF(is_location_enabled = 1, 0, 1),
				location_updated_at = NOW()
			WHERE id = :id AND latitude IS NOT NULL AND longitude IS NOT NULL');
		$locationToggleQuery->bindValue(':id', $locationDonorId, PDO::PARAM_INT);
		$locationToggleQuery->execute();
		if ($locationToggleQuery->rowCount() > 0) {
			$msg = 'Donor location visibility updated successfully.';
		} else {
			$error = 'Location cannot be toggled until the donor has saved coordinates.';
		}
	}
}

if(isset($_REQUEST['hidden']))
	{
$eid=intval($_GET['hidden']);
$status="0";
$sql = "UPDATE tblblooddonars SET Status=:status WHERE  id=:eid";
$query = $dbh->prepare($sql);
$query -> bindParam(':status',$status, PDO::PARAM_STR);
$query-> bindParam(':eid',$eid, PDO::PARAM_STR);
$query -> execute();

$msg="Donor details hidden Successfully";
}


if(isset($_REQUEST['public']))
	{
$aeid=intval($_GET['public']);
$status=1;

$sql = "UPDATE tblblooddonars SET Status=:status WHERE  id=:aeid";
$query = $dbh->prepare($sql);
$query -> bindParam(':status',$status, PDO::PARAM_STR);
$query-> bindParam(':aeid',$aeid, PDO::PARAM_STR);
$query -> execute();

$msg="Donor details public";
}
//Code for Deletion
if(isset($_REQUEST['del']))
	{
$did=intval($_GET['del']);
$sql = "delete from tblblooddonars WHERE  id=:did";
$query = $dbh->prepare($sql);
$query-> bindParam(':did',$did, PDO::PARAM_STR);
$query -> execute();

$msg="Record deleted Successfully ";
}

 ?>

<!doctype html>
<html lang="en" class="no-js">

<head>
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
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
	<!-- Admin Stye -->
	<link rel="stylesheet" href="css/style.css">
	<link rel="stylesheet" href="css/modern-admin.css">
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

				<div class="row">
					<div class="col-md-12">

						<h2 class="page-title">Donors List</h2>

						<!-- Zero Configuration Table -->
						<div class="panel panel-default">
							<div class="panel-heading">Donors Info</div>
								<a href="download-records.php" style="font-size:16px;" class="btn btn-info">Download Donor List</a>
							<div class="panel-body">
							<?php if($error){?><div class="errorWrap"><strong>ERROR</strong>:<?php echo htmlentities($error); ?> </div><?php } 
				else if($msg){?><div class="succWrap"><strong>SUCCESS</strong>:<?php echo htmlentities($msg); ?> </div><?php }?>
			

								<div class="table-responsive" style="overflow-x: auto; -webkit-overflow-scrolling: touch;">
								<table id="zctb" class="display table table-striped table-bordered table-hover donor-list-table" cellspacing="0" width="100%">
									<thead>
										<tr>
										<th>#</th>
											<th>Name</th>
											<th>Mobile No</th>
											<th>Email</th>
											<th>Blood Group</th>
											<th>Address</th>
											<th>Location</th>
											<th>Message</th>
											<th>Action</th>
										</tr>
									</thead>
									<tfoot>
										<tr>
										<th>#</th>
										<th>Name</th>
											<th>Mobile No</th>
											<th>Email</th>
											<th>Blood Group</th>
											<th>Address</th>
											<th>Location</th>
											<th>Message</th>
											<th>Action</th>
										</tr>
									</tfoot>
									<tbody>

<?php $sql = "SELECT * from  tblblooddonars ";
$query = $dbh -> prepare($sql);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
$cnt=1;
if($query->rowCount() > 0)
{
foreach($results as $result)
{				?>	
										<?php
										$hasLocationCoordinates = $result->latitude !== null && $result->longitude !== null;
										$locationIsEnabled = (int) $result->is_location_enabled === 1;
										if (!$hasLocationCoordinates) {
											$locationLabel = 'Not Set';
											$locationBadge = 'warning';
										} elseif ($locationIsEnabled) {
											$locationLabel = 'Active';
											$locationBadge = 'success';
										} else {
											$locationLabel = 'Hidden';
											$locationBadge = 'default';
										}
										?>
										<tr>
											<td><?php echo htmlentities($cnt);?></td>
											<td>
												<?php echo htmlentities($result->FullName);?>
												<small class="donor-demographics"><?php echo htmlentities($result->Age); ?> / <?php echo htmlentities($result->Gender); ?></small>
											</td>
											<td><?php echo htmlentities($result->MobileNumber);?></td>
											<td class="table-cell-wrap"><?php echo htmlentities($result->EmailId);?></td>
											<td><?php echo htmlentities($result->BloodGroup);?></td>
											<td class="table-cell-wrap"><?php echo htmlentities($result->Address);?></td>
											<td class="donor-location">
												<span class="label label-<?php echo htmlentities($locationBadge, ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlentities($locationLabel, ENT_QUOTES, 'UTF-8'); ?></span>
												<?php if (!empty($result->location_updated_at)) { ?>
													<small class="donor-location-updated" title="Location updated: <?php echo htmlentities($result->location_updated_at, ENT_QUOTES, 'UTF-8'); ?>">Updated: <?php echo htmlentities($result->location_updated_at, ENT_QUOTES, 'UTF-8'); ?></small>
												<?php } ?>
												<form method="post" class="donor-location-form">
													<input type="hidden" name="donor_id" value="<?php echo (int) $result->id; ?>">
													<?php if ($hasLocationCoordinates) { ?>
														<button type="submit" name="toggle_location" value="1" class="btn btn-xs btn-default" title="<?php echo $locationIsEnabled ? 'Disable location sharing' : 'Enable location sharing'; ?>">
															<?php echo $locationIsEnabled ? 'Disable' : 'Enable'; ?>
														</button>
													<?php } else { ?>
														<button type="button" class="btn btn-xs btn-default" disabled title="Coordinates must be saved before location sharing can be toggled">Unavailable</button>
													<?php } ?>
												</form>
											</td>
											<td><span class="donor-message" title="<?php echo htmlentities($result->Message, ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlentities($result->Message);?></span></td>
										
										
										<td>
											<div class="donor-actions">
<?php if($result->status==1)
{?>
<a href="donor-list.php?hidden=<?php echo htmlentities($result->id);?>" onclick="return confirm('Do you really want to hiidden this detail')" class="btn btn-primary btn-xs">Hide</a>
<?php } else {?>

<a href="donor-list.php?public=<?php echo htmlentities($result->id);?>" onclick="return confirm('Do you really want to Public this detail')" class="btn btn-primary btn-xs">Publish</a>

<?php } ?>
<a href="donor-list.php?del=<?php echo htmlentities($result->id);?>" onclick="return confirm('Do you really want to delete this record')" class="btn btn-danger btn-xs">Delete</a>
											</div>
</td>

										</tr>
										<?php $cnt=$cnt+1; }} ?>
										
									</tbody>
								</table>
								</div>

						

							</div>
						</div>

					

					</div>
				</div>

			</div>
		</div>
	</div>

	<!-- Loading Scripts -->
	<script src="js/jquery.min.js"></script>
	<script src="js/bootstrap.min.js"></script>
	<script src="js/jquery.dataTables.min.js"></script>
	<script src="js/dataTables.bootstrap.min.js"></script>
	<script src="js/main.js"></script>
</body>
</html>
<?php } ?>
