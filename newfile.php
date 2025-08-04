<?php include('db.php'); ?>
<div id="myCarousel" class="carousel slide" data-ride="carousel">
    <!-- Indicators -->
<?php 
if(isset($_GET['idd']) && !empty($_GET['idd']))
{
	 $getidd = $_GET['idd'];
    //echo "SELECT * FROM imagelist where id='$getidd'";
    $imagefetch=mysqli_query($con,"SELECT * FROM imagelist where id='$getidd'"); 
}


    if(isset($_GET['idd']) && !empty($_GET['idd'])){ 
 	//echo "1"; ?>
 	<ol class="carousel-indicators">
      <?php 
      $act="";
      $temp2 = array();
      $images2=0;
      while($row2=mysqli_fetch_assoc($imagefetch)){ 
		
	    $row2['picture']=trim($row2['picture'], '/,');
	     $temp2   = explode(',', $row2['picture']);
	    $temp2   = array_filter($temp2);
	    //var_dump($temp2);
	    //$cars=array("Volvo","BMW","Toyota");
	    $images2=count($temp2); 
	    for($i=0;$i<$images2;$i++)
		   {
		   	if($temp2[$i]==$_GET["src"]) 
		   	$act="active"; 
		   	else
		   		$act="";
		   ?>
		   	
          <li id="<?php echo $i; ?>" data-target="#myCarousel" data-slide-to="<?php echo $i; ?>" class="<?php echo $act;?>"></li>
       
		<?php } ?>
		
        <?php }?>
    </ol>
	<?php } ?>
	   
	      <!-- <li data-target="#myCarousel" data-slide-to="0" class="active"></li>
	      <li data-target="#myCarousel" data-slide-to="1"></li>
	      <li data-target="#myCarousel" data-slide-to="2"></li> -->
	<?php if(isset($_GET['idd']) && !empty($_GET['idd'])){
          $getidd = $_GET['idd'];
			//echo "SELECT * FROM imagelist where id='$getidd'";
		  $imagefetch1=mysqli_query($con,"SELECT * FROM imagelist where id='$getidd'"); 
		}
        
	    if(isset($_GET['idd']) && !empty($_GET['idd'])){ ?>
	    		
	    <?php while($row1=mysqli_fetch_assoc($imagefetch1)){ ?>
	    <div class="carousel-inner">
    		<?php //echo "1";
    		$j="";
		    $act="";
		    for($i=0;$i<$images2;$i++)
			   {
			   	//echo '1';
			   	//var_dump($temp2[$i]);
			   	if($temp2[$i]==$_GET["src"]){

			   		$act="active"; 
			   	}

			   	
			   	else{
			   		//echo '1';
			   		$act="";
			   	}
			   ?>
    <!-- Wrapper for slides -->
             
    	    <div class="item <?php echo $act; ?>">

	          <img src="web_admin/upload/img/<?php echo $temp2[$i] ?>" alt="Los Angeles"  style="width:804px;height:auto;">
	        </div>
    		
            <?php  }                   
		    ?>		    
	    </div>

	    <!-- Left and right controls -->
	    <a class="left carousel-control" href="" data-slide="prev">
	      <span class="glyphicon glyphicon-chevron-left"></span>
	      <span class="sr-only">Previous</span>
	    </a>
	    <a class="right carousel-control" href="#myCarousel" data-slide="next">
	      <span class="glyphicon glyphicon-chevron-right"></span>
	      <span class="sr-only">Next</span>
	    </a>
	    <?php  } } ?>

	    <!-- Left and right controls -->
</div>