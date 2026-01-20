<?php
echo '<script>
function home_stats(a,b)
{
						  $.ajax({
											  type: "POST",
											  url: "ZXCVRTYHTDVJ/AJAX/AJAX_home_stat.php",
											  cache: false,
											  data: { a:a,b:b },
											  dataType: "html"
											})
											  .done(function( html ) 
											  {
													$( "#HST" ).empty();
													$( "#HST" ).append( html );
											  });
	setTimeout(function() {home_stats(a,b);},60000);
}
</script>
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">Dashboard</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                    <li class="breadcrumb-item active">Dashboard</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<section class="content">
    <div class="container-fluid">
        <div class="row">
            <p><form id="dsb" name="dsb" onSubmit="javascript: return false;">
				 <table border=0 cellspacing=5 cellpadding=5>
					<td>From:</td>
						<td><input type="date" id="f1" name="f1" class="form-control" placeholder="From" value="'.date("Y-m-d").'"></td>
						<td>To:</td>
						<td><input type="date" id="f2" name="f2" class="form-control" placeholder="To" value="'.date("Y-m-d").'"></td>
						<td><button id="btn" name="btn" onClick="javascript: home_stats(document.dsb.f1.value,document.dsb.f2.value);" class="btn-wide btn btn-success">Refresh</button></td>
					</tr></table></form>
			</p>
		</div>
		<div id="HST"></div>
    </div>
</section>
<script>home_stats(document.dsb.f1.value,document.dsb.f2.value);</script>';
?>