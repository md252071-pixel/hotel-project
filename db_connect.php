<?php



$conn = new mysqli(

"localhost",

"root",

"",

"hotel_test"

);



if($conn->connect_error){

die("Connection Failed");

}



?>