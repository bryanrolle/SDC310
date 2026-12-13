<?php
    //Start Session
    session_start();

    //Give the session entry an initial value
    if (!isset($_SESSION['user'])) {
        $_SESSION['user'] = "No Entry";
    } 

    //If the user is setting the user name,
    // store it in the session
    if (isset($_POST['user'])) {
        $_SESSION['user'] = $_POST['user'];
    }

    
    //Give the session entry an initial value
    if (!isset($_SESSION['date'])) {
        $_SESSION['date'] = "No Entry";
    } 

    //If the user is setting the birth date,
    // store it in the session
    if (isset($_POST['date'])) {
        $_SESSION['date'] = $_POST['date'];
    }
?>
<html>
    <head>
        <title>Week5 PA - Bryan Rolle</title>
    </head>

    <body>
        <h2>Store a Name and Birth Date in a cookie within a Session</h2>
        <form method="POST">
            <h3>Name: <input type="text" name="user"
                value="<?php echo $_SESSION['user']; ?>"/></h3>
             <h3>Date of birth: <input type="text" name="date"
                value="<?php echo $_SESSION['date']; ?>"/></h3>
            <input type="submit" value="Submit"/>
        </form>
        <br>
        <a href="session_value.php">Show Session Value Page</a>
    </body>
</html>
