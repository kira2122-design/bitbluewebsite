<?php
session_start();
session_cache_expire (15);


if ($_SESSION['timeout'] < time()) {
     // session timed out
    session_destroy();
    $_SESSION=array();
    header('Location: index.php');
    exit;
} else {
    $_SESSION['timeout'] = time() * (60*60);
}

$cache_expire = session_cache_expire();

?> 
    <html> 
    <head>
      <title>Web Admin</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">  
        <link rel="stylesheet" type="text/css" href="css/new_header.css" />
        <link rel="stylesheet" type="text/css" href="css/responsive.css" />
        <link rel="stylesheet" href="css/bootstrap 3.4.min.css">          
        <meta content="utf-8" http-equiv="encoding">
        <script src="js/jquery-3.2.0.min.js"></script>
        <script type="text/javascript" src="js/bootstrap3.3.7.min.js"></script>
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>

<!-- Latest compiled JavaScript -->
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
</head>



<body  class="" style="background-color: #ddd;">
<nav class="navbar navbar-inverse " role="navigation" style="margin-bottom: 0px;">
<table  class="" style="width: 100%;" >
<tr>

  <td class="hide_btn" style="width: 50px;">
      <span class="glyphicon glyphicon-th"  onclick="toggleNavBar()" style="color: #fff;border: 4px solid #fff;border-radius: 50px;padding: 10px;cursor: pointer;"></span>
  </td> 
  <td class="td_header" style="width: 50px; font-size: 13px; border: none; text-align: none; background-color: transparent;">
      <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#bs-sidebar-navbar-collapse-1">
        <span class="sr-only">Toggle navigation</span>
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
      </button>
  </td> 
  <td class="td_header"  style="">
    <div class="navbar-header">       
      <a class="navbar-brand" style="color: white;font-size: 18px;" data-toggle="tooltip" data-placement="bottom" title="School Name">
      </a>
  </div>
  </td>


            
  <td class="td_header"  style="padding:0px;width: 50px; font-size: 13px; border: none; text-align: none; background-color: transparent;">
    <ul class="nav navbar-right top-nav" style="margin-right: 10px;margin-left: 30px;">
        <li class="logout-span" style="cursor: pointer;">  
           <b style="color: white;font-size: 20px;" data-toggle="tooltip" data-placement="bottom" title="Logout"> 
            <span class="glyphicon glyphicon-off"></span></b>
  </li></ul></td> </tr>
            </table>
</nav>





<nav class="navbar sidebar hide_sidebar"  id="zzzz" role="navigation" style="min-height: 0px !important;margin-bottom: 0px;margin-left:0px;">
  <div class="container-fluid" style="background:  #fff;box-shadow: 2px 2px 5px #000;"> 
    <div class="collapse navbar-collapse" id="bs-sidebar-navbar-collapse-1" style="height: 100%;">
      <ul class="nav navbar-nav shift" id='navbar-ul'>   
            <li><a href="career.php"><img src="img/2.png" class="nav_icons pull-right hidden-xs showopacity menu_li">
                <center><img src="img/2.png" class="nav-icons"></center>
                <span id="nav_li_a">Career Report</span> </a></li>

            <li><a href="admission.php"><img src="img/3.png" class="nav_icons pull-right hidden-xs showopacity menu_li">
                <center><img src="img/3.png" class="nav-icons"></center>
                <span id="nav_li_a">Admission Report</span> </a></li>


            <li><a href="update_news.php"><img src="img/5.png" class="nav_icons pull-right hidden-xs showopacity menu_li">
                <center><img src="img/5.png" class="nav-icons"></center>
                <span id="nav_li_a">Add News</span> </a></li>


            <li><a href="gallery.php"><img src="img/6.png" class="nav_icons pull-right hidden-xs showopacity menu_li">
                <center><img src="img/6.png" class="nav-icons"></center>
                <span id="nav_li_a">Gallery</span> </a></li>

                <li><a href="contactus.php"><img src="img/6.png" class="nav_icons pull-right hidden-xs showopacity menu_li">
                <center><img src="img/6.png" class="nav-icons"></center>
                <span id="nav_li_a">Contact Us</span> </a></li>

                <li><a href="video.php"><img src="img/6.png" class="nav_icons pull-right hidden-xs showopacity menu_li">
                <center><img src="img/6.png" class="nav-icons"></center>
                <span id="nav_li_a">Video</span> </a></li>
                

           <!--  <li><a href="update_link.php"><img src="img/7.png" class="nav_icons pull-right hidden-xs showopacity menu_li">
                <center><img src="img/7.png" class="nav-icons"></center>
                <span id="nav_li_a">Add Links</span> </a></li>          
 -->
            </ul>
        </div>
    </div>
</nav>

          <script type="text/javascript">
            function toggleNavBar(){
              var e = document.getElementById('zzzz');
              var ulEle = document.getElementById('navbar-ul');
              var main= document.querySelector('.main');
              var styleObj = {};
              if(e.getAttribute('style')){
                e.setAttribute('style','');
                ulEle.setAttribute('class','nav navbar-nav shift');
                main.setAttribute('style','');

                styleObj.eleStyle = '';
                styleObj.ulStyle = 'nav navbar-nav shift';
                styleObj.mainStyle = '';
              }
              else{
                e.setAttribute('style','margin-left:0px;');
                ulEle.setAttribute('class','nav navbar-nav');
                main.setAttribute('style','padding-left: 180px;');


                styleObj.eleStyle = 'margin-left:0px;';
                styleObj.ulStyle = 'nav navbar-nav';
                styleObj.mainStyle = 'padding-left: 180px;';
              }

              if(typeof(Storage)!=="undefined"){
                localStorage.setItem( 'navStyle' , JSON.stringify(styleObj) );
              }
            }
          </script>


<div class="main">



        