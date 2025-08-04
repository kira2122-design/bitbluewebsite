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
            <div class="col-md-12"> <br>
                <p class="heading"><b>Students Personal Details</b></p>
            </div>
        </div>
        <!-- <div class="row">
            
                <div class="col-md-6"> -->
        <center>
            <br>
            <center id="stu_img_place"><img src="img/user.png" style="vertical-align:middle;height:120px;width: 120px;" class="stu_img_cls img-thumbnail"></center> <br>
            <center><input type="file" name="stu_img" id="stu_img" onchange="store_img('stu_img','stu_img_place')" required>
                <input type="hidden" name="stu_img_base64" id="stu_img_base64" required>
            </center> <br>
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

            <div class="col-md-12">
                <div class="form-group">
                    <div class="input-group">
                        <label class="control-label input-group-addon">Permanent Education Number (PEN)</label>
                        <input type="text" id="" name="pen_number" class="form-control">
                    </div>
                </div>
            </div>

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
                        <input class="mando form-control" type="date" id="dob" name="dob" onchange="calculateAge()">
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <div class="input-group">
                        <label class="control-label input-group-addon">Age</label>
                        <input class="form-control" type="text" id="age" name="age" placeholder="Enter Years and Months" readonly>
                    </div>
                </div>
            </div>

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
                        <label class="control-label input-group-addon">Birth Taluka</label>
                        <input type="text" id="" name="birth_tal" class="form-control">
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <div class="input-group">
                        <label class="control-label input-group-addon">Birth District</label>
                        <input type="text" id="" name="birth_dist" class="form-control">
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <div class="input-group">
                        <label class="control-label input-group-addon">Birth State</label>
                        <input type="text" id="" name="birth_state" class="form-control">
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <div class="input-group">
                        <label class="control-label input-group-addon">Birth Country</label>
                        <input type="text" id="" name="birth_count" class="form-control">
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
                        <label class="control-label input-group-addon"> <b style="color:red;">*</b> Present Address</label>
                        <textarea class="mando form-control" name="address" id="pre_add" onkeyup="valid(this)" onblur="valid(this)"></textarea>
                    </div>
                </div>
            </div>

            <div class="col-md-12">
                <div class="form-group">
                    <div class="input-group">
                        <label class="control-label input-group-addon"> Permanent Address</label>
                        <textarea class="form-control" name="address" id="perm_add" onkeyup="valid(this)" onblur="valid(this)"></textarea>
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
                        <label class="control-label input-group-addon">Residence Tel</label>
                        <input type="number" id="" name="res_tel_no" class="form-control">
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
                            <div id="science" style="display: none;" onchange="science()">
                                <select name="science" class="form-control">
                                    <option value="default">Select One</option>
                                    <option value="Sci/Math">Sci/Math</option>
                                    <option value="Sci/Geo">Sci/Geo</option>
                                </select>
                            </div>
                            <div id="commerce" style="display: none;" onchange="commerce()">
                                <select name="commerce" class="form-control">
                                    <option value="default">Select One</option>
                                    <option value="IT/MATH">IT/MATH</option>
                                    <option value="IT/SP">IT/SP</option>
                                </select>
                            </div>
                            <div id="arts" style="display: none;" onchange="arts()">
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
            <div class="col-md-6">
                <div class="form-group">
                    <div class="input-group">
                        <label class="control-label input-group-addon">Last School Standard</label>
                        <input type="text" id="" name="last_sch_std" class="form-control">
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <div class="input-group">
                        <label class="control-label input-group-addon">Last School Location</label>
                        <input type="text" id="" name="last_sch_location" class="form-control">
                    </div>
                </div>
            </div>
            <div class="col-md-6" style="display: none;">
                <div class="form-group">
                    <div class="input-group">
                        <label for="last_name" class="control-label input-group-addon"><b style="color:red;">*&nbsp;&nbsp;</b> Birth Certificate</label>
                        <input type="file" name="birth_cer" id="birth_cer" class="form-control" onchange="store_img('birth_cer','none','haveTrueSize')">
                        <input type="hidden" name="birth_img_base64" id="birth_img_base64">
                    </div>
                </div>
            </div>
            <div class="col-md-6" style="display: none;">
                <div class="form-group">
                    <div class="input-group">
                        <label for="last_name" class="control-label input-group-addon"> Aadhar Card</label>
                        <input type="file" name="adh_card" id="adh_card" class="form-control" onchange="store_img('adh_card','none','haveTrueSize')">
                        <input type="hidden" name="adh_img_base64" id="adh_img_base64">
                    </div>
                </div>
            </div>
            <div class="col-md-6" style="display: none;">
                <div class="form-group">
                    <div class="input-group">
                        <label for="last_name" class="control-label input-group-addon"> LC Proof</label>
                        <input type="file" name="res_proof" id="res_proof" class="form-control" onchange="store_img('res_proof','none','haveTrueSize')">
                        <input type="hidden" name="res_img_base64" id="res_img_base64">
                    </div>
                </div>
            </div>
            <div class="col-md-12">
                <div class="form-group">
                    <div class="input-group">
                        <label for="res_proof" class="control-label input-group-addon"> Result</label>
                        <input type="file" name="res_proof" id="res_proof" class="form-control" onchange="store_img('chn_name','none','haveTrueSize')">
                        <input type="hidden" name="proof_img_base64" id="proof_img_base64">
                    </div>
                    <p style="color: red;font-size: 15px;"> &nbsp;&nbsp;&nbsp; Note: Only .jpg, .jpeg, .png files are allowed. File size should not be more than 1MB.</p>
                </div>
            </div>

            <div class="col-md-12">
                <div class="form-group">
                    <div class="input-group">
                        <label class="control-label input-group-addon">UDISE Number</label>
                        <input type="text" id="" name="udise_no" class="form-control">
                    </div>
                </div>
            </div>

            <div class="col-md-12">
                <div class="form-group">
                    <div class="input-group input-group-addon" style="text-align: left;">
                        <label class="control-label" style="font-weight: normal !important;">Knowledge of English Language:&nbsp;&nbsp;
                            &nbsp;</label>
                        <label class="checkbox-inline" style="transform: scale(1.2); margin-right: 20px;">
                            <input type="checkbox" name="english_skills[]" value="Read"> Read
                        </label>
                        <label class="checkbox-inline" style="transform: scale(1.2); margin-right: 20px;">
                            <input type="checkbox" name="english_skills[]" value="Write"> Write
                        </label>
                        <label class="checkbox-inline" style="transform: scale(1.2); margin-right: 20px;">
                            <input type="checkbox" name="english_skills[]" value="Speak"> Speak
                        </label>
                    </div>
                </div>
            </div>


            <div class="col-md-6">
                <div class="form-group">
                    <div class="input-group">
                        <label class="control-label input-group-addon"><b style="color:red;">*&nbsp;&nbsp;</b>Transport Required</label>
                        <select name="trans_req" id="trans_req" class="mando form-control" onchange="togglePlaceField()">
                            <option value="default">Select One</option>
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="col-md-6" id="placeField" style="display:none;">
                <div class="form-group">
                    <div class="input-group">
                        <label class="control-label input-group-addon">Place</label>
                        <input type="text" id="trans_place" name="trans_place" class="form-control">
                    </div>
                </div>
            </div>


        </div>



        <div class="row">
            <div class="col-md-12"> <br>
                <p class="heading"><b>Family Information</b></p>
            </div>




            <div class="col-md-12">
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
            <div class="col-md-12">
                <div class="form-group">
                    <div class="input-group">
                        <label class="control-label input-group-addon">Mother Anual Income</label>
                        <input type="text" id="" name="mother_anual_inc" class="form-control">
                    </div>
                </div>
            </div>
        </div>



        <div class="row">

            <div class="col-md-12">
                <div class="form-group">
                    <div class="input-group">
                        <label class="control-label input-group-addon">Office Address</label>
                        <textarea class="form-control" name="mother_office_address" id="pre_add"></textarea>
                    </div>
                </div>
            </div>
        </div>


        <div class="row">
            <div class="col-md-12">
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
            <div class="col-md-6">
                <div class="form-group">
                    <div class="input-group">
                        <label class="control-label input-group-addon">Father Anual Income</label>
                        <input type="text" id="" name="father_anual_inc" class="form-control">
                    </div>
                </div>
            </div>
        </div>
        <div class="row">

            <div class="col-md-12">
                <div class="form-group">
                    <div class="input-group">
                        <label class="control-label input-group-addon"> Office Address</label>
                        <textarea class="form-control" name="father_office_address" id="pre_add"></textarea>
                    </div>
                </div>
            </div>
            <div class="col-md-12" style="display: none;">
                <div class="form-group">
                    <div class="input-group">
                        <label for="last_name" class="control-label input-group-addon">Parents ID Proof </label>
                        <input type="file" name="id_proof" id="id_proof" class="form-control" onchange="store_img('id_proof','none','haveTrueSize')">
                        <input type="hidden" name="id_proof_base64" id="id_proof_base64">
                    </div>
                </div>
            </div>
            <div class="col-md-12">
                <div class="form-group">
                    <div class="input-group">
                        <label class="control-label input-group-addon">Number of children in Family</label>
                        <input type="number" id="no_of_child" name="no_of_child" class="form-control">
                    </div>
                </div>
                <div id="ageFieldsContainer"></div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <div class="input-group">
                        <label class="control-label input-group-addon"><b style="color:red;">*&nbsp;&nbsp;</b>Family doctor</label>
                        <input type="text" id="" name="family_doc" class="mando form-control">
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <div class="input-group">
                        <label class="control-label input-group-addon"><b style="color:red;">*&nbsp;&nbsp;</b>Contact No.</label>
                        <input type="number" id="" name="doc_phno" class="mando form-control inputpn">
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
                <div class="col-md-8" style="">
                    <div class="form-group">
                        <div class="input-group">
                            <label class="control-label input-group-addon"><b style="color:red;">*&nbsp;&nbsp;</b>Name</label>
                            <input type="text" name="sib_name[]" class="form-control">
                        </div>
                    </div>

                </div>
                <div class="col-md-6 " style="">
                    <div class="form-group">
                        <div class="input-group">
                            <label class="control-label input-group-addon"><b style="color:red;">*&nbsp;&nbsp;</b>Standard</label>
                            <input type="text" name="sib_std[]" class="form-control">
                        </div>
                    </div>

                </div>
                <div class="col-md-6" style="">
                    <span class="btn btn-sm btn-primary addnextdata">Add More</span>
                </div>
            </div>


        </div>
        <div class="row">

            <div class="siblingdata"></div>

            <div class="clearfix"></div>

        </div>








        <br>





        <div class="col-md-12">
            <center><button class="btn btn-md btn-primary sch_ami_submit">Submit</button></center>
        </div>

</div>
<div class="col-sm-12" style="padding: 0px;">
    <div class="data">
        <div class="head">
            For any query Contact us on:&nbsp; +91- 9272506749
        </div>
    </div>
</div>

</form>
</div>

<?php include('footer.php') ?>







<!-- <script src="http://ajax.googleapis.com/ajax/libs/jquery/1.10.2/jquery.min.js">
</script> -->

<script>
    function calculateAge() {
        var dob = document.getElementById('dob').value;
        var today = new Date();
        var birthDate = new Date(dob);
        var ageInMilliseconds = today - birthDate;

        var years = Math.floor(ageInMilliseconds / (365.25 * 24 * 60 * 60 * 1000));
        var months = Math.floor((ageInMilliseconds % (365.25 * 24 * 60 * 60 * 1000)) / (30.44 * 24 * 60 * 60 * 1000));

        var ageField = document.getElementById('age');
        ageField.value = years + " years and " + months + " months";
    }


    function togglePlaceField() {
        var transReqSelect = document.getElementById('trans_req');
        var placeField = document.getElementById('placeField');
        var placeInput = document.getElementById('trans_place');

        if (transReqSelect.value === 'Yes') {
            placeField.style.display = 'block';
        } else {
            placeField.style.display = 'none';
            placeInput.value = null;
        }
    }


    $('.sibling').on('change', function() {
        var selectedValue = $(this).val();
        var siblingTable = $('.sibling_table');
        if (selectedValue === 'Yes') {
            siblingTable.show();
        } else {
            siblingTable.hide();
        }
    });


    $(document).on('click', '.addnextdata', function(event) {
        $(".siblingdata").append('<div class="row" style="">' +

            '<div class="col-md-4">' +
            '<div class="form-group">' +
            '<div class="input-group">' +
            '<label class="control-label input-group-addon"><b style="color:red;">*&nbsp;&nbsp;</b>Enroll No</label>' +

            '<input type="number" name="sib_enno[]" class="form-control">' +
            '</div>' +
            '</div>' +

            '</div>' +
            '<div class="col-md-8">' +
            '<div class="form-group">' +
            '<div class="input-group">' +
            '<label class="control-label input-group-addon"><b style="color:red;">*&nbsp;&nbsp;</b>Name</label>' +

            '<input type="text" name="sib_name[]" class="form-control">' +
            '</div>' +
            '</div>' +


            '</div>' +
            '<div class="col-md-6">' +
            '<div class="form-group">' +
            '<div class="input-group">' +
            '<label class="control-label input-group-addon"><b style="color:red;">*&nbsp;&nbsp;</b>Standard</label>' +

            '<input type="text" name="sib_std[]" class="form-control">' +
            '</div>' +
            '</div>' +


            '</div>' +
            '<div class="col-md-1">' +
            '<span class="btn btn-sm btn-danger RemoveDiv">Delete</span>' +
            '</div>' +

            '</div>');
    });

    $(document).on('click', '.RemoveDiv', function(event) {
        $(this).closest('.row').remove();
    });
</script>

<script>
    $(document).ready(function() {
        $('#std_type').on('change', function() {
            if (this.value == 'School') {
                $("#school").show();
                $("#college").hide();
            } else if (this.value == 'College') {
                $("#college").show();
                $("#school").hide();
            } else {
                $("#college").hide();
                $("#school").hide();
            }
        });
    });


    $(document).ready(function() {
        $('#course').on('change', function() {
            if (this.value == 'Arts') {
                $("#arts").show();
                $("#commerce").hide();
                $("#science").hide();
            } else if (this.value == 'Commerce') {
                $("#commerce").show();
                $("#arts").hide();
                $("#science").hide();
            } else if (this.value == 'Science') {
                $("#science").show();
                $("#arts").hide();
                $("#commerce").hide();
            } else {
                $("#science").hide();
                $("#arts").hide();
                $("#commerce").hide();
            }
        });
    });
</script>

<script type="text/javascript">
    /////////////  add Student ////////////

    $('#admi_form').submit(function(e) {
        e.preventDefault();
        // alert()
        var formData = new FormData(this);
        /*var birth_cer = $('#birth_cer').val();
        birthcer = birth_cer.substr(12);
        alert(birthcer);*/
        var flag2 = 0;
        /*var stu_img = localStorage.getItem('stu_img');
        if (stu_img === null || stu_img === undefined || stu_img == "") {
            stu_img = "";
        }*/
        var student_img = $('#stu_img').val();
        var parent_img = $('#par_img').val();
        var birth_cert = $('#birth_cer').val();

        if (student_img == '') {
            alert('Upload Student Image');
            return false;
        }
        /*if(parent_img=='')
        {
          alert('Upload Parent Image');
          return false;
        }*/
        //   if (chn_name == '') {
        //     alert('Upload Result');
        //     return false;
        //   }
        $('.sch_admi').find('.mando').each(function() {
            if ($(this).val() == null || $(this).val() == "") {
                flag2++;

            }
        });
        $('.sch_admi').find('.mando').each(function() {
            if ($(this).val() == "default") {
                flag2++;
            }
        });

        var selectedValues = [];
        $("input[name='english_skills']:checked").each(function() {
            selectedValues.push($(this).val());
        });
        var EngSkills = selectedValues.join(", ");

        var ageValues = [];
        $('input[name^="ageOfChilds"]').each(function() {
            ageValues.push($(this).val());
        });

        var AgeOfChilds = ageValues.join(", ");



        if (flag2 == 0) {
            formData.append('EngSkills', EngSkills);
            formData.append('AgeOfChilds', AgeOfChilds);
            $.ajax({
                type: 'POST',
                url: 'db/admission_std.php',
                data: formData,
                contentType: false,
                processData: false,
                success: function(data) {
                    res = JSON.parse(data);
                    if (res['status'] == 'success') {

                        window.location = "view_admission.php?Enroll=" + res['id'];
                    } else {
                        alert(res['msg']);
                    }
                },
            })

        } else {
            alert("Fields marked with (*) are required.");

        }
    })

    // $(document).on('click', '.sch_ami_submit', function (event) {
    //   event.preventDefault();
    //   var add_sch_ami = $('.sch_admi').serialize();
    //   /*var birth_cer = $('#birth_cer').val();
    //   birthcer = birth_cer.substr(12);
    //   alert(birthcer);*/
    //   var flag2 = 0;
    //   /*var stu_img = localStorage.getItem('stu_img');
    //   if (stu_img === null || stu_img === undefined || stu_img == "") {
    //       stu_img = "";
    //   }*/
    //   var student_img = $('#stu_img').val();
    //   var parent_img = $('#par_img').val();
    //   var birth_cert = $('#birth_cer').val();

    // //   if (student_img == '') {
    // //     alert('Upload Student Image');
    // //     return false;
    // //   }
    // //   /*if(parent_img=='')
    // //   {
    // //     alert('Upload Parent Image');
    // //     return false;
    // //   }*/
    // //   if (chn_name == '') {
    // //     alert('Upload Result');
    // //     return false;
    // //   }
    // //   $('.sch_admi').find('.mando').each(function () {
    // //     if ($(this).val() == null || $(this).val() == "") {
    // //       flag2++;

    // //     }
    // //   });
    // //   $('.sch_admi').find('.mando').each(function () {
    // //     if ($(this).val() == "default") {
    // //       flag2++;
    // //     }
    // //   });

    //   var selectedValues = [];
    //   $("input[name='english_skills']:checked").each(function () {
    //                 selectedValues.push($(this).val());
    //             });
    // var EngSkills = selectedValues.join(", ");

    // var ageValues = [];
    //             $('input[name^="ageOfChilds"]').each(function() {
    //                 ageValues.push($(this).val());
    //             });

    //             var AgeOfChilds = ageValues.join(", ");


    //   if (flag2 == 0) {

    //     // $('.sch_ami_submit').attr('disabled', 'true')  // disable Button
    //     $.ajax({
    //       type: 'POST',
    //       datatype: 'json',
    //       url: 'db/admission_std.php',

    //       data: {
    //         add_sch_ami: add_sch_ami,
    //         EngSkills:EngSkills,
    //         AgeOfChilds:AgeOfChilds,
    //         /*birth_cer: birthcer*/
    //         //stu_img: stu_img
    //       }
    //     }).done(function (data) {
    //         console.log(data)
    //       //window.location = "form.php";
    //       //alert(data);
    //       //return false;

    //     //   window.location = "view_admission.php";
    //     })
    //   }
    //   else {
    //     alert('Fill all the details');

    //   }
    // });
</script>

<script>
    $(document).ready(function() {
        $('#no_of_child').on('input', function() {
            var numberOfChildren = $(this).val();
            generateAgeFields(numberOfChildren);
        });

        function generateAgeFields(numberOfFields) {
            var ageFieldsContainer = $('#ageFieldsContainer');
            ageFieldsContainer.empty();

            for (var i = 1; i <= numberOfFields; i++) {
                var ageInput = $('<input>')
                    .attr('type', 'number')
                    .attr('class', 'form-control')
                    .attr('placeholder', 'Age of Child ' + i)
                    .attr('name', 'ageOfChilds[]');

                var ageInputGroup = $('<div>')
                    .attr('class', 'input-group')
                    .append(ageInput);

                var ageFormGroup = $('<div>')
                    .attr('class', 'form-group')
                    .append(ageInputGroup);

                ageFieldsContainer.append(ageFormGroup);
            }
        }
    });
</script>