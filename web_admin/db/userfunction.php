<?php
include('../db.php');
//ini_set("memory_limit", "200000000");
if(isset($_POST["type"]) && $_POST["type"]== 'formadd')
{
    $success = false;
    $msg = "";
    $url="";
    extract($_POST); 
    
    $uploadOk = 1;
	
    $fileList = array();
    
    



    //$fileList = implode(',', $fileList);
    if (isset($_FILES["picture"]) && count($_FILES["picture"]["name"]) > 0 && $_FILES["picture"]["name"][0] !== "")
    {

        $ii=0;
        foreach ($_FILES["picture"]["name"] as $file){
            if (isset($file) && $file !== ""){
                $msg = "Sorry, your file was not uploaded";
                $status = false;
                $target_dir = "../upload/img/";
                $target_file = $target_dir . basename($file);
                $uploadOk = 1;
                $imageFileType = pathinfo($target_file, PATHINFO_EXTENSION);
                $extallowed = array("jpg","jpeg","png","doc","docx","xls","xlsx","pdf","JPG","JPEG","PNG");
                if (!in_array(strtolower($imageFileType),$extallowed)){
                    $msg = "Sorry, this extension files are allowed";
                    $status = false;
                    $uploadOk = 0;
                }
                $file_id = uniqid() . "_$ii." . $imageFileType;
                $fileList[] = $file_id;
            }
            $ii++;
        }
        /*foreach ($_FILES["picture"]["size"] as $file){
            if ($file > 52428800){
                echo "Sorry, your file is too large.";
                $msg = "Sorry, your file is too large";
                $status = false;
                $uploadOk = 0;
            }
        }*/

        $i=0;
        foreach ($_FILES["picture"]["size"] as $file){
             $i=0;
       foreach ($_FILES["picture"]["tmp_name"] as $file1) {
       
        
            //echo 1;
            $source=$file1;
            $img_size=$file;
            $destination=$target_dir . $fileList[$i];
            $p=(10000/$img_size)*100;
            $d=compress($source,$destination,$p);
            //var_dump($destination);
            $i++;
        }
        }
        
        

    }                     
    if ($uploadOk == 0) {
        $success=false;
    } else {
	
	$f3="";	 
	 foreach ($fileList as $key => $fl){
        $f3=implode(',',$fileList);
        
		
	}
    
    $qry2 = mysqli_query($con, "insert into imagelist(picture,detail) VALUES ('$f3','$detail')");
        $success = true;
        $msg= "Image Added successfully";
    
			}
	 
     echo json_encode(array(
        'valid'=>$success,
        'url'=>$url,
        'msg'=>$msg
    ));
}


function compress($source,$destination,$quality)
{
$im=imagecreatefromjpeg($source);
imagejpeg($im,$destination,$quality);
return $destination;
}

/*function compress($source,$destination,$quality)
{
$im=imagecreatefromjpeg($source);
imagejpeg($im,$destination,$quality);
return $destination;
}*/


if(isset($_POST['delgalleryimg'])) {
    $image_id = $_POST["rowid"];
    
    $q1 = mysqli_query($con, "DELETE FROM `imagelist` WHERE `id` = '{$image_id}'");
    if ($q1) {
        
            echo json_encode(array(
                "valid" => 1,
                "message" => "Image deleted successfully"
            ));
        }  else {
        echo json_encode(array(
            "valid" => 0,
            "message" => "Image cannot be deleted"
        ));
    }
}

?>