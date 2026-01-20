<?php
session_start();
if($_SESSION['sess_user_id']>0)
{ 
   include('../../connexion.php');
   $arr_allowed_tables=array("ceasar","year","building","price","client");
   if(is_array($_POST) && count($_POST)>0)
   {
	    $i=1;
		$query=$table_name=$table_id=$arr_mapping="";
	    switch($_POST["t"])
		{
			case "1":
			{
				$table_name="ceasar";
				$table_id="ceasar_id";
				$arr_mapping=array("f1"=>"full_name","f2"=>"username","f3"=>"password","f4"=>"active","f5"=>"user_type");
				break;
			}
			case "2":
			{
				$table_name="client";
				$table_id="client_id";
				$arr_mapping=array("f1"=>"full_name","f2"=>"building_id","f3"=>"floor","f4"=>"price_id","f5"=>"active");
				break;
			}
			case "3":
			{
				$table_name="building";
				$table_id="building_id";
				$arr_mapping=array("f1"=>"building","f2"=>"active");
				break;
			}
			case "4":
			{
				$table_name="price";
				$table_id="price_id";
				$arr_mapping=array("f1"=>"price","f2"=>"active","f3"=>"is_default");
				break;
			}
			case "5":
			{
				$table_name="brand";
				$table_id="brand_id";
				$arr_mapping=array("brand-f1"=>"brand","brand-f2"=>"active");
				break;
			}
			case "6":
			{
				$table_name="year";
				$table_id="year_id";
				$arr_mapping=array("f1"=>"year","f2"=>"active");
				break;
			}
			case "7":
			{
				$table_name="product_discount";
				$table_id="product_discount_id";
				$arr_mapping=array("f1"=>"product_id","f2"=>"discount","f3"=>"old_price","f4"=>"new_price","f5"=>"expiry_date","f6"=>"active");
				break;
			}
			case "8":
			{
				$table_name="client_order";
				$table_id="client_order_id";
				$arr_mapping=array("f1"=>"status","f2"=>"tracking_number");
				break;
			}
		}
		if(in_array($table_name,$arr_allowed_tables))
		{
			$query="update ".$table_name." set ";
			foreach($_POST as $ind=>$val)
			{
				if(strpos($ind,"m")!==false)
				{
					if($table_name=="year")
					{
								$month=$qn=$cl=$R="";
								$conn->query("update month set newest=0");
								
								$month=$val."_".$_POST["abc"];
								$qn=$conn->query("select * from month where month='".$month."' and year_id='".$_POST["abc"]."' and expired=0")->fetchAll(PDO::FETCH_ASSOC);
								if(count($qn)==0)
								{
									$conn->query("insert into month(month,mnt,year_id,expired) values('".$month."','".$val."','".$_POST["abc"]."','0')");
									$conn->query("update month set newest=1 where month='".$month."' and year_id='".$_POST["abc"]."' and expired=0");
									
									$cl=$conn->query("select client_id,price_id from client")->fetchAll(PDO::FETCH_ASSOC);
									if(is_array($cl) && count($cl)>0)
									{
										foreach($cl as $R)
										{		
											$conn->query("insert into payment(client_id,month,price_id,paid) values('".$R["client_id"]."','".$month."','".$R["price_id"]."','0')");
										}
									}
								}
								else echo "This month already exists.";
					}//year
				}//months
				else
				{
					if($ind<>"t" && $ind<>"abc" && $ind<>"nb" && $ind<>"picn" && $ind<>"file" && $ind<>"main")
					{
						if($table_name=="ceasar")
						{
							$query.="failed_attempts=0,";
							if($ind=="f3") 
							{
								if($val<>"") $query.=$arr_mapping[$ind]."='".password_hash($val, PASSWORD_DEFAULT)."',";
							}
							else $query.=$arr_mapping[$ind]."='".addslashes($val)."',";
						}
						else $query.=$arr_mapping[$ind]."='".addslashes($val)."',";
						
						if($table_name=="price" && $ind=="f3" && $val==1) $conn->query("update price set is_default=0 where is_default=1");
					}
				}//not months
			}
			$query=rtrim($query,",");
			$query.=" where ".$table_id."=".$_POST["abc"];
			try
			{
				$conn->query($query);
				echo 1;
			}
			catch (Exception $e) 
			{
				echo "An error has occurred. Please try again later.";
			}
		}//valid table
	}
}//access OK
?>