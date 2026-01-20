<?php
try
{
	  $conn = new PDO("mysql:host=localhost;dbname=billing;charset=utf8","billing_user","1s45v4!$$56@BGNMOINP<PP<1234", array(PDO::ATTR_EMULATE_PREPARES => false, PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION));
	  $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} 
catch(PDOException $e) 
{
	echo "Connection failed: " . $e->getMessage();
}
?>