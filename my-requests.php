<?php
session_start();
error_reporting(0);
include('includes/config.php');

$uid = isset($_SESSION['bbdmsdid']) && is_numeric($_SESSION['bbdmsdid'])
	? (int) $_SESSION['bbdmsdid']
	: 0;
if ($uid <= 0) {
	header('location:logout.php');
	exit;
}

$sql = 'SELECT r.Status, r.ApplyDate,
		d.FullName AS DonorName,
		d.BloodGroup AS DonorBloodGroup,
		d.MobileNumber AS DonorPhone,
		d.EmailId AS DonorEmail,
		d.Address AS DonorAddress
	FROM tblbloodrequirer AS r
	INNER JOIN tblblooddonars AS d ON d.id = r.BloodDonarID
	WHERE r.EmailId = (SELECT EmailId FROM tblblooddonars WHERE id = :uid)
	ORDER BY r.ApplyDate DESC';
$query = $dbh->prepare($sql);
$query->bindValue(':uid', $uid, PDO::PARAM_INT);
$query->execute();
$requests = $query->fetchAll(PDO::FETCH_OBJ);
?>
<!DOCTYPE html>
<html lang="zxx">

<head>
	<title>Blood Bank Donor Management System | My Requests</title>
	<script>
		addEventListener("load", function () {
			setTimeout(hideURLbar, 0);
		}, false);

		function hideURLbar() {
			window.scrollTo(0, 1);
		}
	</script>
	<link rel="stylesheet" href="css/bootstrap.css">
	<link rel="stylesheet" href="css/style.css" type="text/css" media="all" />
	<link rel="stylesheet" href="css/fontawesome-all.css">
	<link rel="stylesheet" href="css/modern-frontend.css?v=20261222-1945">
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,400;0,500;0,600;0,700;1,400;1,700&amp;display=swap" rel="stylesheet">
</head>

<body class="account-page">
	<?php include('includes/header.php'); ?>

	<div class="inner-banner-w3ls">
		<div class="container"></div>
	</div>
	<div class="breadcrumb-agile">
		<div aria-label="breadcrumb">
			<ol class="breadcrumb">
				<li class="breadcrumb-item"><a href="index.php">Home</a></li>
				<li class="breadcrumb-item active" aria-current="page">My Requests</li>
			</ol>
		</div>
	</div>

	<section class="py-5">
		<div class="container">
			<div class="w3ls-titles text-center mb-5">
				<h3 class="title">My Blood Requests</h3>
				<span><i class="fas fa-hand-holding-heart"></i></span>
			</div>
			<div class="table-responsive request-table-card">
				<table class="table">
					<thead>
						<tr>
							<th>Donor Name</th>
							<th>Blood Group</th>
							<th>Status</th>
							<th>Apply Date</th>
							<th>Contact</th>
						</tr>
					</thead>
					<tbody>
						<?php if ($requests) { ?>
							<?php foreach ($requests as $request) {
								$status = isset($request->Status) ? $request->Status : '';
								$statusClasses = array(
									'Pending' => 'warning',
									'Accepted' => 'success',
									'Declined' => 'danger',
									'Completed' => 'primary'
								);
								$statusClass = isset($statusClasses[$status]) ? $statusClasses[$status] : 'secondary';
							?>
								<tr>
									<td><?php echo htmlentities($request->DonorName, ENT_QUOTES, 'UTF-8'); ?></td>
									<td><?php echo htmlentities($request->DonorBloodGroup, ENT_QUOTES, 'UTF-8'); ?></td>
									<td><span class="badge badge-<?php echo htmlentities($statusClass, ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlentities($status, ENT_QUOTES, 'UTF-8'); ?></span></td>
									<td><?php echo htmlentities($request->ApplyDate, ENT_QUOTES, 'UTF-8'); ?></td>
									<td>
										<?php if ($status === 'Accepted') {
											$phoneForCall = preg_replace('/[^0-9+]/', '', (string) $request->DonorPhone);
											$phoneForWhatsapp = preg_replace('/\D/', '', (string) $request->DonorPhone);
											if ($phoneForWhatsapp !== '' && substr($phoneForWhatsapp, 0, 3) !== '977') {
												$phoneForWhatsapp = '977' . ltrim($phoneForWhatsapp, '0');
											}
										?>
											<div><?php echo htmlentities($request->DonorPhone, ENT_QUOTES, 'UTF-8'); ?></div>
											<div><?php echo htmlentities($request->DonorEmail, ENT_QUOTES, 'UTF-8'); ?></div>
											<?php if ($phoneForCall !== '') { ?>
												<a class="btn btn-success btn-sm mt-1" href="tel:<?php echo htmlentities($phoneForCall, ENT_QUOTES, 'UTF-8'); ?>">Call</a>
											<?php } ?>
											<?php if ($phoneForWhatsapp !== '') { ?>
												<a class="btn btn-success btn-sm mt-1" href="https://wa.me/<?php echo rawurlencode($phoneForWhatsapp); ?>" target="_blank" rel="noopener noreferrer">WhatsApp</a>
											<?php } ?>
										<?php } else { ?>
											Waiting for donor to accept
										<?php } ?>
									</td>
								</tr>
							<?php } ?>
						<?php } else { ?>
							<tr>
								<td colspan="5" class="text-center">You have not sent any blood requests yet.</td>
							</tr>
						<?php } ?>
					</tbody>
				</table>
			</div>
		</div>
	</section>

	<?php include('includes/footer.php'); ?>
	<script src="js/jquery-2.2.3.min.js"></script>
	<script src="js/fixed-nav.js"></script>
	<script src="js/SmoothScroll.min.js"></script>
	<script src="js/move-top.js"></script>
	<script src="js/easing.js"></script>
	<script src="js/medic.js"></script>
	<script src="js/bootstrap.js"></script>
</body>

</html>
