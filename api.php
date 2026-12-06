<?php
require __DIR__.'/inc/config.php'; header('Content-Type: application/json');
$d=__DIR__.'/data/'; $a=$_GET['a']??'';
function rd($f){global $d;return is_file($d.$f)?(json_decode(file_get_contents($d.$f),true)?:[]):[];}
function out($x){echo json_encode($x);exit;}
if($a==='date'){$n=0;foreach(rd('bookings.json') as $b)if(($b['date']??'')===($_GET['d']??'')&&$b['status']!=='declined')$n++;out(['n'=>$n]);}
if($a==='gallery'){$c=strtoupper(trim($_GET['code']??''));$g=rd('galleries.json');if(isset($g[$c]))out(['ok'=>1,'club'=>$g[$c]['club'],'url'=>$g[$c]['url']]);sleep(1);out(['ok'=>0]);}
if($a==='book'&&$_SERVER['REQUEST_METHOD']==='POST'){
 if(!empty($_POST['website']))out(['ok'=>1,'ref'=>'EFM-000000']);
 $c=fn($k)=>trim(strip_tags($_POST[$k]??''));
 $r=['club','name','email','phone','date','kickoff','ground'];foreach($r as $k)if($c($k)==='')out(['ok'=>0,'err'=>'Please fill in all required fields.']);
 if(!filter_var($c('email'),FILTER_VALIDATE_EMAIL))out(['ok'=>0,'err'=>'Please enter a valid email address.']);
 $sv=array_map(fn($x)=>strip_tags($x),(array)($_POST['services']??[]));if(!$sv)out(['ok'=>0,'err'=>'Please choose at least one service.']);
 $b=['ref'=>'EFM-'.strtoupper(substr(md5(uniqid('',true)),0,6)),'at'=>date('c'),'status'=>'new','services'=>$sv];
 foreach(array_merge($r,['league','ig','notes']) as $k)$b[$k]=$c($k);
 $fp=fopen($d.'bookings.json','c+');flock($fp,LOCK_EX);$all=json_decode(stream_get_contents($fp),true)?:[];$all[]=$b;ftruncate($fp,0);rewind($fp);fwrite($fp,json_encode($all,JSON_PRETTY_PRINT));flock($fp,LOCK_UN);fclose($fp);
 $h="From: Elite Futbol Media <".OWNER_EMAIL.">\r\nReply-To: ".preg_replace('/[\r\n]/','',$b['email']);
 @mail(OWNER_EMAIL,'New enquiry '.$b['ref'].': '.$b['club'],print_r($b,true),$h);
 @mail($b['email'],'We got your enquiry ('.$b['ref'].')',"Hi {$b['name']},\n\nThanks for your enquiry for {$b['club']} on {$b['date']}. We’ll confirm availability shortly. An enquiry is not a confirmed booking.\n\nElite Futbol Media",$h);
 out(['ok'=>1,'ref'=>$b['ref']]);}
out(['ok'=>0]);
