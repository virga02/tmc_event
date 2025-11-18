<div class="page-header">
	<nav class="navbar navbar-expand container">
		<div class="logo-box"><a href="#" class="logo-text">KF38</a></div>
		<button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav"
			aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
			<span class="navbar-toggler-icon"></span>
		</button>
		<ul class="navbar-nav">
			<li class="nav-item small-screens-sidebar-link">
				<a href="#" class="nav-link"><i class="material-icons-outlined">menu</i></a>
			</li>
			<li class="nav-item nav-profile dropdown">
				<a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
					<img src="<?= base_url('assets/profile-image-2.png') ?>" alt="profile image">
					<span><?= $sess['displayname']; ?></span><i class="material-icons dropdown-icon"></i>
				</a>
				<div class="dropdown-menu" aria-labelledby="navbarDropdown">
					<a class="dropdown-item" href="<?= base_url('admin/scanlunch/1'); ?>" target="_blank">Scan Lunch (Peserta)</a>
					<a class="dropdown-item" href="<?= base_url('admin/scanlunch/2'); ?>" target="_blank">Scan Lunch (Other Peserta)</a>
					<a class="dropdown-item" href="<?= base_url('admin/generate_doorprize'); ?>" target="_blank">Generate Doorpize</a>
					<a class="dropdown-item" href="<?= base_url('admin/pickup_doorprize'); ?>" target="_blank">Pickup Doorpize</a>
					<a class="dropdown-item" href="<?= base_url('admin/circle_master'); ?>" target="_blank">Add Circle</a>
					<a class="dropdown-item" href="<?= base_url('admin/doorprize_generate'); ?>" target="_blank">Add Doorpize</a>
					<div class="dropdown-divider"></div>
					<a class="dropdown-item" href="<?= base_url('auth/logout'); ?>">Log out</a>
				</div>
			</li>
		</ul>
		<div class="collapse navbar-collapse" id="navbarNav">
			<!-- <ul class="navbar-nav">
				<li class="nav-item">
					<a href="#" class="nav-link">Tasks</a>
				</li>
				<li class="nav-item">
					<a href="#" class="nav-link">Reports</a>
				</li>
			</ul> -->
		</div>
		<div class="navbar-search">
			<form>
				<div class="form-group">
					<input type="text" name="search" id="nav-search" placeholder="Search...">
				</div>
			</form>
		</div>
	</nav>
</div>