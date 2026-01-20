<?php
/********************************************************************************************
*                          Cette fonction affiche les messages / notifications							 *
********************************************************************************************/
 function Message( $Message, $Color = null, $Size = null )
 {
			 if(!$Color) $Color='blue';
			 if(!$Size)  $Size='3';
			 return '<div align=center class=fs><hr style="height:1px"><font color="'.$Color.'" size="'.$Size.'px">'.$Message.'</font><hr style="height:1px"></div>';
 } 
 /*********************************************************************************************  						cette fonction redirige l'utilisateur a une nouvelle page web $URL       
********************************************************************************************/
 function GTL ( $URL )
 {
			 header ( "Location: $URL" );
			 exit;
 }
?>