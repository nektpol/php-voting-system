<?php
    include 'header.php';

session_start();
if (isset($_SESSION['SESS_NAME'])!="") 
    {
        header("Location: voter.php");
    }
?>

<!-- For debugging reason -->
<?php global $msg; echo $msg; ?>


<p>
    <center>
        <legend>
            <font color='#008000' size="20">
                <b>This system allows all registered users to vote for their favorite language</b>
                <p>In order to make a vote you have to register first and then login.</p>
            </font>
        </legend>
    </center>
</p>

<p>&nbsp;&nbsp;</p>

<?php
    include 'footer.php';
?>