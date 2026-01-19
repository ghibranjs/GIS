<?php

$url="https://stamet-juanda.bmkg.go.id/radar/data/data.json";

$ch = curl_init($url);
 curl_setopt($ch, CURLOPT_HEADER, 0);
 curl_exec($ch);
 curl_close($ch);


?>