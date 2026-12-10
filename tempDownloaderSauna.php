<?php

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, max-age=0');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, OPTIONS');

$urlTempSaunaStromkasten = "http://172.31.93.62/rpc/Temperature.GetStatus?id=100";
$urlTempSaunaDecke = "http://172.31.93.62/rpc/Temperature.GetStatus?id=101";
$urlTempSaunaAbluft = "http://172.31.93.62/rpc/Temperature.GetStatus?id=102";
$urlTempSaunaZuluft = "http://172.31.93.62/rpc/Temperature.GetStatus?id=103";
$urlTempSaunaLueftungAn = "http://172.31.93.62/rpc/Input.GetStatus?id=100";

$jsonStringTempStromkasten = file_get_contents($urlTempSaunaStromkasten);
$jsonStringTempDecke = file_get_contents($urlTempSaunaDecke);
$jsonStringTempAbluft = file_get_contents($urlTempSaunaAbluft);
$jsonStringTempZuluft = file_get_contents($urlTempSaunaZuluft);
$jsonStringLueftungAn = file_get_contents($urlTempSaunaLueftungAn);


$jsonTempStromkasten = json_decode($jsonStringTempStromkasten);
$jsonTempDecke = json_decode($jsonStringTempDecke);
$jsonTempAbluft = json_decode($jsonStringTempAbluft);
$jsonTempZuluft = json_decode($jsonStringTempZuluft);
$jsonLueftungAn = json_decode($jsonStringLueftungAn);


$ret = array();
$ret["tmpStromkasten"] = $jsonTempStromkasten->tC;
$ret["tmpDecke"] = $jsonTempDecke->tC;
$ret["tmpAbluft"] = $jsonTempAbluft->tC;
$ret["tmpZuluft"] = $jsonTempZuluft->tC;
$ret["lueftungAn"] = $jsonLueftungAn->state;

$jsonReturn = json_encode($ret);

echo($jsonReturn);
?>
