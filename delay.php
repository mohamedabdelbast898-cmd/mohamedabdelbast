<?php

require_once "config.php";
require_once "functions.php";
require_once "delay.php";

foreach($accounts as $acc){

echo "Running ".$acc['name']."\n";

$html=fb_request("https://mbasic.facebook.com/home.php",$acc['cookie']);

preg_match_all('/href="(\/reactions\/picker.*?)"/',$html,$likes);

$count=0;

foreach($likes[1] as $like){

if($count >= $acc['limit']) break;

$url="https://mbasic.facebook.com".html_entity_decode($like);

$page=fb_request($url,$acc['cookie']);

preg_match('/href="(\/ufi\/reaction.*?)"/',$page,$react);

if(isset($react[1])){

$link="https://mbasic.facebook.com".html_entity_decode($react[1]);

fb_request($link,$acc['cookie']);

echo "Reacted\n";

}

human_delay();

$count++;

if($count % 10 == 0){
short_break();
}

if($count % 50 == 0){
long_break();
}

}

}
?>