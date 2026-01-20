<?php
session_start();
if($_SESSION['sess_user_id']>0)
{ 
    include('../../connexion.php');
	if($_POST["t"]=="1")
	{
				if($_POST["f1"]<>"" && $_POST["f2"]<>"" && $_POST["f3"]<>"" && $_POST["f4"]<>"")
				{
					$ex=$exists="";
					$ex=$conn->prepare("SELECT full_name from ceasar where username=:user");
					$ex->execute(['user'=>$_POST["f2"]]);
					$exists=$ex->fetchAll(PDO::FETCH_ASSOC);
					if(count($exists)>=1) echo "This username already exists and belongs to [".$exists["0"]["full_name"]."]. Please choose a different one.";
					else
					{
						$q="";
						$q=$conn->prepare("INSERT INTO ceasar(full_name,username,password,active,failed_attempts,user_type) values(:f1,:f2,:f3,:f4,:f5,:f6)");
						$q->execute(['f1'=>$_POST["f1"],'f2'=>$_POST["f2"],'f3'=>password_hash($_POST["f3"], PASSWORD_DEFAULT),'f4'=>1,'f5'=>0,'f6'=>$_POST["f4"]]);
						echo 1;
					}
				}
				else echo "Please fill all required fields.";
	}//user
	elseif($_POST["t"]=="2")
	{
				if($_POST["f1"]<>"" && $_POST["f4"]<>"" && $_POST["f5"]<>"")
				{
					$ex=$exists="";
					$ex=$conn->prepare("SELECT client_id from client where full_name=:f1 and building_id=:f2");
					$ex->execute(['f1'=>$_POST["f1"],'f2'=>$_POST["f2"]]);
					$exists=$ex->fetchAll(PDO::FETCH_ASSOC);
					if(count($exists)>=1) echo "This client alreadexists. Please choose a different name.";
					else
					{
						$q="";
						$q=$conn->prepare("INSERT INTO client(full_name,building_id,floor,price_id,active) values(:f1,:f2,:f3,:f4,:f5)");
						$q->execute(['f1'=>$_POST["f1"],'f2'=>$_POST["f2"],'f3'=>$_POST["f3"],'f4'=>$_POST["f4"],'f5'=>$_POST["f5"]]);
						echo 1;
					}	
				}
				else echo "Please fill all required fields.";
	}//clients
	elseif($_POST["t"]=="3")
	{
				if($_POST["f1"]<>"")
				{
					$ex=$exists="";
					$ex=$conn->prepare("SELECT building from building where building=:f1");
					$ex->execute(['f1'=>$_POST["f1"]]);
					$exists=$ex->fetchAll(PDO::FETCH_ASSOC);
					if(count($exists)>=1) echo "This building already exists. Please choose a different name.";
					else
					{
						$q="";
						$q=$conn->prepare("INSERT INTO building(building,active) values(:f1,1)");
						$q->execute(['f1'=>$_POST["f1"]]);
						echo 1;
					}
				}
				else echo "Please fill all required fields.";
	}//buildings
	elseif($_POST["t"]=="4")
	{
				if($_POST["f1"]<>"" && $_POST["f2"]<>"" && $_POST["f3"]<>"")
				{
					$ex=$exists="";
					$ex=$conn->prepare("SELECT price from price where price=:f1");
					$ex->execute(['f1'=>$_POST["f1"]]);
					$exists=$ex->fetchAll(PDO::FETCH_ASSOC);
					if(count($exists)>=1) echo "This price already exists. Please choose a different price.";
					else
					{
						$q="";
						if($_POST["f3"]==1) $conn->query("update price set is_default=0 where is_default=1");
						$q=$conn->prepare("INSERT INTO price(price,active,is_default) values(:f1,:f2,:f3)");
						$q->execute(['f1'=>$_POST["f1"],'f2'=>$_POST["f2"],'f3'=>$_POST["f3"]]);
						echo 1;
					}
				}
				else echo "Please fill all required fields.";
	}//prices
	elseif($_POST["t"]=="5")
	{
				if($_POST["f1"]<>"")
				{
					$ex=$exists="";
					$ex=$conn->prepare("SELECT brand from brand where brand=:f1");
					$ex->execute(['f1'=>$_POST["f1"]]);
					$exists=$ex->fetchAll(PDO::FETCH_ASSOC);
					if(count($exists)>=1) echo "This brand already exists. Please choose a different brand name.";
					else
					{
						$q="";
						$q=$conn->prepare("INSERT INTO brand(brand,active) values(:f1,1)");
						$q->execute(['f1'=>$_POST["f1"]]);
						echo 1;
					}
				}
				else echo "Please fill all required fields.";
	}//brands
	elseif($_POST["t"]=="6")
	{
				if($_POST["f1"]>0)
				{
					$ex=$exists="";
					$ex=$conn->prepare("SELECT year from year where year=:f1");
					$ex->execute(['f1'=>$_POST["f1"]]);
					$exists=$ex->fetchAll(PDO::FETCH_ASSOC);
					if(count($exists)>=1) echo "This year already exists. Please choose a different year.";
					else
					{
						$q="";
						$q=$conn->prepare("INSERT INTO year(year,active) values(:f1,1)");
						$q->execute(['f1'=>$_POST["f1"]]);
						$year_id=$conn->lastInsertId();
						if($year_id>0)
						{
							$conn->query("update month set newest=0");
							$s2=$conn->query("SELECT price_id FROM price where active=1 and is_default=1 order by price_id desc limit 0,1")->fetchAll(PDO::FETCH_ASSOC);
							if(is_array($s2) && count($s2)>0) $default_price=$s2["0"]["price_id"];
							foreach($_POST as $ind=>$val)
							{
											$month=$qn=$cl=$R="";
											if(strpos($ind,"m")!==false)
											{
																 $month=$val."_".$year_id;
																 $qn=$conn->query("select * from month where month='".$month."' and year_id='".$year_id."' and expired=0")->fetchAll(PDO::FETCH_ASSOC);
																 if(count($qn)==0)
																 {
																		$conn->query("insert into month(month,mnt,year_id,expired) values('".$month."','".$val."','".$year_id."','0')");
																		$conn->query("update month set newest=1 where month='".$month."' and year_id='".$year_id."' and expired=0");
																 }
																 $cl=$conn->query("select client_id from client")->fetchAll(PDO::FETCH_ASSOC);
																 if(is_array($cl) && count($cl)>0)
																 {
																							foreach($cl as $R)
																							{		
																											$last_price=$s1=$s2="";
																											$s1=$conn->query("SELECT price_id FROM payment,month where payment.month=month.month and payment.client_id=".$R["client_id"]." and month.newest=0 order by year_id desc, mnt desc limit 0,1")->fetchAll(PDO::FETCH_ASSOC);
																											if(is_array($s1))
																											{
																												if(count($s1)>0)
																												{
																													$last_price=$s1["0"]["price_id"];
																													$conn->query("insert into payment(client_id,month,price_id,paid) values('".$R["client_id"]."','".$month."','".$last_price."','0')");
																												}
																												else
																												{
																													if($default_price>0) $conn->query("insert into payment(client_id,month,price_id,paid) values('".$R["client_id"]."','".$month."','".$default_price."','0')");
																												}
																											}		
																							}
																	}
											}
							}
						}
						echo 1;
					}
				}
				else echo "Please fill all required fields.";
	}//years
	elseif($_POST["t"]=="7")
	{
				if($_POST["f1"]<>"" && $_POST["f2"]<>"" && $_POST["f3"]<>"")
				{
					$ex=$exists="";
					$ex=$conn->prepare("SELECT product_discount_id from product_discount where product_id=:f1 AND expiry_date<:f2");
					$ex->execute(['f1'=>$_POST["f1"],'f2'=>$_POST["f2"]]);
					$exists=$ex->fetchAll(PDO::FETCH_ASSOC);
					if(count($exists)>=1) echo "An active discount already exists for this product. Please choose a different product, or update the existing record.";
					else
					{
						if(is_array($_POST["f3"]) && count($_POST["f3"])>0)
						{
							foreach($_POST["f3"] as $ind=>$val)
							{
								$q="";
								$q=$conn->prepare("INSERT INTO product_discount(product_id,discount,creation_date,expiry_date,active) values(:pid,:f1,:creation_date,:f2,1)");
								$q->execute(['pid'=>$val,'f1'=>$_POST["f1"],'creation_date'=>date("Y-m-d G:i:s"),'f2'=>$_POST["f2"]]);
							}
						}
						echo 1;
					}
				}
				else echo "Please fill all required fields.";
	}//discounts
}//access ok
?>