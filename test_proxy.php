<?php
$ch = curl_init('http://127.0.0.1:8000/ai-chat/audio?text=hello');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$res = curl_exec($ch);
echo "Length: " . strlen($res) . "\n";
echo "Preview: " . substr($res, 0, 100);
