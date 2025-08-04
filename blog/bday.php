<style type="text/css">
  .carousel-inner2 .col-md-3{padding: 0px;}
  
</style>
 


<?php
 include('db.php'); 
 // $TODAY=date("m-d"); 

$TODAY=date("01-02"); 
$str_query ="SELECT US.`Medium`,US.`Std`,US.`Section`,US.`Name`,US.`Gr_num`, SD.DOB FROM sch_details AS SD
INNER JOIN user_sch AS US ON US.`Gr_num`=SD.`Gr_num`
where DATE_FORMAT(SD.DOB,'%m-%d') ='{$TODAY}'";

$query=mysqli_query($con, $str_query);




?>






<div class="container-fluid" style="padding: 0px;">
  <div class='row' style="margin: 0px;">
    <div class="col-md-2"></div>
    <div class='col-md-8' style="padding: 0px;border: 5px solid #525456;">
      <div class="carousel slide media-carousel" id="bdayslider">
        <div class="carousel-inner">
          <div class="item  active" style="height:210px;">
            <center><a class="" href="">
                  <img alt=""src="img/bday.jpg" style="width:100%;height:100%;"></a></center>
          </div>

<?php if($query && $query->num_rows > 0){ while($result=mysqli_fetch_row($query)){

  ?>


          <div class="item">
            <div class="row">
              <div class="col-md-12">
                <center><a class="" href="">
                  <img alt=""src="http://192.169.218.96:7777/girijamhatre2016/Girijamhatre1920/student_img/sch/<?php echo $result[4]; ?>.jpg" style="width:100%;height:180px;"></a></center>
                  <p style="width:100%;color: #fff;text-align: center;background: #0a1d44;padding-top: 5px;padding-bottom: 5px;margin-bottom:0px;font-size: 11px;">
                    <?php echo $result[3]; ?>
                  </p>
              </div> 
            </div>
          </div>

          <?php } } ?>


        </div>
        <a data-slide="prev" href="#bdayslider" class="left carousel-control"></a>
        <a data-slide="next" href="#bdayslider" class="right carousel-control"></a>
      </div>                          
    </div>
    <div class="col-md-2"></div>
  </div>
</div>







<script type="text/javascript">
  $('#bdayslider').carousel({interval: 1000, });
</script>