<?php
require __DIR__ . '/db.php'; $uid=require_login();
if($_SERVER['REQUEST_METHOD']!=='POST')respond(['success'=>false,'message'=>'POST method required.'],405);
$d=json_input(); $name=trim($d['name']??''); $email=strtolower(trim($d['email']??''));
$age=(int)($d['age']??0); $height=(float)($d['height']??0); $weight=(float)($d['weight']??0);
$diet=trim($d['diet']??'Vegetarian'); $goal=trim($d['goal']??'General Fitness'); $activity=(float)($d['activity']??1.55);
if($name===''||!filter_var($email,FILTER_VALIDATE_EMAIL)||$age<15||$age>100||$height<100||$height>250||$weight<20||$weight>300||!in_array($diet,['Vegetarian','Non-Vegetarian','Vegan'],true)||!in_array($goal,['General Fitness','Build Strength','Improve Endurance','Improve Flexibility'],true)||!in_array($activity,[1.2,1.375,1.55,1.725],true))respond(['success'=>false,'message'=>'Please check your profile details.'],422);
try{$pdo->beginTransaction();$pdo->prepare('UPDATE users SET full_name=?,email=? WHERE id=?')->execute([$name,$email,$uid]);$pdo->prepare('UPDATE user_profiles SET age=?,height_cm=?,weight_kg=?,diet_preference=?,fitness_goal=?,activity_level=? WHERE user_id=?')->execute([$age,$height,$weight,$diet,$goal,$activity,$uid]);$pdo->commit();respond(['success'=>true,'message'=>'Profile saved successfully.']);}catch(PDOException $e){if($pdo->inTransaction())$pdo->rollBack();if($e->getCode()==='23000')respond(['success'=>false,'message'=>'That email address is already in use.'],409);respond(['success'=>false,'message'=>'Could not save profile.'],500);}
