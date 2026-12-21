<?php
$currentAdminPage = basename($_SERVER['PHP_SELF']);
$bloodGroupPages = array('add-bloodgroup.php', 'manage-bloodgroup.php');
?>
<nav class="ts-sidebar" id="adminSidebar" aria-label="Admin navigation">
	<ul class="ts-sidebar-menu">
		<li class="ts-label">Main</li>
		<li class="<?php echo $currentAdminPage === 'dashboard.php' ? 'active' : ''; ?>">
			<a href="dashboard.php"><i class="fa fa-dashboard" aria-hidden="true"></i><span class="nav-label">Dashboard</span></a>
		</li>

		<li class="ts-label">Management</li>
		<li class="has-submenu <?php echo in_array($currentAdminPage, $bloodGroupPages, true) ? 'active open' : ''; ?>">
			<a href="#"><i class="fa fa-tint" aria-hidden="true"></i><span class="nav-label">Blood Groups</span></a>
			<ul>
				<li><a href="add-bloodgroup.php"><span class="nav-label">Add Blood Group</span></a></li>
				<li><a href="manage-bloodgroup.php"><span class="nav-label">Manage Blood Group</span></a></li>
			</ul>
		</li>
		<li class="<?php echo $currentAdminPage === 'donor-list.php' ? 'active' : ''; ?>">
			<a href="donor-list.php"><i class="fa fa-users" aria-hidden="true"></i><span class="nav-label">Donor List</span></a>
		</li>
		<li class="<?php echo $currentAdminPage === 'manage-conactusquery.php' ? 'active' : ''; ?>">
			<a href="manage-conactusquery.php"><i class="fa fa-envelope" aria-hidden="true"></i><span class="nav-label">Manage Contact Us Query</span></a>
		</li>
		<li class="<?php echo $currentAdminPage === 'manage-pages.php' ? 'active' : ''; ?>">
			<a href="manage-pages.php"><i class="fa fa-files-o" aria-hidden="true"></i><span class="nav-label">Manage Pages</span></a>
		</li>
		<li class="<?php echo $currentAdminPage === 'update-contactinfo.php' ? 'active' : ''; ?>">
			<a href="update-contactinfo.php"><i class="fa fa-cog" aria-hidden="true"></i><span class="nav-label">Update Contact Info</span></a>
		</li>
		<li class="<?php echo $currentAdminPage === 'blood-requests.php' ? 'active' : ''; ?>">
			<a href="blood-requests.php"><i class="fa fa-heartbeat" aria-hidden="true"></i><span class="nav-label">Blood Requests</span></a>
		</li>
		<li class="<?php echo $currentAdminPage === 'request-received-bydonar.php' ? 'active' : ''; ?>">
			<a href="request-received-bydonar.php"><i class="fa fa-search" aria-hidden="true"></i><span class="nav-label">Search Blood Requests</span></a>
		</li>

		<li class="ts-label">Maps &amp; Analytics</li>
		<li class="<?php echo $currentAdminPage === 'donor-map.php' ? 'active' : ''; ?>">
			<a href="donor-map.php"><i class="fa fa-map-marker" aria-hidden="true"></i><span class="nav-label">Donor Map</span></a>
		</li>
	</ul>
</nav>
