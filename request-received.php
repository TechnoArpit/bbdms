
<?php 
session_start();
error_reporting(0);
include('includes/config.php');
require_once('includes/notifications.php');
$uid = isset($_SESSION['bbdmsdid']) && is_numeric($_SESSION['bbdmsdid'])
	? (int) $_SESSION['bbdmsdid']
	: 0;
if ($uid <= 0) {
	header('location:logout.php');
	exit;
}

$actionMessage = '';
$actionMessageClass = 'info';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$requestId = isset($_POST['request_id']) && is_string($_POST['request_id']) && ctype_digit($_POST['request_id'])
		? (int) $_POST['request_id']
		: 0;
	$action = isset($_POST['request_action']) && is_string($_POST['request_action'])
		? $_POST['request_action']
		: '';
	$statusUpdates = array(
		'accept' => array('Accepted', 'Pending'),
		'decline' => array('Declined', 'Pending'),
		'complete' => array('Completed', 'Accepted')
	);

	if ($requestId <= 0 || !isset($statusUpdates[$action])) {
		$actionMessage = 'Invalid request action. Please try again.';
		$actionMessageClass = 'danger';
	} else {
		list($newStatus, $expectedStatus) = $statusUpdates[$action];
		try {
			$requesterQuery = $dbh->prepare('SELECT r.name AS RequesterName, r.EmailId AS RequesterEmail, d.FullName AS DonorName
				FROM tblbloodrequirer AS r
				INNER JOIN tblblooddonars AS d ON d.id = r.BloodDonarID
				WHERE r.ID = :rid AND r.BloodDonarID = :uid AND r.Status = :current_status');
			$requesterQuery->execute(array(
				':rid' => $requestId,
				':uid' => $uid,
				':current_status' => $expectedStatus
			));
			$requester = $requesterQuery->fetch(PDO::FETCH_OBJ);
			if (!$requester) {
				$actionMessage = 'This request was not found or has already been updated.';
				$actionMessageClass = 'warning';
			} else {
				$updateQuery = $dbh->prepare('UPDATE tblbloodrequirer
					SET Status = :status, IsRead = 1, RespondedAt = NOW()
					WHERE ID = :rid AND BloodDonarID = :uid AND Status = :current_status');
				$updateQuery->execute(array(
					':status' => $newStatus,
					':rid' => $requestId,
					':uid' => $uid,
					':current_status' => $expectedStatus
				));
				if ($updateQuery->rowCount() > 0) {
					if ($newStatus === 'Accepted' || $newStatus === 'Declined') {
						$notificationSent = bbdmsSendNotification(
							$requester->RequesterEmail,
							'Your blood request was ' . strtolower($newStatus),
							"Hello " . $requester->RequesterName . ",\n\n"
								. "Your blood request to " . $requester->DonorName . " was " . strtolower($newStatus) . ".\n"
								. ($newStatus === 'Accepted'
									? "Log in to BBDMS and open My Account > My Requests to view the donor's contact details.\n"
									: "You can search for another nearby donor on BBDMS.\n")
						);
						if ($notificationSent) {
							$actionMessage = 'Request ' . strtolower($newStatus) . ' and requester notified by email.';
							$actionMessageClass = 'success';
						} else {
							$actionMessage = 'Request ' . strtolower($newStatus) . ', but the requester notification email could not be sent.';
							$actionMessageClass = 'warning';
						}
					} else {
						$actionMessage = 'Request status updated to ' . $newStatus . '.';
						$actionMessageClass = 'success';
					}
				} else {
					$actionMessage = 'This request was not found or has already been updated.';
					$actionMessageClass = 'warning';
				}
			}
		} catch (PDOException $exception) {
			$actionMessage = 'Unable to update the request. Please try again.';
			$actionMessageClass = 'danger';
		}
	}
}
?>
<!DOCTYPE html>
<html lang="zxx">

<head>
	<title>Blood Bank Donar Management System !! Request Received</title>
	
	<script>
		addEventListener("load", function () {
			setTimeout(hideURLbar, 0);
		}, false);

		function hideURLbar() {
			window.scrollTo(0, 1);
		}
	</script>
	<script type="text/javascript">
function checkpass()
{
if(document.changepassword.newpassword.value!=document.changepassword.confirmpassword.value)
{
alert('New Password and Confirm Password field does not match');
document.changepassword.confirmpassword.focus();
return false;
}
return true;
}   

</script>

	<!-- Custom-Files -->
	<link rel="stylesheet" href="css/bootstrap.css">
	<!-- Bootstrap-Core-CSS -->
	<link rel="stylesheet" href="css/style.css" type="text/css" media="all" />
	<!-- Style-CSS -->
	<link rel="stylesheet" href="css/fontawesome-all.css">
	<!-- Font-Awesome-Icons-CSS -->
	<link rel="stylesheet" href="css/modern-frontend.css?v=20261222-1945">
	<!-- //Custom-Files -->

	<!-- Web-Fonts -->
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,400;0,500;0,600;0,700;1,400;1,700&amp;display=swap" rel="stylesheet">
	<!-- //Web-Fonts -->

</head>

<body class="account-page requests-inbox-page">
	<?php include('includes/header.php');?>

	<!-- banner 2 -->
	<div class="inner-banner-w3ls">
		<div class="container">

		</div>
		<!-- //banner 2 -->
	</div>
	<!-- page details -->
	<div class="breadcrumb-agile">
		<div aria-label="breadcrumb">
			<ol class="breadcrumb">
				<li class="breadcrumb-item">
					<a href="index.php">Home</a>
				</li>
				<li class="breadcrumb-item active" aria-current="page">Request Received</li>
			</ol>
		</div>
	</div>
	<!-- //page details -->

	<!-- contact -->
	<div class="appointment py-5">
		<div class="py-xl-5 py-lg-3">
			<div class="w3ls-titles text-center mb-5">
				<h3 class="title">Request Received</h3>
				<span>
					<i class="fas fa-user-md"></i>
				</span>
			</div>
			<div class="d-flex">
				
				<div class="contact-right-w3l appoint-form" style="width:100% !important;">
					<h5 class="title-w3 text-center mb-5">Below is the detail of Blood Requirer.</h5>
					<?php if ($actionMessage !== '') { ?>
						<div class="alert alert-<?php echo htmlentities($actionMessageClass, ENT_QUOTES, 'UTF-8'); ?>" role="alert">
							<?php echo htmlentities($actionMessage, ENT_QUOTES, 'UTF-8'); ?>
						</div>
					<?php } ?>
					<div class="table-responsive request-table-card">
					<table class="table">
						<thead>
							<tr>
								<th>S.No</th>
								<th>Name</th>
								<th>Mobile Number</th>
								<th>Email</th>
								<th>Blood Require For</th>
								<th>Message</th>
								<th>Apply Date</th>
								<th>Status</th>
								<th>Action</th>
							</tr>
						</thead>
						<tbody>
							<?php
							$sql = 'SELECT ID, name, EmailId, ContactNumber, BloodRequirefor, Message, ApplyDate, Status
								FROM tblbloodrequirer
								WHERE BloodDonarID = :uid
								ORDER BY ApplyDate DESC';
							$query = $dbh->prepare($sql);
							$query->bindValue(':uid', $uid, PDO::PARAM_INT);
							$query->execute();
							$results = $query->fetchAll(PDO::FETCH_OBJ);
							$cnt = 1;
							if ($results) {
								foreach ($results as $row) {
									$requestStatus = isset($row->Status) ? $row->Status : '';
									$statusClasses = array(
										'Pending' => 'warning',
										'Accepted' => 'success',
										'Declined' => 'danger',
										'Completed' => 'primary'
									);
									$statusClass = isset($statusClasses[$requestStatus]) ? $statusClasses[$requestStatus] : 'secondary';
									$phoneForCall = preg_replace('/[^0-9+]/', '', (string) $row->ContactNumber);
									$phoneForWhatsapp = preg_replace('/\D/', '', (string) $row->ContactNumber);
									if ($phoneForWhatsapp !== '' && substr($phoneForWhatsapp, 0, 3) !== '977') {
										$phoneForWhatsapp = '977' . ltrim($phoneForWhatsapp, '0');
									}
							?>
								<tr>
									<td><?php echo htmlentities($cnt, ENT_QUOTES, 'UTF-8'); ?></td>
									<td><?php echo htmlentities($row->name, ENT_QUOTES, 'UTF-8'); ?></td>
									<td>
										<?php if ($requestStatus === 'Accepted') { ?>
											<?php echo htmlentities($row->ContactNumber, ENT_QUOTES, 'UTF-8'); ?>
											<?php if ($phoneForCall !== '') { ?>
												<br><a class="btn btn-success btn-sm mt-1" href="tel:<?php echo htmlentities($phoneForCall, ENT_QUOTES, 'UTF-8'); ?>">Call</a>
											<?php } ?>
											<?php if ($phoneForWhatsapp !== '') { ?>
												<br><a class="btn btn-success btn-sm mt-1" href="https://wa.me/<?php echo rawurlencode($phoneForWhatsapp); ?>" target="_blank" rel="noopener noreferrer">WhatsApp</a>
											<?php } ?>
										<?php } elseif ($requestStatus === 'Pending') { ?>
											Accept to view
										<?php } else { ?>
											&mdash;
										<?php } ?>
									</td>
									<td>
										<?php if ($requestStatus === 'Accepted') { ?>
											<?php echo htmlentities($row->EmailId, ENT_QUOTES, 'UTF-8'); ?>
										<?php } elseif ($requestStatus === 'Pending') { ?>
											Accept to view
										<?php } else { ?>
											&mdash;
										<?php } ?>
									</td>
									<td><?php echo htmlentities($row->BloodRequirefor, ENT_QUOTES, 'UTF-8'); ?></td>
									<td><?php echo nl2br(htmlentities($row->Message, ENT_QUOTES, 'UTF-8')); ?></td>
									<td><?php echo htmlentities($row->ApplyDate, ENT_QUOTES, 'UTF-8'); ?></td>
									<td><span class="badge badge-<?php echo htmlentities($statusClass, ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlentities($requestStatus, ENT_QUOTES, 'UTF-8'); ?></span></td>
									<td>
										<?php if ($requestStatus === 'Pending') { ?>
											<form method="post" class="d-inline">
												<input type="hidden" name="request_id" value="<?php echo (int) $row->ID; ?>">
												<button type="submit" name="request_action" value="accept" class="btn btn-success btn-sm">Accept</button>
												<button type="submit" name="request_action" value="decline" class="btn btn-danger btn-sm">Decline</button>
											</form>
										<?php } elseif ($requestStatus === 'Accepted') { ?>
											<form method="post" class="d-inline">
												<input type="hidden" name="request_id" value="<?php echo (int) $row->ID; ?>">
												<button type="submit" name="request_action" value="complete" class="btn btn-primary btn-sm">Mark Donated / Completed</button>
											</form>
										<?php } ?>
									</td>
								</tr>
							<?php
									$cnt++;
								}
							} else {
							?>
								<tr>
									<td colspan="9" class="text-danger">No requests found.</td>
								</tr>
							<?php } ?>
						</tbody>
					</table>
					</div>
				</div>
				<div class="clerafix"></div>
			</div>
		</div>
	</div>
	<!-- //contact -->

	<?php include('includes/footer.php');?>
	<!-- Js files -->
	<!-- JavaScript -->
	<script src="js/jquery-2.2.3.min.js"></script>
	<!-- Default-JavaScript-File -->

	<!--start-date-piker-->
	<link rel="stylesheet" href="css/jquery-ui.css" />
	<script src="js/jquery-ui.js"></script>
	<script>
		$(function () {
			$("#datepicker,#datepicker1").datepicker();
		});
	</script>
	<!-- //End-date-piker -->

	<!-- fixed navigation -->
	<script src="js/fixed-nav.js"></script>
	<!-- //fixed navigation -->

	<!-- smooth scrolling -->
	<script src="js/SmoothScroll.min.js"></script>
	<!-- move-top -->
	<script src="js/move-top.js"></script>
	<!-- easing -->
	<script src="js/easing.js"></script>
	<!--  necessary snippets for few javascript files -->
	<script src="js/medic.js"></script>

	<script src="js/bootstrap.js"></script>
	<!-- Necessary-JavaScript-File-For-Bootstrap -->

	<!-- //Js files -->

</body>

</html>