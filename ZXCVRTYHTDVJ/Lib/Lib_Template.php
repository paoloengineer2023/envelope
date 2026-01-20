<?php
/**************************************************************
*                          GetTemplate
**************************************************************/
 function GetTemplate( $Template = null, $folder_name=null )
 {
			 global $HTML;
			 require ( PROJECT_PATH_ROOT.$Template );
			 exit;
 }
/**************************************************************
Cette fonction genere un select box a partir d'une requete SQL
 Exemple:
$Results=$oSQL->GetResult($Statment="select * from LoginAP ",false);

$SELECTgg= GenerateList ($SelectName="gg", $Results, $OptionValue="gg", $OptionView="gg",$Selected=$gg,$WithEmpty="Yes",$OnChange='Onchange=document.Select1.cAction.value=\'SearchForm\';document.Select1.submit();',$Style="style=width:40px");
**************************************************************/
 function GenerateList ( $SelectName, $Results, $OptionValue, $OptionView, $Selected, $WithEmpty, $OnChange = null, $Style = null, $AddOptionValue=null, $AddOptionView=null, $EmptyView=null, $EmptyValue=null )
 {
				 global $oSQL;
				 $str = "<select id='$SelectName' name='$SelectName' $OnChange style='$Style'>'";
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
/**************************************************************
Cette fonction genere un select box a partir d'un fichier txt 
Exemple: $MemberCategories=GetListFromFile($Old=$x,$FileName="MemberCategories.txt",$SelectName="Category",$WithEmpty="Yes",$OnChange='Onchange=document.form44.submit();',$OptionValue="1", $OptionView="2",$Style='width:80px');

Where $OptionValue="1"==>Column 1, $OptionView="2"==>Column 2
**************************************************************/
 function GetListFromFile( $OldValue, $FileName, $SelectName, $WithEmpty = null, $OnChange = null, $OptionValue = null, $OptionView = null, $Style = null )
 {
			 $Data 				= GetTextFile( $FileName );
			 $arrElements = explode( "\n", $Data );
			 if ( $WithEmpty ) $Options .= "<option value=''>ALL</option>";
			 for ( $i = 0; $i < count( $arrElements ); $i++ )
			 {
						  $arrElements[$i] = trim( $arrElements[$i] );
						  $Arr 					  = explode( "\t", $arrElements[$i] );
						  if ( $OldValue == $Arr[$OptionValue-1] )
						  {
									$Selected 	= "SELECTED=SELECTED";
									$Found		= "Yes";
						  }
						  else
						  {
									$Selected = "";
						  }
						  if ( $arrElements[$i] ) $Options .= '<OPTION VALUE="' . trim( $Arr[$OptionValue-1] ) . '" ' . $Selected . '>' . $Arr[$OptionView-1] . '</OPTION>' . "\n";
			 }
			 if ( ( $Found != "Yes" ) && ( $OldValue != '' ) )
			 {
			   			$Options .= '<OPTION VALUE="' . $OldValue . '" SELECTED=SELECTED>' . $OldValue . '</OPTION>.\n';
			 }
			 $List = '<SELECT NAME="' . $SelectName . '" SIZE="1" ' . $OnChange . ' Style="' . $Style . '">' . $Options . '</SELECT> ';
			 return $List;
 }
/**************************************************************                       ListFromArray
**************************************************************/ 
function ListFromArray( $ListName = "TableName", $Arr = null, $Style = null )
 {
			 $List = '<SELECT NAME="' . $ListName . '" Style="' . $Style . '">';
			 for ( $i = 0;$i < count ( $Arr );$i++ )
			 {
			   $List .= '<OPTION Value=' . $Arr[$i] . '>' . $Arr[$i] . '</OPTION>';
			 }
			 $List .= '</SELECT>';
			 return $List;
 }
/*************************************************************
Cette fonction genere des checkboxes a partir d'une requete SQL
**************************************************************/
 function GenerateCheckBox ( $SelectName, $Results, $OptionValue, $OptionView, $Selected, $OnChange = null, $Style = null )
 {
				 global $oSQL;
				 $str = "<select name='$SelectName' $OnChange style='$Style'>'";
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
				 $str .= "</select>";
				 return $str;
 }  
/**************************************************************Cette fonction genere le boutton du type image ou submit					**************************************************************/
 function GetButton( $Type = "image" , $Name = "submit" , $Value , $Onclick, $Class = "mybtn" , $Style = "" )
 {
			if ( $Type == "image" ) return '<input type="'.$Type.'" src="'. PROJECT_PATH_URL. '/images/'. $Name.'.gif" name="'.$Name.'" value="'.$Value. '" class="'.$Class.'" style="'.$Style.'" onclick="'.$Onclick.'">';
			else return '<input type="'.$Type.'" name="'.$Name.'" value="'.$Value.'" class="'.$Class.'" style="'.$Style.'" onclick="'.$Onclick.'">';
 }
?>