<?php
ob_start();
session_start();

$config['base_url'] = "";

define('ERRORPATH', $config['base_url']);

require_once("config/config.php");

sessionfound("includes/dashboard.php");

db_login(ERRORPATH);

/*--------------------------{ CREATE BY MOHAMEDOU SID'AHMED  }-------------------------------*/

// Date Year
date_default_timezone_set('UTC');
$Year = date("Y");


$message = null;

if (isset($_POST["?bG9naW4gYmxvY2tlZA"]) && empty($_POST["?bG9naW4gYmxvY2tlZA"])) {

    $USRN = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $_POST["user_nom"])));
    $UPWD = stripcslashes(strip_tags(mysqli_real_escape_string($CONDB, $_POST["user_password"])));

    $SQL = "SELECT * FROM users WHERE usernamee = '$USRN' ";
    $QUERY = mysqli_query($CONDB, $SQL) or die(alert(mysqli_error($CONDB)));
    $CHECK = mysqli_num_rows($QUERY);
    if ($CHECK != 0) {
        if ($row = mysqli_fetch_array($QUERY)) {
            if ($UPWD === $row["passwordd"]) {
                if ($row['user_status'] === 'Active') {

                    $_SESSION['dXNlcl9zdGF0dXM'] = $row['user_status'];
                    $_SESSION['dHlwZQ'] = $row['user_type'];
                    $_SESSION['dXNlcl9pZA'] = $row['id'];
                    $_SESSION['bm9t'] = $row['nom'];
                    $_SESSION['dXNlcm5hbWVl'] = $row['usernamee'];
                    $_SESSION['cGFzc3dvcmRk'] = $row['passwordd'];

                    switch ($row['user_type']) {
                        case 'user':
                            # check user header location...
                            header("Location: includes/sales.php");
                            break;
                        default:
                            # check user header location...
                            header("Location: includes/dashboard.php");
                            break;
                    }
                } else {
                    $message = alerts("danger", "fa-danger", "Your account is disabled, Contact The Master");
                }
            } else {
                $message = alerts("danger", "fa-warning", "Wrong Password");
            }
        } else {
            $message = alerts("danger", "fa-danger", "Accecss denied !");
        }
    } else {
        $message = alerts("danger", "fa-warning", "Wrong Username");
    }
}

if (isset($_GET['YJ7naZ4gSmxvY2tldZTAsfkhen'])) {
    $message = alerts("info", "fa-info", "You cannot be Sign up, Contact Us");
}



?>

<!DOCTYPE html>
<html>

<head lang="en">
    <title>MS SHOP &#8250; Sign in</title>
    <!-- { META } -->
    <meta http-equiv='content-type' content='text/html; charset=utf-8'>
    <meta http-equiv='X-UA-Compatible' content='IE=9'>
    <meta http-equiv='X-UA-Compatible' content='IE=Edge'>
    <meta name='viewport' content='width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no'>
    <!-- { ICON } -->
    <link rel='shortcut icon' href='assets/img/fav.png'>

    <link type="text/css" href="assets/css/font-awesome.min.css" rel="stylesheet">
    <!-- { NO CACHE IE }-->
    <meta http-equiv="cache-control" content="no-cache" />
    <meta http-equiv="expires" content="0" />
    <meta http-equiv="pragma" content="no-cache" />
    <link rel="stylesheet" href="assets/css/form-signin.css">

</head>

<body class="text-center">
    <form class="form-signin" method="post">
        <img class="mb-4" src="assets/img/fav.png" alt="" width="84px">
        <h1 class="h3 mb-3 font-weight-normal">Sign in with Account</h1>
        <label for="inputEmail" class="sr-only">Username</label>
        <input type="text" required name="user_nom" id="inputEmail" class="form-control" placeholder="Username" autofocus="">
        <label for="inputPassword" class="sr-only">Password</label>
        <input type="password" required name="user_password" id="inputPassword" class="form-control" placeholder="••••••••">
        <div class="mb-3 singup">
            <p>Don't have account yet ? <a href="?YJ7naZ4gSmxvY2tldZTAsfkhen">Sign up</a></p>
        </div>
        <button class="btn btn-lg btn-primary btn-block" type="submit" name="?bG9naW4gYmxvY2tlZA">Sign in</button>
        <p class="mt-5 mb-3 text-muted">MS SHOP Copyright &copy; 2018-<?php echo $Year; ?></p>
    </form>

    <?php echo $message; ?>

</body>

</html>

<?php ob_end_flush(); ?>