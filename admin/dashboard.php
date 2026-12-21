<?php
session_start();
error_reporting(0);
include('includes/config.php');
if (strlen($_SESSION['alogin']) === 0) {
	header('location:index.php');
	exit;
}

$pendingRequestQuery = $dbh->prepare("SELECT COUNT(*) FROM tblbloodrequirer WHERE Status = 'Pending'");
$pendingRequestQuery->execute();
$pendingRequestCount = (int) $pendingRequestQuery->fetchColumn();

$acceptedRequestQuery = $dbh->prepare("SELECT COUNT(*) FROM tblbloodrequirer WHERE Status = 'Accepted'");
$acceptedRequestQuery->execute();
$acceptedRequestCount = (int) $acceptedRequestQuery->fetchColumn();

$completedDonationQuery = $dbh->prepare("SELECT COUNT(*) FROM tblbloodrequirer WHERE Status = 'Completed'");
$completedDonationQuery->execute();
$completedDonationCount = (int) $completedDonationQuery->fetchColumn();

$locationEnabledDonorQuery = $dbh->prepare('SELECT COUNT(*) FROM tblblooddonars
	WHERE is_location_enabled = 1 AND latitude IS NOT NULL AND longitude IS NOT NULL');
$locationEnabledDonorQuery->execute();
$locationEnabledDonorCount = (int) $locationEnabledDonorQuery->fetchColumn();

$sql = 'SELECT id FROM tblbloodgroup';
$query = $dbh->prepare($sql);
$query->execute();
$results = $query->fetchAll(PDO::FETCH_OBJ);
$listedBloodGroupCount = $query->rowCount();

$sql1 = 'SELECT id FROM tblblooddonars';
$query1 = $dbh->prepare($sql1);
$query1->execute();
$results1 = $query1->fetchAll(PDO::FETCH_OBJ);
$registeredDonorCount = $query1->rowCount();

$sql6 = 'SELECT id FROM tblcontactusquery';
$query6 = $dbh->prepare($sql6);
$query6->execute();
$results6 = $query6->fetchAll(PDO::FETCH_OBJ);
$contactQueryCount = $query6->rowCount();

$sql6 = 'SELECT ID FROM tblbloodrequirer';
$query6 = $dbh->prepare($sql6);
$query6->execute();
$results6 = $query6->fetchAll(PDO::FETCH_OBJ);
$totalBloodRequestCount = $query6->rowCount();

$requestStatusCounts = array(
	'Pending' => 0,
	'Accepted' => 0,
	'Declined' => 0,
	'Completed' => 0
);
$requestStatusQuery = $dbh->prepare('SELECT Status, COUNT(*) AS Total
	FROM tblbloodrequirer
	GROUP BY Status');
$requestStatusQuery->execute();
while ($row = $requestStatusQuery->fetch(PDO::FETCH_ASSOC)) {
	if (isset($requestStatusCounts[$row['Status']])) {
		$requestStatusCounts[$row['Status']] = (int) $row['Total'];
	}
}

$donorGroupLabels = array();
$donorGroupCounts = array();
$donorGroupQuery = $dbh->prepare('SELECT BloodGroup, COUNT(*) AS Total
	FROM tblblooddonars
	GROUP BY BloodGroup
	ORDER BY BloodGroup');
$donorGroupQuery->execute();
while ($row = $donorGroupQuery->fetch(PDO::FETCH_ASSOC)) {
	$donorGroupLabels[] = $row['BloodGroup'];
	$donorGroupCounts[] = (int) $row['Total'];
}
?>
<!doctype html>
<html lang="en" class="no-js">

<head>
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="theme-color" content="#F1F5F9">
	<title>BBDMS | Admin Dashboard</title>
	<link rel="stylesheet" href="css/font-awesome.min.css">
	<link rel="stylesheet" href="css/bootstrap.min.css">
	<link rel="stylesheet" href="css/dataTables.bootstrap.min.css">
	<link rel="stylesheet" href="css/bootstrap-social.css">
	<link rel="stylesheet" href="css/bootstrap-select.css">
	<link rel="stylesheet" href="css/fileinput.min.css">
	<link rel="stylesheet" href="css/awesome-bootstrap-checkbox.css">
	<link rel="stylesheet" href="css/style.css">
	<link rel="stylesheet" href="css/modern-admin.css">
</head>

<body>
	<?php include('includes/header.php'); ?>

	<div class="ts-main-content">
		<?php include('includes/leftbar.php'); ?>
		<main class="content-wrapper">
			<div class="admin-page-header">
				<div>
					<div class="admin-breadcrumb">Admin <span>/ Dashboard</span></div>
					<h1 class="admin-page-title">Dashboard</h1>
					<p class="admin-page-subtitle">Real-time blood bank &amp; donor overview</p>
				</div>
			</div>

			<section class="admin-kpi-grid" aria-label="Blood bank key metrics">
				<article class="admin-kpi-card">
					<div class="admin-kpi-main">
						<div>
							<div class="admin-kpi-label">Pending Blood Requests</div>
							<div class="admin-kpi-value"><?php echo htmlentities($pendingRequestCount, ENT_QUOTES, 'UTF-8'); ?></div>
						</div>
						<span class="admin-kpi-icon admin-kpi-icon--pending"><i class="fa fa-clock-o" aria-hidden="true"></i></span>
					</div>
					<a class="admin-kpi-footer" href="blood-requests.php?status=Pending">View details &rarr;</a>
				</article>
				<article class="admin-kpi-card">
					<div class="admin-kpi-main">
						<div>
							<div class="admin-kpi-label">Accepted Requests</div>
							<div class="admin-kpi-value"><?php echo htmlentities($acceptedRequestCount, ENT_QUOTES, 'UTF-8'); ?></div>
						</div>
						<span class="admin-kpi-icon admin-kpi-icon--accepted"><i class="fa fa-check" aria-hidden="true"></i></span>
					</div>
					<a class="admin-kpi-footer" href="blood-requests.php?status=Accepted">View details &rarr;</a>
				</article>
				<article class="admin-kpi-card">
					<div class="admin-kpi-main">
						<div>
							<div class="admin-kpi-label">Completed Donations</div>
							<div class="admin-kpi-value"><?php echo htmlentities($completedDonationCount, ENT_QUOTES, 'UTF-8'); ?></div>
						</div>
						<span class="admin-kpi-icon admin-kpi-icon--completed"><i class="fa fa-heart" aria-hidden="true"></i></span>
					</div>
					<a class="admin-kpi-footer" href="blood-requests.php?status=Completed">View details &rarr;</a>
				</article>
				<article class="admin-kpi-card">
					<div class="admin-kpi-main">
						<div>
							<div class="admin-kpi-label">Location-Enabled Donors</div>
							<div class="admin-kpi-value"><?php echo htmlentities($locationEnabledDonorCount, ENT_QUOTES, 'UTF-8'); ?></div>
						</div>
						<span class="admin-kpi-icon admin-kpi-icon--location"><i class="fa fa-map-marker" aria-hidden="true"></i></span>
					</div>
					<a class="admin-kpi-footer" href="donor-map.php">View details &rarr;</a>
				</article>
			</section>

			<section class="admin-secondary-grid" aria-label="Additional admin summaries">
				<a class="admin-secondary-card" href="manage-bloodgroup.php">
					<span><span class="admin-secondary-label">Listed Blood Groups</span><br><span class="admin-secondary-value"><?php echo htmlentities($listedBloodGroupCount, ENT_QUOTES, 'UTF-8'); ?></span></span>
					<i class="fa fa-tint" aria-hidden="true"></i>
				</a>
				<a class="admin-secondary-card" href="donor-list.php">
					<span><span class="admin-secondary-label">Registered Donors</span><br><span class="admin-secondary-value"><?php echo htmlentities($registeredDonorCount, ENT_QUOTES, 'UTF-8'); ?></span></span>
					<i class="fa fa-users" aria-hidden="true"></i>
				</a>
				<a class="admin-secondary-card" href="manage-conactusquery.php">
					<span><span class="admin-secondary-label">Total Queries</span><br><span class="admin-secondary-value"><?php echo htmlentities($contactQueryCount, ENT_QUOTES, 'UTF-8'); ?></span></span>
					<i class="fa fa-envelope-o" aria-hidden="true"></i>
				</a>
				<a class="admin-secondary-card" href="requests-received.php">
					<span><span class="admin-secondary-label">Total Blood Requests</span><br><span class="admin-secondary-value"><?php echo htmlentities($totalBloodRequestCount, ENT_QUOTES, 'UTF-8'); ?></span></span>
					<i class="fa fa-list-alt" aria-hidden="true"></i>
				</a>
			</section>

			<section class="admin-analytics-grid" aria-label="Blood bank analytics">
				<article class="admin-panel">
					<div class="admin-panel-header">
						<h2 class="admin-panel-title">Blood Requests Overview</h2>
						<div class="admin-panel-tools">
							<button type="button" aria-label="Refresh blood requests chart" data-panel-refresh><i class="fa fa-refresh" aria-hidden="true"></i></button>
							<button type="button" aria-label="Collapse blood requests panel" aria-expanded="true" data-panel-collapse><i class="fa fa-minus" aria-hidden="true"></i></button>
						</div>
					</div>
					<div class="admin-panel-content">
						<div class="admin-chart-wrap"><canvas id="requestsChart" aria-label="Blood requests by status"></canvas></div>
					</div>
				</article>
				<article class="admin-panel">
					<div class="admin-panel-header">
						<h2 class="admin-panel-title">Donors by Blood Group</h2>
						<div class="admin-panel-tools">
							<button type="button" aria-label="Refresh donors chart" data-panel-refresh><i class="fa fa-refresh" aria-hidden="true"></i></button>
							<button type="button" aria-label="Collapse donors panel" aria-expanded="true" data-panel-collapse><i class="fa fa-minus" aria-hidden="true"></i></button>
						</div>
					</div>
					<div class="admin-panel-content">
						<div class="admin-chart-wrap"><canvas id="donorsChart" aria-label="Donors by blood group"></canvas></div>
					</div>
				</article>
			</section>
		</main>
	</div>

	<script src="js/jquery.min.js"></script>
	<script src="js/bootstrap-select.min.js"></script>
	<script src="js/bootstrap.min.js"></script>
	<script src="js/jquery.dataTables.min.js"></script>
	<script src="js/dataTables.bootstrap.min.js"></script>
	<script src="js/fileinput.js"></script>
	<script src="js/main.js"></script>
	<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
	<script>
		(function () {
			Chart.defaults.font.family = "'Poppins', sans-serif";
			Chart.defaults.color = "#64748B";
			window.adminCharts = {};

			window.adminCharts.requests = new Chart(document.getElementById("requestsChart"), {
				type: "bar",
				data: {
					labels: ["Pending", "Accepted", "Declined", "Completed"],
					datasets: [{
						label: "Requests",
						data: <?php echo json_encode(array_values($requestStatusCounts), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>,
						backgroundColor: ["#FBBF24", "#10B981", "#EF4444", "#3B82F6"],
						borderRadius: 6,
						maxBarThickness: 54
					}]
				},
				options: {
					responsive: true,
					maintainAspectRatio: false,
					plugins: { legend: { display: false } },
					scales: {
						x: { grid: { display: false } },
						y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: "#F1F5F9" } }
					}
				}
			});

			window.adminCharts.donors = new Chart(document.getElementById("donorsChart"), {
				type: "doughnut",
				data: {
					labels: <?php echo json_encode($donorGroupLabels, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>,
					datasets: [{
						data: <?php echo json_encode($donorGroupCounts, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>,
						backgroundColor: ["#EF4444", "#F97316", "#EAB308", "#10B981", "#06B6D4", "#3B82F6", "#6366F1", "#A855F7"],
						borderWidth: 0,
						hoverOffset: 5
					}]
				},
				options: {
					responsive: true,
					maintainAspectRatio: false,
					cutout: "68%",
					plugins: { legend: { position: "bottom", labels: { usePointStyle: true, padding: 18 } } }
				}
			});
		})();
	</script>
</body>

</html>
