<?php include('header.php') ?>

<!-- <style type="text/css">
	.row {
    margin-right: -15px;
    margin-left: -15px;
}
</style> -->

<div class="block">
	<div class="main_head">Online Admission</div>
</div>
<div class="data">
	<form class="sch_admi" method="post" action="#" id="admi_form" enctype="multipart/form-data" onsubmit="return false;">  

       <div class="row">
           <div class="col-md-12"> <br><p class="heading"><b>Students Personal Details</b></p> </div>
       </div>  
        <!-- <div class="row">
            
                <div class="col-md-6"> -->
                    <center>
                        <br>
                        <center  id="stu_img_place"><img src="img/user.png" style="vertical-align:middle;height:120px;width: 120px;" class="stu_img_cls img-thumbnail" ></center> <br>
                        <center><input type="file" name="stu_img" id="stu_img" onchange="store_img('stu_img','stu_img_place')" required>
                            <input type="hidden" name="stu_img_base64" id="stu_img_base64" required>
                        </center>    <br>    
                        <p><b style="color:red;">*&nbsp;&nbsp;</b>Student Image</p>
                    </center>    
                <!-- </div> -->
                
                <!-- <div class="col-md-4">
                    <center>
                        <br>
                        <center  id="parent_img_place"><img src="img/parent.png" style="vertical-align:middle;height:120px;width: 120px;" class="par_img_cls img-thumbnail" ></center> <br>
                        <center><input type="file" name="par_img" id="par_img" onchange="store_img('par_img','parent_img_place')" required>
                            <input type="hidden" name="par_img_base64" id="par_img_base64" required>
                        </center>    <br>   
                        <p><b style="color:red;">*&nbsp;&nbsp;</b>Parents Image [B2 Size]</p> 
                    </center>    
                </div> -->


        <!-- </div> -->


      
        <div class="row">
            
            <div class="col-md-6">
                <div class="form-group">
                    <div class="input-group">
                        <label class="control-label input-group-addon"><b style="color:red;">*&nbsp;&nbsp;</b>Last Name</label>
                        <input type="text" id="" name="last_name" class="mando form-control">
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <div class="input-group">
                        <label class="control-label input-group-addon"><b style="color:red;">*&nbsp;&nbsp;</b>First Name</label>
                        <input type="text" id="" name="first_name" class="mando form-control">
                    </div>
                </div>              
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <div class="input-group">
                        <label class="control-label input-group-addon"><b style="color:red;">*&nbsp;&nbsp;</b>Father's Name</label>
                        <input type="text" id="" name="father_name" class="mando form-control">
                    </div>
                </div>
            </div>
        
        

        
            <div class="col-md-6">
                <div class="form-group">
                    <div class="input-group">
                        <label class="control-label input-group-addon">Aadhar Number</label>
                        <input type="text" id="" name="aadhar_num" class="form-control">
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <div class="input-group">
                        <label class="control-label input-group-addon"><b style="color:red;">*&nbsp;&nbsp;</b>Gender</label>
                        
                            <select name="gender" class="mando form-control">
                                <option value="default">Select One</option>
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                            </select>
                        
                        
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <div class="input-group">
                        <label class="control-label input-group-addon"><b style="color:red;">*&nbsp;&nbsp;</b>Phone No.</label>
                        <input type="number" id="" name="contact_no" class="mando form-control inputpn">
                    </div>
                </div>
            </div>

            
           

            <div class="col-md-6">
                <div class="form-group">
                    <div class="input-group">
                        <label class="control-label input-group-addon"><b style="color:red;">*&nbsp;&nbsp;</b>Caste</label>
                        <select name="caste" class="mando form-control">
                            <option value="default">Select One</option>
                                <option value="SC">SC</option>
                                <option value="ST">ST</option>
                                <option value="VJA">VJA</option>
                                <option value="NT B">NT B</option>
                                <option value="NT D">NT D</option>
                                <option value="SBC">SBC</option>
                                <option value="OBC">OBC</option>
                                <option value="General">General</option>
                            </select>
                        
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <div class="input-group">
                        <label class="control-label input-group-addon">Sub-Caste</label>
                        <input type="text" id="" name="sub_caste" class="form-control">
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <div class="input-group">
                        <label class="control-label input-group-addon"><b style="color:red;">*&nbsp;&nbsp;</b>Religion</label>
                        <!-- <input type="text" id="" name="religion" class="mando form-control"> -->
                        <select name="religion" class="mando form-control">
                            <option value="default">Select </option>
                            <option value="Islam">Islam</option>
                            <option value="Christian">Christian</option>
                            <option value="Sikh">Sikh</option>
                            <option value="Buddhist">Buddhist</option>
                            <option value="Jain">Jain</option>
                            <option value="Parsi">Zorastrian(Parsi)</option>
                            <option value="Hindu">Hindu</option>
                            <option value="Jew">Jew</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                </div>
            </div>

            
       

            <!-- 
            <div class="col-md-6"></div> -->
        

        
            <div class="col-md-6">
                <div class="form-group">
                    <div class="input-group">
                        <label class="control-label input-group-addon"><b style="color:red;">*&nbsp;&nbsp;</b>Mother Tongue</label>
                        <input type="text" id="" name="mother_tongue" class="mando form-control">
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group">
                    <div class="input-group">
                        <label class="control-label input-group-addon">Nationality</label>
                        <input type="text" id="" name="nationality" class="form-control">
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group">
                    <div class="input-group">
                        <label class="control-label input-group-addon"><b style="color:red;">*</b>DOB</label>
                        <input class="mando form-control" type="date" id="dob" name="dob">
                    </div>
                </div>
            </div>

       </div>

        <div class="row" style="display: none;">
            <div class="col-md-12">
                <div class="form-group">
                    <div class="input-group">
                        <label class="control-label input-group-addon"><b style="color:red;">*&nbsp;&nbsp;</b> In words</label>
                        <input type="text" id="" name="in_words" class="form-control">
                    </div>
                </div>
            </div>          
        </div>

        

        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <div class="input-group">
                        <label class="control-label input-group-addon"><b style="color:red;">*&nbsp;&nbsp;</b>Birth Place</label>
                        <input type="text" id="" name="birth_place" class="mando form-control">
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <div class="input-group">
                        <label class="control-label input-group-addon">Blood Group</label>
                        <input type="text" id="" name="blood_group" class="form-control">
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <div class="input-group">
                        <label class="control-label input-group-addon">Differently Abled</label>
                            <select name="differently_abled" class="form-control">
                                <option value="default">Select </option>
                                <option value="Yes">Yes</option>
                                <option value="No">No</option>
                            </select>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="form-group">
                    <div class="input-group">
                        <label class="control-label input-group-addon"> <b style="color:red;">*</b> Correspondance Address</label>
                        <textarea  class="mando form-control" name="address" id="pre_add" onkeyup="valid(this)" onblur="valid(this)"></textarea>
                    </div>
                </div>
            </div>
        
           <!--  <div class="col-md-6">
                <div class="form-group">
                    <div class="input-group">
                        <label class="control-label input-group-addon">  Permanent Address</label>
                        <textarea   class="form-control" name="pre_add" id="pre_add" onkeyup="valid(this)" onblur="valid(this)"></textarea>
                    </div>
                </div>
            </div> -->


            <div class="col-md-6">
                <div class="form-group">
                    <div class="input-group">
                        <label class="control-label input-group-addon">Email Id</label>
                        <input type="email" id="" name="email_id" class="form-control">
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <div class="input-group">
                        <label class="control-label input-group-addon">Area/ Locality</label>
                        <input type="text" id="" name="area" class="form-control">
                    </div> 
                </div>
            </div>

             <div class="col-md-6">
                <div class="form-group">
                    <div class="input-group">
                        <label class="control-label input-group-addon">District</label>
                        <input type="text" id="" name="dist" class="form-control">
                    </div>
                </div>
            </div>

                        <div class="col-md-6">
                <div class="form-group">
                    <div class="input-group">
                        <label class="control-label input-group-addon">State</label>
                        <input type="text" id="" name="state" class="form-control">
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <div class="input-group">
                        <label class="control-label input-group-addon">Pin Code</label>
                        <input type="number" id="" name="pin" class="form-control">
                    </div>
                </div>
            </div>


           

        
</div>
<!-- 
<div class="row">
    <div class="col-md-12"> <br><p class="heading"><b>Students Academic Details</b></p> </div>
</div> -->

        

<div class="row">
            <div class="col-md-6" style="display: none;">
                <div class="form-group">
                    <div class="input-group">
                        <label class="control-label input-group-addon"><b style="color:red;">*&nbsp;&nbsp;</b>Student Id</label>
                        <input type="text" id="" name="std_id" class="form-control">
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <div class="input-group">
                        <label class="control-label input-group-addon"><b style="color:red;">*&nbsp;&nbsp;</b>Admission Type</label>
                        <select name="std_type" id="std_type" class="form-control">
                                <option value="">Select One</option>
                                <option value="School">School</option>
                                <option value="College">College</option>
                            </select>
                    </div>
                </div>
            </div>



            <div class="col-md-6">
                <div class="form-group">
                    <div class="input-group">
                        <label class="control-label input-group-addon"><b style="color:red;">*&nbsp;&nbsp;</b>Medium</label>
                        <select name="mdm" class="form-control">
                                <option value="English">English</option>
                            </select>
                    </div>
                </div>
            </div>

<div id="school" style='display:none;'>
            <div class="col-md-6">
                <div class="form-group">
                    <div class="input-group">
                        <label class="control-label input-group-addon"><b style="color:red;">*&nbsp;&nbsp;</b>Standard</label>
                        <select name="std" class="mando form-control">
                    <option value="Nursery"> &nbsp;&nbsp;Nursery</option>
                    <option value="junior.kg"> &nbsp;&nbsp;junior.kg</option>
                    <option value="senior.kg"> &nbsp;&nbsp;senior.kg</option>             
                    <option value="first"> &nbsp;&nbsp;first</option>
                    <option value="second"> &nbsp;&nbsp;second</option>
                    <option value="third"> &nbsp;&nbsp;third</option>
                    <option value="fourth"> &nbsp;&nbsp;fourth</option>
                    <option value="fifth"> &nbsp;&nbsp;fifth</option>
                    <option value="sixth"> &nbsp;&nbsp;sixth</option>
                    <option value="seventh"> &nbsp;&nbsp;seventh</option>
                    <option value="eighth"> &nbsp;&nbsp;eighth</option>   
                    <option value="ninth"> &nbsp;&nbsp;ninth</option>
                    <option value="tenth"> &nbsp;&nbsp;tenth</option>
                     <option value="F.Y.J.C"> &nbsp;&nbsp;F.Y.J.C</option>
                     <option value="S.Y.J.C"> &nbsp;&nbsp;S.Y.J.C</option>
                            </select>
                    </div>
                </div>
            </div>

</div>



<div id="college" style='display:none;'>
            <div class="col-md-6">
                <div class="form-group">
                    <div class="input-group">
                        <label class="control-label input-group-addon"><b style="color:red;">*&nbsp;&nbsp;</b>Year</label>
                        <select name="year" class="form-control">
                                <option value="default">Select One</option>
                                <option value="F.Y.J.C">F.Y.J.C</option>
                                <option value="S.Y.J.C">S.Y.J.C</option>
                            </select>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <div class="input-group">
                        <label class="control-label input-group-addon"><b style="color:red;">*&nbsp;&nbsp;</b>Course</label>
                        <select name="course" id="course" class="form-control">
                                <option value="default">Select One</option>
                                <option value="Arts">Arts</option>
                                <option value="Commerce">Commerce</option>
                                <option value="Science">Science</option>
                        </select>
                    </div>
                </div>
            </div>



            <div class="col-md-6">
                <div class="form-group">
                    <div class="input-group">
                        <label class="control-label input-group-addon"><b style="color:red;">*&nbsp;&nbsp;</b>Course Name</label>
                            <div   id="science" style="display: none;"  onchange="science()">
                                <select name="science" class="form-control">
                                    <option value="default">Select One</option>
                                    <option value="Sci/Math">Sci/Math</option>
                                    <option value="Sci/Geo">Sci/Geo</option>  
                                </select>
                            </div>
                                <div   id="commerce" style="display: none;" onchange="commerce()">
                                    <select name="commerce" class="form-control">
                                        <option value="default">Select One</option>
                                        <option value="IT/MATH">IT/MATH</option>
                                        <option value="IT/SP">IT/SP</option>
                                    </select>  
                                </div>
                                <div   id="arts" style="display: none;" onchange="arts()">
                                    <select name="arts" class="form-control">
                                        <option value="default">Select One</option>
                                        <option value="Arts">Arts</option>
                                    </select>
                                </div>
                    </div>
                </div>
            </div> 

            <div class="col-md-6">
                <p id="subject_comm" style="display: none;"><b>Subject Name: </b> Economics, BK, SP, MATHS, ENGLISH, OC, IT, EVS</p>
                <p id="subject_sci" style="display: none;"><b>Subject Name: </b> Biology, Physics, Maths, Chemistry, English, IT, E.V.S</p>
            </div>                       

</div>
</div>

<script type="text/javascript">
    function science() { 
        document.getElementById("subject_sci").style.display = "block";
        document.getElementById("subject_comm").style.display = "none";
    }
    function commerce() {
        document.getElementById("subject_comm").style.display = "block";
        document.getElementById("subject_sci").style.display = "none";
    }
</script>








<div class="row">

            <div class="col-md-12">
                <div class="form-group">
                    <div class="input-group">
                        <label class="control-label input-group-addon">Last School Attended</label>
                        <input type="text" id="" name="last_school" class="form-control">
                    </div>
                </div>
            </div>
            <div class="col-md-6" style="display: none;">
              <div class="form-group">
                <div class="input-group">
                  <label for="last_name" class="control-label input-group-addon"><b style="color:red;">*&nbsp;&nbsp;</b> Birth Certificate</label>
                  <input type="file" name="birth_cer" id="birth_cer" class="form-control" onchange="store_img('birth_cer','none','haveTrueSize')" >
                  <input type="hidden" name="birth_img_base64" id="birth_img_base64" >
                </div>
              </div>
            </div>
            <div class="col-md-6" style="display: none;">
              <div class="form-group">
                <div class="input-group">
                  <label for="last_name" class="control-label input-group-addon"> Aadhar Card</label>
                  <input type="file" name="adh_card" id="adh_card" class="form-control" onchange="store_img('adh_card','none','haveTrueSize')" >
                  <input type="hidden" name="adh_img_base64" id="adh_img_base64" >
                </div>
              </div>
            </div>
            <div class="col-md-6" style="display: none;">
              <div class="form-group">
                <div class="input-group">
                  <label for="last_name" class="control-label input-group-addon"> LC Proof</label>
                  <input type="file" name="res_proof" id="res_proof" class="form-control" onchange="store_img('res_proof','none','haveTrueSize')" >
                  <input type="hidden" name="res_img_base64" id="res_img_base64" >
                </div>
              </div>
            </div>
            <div class="col-md-12">
              <div class="form-group">
                <div class="input-group">
                  <label for="last_name" class="control-label input-group-addon"> Result</label>
                  <input type="file" name="chn_name" id="chn_name" class="form-control" onchange="store_img('chn_name','none','haveTrueSize')" >
                  <input type="hidden" name="proof_img_base64" id="proof_img_base64" >
                </div>
                  <p style="color: red;font-size: 15px;"> &nbsp;&nbsp;&nbsp; Note: Only .jpg, .jpeg, .png files are allowed. File size should  not be more than 1MB.</p>
              </div>
            </div>
     
</div>
            
    

    <div class="row">
    <div class="col-md-12"> <br><p class="heading"><b>Family Information</b></p> </div>



        
            <div class="col-md-6">
                <div class="form-group">
                    <div class="input-group">
                        <label class="control-label input-group-addon"><b style="color:red;">*&nbsp;&nbsp;</b>Mother / Guardian's Name</label>
                        <input type="text" id="" name="mother_guardians_name" class="mando form-control">
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <div class="input-group">
                        <label class="control-label input-group-addon">Qualification</label>
                        <input type="text" id="" name="mother_qualification" class="form-control">
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <div class="input-group">
                        <label class="control-label input-group-addon">Occupation</label>
                        <input type="text" id="" name="mother_occupation" class="form-control">
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <div class="input-group">
                        <label class="control-label input-group-addon">Mother Mobile No.</label>
                        <input type="number" id="" name="mother_phno" class="form-control">
                    </div>
                </div>
            </div>
        </div>

                    

        <div class="row">
            <div class="col-md-12">
                <div class="form-group">
                    <div class="input-group">
                        <label class="control-label input-group-addon">Office Address</label>
                        <textarea   class="form-control" name="mother_office_address" id="pre_add" ></textarea>
                    </div>
                </div>
            </div>
        </div>


        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <div class="input-group">
                        <label class="control-label input-group-addon"><b style="color:red;">*&nbsp;&nbsp;</b>Father / Guardian's Name</label>
                        <input type="text" id="" name="father_guardians_name" class="mando form-control">
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <div class="input-group">
                        <label class="control-label input-group-addon">Qualification</label>
                        <input type="text" id="father_qualification" name="father_qualification" class="form-control">
                    </div>
                </div>
            </div>
        
            <div class="col-md-6">
                <div class="form-group">
                    <div class="input-group">
                        <label class="control-label input-group-addon">Occupation</label>
                        <input type="text" id="" name="father_occupation" class="form-control">
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <div class="input-group">
                        <label class="control-label input-group-addon">Father Mobile No.</label>
                        <input type="number" id="" name="father_phno" class="form-control">
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="form-group">
                    <div class="input-group">
                        <label class="control-label input-group-addon">  Office Address</label>
                        <textarea   class="form-control" name="father_office_address" id="pre_add" ></textarea>
                    </div>
                </div>
            </div>
            <div class="col-md-12" style="display: none;">
              <div class="form-group">
                <div class="input-group">
                  <label for="last_name" class="control-label input-group-addon">Parents ID Proof </label>
                  <input type="file" name="id_proof" id="id_proof" class="form-control" onchange="store_img('id_proof','none','haveTrueSize')" >
                  <input type="hidden" name="id_proof_base64" id="id_proof_base64" >
                </div>
              </div>
            </div>
            <div class="col-md-12">
                <div class="form-group">
                    <div class="input-group">
                        <label class="control-label input-group-addon"><b style="color:red;">*&nbsp;&nbsp;</b>Whether any Brother/ Sister of the child is studying in this school</label>
                        <select name="" class="mando form-control sibling">
                            <option value="default">Select One</option>
                                <option value="Yes">Yes</option>
                                <option value="No">No</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
            <!-- <div class="col-md-12 sibling_table" style="display: none">
                <table border= "1" style="width: 90%;margin: auto; ">
                    <tr>
                        <th>Enroll No </th>
                        <th>Name </th>
                        <th>Standard </th>
                        <th>Student Report Card</th>
                        <th></th>
                    </tr>
                    <tr>
                        <td style="padding: 5px;"><input type="number" name="sib_enno[]"></td>
                        <td style="padding: 5px;"><input type="text" name="sib_name[]"></td>
                        <td style="padding: 5px;"><input type="text" name="sib_std[]"></td>
                        <td style="padding: 5px;"><input type="file" name="sib_report[]" id="sib_report" class="form-control" onchange="store_img('sib_report','none','haveTrueSize')" >
                        <input type="hidden" name="sib_base64" id="sib_base64" ></td>
                        <td style="padding: 5px;"><span class="btn btn-sm btn-primary addnextrow"><i class="fa fa-plus"></i></span></td>
                        
                    </tr>
                    
                    
                </table>
            </div> -->


             
             <div class="row">
                <div class="sibling_table" style="display: none">
                <div class="col-md-4" style="">
                    <div class="form-group">
                        <div class="input-group">
                            <label class="control-label input-group-addon"><b style="color:red;">*&nbsp;&nbsp;</b>Enroll No</label>
                            <input type="number" name="sib_enno[]" class="form-control">
                        </div>
                    </div>
                </div>
                <div class="col-md-5" style="">
                    <div class="form-group">
                        <div class="input-group">
                            <label class="control-label input-group-addon"><b style="color:red;">*&nbsp;&nbsp;</b>Name</label>
                            <input type="text" name="sib_name[]" class="form-control">
                        </div>
                    </div>
                    
                </div>
                <div class="col-md-3 " style="">
                    <div class="form-group">
                        <div class="input-group">
                            <label class="control-label input-group-addon"><b style="color:red;">*&nbsp;&nbsp;</b>Standard</label>
                            <input type="text" name="sib_std[]" class="form-control">
                        </div>
                    </div>
                    
                </div>  
                <div class="col-md-1" style="">                                        
                        <span class="btn btn-sm btn-primary addnextdata">Add</span>
                </div>                         
                </div>
                
                                                    
                   
                
            </div>
            <div class="row" >

                                    
                <div class="siblingdata"></div>
                
                <div class="clearfix"></div>
            </div>

 <br>

    



<div class="col-md-12">
        <center><button class="btn btn-md btn-primary sch_ami_submit">Submit</button></center>
        <hr style="color:red;">
</div>
<h5 style=" font-weight: bold;color: red;">Contact us...</h4><p>+919272506749</p>

            </div>

            <br>


</form>
</div>

<?php include('footer.php') ?>







<script src="http://ajax.googleapis.com/ajax/libs/jquery/1.10.2/jquery.min.js">
</script>
<script>
$(document).ready(function(){
    $('#std_type').on('change', function() {
      if ( this.value == 'School')
      {
        $("#school").show();
        $("#college").hide();
      }
      else if ( this.value == 'College')
      {
        $("#college").show();
        $("#school").hide();
      }
      else
      {
        $("#college").hide();
        $("#school").hide();
      }
    });
});


$(document).ready(function(){
    $('#course').on('change', function() {
      if ( this.value == 'Arts')
      {
        $("#arts").show(); $("#commerce").hide(); $("#science").hide();
      }
      else if ( this.value == 'Commerce')
      {
        $("#commerce").show(); $("#arts").hide(); $("#science").hide();
      }
      else if ( this.value == 'Science')
      {
        $("#science").show(); $("#arts").hide(); $("#commerce").hide();
      }
      else
      {
        $("#science").hide(); $("#arts").hide(); $("#commerce").hide();
      }
    });
});

</script>