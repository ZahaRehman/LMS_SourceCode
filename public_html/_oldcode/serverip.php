<?php

function url_get_contents ($Url) {
if (!function_exists('curl_init')){
die('CURL is not installed!');
}
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $Url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$output = curl_exec($ch);
curl_close($ch);
return $output;
}


$res = url_get_contents("http://www.lawrencegoetz.com/programs/ipinfo/");
print_r($res);

exit;
// See http://www.whatismyip.com/automation for the exact URL
echo file_get_contents(
"http://www.lawrencegoetz.com/programs/ipinfo/");

echo "<br/><br/><br/><br/><br/>";


echo file_get_contents(
"http://www.lawrencegoetz.com/programs/ipinfo/");

?>
