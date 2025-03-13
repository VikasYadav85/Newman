$("#submit").click(function(){ 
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
               let formData = $('#material_form').serialize();
               $.ajax({
                   type: "POST",
                   url: " http://174.138.3.35/sfa/index.php/route_sales_delivery_store",
           
                   data: formData,
                   success: function (data) 
                   {
                    if(data.status==true)
                      {
                        Swal.fire({
                        icon: 'Success',
                        title: ''+data.message,
                        })
                       
                        location.href ="../../route_delivery_list"; 
                    }
                    // Request URL: http://174.138.3.35/http://174.138.3.35/sfa/index.php/route_delivery_list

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