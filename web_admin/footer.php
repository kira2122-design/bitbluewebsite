</div>


  <script type="text/javascript" src="js/script.js"></script>

  <script type="text/javascript" src="js/userscript.js"></script>

  <script type="text/javascript">
  
  function setNavStyleInwindowLoad(){
  if(typeof(Storage) =="undefined"){
    return;
  }

  var navStyleObj = localStorage.getItem('navStyle');
  if(navStyleObj){
    navStyleObj = JSON.parse(navStyleObj);
    var e = document.getElementById('zzzz');
    var ulEle = document.getElementById('navbar-ul');
    var main= document.querySelector('.main');
    if(e && ulEle && main ){
      e.setAttribute('style',navStyleObj.eleStyle);
      ulEle.setAttribute('class',navStyleObj.ulStyle);
      main.setAttribute('style',navStyleObj.mainStyle);
    }
  }

}

  setNavStyleInwindowLoad();
</script>
</body>
</html>