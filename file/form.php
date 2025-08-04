<?php 
?><form class="sch_admi" method="post" action="#" id="admi_form">


    <div class="col-sm-12">
        <div class="row">
            <h4><b>A. Information of My Child</b></h4>
        </div>
    </div>
            
        <div class="row">
                <div class="col-md-12">
                    <center>
                        <center  id="stu_img_place"><img src="img/std1.png" style="vertical-align:middle;height:120px;width: 120px;" class="stu_img_cls img-thumbnail" ></center> <br>
                        <center><input type="file" name="stu_img" id="stu_img" onchange="store_img('stu_img','stu_img_place')">
                            <input type="hidden" name="stu_img_base64" id="stu_img_base64" >
                        </center>    <br>       
                    </center>    
                </div>
            </div>
       
<div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <div class="input-group">
                        <label class="control-label input-group-addon"><b style="color:red;">*&nbsp;&nbsp;</b>Last Name</label>
                        <input type="text"  name="last_name" class="mando form-control">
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
                                <option value="OPEN">OPEN</option>
                                <option value="OBC">OBC</option>
                                <option value="SC">SC</option>
                                <option value="ST">ST</option>
                                <option value="NT">NT</option>
                                <option value="OTHER">OTHER</option>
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
                        <label class="control-label input-group-addon">Religion</label>
                        <input type="text" id="" name="religion" class="form-control">
                    </div>
                </div>
            </div>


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

            <div class="col-md-6">
                <div class="form-group">
                    <div class="input-group">
                        <label class="control-label input-group-addon">In words</label>
                        <input type="text" id="" name="in_words" class="form-control">
                    </div>
                </div>
            </div> 


                        <div class="col-md-6">
                <div class="form-group">
                    <div class="input-group">
                        <label class="control-label input-group-addon">Birth Place</label>
                        <input type="text" id="" name="birth_place" class="form-control">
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
                        <label class="control-label input-group-addon"> <b style="color:red;">*</b> Address</label>
                        <textarea  class="mando form-control" name="address" id="pre_add" onkeyup="valid(this)" onblur="valid(this)"></textarea>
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
                        <label class="control-label input-group-addon">District</label>
                        <input type="text" id="" name="dist" class="form-control">
                    </div>
                </div>
            </div>
    </div>


<div class="col-sm-12">
    <div class="row"> 
        <h4><b>B. Admission to be taken for :</b></h4>
    </div>            
</div>
    <div class="row"> 

    <div class="col-md-6">
                <div class="form-group">
                    <div class="input-group">
                        <label class="control-label input-group-addon"><b style="color:red;">*&nbsp;&nbsp;</b>Student Id</label>
                        <input type="text" id="" name="std_id" class="mando form-control">
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <div class="input-group">
                        <label class="control-label input-group-addon"><b style="color:red;">*&nbsp;&nbsp;</b>Medium</label>
                        <select name="mdm" class="mando form-control">
                                <option value="Default">Select One</option>
                                <option value="English">English</option>
                                <option value="Marathi">Marathi</option>
                            </select>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <div class="input-group">
                        <label class="control-label input-group-addon"><b style="color:red;">*&nbsp;&nbsp;</b>Standard</label>
                        <select name="std" class="mando form-control">
                            <option value="Play Group"> &nbsp;&nbsp;Play Group</option>
                    <option value="Nursery"> &nbsp;&nbsp;Nursery</option>
                    <option value="Jr. Kg."> &nbsp;&nbsp;Jr. Kg.</option>
                    <option value="Sr. Kg"> &nbsp;&nbsp;Sr. Kg</option>             
                    <option value="First"> &nbsp;&nbsp;1st</option>
                    <option value="Second"> &nbsp;&nbsp;2nd</option>
                    <option value="Third"> &nbsp;&nbsp;3rd</option>
                    <option value="Fourth"> &nbsp;&nbsp;4th</option>
                    <option value="Fifth"> &nbsp;&nbsp;5th</option>
                    <option value="Sixth"> &nbsp;&nbsp;6th</option>
                    <option value="Seventh"> &nbsp;&nbsp;7th</option>
                    <option value="Eighth"> &nbsp;&nbsp;8th</option>   
                    <option value="Ninth"> &nbsp;&nbsp;9th</option>
                    <option value="Tenth"> &nbsp;&nbsp;10th</option>
                            </select>
                    </div>
                </div>
            </div>
    
        
            <div class="col-md-6">
                <div class="form-group">
                    <div class="input-group">
                        <label class="control-label input-group-addon">Last School</label>
                        <input type="text" id="" name="last_school" class="mando form-control">
                    </div>
                </div>
            </div>

        </div>


    <div class="col-sm-12">
        <div class="row">
            <h4><b>C. Family Information</b></h4>
        </div>
    </div>


    <div class="row">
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

             <div class="col-md-12">
                <div class="form-group">
                    <div class="input-group">
                        <label class="control-label input-group-addon">  Office Address</label>
                        <textarea   class="form-control" name="mother_office_address" id="pre_add" ></textarea>
                    </div>
                </div>
            </div>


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


            <div class="col-md-12">
                <div class="form-group">
                    <div class="input-group">
                        <label class="control-label input-group-addon">  Office Address</label>
                        <textarea   class="form-control" name="father_office_address" id="pre_add" ></textarea>
                    </div>
                </div>
            </div>
</div>

<div class="col-md-12">
    <center><button class="btn btn-md btn-primary sch_ami_submit">Submit</button></center>
</div>


</form>
<br>




