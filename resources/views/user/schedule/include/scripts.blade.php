<script type="text/javascript">

  // Schedule Date/Time Picker
    $(function () {
        $('#campaign_schedule_date').datetimepicker();
    });


    
    $(document).ready(function () {

        $('.lable_item1').addClass('active');

        $("body").on('change','#scheduleOn',function(){
            if ($(this).is(":checked")){
                $(".campaign_schedule_date").show();
                $("#campaign_schedule_date").val('');

            }else{
                $(".campaign_schedule_date").hide();
            }
        });

    });

</script>