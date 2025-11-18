<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="description" content="Kaizen Festival 2024">
	<!-- Title -->
	<title>TMC - KF38</title>

	<?php $this->load->view('base/head'); ?>

  <style>
		body {
			background-color: #DFE4EA;
			background: url('<?= base_url('assets/bg-blue.svg')?>');
			background-attachment: fixed;
			background-size: cover;
			height: 100vh !important;
		}

		.rounded {
			border-radius: 1.75em !important;
		}

    .fade-in {
      animation: fade 1000ms infinite;
      -webkit-animation: fade 1000ms infinite;
    }

    @keyframes fade {
      from { opacity: 0.8; }
      50% { opacity: 1; }
      to { opacity: 0.5; }
    }          
	</style>


</head>

<body>

	<div class="container-fluid">
		<div class="main-wrapper container">
			<div class="row" style="padding-top:3em;">
				<div class="col-md-6">
					<div class="page-title">
						<h2 class="font-weight-bold text-white">LUCKY DAY.</h2>
						<p class="page-desc text-white">Toyota Manufacturing Club - Kaizen Festival 38</p>
					</div>
				</div>
			</div>

			<div class="card rounded" style="height:75vh !important;">
				<div class="card-body">
					<a href="<?= base_url('scan/luckyday/1')?>">
						<button class="btn btn-primary rounded mb-4">ACAK DATA</button>		
					</a>
					<div style="height:50vh !important; overflow-y: scroll;">
						<div class="table-responsive">
							<table class="table table-striped datatables">
								<thead class="bg-primary">
									<tr class="text-center text-white">
										<th class="text-white" scope="col">No.</th>
										<th class="text-white" scope="col">Kode Tiket</th>
										<th class="text-white" scope="col">Nama Undangan</th>
										<th class="text-white" scope="col">Asal Perusahaan</th>
										<th class="text-white" scope="col">Posisi</th>
									</tr>
								</thead>
								<tbody>    
									<?php if($param != null): ?>
										<?php $no=1; foreach ($list as $key => $value):?>
											<tr>
												<td><?= $no++; ?></td>
												<td><?= $value['ticket_code'];?></td>
												<td><?= $value['guest_name'];?></td>
												<td><?= $value['company_name'];?></td>
												<td><?= $value['position'];?></td>
											</tr>
										<?php endforeach; ?>
									<?php endif; ?>                 
								</tbody>
							</table>
						</div>	
					</div>

				</div>
				<!-- <div class="card-footer">
					<button class="btn btn-primary btn-block rounded">Konfirmasi Data</button>
				</div> -->
			</div>

		</div>
		<!-- Javascripts -->
		<?php $this->load->view('base/base_js'); ?>
</body>

</html>
