$("#submit").click(function(e){ 

      var user1 = $('.remarkclass').val();
      var user2 = $('#order_number').val();
      var user3 = $('#invoice_date').val();
      var user4 = $('.country1').val();
      var user5 = $('.salesmanclass').val();
      var user6 = $('#trading_add').val();
      var user7 = $('#customer_add').val();
      var user8 = $('#route_delivery_date').val();

      $('#order_numbers').html("");
      $('#routename').html("");
      $('#salesman_order_saless').html("");
      $('#invoice_dates').html("");
      $('#trading_add1').html("");
      $('#customer_add2').html("");
      $('#route_delivery_date2').html("");
      $('#comments').html("");

          if(user2 == ''){
            $('#order_numbers').html('Please select Order Number')
            return $('#order_number').focus();
          }
          if(user3 == ''){
          $('#submit').prop('disabled', false);
            $('#invoice_dates').html('Please select Order Date')
            return $('#invoice_date').focus();
          }
          if(user4 == ''){
          $('#submit').prop('disabled', false);
            $('#routename').html('Please select Route')
            return $('#discount_applied_on').focus();
          }
          if(user5 == ''){
          $('#submit').prop('disabled', false);
            $('#salesman_order_saless').html('Please select Salesman')
            return $('#salesman_order_sales').focus();
          }  
          if(user6 == ''){
          $('#submit').prop('disabled', false);
            $('#trading_add1').html('Please select Trading Center')
            return $('#trading_add').focus();
          }
          if(user7 == ''){
          $('#submit').prop('disabled', false);
            $('#customer_add2').html('Please select Outlet Name')
          $('#submit').prop('disabled', false);
            return $('#customer_add').focus();
          }
          if(user8 == ''){
          $('#submit').prop('disabled', false);
            $('#route_delivery_date2').html('Please select Delivery Date')
            return $('#route_delivery_date').focus();
          }
          if(user1 == ''){
          $('#submit').prop('disabled', false);
            $('#comments').html('Please select Remark')
            return $('#comment').focus();
          }
 
// 
  $('#submit').prop('disabled', true);
  var flage=0;
  var quantity_value=0;
          $('.quantity').each(function(){
              quantity_value=parseInt(jq(this).val());
             if(parseInt(quantity_value)==0)
              {
                flage=1;
              }
          });
         
          

           if(flage==1)
            {
              Swal.fire({
              icon: 'error',
              title: 'Quantity Greater than Zero',
              })
              $('#submit').prop('disabled', false);
             }
            else 
             {
                  // form submit 
               let formData = $('#invoiceForm').serialize();
               $.ajax({
                   type: "POST",
                   url: "route_order_store",
                   data: formData,
                   success: function (data) 
                   {
                    if(data.status==true)
                      {
                        Swal.fire({
                        icon: 'Success',
                        title: ''+data.message,
                        })
                        setTimeout(function(){
                          location.replace('route_order_list')
                        
                        }, 2000);
                     
                    }
                    else
                    {
                        Swal.fire({
                        icon: 'error',
                        title: ''+data.message,
                        })
                    }
                   }
                 }) 
                // end
               }
              
    
  });