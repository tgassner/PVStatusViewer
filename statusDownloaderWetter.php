<?php

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, max-age=0');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, OPTIONS');

$urlStatusWetter = "http://172.31.93.51/rpc/Shelly.GetStatus";

$jsonStringStatusWetter = file_get_contents($urlStatusWetter);

$jsonStatusWetter = json_decode($jsonStringStatusWetter);

$regen = $jsonStatusWetter->{'input:0'}->state;
$wind  = $jsonStatusWetter->{'input:1'}->state;

$ret = array();
$ret["regen"] = $regen;
$ret["wind"] = $wind;

$jsonReturn = json_encode($ret);

echo($jsonReturn);
?>