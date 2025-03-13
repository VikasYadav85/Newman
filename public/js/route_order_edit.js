$("#submit").click(function(e){ 


  var user1 = $('#comment').val();
  var user2 = $('#order_number').val();
  var user3 = $('#invoice_date').val();
  var user4 = $('#routename').val();
  var user5 = $('#salesman_order_sales').val();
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
        return $('#routename').focus();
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

              if(isNaN(quantity_value) || (quantity_value === " "))
              
              {
                flage=1;
              }
          }).promise().done( function(){ 
            submit1();
            
            });
          

          //  if(flage==1)
          //   {
          //     Swal.fire({
          //     icon: 'error',
          //     title: 'Quantity  Zero Or Null Not Allowed',
          //     })
          //     $('#submit').prop('disabled', false);
          //    }
          //   else 
          //    {
          //         // form submit 
          //      let formData = $('#invoiceForm').serialize();
          //      $.ajax({
          //          type: "POST",
          //          url: "../route_order_store",  
          //          data: formData,
          //          success: function (data) 
          //          {
          //           if(data.status==true)
          //             {
          //               Swal.fire({
          //               icon: 'Success',
          //               title: ''+data.message,
          //               })
          //               setTimeout(function(){
          //                 location.replace('../route_order_list') 
                        
          //               }, 2000);
                       
          //           }
          //           else
          //           {
          //               Swal.fire({
          //               icon: 'error',
          //               title: ''+data.message,
          //               })
          //           }
          //          }
          //        }) 
          //       // end
          //      }
              
    
  });


   function submit1(){
          
    var finalqty = 0;  
				
    $('.is_greatter_qty').each(function() {
      var count_greatter_qty = $(this).val() - 0;
      finalqty += count_greatter_qty;
    });

    if (finalqty > 0) {
      Swal.fire({
        icon: 'error',
        title: 'Material Is Out Of Stock!',
      });
      return false; // Prevent form submission

      
    }   else{

        const get_material=[];
        const brand=[]; 
        const material_category=[];
        const discount_item=[];
        const uom=[];
        const quantity=[]; 
        const rowm=[];
        const is_greatter_qty=[];
        const price=[];
        const packing_size=[];
        const begpacking_size=[];
        const pricing_plan=[];
        const vat=[];
        const isvat=[];
        const net_amount=[];
        const discount=[];
        const discount_id=[];
        const discount_type=[];
        const gross=[];
        const total=[];


        var order_number=$('#order_number').val();
        var updated_id=$('#updated_id').val();
        var warehaouse_id=$('#warehouse_id').val();
        var invoice_date=$('#invoice_date').val();
        var route_id1=$('#route_id1').val();
        var salesman_order_sales=$('#salesman_order_sales').val();
        var trading_add=$('#trading_add').val();
        var customer_add=$('#customer_add').val();
        var route_delivery_date=$('#route_delivery_date').val();
        var comment=$('#comment').val();
        var gross_amount_totali=$('#gross_amount_totali').val();
        var price_amount_totali=$('#price_amount_totali').val();
        var vat_amount_totali=$('#vat_amount_totali').val();
        var net_amount_totali=$('#net_amount_totali').val();
        var invoice_amount_totali=$('#invoice_amount_totali').val();
        var discount_amount_totali=$('#discount_amount_totali').val();
        var footer_totali=$('#footer_totali').val();
        var check_stock_availbility=$('#check_stock_availbility').val();
     
        $.each($(".get_material"), function() {

        get_material.push($(this).val()); 
        });

        $.each($(".brand"), function() {

        brand.push($(this).val()); 
        });

        $.each($(".material_category"), function() {

        material_category.push($(this).val()); 
        });

        $.each($(".discount_item"), function() {

        discount_item.push($(this).val()); 
        });

        $.each($(".get_uom"), function() {

        uom.push($(this).val()); 
        });

        $.each($(".quantity"), function() {

        quantity.push($(this).val()); 
        });

        $.each($(".rowm"), function() {

        rowm.push($(this).val()); 
        });

        $.each($(".is_greatter_qty"), function() {

        is_greatter_qty.push($(this).val()); 
        });

        $.each($(".price"), function() {

        price.push($(this).val()); 
        });

        $.each($(".packing_size"), function() {

        packing_size.push($(this).val()); 
        });

        $.each($(".begpacking_size"), function() {

        begpacking_size.push($(this).val()); 
        });

        $.each($(".pricing_plan"), function() {

        pricing_plan.push($(this).val()); 
        });

        $.each($(".vat"), function() {

        vat.push($(this).val()); 
        });

        $.each($(".isvat"), function() {

        isvat.push($(this).val()); 
        });

        $.each($(".net_amount"), function() {

        net_amount.push($(this).val()); 
        });

        $.each($(".discount"), function() {

        discount.push($(this).val()); 
        });

        $.each($(".discount_id"), function() {

        discount_id.push($(this).val()); 
        });

        $.each($(".discount_type"), function() {

        discount_type.push($(this).val()); 
        });

        $.each($(".gross"), function() {

        gross.push($(this).val()); 
        });

        $.each($(".total"), function() {

        total.push($(this).val()); 
        });

        $('#submit').attr('disabled',true);  
        let formData = new FormData();

        formData.append("order_number", order_number); 
        formData.append("updated_id", updated_id); 
        formData.append("warehaouse_id", warehaouse_id);  
        formData.append("invoice_date", invoice_date);  
        formData.append("route_id1", route_id1); 
        formData.append("salesman_id", salesman_order_sales); 
        formData.append("trading_center", trading_add);
        formData.append("customer_type", customer_add);
        formData.append("route_delivery_date", route_delivery_date);
        formData.append("comment", comment);
        formData.append("material_name", get_material);
        formData.append("uom", uom);
        formData.append("brand", brand);
        formData.append("material_category", material_category);
        formData.append("quantity", quantity);
        formData.append("rowm", rowm);
        formData.append("is_greatter_qty", is_greatter_qty);
        formData.append("packing_size", packing_size);
        formData.append("begpacking_size", begpacking_size);
        formData.append("pricing_plan", pricing_plan);
        formData.append("vat", vat);
        formData.append("isvat", isvat);
        formData.append("price", price);
        formData.append("net_amount", net_amount);
        formData.append("discount", discount);
        formData.append("discount_id", discount_id);
        formData.append("discount_type", discount_type);
        formData.append("gross", gross); 
        formData.append("total", total); 
        formData.append("gross_amount_totali", gross_amount_totali); 
        formData.append("price_amount_totali", price_amount_totali); 
        formData.append("vat_amount_totali", vat_amount_totali); 
        formData.append("net_amount_totali", net_amount_totali); 
        formData.append("invoice_amount_totali", invoice_amount_totali); 
        formData.append("discount_amount_totali", discount_amount_totali); 
        formData.append("footer_totali", footer_totali); 
        formData.append("check_stock_availbility", check_stock_availbility); 


        $.ajaxSetup({
        headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
        });

        $.ajax({

          url: "../route_order_store",    
        data: formData,
        processData: false,
        contentType: false,
        type: 'POST',

        success: function (responce) {

          $('#submit').prop('disabled', true);

        if(responce.status==true){
            Swal.fire({
            
            icon: 'success',
            title: ''+responce.message,
            showConfirmButton: false,
            timer: 1000
            }); 

            setTimeout(function(){
              location.replace('../route_order_list')
          }, 1000);
            
            }
            else{
            
            Swal.fire({
            icon: 'error',
            title: ''+responce.message,
            showCancelButton: false,
            confirmButtonText: 'Ok'
            }) 
            
          }

        }

        });
        return false;
    }
 } 