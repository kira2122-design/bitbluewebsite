$(function () {
    $('.navbar-toggle').click(function () {
        $('.navbar-nav').toggleClass('slide-in');
        $('.side-body').toggleClass('body-slide-in');
        $('#search').removeClass('in').addClass('collapse').slideUp(200);

        /// uncomment code for absolute positioning tweek see top comment in css
        //$('.absolute-wrapper').toggleClass('slide-in');
        
    });
   
   // Remove menu for searching
   $('#search-trigger').click(function () {
        $('.navbar-nav').removeClass('slide-in');
        $('.side-body').removeClass('body-slide-in');

        /// uncomment code for absolute positioning tweek see top comment in css
        //$('.absolute-wrapper').removeClass('slide-in');

    });
});


$(function() {
        var searchBGDIV = $('#searchBG');
        var backgrounds = new Array(
             'url("img/slider/1.jpg")',
             'url("img/slider/2.jpg")',
             'url("img/slider/3.jpg")',
             'url("img/slider/4.jpg")',
             'url("img/slider/5.jpg")'
            );
        var current = 0;

        function nextBackground() {
            searchBGDIV.css('background',
            backgrounds[current = ++current % backgrounds.length]
            );
            searchBGDIV.css("background-position", "center center");
            searchBGDIV.css("background-attachment", "fixed");
            searchBGDIV.css("min-height", "auto");
            searchBGDIV.css("background-size", "100% 100%");
            searchBGDIV.css("background-repeat", "no-repeat");
            setTimeout(nextBackground, 5000);
        }
        setTimeout(nextBackground, 5000);
        searchBGDIV.css('background', backgrounds[0]);
        searchBGDIV.css("min-height", "auto");
        searchBGDIV.css("background-position", "center center");
        searchBGDIV.css("background-attachment", "fixed");
        searchBGDIV.css("background-size", "100% 100%");
        searchBGDIV.css("background-repeat", "no-repeat");
    });