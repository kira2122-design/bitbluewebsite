$("#formaddimg").submit(function(e)
    {
        //alert("call"); 
       e.preventDefault();
        
       $elm=$(".btn-submit");
       $elm.hide();
       $elm.after('<i class="fa fa-spinner fa-pulse fa-1x fa-fw submit-loading"></i>');
       var label=document.forms["myform"]["detail"].value;
	   //var picture=document.forms["myform"]["picture"].value;
    if(label=="")
    {
        alert("Label should not be empty");
        return false;
    }
    
    else{
        /*var f = document.getElementById("pict");
        var fcount = f.files.length;
          for(i<fcount;i++){
            var file = $("#pict").get(0).files[i].name; 
            var fr = new FileReader();
            var val1=file;
            var val=fr.readAsDataURL($("#pict").val(val1));
            console.log(val);
            var input = document.createElement("input"); 
            input.setAttribute("type", "hidden"); 
            input.setAttribute("name", "all_img[]"); 
            input.setAttribute("value", val); //append to form element that you want . 
            document.getElementById("formaddimg").appendChild(input);
        }
        
        f.disabled=true;*/

        var formData = new FormData(this);
        $.ajax({
            type: 'POST',
            url : "db/userfunction.php",
            data:formData,
            cache:false,
            contentType: false,
            processData: false,
            success: function(data)
            {
                //alert(data);
                $(".submit-loading").remove();
                $elm.show();
                var data = jQuery.parseJSON(data);
                if(data.valid)
                {
                    alert(data.msg);
                    window.location.reload();
                }
                else
                {
                    alert(data.msg);
                    return false;
                }

            }
        });
        }
    });



$('.delgalleryimages').click(function(){
    //alert("date");
    var rowid = $(this).attr("data-newid");
    
    $.ajax({
        type : 'POST',
        url : "db/userfunction.php",
        data :  {
            rowid : rowid,
            delgalleryimg : true
        },
        success : function(data)
        {
            var data = jQuery.parseJSON(data);
            if(data.valid == "1")
            {
                window.location.reload();
                
                alert(data.message);
                return false;
            }
            else
            {
               alert(data.message);
                return false;
            }
            return false;
        }
    });
    return false;
});
