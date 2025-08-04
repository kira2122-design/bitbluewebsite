/* main LOGIN page*/

$(document).on('click','.login-sub',function(event){
	event.preventDefault();
	var login=$('.login-main').serialize();
	var flag5=0;
	$('.login-main').find('input').each(function(){
		if($(this).val()==null||$(this).val()==""){
			flag5++;
		}
	});
	$('.login-main').find('select').each(function(){
			if($(this).val()=="default"){
				flag5++;
			}
		});
		//console.log(login);
	if(flag5==0){
		$.ajax({
			type:'POST',
			datatype:'json',
			url:'check.php',
			data:{
				login:login
			},
			success:function(e){
				//console.log(e);
				var entry=JSON.parse(e);
				//console.log(entry['status']);
				if(entry['status']=='suceed'){
					window.location='career.php';
					//console.log(''+entry['type']+'/index.php');
				}
				else{
					 alert('Invalid Details');
					//swal("", "Enter valid login details", "warning");
				}
			}
		})
	}
	else{
		 alert('please enter login details');
		//swal("", "Please enter username & password", "error");
	}
});

$(document).on('click','.logout-span',function(){
	//alert('here');
	$.ajax({
		url:'logout.php',
		method:'POST',
		datatype:'json',
		success:function(e){
			window.location='index.php';
		}
	});
});

// Admission Form for student from student
function alumni_print(enroll) {
    var url = 'view_reg.php?Enroll='+ enroll;
    window.open(url,'_blank');
}

// Admission Form for student from student
function career_print(career_id) {
    //var institute_id = $(this).data('rcptno');
    var url = 'view_career.php?career_id='+ career_id;
    window.open(url,'_blank');
}

// Admission Form for student from student
function admission_print(Enroll) {
    //var institute_id = $(this).data('rcptno');
    var url = 'view_admission.php?Enroll='+ Enroll;
    window.open(url,'_blank');
}

// Admission Form for student from student
function udaan_print(registration_id) {
    //var institute_id = $(this).data('rcptno');
    var url = 'view_udaan.php?registration_id='+ registration_id;
    window.open(url,'_blank');
}
