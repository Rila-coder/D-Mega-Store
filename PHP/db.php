<?php
    if($_SERVER['REQUEST_METHOD']=='POST'){
        $server_name = "localhost";
        $user_name = "root";
        $password = "";
        $db_name = "d_mega_store";

        $conn = new mysqli($server_name, $user_name, $password, $db_name);
    }
?>