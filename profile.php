
<?php 
session_start();
error_reporting(0);
include('includes/config.php');
if (strlen($_SESSION['bbdmsdid']==0)) {
  header('location:logout.php');
  } else{

 if(isset($_POST['update']))
  {
    $uid=$_SESSION['bbdmsdid'];
    $name=$_POST['fullname'];
    $mno=$_POST['mobileno']; 
    $emailid=$_POST['emailid'];
    $age=$_POST['age']; 
    $gender=$_POST['gender'];
    $bloodgroup=$_POST['bloodgroup']; 
    $address=$_POST['address'];
    $message=$_POST['message']; 
  $sql="update tblblooddonars set FullName=:name,MobileNumber=:mno, Age=:age,Gender=:gender,BloodGroup=:bloodgroup,Address=:address,Message=:message  where id=:uid";
     $query = $dbh->prepare($sql);
     $query->bindParam(':name',$name,PDO::PARAM_STR);
     $query->bindParam(':mno',$mno,PDO::PARAM_STR);
     $query->bindParam(':age',$age,PDO::PARAM_STR);
     $query->bindParam(':gender',$gender,PDO::PARAM_STR);
     $query->bindParam(':bloodgroup',$bloodgroup,PDO::PARAM_STR);
     $query->bindParam(':address',$address,PDO::PARAM_STR);
     $query->bindParam(':message',$message,PDO::PARAM_STR);
     $query->bindParam(':uid',$uid,PDO::PARAM_STR);
     $query->execute();
        echo '<script>alert("Profile has been updated")</script>';
  }

  ?>
<!DOCTYPE html>
<html lang="zxx">

<head>
	<title>Blood Bank Donar Management System !! Donor Profile</title>
	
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
				<li class="breadcrumb-item active" aria-current="page">Donor Profile</li>
			</ol>
		</div>
	</div>
	<!-- //page details -->

	<!-- contact -->
	<div class="appointment py-5">
		<div class="py-xl-5 py-lg-3">
			<div class="w3ls-titles text-center mb-5">
				<h3 class="title">Donor Profile</h3>
				<span>
					<i class="fas fa-user-md"></i>
				</span>
			</div>
			<div class="d-flex">
				<div class="appoint-img">

				</div>
				<div class="contact-right-w3l appoint-form">
					<h5 class="title-w3 text-center mb-5">Detail of Your profile</h5>
					<form action="#" method="post">
						<?php
$uid=$_SESSION['bbdmsdid'];
$sql="SELECT * from  tblblooddonars where id=:uid";
$query = $dbh -> prepare($sql);
$query->bindParam(':uid',$uid,PDO::PARAM_STR);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
$cnt=1;
if($query->rowCount() > 0)
{
foreach($results as $row)
{               ?>
						<div class="form-group">
							<label for="recipient-name" class="col-form-label">Full Name</label>
							<input type="text" class="form-control" name="fullname" id="fullname" value="<?php  echo $row->FullName;?>">
						</div>
						<div class="form-group">
							<label for="recipient-phone" class="col-form-label">Mobile Number</label>
							<input type="text" class="form-control" name="mobileno" id="mobileno" required="true" maxlength="10" pattern="[0-9]+" value="<?php  echo $row->MobileNumber;?>">
						</div>
						<div class="form-group">
							<label for="recipient-phone" class="col-form-label">Email Id <span style="color:red; font-size:10px;">(Can't be Change)</span></label>
							<input type="email" name="emailid" class="form-control" value="<?php  echo $row->EmailId;?>" readonly>
						</div>
						<div class="form-group">
							<label for="recipient-phone" class="col-form-label">Age</label>
							<input type="text" class="form-control" name="age" id="age" required="" value="<?php  echo $row->Age;?>">
						</div>
						<div class="form-group">
							<label for="datepicker" class="col-form-label">Gender</label>
							<select required="" class="form-control" name="gender">
								<option value="<?php  echo $row->Gender;?>"><?php  echo $row->Gender;?></option>
<option value="Male">Male</option>
<option value="Female">Female</option>
							</select>
						</div>
						<div class="form-group">
							<label for="datepicker" class="col-form-label">Blood Group</label>
							<select name="bloodgroup" class="form-control" required>
								<option value="<?php  echo $row->BloodGroup;?>"><?php  echo $row->BloodGroup;?></option>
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
							<label for="datepicker" class="col-form-label">Address</label>
							<input type="text" class="form-control" name="address" id="address" required="true" value="<?php  echo $row->Address;?>">
						</div>
						<div class="form-group">
							<label for="datepicker" class="col-form-label">Message</label>
							<textarea class="form-control" name="message" required><?php  echo $row->Message;?></textarea>
						</div>

						<div class="form-group">
							<label class="col-form-label" for="shareLocationToggle">
								<input type="checkbox" id="shareLocationToggle" <?php echo !empty($row->is_location_enabled) ? 'checked' : ''; ?>>
								Share My Location
							</label>
							<p>When enabled, your browser location is shared with donor search.</p>
							<button type="button" id="updateLocationButton" class="btn_apt" <?php echo empty($row->is_location_enabled) ? 'disabled' : ''; ?>>Update My Location</button>
							<div id="locationStatus" role="status" aria-live="polite">
								<?php if (!empty($row->is_location_enabled)) { ?>
									Location sharing is on.<?php if (!empty($row->location_updated_at)) { ?> Last updated: <?php echo htmlentities($row->location_updated_at); ?><?php } ?>
								<?php } else { ?>
									Location sharing is off.
								<?php } ?>
							</div>
						</div>
						
						<?php $cnt=$cnt+1;}} ?>
						<input type="submit" value="Update" name="update" class="btn_apt">
					</form>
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

	<script>
		(function () {
			var locationToggle = document.getElementById("shareLocationToggle");
			var updateButton = document.getElementById("updateLocationButton");
			var status = document.getElementById("locationStatus");

			if (!locationToggle || !updateButton || !status) {
				return;
			}

			function setBusy(isBusy) {
				locationToggle.disabled = isBusy;
				updateButton.disabled = isBusy || !locationToggle.checked;
			}

			function showError(error, revertToggle) {
				if (revertToggle) {
					locationToggle.checked = false;
				}

				setBusy(false);
				if (error && error.code === 1) {
					status.textContent = "Location permission was denied. Allow location access in your browser settings, then try again.";
				} else if (error && error.code === 3) {
					status.textContent = "Location request timed out. Please try again.";
				} else if (error && error.code === 2) {
					status.textContent = "Your location is currently unavailable. Please try again.";
				} else {
					status.textContent = error && error.message
						? error.message
						: "Unable to update your location. Please try again.";
				}
			}

			function saveLocation(position, revertToggle) {
				var coordinates = position.coords;
				fetch("update-location.php", {
					method: "POST",
					credentials: "same-origin",
					headers: {
						"Content-Type": "application/json"
					},
					body: JSON.stringify({
						latitude: coordinates.latitude,
						longitude: coordinates.longitude,
						is_location_enabled: true
					})
				}).then(function (response) {
					return response.json().then(function (result) {
						if (!response.ok || !result.success) {
							throw new Error(result.error || "Unable to update your location.");
						}
						return result;
					});
				}).then(function () {
					setBusy(false);
					status.textContent = "Location sharing is on. Last updated: " + new Date().toLocaleString();
				}).catch(function (error) {
					showError(error, revertToggle);
				});
			}

			function requestLocation(revertToggle) {
				if (!navigator.geolocation || !window.fetch) {
					showError(new Error("Your browser does not support location sharing."), revertToggle);
					return;
				}

				status.textContent = "Getting your location...";
				setBusy(true);
				navigator.geolocation.getCurrentPosition(function (position) {
					status.textContent = "Saving your location...";
					saveLocation(position, revertToggle);
				}, function (error) {
					showError(error, revertToggle);
				}, {
					enableHighAccuracy: true,
					timeout: 10000
				});
			}

			function disableLocation() {
				status.textContent = "Turning off location sharing...";
				setBusy(true);
				fetch("update-location.php", {
					method: "POST",
					credentials: "same-origin",
					headers: {
						"Content-Type": "application/json"
					},
					body: JSON.stringify({
						latitude: null,
						longitude: null,
						is_location_enabled: false
					})
				}).then(function (response) {
					return response.json().then(function (result) {
						if (!response.ok || !result.success) {
							throw new Error(result.error || "Unable to turn off location sharing.");
						}
						return result;
					});
				}).then(function () {
					setBusy(false);
					status.textContent = "Location sharing is off. Your saved coordinates were cleared.";
				}).catch(function (error) {
					locationToggle.checked = true;
					setBusy(false);
					status.textContent = error && error.message
						? error.message
						: "Unable to turn off location sharing. Please try again.";
				});
			}

			locationToggle.addEventListener("change", function () {
				if (locationToggle.checked) {
					requestLocation(true);
				} else {
					disableLocation();
				}
			});

			updateButton.addEventListener("click", function () {
				requestLocation(false);
			});

			if (!navigator.geolocation || !window.fetch) {
				status.textContent = "Your browser does not support location sharing.";
			}
		})();
	</script>

	<!-- //Js files -->

</body>

</html><?php } ?>