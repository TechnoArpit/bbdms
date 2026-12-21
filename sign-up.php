<?php 
session_start();
error_reporting(0);
include('includes/config.php');
if(isset($_POST['submit']))
  {
    $fullname=$_POST['fullname'];
$mobile=$_POST['mobileno'];
$email=$_POST['emailid'];
$age=$_POST['age'];
$gender=$_POST['gender'];
$blodgroup=$_POST['bloodgroup'];
$address=$_POST['address'];
$message=$_POST['message'];
$latitude = isset($_POST['latitude']) && is_numeric($_POST['latitude']) ? (float) $_POST['latitude'] : null;
$longitude = isset($_POST['longitude']) && is_numeric($_POST['longitude']) ? (float) $_POST['longitude'] : null;
$isLocationEnabled = isset($_POST['is_location_enabled']) && $_POST['is_location_enabled'] === '1' ? 1 : 0;
$status=1;
    $password=md5($_POST['password']);
if ($latitude === null || !is_finite($latitude) || $latitude < -90 || $latitude > 90
    || $longitude === null || !is_finite($longitude) || $longitude < -180 || $longitude > 180) {
echo "<script>alert('Please select a valid location on the map.');</script>";
} else {
    $ret="select EmailId from tblblooddonars where EmailId=:email";
    $query= $dbh -> prepare($ret);
    $query-> bindParam(':email', $email, PDO::PARAM_STR);
    $query-> execute();
    $results = $query -> fetchAll(PDO::FETCH_OBJ);
if($query -> rowCount() == 0)
{
$sql="INSERT INTO tblblooddonars(FullName,MobileNumber,EmailId,Age,Gender,BloodGroup,Address,Message,status,Password,latitude,longitude,is_location_enabled,location_updated_at) VALUES(:fullname,:mobile,:email,:age,:gender,:blodgroup,:address,:message,:status,:password,:latitude,:longitude,:is_location_enabled,NOW())";
$query = $dbh->prepare($sql);
$query->execute(array(
    ':fullname' => $fullname,
    ':mobile' => $mobile,
    ':email' => $email,
    ':age' => $age,
    ':gender' => $gender,
    ':blodgroup' => $blodgroup,
    ':address' => $address,
    ':message' => $message,
    ':status' => $status,
    ':password' => $password,
    ':latitude' => $latitude,
    ':longitude' => $longitude,
    ':is_location_enabled' => $isLocationEnabled
));
$lastInsertId = $dbh->lastInsertId();
if($lastInsertId)
{

echo "<script>alert('You have signup  Scuccessfully');</script>";
}
else
{

echo "<script>alert('Something went wrong.Please try again');</script>";
}
}
 else
{

echo "<script>alert('Email-id already exist. Please try again');</script>";
}
}
}

?>

<!DOCTYPE html>
<html lang="zxx">

<head>
	<title>Blood Bank Donar Management System | About Us </title>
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
	<style>
		#registrationLocationMap {
			height: 300px;
			width: 100%;
		}
	</style>
	<!-- //Custom-Files -->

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
				<li class="breadcrumb-item active" aria-current="page">Signup</li>
			</ol>
		</div>
	</div>
	<!-- //page details -->

	<!-- about -->
	<section class="about py-5">
		<div class="container py-xl-5 py-lg-3">
 <div class="login px-4 mx-auto mw-100">
                            <h5 class="text-center mb-4">Register Now</h5>
                            <form action="#" method="post"  name="signup" onsubmit="return checkpass();">
                                <div class="form-group">
                                    <label>Full Name</label>
                                     <input type="text" class="form-control" name="fullname" id="fullname" placeholder="Full Name">
                                </div>
                                <div class="form-group">
                                    <label>Mobile Number</label>
                                    <input type="text" class="form-control" name="mobileno" id="mobileno" required="true" placeholder="Mobile Number" maxlength="10" pattern="[0-9]+">
                                </div>
                                
                                <div class="form-group">
                                    <label class="mb-2">Email Id</label>
                                    <input type="email" name="emailid" class="form-control" placeholder="Email Id">
                                </div>
                                <div class="form-group">
                                    <label class="mb-2">Age</label>
                                    <input type="text" class="form-control" name="age" id="age" placeholder="Age" required="">
                                </div>
                                <div class="form-group">
                                    <label class="mb-2">Gender</label>
                                    <select name="gender" class="form-control" required>
<option value="">Select</option>
<option value="Male">Male</option>
<option value="Female">Female</option>
</select>
                                </div>
                                <div class="form-group">
                                    <label class="mb-2">Blood Group</label>
                                    <select name="bloodgroup" class="form-control" required>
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
                               
                                <div class="form-group">
                                    <label>Address</label>
                                    <input type="text" class="form-control" name="address" id="address" required="true" placeholder="Address">
                                </div>
								<div class="form-group">
									<label for="registrationLocationMap">Pin your location</label>
									<div id="registrationLocationMap" aria-label="Map to select your donor location"></div>
									<input type="hidden" name="latitude" id="registrationLatitude" value="27.674">
									<input type="hidden" name="longitude" id="registrationLongitude" value="85.357">
									<button type="button" class="btn btn-secondary mt-2" id="useCurrentLocation">Use My Current Location</button>
									<div id="locationSelectionStatus" class="mt-2" role="status" aria-live="polite">Click the map or drag the marker to set your location.</div>
								</div>
								<div class="form-group form-check">
									<input type="checkbox" class="form-check-input" id="allowNearbyDonors" name="is_location_enabled" value="1" checked>
									<label class="form-check-label" for="allowNearbyDonors">Allow recipients to find me as a nearby donor</label>
								</div>
                                <div class="form-group">
                                    <label>Message</label>
                                    <textarea class="form-control" name="message" required> </textarea>
                                </div>
                                <div class="form-group">
                                    <label>Password</label>
                                    <input type="password" class="form-control" name="password" id="password" required="">
                                </div>
                               
                                <button type="submit" class="btn btn-primary submit mb-4" name="submit">Register</button>
                              
                                 <p class="account-w3ls text-center pb-4" style="color:#000">
                                   Already Registered?
                                    <a href="login.php" >Signin now</a>
                                </p>
                            </form>
                        </div>
			
		</div>
	</section>
	<!-- //about -->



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
			var mapElement = document.getElementById("registrationLocationMap");
			var latitudeInput = document.getElementById("registrationLatitude");
			var longitudeInput = document.getElementById("registrationLongitude");
			var locationButton = document.getElementById("useCurrentLocation");
			var status = document.getElementById("locationSelectionStatus");
			if (!mapElement || !latitudeInput || !longitudeInput || !locationButton || !status || !window.L) {
				return;
			}

			var defaultLocation = L.latLng(27.674, 85.357);
			var map = L.map(mapElement).setView(defaultLocation, 13);
			L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
				maxZoom: 19,
				attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
			}).addTo(map);

			var marker = L.marker(defaultLocation, { draggable: true }).addTo(map);

			function saveLocation(location) {
				latitudeInput.value = location.lat.toFixed(8);
				longitudeInput.value = location.lng.toFixed(8);
				marker.setLatLng(location);
			}

			map.on("click", function (event) {
				saveLocation(event.latlng);
			});
			marker.on("dragend", function (event) {
				saveLocation(event.target.getLatLng());
			});

			locationButton.addEventListener("click", function () {
				if (!navigator.geolocation) {
					status.textContent = "Your browser does not support location services.";
					return;
				}

				locationButton.disabled = true;
				status.textContent = "Getting your current location...";
				navigator.geolocation.getCurrentPosition(function (position) {
					var location = L.latLng(position.coords.latitude, position.coords.longitude);
					saveLocation(location);
					map.setView(location, 13);
					locationButton.disabled = false;
					status.textContent = "Your current location has been selected.";
				}, function (error) {
					locationButton.disabled = false;
					status.textContent = error && error.message
						? "Unable to get your location: " + error.message
						: "Unable to get your location. Please select it on the map.";
				}, {
					enableHighAccuracy: true,
					timeout: 10000
				});
			});
		})();
	</script>
	<!-- //Js files -->

</body>

</html>