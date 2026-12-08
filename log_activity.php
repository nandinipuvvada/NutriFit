<?php
require __DIR__ . '/db.php'; $uid=require_login(); if($_SERVER['REQUEST_METHOD']!=='POST')respond(['success'=>false,'message'=>'POST method required.'],405);
$d=json_input();$name=trim($d['activity_name']??'');$minutes=(int)($d['duration_minutes']??0);$kcal=(int)($d['estimated_calories']??0);
if($name===''||$minutes<1||$minutes>600||$kcal<0||$kcal>3000)respond(['success'=>false,'message'=>'Invalid activity details.'],422);
$pdo->prepare('INSERT INTO activity_logs(user_id,activity_name,duration_minutes,estimated_calories,activity_date) VALUES(?,?,?,?,CURDATE())')->execute([$uid,$name,$minutes,$kcal]);respond(['success'=>true,'message'=>'Activity saved.']);
