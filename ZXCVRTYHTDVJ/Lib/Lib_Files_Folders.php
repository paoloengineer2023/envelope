<?php
function upload($filename, $tmpfilename, $folder)
{
	$imgname=$filename;
	$target_path = $folder."/";
	$target_path = $target_path . basename( $filename);
	$realname = $filename;
	$extension=explode(".",$realname);
	$target_path = $folder."/".$imgname;
	$shortfname = $imgname;
	if ($imgname=="")
	{
		$shortfname="";
	}
	(move_uploaded_file($tmpfilename, $target_path));
	return $shortfname;
}
/*********************************************************************************************  						cette fonction obtient le contenu d'un fichier	         					 			 *
********************************************************************************************/
 function GetTextFile( $FileName )
 {
		 $Buffer = fopen( "$FileName", "r" );
		 $Content = fread( $Buffer, filesize( "$FileName" ) );
		 fclose( $Buffer );
		 return $Content;
 } 
/********************************************************************************************
*                          CheckFile                                                        						             *
********************************************************************************************/
 function CheckFile( $ArrFileUploaded = null, $ArrFileAttributes = null, $RecordID = null, $Module = null )
 {
			 global $HTML;
			 $FileName         		= $ArrFileAttributes['Name'];
			 $FileSize         			= $ArrFileAttributes['Size'];
			 $FilePrefix       			= $ArrFileAttributes['Prefix'];
			 $FileType         			= $ArrFileAttributes['Type'];
			 $FileUploadedSize 	= ceil( $ArrFileUploaded['size'] / 1024 );
			 if ( $FileUploadedSize > $FileSize )
			 {
					  $HTML = '<div dir=ltr>' . $FileName . ' :' . $FileUploadedSize . 'KB</div>
											<br>≈‰ √ﬁ’Ï Õœ ·ÕÃ„ «·„·› «·„”„ÊÕ »≈” ﬁ»«·Â ÂÊ ' . $FileSize . ' ﬂÌ·Ê »«Ì  , »—Ã«¡ „⁄«·Ã… «·„·› À„ „⁄«Êœ… «·≈œŒ«·
											<br><br><a href="' . $Module . '.php?Action=ModifyForm&' . $Module . 'ID=' . $RecordID . '">[«·Ï «·Œ·›]</a>';
			 }
			 $Els = explode( ".", $ArrFileUploaded['name'] );
			 $Ext = $Els[count( $Els )-1];
		
			 if ( ! eregi( $FileType, $Ext ) )
			 {
			  			$HTML = '<div dir=ltr>"' . $FileName . '" has extension as "' . $Ext . '"</div>
									<br>Â–« «·„·Õﬁ „—›Ê÷, »—Ã«¡ „⁄«·Ã… «·„·› À„ „⁄«Êœ… «·≈œŒ«·
									<br><br><a href="' . $Module . '.php?Action=ModifyForm&' . $Module . 'ID=' . $RecordID . '">[«·Ï «·Œ·›]</a>';
			 }
			 $NewFileName = $FilePrefix . '_' . $RecordID . '.' . $Els[count( $Els )-1];
			 return $NewFileName;
 }
/********************************************************************************************
*                          SaveFile                                                          *
*                  Ex:	$DataToSave=Date("d/m/Y");                                           *
*                       $FileName = "LastDate.txt";                                          *
*                       $Permission = "w";                                                   *
********************************************************************************************/
 function SaveFile ( $DataToSave, $FileName, $Permission )
 {
			 $fp = fopen( $FileName, $Permission );
			 fputs( $fp, $DataToSave );
			 fclose( $fp );
 }
/*********************************************************************************************                          DownloadFile                                                      
* Ex: $downloadResult = DownloadFile($VirtualName = 'a.htm',$RealName = 'PaperHtmlFile_69.htm',$Path ='../Upload/');
********************************************************************************************/
 function DownloadFile( $VirtualName = null, $RealName = null, $Path = null )
 {
			 $Path_RealName 	= $Path . $RealName;
			 $bufferSize 			= 4096;
			 $down 					= true;
			 $type 						= "application/download";
			 $disp 						= $down ? "attachment" : "inline";
			 header( "Content-disposition: " . $disp . "; filename=$VirtualName" );
			 header( "Content-length: " . filesize( $Path_RealName ) );
			 header( "Content-type: " . $type );
			 header( "Connection: close" );
			 header( "Expires: 0" );
			 set_time_limit( 3600 ); // 1 hour maximum
			 readfile( $Path_RealName );
 }
/********************************************************************************************
*                         									 DeleteFile          	                                                 *
********************************************************************************************/
 function DeleteFile ( $ArrFileName, $IsDebug )
 {
			 error_reporting( 0 );
			 for ( $i = 0;$i <= count( $ArrFileName ); $i++ )
			 {
						if ( $ArrFileName[$i] )
						{
								   if ( $IsDebug == true ) Debuging( "remove {$ArrFileName[$i]}" );
								   if ( !unlink ( PROJECT_PATH_ROOT . "/Upload/" . $ArrFileName[$i] ) )
								   {
									 		if ( $IsDebug == true ) Debuging( "Can not delete " . PROJECT_PATH_ROOT . "Upload/" . $ArrFileName[$i] );
								   }
						}
			 }
 }
/********************************************************************************************
*                         							 FileUploaded                                                     		 *					
*  $Image1 = FileUploaded ($Paramater ="Image1" ,$FileName = $R[$Paramater]); *
********************************************************************************************/
 function FileUploaded ( $FileName, $FileInfo )
 {
			 if ( $FileName )
			 {
					  $FilesValues 	  = $$FileInfo[Name] . ',';
					  $ReturnedValue = '<INPUT TYPE="hidden" NAME="' . $FileInfo[Name] . '">
		' . GetButton( "button" , "button" , "„⁄«Ì‰…" , 'window.open(\'PopUp.php?ImageName=/Upload/' . $FileName . '\',\'_blank\',\'toolbar=0,status=no,scrollbars=no,width=5,height=5\');void(0);' ) . '' . GetButton( "button" , "button" , "≈“«·…" , 'FormRemoveFile(\'ModifyForm\',\'' . $FileInfo[Name] . '\',\'' . $FileName . '\')' );
			 }
			 else
			 {
			   		$ReturnedValue = '<INPUT TYPE="FILE" NAME="' . $FileInfo[Name] . '"> ';
			 }
			 $ReturnedValue .= '<br><font style="font-size:10px;color:red">MaxSize:' . $FileInfo[Size] . 'KB, Accepted extention:' . $FileInfo[Type];
			 return $ReturnedValue;
 }
/*********************************************************************************************  						cette fonction remplace la nouvelle ligne Ln to Br		         					 *
********************************************************************************************/
 function LnToBr ( $ToBeHtml = null )
 {
	 		return str_replace( "\n", "<br><br>&nbsp;&nbsp;&nbsp;", $ToBeHtml );
 }
?>