<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<title>Employee Day Pakogroup</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-BmbxuPwQa2lc/FVzBcNJ7UAyJxM6wuqIj61tLrc4wSX0szH/Ev+nYRRuWlolflfl" crossorigin="anonymous">
    <link href="<?= base_url();?>assets/css/games.css" rel="stylesheet">
    <style>
        .body-bg{
            /* background: url('<?= base_url('assets/background FD.png')?>') !important;
			background-image: linear-gradient(-231deg, #1C3148 0%, #1C3047 48%, #0F172D 87%); */

            background-image:
            linear-gradient(75deg,
            rgba(1, 50, 32,2.0),
            rgba(19, 15, 64,0.80)), 
            url('<?= base_url('assets/background FD.png')?>') !important;
            width: 100%;
        }

        .card{
            background-color: rgba(245, 245, 245, 0.25);
        }

        .card-body{
            color: white !important;
        }


        .dark{
            background-color: #1dd1a1 !important;
        }

        .rank1{
            width: 90% !important;
        }

        .rank2{
            width: 85% !important;
        }

        .rank3{
            width: 80% !important;
        }

        .rank{
            width: 78% !important;
        }

        .listrank{
            opacity: 0.5 !important;
        },

        .shadow-bg {
            box-shadow:
                0 2.8px 2.2px rgba(0, 0, 0, 0.034),
                0 6.7px 5.3px rgba(0, 0, 0, 0.048),
                0 12.5px 10px rgba(0, 0, 0, 0.06),
                0 22.3px 17.9px rgba(0, 0, 0, 0.072),
                0 41.8px 33.4px rgba(0, 0, 0, 0.086),
                0 100px 80px rgba(0, 0, 0, 0.12) !important;
        }
	</style>
</head>

<body>
	<section class="h-100 w-100 body-bg" style="box-sizing: border-box; background-color: #141432">
		<div class="container-xxl mx-auto p-0  position-relative header-2-3"
			style="font-family: 'Poppins', sans-serif;">
			<nav class="navbar navbar-expand-lg navbar-dark navbar-inverse navbar-fixed-top">
				<button class="navbar-toggler border-0" type="button" data-bs-toggle="modal"
					data-bs-target="#targetModal-item">
					<span class="navbar-toggler-icon"></span>
				</button>

				<div class="modal-item modal fade" id="targetModal-item" tabindex="-1" role="dialog"
					aria-labelledby="targetModalLabel" aria-hidden="true">
					<div class="modal-dialog" role="document">
						<div class="modal-content rounded border-0" style="background-image:linear-gradient(50deg,rgba(1, 50, 32,2.0),rgba(19, 15, 64,1.0));">
							<div class="modal-header border-0" style="padding:	2rem; padding-bottom: 0;">
								<button type="button" class="close btn-close text-white" data-bs-dismiss="modal"
									aria-label="Close">
								</button>
							</div>
							<div class="modal-body" style="padding:	2rem; padding-top: 0; padding-bottom: 0;">
								<ul class="navbar-nav responsive me-auto mt-2 mt-lg-0">
									<li class="nav-item">
										<a class="nav-link" href="<?= base_url('games') ?>" style="color: #E7E7E8;">Gameboard</a>
									</li>
                                    <li class="nav-item">
										<a class="nav-link" href="<?= base_url('games/point') ?>">GamePoint</a>
									</li>
									<li class="nav-item">
										<a class="nav-link" href="<?= base_url('luckyprize') ?>">Doorprize</a>
									</li>
									<li class="nav-item">
										<a class="nav-link" href="#">Grandprize</a>
									</li>
								</ul>
							</div>
							<div class="modal-footer border-0 gap-3" style="padding:2rem; padding-top: 0.75rem;">
								<button class="btn btn-default btn-no-fill rounded dark">Log In</button>
								<!-- <button class="btn btn-fill border-0 text-white dark">Try Now</button> -->
							</div>
						</div>
					</div>
				</div>

				<div class="collapse navbar-collapse" id="navbarTogglerDemo">
					<ul class="navbar-nav me-auto mt-2 mt-lg-0">
						<li class="nav-item">
							<a class="nav-link" href="<?= base_url('games') ?>" style="color: #E7E7E8;">GameBoard</a>
						</li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= base_url('games/point') ?>">GamePoint</a>
                        </li>
						<li class="nav-item">
							<a class="nav-link" href="<?= base_url('luckyprize') ?>">DoorPrize</a>
						</li>
						<li class="nav-item">
							<a class="nav-link" href="#">GrandPrize</a>
						</li>
					</ul>
					<div class="gap-3">
						<button class="btn btn-fill text-white border-0 dark">Log In</button>
					</div>
				</div>
			</nav>

			<div>
				<div class="mx-auto d-flex flex-lg-row flex-column hero pt-0 ml-4">

                <div class="row" style="margin-left: !important;">
                    <div class="col-md-12">
                        <h1 class="text-title text-white">Game EMP23<br>Collect point games</h1>
                        <small class="text-white">Point dihasilkan dalam permainan tiap post</small>
                        <div style="height:50px;"></div>
                        <div class="row mt-4">
                            <div class="col-md-3 col-6 mb-4">
                                <a href="<?= base_url('games/entry_point/1'); ?>" style="text-decoration:none !important;">
                                    <div class="card rounded" style="border: 5px solid rgba(29, 209, 161,1.0) !important;">
                                        <div class="card-body text-center">
                                            <img src="<?= base_url('assets/games/35586-ai.png') ?>" class="w-100">
                                            <small style="margin-bottom:0px !important;"><b>POST 1</b></small>
                                        </div>
                                    </div>
                                </a>
                            </div>                           
                            <div class="col-md-3 col-6 mb-4">
                                <a href="<?= base_url('games/entry_point/2'); ?>" style="text-decoration:none !important;">
                                    <div class="card rounded" style="border: 5px solid rgba(29, 209, 161,1.0) !important;">
                                        <div class="card-body text-center">
                                            <img src="<?= base_url('assets/games/35586-ai (1).png') ?>" class="w-100">
                                            <small><b>POST 2</b></small>
                                        </div>
                                    </div>
                                </a>
                            </div>  
                            <div class="col-md-3 col-6 mb-4">
                                <a href="<?= base_url('games/entry_point/3'); ?>" style="text-decoration:none !important;">
                                    <div class="card rounded" style="border: 5px solid rgba(29, 209, 161,1.0) !important;">
                                        <div class="card-body text-center">
                                            <img src="<?= base_url('assets/games/35586-ai (2).png') ?>" class="w-100">
                                            <small><b>POST 3</b></small>
                                        </div>
                                    </div>
                                </a>
                            </div>  
                            <div class="col-md-3 col-6 mb-4">
                                <a href="<?= base_url('games/entry_point/4'); ?>" style="text-decoration:none !important;">
                                    <div class="card rounded" style="border: 5px solid rgba(29, 209, 161,1.0) !important;">
                                        <div class="card-body text-center">
                                            <img src="<?= base_url('assets/games/35586-ai (3).png') ?>" class="w-100">
                                            <small><b>POST 4</b></small>
                                        </div>
                                    </div>
                                </a>
                            </div>  
                            <div class="col-md-3 col-6 mb-4">
                                <a href="<?= base_url('games/entry_point/5'); ?>">
                                    <div class="card rounded" style="border: 5px solid rgba(29, 209, 161,1.0) !important;">
                                        <div class="card-body text-center">
                                            <img src="<?= base_url('assets/games/35586-ai (4).png') ?>" class="w-100">
                                            <small><b>POST 5</b></small>
                                        </div>
                                    </div>
                                </a>
                            </div>  
                        </div>
                    </div>
                    <div style="height:200px;"></div>
                </div>
					
				</div>
			</div>
		</div>

	</section>

    <script src="<?= base_url();?>assets/plugins/jquery/jquery-3.4.1.min.js"></script>
    <script src="<?= base_url();?>assets/js/bootstrap.bundle.min.js"></script>

	<script type="text/javascript">
    </script>
</body>

</html>
