<?php include('db.php'); ?>


<script src="js/scroller.js"></script>




<style type="text/css">
    .news{ height: 50px;padding-left: 0px;} 
    .news li{padding-bottom: 10px;width: 100%;text-align: left;padding-left: 10%;color: #ffc814 !important;text-transform: capitalize;}
    .news li a{color: #ffc814 !important;}


</style>

<script type="text/javascript">
    $(function(){
        $('.news').infiniteslide({
            speed: 20,
            direction: 'up'
        });
    });
</script>


<div class="module" style="width: 100%;">

    <ul class="news">
    

    <?php $query=mysqli_query($con," SELECT `news`,`news_link` , news_id  from upd_news");
        if($query && $query->num_rows > 0){?>
            <?php while($result=mysqli_fetch_assoc($query)){?>
                <li><img src="img/blog/news.png" style="width:30px;">
                    <a href="<?php echo nl2br($result['news_link']) ; ?>"><?php echo nl2br($result['news']) ; ?></a></li>
                
                <?php } }else{ ?>
                
                <li> <td colspan="5">NO DATA</td> </li>
                
            <?php } ?> 



    </ul>
</div>





