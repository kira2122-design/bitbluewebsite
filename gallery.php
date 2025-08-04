<?php include('header.php'); ?>
<?php include('db.php');

// if (!$con) {
//   die("Database connection failed: " . mysqli_connect_error());
// }
// ?>

<!-- Include jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>


<!-- <script>
  $(document).ready(function() {
    $(".imgclick").click(function() {
      var imgId = $(this).data("id");
      var imgSrc = "web_admin/upload/img/" + imgId;
      $("#modalImage").attr("src", imgSrc);
      $("#myModal").modal("show");
      alert("HERE");
    });
  });
</script> -->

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


<script>
    $(document).ready(function() {
        $(".imgclick").click(function() {
            var imgId = $(this).data("id");
            var imgSrc = "img/gallery/" + imgId;
            
            // Show the overlay
            $(".overlay").show();
            
            // Show the modal
            var modal = $("#myModal");
            modal.find("#modalImage").attr("src", imgSrc);
            modal.show();
          
        });

        // Close the modal when the overlay is clicked
        $(".overlay").click(function() {
            $(".overlay, .modal").hide();
        });
    });
</script>

<div class="block">
  <div class="main_head">Gallery</div>
</div>

<div class="data">
  <div class="row">
    <div class="col-md-12">
      <div class="container-fluid">
        <div class="row">

        <div class="list-group gallery" style="margin: 0px; width: 100%;">
    <!-- Image 1 -->
    <div class="col-sm-3 col-xs-6 col-md-3 col-lg-3" style="margin-bottom: 20px;">
        <img class="img-responsive img-thumbnail imgclick" src="img/gallery/img-1.jpeg" data-id="img-1.jpeg" style="height: 110px; width: 150px;">
    </div>
    <!-- Image 2 -->
    <div class="col-sm-3 col-xs-6 col-md-3 col-lg-3" style="margin-bottom: 20px;">
        <img class="img-responsive img-thumbnail imgclick" src="img/gallery/img-2.jpeg" data-id="img-2.jpeg" style="height: 110px; width: 150px;">
    </div>
    <!-- Image 3 -->
    <div class="col-sm-3 col-xs-6 col-md-3 col-lg-3" style="margin-bottom: 20px;">
        <img class="img-responsive img-thumbnail imgclick" src="img/gallery/img-3.jpeg" data-id="img-3.jpeg" style="height: 110px; width: 150px;">
    </div>
    <!-- Image 4 -->
    <div class="col-sm-3 col-xs-6 col-md-3 col-lg-3" style="margin-bottom: 20px;">
        <img class="img-responsive img-thumbnail imgclick" src="img/gallery/img-4.jpeg" data-id="img-4.jpeg" style="height: 110px; width: 150px;">
    </div>
    <div class="col-sm-3 col-xs-6 col-md-3 col-lg-3" style="margin-bottom: 20px;">
        <img class="img-responsive img-thumbnail imgclick" src="img/gallery/img-5.jpeg" data-id="img-5.jpeg" style="height: 110px; width: 150px;">
    </div>
    <div class="col-sm-3 col-xs-6 col-md-3 col-lg-3" style="margin-bottom: 20px;">
        <img class="img-responsive img-thumbnail imgclick" src="img/gallery/img-6.jpeg" data-id="img-6.jpeg" style="height: 110px; width: 150px;">
    </div>
    <div class="col-sm-3 col-xs-6 col-md-3 col-lg-3" style="margin-bottom: 20px;">
        <img class="img-responsive img-thumbnail imgclick" src="img/gallery/img-7.jpeg" data-id="img-7.jpeg" style="height: 110px; width: 150px;">
    </div>
</div>

          <!-- <div class='list-group gallery' style="margin: 0px;width: 100%;">
            <?php
            $query0 = mysqli_query($con, "SELECT * FROM imagelist ");

            while ($row0 = mysqli_fetch_array($query0)) {
              $temp = array();
              $row0['picture'] = trim($row0['picture'], '/,');
              $temp = explode(',', $row0['picture']);
              $temp = array_filter($temp);

              $images = count($temp);
              for ($i = 0; $i < $images; $i++) {
                $j = $i;
            ?>
                <div class='col-sm-3 col-xs-6 col-md-3 col-lg-3' style="margin-bottom: 20px;">
                  
                  <img class="img-responsive img-thumbnail imgclick" src="web_admin/upload/img/<?php echo $temp[$j]; ?>" data-id="<?php echo $temp[$j]; ?>" style="height:110px; width: 150px">
                </div>
            <?php
              }
            }
            ?>
          </div> -->
        </div>
      </div>
    </div>
  </div>
</div>


<!-- <div id="myModal" class="modal fade ab" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLongTitle">Gallery</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <img id="modalImage" class="img-responsive img-thumbnail" src="" style="max-height: 400px;">
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div> -->


<!-- Overlay for the modal -->
<div class="overlay"></div>

<!-- Modal -->
<div class="modal" id="myModal">
    <span class="close">×</span>
    <img id="modalImage" class="img-responsive img-thumbnail" src="" style="max-height: 400px;">
</div>

<script>
    // Close the modal when the close button is clicked
    $(".close").click(function() {
        $(".overlay, .modal").hide();
    });
</script>

<?php include('footer.php') ?>
