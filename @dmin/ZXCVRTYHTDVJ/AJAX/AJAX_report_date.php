<?php
	if($_GET["t"]=="monthly") $dt=date("Y-m-d",strtotime(date("Y-m-d"))-(3600*24*30));
	else $dt=date("Y-m-d",strtotime(date("Y-m-d"))-(3600*168));
	echo '<table border=0 cellpadding=0 cellspacing=0><tr><td><input type="text" name="date1" value="'.$dt.'" style="width:100%"/></td></tr></table>';
?>