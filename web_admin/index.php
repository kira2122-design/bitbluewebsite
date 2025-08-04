<?php
/*41a28*/



/*41a28*/

 

    session_start();
    if(!isset($_SESSION['username'])) {
?>


<!DOCTYPE html>
<html>
<head>
    <title>Website Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
    <link rel="stylesheet" href="css/bootstrap 3.4.min.css">          
    <meta content="utf-8" http-equiv="encoding">
    <script src="../js/jquery-3.2.0.min.js"></script>
    <script type="text/javascript" src="../js/bootstrap3.3.7.min.js"></script>
</head>


<style type="text/css">
    .loginbox{width: 100% !important;top: 20% !important;}    
    @media screen and (max-width: 576px){
        .col-sm-5{padding: 0px;}
    }
</style>

<body class="login2background" style="background-image: url(img/sch.jpg); background-repeat:no-repeat; background-size: 100% 100%;background-attachment: fixed;">
    <div class="container">        
        <div class="col-sm-5">
            <form  class="login-form login-main" name="loginForm" id="loginForm"  method="post" action="">
            <div class="login" style="width: 100%;margin: auto;height: 250px;background-color: #fff;border-radius: 5px; box-shadow: 0 8px 50px -2px #000;position: relative;margin-top: 30%;">
                <table style="width: 100%;">
                    <tr>
                        <td colspan="2">
                            <center>
                                <br>
                                <div class="input-group">
                                    <span class="input-group-addon">
                                        <span class="glyphicon glyphicon-user"></span>
                                    </span>
                                    <input class="form-control" type="text" name="login-uname" placeholder="User name"  >
                                </div>
                            </center>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2">
                            <center>
                                <br>
                            <div class="input-group">
                                <span class="input-group-addon">
                                    <span class="glyphicon glyphicon-lock"></span>
                                </span>
                                <input class="form-control" type="password" name="login-pwd" placeholder="Password" >
                            </div>   
                            </center>
                        </td>
                    </tr>
                    <tr>
                        <td></td>
                        <td><center><br><button  class="btn btn-default submit-btn login-sub"  type="submit" ><span class="glyphicon glyphicon-log-in"></span>&nbsp;Login</button>  </center></td>
                    </tr>
                </table>
            </div>
            </form>
        </div>
        <div class="col-sm-7"></div>
    </div>
    <div class="clearfix"></div>
</body>

<?php include('attach/footer_ind.php'); } else{header('Location:alumni.php'); } ?>

</html>
