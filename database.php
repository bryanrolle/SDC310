<?php

function get_db_conn() 
{
    //Connect to database
    $hostname = "localhost";
    $username = "ecpi_user";
    $password = "Password";
    $dbname = "sdc310_wk4pa";
    return mysqli_connect($hostname, $username, $password, $dbname);

}

?>