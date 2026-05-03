<?php
$ch = curl_init('https://api.nodemailer.com/user');
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode(['requestor' => 'AlphaProject', 'version' => '1.0']));
echo curl_exec($ch);
