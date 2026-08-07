<script>
                         

    

   

    /**
     * Onchange Add Token in the Textarea  
     */
     $("#selectToken").on("change", function() {
        var $select = $(this);
        $("#message").val(function(i, val) {
            return val += $select.val();
        })
    });


    /**
     * Show saved message templates and insert it in campaign message body
     */
     function showTemplates() {

        /**
         * Show all message templates model 
         */

         $('#messages_templates').modal('show');

        /**
         * Click to insert add message template in the message body 
         */
         $('#messages_templates').on('click', '.add_template', function (event) {
            Content = $(this).attr('data-value');          
            $('#message').val(Content);
        });

     }




    /**
     * Click to clear message textarea
     */
     $('.clear_template_area').on('click', function () {
        $('#message').val('');
    });

</script>