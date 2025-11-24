<html>
<head>
<title>Apparatus Challenge</title>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<meta name="apple-mobile-web-app-capable" content="yes" />
<link rel="apple-touch-icon" href="apple-touch-icon_512.png"/>
<link rel="stylesheet" href="//ajax.googleapis.com/ajax/libs/jqueryui/1.12.0/themes/smoothness/jquery-ui.css" />

</head>

<style>
body {
  background-color: #444488;
  font-family: "ArialRoundedMTBold", "Arial Rounded MT Bold", "Arial Rounded MT", sans-serif;
  font-weight: bold;
}

#divRefresh {
  background:url('img/refresh.png');
  width:40px;
  height:40px;
  position:absolute;
  top:10px;
  left:10px;
  cursor: pointer;
}

#divSound {
  background:url('img/sound_mute.png');
  width:40px;
  height:40px;
  position:absolute;
  top:55px;
  left:10px;
  cursor: pointer;
}


#divStat {
  background:url('img/stat.png');
  width:40px;
  height:40px;
  position:absolute;
  top:105px;
  left:10px;
  cursor: pointer;
}

#divTitle {
  background:url('img/title.png');
  width:800px;
  height:400px;
  position:relative;
  margin-left:auto;
  margin-right:auto;
  border:20px;
  border-radius:20px;
}

#divStart {
  position:relative;
  top:280px;
  left:240px;
  font-size:48px;
  color:#AA00FF;
  cursor: pointer;
  -webkit-animation: aniStart 1s infinite ease;
  animation: aniStart 1s infinite ease;
}

#divCredit {
  position:relative;
  width:200px;
  left:0px;
  right:0px;
  margin-left:auto;
  margin-right:auto;
  font-size:10px;
  text-align:center;
}

#divGamescreen {
  display:none;
  background:url('img/stars.gif');
  width:800px;
  height:300px;
  position:absolute;
  top:20px;
  left:0px;
  right:0px;
  margin-left:auto;
  margin-right:auto;
  border:20px;
  border-radius:20px;
  overflow:hidden;
}

#inputText {
  position:absolute;
  width:400px;
  height:45px;
  left:140px;
  top:250px;
  border:5px solid;
  border-color:#9999EE;
  border-radius:5px;
  font-size: 32px;
}

#divSpaceship {
  background:url('img/spaceship.png');
  position:absolute;
  width:144px;
  height:72px;
  left:820px;
  top:100px;
  -webkit-animation: aniSpaceship 1s infinite linear;
  animation: aniSpaceship 1s infinite linear;
}

#divLvParam {
  position:absolute;
  left:20px;
  top:255px;
  font-family: "ArialRoundedMTBold", "Arial Rounded MT Bold", sans-serif;
  font-size: 28px;
  color: white;
}

#divHeart {
  position:absolute;
  left:550px;
  top:255px;
  width:120px;
  height:40px;
  background:url('img/hearts.png');
}

#divScore {
  position:absolute;
  width:130px;
  left:640px;
  top:255px;
  font-family: "ArialRoundedMTBold", "Arial Rounded MT Bold", sans-serif;
  font-size: 28px;
  color: white;
  text-align:right;
}

#divAnsPanel {
  display:none;
  width:800px;
  position:absolute;
  text-align:center;
  top:340px;
  left:0px;
  right:0px;
  margin-left:auto;
  margin-right:auto;
  overflow:hidden;
}

.divAns {
  width:182px;
  display:inline-block;
  text-align:center;
  line-height:150%;
  font-size: 19px;
  color:#228822;
  background-color:#DDFFDD;
  margin:2px;
  border:5px solid;
  border-color:#88DD88;
  border-radius:5px;
  cursor: pointer;
}


<?php
  $anival = array (2.0,2.4,2.2,2.8,2.6);
  for ($i=0;$i<5;$i++) {
    echo  "#divStone".$i." {\n";
    echo  "  left:-160px;\n";
    echo  "  top:0px;\n";
    echo  "  -webkit-animation: aniStone ".$anival[$i]."s infinite linear;";
    echo  "  animation: aniStone ".$anival[$i]."s infinite linear;";
?>
  background:url('img/stone.png');
  position:absolute;
  display:block;
  width:160px;
  height:160px;
  text-align:center;

}
<?php
  }
?>

@-webkit-keyframes aniStart {
    0%   {color:#AA00FF;}
    50%  {color:#FFFFFF;}
    100% {color:#AA00FF;}
}
@keyframes aniStart {
    0%   {color:#AA00FF;}
    50%  {color:#FFFFFF;}
    100% {color:#AA00FF;}
}

@-webkit-keyframes aniSpaceship {
    0%   {top:80px;}
    25%  {top:90px;}
    50%  {top:80px;}
    75%  {top:70px;}
    100% {top:80px;}
}
@keyframes aniSpaceship {
    0%   {top:80px;}
    25%  {top:90px;}
    50%  {top:80px;}
    75%  {top:70px;}
    100% {top:80px;}
}
@-webkit-keyframes aniStone {
    0%   {-ms-transform: rotate(0deg); -webkit-transform: rotate(0deg); transform: rotate(0deg);}
    25%  {-ms-transform: rotate(5deg); -webkit-transform: rotate(5deg); transform: rotate(5deg);}
    50%  {-ms-transform: rotate(0deg); -webkit-transform: rotate(0deg); transform: rotate(0deg);}
    75%  {-ms-transform: rotate(-5deg); -webkit-transform: rotate(-5deg); transform: rotate(-5deg);}
    100% {-ms-transform: rotate(0deg); -webkit-transform: rotate(0deg); transform: rotate(0deg);}
}
@keyframes aniStone {
    0%   {-ms-transform: rotate(0deg); -webkit-transform: rotate(0deg); transform: rotate(0deg);}
    25%  {-ms-transform: rotate(5deg); -webkit-transform: rotate(5deg); transform: rotate(5deg);}
    50%  {-ms-transform: rotate(0deg); -webkit-transform: rotate(0deg); transform: rotate(0deg);}
    75%  {-ms-transform: rotate(-5deg); -webkit-transform: rotate(-5deg); transform: rotate(-5deg);}
    100% {-ms-transform: rotate(0deg); -webkit-transform: rotate(0deg); transform: rotate(0deg);}
}
</style>



<div id="divTitle">
<div id="divStart" onclick="click_start()">Click to start!</div>
</div>
<div id="divCredit"><br>Harry Lau, Sep 2014</div>

<div id="divGamescreen">
<div id="divSpaceship"></div>
<div id="divStone0"><img id="imgStone0" src="pic/01.jpg" style="position:relative;top:45px;height:90px"></div>
<div id="divStone1"><img id="imgStone1" src="pic/02.jpg" style="position:relative;top:45px;height:90px"></div>
<div id="divStone2"><img id="imgStone2" src="pic/03.jpg" style="position:relative;top:45px;height:90px"></div>
<div id="divStone3"><img id="imgStone3" src="pic/04.jpg" style="position:relative;top:45px;height:90px"></div>
<div id="divStone4"><img id="imgStone4" src="pic/05.jpg" style="position:relative;top:45px;height:90px"></div>
<div id="divHeart">&nbsp;</div>
<div id="divScore">0</div>
<div id="divLvParam">hi</div>
<input id="inputText" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false">
</div>

<audio id="ctlBgSound" loop="loop">
  <source id="ctlBgSoundSrc" src="sound/title.mp3" type="audio/mpeg">
</audio>
<audio id="ctlSound">
  <source id="ctlSoundSrc" src="sound/break.mp3" type="audio/mpeg">
</audio>

<div id="divRefresh" onclick="location.reload();"></div>
<div id="divSound">&nbsp;</div>
<div id="divStat" onclick="showStat();"></div>

<div id="divShowStat" style="display:none;width:400px;margin:10px;cursor:default">
<!-- <input type="radio" name="cls" value="Open" onclick="showStat()" checked>Open &nbsp; -->
<input type="radio" name="cls" value="1F" onclick="showStat('1F')">1F &nbsp; 
<input type="radio" name="cls" value="1G" onclick="showStat('1G')">1G &nbsp; 
<input type="radio" name="cls" value="1H" onclick="showStat('1H')">1H &nbsp; 
<input type="radio" name="cls" value="1J" onclick="showStat('1J')">1J &nbsp; 
<input type="radio" name="cls" value="1L" onclick="showStat('1L')">1L &nbsp; 
<input type="radio" name="cls" value="1P" onclick="showStat('1P')">1P &nbsp; 
<br><br>
<div id="divStatData"></div>
<br>
<input type=button value="OK!" onclick="$.unblockUI()">
</div>

<div id="divAnsPanel">
<div class="divAns">beaker</div>
<div class="divAns">boiling tube</div>
<div class="divAns">Bunsen burner</div>
<div class="divAns">clamp</div>
<div class="divAns">conical flask</div>
<div class="divAns">dropping bottle</div>
<div class="divAns">dropper</div>
<div class="divAns">evaporating dish</div>
<div class="divAns">glass rod</div>
<div class="divAns">insulating mat</div>
<div class="divAns">measuring cylinder</div>
<div class="divAns">reagent bottle</div>
<div class="divAns">spatula</div>
<div class="divAns">stand</div>
<div class="divAns">stopper</div>
<div class="divAns">test tube</div>
<div class="divAns">test tube brush</div>
<div class="divAns">test tube holder</div>
<div class="divAns">test tube rack</div>
<div class="divAns">tongs</div>
<div class="divAns">tripod</div>
<div class="divAns">wire gauze</div>
<div class="divAns">watch glass</div>
</div>


<div id="divLogin" title="Game Over!" style='display:none; font-family: "ArialRoundedMTBold", "Arial Rounded MT Bold", sans-serif;'>
<!--
  Please Enter Your Name<br>
  <div style="text-align:center"><input id="playername"></div>
  <br>
  [OR] SPKC Student ID<br>
  <div style="text-align:center"><input id="playersid"></div>
--->
  Please Enter Your SPKC Student ID (if any)<br>
  <div style="text-align:center"><input id="playersid" placeholder="S19#####"></div>
</div>


<script src="//ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
<script src="//ajax.googleapis.com/ajax/libs/jqueryui/1.12.0/jquery-ui.min.js"></script><script src="jquery.blockUI.js"></script>

<script>
var item = [];          // item list (piclist)
var maxItemActive = 5;  // max number of stone
var nowItem       = 0;  // the index of the stone now
var itemActive    = []; // note the stone is carrying which item
var score         = 0;  // score
var life          = 3;  // life
var mute          = true;
var t1,v2;              // timer object

// load level parameters for initialization
var timer = 0.0;
var lastLvTime = 0.0;
var lastItemTime = 0.0;
var eachLvTime = 15.0;  // in sec
var nowLv = 1;
var maxLv = 20;
var maxt  = 12.0;  // time for stone to travel to the end at Lv 1
var mint  = 3.6;  // time for stone to travel to the end at max Lv
var k     = Math.log(mint/maxt)/(maxLv-1);  // decay constant
var maxp  = 240;  // separation (in px) between stones at Lv 1
var minp  = 160;  // separation (in px) between stones at max Lv
var ggpx  = 520;  // game over when stone reaches this px
var lvt = [];    // time for stone to travel to the end
var lvp = [];    // separation (in px) between stones
var lvint = [];  // time interval for every new stone
for (var i=1;i<=maxLv;i++) {
  lvt[i] = maxt*Math.exp(k*(i-1));
  lvp[i] = maxp-(maxp-minp)/(maxLv-1)*(i-1);
  lvint[i] = lvp[i]/ggpx*lvt[i];
}

// Ensure the support for vibration
navigator.vibrate = navigator.vibrate || navigator.webkitVibrate || navigator.mozVibrate || navigator.msVibrate;


// load piclist for initialization
$.ajax({
  url: 'piclist.txt',
  cache: false,
  dataType: 'json',
  success: load_pic_post,
  async: true
});

function load_pic_post(data) {
  item = data.item;
}


function click_start() {
  // Handling Title and Game Screen
  //$('#divLogin')
  $('#divCredit').css("display","none");
  $('#divTitle').animate({opacity:0.6,top:"+=200"},500,function(){
    $('#divTitle').animate({opacity:0.0,top:"-=600"},500,function(){
      $('#divGamescreen').fadeIn();
      $('#divSpaceship').animate({left:"640"},1000,function(){});
      t2 = setInterval(function(){
        $('#divGamescreen').css('background-position', parseInt($('#divGamescreen').css('background-position-x'))+1);
      }, 50);
      $('#divAnsPanel').fadeIn();
      audioPlay('#ctlBgSound',"game2");
    });
  });
  t1 = setInterval("main_timer()",50);
}

function main_timer() {
  $('#divLvParam').text("Level "+nowLv);
  if (timer-lastLvTime>=eachLvTime) {
    if (nowLv<maxLv) nowLv++;
    lastLvTime = timer;
  }
  if ((timer==0.0) || (timer-lastItemTime>=lvint[nowLv])) {
    lastItemTime = timer;
    var ran = Math.ceil(Math.random()*(item.length-1));  // -1 for index start at 1
    itemActive[nowItem] = ran;
    $('#imgStone'+nowItem).attr("src",'pic/'+(itemActive[nowItem]<10?'0'+itemActive[nowItem]:itemActive[nowItem])+'.jpg');
    $('#divStone'+nowItem).css("display","block");
    $('#divStone'+nowItem).css("left","-160");
    $('#divStone'+nowItem).css("top",Math.ceil(Math.random()*120));
    // deal with animation and what if the stone hit the spaceship
    $('#divStone'+nowItem).animate({left:ggpx},{
      duration:lvt[nowLv]*1000,easing:"linear",complete:(function(z){
        return function() {
//          navigator.vibrate(300);
          audioPlay('#ctlSound',"damage");
          $('#divStone'+z).css("display","none");
          life--;
          $('#divHeart').css("width",(40*life));
        }
      })(nowItem)
    });
    nowItem++;
    if (nowItem>=maxItemActive) nowItem = 0;
  }
  
  if (life<=0) {
    game_over();
  }
  timer += 0.05;
}


function game_over() {
  clearInterval(t1);
  clearInterval(t2);
//  alert('game over!');
//  $.blockUI({ message: '<br>Game Over!<br><input type=button value="OK" onclick="$.unblockUI()"><br><br>' }); 
  playerLog();
  $('#divSpaceship').fadeOut();
  for (var i=0;i<maxItemActive;i++) {
    $('#divStone'+i).stop();
  }
  $('#ctlBgSound')[0].pause();
  audioPlay('#ctlSound',"gameover");
}


function playerLog() {
  $("#divLogin").dialog({
    modal: true,
    draggable: false,
    resizable: false,
    show: 'blind',
    hide: 'blind',
    width: 400,
    buttons: {
      "OK!": function() {
        // log marks by student id entered
        if ($.trim($('#playersid').val())!="") {
          // check student id
          $.get('index_ajax.php?playersid='+$('#playersid').val()+'&func=sidcheck', function(data){
            if (data==1) alert('Invalid Student ID');
            if (data==2) alert('Student ID not found');
            // put into database
            if (data==0) {
              $.get('index_ajax.php?playersid='+$('#playersid').val()+'&score='+score+'&func=addscore');
              $("#divLogin").dialog("close");
            }
          });
        }
        // log marks by name entered
        else if ($.trim($('#playername').val())!="") {
          $.get('index_ajax.php?playername='+$.trim($('#playername').val())+'&score='+score+'&func=addscore');
          $("#divLogin").dialog("close");
        }
        else {
          $("#divLogin").dialog("close");
        }
      }
    }
  });
}


function audioPlay(obj,name) {
  $(obj+'Src').attr("src","sound/"+name+".mp3");
  $(obj)[0].load();
  // after reload, need to set the mute status again
  if (mute) $(obj)[0].muted=true;
  if (!mute) $(obj)[0].muted=false;
  // $(obj)[0].play();
  $(obj)[0].oncanplaythrough = $(obj)[0].play();
}

function showStat(cls) {
  if ($.trim(cls)=="") cls = "Open";
  $('#divStatData').load('index_ajax.php?statclass='+cls+'&func=showstat');
  if ($('#divShowStat').css("display")=="none") $.blockUI({ message: $('#divShowStat') });
}

</script>



<script>

// Input method 1: by keyboard
// must be put after "inputText" for some unknown reason...
$('#inputText').keypress(function(e){
 	var keycode = (e.keyCode ? e.keyCode : e.which);
	if (keycode == '13') {
    if (life>0) checkAns($('#inputText').val());
  }
});

// Input method 2: by buttons
$('.divAns').click(function(e) { 
  if (life>0) checkAns($(e.delegateTarget).text());
});


function checkAns(ans) {
    var corr = false;
    ans = ans_filter(ans);
    for (var i=0;i<maxItemActive;i++) {
      var j = itemActive[i];
      if (item[j]==ans) {
        score += Math.round((1000-parseInt($('#divStone'+i).css("left")))/10);
        $('#divStone'+i).stop();
        $('#divStone'+i).fadeOut();
        corr = true;
        itemActive[i]="";
      }
    }
    if (!corr) score -= 50;
    if (score<0) score = 0;
    $('#inputText').val("");
    $('#divScore').text(score);
    
    if (corr) audioPlay('#ctlSound',"break");
    else audioPlay('#ctlSound',"wrong");
}


// a specified function for apparatus
function ans_filter(a) {
  a = a.replace("  "," ");
  a = a.trim();
  if (a!="Bunsen burner")  a = a.toLowerCase(); 
  if (a=="heat-proof mat") a = "insulating mat";
  if (a=="heat proof mat") a = "insulating mat";
  if (a=="boiling tube")   a = "test tube";
  return a;
}

// function for playing sound
$('#divSound').click(function() {
  if (mute == false) {
      $('#ctlBgSound')[0].pause();
      $('#ctlBgSound')[0].muted = true;
      $('#ctlSound')[0].muted = true;
      $('#divSound').css("background","url('img/sound_mute.png')");
      mute = true;
  } else {
      $('#ctlBgSound')[0].play();
      $('#ctlBgSound')[0].muted = false;
      $('#ctlSound')[0].muted = false;
      $('#divSound').css("background","url('img/sound_on.png')");
      mute = false;
  }

});

</script>



</html>