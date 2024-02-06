<!-- Scripts
================================================== -->
<!-- <script src="<?=base_url('media/js/')?>jquery-3.3.1.min.js"></script> -->
<!-- <script src="<?=base_url('media/js/')?>jquery-migrate-3.0.0.min.js"></script> -->
<script src="<?=base_url('media/js/')?>mmenu.min.js"></script>
<script src="<?=base_url('media/js/')?>tippy.all.min.js"></script>
<script src="<?=base_url('media/js/')?>simplebar.min.js"></script>
<script src="<?=base_url('media/js/')?>bootstrap-slider.min.js"></script>
<script src="<?=base_url('media/js/')?>bootstrap-select.min.js"></script>
<script src="<?=base_url('media/js/')?>snackbar.js"></script>
<script src="<?=base_url('media/js/')?>clipboard.min.js"></script>
<script src="<?=base_url('media/js/')?>counterup.min.js"></script>
<script src="<?=base_url('media/js/')?>magnific-popup.min.js"></script>
<script src="<?=base_url('media/js/')?>slick.min.js"></script>
<script src="<?=base_url('media/js/')?>custom.js"></script>

<!-- Snackbar // documentation: https://www.polonel.com/snackbar/ -->
<script>
    // Snackbar for user status switcher
    $('#snackbar-user-status label').click(function() {
        Snackbar.show({
            text: 'Your status has been changed!',
            pos: 'bottom-center',
            showAction: false,
            actionText: "Dismiss",
            duration: 3000,
            textColor: '#fff',
            backgroundColor: '#383838'
        });
    });
</script>

<script type="text/javascript">
    function sendemail(val){
        var email = document.getElementById('eml').value;
        //alert(email);
        $.ajax({
            url:'<?=base_url('Home/Subscribe') ?>',
             type:"POST",
            data:{email:email},
            datatype:'json',
            success:function(json){
                
                document.getElementById('req').innerHTML  = json;
            },
            error:function(json){
                
                document.getElementById('req').innerHTML  = json;
            }
        });
    }
</script>


<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
<script>
    $( function($) {
        $( ".datepicker" ).datepicker({
            changeMonth: true,
            changeYear: true,
            dateFormat: 'yy-mm-dd'
        });
    } );
</script>
<script async src="https://www.googletagmanager.com/gtag/js?id=G-Z7S0HHG2K1"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-Z7S0HHG2K1');
</script>