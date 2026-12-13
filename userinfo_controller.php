<?php

    require_once('../model/userinfo_db.php');

    function get_users()
    {
        $user_rows = get_all_users();
        $users = array();

        if ($user_rows) {
            $index = 0;

            //If query was successful, fill the users array
            while ($row = mysqli_fetch_array($user_rows)) {
                $users[$index]["ProductNo"] = $row["ProductNo"];

                //Transform the name fields from the DB to "First Last" format
                $users[$index]["Name"] = $row["Name"];
                $users[$index]["Type"] = $row["Type"];
                $index++;
            } 
        }

        return $users;
    }

?>