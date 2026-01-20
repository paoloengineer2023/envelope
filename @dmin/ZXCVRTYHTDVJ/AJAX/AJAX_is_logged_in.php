<?php
session_start();
if($_SESSION['sess_user_id']>0 && $_SESSION['user_type']==0) echo 1;
else echo 0;
?>