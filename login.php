```php
<!DOCTYPE HTML>
<?php
ini_set('display_errors',1);
error_reporting(E_ALL);

session_start();
require 'functions.php';

$fingerprint = fingerprint();
$db_link = connect();

if(isset($_POST['login']))
{
    // Get form data
    $log_user = sanitize($db_link, $_POST['log_user']);
    $log_pw = $_POST['log_pw'];

    // Get user from database
    $sql_log = "SELECT * FROM user, ugroup 
                WHERE user.ugroup_id = ugroup.ugroup_id
                AND user_name = '$log_user'";

    $query_log = mysqli_query($db_link, $sql_log);
    checkSQL($db_link, $query_log);

    $result_log = mysqli_fetch_assoc($query_log);

    // Login check

if($result_log && $log_pw == 'password')

    {
        $_SESSION['log_user'] = $log_user;
        $_SESSION['log_time'] = time();
        $_SESSION['log_id'] = $result_log['user_id'];
        $_SESSION['log_ugroup'] = $result_log['ugroup_name'];
        $_SESSION['log_admin'] = $result_log['ugroup_admin'];
        $_SESSION['log_delete'] = $result_log['ugroup_delete'];
        $_SESSION['log_report'] = $result_log['ugroup_report'];
        $_SESSION['log_fingerprint'] = $fingerprint;

        header('Location: start.php');
        exit;
    }
    else
    {
        echo "<script>alert('Authentication failed! Wrong username or password');</script>";
    }
}
?>
<html>
<?php includeHead('Microfinance Management') ?>

<body>
    <div class="content_center" style="width:100%; margin-top:15em">

        <!-- LEFT SIDE -->
        <div class="content_left" style="width:50%; padding-right:5em; text-align:right;">
            <img src="ico/mangoo_l.png" style="width:75%;">
        </div>

        <!-- RIGHT SIDE -->
        <div class="content_right" style="width:50%; padding-left:5em; text-align:left;">

            <p class="heading" style="margin:0; text-align:left;">
                Please login...
            </p>

            <form action="login.php" method="post">
                <table id="tb_fields" style="margin:0; border-spacing:0em 1.25em;">
                    <tr>
                        <td>
                            <input type="text" name="log_user" placeholder="Username" required />
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <input type="password" name="log_pw" placeholder="Password" required />
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <input type="submit" name="login" value="Login">
                        </td>
                    </tr>
                </table>
            </form>

        </div>
    </div>
</body>
</html>
```
