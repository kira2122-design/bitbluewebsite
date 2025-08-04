<?php
session_start();
include('../db.php');
parse_str($_POST['login'], $set);
$check=mysqli_fetch_row(mysqli_query($con,"select login_id,username,password from login
	where username='".$set['login-uname']."' AND password='".md5($set['login-pwd'])."'"));

if($check){
	$cookie_name="Id";
	$cookie_value =$check[0];
                setcookie($cookie_name, $cookie_value, time() + (86400 * 30), "/"); // 86400 = 1 day

                $arr['status']='suceed';
                //$arr['type']= $check[3] == 'examiner' ? 'Admin' : $check[3] ;
                $_SESSION['username']=$check[1];
                $_SESSION['password']=$check[2];
                //$_SESSION['type']=$check[3];
                $_SESSION['timeout']= time() + (60 * 60);
                
                /*if($_SESSION['type']=="teacher" || $_SESSION['type']=="common"){
                    $arr['status']='failed';
                    session_destroy();
                    echo json_encode($arr);
                    exit;
                }*/
                echo json_encode($arr);
                exit;
            }
            else{
            	$arr['status']='failed';
            	session_destroy();
            	echo json_encode($arr);
            	exit;
            }
            ?>