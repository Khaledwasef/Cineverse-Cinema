<?php
$ch = curl_init('https://translate.google.com/translate_tts?ie=UTF-8&tl=ar&client=tw-ob&q=hello');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HEADER, true);
$res = curl_exec($ch);
echo substr($res, 0, 100);
