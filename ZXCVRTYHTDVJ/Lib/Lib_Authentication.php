<?php
function getIP() 
{
		$ip = $_SERVER['REMOTE_ADDR'];
		if (!empty($_SERVER['HTTP_CLIENT_IP'])) 
		{
				$ip = $_SERVER['HTTP_CLIENT_IP'];
		} 
		elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) 
		{
				$ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
		}
		return $ip;
}
/************************************************
		Cette fonction authentifie les utilisateurs 												
		*************************************************/
		 function Authenticate($User, $Pass)
		 {
					 $oSQL = new SQLClass();
					 if (!get_magic_quotes_gpc()) 
					 {
										$User=str_replace('$', '\$',addslashes($User));
										$Pass=str_replace('$', '\$',addslashes($Pass));
					 }
					 else
					 {
										$User=str_replace('$', '\$',$User);
										$Pass=str_replace('$', '\$',$pass);
					 }
					 $Results = $oSQL->GetResult("select ceasar_id,full_name from ceasar where username=? and password=?", $IsDebug=0, $OpType = null, $sql_params=array($User, $Pass) );
					 if ( $Results['ResultNumber']>0 )
					 { 
								$rs	=	$oSQL->MoveStep( $Results["Records"] );
								session_start();
								$_SESSION["username"]			=	$User;
								$_SESSION["password"]			=	$Pass;
								$_SESSION["client_name"] =	$rs["full_name"];
								$_SESSION["client_id"]			=	$rs["ceasar_id"];
								$oSQL->Insert( $TableName="ceasar_session_log", $Fields=array("ceasar_id", "client_ip", "login_date", "login_time"), $Values=array($rs["client_id"], getIP(), date("Y-m-d"), date("G:i:s")), $IsDebug=0 );
								return(1);
					 }
					 else return(0);
		 }
/*************************************************
cette fonction permet l'acces aux utilisateurs connectés  			   *
*************************************************/
 function IsLoggedIn()
 {
    		if ( (!$_SESSION["username"] ) && (!$_SESSION["Password"] ) ) GTL( "index.php" );
 }
/*************************************************
Cette fonction permet la déconnexion d'un utilisateur 					 *						
*************************************************/
 function LogOut()
 {
	 		if ( ($_SESSION["username"] ) && ($_SESSION["Password"] ) ) 
			{
							$oSQL = new SQLClass();
							$c = $oSQL->Select( $OpType="", $SelectedFields=array("user_session_log_id"), $Tables=array("user_session_log"), $IsWhere="Y", $Fields=array("user_id"), $Operation=array("1x="), $Var=array($_SESSION["hh_adminid"]), $IsLike=null, $LikeCond=null, $Keyword=null, $IsJoin=null, $JoinLeftCond=null, $JoinRightCond=null, $OrderBy="user_session_log_id desc", $IsDebug=0, $Limit=null );	
							$oSQL->ExecuteStatment( $Statment="update user_session_log set logout_date=?, logout_time=? where user_session_log_id=?", $IsDebug=0, $sql_params=array(date("Y-m-d"), date("G:i:s"), $c["user_session_log_id"]) );
							session_destroy();
							GTL("index.php");
			}
 }
/*************************************************
cette fonction teste le niveau d'accés
*************************************************/
 function TestNiveau($Session,$Niveau1,$Niveau2)
 {
          if( ($Session != $Niveau1) && ($Session != $Niveau2) )
	      {
					 session_destroy();
					 GTL(INDEX_PATH);
	      }
 }
 /*************************************************
cette fonction genere des chaînes du texte aléatoires pour les ajouter a l'URL de chaque page web pour plus de securite													
/************************************************/
 function GenerateRandomString($length = 10) 
 {    
    		return substr(str_shuffle("0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ"), 0, $length);
}
?>