<?php
session_start();
error_reporting(0);
include('includes/config.php');
require_once('includes/blood-request-actions.php');
if (!isset($_SESSION['alogin']) || strlen($_SESSION['alogin']) === 0) {
	header('location:index.php');
	exit;
}

$statusOptions = array('Pending', 'Accepted', 'Declined', 'Completed');
$statusFilter = isset($_GET['status']) && is_string($_GET['status'])
	&& in_array($_GET['status'], $statusOptions, true)
	? $_GET['status']
	: '';
$searchTerm = isset($_GET['searchdata']) && is_string($_GET['searchdata'])
	? trim($_GET['searchdata'])
	: '';
$actionMessage = '';
$actionMessageType = 'info';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['request_action'])) {
	$requestId = isset($_POST['request_id']) && is_string($_POST['request_id']) && ctype_digit($_POST['request_id'])
		? (int) $_POST['request_id']
		: 0;
	$requestStatus = isset($_POST['request_status']) && is_string($_POST['request_status'])
		? $_POST['request_status']
		: '';
	$actionResult = bbdmsHandleAdminBloodRequestAction($dbh, $requestId, $_POST['request_action'], $requestStatus);
	$actionMessage = $actionResult['message'];
	$actionMessageType = $actionResult['type'];
}

$sql = 'SELECT r.ID, r.BloodDonarID, r.name, r.EmailId, r.ContactNumber, r.BloodRequirefor,
		r.Message, r.ApplyDate, r.Status, r.RespondedAt,
		d.FullName, d.MobileNumber AS DonorMobileNumber, d.BloodGroup
	FROM tblbloodrequirer AS r
	INNER JOIN tblblooddonars AS d ON d.id = r.BloodDonarID';
$conditions = array();
$parameters = array();
if ($statusFilter !== '') {
	$conditions[] = 'r.Status = :status';
	$parameters[':status'] = $statusFilter;
}
if ($searchTerm !== '') {
	$conditions[] = '(d.FullName LIKE :donor_name OR d.MobileNumber LIKE :donor_phone
		OR r.name LIKE :requester_name OR r.ContactNumber LIKE :requester_phone)';
	$searchPattern = '%' . $searchTerm . '%';
	$parameters[':donor_name'] = $searchPattern;
	$parameters[':donor_phone'] = $searchPattern;
	$parameters[':requester_name'] = $searchPattern;
	$parameters[':requester_phone'] = $searchPattern;
}
if ($conditions) {
	$sql .= ' WHERE ' . implode(' AND ', $conditions);
}
$sql .= ' ORDER BY r.ApplyDate DESC';
$query = $dbh->prepare($sql);
$query->execute($parameters);
$results = $query->fetchAll(PDO::FETCH_OBJ);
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

				

						<div class="panel-body">
										<form method="get" name="search" class="form-horizontal">
											<div class="form-group">
												<label class="col-sm-4 control-label">Search by Donor or Requirer Name / Phone Number</label>
												<div class="col-sm-8">
													<input type="text" class="form-control" name="searchdata" id="searchdata" value="<?php echo htmlentities($searchTerm, ENT_QUOTES, 'UTF-8'); ?>">
												</div>
											</div>
											<div class="form-group">
												<label class="col-sm-4 control-label" for="statusFilter">Status</label>
												<div class="col-sm-8">
													<select class="form-control" id="statusFilter" name="status">
														<option value=""<?php echo $statusFilter === '' ? ' selected' : ''; ?>>All</option>
														<?php foreach ($statusOptions as $statusOption) { ?>
															<option value="<?php echo htmlentities($statusOption, ENT_QUOTES, 'UTF-8'); ?>"<?php echo $statusFilter === $statusOption ? ' selected' : ''; ?>><?php echo htmlentities($statusOption, ENT_QUOTES, 'UTF-8'); ?></option>
														<?php } ?>
													</select>
												</div>
											</div>
											<div class="hr-dashed"></div>
											
										
								
											
											<div class="form-group">
												<div class="col-sm-8 col-sm-offset-4">
								
													<button class="btn btn-primary" type="submit">Filter Requests</button>
												</div>
											</div>

										</form>

									</div>
					<div class="col-md-12">

						<!-- Zero Configuration Table -->
						<div class="panel panel-default">
							<div class="panel-heading">Blood Info<?php if ($statusFilter !== '') { ?> - <?php echo htmlentities($statusFilter, ENT_QUOTES, 'UTF-8'); ?><?php } ?></div>
							<div class="panel-body">
								<?php if ($actionMessage !== '') { ?>
									<div class="alert alert-<?php echo htmlentities($actionMessageType, ENT_QUOTES, 'UTF-8'); ?>" role="alert"><?php echo htmlentities($actionMessage, ENT_QUOTES, 'UTF-8'); ?></div>
								<?php } ?>
							
								<table border="1" class="table table-responsive">
                                    <thead>
                                         <tr>
                                         	<th>S.No</th>
                                          <th>Name of Donar</th>
                                          <th>Conatact Number of Donar</th>
                                            <th>Name of Requirer</th>
                                            <th>Mobile Number of Requirer</th>
                                            <th>Email of Requirer</th>
                                            <th>Blood Require For</th>
                                            <th>Message of Requirer</th>
                                            <th>Apply Date</th>
                                            <th>Status</th>
                                            <th>Responded At</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                   
                                    <tbody>
										<?php if ($results) {
											$cnt = 1;
											foreach ($results as $row) {
												$statusClasses = array(
													'Pending' => 'warning',
													'Accepted' => 'success',
													'Declined' => 'danger',
													'Completed' => 'primary'
												);
												$statusClass = isset($statusClasses[$row->Status]) ? $statusClasses[$row->Status] : 'default';
										?>
											<tr>
												<td><?php echo htmlentities($cnt, ENT_QUOTES, 'UTF-8'); ?></td>
												<td><?php echo htmlentities($row->FullName, ENT_QUOTES, 'UTF-8'); ?></td>
												<td><?php echo htmlentities($row->DonorMobileNumber, ENT_QUOTES, 'UTF-8'); ?></td>
												<td><?php echo htmlentities($row->name, ENT_QUOTES, 'UTF-8'); ?></td>
												<td><?php echo htmlentities($row->ContactNumber, ENT_QUOTES, 'UTF-8'); ?></td>
												<td><?php echo htmlentities($row->EmailId, ENT_QUOTES, 'UTF-8'); ?></td>
												<td><?php echo htmlentities($row->BloodRequirefor, ENT_QUOTES, 'UTF-8'); ?></td>
												<td><?php echo nl2br(htmlentities($row->Message, ENT_QUOTES, 'UTF-8')); ?></td>
												<td><?php echo htmlentities($row->ApplyDate, ENT_QUOTES, 'UTF-8'); ?></td>
												<td><span class="label label-<?php echo htmlentities($statusClass, ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlentities($row->Status, ENT_QUOTES, 'UTF-8'); ?></span></td>
												<td><?php echo $row->RespondedAt ? htmlentities($row->RespondedAt, ENT_QUOTES, 'UTF-8') : '&mdash;'; ?></td>
												<td>
													<form method="post" class="form-inline">
														<input type="hidden" name="request_id" value="<?php echo (int) $row->ID; ?>">
														<div class="form-group">
															<select class="form-control" name="request_status" aria-label="Override request status">
																<?php foreach ($statusOptions as $statusOption) { ?>
																	<option value="<?php echo htmlentities($statusOption, ENT_QUOTES, 'UTF-8'); ?>"<?php echo $row->Status === $statusOption ? ' selected' : ''; ?>><?php echo htmlentities($statusOption, ENT_QUOTES, 'UTF-8'); ?></option>
																<?php } ?>
															</select>
														</div>
														<button type="submit" name="request_action" value="update_status" class="btn btn-primary btn-sm">Update</button>
														<button type="submit" name="request_action" value="delete" class="btn btn-danger btn-sm" onclick="return confirm('Delete this request?');">Delete</button>
													</form>
												</td>
											</tr>
										<?php
												$cnt++;
											}
										} else { ?>
											<tr>
												<th colspan="12" style="color:red;">No records found.</th>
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
