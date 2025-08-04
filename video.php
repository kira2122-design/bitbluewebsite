<?php include('header.php'); ?>
<?php include('db.php'); ?>


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>


<style type="text/css">
  .bg {
    background-image: url("img/bg.jpg");
    min-height: 250px;
    background-attachment: fixed;
    background-position: center;
    background-repeat: no-repeat;
    background-size: 100% 100%;
  }

  .heading {
    background-color: #525456;
    color: #fff;
    padding: 10px;
    font-size: 20px;
    line-height: 2;
    text-transform: uppercase;
    border-bottom: 5px solid #ecb200;
    text-align: center;
  }

  .block {
    padding: 30px 20px;
    box-shadow: 5px 1px 10px 5px #444;
  }

  .block p {
    color: #000;
  }

  .nav-tabs>li>a {
    color: #000 !important;
  }

  /* Style for the overlay */
  .overlay {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.7);
        z-index: 1000;
    }

    /* Style for the modal */
    .modal {
        display: none;
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        background-color: #fff;
        padding: 20px;
        border-radius: 5px;
        box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.3);
        z-index: 1001;
        height: 400px;
    }

    /* Close button style */
    .close {
        position: absolute;
        top: 10px;
        right: 10px;
        cursor: pointer;
    }

</style>

<div class="block">
  <div class="main_head">Video</div>
</div>

<div class="data">
  <div class="row">
    <div class="col-md-12">
      <div class="container-fluid">
        <div class="row">
          <div class='list-group video' style="margin: 0px;width: 100%;">
            <?php
            $query0 = mysqli_query($con, "SELECT * FROM videolist ");
          if(mysqli_num_rows($query0)>0){
            while ($row0 = mysqli_fetch_array($query0)) {
              print_r($row0);
              $temp = array();
              $row0['video'] = trim($row0['video'], '/,');
              $temp = explode(',', $row0['video']);
              $temp = array_filter($temp);

              $images = count($temp);
              for ($i = 0; $i < $images; $i++) {
                $j = $i;
            ?>
                <div class='col-sm-12 col-xs-12 col-md-4 col-lg-4' style="margin-bottom: 20px;">
                  <video controls class="img-responsive img-thumbnail" style="height:auto !important; width: auto !important;">
        <source src="web_admin/upload/video/<?php echo $temp[$j]; ?>" type="video/mp4">
        Your browser does not support the video tag.
    </video>
                </div>
            <?php
              }
            }
          }else{
            echo "<p> comming soon...</p>";
          }
            ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<?php include('footer.php') ?>
