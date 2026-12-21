<?php
//error_reporting(0);
include('includes/config.php');
?>

<!DOCTYPE html>
<html lang="zxx">

<head>
	<title>Blood Bank Donar Management System | Search Blood Donor </title>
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
	<link rel="stylesheet" href="css/style.css" type="text/css" media="all" />
	<!-- Style-CSS -->
	<link rel="stylesheet" href="css/fontawesome-all.css">
	<!-- Font-Awesome-Icons-CSS -->
	<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
	<!-- //Custom-Files -->
	<style>
		#nearbyDonorMap {
			height: 450px;
			width: 100%;
		}
		.leaflet-tooltip.donor-map-tooltip {
			background: #fff;
			border: 1px solid #d5dbe3;
			border-radius: 6px;
			box-shadow: 0 2px 8px rgba(0, 0, 0, 0.18);
			color: #212529;
			padding: 8px 10px;
		}
		.leaflet-tooltip.donor-map-tooltip:before {
			display: none;
		}
		.donor-tooltip-name,
		.donor-tooltip-details {
			display: block;
		}
		.donor-tooltip-details {
			color: #495057;
			white-space: nowrap;
		}
	</style>

	<!-- Web-Fonts -->
	<link href="//fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i,800,800i&amp;subset=cyrillic,cyrillic-ext,greek,greek-ext,latin-ext,vietnamese"
	    rel="stylesheet">
	<link href="//fonts.googleapis.com/css?family=Roboto+Condensed:300,300i,400,400i,700,700i&amp;subset=cyrillic,cyrillic-ext,greek,greek-ext,latin-ext,vietnamese"
	    rel="stylesheet">
	<!-- //Web-Fonts -->

</head>

<body>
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
				<li class="breadcrumb-item active" aria-current="page">Blood Donar List</li>
			</ol>
		</div>
	</div>
	<!-- //page details -->

	<section class="py-5" id="nearby-donors">
		<div class="container">
			<div class="w3ls-titles text-center mb-5">
				<h3 class="title">Find Nearby Donors</h3>
				<span><i class="fas fa-map-marker-alt"></i></span>
			</div>
			<div class="row mb-4">
				<div class="col-md-4 mb-3">
					<label for="nearbyBloodGroup">Blood Group</label>
					<select id="nearbyBloodGroup" class="form-control">
						<option value="">All blood groups</option>
						<option value="A+">A+</option>
						<option value="A-">A-</option>
						<option value="B+">B+</option>
						<option value="B-">B-</option>
						<option value="AB+">AB+</option>
						<option value="AB-">AB-</option>
						<option value="O+">O+</option>
						<option value="O-">O-</option>
					</select>
				</div>
				<div class="col-md-3 mb-3">
					<label for="nearbyRadius">Radius (km)</label>
					<input type="number" id="nearbyRadius" class="form-control" min="1" max="50" step="1" value="10">
				</div>
				<div class="col-md-5 mb-3 d-flex align-items-end">
					<button type="button" id="useMyLocation" class="btn btn-primary">Find Nearby Donors</button>
				</div>
			</div>
			<div id="nearbySearchStatus" class="mb-3" role="status" aria-live="polite">Choose a blood group or search all blood groups nearby.</div>
			<div class="row">
				<div class="col-lg-8 mb-4">
					<div id="nearbyDonorMap" aria-label="Map of nearby opted-in blood donors"></div>
				</div>
				<div class="col-lg-4">
					<h4>Nearest donors</h4>
					<ol id="nearbyDonorList"></ol>
				</div>
			</div>
		</div>
	</section>

	<!-- contact -->
	<div class="agileits-contact py-5">
		<div class="py-xl-5 py-lg-3">
			<form name="donar" method="post" style="padding-left: 30px;">
<div class="row">



<div class="col-lg-4 mb-4">
<div class="font-italic">Blood Group<span style="color:red">*</span> </div>
<div><select name="bloodgroup" class="form-control" required>
<?php $sql = "SELECT * from  tblbloodgroup ";
$query = $dbh -> prepare($sql);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
$cnt=1;
if($query->rowCount() > 0)
{
foreach($results as $result)
{               ?>  
<option value="<?php echo htmlentities($result->BloodGroup);?>"><?php echo htmlentities($result->BloodGroup);?></option>
<?php }} ?>
</select>
</div>
</div>


<div class="col-lg-4 mb-4">
<div class="font-italic">Location </div>
<div><textarea class="form-control" name="location"></textarea></div>
</div>

</div>

<div class="row">
<div class="col-lg-4 mb-4">
<div><input type="submit" name="sub" class="btn btn-primary" value="submit" style="cursor:pointer"></div>
</div>
</div>
       <!-- /.row -->
</form>

	<div class="agileits-contact py-5">
		<div class="py-xl-5 py-lg-3">
			<?php
				if(isset($_POST['sub']))
{
$status=1;
$bloodgroup=$_POST['bloodgroup'];
$location=$_POST['location']; 

$sql = "SELECT * from tblblooddonars where (status=:status and BloodGroup=:bloodgroup) ||  (Address=:location)";
$query = $dbh -> prepare($sql);
$query->bindParam(':status',$status,PDO::PARAM_STR);
$query->bindParam(':bloodgroup',$bloodgroup,PDO::PARAM_STR);
$query->bindParam(':location',$location,PDO::PARAM_STR);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
$cnt=1;
if($query->rowCount() > 0)
{ ?>

			<div class="w3ls-titles text-center mb-5">
				<h3 class="title">Search Blood Donor</h3>
				<span>
					<i class="fas fa-user-md"></i>
				</span>
			
			</div>
			<div class="d-flex">
				
				<div class="row package-grids mt-5" style="padding-left: 50px;">
			<?php	foreach($results as $result)
{ ?>
					<div class="col-md-6 pricing">
					
					<div class="price-top">
						<a href="single.html">
							<img src="images/blood-donor.jpg" alt="Blood Donor" style="border:1px #000 solid" class="img-fluid" />
						</a>
						<h3><?php echo htmlentities($result->FullName);?>
						</h3>
					</div>
					<div class="price-bottom p-4">
				<table class="table table-bordered">

    <tbody>
      <tr>
        <th>Gender</th>
        <td><?php echo htmlentities($result->Gender);?></td>
      </tr>
      <tr>
        <td>Blood Group</td>
        <td><?php echo htmlentities($result->BloodGroup);?></td>
      </tr>
      <tr>
        <td>Mobile No.</td>
        <td><?php echo htmlentities($result->MobileNumber);?></td>
      </tr>

         <tr>
        <td>Email ID</td>
        <td><?php echo htmlentities($result->EmailId);?></td>
      </tr>

               <tr>
        <td>Age</td>
        <td><?php echo htmlentities($result->Age);?></td>
      </tr>

        <tr>
        <td>Address</td>
        <td><?php echo htmlentities($result->Address);?></td>
      </tr>

<tr>
        <td>Message</td>
        <td><?php echo htmlentities($result->Message);?></td>
      </tr>

    </tbody>
</table>
						<a class="btn btn-primary" style="color:#fff"  href="contact-blood.php?cid=<?php echo $result->id;?>">Request</a>
					</div>
				</div> <?php }}
else
{
echo htmlentities("No Record Found");

}


            } ?>
			
			
			</div>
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
				namespace: "callbacks",
				before: function () {
					$('.events').append("<li>before event fired.</li>");
				},
				after: function () {
					$('.events').append("<li>after event fired.</li>");
				}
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

	<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
	<script>
		(function () {
			var mapElement = document.getElementById("nearbyDonorMap");
			var locationButton = document.getElementById("useMyLocation");
			var bloodGroupInput = document.getElementById("nearbyBloodGroup");
			var radiusInput = document.getElementById("nearbyRadius");
			var status = document.getElementById("nearbySearchStatus");
			var donorList = document.getElementById("nearbyDonorList");

			if (!mapElement || !locationButton || !bloodGroupInput || !radiusInput || !status || !donorList) {
				return;
			}

			if (!window.L) {
				status.textContent = "The map library could not be loaded. Please try again later.";
				locationButton.disabled = true;
				return;
			}
			if (!window.fetch) {
				status.textContent = "Your browser does not support nearby donor search.";
				locationButton.disabled = true;
				return;
			}

			var map = L.map(mapElement).setView([20, 0], 2);
			L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
				maxZoom: 19,
				attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
			}).addTo(map);

			var donorMarkers = L.layerGroup().addTo(map);
			var donorIcon = L.icon({
				iconUrl: "images/blood%20pin%20logo.png",
				iconSize: [38, 38],
				iconAnchor: [19, 38],
				popupAnchor: [0, -36],
				tooltipAnchor: [0, -36]
			});
			var searcherMarker = null;
			var searchRadiusCircle = null;
			var searchLocation = null;
			var searchRequestId = 0;
			var fallbackLocation = L.latLng(27.7172, 85.3240);

			function clearDonorList() {
				while (donorList.firstChild) {
					donorList.removeChild(donorList.firstChild);
				}
			}

			function setError(error) {
				if (error && error.code === 1) {
					status.textContent = "Location permission was denied. Allow location access in your browser settings, then try again.";
				} else if (error && error.code === 3) {
					status.textContent = "Your location request timed out. Please try again.";
				} else if (error && error.code === 2) {
					status.textContent = "Your location is currently unavailable. Please try again.";
				} else {
					status.textContent = error && error.message
						? error.message
						: "Unable to find nearby donors. Please try again.";
				}
			}

			function searchNearby(center) {
				var requestId = ++searchRequestId;
				var bloodGroup = bloodGroupInput.value;
				var radius = Number(radiusInput.value);
				donorMarkers.clearLayers();
				clearDonorList();
				if (searchRadiusCircle) {
					map.removeLayer(searchRadiusCircle);
					searchRadiusCircle = null;
				}
				if (!isFinite(radius) || radius < 1 || radius > 50) {
					status.textContent = "Enter a search radius from 1 to 50 km.";
					return;
				}

				searchRadiusCircle = L.circle(center, {
					radius: radius * 1000,
					color: "#007bff",
					fillColor: "#007bff",
					fillOpacity: 0.12,
					weight: 2
				}).addTo(map);

				var parameters = new URLSearchParams({
					lat: center.lat,
					lng: center.lng,
					bloodgroup: bloodGroup,
					radiusKm: radius
				});
				status.textContent = "Searching nearby donors...";

				fetch("get-nearby-donors.php?" + parameters.toString(), {
					headers: {
						"Accept": "application/json"
					}
				}).then(function (response) {
					return response.json().then(function (result) {
						if (!response.ok || !result.success) {
							throw new Error(result.error || "Unable to find nearby donors.");
						}
						return result;
					});
				}).then(function (result) {
					if (requestId !== searchRequestId) {
						return;
					}

					var donors = result.donors || [];
					donors.sort(function (first, second) {
						return Number(first.distance_km) - Number(second.distance_km);
					});

					donors.forEach(function (donor) {
						var donorPosition = [Number(donor.latitude), Number(donor.longitude)];
						var distance = Number(donor.distance_km);
						var distanceLabel = distance.toFixed(1) + " km away";
						var marker = L.marker(donorPosition, { icon: donorIcon }).addTo(donorMarkers);
						var tooltip = document.createElement("div");
						var tooltipName = document.createElement("strong");
						tooltipName.className = "donor-tooltip-name";
						tooltipName.textContent = donor.FullName;
						tooltip.appendChild(tooltipName);
						var tooltipDetails = document.createElement("span");
						tooltipDetails.className = "donor-tooltip-details";
						tooltipDetails.textContent = donor.BloodGroup + " - " + distanceLabel;
						tooltip.appendChild(tooltipDetails);
						marker.bindTooltip(tooltip, {
							direction: "top",
							sticky: false,
							className: "donor-map-tooltip"
						});
						var popup = document.createElement("div");
						var donorName = document.createElement("strong");
						donorName.textContent = donor.FullName;
						popup.appendChild(donorName);
						popup.appendChild(document.createElement("br"));
						popup.appendChild(document.createTextNode(donor.BloodGroup + " - " + distanceLabel));
						var requestLink = document.createElement("a");
						requestLink.className = "btn btn-danger btn-sm mt-2";
						requestLink.href = "contact-blood.php?cid=" + encodeURIComponent(String(donor.id));
						requestLink.textContent = "Request Blood";
						popup.appendChild(document.createElement("br"));
						popup.appendChild(requestLink);
						marker.bindPopup(popup);

						var listItem = document.createElement("li");
						var donorLink = document.createElement("button");
						donorLink.type = "button";
						donorLink.className = "btn btn-link p-0 text-left";
						donorLink.textContent = donor.FullName + " - " + donor.BloodGroup + " - " + distanceLabel;
						donorLink.addEventListener("click", function () {
							marker.openPopup();
						});
						listItem.appendChild(donorLink);
						donorList.appendChild(listItem);
					});

					map.fitBounds(searchRadiusCircle.getBounds(), {
						padding: [20, 20]
					});

					if (donors.length === 0) {
						status.textContent = "No nearby donors found within " + radius + " km.";
						var emptyItem = document.createElement("li");
						emptyItem.textContent = "No nearby donors found.";
						donorList.appendChild(emptyItem);
						return;
					}

					status.textContent = donors.length + " nearby donor(s) found.";
				}).catch(function (error) {
					if (requestId === searchRequestId) {
						setError(error);
					}
				});
			}

			function searchAtLocation(location, popupText) {
				searchLocation = location;
				map.setView(searchLocation, 13);

				if (searcherMarker) {
					map.removeLayer(searcherMarker);
				}
				searcherMarker = L.circleMarker(searchLocation, {
					radius: 9,
					color: "#ffffff",
					weight: 2,
					fillColor: "#007bff",
					fillOpacity: 1
				}).addTo(map).bindPopup(popupText);
				searchNearby(searchLocation);
			}

			locationButton.addEventListener("click", function () {
				locationButton.disabled = true;
				status.textContent = "Getting your location...";
				if (!navigator.geolocation) {
					locationButton.disabled = false;
					searchAtLocation(fallbackLocation, "Kathmandu search location (fallback)");
					return;
				}

				navigator.geolocation.getCurrentPosition(function (position) {
					locationButton.disabled = false;
					searchAtLocation(
						L.latLng(position.coords.latitude, position.coords.longitude),
						"Your location"
					);
				}, function (error) {
					locationButton.disabled = false;
					if (error && error.code === 1) {
						searchAtLocation(fallbackLocation, "Kathmandu search location (fallback)");
						return;
					}
					setError(error);
				}, {
					enableHighAccuracy: true,
					timeout: 10000
				});
			});

			bloodGroupInput.addEventListener("change", function () {
				if (searchLocation) {
					searchNearby(searchLocation);
				}
			});
			radiusInput.addEventListener("change", function () {
				if (searchLocation) {
					searchNearby(searchLocation);
				}
			});
		})();
	</script>

	<!-- //Js files -->

</body>

</html>