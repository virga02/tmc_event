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

                <div class="row" style="margin-left:0.5em !important;">
                    <div class="col-md-6">
                        <h1 class="text-title text-white">Game Board<br>Data Ranking List</h1>
                        <p class="text-white" style="margin-right: 3rem">Daftar peringkat berdasarkan point dalam permainan</p>
                        <div style="height:10px;"></div>
                        <div class="row leaderboard" id="leaderboard" style="height: 500px; overflow-y: scroll;">

                            Load data ...
                           
                        </div>
                    </div>
                    <div class="col-md-6">
                        <img src="<?= base_url('assets/illustration2.png') ?>" class="w-100" style="margin-top:2em">
                    </div>
                    <div style="height:100px;"></div>
                </div>
					
				</div>
			</div>
		</div>

	</section>

    <script src="<?= base_url();?>assets/plugins/jquery/jquery-3.4.1.min.js"></script>
    <script src="<?= base_url();?>assets/js/bootstrap.bundle.min.js"></script>

	<script type="text/javascript">
    // MAIN AJAX
    (function doSomeRequest() {
      $.ajax({
        type : "POST",
        url  : "<?php echo base_url('games/fetchGamesBoard')?>", 
        dataType : "JSON",
        data : {key : 0},  
        success: function(result){
            console.log(result);
                 
            // ANDON
            $('#leaderboard').html('');
            for (var i = 0; i < result.length; i++) { 
                var initial1        = result[i]['initial1'];
                var initial2        = result[i]['initial2'];
                var score_rank      = result[i]['rank_score'];
                var list_rank       = result[i]['rank_list'];
                var card_rank       = result[i]['rank_card'];
                var num_rank        = result[i]['rank_num'];

                if (num_rank == 1){
                var rank = "<img class='text-left img w-75' src='<?= base_url('assets/emas.png');?>'>";
                }else if(num_rank == 2){
                var rank = "<img class='text-left img w-75' src='<?= base_url('assets/silver.png');?>'>";
                }else if(num_rank == 3){
                var rank = "<img class='text-left img w-75' src='<?= base_url('assets/perunggu.png');?>'>";
                }else if(num_rank == 4){
                var rank = "<img class='text-left img w-75' src='<?= base_url('assets/perunggu.png');?>'>";
                }else if(num_rank == 5){
                var rank = "<img class='text-left img w-75' src='<?= base_url('assets/perunggu.png');?>'>";
                }else{
                var rank = "";
                }

                $('#leaderboard').append('<div class="col-md-12 mb-2 '+card_rank+'"><div class="card shadow-bg rounded '+list_rank+'"><div class="card-body rounded p-2"><div class="row"><div class="col-2"><img src="https://zuramai.github.io/mazer/demo/assets/compiled/jpg/1.jpg" class="w-100 rounded" style="width:100% !important; margin-right:1em !important;"/></div><div class="col-7"><div class="name pt-2"><h6 class="font-bold" style="padding:0px !important; margin:0px !important;">'+initial2+'<span style="color:#f0932b" tyle="padding:0px !important; margin:0px !important;"><b> '+score_rank+' Point</b></span></h6><div class="progress mt-1"><div class="progress-bar progress-bar-striped progress-bar-animated bg-success" role="progressbar" aria-valuenow="'+score_rank+'" aria-valuemin="0" aria-valuemax="100" style="width: '+score_rank+'%"></div></div></div></div><div class="col-3"><div class="tropy"><div class="float-left">'+rank+' </div></div></div></div></div></div></div>');
            }            
                                        
     
        },          
        complete: function() {
          setTimeout(doSomeRequest, 5000);          
        }   
      });        

    })();  
    </script>
</body>

</html>
