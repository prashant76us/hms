<?php
session_start();  // Developed by www.freestudentprojects.com
$dbconnection=mysqli_connect("localhost","root","technology","hostelmanagement");
if(!$dbconnection)
{
	echo"unable to establish connection to server";
}
?>
