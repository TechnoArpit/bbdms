<?php
$adminPendingRequestCount = 0;
if (isset($dbh)) {
	$adminPendingQuery = $dbh->prepare("SELECT COUNT(*) FROM tblbloodrequirer WHERE Status = 'Pending'");
	$adminPendingQuery->execute();
	$adminPendingRequestCount = (int) $adminPendingQuery->fetchColumn();
}
$adminDisplayName = isset($_SESSION['alogin']) && is_string($_SESSION['alogin'])
	? $_SESSION['alogin']
	: 'Admin';
?>
<header class="brand admin-topbar">
	<div class="admin-topbar-left">
		<button type="button" class="admin-sidebar-toggle" aria-label="Toggle sidebar" aria-expanded="true" aria-controls="adminSidebar">
			<i class="fa fa-bars" aria-hidden="true"></i>
		</button>
		<a href="dashboard.php" class="admin-brand" aria-label="BBDMS Dashboard">
			<span class="admin-brand-mark">BB</span>
			<span class="admin-brand-name">BBDMS</span>
		</a>
		<form class="admin-quick-search" method="get" action="request-received-bydonar.php" role="search">
			<i class="fa fa-search" aria-hidden="true"></i>
			<input type="search" name="searchdata" aria-label="Search donors or requests" placeholder="Search donors or requests">
		</form>
	</div>
	<div class="admin-topbar-actions">
		<a class="admin-notification-link" href="blood-requests.php?status=Pending" aria-label="<?php echo $adminPendingRequestCount; ?> pending blood requests">
			<i class="fa fa-bell-o" aria-hidden="true"></i>
			<span class="admin-notification-badge"><?php echo $adminPendingRequestCount; ?></span>
		</a>
		<details class="admin-profile-dropdown">
			<summary>
				<span class="admin-profile-avatar"><?php echo htmlentities(strtoupper(substr($adminDisplayName, 0, 1)), ENT_QUOTES, 'UTF-8'); ?></span>
				<span class="admin-profile-name"><?php echo htmlentities($adminDisplayName, ENT_QUOTES, 'UTF-8'); ?></span>
				<i class="fa fa-angle-down" aria-hidden="true"></i>
			</summary>
			<div class="admin-profile-menu">
				<a href="profile.php">Profile</a>
				<a href="change-password.php">Change Password</a>
				<a href="logout.php">Logout</a>
			</div>
		</details>
	</div>
</header>
<div class="admin-sidebar-backdrop" aria-hidden="true"></div>
<script src="js/admin-layout.js" defer></script>
