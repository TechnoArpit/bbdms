<?php
error_reporting(0);
include('includes/config.php');
?>

<!DOCTYPE html>
<html lang="zxx">

<head>
	<title>Blood Bank Donar Management System | Blood Donor List </title>
	<!-- Meta tag Keywords -->
	
	<script>
		addEventListener("load", function () {
			setTimeout(hideURLbar, 0);
		}, false);

		function hideURLbar() {
			window.scrollTo(0, 1);
		}
	</script>
	<!--// Meta tag Keywords -->

	<!-- Custom-Files -->
	<link rel="stylesheet" href="css/bootstrap.css">
	<!-- Bootstrap-Core-CSS -->
	<link rel="stylesheet" href="css/style.css?v=20261222-1945" type="text/css" media="all" />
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

<body class="donor-list-page">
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
				<li class="breadcrumb-item active" aria-current="page">Blood Donor List</li>
			</ol>
		</div>
	</div>
	<!-- //page details -->

	<!-- contact -->
	<div class="agileits-contact py-5">
		<div class="py-xl-5 py-lg-3">
			<div class="container donor-list-container">
				<div class="w3ls-titles text-center mb-5">
					<h3 class="title">Blood Donor List</h3>
					<span>
						<i class="fas fa-user-md"></i>
					</span>
					<p class="mt-2">Browse registered donors and send a blood request directly.</p>
				</div>
				<?php
				
$status=1;
 

$sql = "SELECT * from tblblooddonars where status=:status";
$query = $dbh -> prepare($sql);
$query->bindParam(':status',$status,PDO::PARAM_STR);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
	$bloodGroups = array();
	if ($query->rowCount() > 0) {
		foreach ($results as $result) {
			$bloodGroups[$result->BloodGroup] = true;
		}
	}
				?>
				<div class="donor-filter-bar">
					<div class="donor-filter-field">
						<label for="donor-blood-filter">Blood Group</label>
						<select id="donor-blood-filter">
							<option value="">All blood groups</option>
							<?php foreach (array_keys($bloodGroups) as $bloodGroup) { ?>
								<option value="<?php echo htmlentities($bloodGroup, ENT_QUOTES, 'UTF-8');?>"><?php echo htmlentities($bloodGroup);?></option>
							<?php } ?>
						</select>
					</div>
					<div class="donor-filter-field donor-search-field">
						<label for="donor-search">Search by name or address</label>
						<input id="donor-search" type="search" placeholder="Search donors..." autocomplete="off">
					</div>
				</div>
				<div class="donor-grid" id="donor-grid">
				<?php if ($query->rowCount() > 0) {
					foreach ($results as $result) { ?>
					<article class="donor-card"
						data-blood-group="<?php echo htmlentities($result->BloodGroup, ENT_QUOTES, 'UTF-8');?>"
						data-name="<?php echo htmlentities($result->FullName, ENT_QUOTES, 'UTF-8');?>"
						data-address="<?php echo htmlentities($result->Address, ENT_QUOTES, 'UTF-8');?>">
						<div class="donor-card-header">
							<div class="donor-card-identity">
								<div class="donor-avatar" aria-hidden="true">
									<img src="images/blood-donor.jpg" alt="">
								</div>
								<h3><?php echo htmlentities($result->FullName);?></h3>
							</div>
							<span class="donor-blood-group"><?php echo htmlentities($result->BloodGroup);?></span>
						</div>
						<table class="donor-details-table">
							<tbody>
								<tr>
									<th scope="row">Gender</th>
									<td><?php echo htmlentities($result->Gender);?></td>
								</tr>
								<tr>
									<th scope="row">Blood Group</th>
									<td><?php echo htmlentities($result->BloodGroup);?></td>
								</tr>
								<tr>
									<th scope="row">Mobile No.</th>
									<td><?php echo htmlentities($result->MobileNumber);?></td>
								</tr>
								<tr>
									<th scope="row">Email ID</th>
									<td><?php echo htmlentities($result->EmailId);?></td>
								</tr>
								<tr>
									<th scope="row">Age</th>
									<td><?php echo htmlentities($result->Age);?></td>
								</tr>
								<tr>
									<th scope="row">Address</th>
									<td><?php echo htmlentities($result->Address);?></td>
								</tr>
								<tr>
									<th scope="row">Message</th>
									<td class="donor-message"><?php echo htmlentities($result->Message);?></td>
								</tr>
							</tbody>
						</table>
						<a class="donor-request-button" href="contact-blood.php?cid=<?php echo $result->id;?>">Request Blood</a>
					</article>
				<?php }
				} ?>
				</div>
				<p class="donor-empty-state" id="donor-empty-state" hidden>No donors match your filters.</p>
			</div>
		</div>
	</div>
	<!-- //contact -->

	


	<?php include('includes/footer.php');?>

	<!-- Js files -->
	<!-- JavaScript -->
	<script src="js/jquery-2.2.3.min.js"></script>
	<!-- Default-JavaScript-File -->

	<!-- banner slider -->
	<script src="js/responsiveslides.min.js"></script>
	<script>
		$(function () {
			$("#slider4").responsiveSlides({
				auto: true,
				pager: true,
				nav: true,
				speed: 1000,
				namespace: "callbacks"
			});
		});
	</script>
	<!-- //banner slider -->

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

	<script>
		document.addEventListener('DOMContentLoaded', function () {
			var bloodFilter = document.getElementById('donor-blood-filter');
			var searchInput = document.getElementById('donor-search');
			var cards = Array.prototype.slice.call(document.querySelectorAll('#donor-grid .donor-card'));
			var emptyState = document.getElementById('donor-empty-state');

			function filterDonors() {
				var selectedBloodGroup = bloodFilter.value;
				var searchTerm = searchInput.value.trim().toLocaleLowerCase();
				var visibleCount = 0;

				cards.forEach(function (card) {
					var matchesBloodGroup = !selectedBloodGroup || card.getAttribute('data-blood-group') === selectedBloodGroup;
					var searchableText = (card.getAttribute('data-name') + ' ' + card.getAttribute('data-address')).toLocaleLowerCase();
					var matchesSearch = !searchTerm || searchableText.indexOf(searchTerm) !== -1;
					card.hidden = !(matchesBloodGroup && matchesSearch);

					if (!card.hidden) {
						visibleCount += 1;
					}
				});

				emptyState.hidden = visibleCount > 0;
			}

			bloodFilter.addEventListener('change', filterDonors);
			searchInput.addEventListener('input', filterDonors);
		});
	</script>

	<!-- //Js files -->

</body>

</html>