<?php
include('../db.php');
############ Configuration ##############

$config["generate_image_file"]          = true;
$config["generate_thumbnails"]          = true;
$config["image_max_size"]           = 500; //Maximum image size (height and width)
$config["thumbnail_size"]           = 200; //Thumbnails will be cropped to 200x200 pixels
$config["thumbnail_prefix"]         = "thumb_"; //Normal thumb Prefix
$config["destination_folder"]           = '../upload/img/'; //upload directory ends with / (slash)
$config["thumbnail_destination_folder"]     = '../upload/img/'; //upload directory ends with / (slash)
$config["upload_url"]               = '../upload/img/';
$config["quality"]              = 90; //jpeg quality
$config["random_file_name"]         = true; //randomize each file name


if(!isset($_SERVER['HTTP_X_REQUESTED_WITH'])) {
    exit;  //try detect AJAX request, simply exist if no Ajax
}

//specify uploaded file variable
$config["file_data"] = $_FILES["__files"]; 


//include sanwebe impage resize class
include("resize.class.php"); 


//create class instance 
$im = new ImageResize($config); 



    $responses = $im->resize(); //initiate image resize
    
    /*echo '<h3>Thumbnails</h3>';
    //output thumbnails
    foreach($responses["thumbs"] as $response){
        echo '<img src="'.$config["upload_url"].$response.'" class="thumbnails" title="'.$response.'" />';
    }*/
    
    //echo '<h3>Images</h3>';
    //output images
    $fileList = array();
     
        foreach ($responses as $file){
            if (isset($file) && $file !== ""){
                var_dump($file);
                
                
                $fileList[] = $file;
            }
            
        }

    $f3="";  
     foreach ($fileList as $key => $f1){
        $f3=implode(',',$f1);
        /*$f3 = explode( ', ',$f1);*/
        //var_dump($f3);
        //echo "insert into imagelist(picture) VALUES ('$f3')";
        
    }
    $detail=$_POST['detail'];
    // print_r($detail);die;
    // $con=mysqli_connect('localhost','root','','girijamhatre');


   // echo "insert into imagelist(picture,detail) VALUES ('$f3','$detail')";die;
        $qry2 = mysqli_query($con, "insert into imagelist(picture,detail) VALUES ('$f3','$detail')");
        // print_r($qry2);

?>
