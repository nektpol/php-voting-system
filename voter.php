<?php
if(!isset($_SESSION))
    {
        session_start();
    }
include "auth.php";
include "header_voter.php";
?>

<h4>
    Welcome <?php echo $_SESSION['SESS_NAME']; ?>
</h4>
<h3>
    Make a vote.
</h3>
<form action="submit_vote.php" name="vote" method="post" id="myform">
    <center>
        <font size="6">
            What is your favorite programming language? <br>
            <input type="radio" name="lan" value="Java"> Java<br>
            <input type="radio" name="lan" value="Python"> Python<br>
            <input type="radio" name="lan" value="C++"> C++<br>
            <input type="radio" name="lan" value="PHP"> PHP<br>
            <input type="radio" name="lan" value=".NET"> .NET<br>
        </font>
    </center>
    <br>
   
    <?php global $msg; echo $msg; ?>
    <?php global $error; echo $error; ?>

    <center>
        <input type="submit" name="submit" value="Submit Vote" style="width: 150px; height: 50px; font-size: 20px;">
    </center>
    
</form>