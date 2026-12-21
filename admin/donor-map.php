<?php
session_start();
error_reporting(0);
include('includes/config.php');
if (!isset($_SESSION['alogin']) || strlen($_SESSION['alogin']) === 0) {
	header('location:index.php');
	exit;
}

$bloodGroupFilter = isset($_GET['bloodgroup']) && is_string($_GET['bloodgroup'])
	? trim($_GET['bloodgroup'])
	: '';
$locationStatusFilter = isset($_GET['location_status']) && is_string($_GET['location_status'])
	&& in_array($_GET['location_status'], array('all', 'opted-in', 'disabled'), true)
	? $_GET['location_status']
	: 'all';
$bloodGroups = array();
$donors = array();
$loadError = '';

try {
	$bloodGroupQuery = $dbh->prepare('SELECT BloodGroup FROM tblbloodgroup ORDER BY BloodGroup');
	$bloodGroupQuery->execute();
	$bloodGroups = $bloodGroupQuery->fetchAll(PDO::FETCH_COLUMN);

	$sql = 'SELECT id, FullName, BloodGroup, MobileNumber, EmailId, location_updated_at,
			latitude, longitude, is_location_enabled
		FROM tblblooddonars
		WHERE latitude IS NOT NULL AND longitude IS NOT NULL';
	$parameters = array();
	if ($bloodGroupFilter !== '') {
		$sql .= ' AND BloodGroup = :bloodgroup';
		$parameters[':bloodgroup'] = $bloodGroupFilter;
	}
	if ($locationStatusFilter === 'opted-in') {
		$sql .= ' AND is_location_enabled = 1';
	} elseif ($locationStatusFilter === 'disabled') {
		$sql .= ' AND is_location_enabled = 0';
	}
	$sql .= ' ORDER BY FullName';
	$donorQuery = $dbh->prepare($sql);
	$donorQuery->execute($parameters);
	while ($donor = $donorQuery->fetch(PDO::FETCH_ASSOC)) {
		$donors[] = array(
			'id' => (int) $donor['id'],
			'FullName' => $donor['FullName'],
			'BloodGroup' => $donor['BloodGroup'],
			'MobileNumber' => $donor['MobileNumber'],
			'EmailId' => $donor['EmailId'],
			'location_updated_at' => $donor['location_updated_at'],
			'latitude' => (float) $donor['latitude'],
			'longitude' => (float) $donor['longitude'],
			'is_location_enabled' => (int) $donor['is_location_enabled'] === 1
		);
	}
} catch (PDOException $exception) {
	$loadError = 'Unable to load donor locations. Please try again later.';
}
?>
<!doctype html>
<html lang="en" class="no-js">

<head>
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1">
	<meta name="theme-color" content="#3e454c">
	<title>BBDMS | Donor Map</title>
	<link rel="stylesheet" href="css/font-awesome.min.css">
	<link rel="stylesheet" href="css/bootstrap.min.css">
	<link rel="stylesheet" href="css/style.css">
	<link rel="stylesheet" href="css/modern-admin.css">
	<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
	<style>
		#donorMap {
			height: 600px;
			width: 100%;
		}
		.donor-map-tooltip {
			line-height: 1.4;
		}
	</style>
</head>

<body>
	<?php include('includes/header.php'); ?>

	<div class="ts-main-content">
		<?php include('includes/leftbar.php'); ?>
		<div class="content-wrapper">
			<div class="container-fluid">
				<h2 class="page-title">Donor Map</h2>
				<div class="panel panel-default">
					<div class="panel-heading">Filter Donor Locations</div>
					<div class="panel-body">
						<form method="get" class="row">
							<div class="col-md-4">
								<div class="form-group">
									<label for="bloodgroup">Blood Group</label>
									<select class="form-control" id="bloodgroup" name="bloodgroup">
										<option value="">All blood groups</option>
										<?php foreach ($bloodGroups as $bloodGroup) { ?>
											<option value="<?php echo htmlentities($bloodGroup, ENT_QUOTES, 'UTF-8'); ?>"<?php echo $bloodGroupFilter === $bloodGroup ? ' selected' : ''; ?>><?php echo htmlentities($bloodGroup, ENT_QUOTES, 'UTF-8'); ?></option>
										<?php } ?>
									</select>
								</div>
							</div>
							<div class="col-md-4">
								<div class="form-group">
									<label for="location_status">Location Status</label>
									<select class="form-control" id="location_status" name="location_status">
										<option value="all"<?php echo $locationStatusFilter === 'all' ? ' selected' : ''; ?>>All</option>
										<option value="opted-in"<?php echo $locationStatusFilter === 'opted-in' ? ' selected' : ''; ?>>Opted-In</option>
										<option value="disabled"<?php echo $locationStatusFilter === 'disabled' ? ' selected' : ''; ?>>Disabled</option>
									</select>
								</div>
							</div>
							<div class="col-md-4">
								<div class="form-group">
									<label class="invisible">Apply filters</label>
									<div><button type="submit" class="btn btn-primary">Apply Filters</button></div>
								</div>
							</div>
						</form>
						<?php if ($loadError !== '') { ?>
							<div class="alert alert-danger" role="alert"><?php echo htmlentities($loadError, ENT_QUOTES, 'UTF-8'); ?></div>
						<?php } else { ?>
							<p><?php echo count($donors); ?> donor location(s) found.</p>
						<?php } ?>
					</div>
				</div>
				<div id="donorMap" aria-label="Map of donors with saved locations"></div>
			</div>
		</div>
	</div>

	<script src="js/jquery.min.js"></script>
	<script src="js/bootstrap.min.js"></script>
	<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
	<script>
		(function () {
			var donors = <?php echo json_encode($donors, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
			var map = L.map("donorMap").setView([27.7172, 85.3240], 11);
			L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
				maxZoom: 19,
				attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
			}).addTo(map);

			var donorIcon = L.icon({
				iconUrl: "../images/blood%20pin%20logo.png",
				iconSize: [38, 38],
				iconAnchor: [19, 38],
				popupAnchor: [0, -36],
				tooltipAnchor: [0, -36]
			});
			var markers = [];

			donors.forEach(function (donor) {
				var marker = L.marker([donor.latitude, donor.longitude], { icon: donorIcon }).addTo(map);
				var tooltip = document.createElement("div");
				tooltip.className = "donor-map-tooltip";
				var name = document.createElement("strong");
				name.textContent = donor.FullName;
				tooltip.appendChild(name);
				tooltip.appendChild(document.createElement("br"));
				tooltip.appendChild(document.createTextNode(donor.BloodGroup + " - " + (donor.is_location_enabled ? "Opted-In" : "Disabled")));
				marker.bindTooltip(tooltip, { direction: "top", sticky: false, className: "donor-map-tooltip" });

				var popup = document.createElement("div");
				popup.appendChild(document.createTextNode("Mobile: " + donor.MobileNumber));
				popup.appendChild(document.createElement("br"));
				popup.appendChild(document.createTextNode("Email: " + donor.EmailId));
				popup.appendChild(document.createElement("br"));
				popup.appendChild(document.createTextNode("Location updated: " + (donor.location_updated_at || "Not recorded")));
				marker.bindPopup(popup);
				markers.push(marker);
			});

			if (markers.length > 0) {
				map.fitBounds(L.featureGroup(markers).getBounds().pad(0.1));
			}
		})();
	</script>
</body>

</html>
