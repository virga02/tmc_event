const ICONS = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9', 'KF38ico', 'KF38ico', 'KF38ico'];
let WINNERS = ['000000'];
let WINNERS_NAME = '-';
let WINNERS_COMP = '-';
const TARGET_NUMBER = '123456';
const BASE_SPINNING_DURATION = 1.7;
let COLUMN_SPINNING_DURATION = 1;
let is_init = true;

let switcher_phase = 'ready';
// ready , spinning, stopping

var cols;

let audioPlayer = null; 

let audioPlayer_fx = null; 

window.addEventListener('DOMContentLoaded', function(event) {
    cols = document.querySelectorAll('.col');
    baseItemAmount = 200;
    setInitialItems();
});

function setInitialItems() {
    // let baseItemAmount = 200;

    for (let i = 0; i < cols.length; ++i) {
        let col = cols[i];
        let amountOfItems = baseItemAmount + (i * 3);
        let elms = '';
        let firstThreeElms = '';

        for (let x = 0; x < amountOfItems; x++) {
            let icon;
            if (is_init) {
                icon = "KF38ico";
            }else{
                icon = getRandomIcon();
            }
            
            // let item = `<div class="icon" data-item="${icon}">${icon}</div>`;
            let item = '<div class="icon" data-item="' + icon + '"><img src="assets/doorprize_KF38/items/' + icon + '.png"></div>';
            elms += item;

            if (x < 3) firstThreeElms += item;
        }
        col.innerHTML = elms + firstThreeElms;
    }
}

function f_play_sfx() {
    for (let i = 1; i <= cols.length; ++i) {
        setTimeout(() => {
            if (i == 1 || i == 2) {
                playMusicFX('assets/doorprize_KF38/sfx/sfx1.mp3');
                setTimeout(() => {
                    playMusicFX('assets/doorprize_KF38/sfx/clink.mp3');
                }, 400);
            }else if (i == 3 ) {
                playMusicFX('assets/doorprize_KF38/sfx/sfx1.mp3');
                setTimeout(() => {
                    playMusicFX('assets/doorprize_KF38/sfx/clink.mp3');
                }, 400);
                setTimeout(() => {
                    playMusicFX('assets/doorprize_KF38/sfx/sfx2.mp3');
                }, 200);
            }else if (i == 4 ||i == 5 ) {
                playMusicFX('assets/doorprize_KF38/sfx/sfx1.mp3');
                setTimeout(() => {
                    playMusicFX('assets/doorprize_KF38/sfx/clink.mp3');
                }, 400);
            }else if (i == 6 ) {
                playMusicFX('assets/doorprize_KF38/sfx/sfx3.mp3');
                playMusicFX('assets/doorprize_KF38/sfx/applause.mp3');
                setTimeout(() => {
                    playMusicFX('assets/doorprize_KF38/sfx/win.mp3');
                }, 800);
            }
        }, (COLUMN_SPINNING_DURATION * i * 1000 ) + 200);
    }
}

function shoot_confetti() {
    const duration = 10 * 1000,
    animationEnd = Date.now() + duration,
    defaults = { startVelocity: 30, spread: 360, ticks: 60, zIndex: 0 };

    function randomInRange(min, max) {
    return Math.random() * (max - min) + min;
    }

    const interval = setInterval(function() {
    const timeLeft = animationEnd - Date.now();

    if (timeLeft <= 0) {
        return clearInterval(interval);
    }

    const particleCount = 50 * (timeLeft / duration);

    // since particles fall down, start a bit higher than random
    confetti(
        Object.assign({}, defaults, {
        particleCount,
        origin: { x: randomInRange(0.1, 0.3), y: Math.random() - 0.2 },
        })
    );
    confetti(
        Object.assign({}, defaults, {
        particleCount,
        origin: { x: randomInRange(0.7, 0.9), y: Math.random() - 0.2 },
        })
    );
    }, 250);
}

function spin(elem) {
    
    is_init = false;
    
    let winner_code = '';
    let winner_name = '-';
    let winner_comp = '-';

    $('#btnspin').val('Looking for a winner');

    $('#winner_name').html('-');
     $('#winner_comp').html('-');

    //setInitialItems();

    if (switcher_phase == "ready") {
       

        

        COLUMN_SPINNING_DURATION = 300;
        baseItemAmount = 1900;
        setInitialItems();

        console.log('func ready');
        let duration = BASE_SPINNING_DURATION + randomDuration() ;
            
        for (let col of cols) {
            // duration += COLUMN_SPINNING_DURATION + randomDuration();
            duration = COLUMN_SPINNING_DURATION + 100;
            col.style.animationDuration = duration + "s";
        }
    
        elem.setAttribute('disabled', true);
        document.getElementById('container').classList.add('spinning');
    
        // window.setTimeout(setResult, BASE_SPINNING_DURATION * 1000 / 2);
    
        
        switcher_phase = "spinning";
    }else if (switcher_phase == "spinning") {
        //
        

        $.ajax({ 
            url:"https://KF38.tmc-event.com/luckyprize/get_winner_doorprize",
            type:"get",
            dataType:"json",
            success: function(msg){
		COLUMN_SPINNING_DURATION = 1;
        baseItemAmount = 40;
        setInitialItems();

        console.log('func ready');
        let duration = BASE_SPINNING_DURATION + randomDuration() ;
            
        for (let col of cols) {
            // duration += COLUMN_SPINNING_DURATION + randomDuration();
            duration = COLUMN_SPINNING_DURATION + 100;
            col.style.animationDuration = duration + "s";
        }
    
        elem.setAttribute('disabled', true);
        document.getElementById('container').classList.add('spinning');
     		return false;
                COLUMN_SPINNING_DURATION = 1;
                baseItemAmount = 15;
                setInitialItems();

                console.log('func spinning');
                window.setTimeout(function () {
                    document.getElementById('container').classList.remove('spinning');
                    elem.removeAttribute('disabled');

                }.bind(elem), 10);

               
                document.getElementById('container').classList.remove('spinning');
                
               

                console.log(msg);
                winner_code = msg[0] + msg[1] + msg[2] + msg[3] + msg[4] + msg[5];
    
                WINNERS[0] = winner_code;
                WINNERS_NAME = msg[6];
                WINNERS_COMP = msg[7];
    
                /*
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
                */
                // playMusic();
    
                //f_play_sfx();
            
                let duration = BASE_SPINNING_DURATION + randomDuration();
                
                let i = 0;
                for (let col of cols) {
                    duration += COLUMN_SPINNING_DURATION + randomDuration();
                    // duration += COLUMN_SPINNING_DURATION;

                    col.style.animationDuration = duration + "s"; 
                    
                    

                    

                    console.log(duration);
                    i++;
                }
            
                elem.setAttribute('disabled', true);
                document.getElementById('container').classList.add('spinning');
            
                window.setTimeout(setResult, BASE_SPINNING_DURATION * 1000 / 2);
            
                window.setTimeout(function () {
                    document.getElementById('container').classList.remove('spinning');
                    elem.removeAttribute('disabled');
    
                    $('#winner_name').html(WINNERS_NAME);
                    $('#winner_comp').html(WINNERS_COMP);
                    
    
                    console.log('spin ended!');
                    $('#btnspin').val('Ready');
                    switcher_phase = "ready";
                    //$('.outer-col').addClass('strobe');
                    shoot_confetti();
            
                    stopMusic();
            
                    // Trigger confetti when the result shows 123456
                    if (typeof confetti !== 'undefined') {
                        confetti({
                            particleCount: 100,
                            spread: 70,
                            origin: { y: 0.6 }
                        });
                    }
                }.bind(elem), duration * 1000);
    
            }
        });

        switcher_phase = "on choosing";
    }
    
}

function setResult() {
    let winner = getRandomWinner();
    for (let i = 0; i < cols.length; i++) {
        let col = cols[i];
        
        // Get the target number for this column
        let targetNumber = winner[i];

        console.log(targetNumber);
        
        
        // Generate random numbers for the first two positions
        let results = [
            targetNumber,
            getRandomIcon(),
            getRandomIcon(),
        ];

        let icons = col.querySelectorAll('.icon');
        // Replace the first and last three items
        for (let x = 0; x < 3; x++) {
            let item = '<img src="assets/doorprize_KF38/items/' + results[x] + '.png">';
            
            

            // icons[x].textContent = item;
            icons[x].innerHTML = item;
            icons[x].setAttribute('data-item', results[x]);
            icons[x].setAttribute('src', 'assets/doorprize_KF38/items/' + results[x] + '.png');
            
            // icons[(icons.length - 3) + x].textContent = item;
            icons[(icons.length - 3) + x].innerHTML = item;
            icons[(icons.length - 3) + x].setAttribute('data-item', results[x]);

            icons[x].setAttribute('src', 'assets/doorprize_KF38/items/' + results[x] + '.png');
            icons[(icons.length - 3) + x].setAttribute('src', 'assets/doorprize_KF38/items/' + results[x] + '.png');  
            
        }
    }
}

function getRandomWinner() {
    return WINNERS[Math.floor(Math.random() * WINNERS.length)];
}

function getRandomIcon() {
    return ICONS[Math.floor(Math.random() * ICONS.length)];
}

function randomDuration() {
    return Math.floor(Math.random() * 10) / 100;
}

function playMusic() {
    let track = 'assets/doorprize_KF38/sfx/prize_wheel_MP3.mp3';
    // Stop currently playing music
    if (audioPlayer) {
        audioPlayer.pause();
        audioPlayer = null;
    }

    // Create a new audio player
    audioPlayer = new Audio(track);
    //audioPlayer.volume = document.getElementById('volumeControl').value; // Set initial volume
    audioPlayer.loop = true; // Loop the music
    audioPlayer.play();
}

function playMusicFX(path) {
    let track = path;
    

    // Create a new audio player
    audioPlayer_fx = new Audio(track);
    //audioPlayer_fx.volume = document.getElementById('volumeControl').value; // Set initial volume
    //audioPlayer_fx.loop = true; // Loop the music
    audioPlayer_fx.play();
}

function stopMusic() {
    if (audioPlayer) {
        audioPlayer.pause();
        audioPlayer = null;
    }
}