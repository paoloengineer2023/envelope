<?php
class Dynamic_Field extends SQLClass
{
	/************************************************
	pour preparer et afficher les champs dynamiques dans les differentes pages: l'ajout, la mise a jour et la recherche...	
	************************************************/
    function Process_Dynamic_Fields( $Operation_Type, $Table_Mapping_ID, $Table_ID_Field=null, $User_ID, $IsDebug=0, $order_by=null, $order_dir=null, $order_by_field=null, $sid=null, $product_id=null )
    {
				$Header_HTML = $H = "";
				
				switch( $Operation_Type )
				{
							case "new":
							{
									$Header_HTML= '<link rel="stylesheet" href="../ZXCVRTYHTDVJ/JS/jquery/drag-drop/jquery-ui.css">
  										<script src="../ZXCVRTYHTDVJ/JS/jquery/drag-drop/jquery-ui.js"></script>
										<style>#sortable > div { float: left; margin-right:2px; text-align:center;} </style>
										<script type="text/javascript">
										function Update_Section_Indexes(a, b, c)
										{
													$.ajax({
														  type: "POST",
														  url: "../ZXCVRTYHTDVJ/Ajax/AJAX_drag_drop.php",
														  cache: false,
														  data: { a:a, b:b, c:c },
														  dataType: "html"
														});
										}
										
										$(function() 
										{
													$("#sortable_section").sortable({
														update: function(event, ui) 
														{
															var order = $(this).sortable("toArray");
															Update_Section_Indexes(order, \''.$Table_Mapping_ID.'\', \''.$Table_ID_Field.'\');
														}});
													$("#sortable_section").disableSelection();
										});
										</script>';
										$q = $this->Select( $OpType="GetResult", $SelectedFields=array("web_section_id", "web_section"), $Tables=array("web_section"), $IsWhere="Y", $Fields=array("table_mapping_id", "table_mapping_index", "user_id"), $Operation=array("3x="), $Var=array($Table_Mapping_ID, $Table_ID_Field, $User_ID), $IsLike=null, $LikeCond=null, $Keyword=null, $IsJoin=null, $JoinLeftCond=null, $JoinRightCond=null, $OrderBy="web_order", $IsDebug=0, $Limit=null );
										if( $q["ResultNumber"] == 0 ) $q = $this->Select( $OpType="GetResult", $SelectedFields=array("web_section_id", "web_section"), $Tables=array("web_section"), $IsWhere="Y", $Fields=array("table_mapping_id", "table_mapping_index", "user_id"), $Operation=array("3x="), $Var=array($Table_Mapping_ID, $Table_ID_Field, "TD"), $IsLike=null, $LikeCond=null, $Keyword=null, $IsJoin=null, $JoinLeftCond=null, $JoinRightCond=null, $OrderBy="web_order", $IsDebug=0, $Limit=null );
										if( $q["ResultNumber"] > 0 )
										{
												$k = 1;
												while( $DF = $this->MoveStep( $q["Records"] ) )
												{
													$Header_HTML.= '<div class="demo"><div id="sortable_section"><div id="'.$DF["web_section_id"].'">';
													
													$sh = $this->Select( $OpType="GetResult", $SelectedFields=array("dynamic_field_name.dynamic_field_name_id", "dynamic_field_name.dynamic_virtual_field_name", "dynamic_field_name.dynamic_real_field_name", "dynamic_field_name.dynamic_field_max_length", "dynamic_field_name.dynamic_field_web_display", "dynamic_field_name.dynamic_field_web_type", "dynamic_field_name.is_mandatory", "dynamic_field_name.note"), $Tables=array("dynamic_field_name_to_web_section", "dynamic_field_name_to_user_operation", "dynamic_field_name"), $IsWhere="Y", $Fields=array("dynamic_field_name_to_web_section.web_section_id"), $Operation=array("1x="), $Var=array($DF["web_section_id"]), $IsLike=null, $LikeCond=null, $Keyword=null, $IsJoin="Y", $JoinLeftCond=array("dynamic_field_name_to_web_section.dynamic_field_name_to_user_operation_id", "dynamic_field_name_to_user_operation.dynamic_field_name_id"), $JoinRightCond=array("dynamic_field_name_to_user_operation.dynamic_field_name_to_user_operation_id", "dynamic_field_name.dynamic_field_name_id"), $OrderBy="dynamic_field_name_to_user_operation.web_order", $IsDebug=0, $Limit=null );
													if( $sh["ResultNumber"] == 0 ) $Header_HTML.= '<table width="100%" border="0" cellpadding="0" cellspacing="8"><tr><td colspan=3 class="nice_header">'.$DF["web_section"].'</td></tr></table>';
													else
													{
															$Header_HTML.= '<table width="100%" border="0" cellpadding="0" cellspacing="8"><tr><td colspan=3 class="nice_header">'.$DF["web_section"].'</td></tr>';
															while( $X = $this->MoveStep( $sh["Records"] ) )
															{		
																	if($X["dynamic_real_field_name"]<>"bandwidth_plan")
																	{
																			$Header_HTML.= '<tr><td bgcolor="#F5F5F5" width="30%">'.$X["dynamic_field_web_display"].'</td>';
																			if($X["is_mandatory"]=="Yes") $Header_HTML.= '<TD width="10px"><font color="#FF0000">*&nbsp;</font></TD>';
																			else $Header_HTML.= '<TD width="10px">&nbsp;</TD>';
																			$Header_HTML.= '<td>';
																	}
																	
																	switch( $X["dynamic_field_web_type"] )
																	{
																			case "text": 
																			{ 
																				$Header_HTML.='<input type="text" name="'.$X["dynamic_virtual_field_name"].'" style="width:98%">'; 
																				break; 
																			}//text
																			
																			case "textarea": 
																			{ 
																				$Header_HTML.='<textarea name="'.$X["dynamic_virtual_field_name"].'" style="width:98%"></textarea>'; 
																				break; 
																			}//textarea
																			
																			case "select": 
																			{ 	
																					if($X["dynamic_real_field_name"]=="satellite_id")
																					{
																							if( $sid ) $sel = $this->Select( $OpType="GetResult", $SelectedFields=array("satellite.satellite_id", "satellite.satellite"), $Tables=array("table_mapping_satellite", "satellite"), $IsWhere="Y", $Fields=array("table_mapping_satellite.table_mapping_id", "table_mapping_satellite.table_mapping_index"), $Operation=array("2x="), $Var=array($Table_Mapping_ID, $sid), $IsLike=null, $LikeCond=null,$Keyword=null, $IsJoin="Y", $JoinLeftCond=array("table_mapping_satellite.satellite_id"), $JoinRightCond=array("satellite.satellite_id"), $OrderBy="satellite.satellite", $IsDebug=0 );
																							else $sel = $this->Select( $OpType="GetResult", $SelectedFields=array("satellite.satellite_id", "satellite.satellite"), $Tables=array("table_mapping_satellite", "satellite"), $IsWhere="Y", $Fields=array("table_mapping_satellite.table_mapping_id"), $Operation=array("1x="), $Var=array($Table_Mapping_ID), $IsLike=null, $LikeCond=null,$Keyword=null, $IsJoin="Y", $JoinLeftCond=array("table_mapping_satellite.satellite_id"), $JoinRightCond=array("satellite.satellite_id"), $OrderBy="satellite.satellite", $IsDebug=0 );
																							$Header_HTML.= GenerateList ($SelectName=$X["dynamic_virtual_field_name"], $Results=$sel, $OptionValue="satellite_id", $OptionView="satellite", $Selected="1", $WithEmpty=null, $OnChange="onchange='Load_Packages(\"".$Table_Mapping_ID."\", document.form.sat.value, \"new\", \"".$X["dynamic_virtual_field_name"]."\", \"30%\", \"\");'", $Style="width:98%",$AddOptionValue=null, $AddOptionView=null, $EmptyView=null, $EmptyValue=null);
																					}
																					elseif($X["dynamic_real_field_name"]=="bandwidth_plan")
																					{
																							$Header_HTML.= '<script type="text/javascript">Load_Packages("'.$Table_Mapping_ID.'", "1", "new", "'.$X["dynamic_virtual_field_name"].'", "30%", "");</script>
																							<tr><td colspan=3><div class="blocktitle" id="package"></div>';
																					}
																					else
																					{
																							if($X["note"]<>"")
																							{
																									$m = explode(":", $X["note"]);
																									if( (is_array($m)) && (count($m)>=3) )
																									{
																											if( ($m["3"]) && ($m["4"]) && ($m["5"]) && ($m["6"]) && ($m["7"]) && ($m["8"]) && ($m["9"]) ) $sel = $this->Select( $OpType="GetResult", $SelectedFields=array($m["1"], $m["2"]), $Tables=array($m["0"], $m["7"]), $IsWhere="Y", $Fields=array("table_mapping_satellite.table_mapping_id", $m["3"], $m["5"]), $Operation=array("3x="), $Var=array($Table_Mapping_ID, $m["4"], $m["6"]), $IsLike=null, $LikeCond=null,$Keyword=null, $IsJoin="Y", $JoinLeftCond=array($m["8"]), $JoinRightCond=array($m["9"]), $OrderBy=$m["2"], $IsDebug=0 );
																											else if( ($m["3"]) && ($m["4"]) ) $sel = $this->Select( $OpType="GetResult", $SelectedFields=array($m["1"], $m["2"]), $Tables=array($m["0"]), $IsWhere="Y", $Fields=array($m["3"]), $Operation=array("1x="), $Var=array($m["4"]), $IsLike=null, $LikeCond=null,$Keyword=null, $IsJoin=null, $JoinLeftCond=null, $JoinRightCond=null, $OrderBy=$m["2"], $IsDebug=0 );
																											else $sel = $this->Select( $OpType="GetResult", $SelectedFields=array($m["1"], $m["2"]), $Tables=array($m["0"]), $IsWhere=null, $Fields=null, $Operation=null, $Var=null, $IsLike=null, $LikeCond=null,$Keyword=null, $IsJoin=null, $JoinLeftCond=null, $JoinRightCond=null, $OrderBy=$m["2"], $IsDebug=0 );
																											$Header_HTML.= GenerateList ($SelectName=$X["dynamic_virtual_field_name"], $Results=$sel, $OptionValue=$m["1"], $OptionView=$m["2"], $Selected=null, $WithEmpty=null, $OnChange=null, $Style="width:98%",$AddOptionValue=null, $AddOptionView=null, $EmptyView=null, $EmptyValue=null);
																									}
																							}
																					}	
																					break; 
																			}//select box
																			
																			case "radio": 
																			{ 	
																				$Header_HTML.='<input type="radio" name="'.$X["dynamic_virtual_field_name"].'" style="width:98%">'; 
																				break; 
					
																			}//radio button
																			
																			case "checkbox": 
																			{ 	
																				$Header_HTML.='<input type="checkbox" name="'.$X["dynamic_virtual_field_name"].'" style="width:98%">'; 
																				break; 
																			}//checkbox
																																	
																			case "date": 
																			{ 	
																					break; 
																			}//calendar																
																	}//fin du switch
																	$Header_HTML.= '</td></tr>';
															}//while
															$Header_HTML.= '</table>';
													}//if
													
													$Header_HTML.= '</div>';
													if($k==$q["ResultNumber"]) $Header_HTML.='</div></div>';
													$k++;
												}//fin du while
										}//il y a des resultats
										break;
							}
							
							case "update":
							{
										$Header_HTML= '<link rel="stylesheet" href="../ZXCVRTYHTDVJ/JS/jquery/drag-drop/jquery-ui.css">
  										<script src="../ZXCVRTYHTDVJ/JS/jquery/drag-drop/jquery-ui.js"></script>
										<style>#sortable > div { float: left; margin-right:2px; text-align:center;} </style>
										<script type="text/javascript">
										function Update_Section_Indexes(a, b, c)
										{
													$.ajax({
														  type: "POST",
														  url: "../ZXCVRTYHTDVJ/Ajax/AJAX_drag_drop.php",
														  cache: false,
														  data: { a:a, b:b, c:c },
														  dataType: "html"
														});
										}
										
										$(function() 
										{
													$("#sortable_section").sortable({
														update: function(event, ui) 
														{
															var order = $(this).sortable("toArray");
															Update_Section_Indexes(order, \''.$Table_Mapping_ID.'\', \''.$Table_ID_Field.'\');
														}});
													$("#sortable_section").disableSelection();
										});
										
										function Load_Packages(a, b, c, d, e, f)
										{
													$.ajax({
																	type: "POST",
																	url: "../ZXCVRTYHTDVJ/Ajax/AJAX_satellite_package.php",
																	cache: false,
																	data: { a:a, b:b, c:c, d:d, e:e, f:f },
																	dataType: "html"
																})
																.done(function( html ) 
																{
																	$( \'#package\' ).empty();
																	$( \'#package\' ).append( html );
																});
										}
										</script>';
										$q = $this->Select( $OpType="GetResult", $SelectedFields=array("web_section_id", "web_section"), $Tables=array("web_section"), $IsWhere="Y", $Fields=array("table_mapping_id", "table_mapping_index", "user_id"), $Operation=array("3x="), $Var=array($Table_Mapping_ID, $Table_ID_Field, $User_ID), $IsLike=null, $LikeCond=null, $Keyword=null, $IsJoin=null, $JoinLeftCond=null, $JoinRightCond=null, $OrderBy="web_order", $IsDebug=0, $Limit=null );
										if( $q["ResultNumber"] == 0 ) $q = $this->Select( $OpType="GetResult", $SelectedFields=array("web_section_id", "web_section"), $Tables=array("web_section"), $IsWhere="Y", $Fields=array("table_mapping_id", "table_mapping_index", "user_id"), $Operation=array("3x="), $Var=array($Table_Mapping_ID, $Table_ID_Field, "TD"), $IsLike=null, $LikeCond=null, $Keyword=null, $IsJoin=null, $JoinLeftCond=null, $JoinRightCond=null, $OrderBy="web_order", $IsDebug=0, $Limit=null );
										if( $q["ResultNumber"] > 0 )
										{
												$k = 1;
												while( $DF = $this->MoveStep( $q["Records"] ) )
												{
													$Header_HTML.= '<div class="demo"><div id="sortable_section"><div id="'.$DF["web_section_id"].'">';
													
													$sh = $this->Select( $OpType="GetResult", $SelectedFields=array("dynamic_field_name.dynamic_field_name_id", "dynamic_field_name.dynamic_virtual_field_name", "dynamic_field_name.dynamic_real_field_name", "dynamic_field_name.dynamic_field_max_length", "dynamic_field_name.dynamic_field_web_display", "dynamic_field_name.dynamic_field_web_type", "dynamic_field_name.is_mandatory", "dynamic_field_name.note"), $Tables=array("dynamic_field_name_to_web_section", "dynamic_field_name_to_user_operation", "dynamic_field_name"), $IsWhere="Y", $Fields=array("dynamic_field_name_to_web_section.web_section_id"), $Operation=array("1x="), $Var=array($DF["web_section_id"]), $IsLike=null, $LikeCond=null, $Keyword=null, $IsJoin="Y", $JoinLeftCond=array("dynamic_field_name_to_web_section.dynamic_field_name_to_user_operation_id", "dynamic_field_name_to_user_operation.dynamic_field_name_id"), $JoinRightCond=array("dynamic_field_name_to_user_operation.dynamic_field_name_to_user_operation_id", "dynamic_field_name.dynamic_field_name_id"), $OrderBy="dynamic_field_name_to_user_operation.web_order", $IsDebug=0, $Limit=null );
													if( $sh["ResultNumber"] == 0 ) $Header_HTML.= '<table width="100%" border="0" cellpadding="0" cellspacing="8"><tr><td colspan=3 class="nice_header">'.$DF["web_section"].'</td></tr></table>';
													else
													{
															$Header_HTML.= '<table width="100%" border="0" cellpadding="0" cellspacing="8"><tr><td colspan=3 class="nice_header">'.$DF["web_section"].'</td></tr>';
															while( $X = $this->MoveStep( $sh["Records"] ) )
															{		
																	$field_value = "";
																	$field_value = $this->Select( $OpType="", $SelectedFields=array("dynamic_field_value.dynamic_field_value"), $Tables=array("dynamic_field_name", "dynamic_field_value"), $IsWhere="Y", $Fields=array("dynamic_field_value.table_mapping_index", "dynamic_field_value.dynamic_field_name_id"), $Operation=array("2x="), $Var=array($product_id, $X["dynamic_field_name_id"]), $IsLike=null, $LikeCond=null, $Keyword=null, $IsJoin="Y", $JoinLeftCond=array("dynamic_field_name.dynamic_field_name_id"), $JoinRightCond=array("dynamic_field_value.dynamic_field_name_id"), $OrderBy=null, $IsDebug=0, $Limit=null );
																	
																	if($X["dynamic_real_field_name"]<>"bandwidth_plan")
																	{
																			$Header_HTML.= '<tr><td bgcolor="#F5F5F5" width="30%">'.$X["dynamic_field_web_display"].'</td>';
																			if($X["is_mandatory"]=="Yes") $Header_HTML.= '<TD width="10px"><font color="#FF0000">*&nbsp;</font></TD>';
																			else $Header_HTML.= '<TD width="10px">&nbsp;</TD>';
																			$Header_HTML.= '<td>';
																	}
																	
																	switch( $X["dynamic_field_web_type"] )
																	{
																			case "text": 
																			{ 
																				$Header_HTML.='<input type="text" name="'.$X["dynamic_virtual_field_name"].'" value="'.$field_value["dynamic_field_value"].'" style="width:98%">'; 
																				break; 
																			}//text
																			
																			case "textarea": 
																			{ 
																				$Header_HTML.='<textarea name="'.$X["dynamic_virtual_field_name"].'" style="width:98%">'.$field_value["dynamic_field_value"].'</textarea>'; 
																				break; 
																			}//textarea
																			
																			case "select": 
																			{ 	
																					if($X["dynamic_real_field_name"]=="satellite_id")
																					{
																							if( $sid ) $sel = $this->Select( $OpType="GetResult", $SelectedFields=array("satellite.satellite_id", "satellite.satellite"), $Tables=array("table_mapping_satellite", "satellite"), $IsWhere="Y", $Fields=array("table_mapping_satellite.table_mapping_id", "table_mapping_satellite.table_mapping_index"), $Operation=array("2x="), $Var=array($Table_Mapping_ID, "2"), $IsLike=null, $LikeCond=null,$Keyword=null, $IsJoin="Y", $JoinLeftCond=array("table_mapping_satellite.satellite_id"), $JoinRightCond=array("satellite.satellite_id"), $OrderBy="satellite.satellite", $IsDebug=0 );
																							else $sel = $this->Select( $OpType="GetResult", $SelectedFields=array("satellite.satellite_id", "satellite.satellite"), $Tables=array("table_mapping_satellite", "satellite"), $IsWhere="Y", $Fields=array("table_mapping_satellite.table_mapping_id"), $Operation=array("1x="), $Var=array($Table_Mapping_ID), $IsLike=null, $LikeCond=null,$Keyword=null, $IsJoin="Y", $JoinLeftCond=array("table_mapping_satellite.satellite_id"), $JoinRightCond=array("satellite.satellite_id"), $OrderBy="satellite.satellite", $IsDebug=0 );
																							$Header_HTML.= GenerateList ($SelectName=$X["dynamic_virtual_field_name"], $Results=$sel, $OptionValue="satellite_id", $OptionView="satellite", $Selected="1", $WithEmpty=null, $OnChange="onchange='Load_Packages(\"".$Table_Mapping_ID."\", document.form.sat.value, \"new\", \"".$X["dynamic_virtual_field_name"]."\", \"30%\", \"\");'", $Style="width:98%",$AddOptionValue=null, $AddOptionView=null, $EmptyView=null, $EmptyValue=null);
																					}
																					elseif($X["dynamic_real_field_name"]=="bandwidth_plan")
																					{
																							$Header_HTML.= '<script type="text/javascript">Load_Packages("'.$Table_Mapping_ID.'", "1", "update", "'.$X["dynamic_virtual_field_name"].'", "30%", "'.$field_value["dynamic_field_value"].'");</script>
																							<tr><td colspan=3><div class="blocktitle" id="package"></div>';
																					}
																					else
																					{
																							if($X["note"]<>"")
																							{
																									$m = explode(":", $X["note"]);
																									if( (is_array($m)) && (count($m)>=3) )
																									{
																											if( ($m["3"]) && ($m["4"]) && ($m["5"]) && ($m["6"]) && ($m["7"]) && ($m["8"]) && ($m["9"]) ) $sel = $this->Select( $OpType="GetResult", $SelectedFields=array($m["1"], $m["2"]), $Tables=array($m["0"], $m["7"]), $IsWhere="Y", $Fields=array("table_mapping_satellite.table_mapping_id", $m["3"], $m["5"]), $Operation=array("3x="), $Var=array($Table_Mapping_ID, $m["4"], $m["6"]), $IsLike=null, $LikeCond=null,$Keyword=null, $IsJoin="Y", $JoinLeftCond=array($m["8"]), $JoinRightCond=array($m["9"]), $OrderBy=$m["2"], $IsDebug=0 );
																											else if( ($m["3"]) && ($m["4"]) ) $sel = $this->Select( $OpType="GetResult", $SelectedFields=array($m["1"], $m["2"]), $Tables=array($m["0"]), $IsWhere="Y", $Fields=array($m["3"]), $Operation=array("1x="), $Var=array($m["4"]), $IsLike=null, $LikeCond=null,$Keyword=null, $IsJoin=null, $JoinLeftCond=null, $JoinRightCond=null, $OrderBy=$m["2"], $IsDebug=0 );
																											else $sel = $this->Select( $OpType="GetResult", $SelectedFields=array($m["1"], $m["2"]), $Tables=array($m["0"]), $IsWhere=null, $Fields=null, $Operation=null, $Var=null, $IsLike=null, $LikeCond=null,$Keyword=null, $IsJoin=null, $JoinLeftCond=null, $JoinRightCond=null, $OrderBy=$m["2"], $IsDebug=0 );
																											$Header_HTML.= GenerateList ($SelectName=$X["dynamic_virtual_field_name"], $Results=$sel, $OptionValue=$m["1"], $OptionView=$m["2"], $Selected=$field_value["dynamic_field_value"], $WithEmpty=null, $OnChange=null, $Style="width:98%",$AddOptionValue=null, $AddOptionView=null, $EmptyView=null, $EmptyValue=null);
																									}
																							}
																					}	
																					break; 
																			}//select box
																			
																			case "radio": 
																			{ 	
																				$Header_HTML.='<input type="radio" name="'.$X["dynamic_virtual_field_name"].'" style="width:98%">'; 
																				break; 
					
																			}//radio button
																			
																			case "checkbox": 
																			{ 	
																				$Header_HTML.='<input type="checkbox" name="'.$X["dynamic_virtual_field_name"].'" style="width:98%">'; 
																				break; 
																			}//checkbox
																																	
																			case "date": 
																			{ 	
																					break; 
																			}//calendar																
																	}//fin du switch
																	$Header_HTML.= '</td></tr>';
															}//while
															$Header_HTML.= '</table>';
													}//if
													
													$Header_HTML.= '</div>';
													if($k==$q["ResultNumber"]) $Header_HTML.='</div></div>';
													$k++;
												}//fin du while
										}//il y a des resultats
										break;
							}
							/******************************
							Show information
							******************************/
							case "info":
							{
									$Header_HTML= '<link rel="stylesheet" href="../ZXCVRTYHTDVJ/JS/jquery/drag-drop/jquery-ui.css">
  										<script src="../ZXCVRTYHTDVJ/JS/jquery/drag-drop/jquery-ui.js"></script>
										<style>#sortable > div { float: left; margin-right:2px; text-align:center;} </style>
										<script type="text/javascript">
										function Update_Section_Indexes(a, b, c)
										{
													$.ajax({
														  type: "POST",
														  url: "../ZXCVRTYHTDVJ/Ajax/AJAX_drag_drop.php",
														  cache: false,
														  data: { a:a, b:b, c:c },
														  dataType: "html"
														});
										}
										
										$(function() 
										{
													$("#sortable_section").sortable({
														update: function(event, ui) 
														{
															var order = $(this).sortable("toArray");
															Update_Section_Indexes(order, \''.$Table_Mapping_ID.'\', \''.$Table_ID_Field.'\');
														}});
													$("#sortable_section").disableSelection();
										});
										</script>';
										$q = $this->Select( $OpType="GetResult", $SelectedFields=array("web_section_id", "web_section"), $Tables=array("web_section"), $IsWhere="Y", $Fields=array("table_mapping_id", "table_mapping_index", "user_id"), $Operation=array("3x="), $Var=array($Table_Mapping_ID, $Table_ID_Field, $User_ID), $IsLike=null, $LikeCond=null, $Keyword=null, $IsJoin=null, $JoinLeftCond=null, $JoinRightCond=null, $OrderBy="web_order", $IsDebug=0, $Limit=null );
										if( $q["ResultNumber"] == 0 ) $q = $this->Select( $OpType="GetResult", $SelectedFields=array("web_section_id", "web_section"), $Tables=array("web_section"), $IsWhere="Y", $Fields=array("table_mapping_id", "table_mapping_index", "user_id"), $Operation=array("3x="), $Var=array($Table_Mapping_ID, $Table_ID_Field, "TD"), $IsLike=null, $LikeCond=null, $Keyword=null, $IsJoin=null, $JoinLeftCond=null, $JoinRightCond=null, $OrderBy="web_order", $IsDebug=0, $Limit=null );
										if( $q["ResultNumber"] > 0 )
										{
												$k = 1;
												while( $DF = $this->MoveStep( $q["Records"] ) )
												{
													$Header_HTML.= '<div class="demo"><div id="sortable_section"><div id="'.$DF["web_section_id"].'">';
													
													$sh = $this->Select( $OpType="GetResult", $SelectedFields=array("dynamic_field_name.dynamic_field_name_id", "dynamic_field_name.dynamic_field_web_display", "dynamic_field_name.dynamic_field_web_type", "dynamic_field_name.note"), $Tables=array("dynamic_field_name_to_web_section", "dynamic_field_name_to_user_operation", "dynamic_field_name"), $IsWhere="Y", $Fields=array("dynamic_field_name_to_web_section.web_section_id"), $Operation=array("1x="), $Var=array($DF["web_section_id"]), $IsLike=null, $LikeCond=null, $Keyword=null, $IsJoin="Y", $JoinLeftCond=array("dynamic_field_name_to_web_section.dynamic_field_name_to_user_operation_id", "dynamic_field_name_to_user_operation.dynamic_field_name_id"), $JoinRightCond=array("dynamic_field_name_to_user_operation.dynamic_field_name_to_user_operation_id", "dynamic_field_name.dynamic_field_name_id"), $OrderBy="dynamic_field_name_to_user_operation.web_order", $IsDebug=0, $Limit=null );
													if( $sh["ResultNumber"] == 0 ) $Header_HTML.= '<table width="100%" border="0" cellpadding="0" cellspacing="8"><tr><td colspan=2 class="nice_header">'.$DF["web_section"].'</td></tr></table>';
													else
													{
															$Header_HTML.= '<table width="100%" border="0" cellpadding="0" cellspacing="8"><tr><td colspan=3 class="nice_header">'.$DF["web_section"].'</td></tr>';
															while( $X = $this->MoveStep( $sh["Records"] ) )
															{		
																	$field_value = "";
																	$field_value = $this->Select( $OpType="", $SelectedFields=array("dynamic_field_value.dynamic_field_value"), $Tables=array("dynamic_field_name", "dynamic_field_value"), $IsWhere="Y", $Fields=array("dynamic_field_value.table_mapping_index", "dynamic_field_value.dynamic_field_name_id"), $Operation=array("2x="), $Var=array($product_id, $X["dynamic_field_name_id"]), $IsLike=null, $LikeCond=null, $Keyword=null, $IsJoin="Y", $JoinLeftCond=array("dynamic_field_name.dynamic_field_name_id"), $JoinRightCond=array("dynamic_field_value.dynamic_field_name_id"), $OrderBy=null, $IsDebug=0, $Limit=null );
																	
																	if($X["dynamic_real_field_name"]<>"bandwidth_plan")
																	{
																			$Header_HTML.= '<tr><td bgcolor="#F5F5F5" width="350px">'.$X["dynamic_field_web_display"].'</td>';
																			$Header_HTML.= '<td>';
																	}
																	
																	switch( $X["dynamic_field_web_type"] )
																	{
																			case "text": 
																			{ 
																				$Header_HTML.= $field_value["dynamic_field_value"]; 
																				break; 
																			}//text
																			
																			case "textarea": 
																			{ 
																				$Header_HTML.= $field_value["dynamic_field_value"]; 
																				break; 
																			}//textarea
																			
																			case "select": 
																			{ 	
																					if($X["dynamic_real_field_name"]=="satellite_id")
																					{
																							if( $sid ) $sel = $this->Select( $OpType="", $SelectedFields=array("satellite.satellite"), $Tables=array("table_mapping_satellite", "satellite"), $IsWhere="Y", $Fields=array("table_mapping_satellite.table_mapping_id", "table_mapping_satellite.table_mapping_index"), $Operation=array("2x="), $Var=array($Table_Mapping_ID, "2"), $IsLike=null, $LikeCond=null,$Keyword=null, $IsJoin="Y", $JoinLeftCond=array("table_mapping_satellite.satellite_id"), $JoinRightCond=array("satellite.satellite_id"), $OrderBy="satellite.satellite", $IsDebug=0 );
																							else $sel = $this->Select( $OpType="", $SelectedFields=array("satellite.satellite"), $Tables=array("table_mapping_satellite", "satellite"), $IsWhere="Y", $Fields=array("table_mapping_satellite.table_mapping_id"), $Operation=array("1x="), $Var=array($Table_Mapping_ID), $IsLike=null, $LikeCond=null,$Keyword=null, $IsJoin="Y", $JoinLeftCond=array("table_mapping_satellite.satellite_id"), $JoinRightCond=array("satellite.satellite_id"), $OrderBy="satellite.satellite", $IsDebug=0 );
																							$Header_HTML.=  $sel["satellite"];
																					}
																					elseif($X["dynamic_real_field_name"]=="bandwidth_plan")
																					{
																							$plan = $this->Select( $OpType="", $SelectedFields=array("product_name"), $Tables=array("product"), $IsWhere="Y", $Fields=array("product_id"), $Operation=array("1x="), $Var=array($field_value["dynamic_field_value"]), $IsLike=null, $LikeCond=null,$Keyword=null, $IsJoin=null, $JoinLeftCond=null, $JoinRightCond=null, $OrderBy=null, $IsDebug=0 );
																							$Header_HTML.=  $plan["product_name"];
																					}
																					else
																					{
																							if($X["note"]<>"")
																							{
																									$m = explode(":", $X["note"]);
																									if( (is_array($m)) && (count($m)>=3) )
																									{
																											$sel = $this->Select( $OpType="", $SelectedFields=array($m["2"]), $Tables=array($m["0"]), $IsWhere="Y", $Fields=array($m["1"]), $Operation=array("1x="), $Var=array($field_value["dynamic_field_value"]), $IsLike=null, $LikeCond=null,$Keyword=null, $IsJoin=null, $JoinLeftCond=null, $JoinRightCond=null, $OrderBy=null, $IsDebug=0 );
																											$Header_HTML.= $sel[$m["2"]];
																									}
																							}
																					}	
																					break; 
																			}//select box
																			
																			case "radio": 
																			{ 	
																				$Header_HTML.=''; 
																				break; 
					
																			}//radio button
																			
																			case "checkbox": 
																			{ 	
																				$Header_HTML.=''; 
																				break; 
																			}//checkbox
																																	
																			case "date": 
																			{ 	
																					break; 
																			}//calendar																
																	}//fin du switch
																	$Header_HTML.= '</td></tr>';
															}//while
															$Header_HTML.= '</table>';
													}//if
													
													$Header_HTML.= '</div>';
													if($k==$q["ResultNumber"]) $Header_HTML.='</div></div>';
													$k++;
												}//fin du while
										}//il y a des resultats
										break;
							}
							/******************************
							L'entete de la recherche
							******************************/
							case "Search Header":
							{
										$Header_HTML= '';
										$table_mapping_index="";
										$table_mapping_index=($Table_ID_Field>0)?$Table_ID_Field:"0";
										$sh = $this->Select( $OpType="GetResult", $SelectedFields=array("dynamic_field_name.dynamic_field_name_id", "dynamic_field_name.dynamic_virtual_field_name", "dynamic_field_name.dynamic_real_field_name", "dynamic_field_name.dynamic_field_max_length", "dynamic_field_name.dynamic_field_web_display", "dynamic_field_name.dynamic_field_web_type", "dynamic_field_name.note"), $Tables=array("dynamic_field_name","dynamic_field_name_to_user_operation","user_operation"), $IsWhere="Y", $Fields=array("dynamic_field_name.table_mapping_id", "dynamic_field_name_to_user_operation.user_id", "dynamic_field_name_to_user_operation.table_mapping_index", "user_operation.user_operation"), $Operation=array("4x="), $Var=array($Table_Mapping_ID, $User_ID, $table_mapping_index, $Operation_Type), $IsLike=null, $LikeCond=null, $Keyword=null, $IsJoin="Y", $JoinLeftCond=array("dynamic_field_name.dynamic_field_name_id","dynamic_field_name_to_user_operation.user_operation_id"), $JoinRightCond=array("dynamic_field_name_to_user_operation.dynamic_field_name_id","user_operation.user_operation_id"), $OrderBy="dynamic_field_name_to_user_operation.web_order", $IsDebug=0, $Limit=null );
										if( $sh["ResultNumber"] == 0 ) $sh = $this->Select( $OpType="GetResult", $SelectedFields=array("dynamic_field_name.dynamic_field_name_id", "dynamic_field_name.dynamic_virtual_field_name", "dynamic_field_name.dynamic_real_field_name", "dynamic_field_name.dynamic_field_max_length", "dynamic_field_name.dynamic_field_web_display", "dynamic_field_name.dynamic_field_web_type", "dynamic_field_name.note"), $Tables=array("dynamic_field_name","dynamic_field_name_to_user_operation","user_operation"), $IsWhere="Y", $Fields=array("dynamic_field_name.table_mapping_id", "dynamic_field_name_to_user_operation.user_id", "dynamic_field_name_to_user_operation.table_mapping_index", "user_operation.user_operation"), $Operation=array("4x="), $Var=array($Table_Mapping_ID, "TD", $table_mapping_index, $Operation_Type), $IsLike=null, $LikeCond=null, $Keyword=null, $IsJoin="Y", $JoinLeftCond=array("dynamic_field_name.dynamic_field_name_id","dynamic_field_name_to_user_operation.user_operation_id"), $JoinRightCond=array("dynamic_field_name_to_user_operation.dynamic_field_name_id","user_operation.user_operation_id"), $OrderBy="dynamic_field_name_to_user_operation.web_order", $IsDebug=0, $Limit=null );
										if( $sh["ResultNumber"] > 0 )
										{
												$k = 1;
												$H = '<div class="demo"><div id="sortable" class="ui-state-default">';
												while( $DF = $this->MoveStep( $sh["Records"] ) )
												{
													if( $k == 1 ) $H.= '<div id="'.$DF["dynamic_field_name_id"].'" class="ui-state-default">'.$DF["dynamic_field_web_display"];
													elseif( $k%4 == 0 ) $H.= '<div id="'.$DF["dynamic_field_name_id"].'" class="ui-state-default">'.$DF["dynamic_field_web_display"];
													else $H.= '<div id="'.$DF["dynamic_field_name_id"].'" class="ui-state-default">'.$DF["dynamic_field_web_display"];
													$H.='<br>';
													
													switch( $DF["dynamic_field_web_type"] )
													{
														case "text": 
														{ 
															$H.='<input type="text" name="'.$DF["dynamic_virtual_field_name"].'">'; 
															break; 
														}//text
														
														case "textarea": 
														{ 
															$H.='<textarea name="'.$DF["dynamic_virtual_field_name"].'" style="width:200px"></textarea>'; 
															break; 
														}//textarea
														
														case "select": 
														{ 	
																if($DF["note"]<>"")
																{
																				$m = explode(":", $DF["note"]);
																				if( (is_array($m)) && (count($m)>=3) )
																				{
																						if( ($m["3"]) && ($m["4"]) ) $sel = $this->Select( $OpType="GetResult", $SelectedFields=array($m["1"], $m["2"]), $Tables=array($m["0"]), $IsWhere="Y", $Fields=array($m["3"]), $Operation=array("1x="), $Var=array($m["4"]), $IsLike=null, $LikeCond=null,$Keyword=null, $IsJoin=null, $JoinLeftCond=null, $JoinRightCond=null, $OrderBy=$m["2"], $IsDebug=0 );
																						else $sel = $this->Select( $OpType="GetResult", $SelectedFields=array($m["1"], $m["2"]), $Tables=array($m["0"]), $IsWhere=null, $Fields=null, $Operation=null, $Var=null, $IsLike=null, $LikeCond=null,$Keyword=null, $IsJoin=null, $JoinLeftCond=null, $JoinRightCond=null, $OrderBy=$m["2"], $IsDebug=0 );
																						$H.= GenerateList ($SelectName=$DF["dynamic_virtual_field_name"], $Results=$sel, $OptionValue=$m["1"], $OptionView=$m["2"], $Selected=null, $WithEmpty="Yes", $OnChange=null, $Style="width:200px",$AddOptionValue=null, $AddOptionView=null, $EmptyView="ALL", $EmptyValue="0");
																				}
																}
															break; 
														}//select box
														
														case "radio": 
														{ 	
															if($DF["note"]<>"")
															{
																	$m = explode(":", $DF["note"]);
																	if( (is_array($m)) && (count($m)>0) )
																	{
																			foreach($m as $xx=>$yy)
																			{
																					$H.='<input type="radio" name="'.$DF["dynamic_virtual_field_name"].'" style="width:50%" value="'.$yy.'">'.$yy; 
																			}
																	}
															}
															else $H.='<input type="radio" name="'.$DF["dynamic_virtual_field_name"].'" style="width:98%">'.$DF["dynamic_field_web_display"]; 
															break; 
														}//radio button
														
														case "checkbox": 
														{ 	
															$H.='<input type="checkbox" name="'.$DF["dynamic_virtual_field_name"].'" style="width:98%">'; 
															break; 
														}//checkbox
																												
														case "date": 
														{ 	
																$H.= '<input type="text" name="'.$DF["dynamic_virtual_field_name"].'" id="f_date1" value="'.date("Y-m-d").'" style="width:80%" readonly="readonly"><button id="f_btn1">...</button>';
																break; 
														}//calendar																
													}//fin du switch
													$H.= '</div>';
													$k++;
												}//fin du while
												$Header_HTML.= '<table width="100%" border="0" align="center">'.$H.'</div></div></table>
												<script type="text/javascript">
													  Calendar.setup({
														inputField : "f_date1",
														trigger    : "f_btn1",
														onSelect   : function() { this.hide() },
														dateFormat : "%Y-%m-%d",
													  });
													</SCRIPT>';
										}//il y a des resultats
										break;
							}//Fin de la liste des parametres de la recherche
							/******************************
							L'entete des resultats
							******************************/
							case "Search Result Header":
							{
									if($Table_ID_Field)
									{
											$sh = $this->Select( $OpType="GetResult", $SelectedFields=array("dynamic_field_name.dynamic_field_name_id", "dynamic_field_name.dynamic_real_field_name", "dynamic_field_name.dynamic_field_web_display", "dynamic_field_name.dynamic_field_type", "dynamic_field_name.dynamic_field_web_type", "dynamic_field_name.note"), $Tables=array("dynamic_field_name","dynamic_field_name_to_user_operation"), $IsWhere="Y", $Fields=array("dynamic_field_name.table_mapping_id", "dynamic_field_name_to_user_operation.user_id", "dynamic_field_name_to_user_operation.user_operation_id", "dynamic_field_name_to_user_operation.table_mapping_index"), $Operation=array("4x="), $Var=array($Table_Mapping_ID, $User_ID, "2", $Table_ID_Field), $IsLike=null, $LikeCond=null, $Keyword=null, $IsJoin="Y", $JoinLeftCond=array("dynamic_field_name.dynamic_field_name_id"), $JoinRightCond=array("dynamic_field_name_to_user_operation.dynamic_field_name_id"), $OrderBy="dynamic_field_name_to_user_operation.web_order", $IsDebug=0, $Limit=null );
											if( $sh["ResultNumber"] == 0 ) $sh = $this->Select( $OpType="GetResult", $SelectedFields=array("dynamic_field_name.dynamic_field_name_id", "dynamic_field_name.dynamic_real_field_name", "dynamic_field_name.dynamic_field_web_display", "dynamic_field_name.dynamic_field_type", "dynamic_field_name.dynamic_field_web_type", "dynamic_field_name.note"), $Tables=array("dynamic_field_name","dynamic_field_name_to_user_operation"), $IsWhere="Y", $Fields=array("dynamic_field_name.table_mapping_id", "dynamic_field_name_to_user_operation.user_id", "dynamic_field_name_to_user_operation.user_operation_id", "dynamic_field_name_to_user_operation.table_mapping_index"), $Operation=array("4x="), $Var=array($Table_Mapping_ID, "TD", "2", $Table_ID_Field), $IsLike=null, $LikeCond=null, $Keyword=null, $IsJoin="Y", $JoinLeftCond=array("dynamic_field_name.dynamic_field_name_id"), $JoinRightCond=array("dynamic_field_name_to_user_operation.dynamic_field_name_id"), $OrderBy="dynamic_field_name_to_user_operation.web_order", $IsDebug=0, $Limit=null );
									}
									else
									{
											$sh = $this->Select( $OpType="GetResult", $SelectedFields=array("dynamic_field_name.dynamic_field_name_id", "dynamic_field_name.dynamic_real_field_name", "dynamic_field_name.dynamic_field_web_display", "dynamic_field_name.dynamic_field_type", "dynamic_field_name.dynamic_field_web_type", "dynamic_field_name.note"), $Tables=array("dynamic_field_name","dynamic_field_name_to_user_operation"), $IsWhere="Y", $Fields=array("dynamic_field_name.table_mapping_id", "dynamic_field_name_to_user_operation.user_id","dynamic_field_name_to_user_operation.user_operation_id"), $Operation=array("3x="), $Var=array($Table_Mapping_ID, $User_ID, "2"), $IsLike=null, $LikeCond=null, $Keyword=null, $IsJoin="Y", $JoinLeftCond=array("dynamic_field_name.dynamic_field_name_id"), $JoinRightCond=array("dynamic_field_name_to_user_operation.dynamic_field_name_id"), $OrderBy="dynamic_field_name_to_user_operation.web_order", $IsDebug=0, $Limit=null );
											if( $sh["ResultNumber"] == 0 ) $sh = $this->Select( $OpType="GetResult", $SelectedFields=array("dynamic_field_name.dynamic_field_name_id", "dynamic_field_name.dynamic_real_field_name", "dynamic_field_name.dynamic_field_web_display", "dynamic_field_name.dynamic_field_type", "dynamic_field_name.dynamic_field_web_type", "dynamic_field_name.note"), $Tables=array("dynamic_field_name","dynamic_field_name_to_user_operation"), $IsWhere="Y", $Fields=array("dynamic_field_name.table_mapping_id", "dynamic_field_name_to_user_operation.user_id","dynamic_field_name_to_user_operation.user_operation_id"), $Operation=array("3x="), $Var=array($Table_Mapping_ID, "TD", "2"), $IsLike=null, $LikeCond=null, $Keyword=null, $IsJoin="Y", $JoinLeftCond=array("dynamic_field_name.dynamic_field_name_id"), $JoinRightCond=array("dynamic_field_name_to_user_operation.dynamic_field_name_id"), $OrderBy="dynamic_field_name_to_user_operation.web_order", $IsDebug=0, $Limit=null );
									}
									
									if( $sh["ResultNumber"] > 0 )
									{
												$H2 = array();
												while( $DF = $this->MoveStep( $sh["Records"] ) )
												{
														if( $DF["dynamic_real_field_name"] == $order_by )
														{
															$img = "";
															$img = ($order_dir=="asc")?"down_arrow.png":"up_arrow.png";
															$H1.='<td align="center"><a onclick="javascript: search_clicked(\''.$DF["dynamic_real_field_name"].'\', \''.$order_dir.'\', 1);">'.$DF["dynamic_field_web_display"].'&nbsp;<img src="../admin/templates/images/'.$img.'"></a></td>';
														}
														else $H1.='<td align="center"><a onclick="javascript: search_clicked(\''.$DF["dynamic_real_field_name"].'\', \''.$order_dir.'\', 1);">'.$DF["dynamic_field_web_display"].'</a></td>';
														$H2[] = $DF["dynamic_real_field_name"]."|".$DF["dynamic_field_type"]."|".$DF["dynamic_field_web_type"]."|".$DF["note"]."|".$DF["dynamic_field_name_id"];
												}//fin du while
												$H1.='<td>&nbsp;</td>';
									}//il y a des resusltats
									$Header_HTML = array( $H1, $H2 );
									break;
							}//Fin de l'entete de la recherche
				}//Fin du switch
				return $Header_HTML;
    }	
/************************************************/
} // La fin de la classe Dynamic_Field
?>