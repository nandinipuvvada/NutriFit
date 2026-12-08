<?php
require __DIR__ . '/db.php';$uid=require_login();
$q=$pdo->prepare('SELECT COALESCE(SUM(amount_ml),0) FROM water_logs WHERE user_id=? AND log_date=CURDATE()');$q->execute([$uid]);$water=(int)$q->fetchColumn();
$q=$pdo->prepare('SELECT COALESCE(SUM(duration_minutes),0) AS minutes,COALESCE(SUM(estimated_calories),0) AS calories FROM activity_logs WHERE user_id=? AND activity_date=CURDATE()');$q->execute([$uid]);$a=$q->fetch();respond(['success'=>true,'water_ml'=>$water,'activity_minutes'=>(int)$a['minutes'],'estimated_calories'=>(int)$a['calories']]);
