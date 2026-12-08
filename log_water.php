<?php
require __DIR__ . '/db.php'; $uid=require_login(); if($_SERVER['REQUEST_METHOD']!=='POST')respond(['success'=>false,'message'=>'POST method required.'],405);
$d=json_input();$ml=(int)($d['amount_ml']??0);if($ml<1||$ml>2000)respond(['success'=>false,'message'=>'Water amount must be between 1 and 2000 ml.'],422);
$pdo->prepare('INSERT INTO water_logs(user_id,amount_ml,log_date) VALUES(?,?,CURDATE())')->execute([$uid,$ml]);
$q=$pdo->prepare('SELECT COALESCE(SUM(amount_ml),0) AS total_ml FROM water_logs WHERE user_id=? AND log_date=CURDATE()');$q->execute([$uid]);respond(['success'=>true,'total_ml'=>(int)$q->fetchColumn()]);
