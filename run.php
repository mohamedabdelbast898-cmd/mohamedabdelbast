<?php
function fb_request($url,$cookie,$post=null){

$headers=[
"Cookie: $cookie",
"User-Agent: Mozilla/5.0",
"Accept-Language: en-US,en;q=0.9"
];

$ch=curl_init();
curl_setopt($ch,CURLOPT_URL,$url);
curl_setopt($ch,CURLOPT_RETURNTRANSFER,true);
curl_setopt($ch,CURLOPT_HTTPHEADER,$headers);

if($post){
curl_setopt($ch,CURLOPT_POST,true);
curl_setopt($ch,CURLOPT_POSTFIELDS,$post);
}

$response=curl_exec($ch);
curl_close($ch);

return $response;
}
?>