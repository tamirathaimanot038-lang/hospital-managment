<?php
$db_server="localhost";
$db_user="root";
$db_pass="";
$database="hospitalmanagement_system";

$conn="";

try{
$conn=mysqli_connect($db_server,$db_user,$db_pass,$database);
}
catch(mysqli_sql_exception){
    if($conn){
    echo" ቢሆንም ባይሆንም ቢሳካም ባይሳካም ሁሌም ሞክር connected";

}
else{
    echo "THE DATABSE IS CONNECTED SUCCESSFULLY";
}
}
?>
