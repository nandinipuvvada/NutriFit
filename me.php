<?php
require __DIR__ . '/db.php'; $uid=require_login();
$q=$pdo->prepare('SELECT u.full_name AS name,u.email,p.age,p.height_cm AS height,p.weight_kg AS weight,p.diet_preference AS diet,p.fitness_goal AS goal,p.activity_level AS activity FROM users u JOIN user_profiles p ON p.user_id=u.id WHERE u.id=?');
$q->execute([$uid]); $user=$q->fetch(); if(!$user)respond(['success'=>false,'message'=>'Account not found.'],404);
respond(['success'=>true,'user'=>$user]);
