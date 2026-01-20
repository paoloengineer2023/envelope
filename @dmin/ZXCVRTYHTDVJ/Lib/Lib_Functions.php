<?php
/*********************************************************************************************  						cette fonction sauvegarde les variables comme des sessions        		 *
********************************************************************************************/
 function SaveVariables( $Variables = null )
 {
			for ( $i = 0;	$i < count( $Variables );	$i++ )
			{
					   $_SESSION[$Variables[$i]]=$Variables[$i];
					   if ( $Variables[$i] ) $GLOBALS[$Variables[$i]] = $Variables[$i];
			}
 } 
/********************************************************************************************
*                          GetField_CamaSepareted                                            *
*                     Used mainly in delete process                                          *
********************************************************************************************/
 function GetField_CamaSepareted( $TableName = null, $Filed = null )
 {
			 $i = 0;
			 $Statment 	= "select $Filed from $TableName";
			 $Results 	= $oSQL->GetResult( $Statment, $IsDebug );
			 while ( $R = MoveStep( $Results['Records'] ) )
			 {
					   $ArrID[$i] = $R[$Filed];
					   $i++;
			 }
			 if ( count( $ArrID ) ) return implode( "','", $ArrID );
			 else return 0;
 }
/********************************************************************************************
*                          GetField_CamaSeparetedTXT                                        					 *
********************************************************************************************/
 function GetField_CamaSeparetedTXT( $FileName = null )
 {
			 $Data 				= GetTextFile( $FileName );
			 $arrElements = split( "\r\n", $Data );
			 return implode( "\",\"", $arrElements );
 } 
/********************************************************************************************
*                          GetErrorMessage                                                   								 *
********************************************************************************************/
 function GetErrorMessage ()
 {
			 parr( '<center><font size=4 color=red><b>Unexpected Problem</b></font><br><br><br>Contact Administrator at <a href="mailto:' . EMAIL_SUPPORT . '">' . EMAIL_SUPPORT . '</a></center>' );
			 exit;
 }
/********************************************************************************************
*                          GetImageToEnlarge                                                 							 *
*  exemple: $Image=GetImageToEnlarge('cdcontents.gif','cdcontents.gif',100)			 *
********************************************************************************************/
 function GetImageToEnlarge( $ImageNameSmall, $ImageNameBig = null, $Width = null )
 {
			 if ( !( $ImageNameBig ) ) $ImageNameBig = $ImageNameSmall;
			 return '<A  HREF="javascript:;"  ONCLICK="JustSoPicWindow(\'../Upload/' . $ImageNameBig . '\',\'' . getimgwidth( 'Upload/' . $ImageNameBig ) . '\',\'' . getimgheight( 'Upload/' . $ImageNameBig ) . '\',\'' . PROJECT_NAME . '\',\'#FFFFFF\',\'hug image\',\'0\');return document.MM_returnValue;" ><img alt="≈÷€ÿ ·· ﬂ»Ì—" src="/Upload/' . $ImageNameSmall . '" border=0 width=' . $Width . '></a>';
 }
 /********************************************************************************************
*                          ImageLinkToEnlarge                                                *
*          EX:$Image=ImageLinkToEnlarge('cdcontents.gif');                                   *
********************************************************************************************/
 function ImageLinkToEnlarge( $ImageName, $Width = 100 )
 {
   		 return '<a href="javascript:window.open(\'' . PROJECT_PATH_URL . 'ap/PopUp.php?ImageName=' . $ImageName . '\',\'_blank\',\'toolbar=0,status=no,scrollbars=no,width=5,height=5\');void(0);"><img name="mimg" src="' . $ImageName . '" width=100 border="0" style="border:0px #ffffff solid" ALT="≈÷€ÿ Â‰« ·· ﬂ»Ì—"></a>';
 }

/********************************************************************************************
*                          ImageLinkToEnlargeFE                                              *
********************************************************************************************/
 function ImageLinkToEnlargeFE( $ImageName, $ID = null, $Width = 100, $AltMessage = '√‰ﬁ— ·· ﬂ»Ì—', $Table = null )
 {
 			return '<a href="javascript:window.open(\'' . PROJECT_PATH_URL . '_PopUp.php?ImageName=' . $ImageName . '&Table=' . $Table . '&ID=' . $ID . '\',\'_blank\',\'toolbar=0,status=no,scrollbars=yes,resizable,width=173,height=40\');void(0);"><img name="mimg" src="' . $ImageName . '" width=' . $Width . '  style="border:1px #000000 solid" ALT="' . $AltMessage . '"></a>';
 }
/*******************************************************************************************/
?>