<?php

$mysqli = new mysqli("localhost","root","","citycenter");

// Check connection
if ($mysqli -> connect_errno) {
  echo "Failed to connect to MySQL: " . $mysqli -> connect_error;
  exit();
}
?>

<?php
    function get($paramters=null){
        
        $mysqli = new mysqli("localhost","root","","citycenter");

        // Check connection
        if ($mysqli -> connect_errno) {
            echo "Failed to connect to MySQL: " . $mysqli -> connect_error;
            exit();
        }

        $sql = "SELECT * FROM rooms where status=1";
        if($paramters!=null) $sql = "SELECT * FROM rooms where status=1 and $paramters";
        return $mysqli -> query($sql); 
    }

    function getMultiple($paramters=null){ 
        return mysqli_fetch_all(get($paramters), MYSQLI_ASSOC);
    }

    function getSingle($paramters=null){
        return get($paramters)->fetch_assoc();
    }

?>