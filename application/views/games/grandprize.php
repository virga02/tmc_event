
<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<!-- <meta name="description" content="Kaizen Festival 2024"> -->
	<!-- Title -->
	<title>EVENT | PAKOGROUP</title>

	<?php $this->load->view('base/head'); ?>

	<style>

		@font-face {
			font-family: 'Geomanist-Bold';
			src: url('https://s3-us-west-2.amazonaws.com/s.cdpn.io/298061/geomanist-bold-webfont.eot');
			src: url('https://s3-us-west-2.amazonaws.com/s.cdpn.io/298061/geomanist-bold-webfont.eot?#iefix') format('embedded-opentype'),
					url('https://s3-us-west-2.amazonaws.com/s.cdpn.io/298061/geomanist-bold-webfont.woff2') format('woff2'),
					url('https://s3-us-west-2.amazonaws.com/s.cdpn.io/298061/geomanist-bold-webfont.woff') format('woff'),
					url('https://s3-us-west-2.amazonaws.com/s.cdpn.io/298061/geomanist-bold-webfont.ttf') format('truetype');
		}

		@font-face {
			font-family: 'Geomanist-Light';
			src: url('https://s3-us-west-2.amazonaws.com/s.cdpn.io/298061/geomanist-light-webfont.eot');
			src: url('https://s3-us-west-2.amazonaws.com/s.cdpn.io/298061/geomanist-light-webfont.eot?#iefix') format('embedded-opentype'),
					url('https://s3-us-west-2.amazonaws.com/s.cdpn.io/298061/geomanist-light-webfont.woff2') format('woff2'),
					url('https://s3-us-west-2.amazonaws.com/s.cdpn.io/298061/geomanist-light-webfont.woff') format('woff'),
					url('https://s3-us-west-2.amazonaws.com/s.cdpn.io/298061/geomanist-light-webfont.ttf') format('truetype');
		}
		@font-face {
			font-family: 'Geomanist';
			src: url('https://s3-us-west-2.amazonaws.com/s.cdpn.io/298061/geomanist-regular-webfont.eot');
			src: url('https://s3-us-west-2.amazonaws.com/s.cdpn.io/298061/geomanist-regular-webfont.eot?#iefix') format('embedded-opentype'),
					url('https://s3-us-west-2.amazonaws.com/s.cdpn.io/298061/geomanist-regular-webfont.woff2') format('woff2'),
					url('https://s3-us-west-2.amazonaws.com/s.cdpn.io/298061/geomanist-regular-webfont.woff') format('woff'),
					url('https://s3-us-west-2.amazonaws.com/s.cdpn.io/298061/geomanist-regular-webfont.ttf') format('truetype');
		}

		@font-face {
			font-family: 'Geomanist-Ultra';
			src: url('https://s3-us-west-2.amazonaws.com/s.cdpn.io/298061/geomanist-ultra-webfont.eot');
			src: url('https://s3-us-west-2.amazonaws.com/s.cdpn.io/298061/geomanist-ultra-webfont.eot?#iefix') format('embedded-opentype'),
					url('https://s3-us-west-2.amazonaws.com/s.cdpn.io/298061/geomanist-ultra-webfont.woff2') format('woff2'),
					url('https://s3-us-west-2.amazonaws.com/s.cdpn.io/298061/geomanist-ultra-webfont.woff') format('woff'),
					url('https://s3-us-west-2.amazonaws.com/s.cdpn.io/298061/geomanist-ultra-webfont.ttf') format('truetype');
		}


		body {
			/* background-color: #DFE4EA; */
			/* background: url('<?= base_url('assets/background FD.png')?>'); */
			/* background-image: linear-gradient(-231deg, #1C3148 0%, #1C304		7 48%, #0F172D 87%); */
			background-attachment: fixed;
			background-size: cover;
			/* height: 100vh !important; */

			background-image:
            linear-gradient(75deg,
            rgba(1, 50, 32,2.0),
            rgba(19, 15, 64,0.75)), 
            url('<?= base_url('assets/background FD.png')?>') !important;
            width: 100%;
			animation: scalesbg 0.2s ease-in-out infinite alternate;
			-webkit-animation: scalesbg 0.2s ease-in-out infinite alternate;
		}

		@keyframes scalesbg {
			0% {
				background-image:
				linear-gradient(75deg,
				rgba(1, 50, 32,2.0),
				rgba(19, 15, 64,0.25)), 
				url('<?= base_url('assets/background FD.png')?>') !important;
				width: 100%;
			}
			100% {
				background-image:
				linear-gradient(75deg,
				rgba(1, 50, 32,2.0),
				rgba(19, 15, 64,1)), 
				url('<?= base_url('assets/background FD.png')?>') !important;
				width: 100%;
			}
		} 	

		.rounded {
			border-radius: 1.75em !important;
		}

		.fade-in {
			animation: fade 1000ms infinite;
			-webkit-animation: fade 1000ms infinite;
		}

		@keyframes fade {
			from {
				opacity: 0.8;
			}

			50% {
				opacity: 1;
			}

			to {
				opacity: 0.5;
			}
		}

	#app {
		width: 100%;
		height: 100%;
		/* background: #212121; */
		display: flex;
		flex-direction: column;
		justify-content: center;
		align-items: center;
	}

	.doors {
		display: flex;
	}

	.door {
		/* background: #130f40; */ 
		background: -webkit-linear-gradient(#63D471, #233329);
		color: white;
		/* box-shadow: 0 0 3px 2px rgba(0, 0, 0, 0.4) inset; */
		border-radius: 1.75em !important;
		width: 150px;
		height: 150px;
		overflow: hidden;
		margin: 1ch;
	}

	.boxes {
		/* transform: translateY(0); */
		color: white;
		transition: transform 1s ease-in-out;
	}

	.numb, h1 {
		display: flex;
		justify-content: center;
		align-items: center;
		font-family: Geomanist-Ultra;
		font-size: 7rem;
	}

	.head{
		font-size: 4rem;
	}

	h1{
		filter: blur(0.1rem);
	}

	h2{
		font-size: 3.3rem;
	}

	.buttons {
		margin: 1rem 0 2rem 0;
	}

	button {
		cursor: pointer;
		font-size: 1.2rem;
		text-transform: uppercase;
		margin: 0 0.2rem 0 0.2rem;
	}

	.anim-scale {
		animation: scales 0.2s ease-in-out infinite alternate;
		-webkit-animation: scales 0.2s ease-in-out infinite alternate;
	}
	@keyframes scales {
		0% {
				transform: scale(1.0);
				-webkit-transform: scale(1.0);
		}
		100% {
				transform: scale(1.2);
				-webkit-transform: scale(1.2);
		}
		50% { 
			background: -webkit-linear-gradient(#607123, #95B54C);
			/* background-color: rgba(243, 156, 18, 0.5);  */
		}
	} 	
	
	
	.anim-scale-text {
		animation: scalestext 0.2s ease-in-out infinite alternate;
		-webkit-animation: scalestext 0.2s ease-in-out infinite alternate;
	}
	@keyframes scalestext {
		0% {
				transform: scale(1.0);
				-webkit-transform: scale(1.0);
		}
		100% {
				transform: scale(1.2);
				-webkit-transform: scale(1.2);
		}

	} 	


	.pushable {
		background: hsl(340deg 100% 32%);
		border-radius: 12px;
		border: none;
		padding: 0;
		cursor: pointer;
		outline-offset: 4px;
	}
	.front {
		display: block;
		padding: 10px 20px;
		border-radius: 12px;
		font-size: 0.8rem;
		background: hsl(345deg 100% 47%);
		color: white;
		transform: translateY(-6px);
	}

	.pushable:active .front {
		transform: translateY(-2px);
	}	

	.btn-swch {
		width: 85px !important;
		padding: 2px !important;
		color: white;
	}

	.btn-active{
		background: -webkit-linear-gradient(#63D471, #233329);
	}
	</style>


</head>

<body class="anim-scale-bg">

	<div class="container-fluid">

		<a href="<?= base_url('luckyprize/doorprize') ?>">
			<button class="btn btn-outline-success btn-swch mt-4 mr-2">DP</button>
		</a>

		<a href="<?= base_url('luckyprize/semigrandprize/1') ?>">
			<button class="btn btn-outline-success btn-swch mt-4 mr-2">GP 1</button>
		</a>

		<a href="<?= base_url('luckyprize/semigrandprize/2') ?>">
			<button class="btn btn-outline-success btn-swch mt-4 mr-2">GP 2</button>
		</a>

		<a href="<?= base_url('luckyprize/semigrandprize/3') ?>">
			<button class="btn btn-outline-success btn-swch mt-4 mr-2">GP 3</button>
		</a>

		<a href="<?= base_url('luckyprize/grandprize') ?>">
			<button class="btn btn-outline-success btn-swch mt-4 mr-2 btn-active">FINAL</button>
		</a>

		<div class="main-wrapper container">
			<div class="row" style="padding-top:15em;">
				<div class="col-md-12">
				</div>
			</div>

			<div class="head text-center font-weight-bold text-white mb-4 anim-scale-text blink" style="line-height:1em !important; margin-bottom:1em !important;">
				GRAND PRIZE<br>Employee Day 2023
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
				<div class="info text-center text-white mt-2" style="margin-bottom:1em !important;">
					<h2 id="winner" style="font-size:52px !important;"><b>...</b></h2>
					<h2 id="winner_plant">...</h2>
				</div>

				<div class="buttons d-none">
					<button id="spinner" class="btn btn-primary">SPIN PEMENANG</button>
					<button id="reseter" class="btn btn-dark">RESET</button>
				</div>

				<button type="button" id="btn_cnv" class="d-none">TEST CONVETTI</button>

				<audio id="player" controls autoplay loop class="d-none">
					<!-- <source src="<?= base_url('assets/sound/Drum Roll Sound Effect.mp3'); ?>" type="audio/mpeg"> -->
					Your browser does not support the audio element.
				</audio>

				<p class="info"></p>
			</div>

		</div>
	</div>

	<?php $this->load->view('base/base_js'); ?>

	<!-- <script src="https://cdn.jsdelivr.net/npm/tsparticles-confetti@2.12.0/tsparticles.confetti.bundle.min.js"></script> -->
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
			convetti();
			document.getElementById('player').play();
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
			var audio2 = new Audio('<?= base_url('assets/sound/Bumper Doorprize.mp3'); ?>');
			shuffle();

			$.ajax({ 
				url:"<?=base_url('luckyprize/get_winner_grandprize')?>",
				type:"get",
				dataType:"json",
				success: function(msg){
					console.log(msg);
					setTimeout(function(){$('.box1').html(msg[0])}, 1000);
					setTimeout(function(){$('.box2').html(msg[1])}, 2000);
					setTimeout(function(){$('.box3').html(msg[2])}, 4000);
					setTimeout(function(){$('.box4').html(msg[3])}, 6000);
					setTimeout(function(){$('.box5').html(msg[4])}, 8000);
					setTimeout(function(){
						audio2.load();
						audio2.play();
						$('.box6').html(msg[5])
					}, 9500);
					setTimeout(function(){
						$('.door').addClass('anim-scale');
						$('#winner').html("<b>" + msg[6] + "<b>");
						$('#winner_plant').html(msg[8]);
						if(msg[8]!=''){ 
							convetti();
							// setTimeout(function(){
							// 	reset();
							// }, 20000);
						}
					}, 10000);
				}
			})

		}    

		function reset(){
			location.reload();
			// var audio = new Audio('<?= base_url('assets/sound/Drum Roll Sound Effect.mp3'); ?>');
			// audio.load();
			// audio.play();
		}

	</script>

	
	</body>
</html>
