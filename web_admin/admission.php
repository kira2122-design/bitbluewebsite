<?php include('header.php'); include('db.php');

$enroll_no_cond = isset($_GET['enroll']) && $_GET['enroll'] ? $_GET['enroll'] : '';
 ?>


<div class="panel panel-primary">
  <div class="panel-heading">
   Search by Date
  </div> 
  <div class="panel-body">

    <div class="row" style="width: 80%;margin: auto;">
    <div class="col-md-6">
        <div class="form-group">
                    <div class="input-group">
                        <label class="control-label input-group-addon">Medium</label>                        
                          <select name="mdm"  id="mdm" class="mando form-control">
                            <option value="">Select One</option>
                            <option value="English">English</option>
                            <option value="Marathi">Marathi</option>
                          </select> 
                    </div>
                </div>
    </div>



    <div class="col-md-6">
        <div class="form-group">
                    <div class="input-group">
                        <label class="control-label input-group-addon">Standard</label>                        
                          <select name="std" id="std" class="mando form-control">
                            <option value="">Select One</option>
                            <option value="Play Group">Play Group</option>
                            <option value="Nursery">Nursery</option>
                            <option value="Jr. Kg.">Jr. Kg.</option>
                            <option value="Sr. Kg">Sr. Kg</option>
                            <option value="1st">First</option>
                            <option value="2nd">Second</option>
                            <option value="3rd">Third</option>
                            <option value="4th">Fourth</option>
                            <option value="5th">Fifth</option>
                            <option value="6th">Sixth</option>
                            <option value="7th">Seventh</option>
                            <option value="8th">Eighth</option>
                            <option value="9th">Nineth</option>
                            <option value="10th">Tenth</option>
                          </select> 
                    </div>
                </div>
    </div>

      </div>

    <div class="row" style="width: 80%;margin: auto;">
      <div class="col-sm-6"> 
            <div class="form-group">
                <div class="input-group">
                    <label class="control-label  input-group-addon">Start Date</label>
                    <input type="date" name="start_date"  id="start_date" class="form-control">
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
  <div class="panel-heading"> Admission Report </div>
    <div class="panel-body">
      <table style="width: 100%;">
        <tr>
          <th>Sr. No.</th>
          <th>Name</th>
          <th>Contact No.</th>
          <th>Medium</th>
          <th>Std</th>
          <th>View</th>
          <th>Delete</th>
        </tr>

      <tbody id="record_table_data">
         <?php $query=mysqli_query($con," SELECT `enroll`, `first_name` , `father_name`, `last_name`, `contact_no`, `std`,`mdm` from admission"); if($query && $query->num_rows > 0){?>

         <?php while($result=mysqli_fetch_row($query)){?>
            <tr>
            <td><?php echo $result[0] ; ?></td>
            <td><?php echo $result[1]." ".$result[2]." ".$result[3]; ?></td>
            <td><?php echo $result[4] ; ?></td>
            <td><?php echo $result[6] ; ?></td>
            <td><?php echo $result[5]; ?></td>
            <td class="hide_panel"><center> <button class="btn btn-primary btn-sm" onclick="admission_print(<?php echo $result[0]; ?>)" ><span class="glyphicon glyphicon-print"></span></button></center></td>
            <td> <button class="btn btn-danger" data-newid ='<?= $result[0]  ?>'  onclick='deleteadmission(this)'> <span class="glyphicon glyphicon-trash"></span> </button> </td>
          </tr>
            
            <?php
    }
        }else{ ?>
        <tr>
            <td colspan="5">NO DATA</td>
            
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
                        var mdm = $('#mdm').val();
                        var std = $('#std').val();
                        if(from_date && to_date){
                          $.ajax({
                            url:"db/filter_admission.php",
                            method:"POST",
                            data:{from_date:from_date,
                              to_date:to_date,
                               fiter_type : 'date',
                               mdm:mdm,
                               std:std
                             },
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
                          url:"db/filter_admission.php",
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
                      function admission_print(enroll) {
    var url = 'view_admission.php?enroll='+ enroll;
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

            function deleteadmission(obj){
              var stdId = obj.dataset.newid;
              if(stdId){
              // delete news 
              // make ajax call 

              var reqObj = {};

              reqObj.stdId =stdId;
              var CallBackFun = function(res){
                window.location.reload();
              };
      //ajax call 
      newAjaxPost('db/delete_admission.php',reqObj,CallBackFun,'txt');


    }

  }



</script>



<?php include('footer.php'); ?>

