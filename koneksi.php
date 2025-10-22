<?php 
$koneksi = mysqli_connect("localhost","root","","qimontains");
 
if (mysqli_connect_errno()){
	echo "Koneksi database gagal : " . mysqli_connect_error();
}
 
?>