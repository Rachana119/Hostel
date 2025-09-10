<?php
    $conn= mysqli_connect('localhost','root','','hmsys' , '3307') or die("Connection failed:" .mysqli_connect_error());
    return $conn;
?>