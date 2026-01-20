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
	if($_POST["t"]==2)
	{
		if($arr["client-f2"]<>"") $q=$conn->query("SELECT client.client_id,client.full_name,client.floor,client.active,building.building,price.price from client,price,building where client.price_id=price.price_id AND client.building_id=building.building_id AND client.collector_id=".$_SESSION['sess_user_id']." $Where");
		else $q=$conn->query("SELECT client.client_id,client.full_name,(select building from building where building_id=client.building_id) as building,client.floor,client.active,price.price from client,price where client.price_id=price.price_id AND client.collector_id=".$_SESSION['sess_user_id']." $Where");
	}//clients
		
	$R=$q->fetchAll(PDO::FETCH_ASSOC);
	if(is_array($R))
	{
		if(count($R)=="0") echo 'No Results Found.';
		else
		{
			echo '<table id="example" class="table table-bordered table-striped display" style="border-spacing:2px;width:100%!important;">
				<thead>';
				if($_POST["t"]==2)
				{
					echo '<tr style="background-color:#883b26!important;color:#FFFFFF!important;">
						<th>Full Name</th>
						<th>Building</th>
						<th>Floor</th>
						<th>Price</th>
						<th>Active</th>
					</tr>';
				}//clients
				echo '</thead>
				<tbody>';
				$bg="#F3F3F3";
				foreach($R as $ind=>$val)
				{	
					if($_POST["t"]==2)
					{
						$d1=$d2=$is_active="";
						$is_active=($val["active"]=="1")?"Yes":"No";
						if($val["active"]=="0")
						{
							$d1="<del>";
							$d2="</del>";
						}
						//<td><a href="javascript: void(0);" OnClick="javascript: show_popup(\'update\','.$_POST["t"].',1,'.$val["client_id"].');" data-toggle="tooltip" data-placement="top" title="Update"><img src="'.$icons.'icons/edit.webp" width="20px" height="20px"></a></td>
						echo '<tr><td>'.$d1.$val["full_name"].'</td>
							<td>'.$d1.$val["building"].$d2.'</td>
							<td>'.$d1.$val["floor"].$d2.'</td>
							<td>'.$d1.$val["price"].$d2.'</td>
							<td>'.$d1.$is_active.$d2.'</td>
						</tr>';
					}//clients
				}
				echo '</tbody>
				<tfoot>';
				if($_POST["t"]==2)
				{
					echo '<tr style="background-color:#883b26!important;color:#FFFFFF!important;">
						<th>Full Name</th>
						<th>Building</th>
						<th>Floor</th>
						<th>Price</th>
						<th>Active</th>
					</tr>';
				}//clients
				echo '</tfoot>
			</table>';
		}//there are records	
}
unset($_SESSION["SD"]);
unset($_SESSION["ED"]);
?>