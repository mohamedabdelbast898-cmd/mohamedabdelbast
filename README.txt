<?php

function human_delay(){

$hour=date("H");

if($hour>=1 && $hour<=6){
$delay=rand(120,300);
}elseif($hour>=7 && $hour<=12){
$delay=rand(40,120);
}elseif($hour>=13 && $hour<=18){
$delay=rand(30,90);
}else{
$delay=rand(60,150);
}

echo "Delay: ".$delay." sec\n";
sleep($delay);

}

function short_break(){

$time=rand(300,600);
echo "Short break ".$time." sec\n";
sleep($time);

}

function long_break(){

$time=rand(900,1800);
echo "Long break ".$time." sec\n";
sleep($time);

}

?>