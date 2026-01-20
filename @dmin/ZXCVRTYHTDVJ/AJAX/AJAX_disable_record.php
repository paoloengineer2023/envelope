<?php
session_start();
include("../../connexion.php");
if($_POST["id"]>0 && $_POST["v"]=="|CPJTNRKI77834cdfdf")
{
   $table_name=$table_id=$cancel_field=$img_field="";	
   switch($_POST["t"])
   {
			case "1":
			{
				$table_name="ceasar";
				$table_id="ceasar_id";
				$cancel_field="active";
				break;
			}
			case "2":
			{
				$table_name="client";
				$table_id="client_id";
				$cancel_field="active";
				break;
			}
			case "3":
			{
				$table_name="building";
				$table_id="building_id";
				$cancel_field="active";
				break;
			}
			case "4":
			{
				$table_name="price";
				$table_id="price_id";
				$cancel_field="active";
				break;
			}
			case "5":
			{
				$table_name="brand";
				$table_id="brand_id";
				$cancel_field="active";
				break;
			}
			case "6":
			{
				$table_name="year";
				$table_id="year_id";
				$cancel_field="active";
				break;
			}
			case "7":
			{
				$table_name="product_discount";
				$table_id="product_discount_id";
				$cancel_field="active";
				break;
			}
   }
   try
   {
	    if($table_name<>"" && $table_id<>"") 
		{
			if($_POST["op"]=="d1") $conn->query("update ".$table_name." set ".$cancel_field."='0' where ".$table_id."=".$_POST["id"]);
			elseif($_POST["op"]=="d2") $conn->query("delete from ".$table_name." where ".$table_id."=".$_POST["id"]);
		}
		echo 1;
   }
   catch(Exception $e)
   {
	   echo 0;
   }
}
?>