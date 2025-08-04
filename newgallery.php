<?php
include('db.php');
if(isset($_GET['id']) && !empty($_GET['id']))
{
     $getid=$_GET['id'];
} ?>
<div class="tab-pane fade in active" id="tab1default">
     <div class="container-fluid">
        <div class="row">
            <div class='list-group gallery' style="margin: 0px;width: 100%;">
                <?php 
                //echo "1";
               //echo "SELECT * FROM imagelist where id=$getid";
               $query1=mysqli_query($con,"SELECT * FROM imagelist where id=$getid");
                  while($row1=mysqli_fetch_array($query1)){ 
                    
                    //$details = explode(',',$row['picture']); 
                  $temp = array();
                  $row1['picture']=trim($row1['picture'], '/,');
                  $temp   = explode(',', $row1['picture']);
                  $temp   = array_filter($temp);
                 // var_dump($temp);
                  //$cars=array("Volvo","BMW","Toyota");
                  $images=count($temp); 
                 for($i=0;$i<$images;$i++)
                    {
                    $j=$i; ?>
                <div class='col-sm-3 col-xs-6 col-md-3 col-lg-3' style="margin-bottom: 20px;">
                   
                <img class="img-responsive" src="web_admin/upload/img/<?php echo $temp[$j]; ?>" id="imgclick" data-toggle="modal" data-target="#myModal" data-id="<?php echo $row1['id']; ?>"  style="height:110px; width: 150px" >
                   
                </div> 
            <?php } }?>
                
            </div> 
        </div> 

    </div> 
 </div>