<?php
$conn=new mysqli("localhost","root","","registration");

if($conn->connect_error){
    die("connection failed:".$conn->connect_error);
}