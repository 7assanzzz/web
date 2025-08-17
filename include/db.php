<?php

$conn=mysqli_connect("localhost","root","","cyber");

if(!$conn)
{
    echo "Error"  . mysqli_connect_errno();
}