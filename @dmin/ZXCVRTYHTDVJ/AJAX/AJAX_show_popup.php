<?php
session_start();
include("../../connexion.php");
function GenerateRandomString($length = 10) 
{    
	return substr(str_shuffle("0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ"), 0, $length);
}
if($_POST["t"]=="loading")
{
	echo '<div class="modal-header">
                    <h5 class="modal-title">Loading...</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
    </div>
	<div class="modal-body">
       <p>Please hold on.</p>
	   <p><img src="icons/loading.gif"></p>
    </div>
    <div class="modal-footer">
       <button type="button" class="btn btn-primary rounded" data-dismiss="modal">Cancel</button>
    </div>';
}
elseif($_POST["t"]=="insert")
{
	switch($_POST["u"])
	{
		case "1":{$title="User";break;}
		case "2":{$title="Client";break;}
		case "3":{$title="Building";break;}
		case "4":{$title="Price";break;}
		case "5":{$title="Product Brand";break;}
		case "6":{$title="Year";break;}
		case "7":{$title="Product Discount";break;}
		case "8":{$title="Client Order";break;}
	}
	echo '<form id="form1" name="form1" role="form" method="post" action="index.php" enctype="multipart/form-data" onSubmit="javascript:return new_record();">
	<input type="hidden" id="t" name="t" value="'.$_POST["u"].'">
	<div class="modal-header">
                    <h5 class="modal-title">New '.$title.'</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
    </div>
	<div class="modal-body">
                    <p><table class="align-middle mb-0 table table-borderless table-striped table-hover" border=0 cellspacing=5 cellpadding=0 width="100%">';
						if($_POST["u"]=="1")
						{
							echo '<tr><td>Full Name</td>
								<td><input type="text" id="f1" name="f1" value="" required></td>
								<td>User Name</td>
								<td><input type="text" id="f2" name="f2" value="" placeholder="Enter username" autocomplete="new-password" required></td>
							</tr>
							<tr><td>Password</td>
								<td><input type="password" id="f3" name="f3" value="" placeholder="Enter password" autocomplete="new-password" required></td>
								<td>Role</td>
								<td><select id="f4" name="f4" required style="width:180px!important;"><option value="0">Admin</option><option value="1">Collector</option></select></td>
							</tr>';
						}//user
						elseif($_POST["u"]=="2")
						{
							echo '<tr><td width="100px">Full Name</td>
								<td width="150px"><input type="text" id="f1" name="f1" value="" required style="width:100%;"></td>
								<td width="100px">Building</td>
								<td width="150px"><select id="f2" name="f2" class="form-control"><option value="0">N/A</option>';
								$q1=$conn->query("SELECT building_id,building from building order by building")->fetchAll(PDO::FETCH_ASSOC);
								if(is_array($q1) && count($q1)>0)
								{
									foreach($q1 as $ind1=>$val1)
									{
										echo '<option value="'.$val1["building_id"].'">'.$val1["building"].'</option>';
									}
								}
								echo '</select></td>
							</tr>
							<tr><td>Floor</td>
								<td><input type="text" id="f3" name="f3" value="" style="width:100%;"></td>
								<td>Price ($)</td>
								<td><select id="f4" name="f4" class="form-control">';
								$q1=$conn->query("SELECT price_id,price,is_default from price where active=1 order by price")->fetchAll(PDO::FETCH_ASSOC);
								if(is_array($q1) && count($q1)>0)
								{
									foreach($q1 as $ind1=>$val1)
									{
										if($val1["is_default"]==1) echo '<option value="'.$val1["price_id"].'" selected>'.$val1["price"].'</option>';
										else echo '<option value="'.$val1["price_id"].'">'.$val1["price"].'</option>';
									}
								}
								echo '</select></td></tr>
								<tr><td>Active</TD>
												<TD><select id="f5" name="f5" class="form-control" required>
												<option value="1">Yes</option>
												<option value="0">No</option>
								</select></TD>
							</tr>';
						}//clients
						elseif($_POST["u"]=="3")
						{
							echo '<TR><TD width="150px">Building Name</td>
									  <TD><input type="text" id="f1" name="f1" style="width:100%" required></TD>
							</TR>';
						}//Building
						elseif($_POST["u"]=="4")
						{
							echo '<tr><td width="150px">Price</td>
										<td width="150px"><input type="text" id="f1" name="f1" value="" required></td>
										<td>&nbsp;</td>
										<td width="150px">Active</TD>
												<TD width="150px"><select id="f2" name="f2" class="form-control" required>
												<option value="">All</option>
												<option value="1">Yes</option>
												<option value="0">No</option>
										</select></TD>
									</tr>
									<tr><td>Default</TD>
												<TD><select id="f3" name="f3" class="form-control" required>
												<option value="">All</option>
												<option value="1">Yes</option>
												<option value="0">No</option>
										</select></TD></tr>';
						}//category
						elseif($_POST["u"]=="5")
						{
							echo '<tr><td>Brand name</td>
								<td><input type="text" id="f1" name="f1" value="" required></td>
							</tr>';
						}//brand
						elseif($_POST["u"]=="6")
						{
							$ny=$date="";
							$date = new DateTime(date("Y-m-d"));
							$date->add(new DateInterval('P1Y'));
							$ny=$date->format('Y');
							echo '<tr><td width="10%">Year</td>
								<td><input type="number" id="f1" name="f1" value="'.$ny.'" min="'.$ny.'" max="'.$ny.'" required></td>
							</tr>
							<tr><td colspan=2>
												<table width="100%" border=0 cellpadding="0">
													<tr><td colspan=13 bgcolor="#0779C3"><strong><font color="#FFFFFF">Months to activate</font></strong></td></tr>';
							$m1=$m2=$m3=$m4=$m5=$m6=$m7=$m8=$m9=$m10=$m11=$m12="";
							$m1="m1";
							$m2="m2";
							$m3="m3";
							$m4="m4";
							$m5="m5";
							$m6="m6";
							$m7="m7";
							$m8="m8";
							$m9="m9";
							$m10="m10";
							$m11="m11";
							$m12="m12";
							echo '<tr bgcolor="#F5F5F5"><th>January</th><th>February</th><th>March</th><th>April</th><th>May</th><th>June</th><th>July</th><th>August</th><th>September</th><th>October</th><th>November</th><th>December</th></tr>
							<tr align=center>
																		<td><input type="checkbox" name="'.$m1.'" value="1" checked=checked></td>
																		<td><input type="checkbox" name="'.$m2.'" value="2"></td>
																		<td><input type="checkbox" name="'.$m3.'" value="3"></td>
																		<td><input type="checkbox" name="'.$m4.'" value="4"></td>
																		<td><input type="checkbox" name="'.$m5.'" value="5"></td>
																		<td><input type="checkbox" name="'.$m6.'" value="6"></td>
																		<td><input type="checkbox" name="'.$m7.'" value="7"></td>
																		<td><input type="checkbox" name="'.$m8.'" value="8"></td>
																		<td><input type="checkbox" name="'.$m9.'" value="9"></td>
																		<td><input type="checkbox" name="'.$m10.'" value="10"></td>
																		<td><input type="checkbox" name="'.$m11.'" value="11"></td>
																		<td><input type="checkbox" name="'.$m12.'" value="12"></td>
							</tr></table></td></tr>';
						}//supplier
						elseif($_POST["u"]=="7")
						{
							echo '<tr><td>Discount (%)</td>
								<TD><input type="number" id="f1" name="f1" value="1" min="1" required></TD>
								<td>Expiry date</td>
								<td><input type="text" id="f2" name="f2" value="" autocomplete="off" required></td>
							</tr>
							<tr><th colspan=4>Please choose the products you want to apply the discount on:</th></tr>
							<tr><td colspan=4><table border=0 cellspacing=0 cellpadding=0 width="100%">
							<tr><td colspan=4><input type="checkbox" id="select-all" name="select-all"> Select all products</td></tr>';
							$q1="";
												$q1=$conn->query("SELECT product_id,product_name from product order by product_name")->fetchAll(PDO::FETCH_ASSOC);
												if(is_array($q1) && count($q1)>0)
												{
													foreach($q1 as $ind1=>$val1)
													{
														if($ind1==0) echo '<tr>';
														echo '<td><input type="checkbox" id="f3" name="f3[]" value="'.$val1["product_id"].'"> '.$val1["product_name"].'</td>';
														if($ind1>0 && $ind1%5==0) echo '</tr><tr>';
													}
												}
												echo '</table></td></tr>';
						}//disocunt
						echo '</table>					
					</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary rounded" data-dismiss="modal">Cancel</button>
                    <input type="submit" class="btn btn-primary rounded" value="Create">
                </div></form>
				
				<script>
				$("#select-all").click(function(event) 
				{   
						if(this.checked) {
							$(":checkbox").each(function() {
								this.checked = true;                        
							});
						} else {
							$(":checkbox").each(function() {
								this.checked = false;                       
							});
						}
					}); 
				</script>';
}//insert
elseif($_POST["t"]=="update")
{
	switch($_POST["u"])
	{
		case "1":{$title="User";break;}
		case "2":{$title="Client User";break;}
		case "3":{$title="Building";break;}
		case "4":{$title="Price";break;}
		case "5":{$title="Product Brand";break;}
		case "6":{$title="Year";break;}
		case "7":{$title="Product Discount";break;}
		case "8":{$title="Client Order";break;}
	}
	echo '<form id="form1" name="form1" role="form" method="post" action="index.php" enctype="multipart/form-data" onSubmit="javascript:return update_record();">
	<input type="hidden" id="t" name="t" value="'.$_POST["u"].'">
	<input type="hidden" id="t" name="abc" value="'.$_POST["abc"].'">
	<div class="modal-header">
                    <h5 class="modal-title">Update '.$title.'</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
    </div>
	<div class="modal-body">
                    <p><table class="align-middle mb-0 table table-borderless table-striped table-hover" border=0 cellspacing=5 cellpadding=0 width="100%">';
						if($_POST["u"]=="1")
						{
							$ex=$exists=$s1=$s2=$s3=$s4="";
							$ex=$conn->prepare("SELECT full_name,username,active,failed_attempts,user_type from ceasar where ceasar_id=:id");
							$ex->execute(['id'=>$_POST["abc"]]);
							$exists=$ex->fetchAll(PDO::FETCH_ASSOC);
							if(is_array($exists) && count($exists)>0)
							{	
								if($exists["0"]["active"]==1) $s1="selected=selected";
								else $s2="selected=selected";
								if($exists["0"]["user_type"]==0) $s3="selected=selected";
								else $s4="selected=selected";
								echo '<tr><td>Full Name</td>
									<td><input type="text" id="f1" name="f1" value="'.$exists["0"]["full_name"].'" required></td>
									<td>User Name</td>
									<td><input type="text" id="f2" name="f2" value="'.$exists["0"]["username"].'" placeholder="Enter username" autocomplete="new-password" required></td>
								</tr>
								<tr><td>Password</td>
									<td><input type="password" id="f3" name="f3" value="" placeholder="Enter password" autocomplete="new-password"></td>
									<td>Active</td>
									<td><select id="f4" name="f4" required style="width:185px!important;">
										<option value="">None</option>
										<option value="1" '.$s1.'>Yes</option>
										<option value="0" '.$s2.'>No</option>
									</select></td>
								</tr>
								<tr><td>Role</td>
									<td><select id="f5" name="f5" required style="width:180px!important;"><option value="0" '.$s3.'>Admin</option><option value="1" '.$s4.'>Collector</option></select></td></tr>';
							}
						}//user
						elseif($_POST["u"]=="2")
						{
							$ex=$exists=$s1=$s2="";
							$ex=$conn->prepare("SELECT full_name,building_id,floor,price_id,active from client where client_id=:id");
							$ex->execute(['id'=>$_POST["abc"]]);
							$exists=$ex->fetchAll(PDO::FETCH_ASSOC);
							if(is_array($exists) && count($exists)>0)
							{	
								if($exists["0"]["active"]==1) $s1="selected=selected";
								else $s2="selected=selected";
								echo '<tr><td width="100px">Full Name</td>
									<td width="150px"><input type="text" id="f1" name="f1" value="'.$exists["0"]["full_name"].'" required style="width:100%;"></td>
									<td width="100px">Building</td>
									<td width="150px"><select id="f2" name="f2" class="form-control"><option value="0">N/A</option>';
									$q1=$conn->query("SELECT building_id,building from building order by building")->fetchAll(PDO::FETCH_ASSOC);
									if(is_array($q1) && count($q1)>0)
									{
										foreach($q1 as $ind1=>$val1)
										{
											if($val1["building_id"]==$exists["0"]["building_id"]) echo '<option value="'.$val1["building_id"].'" selected>'.$val1["building"].'</option>';
											else echo '<option value="'.$val1["building_id"].'">'.$val1["building"].'</option>';
										}
									}
									echo '</select></td>
								</tr>
								<tr><td>Floor</td>
									<td><input type="text" id="f3" name="f3" value="'.$exists["0"]["floor"].'" style="width:100%;"></td>
									<td>Price ($)</td>
									<td><select id="f4" name="f4" class="form-control">';
									$q1=$conn->query("SELECT price_id,price from price where active=1 order by price")->fetchAll(PDO::FETCH_ASSOC);
									if(is_array($q1) && count($q1)>0)
									{
										foreach($q1 as $ind1=>$val1)
										{
											if($val1["price_id"]==$exists["0"]["price_id"]) echo '<option value="'.$val1["price_id"].'" selected>'.$val1["price"].'</option>';
											else echo '<option value="'.$val1["price_id"].'">'.$val1["price"].'</option>';
										}
									}
									echo '</select></td></tr>
									<tr><td>Active</TD>
													<TD><select id="f5" name="f5" class="form-control" required>
													<option value="1" '.$s1.'>Yes</option>
													<option value="0" '.$s2.'>No</option>
									</select></TD>
								</tr>';
							}
						}//clients
						elseif($_POST["u"]=="3")
						{
							$ex=$exists="";
							$ex=$conn->prepare("SELECT building from building where building_id=:id");
							$ex->execute(['id'=>$_POST["abc"]]);
							$exists=$ex->fetchAll(PDO::FETCH_ASSOC);
							if(is_array($exists) && count($exists)>0)
							{
									if($exists["0"]["active"]==1) $s1="selected=selected";
									else $s2="selected=selected";
									echo '<TR>
												<TD width="150px">Building Name</td>
												<TD><input type="text" id="f1" name="f1" style="width:100%" value="'.$exists["0"]["building"].'" required></TD>
												<td>Active</TD>
												<TD><select id="f2" name="f2" class="form-control" required>
												<option value="">All</option>
												<option value="1" '.$s1.'>Yes</option>
												<option value="0" '.$s2.'>No</option>
												</select></TD>		
				  					  </TR>';
							}
						}//building
						elseif($_POST["u"]=="4")
						{
							$ex=$exists=$s1=$s2=$s3=$s4="";
							$ex=$conn->prepare("SELECT price,active,is_default from price where price_id=:id");
							$ex->execute(['id'=>$_POST["abc"]]);
							$exists=$ex->fetchAll(PDO::FETCH_ASSOC);
							if(is_array($exists) && count($exists)>0)
							{
									if($exists["0"]["active"]==1) $s1="selected=selected";
									else $s2="selected=selected";
									if($exists["0"]["is_default"]==1) $s3="selected=selected";
									else $s4="selected=selected";
									echo '<tr><td width="150px">Price</td>
										<td width="150px"><input type="text" id="f1" name="f1" value="'.$exists["0"]["price"].'" required></td>
										<td>&nbsp;</TD>
										<td width="150px">Active</TD>
												<TD width="150px"><select id="f2" name="f2" class="form-control" required>
												<option value="">All</option>
												<option value="1" '.$s1.'>Yes</option>
												<option value="0" '.$s2.'>No</option>
										</select></TD>
									</tr>
									<tr><td>Default</TD>
												<TD><select id="f3" name="f3" class="form-control" required>
												<option value="">All</option>
												<option value="1" '.$s3.'>Yes</option>
												<option value="0" '.$s4.'>No</option>
										</select></TD></tr>';
							}
						}//price
						elseif($_POST["u"]=="5")
						{
							$ex=$exists=$s1=$s2="";
							$ex=$conn->prepare("SELECT brand,active from brand where brand_id=:id");
							$ex->execute(['id'=>$_POST["abc"]]);
							$exists=$ex->fetchAll(PDO::FETCH_ASSOC);
							if(is_array($exists) && count($exists)>0)
							{
									if($exists["0"]["active"]==1) $s1="selected=selected";
									else $s2="selected=selected";
									echo '<TR>
												<TD width="150px">Brand Name</td>
												<TD><input type="text" id="brand-f1" name="brand-f1" style="width:100%" value="'.$exists["0"]["brand"].'" required></TD>
												<td>Active</TD>
												<TD><select id="brand-f2" name="brand-f2" class="form-control" required>
												<option value="">All</option>
												<option value="1" '.$s1.'>Yes</option>
												<option value="0" '.$s2.'>No</option>
												</select></TD>
				  					  </TR>';								   
							}
						}//brand
						elseif($_POST["u"]=="6")
						{
							$ex=$exists=$x=$s1=$s2="";
							$ex=$conn->prepare("SELECT year,active from year where year_id=:id");
							$ex->execute(['id'=>$_POST["abc"]]);
							$exists=$ex->fetchAll(PDO::FETCH_ASSOC);
							if(is_array($exists) && count($exists)>0)
							{
									if($exists["0"]["active"]==1) $s1="selected=selected";
									else $s2="selected=selected";
									$x=$conn->query("select mnt,newest from month where year_id=".$_POST["abc"])->fetchAll(PDO::FETCH_ASSOC);
									if(is_array($x) && count($x)>0)
									{
										$active_months=array();
										foreach($x as $v)
										{
											$active_months[$v["mnt"]]=$v["mnt"];
										}
									}
									echo '<TR>
												<TD width="150px">Year</td>
												<td><input type="number" id="f1" name="f1" value="'.$exists["0"]["year"].'"" required></td>
												<td>Active</TD>
												<TD><select id="f2" name="f2" class="form-control" required>
												<option value="">All</option>
												<option value="1" '.$s1.'>Yes</option>
												<option value="0" '.$s2.'>No</option>
												</select></TD>
				  					  </TR>
									  <tr><td colspan=5>
												<table width="100%" border=0 cellpadding="0">
													<tr><td colspan=13 bgcolor="#0779C3"><strong><font color="#FFFFFF">Months to activate</font></strong></td></tr>';
										$m1=$m2=$m3=$m4=$m5=$m6=$m7=$m8=$m9=$m10=$m11=$m12=$c1=$c2=$c3=$c4=$c5=$c6=$c7=$c8=$c9=$c10=$c11=$c12=$d1=$d2=$d3=$d4=$d5=$d6=$d7=$d8=$d9=$d10=$d11=$d12="";
										$m1="m1";
										$m2="m2";
										$m3="m3";
										$m4="m4";
										$m5="m5";
										$m6="m6";
										$m7="m7";
										$m8="m8";
										$m9="m9";
										$m10="m10";
										$m11="m11";
										$m12="m12";
										if(array_key_exists(1,$active_months)) { $c1="checked=checked";$d1="disabled";}
										if(array_key_exists(2,$active_months)) { $c2="checked=checked";$d2="disabled";}
										if(array_key_exists(3,$active_months)) { $c3="checked=checked";$d3="disabled";}
										if(array_key_exists(4,$active_months)) { $c4="checked=checked";$d4="disabled";}
										if(array_key_exists(5,$active_months)) { $c5="checked=checked";$d5="disabled";}
										if(array_key_exists(6,$active_months)) { $c6="checked=checked";$d6="disabled";}
										if(array_key_exists(7,$active_months)) { $c7="checked=checked";$d7="disabled";}
										if(array_key_exists(8,$active_months)) { $c8="checked=checked";$d8="disabled";}
										if(array_key_exists(9,$active_months)) { $c9="checked=checked";$d9="disabled";}
										if(array_key_exists(10,$active_months)) { $c10="checked=checked";$d10="disabled";}
										if(array_key_exists(11,$active_months)) { $c11="checked=checked";$d11="disabled";}
										if(array_key_exists(12,$active_months)) { $c12="checked=checked";$d12="disabled";}
										
										echo '<tr bgcolor="#F5F5F5"><th>January</th><th>February</th><th>March</th><th>April</th><th>May</th><th>June</th><th>July</th><th>August</th><th>September</th><th>October</th><th>November</th><th>December</th></tr>
										<tr align=center>
																					<td><input type="checkbox" name="'.$m1.'" value="1" '.$c1.' '.$d1.'></td>
																					<td><input type="checkbox" name="'.$m2.'" value="2" '.$c2.' '.$d2.'></td>
																					<td><input type="checkbox" name="'.$m3.'" value="3" '.$c3.' '.$d3.'></td>
																					<td><input type="checkbox" name="'.$m4.'" value="4" '.$c4.' '.$d4.'></td>
																					<td><input type="checkbox" name="'.$m5.'" value="5" '.$c5.' '.$d5.'></td>
																					<td><input type="checkbox" name="'.$m6.'" value="6" '.$c6.' '.$d6.'></td>
																					<td><input type="checkbox" name="'.$m7.'" value="7" '.$c7.' '.$d7.'></td>
																					<td><input type="checkbox" name="'.$m8.'" value="8" '.$c8.' '.$d8.'></td>
																					<td><input type="checkbox" name="'.$m9.'" value="9" '.$c9.' '.$d9.'></td>
																					<td><input type="checkbox" name="'.$m10.'" value="10" '.$c10.' '.$d10.'></td>
																					<td><input type="checkbox" name="'.$m11.'" value="11" '.$c11.' '.$d11.'></td>
																					<td><input type="checkbox" name="'.$m12.'" value="12" '.$c12.' '.$d12.'></td>
										</tr></table></td></tr>';								   
							}
						}//supplier
						elseif($_POST["u"]=="7")
						{
							$ex=$exists=$s1=$s2="";
							$ex=$conn->prepare("SELECT * from product_discount where product_discount_id=:id");
							$ex->execute(['id'=>$_POST["abc"]]);
							$exists=$ex->fetchAll(PDO::FETCH_ASSOC);
							if(is_array($exists) && count($exists)>0)
							{	
								if($exists["0"]["active"]==1 || strtotime($exists["0"]["expiry_date"])>=strtotime(date("Y-m-d G:i:s"))) $s1="selected=selected";
								else $s2="selected=selected";
								echo '<tr><td>Product name</td>
								<td><select id="f1" name="f1" class="form-control" required style="width:185px!important;">
												<option value="">All</option>';
												$q1="";
												$q1=$conn->query("SELECT product_id,product_name from product order by product_name")->fetchAll(PDO::FETCH_ASSOC);
												if(is_array($q1) && count($q1)>0)
												{
													foreach($q1 as $ind1=>$val1)
													{
														if($val1["product_id"]==$exists["0"]["product_id"]) echo '<option value="'.$val1["product_id"].'" selected=selected>'.$val1["product_name"].'</option>';
														else echo '<option value="'.$val1["product_id"].'">'.$val1["product_name"].'</option>';
													}
												}
											echo '</select></td>
										<td>Discount (%)</td>
										<TD><input type="number" id="f2" name="f2" value="'.$exists["0"]["discount"].'" min="1" required></TD>
									</tr>
									<tr><td>Old price</td>
										<TD><input type="number" id="f3" name="f3" value="'.$exists["0"]["old_price"].'" min="1" required></TD>
										<td>New price</td>
										<TD><input type="number" id="f4" name="f4" value="'.$exists["0"]["new_price"].'" required></TD>
									</tr>
									<tr><td>Expiry date</td>
										<td><input type="text" id="f5" name="f5" value="'.$exists["0"]["expiry_date"].'" autocomplete="off" required></td>
										<td>Active</TD>
										<TD><select id="f6" name="f6" class="form-control" required style="width:185px!important;">
												<option value="">All</option>
												<option value="1" '.$s1.'>Yes</option>
												<option value="0" '.$s2.'>No</option>
										</select></TD>
									</tr>';
							}
						}//promotions
						elseif($_POST["u"]=="8")
						{
							$ex=$exists=$s1=$s2=$s3=$s4=$s5=$b=$b1=$c=$COD=$CS="";
							$ex=$conn->prepare("SELECT * from client_order,client,country,country_city where client_order.client_id=client.client_id AND client.country_id=country.country_id AND client.country_city_id=country_city.country_city_id AND client_order.client_order_id=:id");
							$ex->execute(['id'=>$_POST["abc"]]);
							$exists=$ex->fetchAll(PDO::FETCH_ASSOC);
							if(is_array($exists) && count($exists)>0)
							{
								$b=$conn->prepare("SELECT * from client_order_details,product where client_order_details.product_id=product.product_id AND client_order_details.client_order_id=:id");
								$b->execute(['id'=>$exists["0"]["client_order_id"]]);
								$c=$b->fetchAll(PDO::FETCH_ASSOC);
								
								$b1=$conn->prepare("select client_shipping_address.full_name,client_shipping_address.address,client_shipping_address.street,client_shipping_address.phone,client_shipping_address.mobile,client_shipping_address.email,country.country,country_city.city from client_shipping_address,country,country_city where client_shipping_address.country_id=country.country_id AND client_shipping_address.country_city_id=country_city.country_city_id AND client_shipping_address.client_shipping_address_id=:id");
								$b1->execute(['id'=>$exists["0"]["client_shipping_address_id"]]);
								$CS=$b1->fetchAll(PDO::FETCH_ASSOC);
								
								if($exists["0"]["status"]=="Not paid") $s1="selected=selected";
								elseif($exists["0"]["status"]=="Paid") $s2="selected=selected";
								elseif($exists["0"]["status"]=="Shipped") $s3="selected=selected";
								elseif($exists["0"]["status"]=="Delivered") $s4="selected=selected";
								elseif($exists["0"]["status"]=="Canceled") $s5="selected=selected";
								echo '<tr><td>Status</td>
								<td><select id="f1" name="f1" class="form-control" required>
										<option value="Not paid" '.$s1.'>Not Paid</option>
										<option value="Paid" '.$s2.'>Paid</option>
										<option value="Shipped" '.$s3.'>Shipped</option>
										<option value="Delivered" '.$s4.'>Delivered</option>
										<option value="Canceled" '.$s5.'>Canceled</option>
									</select></td>
									<td>DHL Tracking Number</td>
										<td><input type="text" id="f2" name="f2" value="'.$exists["0"]["tracking_number"].'" autocomplete="off"></td>
								</tr></table>';
								if($exists["0"]["country"]=="Lebanon")
								{
									echo '<table border=0 cellspacing=0 cellpadding=5 width="100%">
											<tr><td colspan=2><h4>Cart Summary</h4></td></tr>
											<tr><td>Sub Total</td><td>'.$exists["0"]["subtotal"].' USD</td></tr>
											<tr><td>Delivery Fees In Lebanon</td><td>'.$exists["0"]["shipping_fees"].' USD</td></tr>
											<tr><th>Total</th><td><b>'.$exists["0"]["total"].' USD</b></td></tr>
											<tr><th>Payment Method</th><td><b>Cash on delivery (COD)</b></td></tr>
									</table>';
								}//Lebanon
								else
								{
									echo '<table border=0 cellspacing=0 cellpadding=5 width="100%">
											<tr><td colspan=2><h4>Cart Summary</h4></td></tr>
											<tr><td>Sub Total</td><td>'.$exists["0"]["subtotal"].' USD</td></tr>
											<tr><td>Shipping Fees</td><td>'.$exists["0"]["shipping_fees"].' USD</td></tr>
											<tr><td>Estimated Delivery Date</td><td>'.$exists["0"]["estimated_delivery_date"].' UTC/GMT</td></tr>
											<tr><th>Total</th><td><b>'.$CO["total"].' USD</b></td></tr>
											<tr><th>Payment Method</th><td><b>Debit/credit card</b></td></tr>
									</table>';
								}//not Lebanon
								
								echo '<table border=0 cellspacing=2 cellpadding=2 width="100%">
									<tr><td colspan=3><hr></hr></td></tr>
									<tr><td colspan=3><h4>Cart Details</h4></td></tr>
									<tr><th>Product Name</th>
										<th>Qty</th>
										<th>Price</th>
									</tr>';
									if(is_array($c) && count($c)>0)
									{
										foreach($c as $ind=>$COD)
										{
											$pic=$product=$p=$pr=$ppc="";
											$p=$conn->prepare("select product_picture from product_picture where product_id=:id AND main=1");
											$p->execute(['id'=>$COD["product_id"]]);
											$pr=$p->fetchAll(PDO::FETCH_ASSOC);
											if(count($pr)==0) $pic="https://sensuessentials.com/templates/images/not_available.png"; 
											else $pic="https://sensuessentials.com/templates/images/products/".$pr["0"]["product_picture"];
											echo '<tr><td><a href="https://sensuessentials.com/index.php?p='.GenerateRandomString().'an'.GenerateRandomString().'&action=show&id='.$COD["product_id"].'"><img src="'.$pic.'" alt="'.$pic.'" width="45px" height="45px"> '.$COD["product_name"].'</a></td>
												<td>'.$COD["qty"].'</td>
												<td>'.$COD["price"].'</td>
											</tr>
											<tr><td colspan=3>';
													$pc=$PR="";
													$pc=$conn->query("SELECT client_order_attribute.qty,product_attribute.description from client_order_attribute,product_attribute where client_order_attribute.attribute_value=product_attribute.attribute_value and client_order_attribute.client_order_details_id='".$COD["client_order_details_id"]."'")->fetchAll(PDO::FETCH_ASSOC);
													if(is_array($pc) && count($pc)>0)
													{
														$i=1;
														foreach($pc as $pind=>$PR)
														{
															$sep="";
															$sep=($i<count($pc))?" | ":"";
															echo "[".$PR["description"].', qty: '.$PR["qty"]."]&nbsp;".$sep;
															$i++;
														}
													}
													echo '</td></tr>
													<tr><td colspan=3><hr width="100%"></td></tr>';
										}
										echo '</td></tr>
										<tr><td colspan=4><hr></hr></td></tr>
										</table>
										
										<table border=0 cellspacing=2 cellpadding=2 width="100%">
										<tr><td colspan=4><h4>Billing Address</h4></td></tr>
										<tr><th width="15%">Full Name</th>
											<td>'.$exists["0"]["full_name"].'</td>
											<th width="15%">Country</th>
											<td>'.$exists["0"]["country"].'</td>
										</tr>
										<tr><th>State/City</th>
											<td>'.$exists["0"]["city"].'</td>
											<th>Street</th>
											<td>'.$exists["0"]["street"].'</td>
										</tr>
										<tr><th>Address</th>
											<td>'.$exists["0"]["address"].'</td>
											<th>Phone</th>
											<td>'.$exists["0"]["phone"].'</td>
										</tr>
										<tr><th>Mobile</th>
											<td>'.$exists["0"]["mobile"].'</td>
											<th>Email Address</th>
											<td>'.$exists["0"]["email"].'</td>
										</tr>
										<tr><td colspan=4><hr></hr></td></tr>
										</table>
										
										<table border=0 cellspacing=2 cellpadding=2 width="100%">
										<tr><td colspan=4><h4>Shipping Address</h4></td></tr>';
										if(is_array($CS) && count($CS)>0)
										{
											echo '<tr><th width="15%">Full Name</th>
													<td>'.$CS["0"]["full_name"].'</td>
													<th width="15%">Country</th>
													<td>'.$CS["0"]["country"].'</td>
												</tr>
												<tr><th>State/City</th>
													<td>'.$CS["0"]["city"].'</td>
													<th>Street</th>
													<td>'.$CS["0"]["street"].'</td>
												</tr>
												<tr><th>Address</th>
													<td>'.$CS["0"]["address"].'</td>
													<th>Phone</th>
													<td>'.$CS["0"]["phone"].'</td>
												</tr>
												<tr><th>Mobile</th>
													<td>'.$CS["0"]["mobile"].'</td>
													<th>Email Address</th>
													<td>'.$CS["0"]["email"].'</td>
												</tr>';	
										}
										echo '</table>';
									}
							}
						}//orders
						echo '</table>
					</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary rounded" data-dismiss="modal">Cancel</button>
                    <input type="submit" class="btn btn-primary rounded" value="Update" onClick="javascript: if(document.form1.f1.value==\'Shipped\' || document.form1.f1.value==\'Delivered\'){send_email(1,'.$_POST["abc"].');};">
                </div></form>';
}//update
elseif($_POST["t"]=="d1" || $_POST["t"]=="d2")
{
	$t1="";
	if($_POST["t"]=="d1") $t1="disable";
	elseif($_POST["t"]=="d2") $t1="delete";
	switch($_POST["u"])
	{
		case "1":{$title="Admin User";break;}
		case "2":{$title="Client";break;}
		case "3":{$title="Building";break;}
		case "4":{$title="Price";break;}
		case "5":{$title="Product Brand";break;}
		case "6":{$title="Year";break;}
		case "7":{$title="Product Discount";break;}
		case "8":{$title="Client Order";break;}
	}
	echo '<div class="modal-header">
                    <h5 class="modal-title">'.ucfirst($t1).' '.$title.'</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
    </div>
	<div class="modal-body">
       <p>Are you sure you want to '.$t1.' this '.strtolower($title).'?</p></font>
    </div>
    <div class="modal-footer">
	<button type="button" class="btn btn-primary rounded" onClick="javascript: cancel_record(\''.$_POST["t"].'\','.$_POST["abc"].','.$_POST["u"].');">Yes</button>
    <button type="button" class="btn btn-primary rounded" data-dismiss="modal">No</button>
    </div>';
}
elseif($_POST["t"]=="import")
{
	echo '<form id="form1" name="form1" role="form" method="post" action="index.php" enctype="multipart/form-data" onSubmit="javascript:return import_clients();">
	<div class="modal-header">
                    <h5 class="modal-title">Import Clients</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
    </div>
	<div class="modal-body">
						<table id="table1" border=0 cellspacing=0  cellpadding=0 width="100%" style="border-collapse:separate;border-spacing:0 5px;">
													<tr><th width="10%">CSV File:</th>
														   <td><input type="file" name="csv_file" id="csv_file" style="width:100%;"></td>
													</tr>
													<tr><td colspan=2>Please make sure that the fields of the CSV file are in the following order:</td></tr>
													<tr><td colspan=2><table id="import_fields" border=1 cellspacing=0 cellpadding=0 width="100%" style="text-align:center!important;"><tr><th>Client Name</th><th>Building Name</th><th>Floor</th><th>Price (in $)</th></table></td></tr>
					</table></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary rounded" data-dismiss="modal">Cancel</button>
                    <input type="submit" class="btn btn-primary rounded" value="Import">
                </div></form>';
}//import
?>