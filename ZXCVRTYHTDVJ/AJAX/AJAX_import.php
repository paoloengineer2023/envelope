<?php
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);
session_start();
include("../../connexion.php");
if($_SESSION['sess_user_id']>0 && $_FILES["file"]["size"]>0)
{
        $file="";
		$is_correct=0;
		$file=fopen($_FILES["file"]["tmp_name"], "r");
		while (($getData=fgetcsv($file, 1000, ",")) !== FALSE)
		{
				if(count($getData)==4 && $getData[0]<>"" && $getData[3]<>"" && strpos($getData[0],"Customer Name")===false)
				{
					$q=$q1=$q2=$newest_month="";
					$building_id=$price_id=0;
					if($getData[1]<>"")
					{
						$q=$conn->query("select building_id from building where building='".addslashes($getData[1])."' order by building_id desc limit 1")->fetchAll(PDO::FETCH_ASSOC);
						if(is_array($q))
						{
							if(count($q)>0) $building_id=$q["0"]["building_id"];
							else 
							{
								$conn->query("INSERT into building(building,active) values('".addslashes($getData[1])."',1)");
								$q1=$conn->query("select building_id from building where building='".addslashes($getData[1])."' order by building_id desc limit 1")->fetchAll(PDO::FETCH_ASSOC);
								if(is_array($q1) && count($q1)>0) $building_id=$q1["0"]["building_id"];
							}
						}
					}
					
					$q=$q1="";
					$q=$conn->query("select price_id from price where price='".$getData[3]."' order by price_id desc limit 1")->fetchAll(PDO::FETCH_ASSOC);
					if(is_array($q))
					{
						if(count($q)>0) $price_id=$q["0"]["price_id"];
						else 
						{
							$conn->query("INSERT into price(price,active,is_default) values('".$getData[3]."',1,0)");
							$q1=$conn->query("select price_id from price where price='".$getData[3]."' order by price_id desc limit 1")->fetchAll(PDO::FETCH_ASSOC);
							if(is_array($q1) && count($q1)>0) $price_id=$q1["0"]["price_id"];
						}
					}
					
					if($price_id>0)
					{
						$q2=$conn->query("select client_id from client where full_name='".$getData[0]."' and building_id='$building_id' and floor='".$getData[2]."' and price_id='$price_id'")->fetchAll(PDO::FETCH_ASSOC);
						if(is_array($q2) && count($q2)==0) 
						{
							$q3=$newest_month="";
							$conn->query("INSERT into client(full_name,building_id,floor,price_id,active) values('".$getData[0]."','".$building_id."','".$getData[2]."','".$price_id."',1)");
							$q3=$conn->query("select client_id from client where full_name='".$getData[0]."' and building_id='$building_id' and floor='".$getData[2]."' order by client_id desc limit 0,1")->fetch(PDO::FETCH_ASSOC);
							$newest_month=$conn->query("select month from month where newest=1")->fetch(PDO::FETCH_ASSOC);
							if(is_array($q3) && count($q3)>0) 
							{
								$conn->query("INSERT into payment(client_id,month,price_id,paid) values('".$q3["client_id"]."','".$newest_month["month"]."','".$price_id."','0')");
							}
						}
						$is_correct=1;
					}
					else $is_correct=0;
				}//correct format
				else $is_correct=0;
        }
        fclose($file);
}  
else $is_correct=0;
echo $is_correct;
?>