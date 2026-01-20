<?php
session_start();
include("../../connexion.php");
$user_name=$password=$q=$R="";
$username=$_POST["f1"];
$password=$_POST["f2"];
if(!$username || !$password) echo "empty";
else
{
		$q=$conn->prepare("SELECT * from ceasar where LOWER(username)=:user AND user_type=0");
		$q->execute(['user'=>$username]);
		$R=$q->fetch(PDO::FETCH_ASSOC);
		if(is_array($R))
		{
			if(count($R)>0)
			{
				if($R["active"]==1)
				{
					if(password_verify($password, $R["password"]))
					{	
						$fa="";
						$_SESSION['sess_user_id'] = $R['ceasar_id'];
						$_SESSION['sess_fullname'] = $R['full_name'];
						$_SESSION['user_type'] = $R['user_type'];
						$fa=$conn->prepare("update ceasar set failed_attempts=0 where ceasar_id=:user_id");
						$fa->execute(['user_id'=>$R["ceasar_id"]]);
						echo "1";
					}
					else 
					{
						if($R["failed_attempts"]>=2)
						{
							$fa="";
							$fa=$conn->prepare("update ceasar set active=2 where ceasar_id=:user_id");
							$fa->execute(['ceasar_id'=>$R["user_id"]]);
							echo "account_disabled";
						}							
						else
						{
							$fa="";
							$fa=$conn->prepare("update ceasar set failed_attempts=failed_attempts+1 where ceasar_id=:user_id");
							$fa->execute(['user_id'=>$R["user_id"]]);
							echo "0";
						}
					}
				}//active
				elseif($R["active"]==2) echo "account_disabled";
				else echo "inactive";
			}
		}
		else echo "0";
}//user & pass
?>