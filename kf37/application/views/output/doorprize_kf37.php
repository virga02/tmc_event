

<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1">
<!-- The above 6 meta tags *must* come first in the head; any other head content must come *after* these tags -->
<!-- Title -->
<title>TMC - KF38</title>
	<link rel="icon" href="https://KF38.tmc-event.com/assets/images/Logo KF36_HQ.png" type="image/png">
    <link rel="stylesheet" href="<?= base_url('assets/doorprize_KF38/style.css?v=1.3') ?>">
	<script
  src="https://code.jquery.com/jquery-3.7.1.min.js"
  integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo="
  crossorigin="anonymous"></script>
	<script src="https://cdn.jsdelivr.net/npm/@tsparticles/confetti@3.0.3/tsparticles.confetti.bund
	le.min.js"></script>
    <script src="<?= base_url('assets/doorprize_KF38/script2.js?v=2.12') ?>" defer></script>
	<style>
		#btnspin {
			background-color: #000;
			color: #fff;
			border-radius: 5px;
			float: left;
			position: fixed;
			bottom: 0px;
			left: 0px;
		}

		.box-winner {
			border-radius: 10px;
			margin-top: 50px;
			display: block;
			background-color: #000 !important;
			padding-top: 10px;
			padding-bottom: 10px;
			background-image: url('<?= base_url('assets/doorprize_KF38/bg2.jpg') ?>');
			/* background-image: url('https://img.freepik.com/free-vector/focus-light-illumination-background-with-shiny-particle_1017-49677.jpg?t=st=1732882327~exp=1732885927~hmac=9a3b3b44060bc308c7cc6498deef05a57c80b205fadc5b6461cef91f6e72ddb7&w=2000'); */
			background-size: cover;
			background-position: bottom;
			background-repeat: no-repeat;
			border: 5px solid;
			border-image: url('<?= base_url('assets/doorprize_KF38/base_gasgold.jpg') ?>') 30 round;
		}
	</style>	
</head>


<body>


<div id="container" class="" style="padding-top: 250px;">
	
    <div class="window-border">
        <div class="window">
            <div class="outer-spacer"></div>
            <div class="outer-col">
                <div class="col"></div>
            </div>
            <div class="outer-spacer"></div>
            <div class="outer-col">
                <div class="col"></div>
            </div>
            <div class="outer-spacer"></div>
            <div class="outer-col">
                <div class="col"></div>
            </div>
            <div class="outer-spacer"></div>
            <div class="outer-col">
                <div class="col"></div>
            </div>
            <div class="outer-spacer"></div>
            <div class="outer-col">
                <div class="col"></div>
            </div>
            <div class="outer-spacer"></div>
            <div class="outer-col">
                <div class="col"></div>
            </div>
            <div class="outer-spacer"></div>
        </div>
    </div>

    <input type="button" onclick="spin(this)" class="start-button" id="btnspin"  value="Ready" />

	<div class="box-winner">
		<h1 id="winner_name" style="margin-top: 10px;">-</h1>
		<h2 id="winner_comp" style="margin-bottom: 10px;">-</h2>
	</div>
</div>

<script>
	$('body').keyup(function(e){
		
		if(e.keyCode == 32){
			if ($('#btnspin').is(':enabled')) {
				
			}
			$('#btnspin').trigger('click');
		}
	});
</script>

</body>
</html>


<?php return false; ?>
<?php $this->load->view('base/head_doorpize'); ?>

<body>

	<div class="container-fluid">
		<div class="main-wrapper container">
			<div class="row" style="padding-top:8em;">
				<div class="col-md-12">
				</div>
			</div>
			<div class="head text-center font-weight-bold text-white" style="line-height:1em !important;">
				Doorprize
			</div>
			<div>
				<img src="<?php echo base_url(); ?>assets/KF38text.png" alt="" class="img w-100">
			</div>
			<div id="app">
				<div class="doors">
					<div class="door">
						<div class="boxes numb box1">
							<h1 class="lblAngka0 mt-3">0</h1>
						</div>
					</div>
					<div class="door">
						<div class="boxes numb box2">
							<h1 class="lblAngka1 mt-3">0</h1>
						</div>
					</div>
					<div class="door">
						<div class="boxes numb box3">
							<h1 class="lblAngka2 mt-3">0</h1>
						</div>
					</div>
					<div class="door">
						<div class="boxes numb box4">
							<h1 class="lblAngka3 mt-3">0</h1>
						</div>
					</div>
					<div class="door">
						<div class="boxes numb box5">
							<h1 class="lblAngka4 mt-3">0</h1>
						</div>
					</div>
					<div class="door">
						<div class="boxes numb box6">
							<h1 class="lblAngka5 mt-3">0</h1>
						</div>
					</div>																				
				</div>
				<hr>
				<div class="info text-center text-white">
					<h2 id="winner" style="font-size:36px !important;"><b>...</b></h2>
					<h5 id="winner_plant">...</h5>
				</div>
				<div class="buttons">
					<button id="spinner" class="btn btn-danger text-black">SPIN WINNER</button>
					<button id="reseter" class="btn btn-outline-secondary text-dark">RELOAD</button>
				</div>
				<button type="button" id="btn_cnv" class="d-none">TEST CONVETTI</button>
			</div>
		</div>
	</div>


	<?php $this->load->view('base/base_js'); ?>
	<script src="<?= base_url();?>assets/js/tsparticles.confetti.bundle.min.js"></script>

	
	<script>
       const count = 5000,
        defaults = {
            origin: { y: 0.7 },
        };

		function convetti(){
			function fire(particleRatio, opts) {
				confetti(
					Object.assign({}, defaults, opts, {
					particleCount: Math.floor(count * particleRatio),
					})
				);
			}

			fire(0.50, {
			spread: 500,
			startVelocity: 55,
			});

			fire(0.2, {
			spread: 60,
			});

			fire(0.80, {
			spread: 500,
			decay: 0.91,
			scalar: 0.8,
			});

			fire(0.5, {
			spread: 800,
			startVelocity: 25,
			decay: 0.92,
			scalar: 1.2,
			});

			fire(0.1, {
			spread: 1000,
			startVelocity: 45,
			});
		};

		document.querySelector("#btn_cnv").addEventListener("click", convetti);

    </script>

	<script type="text/javascript">

		$(document).ready(function() {
			shuffle();
			// document.getElementById('player').play();
		});

		document.querySelector("#spinner").addEventListener("click", spin);
		document.querySelector("#reseter").addEventListener("click", reset);
		document.addEventListener('keydown', function(event) {
			if(event.keyCode == 32) { spin(); }
			if(event.keyCode == 27) { reset(); }			
		});

		var awal = 0; 
		var akhir= 9;     

		// Saat btnAcak di-click
		function shuffle() {
			$(".lblAngka0").text(angkaAcak0());
			$(".lblAngka1").text(angkaAcak1());
			$(".lblAngka2").text(angkaAcak2());
			$(".lblAngka3").text(angkaAcak3());
			$(".lblAngka4").text(angkaAcak4());
			$(".lblAngka5").text(angkaAcak5());
			jalan = true;
			setTimeout('ubahAngkaAcak()',50); 
			return false;
		};
		
		// Bangkitkan angka acak antara [awal, akhir]
		function angkaAcak0() {
			return Math.floor(Math.random() * (9 - 0 + 1) + awal);
		}

		function angkaAcak1() {
			return Math.floor(Math.random() * (8 - 0 + 1) + awal);
		}

		function angkaAcak2() {
			return Math.floor(Math.random() * (7 - 0 + 1) + awal);
		}

		function angkaAcak3() {
			return Math.floor(Math.random() * (6 - 0 + 1) + awal);
		}

		function angkaAcak4() {
			return Math.floor(Math.random() * (9 - 0 + 1) + awal);
		}

		function angkaAcak5() {
			return Math.floor(Math.random() * (6 - 0 + 1) + awal);
		}

		// Ubah angka acah yang muncul
		function ubahAngkaAcak() {
			$(".lblAngka0").text(angkaAcak0());
			$(".lblAngka1").text(angkaAcak1());
			$(".lblAngka2").text(angkaAcak2());
			$(".lblAngka3").text(angkaAcak3());
			$(".lblAngka4").text(angkaAcak4());
			$(".lblAngka5").text(angkaAcak5());
			setTimeout('ubahAngkaAcak()', 25);
		}			
		
								
		function spin(){
			// shuffle();

			console.log("test");

			$.ajax({ 
				url:"<?=base_url('luckyprize/get_winner_doorprize')?>",
				type:"get",
				dataType:"json",
				success: function(msg){
					console.log(msg);
					setTimeout(function(){$('.box1').html(msg[0])}, 1000);
					setTimeout(function(){$('.box2').html(msg[1])}, 2000);
					setTimeout(function(){$('.box3').html(msg[2])}, 3000);
					setTimeout(function(){$('.box4').html(msg[3])}, 4000);
					setTimeout(function(){$('.box5').html(msg[4])}, 5000);
					setTimeout(function(){
						$('.box6').html(msg[5])
					}, 6000);
					setTimeout(function(){
						$('.door').addClass('anim-scale');
						$('#winner').html("<b>" + msg[6] + "<b>");
						$('#winner_plant').html(msg[8]);
						if(msg[8]!=''){ 
							convetti();
							setTimeout(function(){
								// reset();
							},8000);
						}
					}, 6500);

				}
			})

		}    

		function reset(){
			location.reload();
		}

	</script>

	
	</body>
</html>
