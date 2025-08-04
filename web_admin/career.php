<?php include('header.php'); include('db.php'); ?>


<div class="panel panel-primary">
  <div class="panel-heading">
   Search by Date
  </div>
  <div class="panel-body">
    <div class="row" style="width: 80%;margin: auto;">
      <div class="col-sm-6"> 
            <div class="form-group">
                <div class="input-group">
                    <label class="control-label  input-group-addon">Start Date</label>
                    <input type="date" name="start_date"  id="start_date"class="form-control">
        </div></div></div>

        <div class="col-sm-6"> 
            <div class="form-group">
                <div class="input-group">
                    <label class="control-label  input-group-addon">End Date</label>
                    <input type="date" name="end_date" id="end_date" class="form-control">
        </div></div></div>

        <div class="col-sm-12">
          <center><button class="btn btn-primary" onclick="date_filter()">SUBMIT</button></center>
        </div> 

      </div>
    </div>
</div>


<div class="panel panel-primary">
  <div class="panel-heading">
    Serach  Reports
  </div>
  <div class="panel-body">
    <div class="row" style="width: 80%;margin: auto;">
      <div class="col-sm-4"> 
            <div class="form-group">
                <div class="input-group">
                    <label class="control-label  input-group-addon">Sr. No.</label>
                    <input type="text" name="enroll" id="enroll"  class="form-control">
        </div></div></div>

        <div class="col-sm-4"> 
            <div class="form-group">
                <div class="input-group">
                    <label class="control-label  input-group-addon">Name</label>
                    <input type="text" name="name" id="name" class="form-control">
        </div></div></div>

        <div class="col-sm-4"> 
            <div class="form-group">
                <div class="input-group">
                    <label class="control-label  input-group-addon">Contact</label>
                    <input type="text" name="contact_num" id="contact_num" class="form-control">
        </div></div></div>

        <div class="col-sm-12">
          <center><button class="btn btn-primary" onclick="other_filter()">SUBMIT</button></center>
        </div> 

      </div>
    </div>
</div>


<div class="panel panel-primary">
  <div class="panel-heading"> Career Report </div>
    <div class="panel-body">
      <table style="width: 100%;">
        <tr>
          <th>Sr. No.</th>
          <th>Name</th>
          <th>Date of Birth</th>
          <th>Contact No</th>
          <th>Qualification</th>
          <th>View</th>
          <th>Document</th>
          <th>Delete</th>
        </tr>
        <!-- table body -->
      <tbody id="record_table_data">
         <?php
$query=mysqli_query($con," SELECT `career_id`, `name`, `dob`, `phno`, `std`,`Resume_name` from career");

if($query && $query->num_rows > 0){

?>
         <?php
    while($result=mysqli_fetch_row($query)){      
            ?>
            <tr>
            <td><?php echo $result[0] ; ?></td>
            <td><?php echo $result[1]; ?></td>
            <td><?php echo $result[2] ; ?></td>
            <td><?php echo $result[3]; ?></td>
            <td><?php echo $result[4]; ?></td>
            <td class="hide_panel"><center> <button class="btn btn-primary btn-sm" onclick="career_print(<?php echo $result[0]; ?>)" ><span class="glyphicon glyphicon-print"></span></button></center></td>   

            <td><a href="../uploads/<?php echo $result[5] ?>" target="_blank" class="btn btn-success btn-sm"><span class="glyphicon glyphicon-file"></span></a></td>

            <td><button class="btn btn-danger" data-newid ='<?= $result[0]  ?>'  onclick='deletecareer(this)'><span class="glyphicon glyphicon-trash"></span></button> </td>
          </tr>
            
            <?php } }else{ ?> 
          <tr>
            <td colspan="12">NO DATA</td>            
          </tr>
        <?php } ?>
      </tbody>
      </table>
    </div>
</div>

<!--jquery filter-->

 <script type="text/javascript">
                      function date_filter(){
                        var from_date = $('#start_date').val();
                        var to_date = $('#end_date').val();
                        if(from_date && to_date){
                          $.ajax({
                            url:"db/filter_career.php",
                            method:"POST",
                            data:{from_date:from_date,to_date:to_date, fiter_type : 'date'},
                            success:function(data)
                            {
                              $('#record_table_data').html(data);
                            }
                          });
                        }else{
                          alert('Please select from date & to date');
                        }
                      }


                      function other_filter()
                      { 
                       var enroll = $('#enroll').val();
                        name = $('#name').val();
                        contact_num = $('#contact_num').val();
                        if(enroll || name || contact_num)
                        {
                        $.ajax({
                          url:"db/filter_career.php",
                          method:"POST",
                          data:{enroll:enroll,name:name,contact_num:contact_num},
                          success:function(data)
                          {
                            $('#record_table_data').html(data);
                          }
                        });
                      } else 
                      {
                        alert('Please enter aleast one field');
                      }
                        }

                          //viewing data
                         function career_print(enroll) {
                         var url = 'view_career.php?career_id='+ enroll;
                          window.location.href=url;
                            }


                    </script>
<!--end jquery-->



        <script type="text/javascript">

            // New Ajax Post Method 
            function newAjaxPost(url,paramsObj,callBackFunction,responseType ,async){

              var params = "data=" + JSON.stringify(paramsObj) ,  
              async = async || true ,
              resType = responseType || 'json' ;

              var xhr = new XMLHttpRequest();
              xhr.open("POST", url, async);
              xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
              xhr.onreadystatechange = function () {
                if(xhr.readyState == 4 && xhr.status == 200) {
                  var resData = ( resType == 'json' ? JSON.parse(xhr.responseText) : xhr.responseText );
                  callBackFunction(resData); // Call Back 
                }
              };

              xhr.send(params);
            }

            function deletecareer(obj){
              var careerId = obj.dataset.newid;
              if(careerId){
              // delete news 
              // make ajax call 

              var reqObj = {};

              reqObj.careerId =careerId;
              var CallBackFun = function(res){
                window.location.reload();
              };
      //ajax call 
      newAjaxPost('db/delete_career.php',reqObj,CallBackFun,'txt');


    }

  }



</script>

<?php include('footer.php'); ?>

