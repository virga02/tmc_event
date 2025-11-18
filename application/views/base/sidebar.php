<!-- <div class="horizontal-bar bg-secondary d-none">
	<div class="logo-box"><a href="#" class="logo-text">KF38</a></div>
	<a href="#" class="hide-horizontal-bar"><i class="material-icons">close</i></a>
	<div class="container">
		<div class="row">
			<div class="col">
				<div class="horizontal-bar-menu">
					<ul>
						<?php if ($sess['role'] == 1): ?>
							<li><a href="<?= base_url('admin');?>">Dashboard</a></li>
							<li>
								<a href="#">Apps<i class="material-icons">keyboard_arrow_down</i></a>
								<ul>
									<li>
										<a href="<?= base_url('scan/scanpage/');?>" target="_blank">Scan In</a>
									</li>
									<li>
										<a href="<?= base_url('admin/scanlunch/1');?>" target="_blank">Scan Lunch (Peserta Circle)</a>
									</li>	
									<li>
										<a href="<?= base_url('admin/scanlunch/2');?>" target="_blank">Scan Lunch (Observer & Top Management)</a>
									</li>																		
									<li>
										<a href="<?= base_url('admin/doorprizepage');?>">Doorprize Page</a>
									</li>	
																		<li>
										<a href="<?= base_url('admin/circle_master');?>">Doorprize Page</a>
									</li>							
								</ul>
							</li>
						<?php else: ?>
							<li><a href="<?= base_url('users');?>">Dashboard</a></li>
						<?php endif; ?>
					</ul>
				</div>
			</div>
		</div>
	</div>
</div> -->
