<?php
session_start();
$_SESSION["SD"]=$_POST["a"];
$_SESSION["ED"]=$_POST["b"];
include("../../connexion.php");
$new_orders=$user_registrations=$visitors="";
$new_orders=$conn->query("SELECT client_order_id from client_order where status='Paid' and DATE(creation_date) BETWEEN '".$_POST["a"]."' AND '".$_POST["b"]."'")->fetchAll(PDO::FETCH_ASSOC);
$user_registrations=$conn->query("SELECT client_id from client where DATE(creation_date) BETWEEN '".$_POST["a"]."' AND '".$_POST["b"]."'")->fetchAll(PDO::FETCH_ASSOC);
$visitors=$conn->query("SELECT client_id,ip_address from website_visit where DATE(visit_date) BETWEEN '".$_POST["a"]."' AND '".$_POST["b"]."' GROUP BY client_id,ip_address")->fetchAll(PDO::FETCH_ASSOC);
$visits=$conn->query("SELECT website_visit_id from website_visit where DATE(visit_date) BETWEEN '".$_POST["a"]."' AND '".$_POST["b"]."'")->fetchAll(PDO::FETCH_ASSOC);
echo '<div class="row">
            <div class="col-lg-3 col-6">

                <div class="small-box bg-info">
                    <div class="inner">
                        <h3>'.count($new_orders).'</h3>
                        <p>New Orders</p>
                    </div>
                    <div class="icon">
                        <i class="ion ion-bag"></i>
                    </div>
                    <a href="index.php?p=8" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                </div>
            </div>

            <div class="col-lg-3 col-6">
                <div class="small-box bg-warning">
                    <div class="inner">
                        <h3>'.count($user_registrations).'</h3>
                        <p>User Registrations</p>
                    </div>
                    <div class="icon">
                        <i class="ion ion-person-add"></i>
                    </div>
                    <a href="index.php?p=9" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                </div>
            </div>

            <div class="col-lg-3 col-6">
                <div class="small-box bg-danger">
                    <div class="inner">
                        <h3>'.count($visitors).'</h3>
                        <p>Website Visitors</p>
                    </div>
                    <div class="icon">
                        <i class="ion ion-pie-graph"></i>
                    </div>
                    <a href="index.php?p=11" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                </div>
            </div>
			
			<div class="col-lg-3 col-6">
                <div class="small-box bg-danger">
                    <div class="inner">
                        <h3>'.count($visits).'</h3>
                        <p>Page Visits</p>
                    </div>
                    <div class="icon">
                        <i class="ion ion-pie-graph"></i>
                    </div>
                    <a href="index.php?p=12" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                </div>
            </div>
			
        </div>';
/*ob_start();
include("../Lib/Project.php");
$total_sold_units=0;
echo '<table width="100%" border="0" align="center" cellPadding=0 cellSpacing=2>
<tr><td colspan=2><hr width="100%" color="blue"></td></TR>
<tr valign="top"><td width="50%"><table width="100%" border="0" align="center" cellPadding=0 cellSpacing=2><tr><td class="table_title" colspan=4>Low Stock Quantity</TD></TR>';
$q1= $oSQL->GetResult( $Statment="SELECT stockcurrent.UNITS,products.REFERENCE,products.NAME as product_name,categories.NAME as prod_cat,products_stock_history.total_quantity FROM stockcurrent,products,categories,products_stock_history WHERE stockcurrent.PRODUCT=products.ID AND products.CATEGORY=categories.ID AND products.ID=products_stock_history.products_id AND stockcurrent.UNITS<= (total_quantity*0.6) ORDER BY (total_quantity*0.6) asc", $IsDebug=0, $OpType = null, $sql_params );
if ( $q1["ResultNumber"] == 0 ) echo '<tr><td>No Results Found.</td></tr>';
else
{
		echo '<TR bgcolor="#F5F5F5">
													<th>Product Reference</th>
													<th>Product Name</th>
													<th>Product Category</th>
													<th>Remaining quantity in stock</th>
									</tr>';
									while( $Term = $oSQL->MoveStep( $q1["Records"] ) )
									{
											echo '<TR>
															<td>'.$Term["REFERENCE"].'</td>
															<td>'.$Term["product_name"].'</td>
															<td>'.$Term["prod_cat"].'</td>
															<td>'.( ($Term["UNITS"]/$Term["total_quantity"]) *100).'% ('.$Term["UNITS"].'/'.$Term["total_quantity"].')</td>
											</tr>';
									}
}
echo '</table></td>

<td width="50%"><table width="100%" border="0" align="center" cellPadding=0 cellSpacing=2><tr><td colspan=8 class="table_title">Sales Summary</TD></TR>';
if( ($_POST["d1"]<>0) && ($_POST["d2"]<>0) ) $q3= $oSQL->GetResult( $Statment="SELECT count(receipts.ID) as total_receipt, SUM(payments.TOTAL) as total_amount FROM payments,receipts WHERE payments.RECEIPT=receipts.ID AND (date(receipts.DATENEW)>=? AND date(receipts.DATENEW)<=?)", $IsDebug=0, $OpType = null, $sql_params=array($_POST["d1"], $_POST["d2"]) );
else $q3= $oSQL->GetResult( $Statment="SELECT count(receipts.ID) as total_receipt, SUM(payments.TOTAL) as total_amount FROM payments,receipts WHERE payments.RECEIPT=receipts.ID AND date(receipts.DATENEW)=?", $IsDebug=0, $OpType = null, $sql_params=array(date("Y-m-d")) );
if ( $q3["ResultNumber"] >0 ) $Term3 = $oSQL->MoveStep( $q3["Records"] );

if( ($_POST["d1"]<>0) && ($_POST["d2"]<>0) ) $q4= $oSQL->GetResult( $Statment="SELECT stockdiary.PRICE, stockdiary.UNITS, products.products_template_id FROM stockdiary, products WHERE stockdiary.PRODUCT=products.ID AND stockdiary.REASON='-1' AND (date(stockdiary.DATENEW)>=? AND date(stockdiary.DATENEW)<=?)", $IsDebug=0, $OpType = null, $sql_params=array($_POST["d1"], $_POST["d2"]) );
else $q4= $oSQL->GetResult( $Statment="SELECT stockdiary.PRICE, stockdiary.UNITS, products.products_template_id FROM stockdiary, products WHERE stockdiary.PRODUCT=products.ID AND stockdiary.REASON='-1' AND date(stockdiary.DATENEW)=?", $IsDebug=0, $OpType = null, $sql_params=array(date("Y-m-d")) );
if ( $q4["ResultNumber"] >0 ) 
{
		$total_amount=$total_profit=$total_tax=0;
		while($Term4 = $oSQL->MoveStep( $q4["Records"] ) )
		{
				$pph = $oSQL->GetResult( $Statment="SELECT products_price_history.new_cost_price, products_price_history.new_selling_price, taxes.RATE FROM products_price_history, taxes WHERE products_price_history.new_taxcat=taxes.CATEGORY AND products_price_history.products_id=? AND products_price_history.new_selling_price=? order by products_price_history.last_updated desc,products_price_history.product_price_history_id desc limit 0,1", $IsDebug=0, $OpType = null, $sql_params=array($Term4["products_template_id"], $Term4["PRICE"]) );
				if ( $pph["ResultNumber"] >0 )
				{
						$price = $oSQL->MoveStep( $pph["Records"] );
						$total_amount=$total_amount + ($price["new_selling_price"]*$Term4["UNITS"]);
						$total_profit=$total_profit + ($Term4["UNITS"]*($price["new_selling_price"]-$price["new_cost_price"]));
						$total_tax=$total_tax + ($price["RATE"]*$Term4["UNITS"]);
						$total_sold_units=$total_sold_units+$Term4["UNITS"];
				}
		}
}
echo '<TR class="nice_header">
													<th colspan=3>Sales</th>
													<th colspan=2>Cash</th>
													<th colspan=2>Stock</th>
									</tr>
									<TR bgcolor="#F5F5F5">
													<th>Total</th>
													<th>Tax</th>
													<th>Profit</th>
													<th>Receipts</th>
													<th>Total</th>
													<th>Items</th>
													<th>Total</th>
									</tr>
									<TR>
													<th>'.abs($total_amount).'</th>
													<th>'.abs($total_tax).'</th>
													<th><font color=red size="+2"><b>'.abs($total_profit).'</b></font></th>
													<th>'.$Term3["total_receipt"].'</th>
													<th>'.$Term3["total_amount"].'</th>
													<th>'.abs($total_sold_units).'</th>
													<th>'.abs($total_amount).'</th>
									</tr>
</table></td></tr>

<tr valign="top"><td width="50%"><table width="100%" border="0" align="center" cellPadding=0 cellSpacing=2 style="border-collapse: collapse;"><tr><td class="table_title" colspan=5>Supplier Orders</TD></TR>';
if( ($_POST["d1"]<>0) && ($_POST["d2"]<>0) ) $q1= $oSQL->GetResult( $Statment="SELECT supplier_invoice.invoice_reference, supplier_invoice.invoice_total, supplier_invoice_details.product_qty, products.NAME,stockcurrent.UNITS FROM supplier_invoice,supplier_invoice_details,products,stockcurrent WHERE supplier_invoice.supplier_invoice_id=supplier_invoice_details.supplier_invoice_id AND supplier_invoice_details.product_id=products.product_id AND products.ID=stockcurrent.PRODUCT AND (date(last_updated)>=? AND date(last_updated)<=?) order by supplier_invoice.supplier_invoice_id desc", $IsDebug=0, $OpType = null, $sql_params=array($_POST["d1"], $_POST["d2"]) );
else $q1= $oSQL->GetResult( $Statment="SELECT supplier_invoice.invoice_reference, supplier_invoice.invoice_total, supplier_invoice_details.product_qty, products.NAME,stockcurrent.UNITS FROM supplier_invoice,supplier_invoice_details,products,stockcurrent WHERE supplier_invoice.supplier_invoice_id=supplier_invoice_details.supplier_invoice_id AND supplier_invoice_details.product_id=products.product_id AND products.ID=stockcurrent.PRODUCT AND date(last_updated)=? order by supplier_invoice.supplier_invoice_id desc", $IsDebug=0, $OpType = null, $sql_params=array(date("Y-m-d")) );
if ( $q1["ResultNumber"] == 0 ) echo '<tr><td>No Results Found.</td></tr>';
else
{
		echo '<TR bgcolor="#F5F5F5">
													<th>Invoice Reference</th>
													<th>Total</th>
													<th>Product</th>
													<th>Product Quantity</th>
													<th>Current Quantity in Stock</th>
									</tr>';
									while( $Term = $oSQL->MoveStep( $q1["Records"] ) )
									{
											echo '<TR align=center style="border-bottom:1pt solid black;">
															<td>'.$Term["invoice_reference"].'</td>
															<td>'.$Term["invoice_total"].'</td>
															<td>'.$Term["NAME"].'</td>
															<td>'.$Term["product_qty"].'</td>
															<td>'.$Term["UNITS"].'</td>
											</tr>';
									}
}
echo '</table></td>

<td width="50%"><table width="100%" border="0" align="center" cellPadding=0 cellSpacing=2 style="border-collapse: collapse;"><tr><td colspan=8 class="table_title">Sold Products</TD></TR>';
if( ($_POST["d1"]<>0) && ($_POST["d2"]<>0) ) $x= $oSQL->GetResult( $Statment="SELECT SUM( abs(stockdiary.UNITS) ) as total_units, SUM( abs(stockdiary.UNITS)*stockdiary.PRICE) as total_amount, products.NAME FROM stockdiary,products WHERE stockdiary.PRODUCT=products.ID AND (date(stockdiary.DATENEW)>=? AND date(stockdiary.DATENEW)<=?) AND stockdiary.REASON='-1' GROUP BY products.NAME ORDER BY total_units desc", $IsDebug=0, $OpType = null, $sql_params=array($_POST["d1"],$_POST["d2"]) );
else $x= $oSQL->GetResult( $Statment="SELECT SUM( abs(stockdiary.UNITS) ) as total_units, SUM( abs(stockdiary.UNITS)*stockdiary.PRICE) as total_amount, products.NAME FROM stockdiary,products WHERE stockdiary.PRODUCT=products.ID AND date(stockdiary.DATENEW)=? AND stockdiary.REASON='-1' GROUP BY products.NAME ORDER BY total_units desc", $IsDebug=0, $OpType = null, $sql_params=array(date("Y-m-d")) );
if ( $x["ResultNumber"] ==0 ) echo '<tr><td>No Results Found.</td></tr>';
else 
{
		echo '<TR class="nice_header">
						<th>Product</th>
						<th>Number of sold items</th>
						<th>Total Amount</th>
		</tr>';
		while( $R = $oSQL->MoveStep( $x["Records"] ) )
		{				
				echo '<TR style="border-bottom:1pt solid black;">
								<th>'.$R["NAME"].'</th>
								<th>'.$R["total_units"].'</th>
								<th>'.$R["total_amount"].'</th>
				</tr>'; 
		}//while
}//if
echo '</table></td></tr>

<tr><td colspan=2><table width="100%" border="0" align="center" cellPadding=0 cellSpacing=2 style="border-collapse: collapse;"><tr><td colspan=8 class="table_title">Top 10 most sold Products</TD></TR>';
if( ($_POST["d1"]<>0) && ($_POST["d2"]<>0) ) $y= $oSQL->GetResult( $Statment="SELECT SUM( abs(stockdiary.UNITS) ) as total_units, SUM( abs(stockdiary.UNITS)*stockdiary.PRICE) as total_amount, products.NAME FROM stockdiary,products WHERE stockdiary.PRODUCT=products.ID AND (date(stockdiary.DATENEW)>=? AND date(stockdiary.DATENEW)<=?) AND stockdiary.REASON='-1' GROUP BY products.NAME ORDER BY total_units desc LIMIT 0,10", $IsDebug=0, $OpType = null, $sql_params=array($_POST["d1"], $_POST["d2"]) );
else $y= $oSQL->GetResult( $Statment="SELECT SUM( abs(stockdiary.UNITS) ) as total_units, SUM( abs(stockdiary.UNITS)*stockdiary.PRICE) as total_amount, products.NAME FROM stockdiary,products WHERE stockdiary.PRODUCT=products.ID AND date(stockdiary.DATENEW)=? AND stockdiary.REASON='-1' GROUP BY products.NAME ORDER BY total_units desc LIMIT 0,10", $IsDebug=0, $OpType = null, $sql_params=array(date("Y-m-d")) );
if ( $y["ResultNumber"] ==0 ) echo '<tr><td>No Results Found.</td></tr>';
else 
{
		$dt1=$lg1="";
		echo '<TR class="nice_header">
						<th>Product</th>
						<th># of sold items</th>
						<th>Total Amount</th>
						<th>% of sold items</th>
		</tr>';
		$i=1;
		while( $S = $oSQL->MoveStep( $y["Records"] ) )
		{				
				if($i==1)
				{
						$lg1.=$S["NAME"];
						$dt1.=($S["total_units"]/abs($total_sold_units))*100;
				}
				else
				{
						$lg1.="*".$S["NAME"];
						$dt1.="*".(($S["total_units"]/abs($total_sold_units))*100);
				}
				echo '<TR style="border-bottom:1pt solid black;">
								<th>'.$S["NAME"].'</th>
								<th>'.$S["total_units"].'</th>
								<th>'.$S["total_amount"].'</th>
								<th>'.round( (($S["total_units"]/abs($total_sold_units))*100), 2).'%</th>
				</tr>'; 
				$i++;
		}//while
}//if
echo '<tr><td colspan=4><img src="../ZXCVRTYHTDVJ/Lib/jpgraph/pie1.php?dt='.$dt1.'&lg='.$lg1.'&width=1000&height=500"></td></tr>
</table></td></tr>';

if( ($_POST["d1"]<>0) && ($_POST["d2"]<>0) )
{
			echo '<tr><td colspan=2><table width="100%" border="0" align="center" cellPadding=0 cellSpacing=2 style="border-collapse: collapse;"><tr><td colspan=8 class="table_title">Sales/Profit Summary</TD></TR>';
			$start    = (new DateTime($_POST["d1"]))->modify('first day of this month');
			$end      = (new DateTime($_POST["d2"]))->modify('first day of next month');
			$interval = DateInterval::createFromDateString('1 month');
			$period   = new DatePeriod($start, $interval, $end);
			if(iterator_count($period)>0)
			{
						$i=1;
						$dt1=$dt2=$legends="";
						echo '<TR class="nice_header">
																<th>Month</th>
																<th>Total Sales</th>
																<th>Total Profit</th>
						</tr>';
						foreach ($period as $dt) 
						{
								$q4=$Term4="";
								//$q4= $oSQL->GetResult( $Statment="SELECT SUM(UNITS) as total_units, SUM(PRICE*UNITS) as total_amount, SUM(UNITS*products.PRICESELL) as selling, SUM( UNITS*(products.PRICESELL*taxes.RATE)) as tax, SUM( UNITS*(products.PRICESELL-products.PRICEBUY) ) as profit, stockdiary.DATENEW FROM stockdiary,products,taxes WHERE stockdiary.PRODUCT=products.ID AND products.TAXCAT=taxes.CATEGORY AND REASON='-1' AND (DATE_FORMAT(DATENEW, '%Y-%m')=?)", $IsDebug=0, $OpType = null, $sql_params=array($dt->format("Y-m")) );
								$q4= $oSQL->GetResult( $Statment="SELECT stockdiary.PRICE, stockdiary.UNITS, products.products_template_id FROM stockdiary, products WHERE stockdiary.PRODUCT=products.ID AND stockdiary.REASON='-1' AND (DATE_FORMAT(DATENEW, '%Y-%m')=?)", $IsDebug=0, $OpType = null, $sql_params=array($dt->format("Y-m")) );
								if ( $q4["ResultNumber"] >0 ) 
								{
											$total_amount=$total_profit=0;
											while($Term4 = $oSQL->MoveStep( $q4["Records"] ) )
											{
													$pph = $oSQL->GetResult( $Statment="SELECT products_price_history.new_cost_price, products_price_history.new_selling_price, taxes.RATE FROM products_price_history, taxes WHERE products_price_history.new_taxcat=taxes.CATEGORY AND products_price_history.products_id=? AND products_price_history.new_selling_price=? order by products_price_history.last_updated desc,products_price_history.product_price_history_id desc limit 0,1", $IsDebug=0, $OpType = null, $sql_params=array($Term4["products_template_id"], $Term4["PRICE"]) );
													if ( $pph["ResultNumber"] >0 )
													{
															$price = $oSQL->MoveStep( $pph["Records"] );
															$total_amount=$total_amount + ($price["new_selling_price"]*$Term4["UNITS"]);
															$total_profit=$total_profit + ($Term4["UNITS"]*($price["new_selling_price"]-$price["new_cost_price"]));
													}
											}
											if($i==1)
											{
													$legends.=date("F Y", strtotime($dt->format("Y-m")));
													$dt1.=abs($total_amount);
													$dt2.=abs($total_profit);
											}
											else
											{
													$legends.="*".date("F Y", strtotime($dt->format("Y-m")));
													$dt1.="*".abs($total_amount);
													$dt2.="*".abs($total_profit);
											}
											echo '<TR style="border-bottom:1pt solid black;">
																	<th>'.date("F Y", strtotime($dt->format("Y-m"))).'</th>
																	<th>'.abs($total_amount).' PHP</th>
																	<th><font color="red" size="+1"><b>'.abs($total_profit).' PHP</b></font></th>
									</tr>';
									$i++;
							 }//if>0		
						}//foreach
						echo '<tr><td colspan=4><img src="../ZXCVRTYHTDVJ/Lib/jpgraph/line_bar.php?legends='.$legends.'&dt1='.$dt1.'&dt2='.$dt2.'"></td></tr>';
			}//count									
			echo '</table></td></tr>';
}//sales/profit
echo '</table>';*/
?>