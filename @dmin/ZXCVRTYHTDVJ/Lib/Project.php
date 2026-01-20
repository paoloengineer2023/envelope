<?php
/*************************************************							
	Liste des constantes globales du Projet								
*************************************************/
	if(function_exists('date_default_timezone_set')) date_default_timezone_set("Asia/Beirut");
/*************************************************		
				Appel aux libraries globales inclues dans le Projet				
*************************************************/					
	include("Lib_DataBase.php");
	include("Lib_Authentication.php");
	include("Lib_Message.php");
	include("Lib_Validation.php");
/*************************************************
				Creer les instances globales											
*************************************************/		
$oSQL = new SQLClass();
	
function GenerateList ( $SelectName, $Results, $OptionValue, $OptionView, $Selected, $WithEmpty, $OnChange = null, $Style = null, $AddOptionValue=null, $AddOptionView=null, $EmptyView=null, $EmptyValue=null )
{
				 global $oSQL;
				 $str = "<select id='$SelectName' name='$SelectName' $OnChange class='input search-categories' style='$Style'>'";
				 if ( $WithEmpty == 'Yes' ) $str.= "<option value='".$EmptyValue."'>".$EmptyView."</option>";
				 for ( $i = 0; $i < $Results['ResultNumber']; $i++ )
				 {
							  $R = $oSQL->MoveStep( $Results['Records'] );
					
							  if ( $Selected == $R[$OptionValue] ) $selected = "SELECTED=SELECTED";
							  else $selected = "";
					
							  if ( $Old != $R[$OptionValue] )
							  {
										$str .= "<option value='" . $R[$OptionValue] . "' $selected>" . $R[$OptionView] . "</option>";
										$Old = $R[$OptionValue];
							  }
				 }
				 /*Si on va ajouter des elem additionnaux*/
				 if( ( is_array($AddOptionValue) ) && ( is_array($AddOptionView) ) ) 
				 {
					 		 $N1	 =	count($AddOptionValue);
							 $N2	 =	count($AddOptionView);
							 if( $N1 ==	$N2	)
							 {
										 for ( $j = 0; $j < $N1; $j++ )
										 {
											 	$str .= "<option value='" . $AddOptionValue[$j] . "'>" . $AddOptionView[$j] . "</option>";
										 }
							 }
				 }
				 /*Fin de l'ajout des elements additionnaux*/
				 $str .= "</select>";
				 return $str;
}
?>