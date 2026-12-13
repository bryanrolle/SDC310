<?php
    session_start();
?>
<html>
    <head>
        <title>Week5 GP2 - Bryan Rolle</title>
    </head>

    <body>
        <h2>
            The Name in the Session is: <?php echo $_SESSION['user']; ?>
        </h2>
        <br>
        <h2>
            The Birth Date in the Session is: <?php echo $_SESSION['date']; ?>
        </h2>
        <br>
        <a href="session_example.php">Back to Session Example Page</a>
    </body>
</html>