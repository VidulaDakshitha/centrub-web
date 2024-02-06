<title>Centrum Marine Consultancy</title>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
<meta name="description" content="We are a team that is highly focused around the Maritime Industry. Thriving on three business verticals, our lean structure helps us to remain cost conscious at all times and in whatever we do.">
<meta name="keywords" content="Centrum Marine Consultancy, Centrum-Marine, Centrum Marine, centrum-marine.net, Recruitment, Shipman jobs, Seamen, Ship Crew,cruise ship jobs,work on cruise ships,current vacancies,recruitment agents,cruise lines">
<!-- Favicon Images -->
     <!--<link rel="icon" href="images/favicon.png">-->
    <link rel="icon" href="<?=base_url('media/images/centrum-favi.png') ?>" type="image/x-icon" />
    <link rel="shortcut icon" type="image/x-icon" href="<?=base_url('media/images/centrum-favi.png') ?>" />
    <link rel="apple-touch-icon" href="<?=base_url('media/images/centrum-favi.png') ?>">  


<link rel="stylesheet" href="<?=base_url('media/css/')?>style.css">
<link rel="stylesheet" href="<?=base_url('media/css/')?>blue.css">
<link rel="stylesheet" href="<?=base_url('media/css/')?>custom.css">

<link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">

<script src="<?=base_url('media/js/')?>jquery-3.3.1.min.js"></script>
<script src="<?=base_url('media/js/')?>jquery-migrate-3.0.0.min.js"></script>
<link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css" integrity="sha384-AYmEC3Yw5cVb3ZcuHtOA93w35dYTsvhLPVnYs9eStHfGJvOvKxVfELGroGkvsg+p" crossorigin="anonymous"/>
<script type="text/javascript">
	$(document).ready(function() {
            accordion.init({
                speed: 300,
                oneOpen: true
            });
        });
        $(window).on('load resize', function() {
            if ($(".tabs")[0]) {
                $('.tabs').each(function() {
                    var thisTab = $(this);
                    var activePos = thisTab.find('.tabs-header .active').position();

                    function changePos() {
                        activePos = thisTab.find('.tabs-header .active').position();
                        thisTab.find('.tab-hover').stop().css({
                            left: activePos.left,
                            width: thisTab.find('.tabs-header .active').width()
                        });
                    }
                    changePos();
                    var tabHeight = thisTab.find('.tab.active').outerHeight();

                    function animateTabHeight() {
                        tabHeight = thisTab.find('.tab.active').outerHeight();
                        thisTab.find('.tabs-content').stop().css({
                            height: tabHeight + 'px'
                        });
                    }
                    animateTabHeight();

                    function changeTab() {
                        var getTabId = thisTab.find('.tabs-header .active a').attr('data-tab-id');
                        thisTab.find('.tab').stop().fadeOut(300, function() {
                            $(this).removeClass('active');
                        }).hide();
                        thisTab.find('.tab[data-tab-id=' + getTabId + ']').stop().fadeIn(300, function() {
                            $(this).addClass('active');
                            animateTabHeight();
                        });
                    }
                    thisTab.find('.tabs-header a').on('click', function(e) {
                        e.preventDefault();
                        var tabId = $(this).attr('data-tab-id');
                        thisTab.find('.tabs-header a').stop().parent().removeClass('active');
                        $(this).stop().parent().addClass('active');
                        changePos();
                        tabCurrentItem = tabItems.filter('.active');
                        thisTab.find('.tab').stop().fadeOut(300, function() {
                            $(this).removeClass('active');
                        }).hide();
                        thisTab.find('.tab[data-tab-id="' + tabId + '"]').stop().fadeIn(300, function() {
                            $(this).addClass('active');
                            animateTabHeight();
                        });
                    });
                    var tabItems = thisTab.find('.tabs-header ul li');
                    var tabCurrentItem = tabItems.filter('.active');
                    thisTab.find('.tab-next').on('click', function(e) {
                        e.preventDefault();
                        var nextItem = tabCurrentItem.next();
                        tabCurrentItem.removeClass('active');
                        if (nextItem.length) {
                            tabCurrentItem = nextItem.addClass('active');
                        } else {
                            tabCurrentItem = tabItems.first().addClass('active');
                        }
                        changePos();
                        changeTab();
                    });
                    thisTab.find('.tab-prev').on('click', function(e) {
                        e.preventDefault();
                        var prevItem = tabCurrentItem.prev();
                        tabCurrentItem.removeClass('active');
                        if (prevItem.length) {
                            tabCurrentItem = prevItem.addClass('active');
                        } else {
                            tabCurrentItem = tabItems.last().addClass('active');
                        }
                        changePos();
                        changeTab();
                    });
                });
            }
        });
</script>
<!-- <script src="<?=base_url('media/js/')?>custom.js"></script> -->
<style type="text/css">
    .ui-datepicker-month,.ui-datepicker-year{
            height: auto;
    font-size: 12px;
    padding: 2px 2px;
    margin-right: 2.23%!important;
    display: inline-block;
    }
    .header-notifications-dropdown{
        z-index: 999 !important;
    }
    .dfh{
        z-index: 998 !important;
    }
</style>