<?php
session_start();
include("connexion.php");
$order_nb=0;
$order_dir="asc";
$title=$export_title="";
switch($t)
{
	case "1":{$order_nb=1;$order_dir="asc";$add="user";$title="Admin Users";$export_title="List of admin users";break;}
	case "2":{$order_nb=1;$order_dir="asc";$add="client";$title="Clients";$export_title="List of clients";break;}
	case "3":{$order_nb=1;$order_dir="asc";$add="building";$title="Buildings";$export_title="List of buildings";break;}
	case "4":{$order_nb=1;$order_dir="asc";$add="price";$title="Prices";$export_title="List of prices";break;}
	case "5":{$order_nb=1;$order_dir="asc";$add="supplier";$title="Suppliers";$export_title="List of product suppliers";break;}
	case "6":{$order_nb=1;$order_dir="asc";$add="year";$title="Years";$export_title="List of years";break;}
	case "7":{$order_nb=0;$order_dir="desc";$title="Monthly Reports";$export_title="Monthly reports";break;}
}
echo '<link rel="stylesheet" type="text/css" href="ZXCVRTYHTDVJ/JS/datetime-picker/jquery.datetimepicker.css"/ >
<link href="ZXCVRTYHTDVJ/JS/jquery/datatables/datatables.min.css" rel="stylesheet"/>
<script language="JavaScript" type="text/javascript">
function load_results()
{
		event.preventDefault();
		$("#loading-image").hide();
		$("#loading-image").show();
		var formValues=$("#search_form").serialize();
		$.ajax({
				type: "POST",
				url: "ZXCVRTYHTDVJ/AJAX/AJAX_search.php",
				cache: false,
				data: { t:'.$t.',fields:formValues },
				dataType: "html"
		})
		.done(function( html ) 
		{
			$(document).ready(function ()
			{
				$.getScript("ZXCVRTYHTDVJ/JS/popup/css/bootstrap.min.css").done(function( script, textStatus ){});
				$.getScript("ZXCVRTYHTDVJ/JS/popup/js/bootstrap.bundle.min.js").done(function( script, textStatus ){});
				$.getScript("ZXCVRTYHTDVJ/JS/jquery/datatables/datatables.min.js").done(function( script, textStatus )
				{
						$("#example thead tr")
							.clone(true)
							.addClass("filters")
							.appendTo("#example thead");
					 
						$("#example").DataTable( {
							destroy: true,
							"paging": true,
							"pageLength": 100,
							"lengthMenu": [
								[10, 25, 50, -1],
								[10, 25, 50, "All"],
							],
							responsive: false,
							"order":[['.$order_nb.',"'.$order_dir.'"]],
							dom: "Bfrtip",
							buttons: [
								"copy",
								{
									extend: "excelHtml5",
									title: "'.$export_title.'",
									exportOptions: 
									{
										columns: \':gt(0)\' 
									}
								},
								{
									extend: "csvHtml5",
									title: "'.$export_title.'",
									exportOptions: 
									{
										columns: \':gt(0)\' 
									}
								},
								"pdf", "print", "colvis"
							],
							orderCellsTop: true,
							initComplete: function () 
							{
								$("#loading-image").hide();
								var api = this.api();
								api
									.columns()
									.eq(0)
									.each(function (colIdx) 
									{
										var cell = $(".filters th").eq(
											$(api.column(colIdx).header()).index()
										);
										var title = $(cell).text();
										$(cell).html(\'<input type="text" placeholder="\'+title+\'" style="width:90%!important;">\');
					 
										$("input", $(".filters th").eq($(api.column(colIdx).header()).index()))
											.off("keyup change")
											.on("change", function (e) 
											{
												$(this).attr("title", $(this).val());
												var regexr = "({search})"; 
												
												var cursorPosition = this.selectionStart;
												api
													.column(colIdx)
													.search(
														this.value != ""
															? regexr.replace("{search}", "(((" + this.value + ")))")
															: "",
														this.value != "",
														this.value == ""
													)
													.draw();
											})
											.on("keyup", function (e) 
											{
												e.stopPropagation();
												$(this).trigger("change");
												$(this)
													.focus()[0]
													.setSelectionRange(cursorPosition, cursorPosition);
											});
									});
							},
						} );
				});
			});
			$("#search_result").empty();
			$("#search_result").append( html );
			if(html=="No Results Found.") { $("#loading-image").hide(); }
		});
}
function new_record(nb)
{
		event.preventDefault();
		var fields=new FormData($("#form1")[0]);
		$.ajax({
				type: "POST",
				url: "ZXCVRTYHTDVJ/AJAX/AJAX_insert.php",
				cache: false,
				data:fields,
				contentType: false,
				processData: false,
				dataType: "html"
			})
			.done(function(html) 
			{
				if(html=="1") 
				{
					$("#login_modal").modal("toggle");
					alert("The new '.$add.' has been created.");
				}
				else 
				{
					alert(html);
				}
			})
			.fail(function(html) 
			{
				alert("There was an error. Please try again.");
			});
			return false;
}
function update_record()
{
		event.preventDefault();
		var fields=new FormData($("#form1")[0]);
		$.ajax({
				type: "POST",
				url: "ZXCVRTYHTDVJ/AJAX/AJAX_edit.php",
				cache: false,
				data:fields,
				contentType: false,
				processData: false,
				dataType: "html"
			})
			.done(function(html) 
			{
				if(html=="1") 
				{
					$("#login_modal").modal("toggle");
					alert("The '.$add.' has been updated.");
					load_results();
				}
				else alert(html);
			});
			return false;
}
function cancel_record(op,f0,f1)
{
	var res="";
	res=$.ajax({
		type: "POST",
		url: "ZXCVRTYHTDVJ/AJAX/AJAX_disable_record.php",
		cache: false,
		data: { op:op,id:f0,t:f1,v:"|CPJTNRKI77834cdfdf" },
		dataType: "html",
		async: false,
		success: function(data) 
		{
			result = data;
		}	
	}).responseText;
	if(res=="1") 
	{
		$("#login_modal").modal("toggle");
		if(op=="d1") alert("This record has been disabled.");
		else if(op=="d2") alert("This record has been deleted.");
		load_results();
	}
	else
	{
		if(op=="d1") alert("This record has not been disabled. Please try again later.");
		else if(op=="d2") alert("This record has not been deleted. Please try again later.");
	}
}
function import_clients()
{
		event.preventDefault();
		var fields=new FormData($("#form1")[0]);
		fields.append("file", $("#csv_file")[0].files[0]);
		$.ajax({
				type: "POST",
				url: "ZXCVRTYHTDVJ/AJAX/AJAX_import.php",
				cache: false,
				data:fields,
				contentType: false,
				processData: false,
				dataType: "html"
			})
			.done(function(html) 
			{
				if(html=="1") 
				{
					$("#login_modal").modal("toggle");
					alert("The clients have been imported.");
				}
				else 
				{
					alert("The imported has failed (one or more records). Please try again.");
				}
			})
			.fail(function(html) 
			{
				alert("There was an error. Please try again.");
			});
			return false;
}
load_results();
</script>

<section class="content-header">
<div class="container-fluid">
<div class="row mb-2">
<div class="col-sm-6">
<h1>Search '.$title.'</h1>
</div>
<div class="col-sm-6">
<ol class="breadcrumb float-sm-right">
<li class="breadcrumb-item"><a href="#">Home</a></li>
<li class="breadcrumb-item active">'.$title.'</li>
</ol>
</div>
</div>
</div>
</section>

<section class="content">
<div class="container-fluid">
<div class="row">
<div class="col-12">
<div class="card">
<div class="card-body">
<form id="search_form" name="search_form" method="post" action="index.php">
<table class="align-middle mb-0 table table-borderless table-striped table-hover" border=0 cellspacing=5 cellpadding=0 width="100%">
	<tr><td colspan=6>';
	if($t<>7) echo '<button type="button" class="btn btn-primary float-left" onClick="javascript: show_popup(\'insert\',\''.$t.'\',\'0\',\'\');"><i class="fas fa-plus"></i> Add New</button>';
	if($t==2) echo '<button type="button" class="btn btn-primary float-left" onClick="javascript: show_popup(\'import\',1,\'0\',\'\');" style="margin-left:10px!important;"><i class="fas fa-plus"></i> Import Clients</button>';
	echo '</td></tr>';
	if($t==1)
	{
		echo '<tr><th>Full Name</th>
			<th>User Name</th>
			<th>Active</th>
		</tr>
		<tr align="center"><td><input type="text" id="user-f1" name="user-f1" class="form-control" placeholder="Full Name"></td>
			<td><input type="text" id="user-f2" name="user-f2" class="form-control" placeholder="User Name"></td>
			<td><select id="user-f3" name="user-f3" class="form-control">
				<option value="">All</option>
				<option value="1">Yes</option>
				<option value="0">No</option>
			</select></td>
		</tr>';
	}//admin users
	elseif($t==2)
	{
		echo '<tr><th>Full Name</th>
			 <th>Building</th>
			 <th>Price</th>
			<th>Active</th>
		</tr>
		<tr align="center"><td><input type="text" id="client-f1" name="client-f1" class="form-control" placeholder="Full Name"></td>
			<td><select id="client-f2" name="client-f2" class="form-control"><option value="">All</option>';
								$q1=$conn->query("SELECT building_id,building from building order by building")->fetchAll(PDO::FETCH_ASSOC);
								if(is_array($q1) && count($q1)>0)
								{
									foreach($q1 as $ind1=>$val1)
									{
										echo '<option value="'.$val1["building_id"].'">'.$val1["building"].'</option>';
									}
								}
			echo '</select></td>
			<td><select id="client-f3" name="client-f3" class="form-control"><option value="">All</option>';
								$q1=$conn->query("SELECT price_id,price,is_default from price where active=1 order by price")->fetchAll(PDO::FETCH_ASSOC);
								if(is_array($q1) && count($q1)>0)
								{
									foreach($q1 as $ind1=>$val1)
									{
										echo '<option value="'.$val1["price_id"].'">'.$val1["price"].'</option>';
									}
								}
			echo '</select></td>
			<td><select id="client-f4" name="client-f4" class="form-control">
				<option value="">All</option>
				<option value="1">Yes</option>
				<option value="0">No</option>
			</select></td>
		</tr>';
	}//clients
	elseif($t==3)
	{
		echo '<tr><th>Building</th>
			<th>Active</th>
		</tr>
		<tr align="center"><td><input type="text" id="bldg-f1" name="bldg-f1" class="form-control"></td>
			<td><select id="bldg-f2" name="bldg-f2" class="form-control">
				<option value="">All</option>
				<option value="1">Yes</option>
				<option value="0">No</option>
			</select></td>
		</tr>';
	}//buildings
	elseif($t==4)
	{
		echo '<tr><th>Price</th>
			<th>Active</th>
		</tr>
		<tr align="center"><td><input type="text" id="price-f1" name="price-f1" class="form-control"></td>
			<td><select id="price-f2" name="price-f2" class="form-control">
				<option value="">All</option>
				<option value="1">Yes</option>
				<option value="0">No</option>
			</select></td>
		</tr>';
	}//prices
	elseif($t==6)
	{
		echo '<tr><th>Year</th>
			<th>Active</th>
		</tr>
		<tr align="center"><td><input type="text" id="year-f1" name="year-f1" class="form-control"></td>
			<td><select id="year-f2" name="year-f2" class="form-control">
				<option value="">All</option>
				<option value="1">Yes</option>
				<option value="0">No</option>
			</select></td>
		</tr>';
	}//years
	elseif($t==7)
	{
		echo '<tr><th>Month</th>
			<th>Year</th>
		</tr>
		<tr align="center"><td><select id="mrp-f1" name="mrp-f1" class="form-control">
				<option value="">All</option>
				<option value="1">January</option>
				<option value="2">February</option>
				<option value="3">March</option>
				<option value="4">April</option>
				<option value="5">May</option>
				<option value="6">June</option>
				<option value="7">July</option>
				<option value="8">August</option>
				<option value="9">September</option>
				<option value="10">October</option>
				<option value="11">November</option>
				<option value="12">December</option>
			</select></td>
			<td><select id="mrp-f2" name="mrp-f2" class="form-control"><option value="">All</option>';
								$q1=$conn->query("SELECT * from year order by year")->fetchAll(PDO::FETCH_ASSOC);
								if(is_array($q1) && count($q1)>0)
								{
									foreach($q1 as $ind1=>$val1)
									{
										echo '<option value="'.$val1["year_id"].'">'.$val1["year"].'</option>';
									}
								}
			echo '</select></td>
		</tr>';
	}//monthly reports
echo '<tr><td colspan=15 align=center><button class="btn btn-primary" onClick="javascript: load_results();">Search</button></td></tr>
</table></form>

<div id="search_result"></div></div>
</div>
</div>
</div>
</div>
</section>

<hr width="100%"></hr>

<div clss="row" style="margin-left:-15px!important;">
<div class="col-md-12">
<div class="main-card mb-3 card">
<div id="search_result" class="table-responsive">
</div>
</div>
</div>
</div>

</div>';
?>