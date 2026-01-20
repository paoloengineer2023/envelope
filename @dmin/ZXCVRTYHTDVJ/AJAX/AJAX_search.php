<?php
session_start();
include("../../connexion.php");
$table=$Where=$fields="";
	$fields=explode("&",$_POST["fields"]);
	$arr=array();
	$arr_sb=array("year-f2","bldg-f2","client-f2","client-f3","client-f4");
	$arr_mapping=array("year-f1"=>"year","year-f2"=>"active","bldg-f1"=>"building","bldg-f2"=>"active","client-f1"=>"client.full_name","client-f2"=>"client.building_id","client-f3"=>"client.price_id","client-f4"=>"client.active","mrp-f1"=>"month.mnt","mrp-f2"=>"month.year_id");
	if(is_array($fields) && count($fields)>0)
	{	
				foreach($fields as $ind=>$val)
				{
							$x="";
							$x=explode("=",$val);
							if($x["1"]<>'')
							{	
								$field_name="";
								$field_name=str_replace("%5B%5D","",$x["0"]);
								if(array_key_exists($field_name,$arr))
								{
									if($x["1"]<>'') 
									{
										$arr_sb[$field_name]=1;
										$arr[$field_name]=$arr[$field_name].",'".$x["1"]."'";
									}
								}
								else 
								{
									if($x["1"]<>'') 
									{
										$arr[$field_name]="'".$x["1"]."'";
									}
								}
							}
				}//foreach
	}
	if(is_array($arr) && count($arr)>0)
	{
			$mnt=$year="";
			foreach($arr as $ind=>$val)
			{
				$val=str_replace("%20"," ",$val);
				if($ind=="mrp-f1")
				{
					$mnt=$val;
					continue;
				}
				elseif($ind=="mrp-f2")
				{
					$year=$val;
					continue;
				}
				if($val<>'')
				{
							if(array_key_exists($ind,$arr_mapping)) $field=$arr_mapping[$ind];
							if(strpos($val,",")!==false) $Where.=" AND (".$table.$field." IN (".rtrim($val,",")."))";
							else
							{
								if(in_array($ind,$arr_sb))
								{
									if($ind=="prod-f2") $Where.=" AND (product.product_category_id='".str_replace("'","",$val)."' OR product_category.parent_id='".str_replace("'","",$val)."')";
									else $Where.=" AND (".$table.$field."='".str_replace("'","",$val)."')";
								}
								else $Where.=" AND (".$table.$field." LIKE '%".str_replace("'","",$val)."%')";
							}
				}
			}
	}
	if($_POST["t"]==1)
	{
		$q=$conn->query("SELECT * from ceasar where 1=1 $Where");
	}//admin users
	elseif($_POST["t"]==2)
	{
		if($arr["client-f2"]<>"") $q=$conn->query("SELECT client.client_id,client.full_name,client.floor,client.active,building.building,price.price from client,price,building where client.price_id=price.price_id AND client.building_id=building.building_id $Where");
		else $q=$conn->query("SELECT client.client_id,client.full_name,(select building from building where building_id=client.building_id) as building,client.floor,client.active,price.price from client,price where client.price_id=price.price_id $Where");
	}//clients
	elseif($_POST["t"]==3)
	{
		$q=$conn->query("SELECT * from building where 1=1 $Where");
	}//buildings
	elseif($_POST["t"]==4)
	{
		$q=$conn->query("SELECT * from price WHERE 1=1 $Where");
	}//prices
	elseif($_POST["t"]==6)
	{
		$q=$conn->query("SELECT * from year where 1=1 $Where");
	}//years
	elseif($_POST["t"]==7)
	{
		if($mnt<>"" && $year<>"") $Where.=" AND month.mnt=$mnt AND month.year_id=$year";
		elseif($mnt<>"" && $year=="") $Where.=" AND month.mnt=$mnt";
		elseif($mnt=="" && $year<>"") $Where.=" AND month.year_id=$year";
		$q=$conn->query("SELECT SUM(monthly_report.total_unpaid) as total_unpaid,SUM(monthly_report.total_paid) as total_paid,monthly_report.month_id,month.mnt,year.year from monthly_report,month,year where monthly_report.month_id=month.month_id and month.year_id=year.year_id $Where group by monthly_report.month_id,month.mnt,year.year");
	}//monthly reports
		
	$R=$q->fetchAll(PDO::FETCH_ASSOC);
	if(is_array($R))
	{
		if(count($R)=="0") echo 'No Results Found.';
		else
		{
			echo '<table id="example" class="table table-bordered table-striped display" style="border-spacing:2px;width:100%!important;">
				<thead>';
				if($_POST["t"]==1)
				{
					echo '<tr style="background-color:#883b26!important;color:#FFFFFF!important;">
						<th>Action</th>
						<th>Role</th>
						<th>Full Name</th>
						<th>Username</th>
						<th>Active</th>
						<th>Failed Attempts</th>
					</tr>';
				}//admin users
				elseif($_POST["t"]==2)
				{
					echo '<tr style="background-color:#883b26!important;color:#FFFFFF!important;">
						<th>Action</th>
						<th>Full Name</th>
						<th>Building</th>
						<th>Floor</th>
						<th>Price</th>
						<th>Active</th>
					</tr>';
				}//clients
				elseif($_POST["t"]==3)
				{
					echo '<tr style="background-color:#883b26!important;color:#FFFFFF!important;">
						<th>Action</th>
						<th>Building</th>
						<th>Active</th>
					</tr>';				
				}//buildings
				elseif($_POST["t"]==4)
				{
					echo '<tr style="background-color:#883b26!important;color:#FFFFFF!important;">
						<th>Action</th>
						<th>Price</th>
						<th>Default</th>
						<th>Active</th>
					</tr>';	
				}//prices
				elseif($_POST["t"]==6)
				{
					echo '<tr style="background-color:#883b26!important;color:#FFFFFF!important;">
						<th>Action</th>
						<th>Year</th>
						<th>Active</th>
					</tr>';	
				}
				elseif($_POST["t"]==7)
				{
					echo '<tr style="background-color:#883b26!important;color:#FFFFFF!important;">
						<th>Month</th>
						<th>Total Unpaid Amount ($)</th>
						<th>Total Paid Amount ($)</th>
						<th>Total Unpaid Amount ($) by Collector</th>
						<th>Total Paid Amount ($) by Collector</th>
					</tr>';	
				}//montly reports
				echo '</thead>
				<tbody>';
				$bg="#F3F3F3";
				foreach($R as $ind=>$val)
				{	
					if($_POST["t"]==1)
					{
						$d1=$d2=$is_active="";
						$is_active=($val["active"]=="1")?"Yes":"No";
						if($val["active"]=="0")
						{
							$d1="<del>";
							$d2="</del>";
						}
						echo '<tr><td><a href="javascript: void(0);" OnClick="javascript: show_popup(\'update\','.$_POST["t"].',1,'.$val["ceasar_id"].');" data-toggle="tooltip" data-placement="top" title="Update"><img src="'.$icons.'icons/edit.webp" width="20px" height="20px"></a>';
							if($d1=="" && $d2=="") echo '&nbsp;<a href="javascript: void(0);" OnClick="javascript: show_popup(\'d1\','.$_POST["t"].',1,'.$val["ceasar_id"].');" data-toggle="tooltip" data-placement="top" title="Disable/Delete"><img src="'.$icons.'icons/delete.webp" width="20px" height="20px"></a>';
							echo '</td><td>'.$d1.(($val["user_type"]=="0")?"Admin":"Collector").'</td>
							<td>'.$d1.$val["full_name"].'</td>
							<td>'.$d1.$val["username"].$d2.'</td>
							<td>'.$d1.$is_active.$d2.'</td>
							<td>'.$d1.$val["failed_attempts"].$d2.'</td>
						</tr>';
					}//users
					if($_POST["t"]==2)
					{
						$d1=$d2=$is_active="";
						$is_active=($val["active"]=="1")?"Yes":"No";
						if($val["active"]=="0")
						{
							$d1="<del>";
							$d2="</del>";
						}
						echo '<tr><td><a href="javascript: void(0);" OnClick="javascript: show_popup(\'update\','.$_POST["t"].',1,'.$val["client_id"].');" data-toggle="tooltip" data-placement="top" title="Update"><img src="'.$icons.'icons/edit.webp" width="20px" height="20px"></a>';
							if($d1=="" && $d2=="") echo '&nbsp;<a href="javascript: void(0);" OnClick="javascript: show_popup(\'d2\','.$_POST["t"].',1,'.$val["client_id"].');" data-toggle="tooltip" data-placement="top" title="Disable/Delete"><img src="'.$icons.'icons/delete.webp" width="20px" height="20px"></a>';
							echo '</td><td>'.$d1.$val["full_name"].'</td>
							<td>'.$d1.$val["building"].$d2.'</td>
							<td>'.$d1.$val["floor"].$d2.'</td>
							<td>'.$d1.$val["price"].$d2.'</td>
							<td>'.$d1.$is_active.$d2.'</td>
						</tr>';
					}//clients
					elseif($_POST["t"]==3)
					{
						$d1=$d2=$is_active="";
						$is_active=($val["active"]=="1")?"Yes":"No";
						if($val["active"]=="0")
						{
							$d1="<del>";
							$d2="</del>";
						}
						echo '<tr><td><a href="javascript: void(0);" OnClick="javascript: show_popup(\'update\','.$_POST["t"].',1,'.$val["building_id"].');" data-toggle="tooltip" data-placement="top" title="Update"><img src="'.$icons.'icons/edit.webp" width="20px" height="20px"></a>';
							if($d1=="" && $d2=="") echo '&nbsp;<a href="javascript: void(0);" OnClick="javascript: show_popup(\'d1\',3,1,'.$val["building_id"].');" data-toggle="tooltip" data-placement="top" title="Disable/Delete"><img src="'.$icons.'icons/delete.webp" width="20px" height="20px"></a>';
							echo '</td>
							<td>'.$d1.$val["building"].$d2.'</td>
							<td>'.$d1.$is_active.$d2.'</td>
						</tr>';
					}//buildings
					elseif($_POST["t"]==4)
					{
						$d1=$d2=$is_active=$is_default="";
						$is_active=($val["active"]=="1")?"Yes":"No";
						$is_default=($val["is_default"]=="1")?"Yes":"No";
						if($val["active"]=="0")
						{
							$d1="<del>";
							$d2="</del>";
						}
						echo '<tr><td><a href="javascript: void(0);" OnClick="javascript: show_popup(\'update\','.$_POST["t"].',1,'.$val["price_id"].');" data-toggle="tooltip" data-placement="top" title="Update"><img src="'.$icons.'icons/edit.webp" width="20px" height="20px"></a>';
							if($d1=="" && $d2=="") echo '&nbsp;<a href="javascript: void(0);" OnClick="javascript: show_popup(\'d1\','.$_POST["t"].',1,'.$val["price_id"].');" data-toggle="tooltip" data-placement="top" title="Disable/Delete"><img src="'.$icons.'icons/delete.webp" width="20px" height="20px"></a>';
							echo '</td>
							<td>'.$d1.$val["price"].' $'.$d2.'</td>
							<td>'.$d1.$is_default.$d2.'</td>
							<td>'.$d1.$is_active.$d2.'</td>
						</tr>';
					}//prices
					elseif($_POST["t"]==5)
					{
						$d1=$d2=$is_active="";
						$is_active=($val["active"]=="1")?"Yes":"No";
						if($val["active"]=="0")
						{
							$d1="<del>";
							$d2="</del>";
						}
						echo '<tr><td><a href="javascript: void(0);" OnClick="javascript: show_popup(\'update\','.$_POST["t"].',1,'.$val["brand_id"].');" data-toggle="tooltip" data-placement="top" title="Update"><img src="'.$icons.'icons/edit.webp" width="20px" height="20px"></a>';
							if($d1=="" && $d2=="") echo '&nbsp;<a href="javascript: void(0);" OnClick="javascript: show_popup(\'d1\','.$_POST["t"].',1,'.$val["brand_id"].');" data-toggle="tooltip" data-placement="top" title="Disable/Delete"><img src="'.$icons.'icons/delete.webp" width="20px" height="20px"></a>';
							echo '</td>
							<td>'.$d1.$val["brand"].$d2.'</td>
							<td>'.$d1.$is_active.$d2.'</td>
						</tr>';
					}//brands
					elseif($_POST["t"]==6)
					{
						$d1=$d2=$is_active="";
						$is_active=($val["active"]=="1")?"Yes":"No";
						if($val["active"]=="0")
						{
							$d1="<del>";
							$d2="</del>";
						}
						echo '<tr><td><a href="javascript: void(0);" OnClick="javascript: show_popup(\'update\','.$_POST["t"].',1,'.$val["year_id"].');" data-toggle="tooltip" data-placement="top" title="Update"><img src="'.$icons.'icons/edit.webp" width="20px" height="20px"></a>';
							if($d1=="" && $d2=="") echo '&nbsp;<a href="javascript: void(0);" OnClick="javascript: show_popup(\'d1\','.$_POST["t"].',1,'.$val["year_id"].');" data-toggle="tooltip" data-placement="top" title="Disable/Delete"><img src="'.$icons.'icons/delete.webp" width="20px" height="20px"></a>';
							echo '</td>
							<td>'.$d1.$val["year"].$d2.'</td>
							<td>'.$d1.$is_active.$d2.'</td>
						</tr>';
					}//years
					elseif($_POST["t"]==7)
					{
						$status_bg=$mnt=$a=$ppc1=$ppc2="";
						$status_bg=($val["total_unpaid"]>0)?"alert-danger":"alert-success";
						switch($val["mnt"])
						{
							case "1":{ $mnt="January";break;}
							case "2":{ $mnt="February";break;}
							case "3":{ $mnt="March";break;}
							case "4":{ $mnt="April";break;}
							case "5":{ $mnt="May";break;}
							case "6":{ $mnt="June";break;}
							case "7":{ $mnt="July";break;}
							case "8":{ $mnt="August";break;}
							case "9":{ $mnt="September";break;}
							case "10":{ $mnt="October";break;}
							case "11":{ $mnt="November";break;}
							case "12":{ $mnt="December";break;}
						}
						$a=$conn->query("SELECT SUM(monthly_report.total_unpaid) as total_unpaid,SUM(monthly_report.total_paid) as total_paid,ceasar.full_name from monthly_report,ceasar where monthly_report.user_id=ceasar.ceasar_id and monthly_report.month_id='".$val["month_id"]."' group by monthly_report.month_id,monthly_report.user_id")->fetchAll(PDO::FETCH_ASSOC);
						if(is_array($a) && count($a)>0)
						{
							foreach($a as $P)
							{
								$ppc1.="[".$P["full_name"]." = ".$P["total_unpaid"]."] - ";
								$ppc2.="[".$P["full_name"]." = ".$P["total_paid"]."] - ";
							}
						}
						echo '<tr><td>'.$mnt.' '.$val["year"].'</td>
							<td><div class="alert '.$status_bg.' alert-dismissible">'.$val["total_unpaid"].'</div></td>
							<td>'.$val["total_paid"].'</td>
							<td>'.rtrim($ppc1," -").'</td>
							<td>'.rtrim($ppc2," -").'</td>
						</tr>';
					}//monthly report
				}
				echo '</tbody>
				<tfoot>';
				if($_POST["t"]==1)
				{
					echo '<tr style="background-color:#883b26!important;color:#FFFFFF!important;">
						<th>Action</th>
						<th>Role</th>
						<th>Full Name</th>
						<th>Username</th>
						<th>Active</th>
						<th>Failed Attempts</th>
					</tr>';
				}//users
				elseif($_POST["t"]==3)
				{
					echo '<tr style="background-color:#883b26!important;color:#FFFFFF!important;">
						<th>Action</th>
						<th>Building</th>
						<th>Active</th>
					</tr>';				
				}//buildings
				elseif($_POST["t"]==4)
				{
					echo '<tr style="background-color:#883b26!important;color:#FFFFFF!important;">
						<th>Action</th>
						<th>Price</th>
						<th>Default</th>
						<th>Active</th>
					</tr>';	
				}//prices
				elseif($_POST["t"]==6)
				{
					echo '<tr style="background-color:#883b26!important;color:#FFFFFF!important;">
						<th>Action</th>
						<th>Year</th>
						<th>Active</th>
					</tr>';
				}
				elseif($_POST["t"]==7)
				{
					echo '<tr style="background-color:#883b26!important;color:#FFFFFF!important;">
						<th>Month</th>
						<th>Total Unpaid Amount ($)</th>
						<th>Total Paid Amount ($)</th>
						<th>Total Unpaid Amount ($) by Collector</th>
						<th>Total Paid Amount ($) by Collector</th>
					</tr>';
				}//montly reports
				echo '</tfoot>
			</table>';
		}//there are records	
}
unset($_SESSION["SD"]);
unset($_SESSION["ED"]);
?>