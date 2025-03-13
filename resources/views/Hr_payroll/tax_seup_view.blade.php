@include('theme_layout/header')
@include('theme_layout/nav')
	<style>
		.loadering{
    position: absolute;
    top:0px;
    right:0px;
    width:100%;
    height:100%;
    background-color:#978e8e63;
    background-size:115px;
    background-repeat:no-repeat;
    background-position:center;
    z-index:10000000;
	}
		</style>
<div class="app-main__outer"> 
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
    <div class="page-title-heading">
     
	
	   	Tax Setup View
 
    </div>     <!--page-title-heading-->
                            
	<div class="page-title-actions"> 
     <div class="d-inline-block dropdown">
	  <a id="back" class="mt-3 btn btn-primary btn-lg text-white"> 
	   <i class="fa fa-arrow-left fa-w-20 text-white">
	   </i> Back</a>
     </div>
    </div>      <!--page-title-actions-->
   </div>        <!--page-title-wrapper-->
  </div>       <!--app-page-title-->            
					 
  <div class="tab-content">
   <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
	<div class="main-card mb-3 card">
	 <div class="card-body"><h5 class="card-title"></h5> 
	 <div class="loadering" style="display: none;"></div>
	  <form class="" data-toggle="validator" name="btnsubmit" id="btnsubmit" method="post">
	  {{ csrf_field() }}
	  

	  
	   <div class="form-group row"> 
	<div class="col-md-4">
		<div class="position-relative form-group">
		    <label  class="font-weight-bold" for="customer_type" class="">Tax Type</label>
		    <input readonly autocomplete="off"  type="type" id="" name="" class="form-control" value="{{$getdata->Tax_Type}}">
		</div>     <!--position-relative form-group--> 
	   </div> 

	   <div class="col-md-4">
		<div class="position-relative form-group">
		    <label  class="font-weight-bold" for="customer_type" class="">Valid From</label>
		  
		    <input  readonly autocomplete="off" type="text" id="invoice_date" name="invoice_date"VALUE="{{date('d-m-Y',strtotime($getdata->Valid_from))}}"class="form-control" required>
			  
		  
		</div>     <!--position-relative form-group--> 
	   </div>     

	 
	       
	   <div class="col-md-4"> 
		<div class="position-relative form-group">
		   <label  class="font-weight-bold ml-2" for="customer_type" class="">Valid  To </label>
		<input  readonly autocomplete="off" type="text" id="invoice_date" name="invoice_date"VALUE="{{date('d-m-Y',strtotime($getdata->Valid_to))}}"class="form-control" required>
		</div>      <!--position-relative form-group--> 
	   </div> 

	   <div class="col-md-4"> 
		<div class="position-relative form-group">
		   <label  class="font-weight-bold ml-2" for="customer_type" class="">Status</label>
		<input  readonly autocomplete="off" type="text" id="invoice_date" name="invoice_date"VALUE="{{ucfirst($getdata->status)}}"class="form-control" required>
		</div>      <!--position-relative form-group--> 
	   </div>   

	   <div class="col-md-4">
		  <div class="position-relative form-group">
		    <label  class="font-weight-bold" for="customer_type" class="">Applied By</label>
		<input  readonly autocomplete="off" type="text" id="applied_by" name="applied_by"VALUE="{{ucfirst($getdata->applied_by)}}"class="form-control" required>
		  

		  </div>     <!--position-relative form-group--> 
	   </div>  

		 </div>     <!--form-group row--> 


         <section> 
      <div class="panel panel-footer" >

	    <img id="img" style="display:none; position: fixed; left: 740px; top: 390px; z-index: 1;" src="{{asset('/public/images/logos/load.png.gif')}}"   alt="Elite SoftLab width="120" height="50">


	
	<table class="table table-bordered" id="myTable" style="width:100%;">
        <thead>
         <tr> 
		   <th style="min-width:100px; text-align: center;">Lower Cap</th>
		   <th style="min-width:360px; text-align: center;">Upper Cap</th>
		   <th style="min-width: 80px; text-align: center;">Tax Computation</th>
		   
		 </tr>
	    </thead>
	   
	
		<tbody id="dynmic_row">
	@foreach($getdatadetail as $key => $details)
	<tr id="row_{{ $key + 1 }}">
        <td style="width: 15%; text-align: center;">
            <span>
			{{ number_format($details->Lower_range, 2, '.', ',') }}</span>

        </td>
        <td id="mitem_{{ $key }}" style="width: 15%; text-align: center; ">
            <span>{{ number_format($details->Upper_range, 2, '.', ',') }}</span>
        </td>
        <td style="width: 10%; text-align: center;">
            <span>{{ number_format($details->tax_amount, 2, '.', ',') }}</span>
        </td>
    </tr>
@endforeach

		 	
		</tbody> 
       </table>
	

	   
					
					
	  </div>         <!--container--> 
	  {{--  <div class="full-width-box text-center">
		<button id="submit" name="btnsubmit" class="mt-3 btn btn-primary btn-lg">Save</button>
		<a href="{{route('tax_setup_list')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Cancel</a>  
	  </div>  --}}
	 </form> 
	      <!--row--> 
	 </div>     <!--card-body--> 
	</div>      <!--main-card mb-3 card--> 
   </div>      <!--tab-pane tabs-animation fade show active--> 
  </div>     <!--tab-content--> 
 </div>     <!--app-main__inner--> 

@include('theme_layout/footer')
       

<script>
  function checkForm(form)
			{
				@if(request()->route('delivery_id')) 
				    return true;
				@else
					var finalqty=0;
					jq('.is_greatter_qty').each(function() {
						var count_greatter_qty=jq(this).val()-0;
						finalqty+=count_greatter_qty;
				
						});

						if(parseInt(finalqty)<=0)
						{
							form.btnsubmit.disabled = true;
							return true;
						}else{
							Swal.fire({
								icon: 'error',
								title: 'Material Is Out Of Stock!',
								})
							
							return false;

						}

				@endif
				
			}
   var jq = $.noConflict();
	
   jq(document).ready(function(){
      
	   jq("#back").click(function(){
		   window.history.back();
	   });
<!--Trading Center-->
    $('#get_material_0').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
    $('#routename').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	$('#invoie_type').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	
	

   var routename = '';
	   $("#routename").change(function(){
		
   var routename =  jq('#routename').val();
    
	 //alert(routename);
	  var res = routename.split("-");
        document.getElementById("warehouse_id").value = res[1];
        document.getElementById("route_id1").value = res[0];
        get_trading(res[0]);
        salesman(res[0]);
		 
		jq('#dynmic_row').empty();

		$(".addRow").removeAttr('disabled');

		$("#gross_amount_total").html("0.00");
		$("#vat_amount_total").html("0.00");
		$("#discount_amount_total").html("0.00");
		$("#net_amount_total").html("0.00");
		$("#invoice_amount_total").html("0.00");
		$("#footer_total").html("0.00"); 
		i = 0;
		$(".addRow").click();

     });
	
	 $("#invoie_type").change(function(){
		
        var invoie_type =  jq('#invoie_type').val();
	        if(invoie_type==2){
				jq('#deliverydiv').show(); 
				
			}
			if(invoie_type==1){
				jq('#deliverydiv').hide();
			}
     });
	
  function get_trading(route_id){
     			 
		 jq.ajax({
		      url: "{{ URL('saleman_invoice/get_trading/') }}" +"/" + route_id,
              type:"GET",
              
          success:function(respons){
          
            if(respons){
			
				jq('#trading_add').html(respons);
				$('#trading_add').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	            $('#trading_add')[0].sumo.reload(); 
			}
          }
       });
     }
	 
	  function salesman(route_id){
     			
		 jq.ajax({
		      url: "{{ URL('saleman_invoice/salesman/') }}" +"/" + route_id,
              type:"GET",
             
          success:function(respons){
       
            if(respons){
			 
				jq('#salesman_invoice').html(respons);
				$('#salesman_invoice').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
			    $('#salesman_invoice')[0].sumo.reload(); 
			 }
			   
          }
       });
     }
	 
	 <!-- get customer -->
	
	 $("#trading_add").change(function(){
		
        var trading_id =  jq('#trading_add').val();
	        
           get_getcustomer(trading_id);
     });
	  
	 function get_getcustomer(trading_id) {
				 
		 jq.ajax({
		      url: "{{ URL('saleman_invoice/get_customer/') }}" +"/" + trading_id,
              type:"GET",
              
          success:function(respons) {
         
            if(respons){
			
				jq('#customer_add').html(respons);
				$('#customer_add').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	            $('#customer_add')[0].sumo.reload()
			}
          }
       });
     }

	 $("#customer_add").change(function(){
		
        var customer_add =  jq('#customer_add').val();
	        
           get_getcustor_region_category(customer_add);
     });

	 $("#invoie_type").change(function(){
		
        var invoie_type =  jq('#invoie_type').val();
	        if(invoie_type==2){
				get_all_delivery(invoie_type);
			}
              
     });
	 
	 function get_all_delivery() {
		
		jq.ajax({
			 url: "{{ URL('saleman_invoice/get_all_delivery/') }}",
			 type:"GET",
			 
		 success:function(respons) {
		
		   if(respons){

			  
		    	jq('#delivery_id').html(respons);
				$('#delivery_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	            $('#delivery_id')[0].sumo.reload()
			
			   
		   }
		 }
	  });
	}

	$("#delivery_id").change(function(){
		
         var delivery_id =  jq('#delivery_id').val();
		 var invoie_type =  jq('#invoie_type').val();
	        
		 location.replace("{{ URL('salesman_invoice/') }}" +"/" + invoie_type+"/"+delivery_id);  
     });

	 function get_getcustor_region_category(customer_add) {
		
				 jq.ajax({
					  url: "{{ URL('saleman_invoice/get_getcustor_region_category/') }}" +"/" + customer_add,
					  type:"GET",
					  
				  success:function(respons) {
				 
					if(respons){
					    var res=respons.split("-");
						jq('#customer_segment').val(res[0]);
						jq('#region').val(res[1]);
						
					}
				  }
			   });
			 }


 });

     
 
<!--row calculation-->
	jq('tbody').delegate('.quantity,.price','focusout',function(){

	jq('#img').show();
	$('.loadering').show();
	
	 var gst=0;
	 var per=100;
        var tr=jq(this).parent().parent();
        var quantity=tr.find('.quantity').val();
        var uom_id=tr.find('.get_uom').val();
        var material_id=tr.find('.get_material').val();
        var value=tr.find('.rowm').val();
		var discount_for="";
        var begpacking_size1=tr.find('.begpacking_size').val();

		tr.find('.quantity').prop('readonly', true);

			/* This section for discount */
			var dmaterial_id=tr.find('.get_material').val();
			var dbrand_id=tr.find('.brand').val();
			var dcategory_id=tr.find('.material_category').data('id');
			var customer_type=$('#distribution_type').val();
			var discount_flag=0;
			var customer_segment=$('#customer_segment').val();
			var customer_region=$('#region').val(); 
			var value=tr.find('.rowm').val(); 
			discount_for=2; 

			/* End discount section */ 
		
		if(quantity==''){
		  reset_value();
		  function reset_value(){
		  tr.find('.total').val('');
          tr.find('.gross').val('');
          tr.find('.vat').val(''); 
		  tr.find('.discount').val('');
		  tr.find('.discount_id').val('');
		  tr.find('.discount_type').val(''); 
		  tr.find('.ltotal').text('');
		  tr.find('.ldiscount').text('');
		  tr.find('.lprice').text('');
          tr.find('.lvat').text('');
		  tr.find('.lnet_amount').text('');
		  tr.find('.packing_size').text(begpacking_size1);
		//tr.find('.price').val('');
			var warehouse1_id =  jq('#warehouse_id').val();	
			var packing_size=tr.find('.packing_size').val();	   
		  
		
		}
    }
	    var actual_alt_packing_size=(quantity*begpacking_size1);
		tr.find('.packing_size').val(actual_alt_packing_size);

			// total stock check 
			const indexOfAll = (arr, val) => arr.reduce((acc, el, i) => (el === val ? [...acc, i] : acc), []);
				var baseqty = 0;
				var i=0;
				var item_array = [];
				var qty_array = [];
				var packing_size_array = [];

				$('.get_material').each(function() {									
								item_array[i] =$(this).val();						
								i++;
							});
					     
						    var i=0;
							$('.quantity').each(function() {
								qty_array[i] = $(this).val();
								i++;
							});

							var i=0;
							$('.packing_size').each(function() {
								packing_size_array[i] = $(this).val();
								i++;
							});
							//alert(packing_size_array);
				var index=indexOfAll(item_array , dmaterial_id);	
				//	alert(index);	 
				const iterator = index.values();				
							var i=0;
							for (const letter of iterator) {
									baseqty=baseqty+parseInt(packing_size_array[letter]);
								}
		
								var warehouse1_id =  jq('#warehouse_id').val();	
				               	
				  check_availbl_stock(warehouse1_id,uom_id,material_id,value,baseqty);


       var isvat=tr.find('.isvat').val();
		var isexcise=tr.find('.isexcise').val(); 
		if(isvat==1){
		
			gst = jq('#session_vat').val();
		} 
    	var price=tr.find('.price').val(); 
		const options = { 
			  minimumFractionDigits: 2,
			  maximumFractionDigits: 2 
			};
		   const formatted = Number(price).toLocaleString('en', options);
			tr.find('.lprice').text(formatted);

			/* Getting total */ 

    	   var total=(quantity*price);
		   var total_value1 = total.toLocaleString(
					undefined, 
					{ minimumFractionDigits: 2 }
					);

            tr.find('.ltotal').text(total_value1);
            tr.find('.total').val(total);

			var gross=(quantity*price/1.18);
					var gross_value1=0;
						if(Number.isInteger(gross)){
					        gross_value1 = gross;
						}else{
							 gross_value1 = tFixed(gross,2);
							 
						}
                    
                    var gross_val = parseFloat(gross_value1).toLocaleString(
						undefined, 
						{ minimumFractionDigits: 2 }
						);

			tr.find('.gross').val(gross_value1);
            tr.find('.lbasic_amount').text(gross_val);


		   var cat_wise_total = 0;

					jq('.total').each(function() {

				        var total_value=parseInt(jq(this).val());
							cat_wise_total+=total_value;

					});	 
          var discount_applied_on = jq('#discount_applied_on').val();

		  if(quantity==''){
			quantity=0; 
		  }

		  const mat_array = [];

			var i=0;
			jq('.get_material').each(function() {
				mat_array[i] = jq(this).val();
				i++;
			});
       /* This section for discount */
	    get_discount(mat_array,dbrand_id,cat_wise_total,dcategory_id,discount_for,quantity,customer_segment,customer_region,value);
             /*  alert(mat_array+','+dcategory_id+','+dcategory_id+','+discount_for+','+quantity+','+customer_segment+','+customer_region+','+value); */
		async  function  get_discount(mat_array,dbrand_id,cat_wise_total,dcategory_id,discount_for,quantity,customer_segment,customer_region,value){
           await jq.ajax({
				url: "{{ URL('route_invoice_get_discount/') }}"+"/" +mat_array+'/'+dbrand_id+"/" +cat_wise_total+"/" +dcategory_id+'/'+discount_for+'/'+quantity+'/'+customer_segment+'/'+customer_region,
				type:"GET",
				success:function(respons){
						var result=respons.split("-");
						tr.find('.discount').val(result[2]);
						tr.find('.discount_id').val(result[0]);
						tr.find('.discount_type').val(result[1]);

							if(result[1]>0){
								discount_flag=1;
								
							} 
					}
				});
		}
		
		setTimeout(function(){
        var final_total=0;
          var discount_value=tr.find('.discount').val();
		  var discount_type=tr.find('.discount_type').val();
	      
          if(discount_applied_on==2)
		    {				
				if(discount_flag==1){
					if(discount_type==1){
						        var   d_amt=  discount_value*gross_value1/100;
								if(Number.isInteger(d_amt)){
									  final_total = d_amt;
									}else{
										final_total = tFixed(d_amt,2);
									}
								 get_discount_reverse_calculation(discount_type,discount_value,1);
						        }else if(discount_type==2){							    
								 var   d_amt=  discount_value;
								if(Number.isInteger(d_amt)){
									  final_total = d_amt;
									}else{
										final_total = tFixed(d_amt,2);
									}
								 get_discount_reverse_calculation(discount_type,discount_value,1);
						}

					}

                    if(final_total){
						var ldiscount = final_total.toString().replace(/\B(?<!\.\d*)(?=(\d{3})+(?!\d))/g, ",");
					}else{
						ldiscount=0;
					}
                     /*   tr.find('.ldiscount').text(ldiscount);
					   tr.find('.discount').val(final_total); */
			}
			else if(discount_applied_on==1)
			{       
				if(discount_flag==1){
					if(discount_type==1){
						       var   d_amt=  discount_value*gross_value1/100;
								if(Number.isInteger(d_amt)){
									  final_total = d_amt;
									}else{
										final_total = tFixed(d_amt,2);
									}
								 get_discount_reverse_calculation(discount_type,discount_value,1);
						}else if(discount_type==2){
							   var   d_amt=  discount_value;
								if(Number.isInteger(d_amt)){
									  final_total = d_amt;
									}else{
										final_total = tFixed(d_amt,2);
									}
							    get_discount_reverse_calculation(discount_type,discount_value,1);
						}

				  }
					
			     if(final_total>0){
						var ldiscount = final_total.toString().replace(/\B(?<!\.\d*)(?=(\d{3})+(?!\d))/g, ",");
					}else{
						ldiscount=0;
					}
                
					   /*  tr.find('.ldiscount').text(ldiscount);
					    tr.find('.discount').val(final_total); */

			}else{

					 tr.find('.ldiscount').text('');
					 tr.find('.discount').val(0);
			}			
					if(discount_flag==0){
						get_discount_reverse_calculation(1,0,0);
					}
	
			}, 1000);
       
		/* End discount section */ 

          /* Calculation of alt pack size */ 
		 
		  
			
	/* End Calculation of alt pack size */ 
			var warehouse1_id =  jq('#warehouse_id').val();	
			var packing_size=tr.find('.packing_size').val();	   
		
		
		setTimeout(function(){
			tr.find('.quantity').prop('readonly', false);
			jq('#img').hide();
	         $('.loadering').hide();

		    calculate();  
		}, 1000);
    });
	
	function tFixed(num, fixed) {
						/* var re = new RegExp('^-?\\d+(?:\.\\d{0,' + (fixed || -1) + '})?'); */
						return n = num.toFixed(fixed);
				
					}
<!-- reset value-->
	
function check_pricing_plan(){
            var pricing_id_total=0;
            var is_pricing_applied=0;
           setTimeout(function(){
                        jq('.pricing_plan').each(function() {
								var total=jq(this).val()-0;
								pricing_id_total=total;
								is_pricing_applied+=total;
								if(pricing_id_total>0){
						        /* document.getElementById("pricing_plan_applied").value = pricing_id_total; */
						      }
				           });

						     if(is_pricing_applied==0){
						        /* document.getElementById("pricing_plan_applied").value ='0'; */
						      }
					 }, 200);

	    	}


	function get_discount_reverse_calculation(discount_type,discount_value,flag){
                
					$('.quantity').each(function () {
					
					var total = $(this).closest("tr").find(".total").val();
					var gross = $(this).closest("tr").find(".gross").val();
					var discount_item = $(this).closest("tr").find(".discount_item").val();
				/* CALCUALTING CURRENT DISCOUNT */	
					if(parseInt(flag)==0){
						if(discount_type==1){

								var   d_amt=  discount_value*gross/100;
								if(Number.isInteger(d_amt)){
									final_total = d_amt;
									}else{
										final_total = tFixed(d_amt,2);
									}

								}else if(discount_type==2){

								var   d_amt=  discount_value;
									if(Number.isInteger(d_amt)){
										final_total = d_amt;
										}else{
											final_total = tFixed(d_amt,2);
										}
								}

								var total_discount = parseFloat(final_total).toLocaleString(
								undefined, 
								{ minimumFractionDigits: 2 }
								);

							 if(parseInt(discount_item)>0){
									$(this).closest("tr").find('.discount').val(final_total);
									$(this).closest("tr").find('.ldiscount').text(total_discount);
								}else{
									$(this).closest("tr").find('.discount').val(0);
									$(this).closest("tr").find('.ldiscount').text(0);
									final_total=0;
								}

								/* END DISCOUNT */	

								/* CALCUALTING CURRENT NET */	

								var net_amount=gross-final_total;

								var net_amt = 0;
								if(Number.isInteger(net_amount)){

									net_amt = net_amount;
								}else{
									net_amt = tFixed(net_amount,2);
								}

								var lnet = parseFloat(net_amt).toLocaleString(
								undefined, 
								{ minimumFractionDigits: 2 }
								);
								$(this).closest("tr").find('.net_amount').val(net_amt);
								$(this).closest("tr").find('.lnet_amount').text(lnet);

								/* END CURRENT NET */	

								/* CALCUALTING CURRENT VAT */	

								var vat=(total-total/1.18);
								if(Number.isInteger(vat)){
									vat_amt = vat;
								}else{
									vat_amt = tFixed(vat,2);
								}

								var vat_value1 = parseFloat(vat_amt).toLocaleString(
								undefined, 
								{ minimumFractionDigits: 2 }
								);

								$(this).closest("tr").find('.vat').val(vat_amt);
								$(this).closest("tr").find('.lvat').text(vat_value1);

								/* END  VAT */	
					}else{

						

							if(discount_type==1){

								var   d_amt=  discount_value*gross/100;
								if(Number.isInteger(d_amt)){
									final_total = d_amt;
									}else{
										final_total = tFixed(d_amt,2);
									}

								}else if(discount_type==2){

								var   d_amt=  discount_value;
									if(Number.isInteger(d_amt)){
										final_total = d_amt;
										}else{
											final_total = tFixed(d_amt,2);
										}
								}

							var total_discount = parseFloat(final_total).toLocaleString(
								undefined, 
								{ minimumFractionDigits: 2 }
								);

								if(parseInt(discount_item)>0){
									$(this).closest("tr").find('.discount').val(final_total);
									$(this).closest("tr").find('.ldiscount').text(total_discount);
								}else{
									$(this).closest("tr").find('.discount').val(0);
									$(this).closest("tr").find('.ldiscount').text(0);
									final_total=0;
								}

							/* END DISCOUNT */	
							/* CALCUALTING CURRENT NET */	
							var net_amount=gross-final_total;

							var net_amt = 0;
							if(Number.isInteger(net_amount)){
								
									net_amt = net_amount;
								}else{									
									net_amt = tFixed(net_amount,2);									
								}

							var lnet = parseFloat(net_amt).toLocaleString(
								undefined, 
								{ minimumFractionDigits: 2 }
								);
							$(this).closest("tr").find('.net_amount').val(net_amt);
							$(this).closest("tr").find('.lnet_amount').text(lnet);

							/* END CURRENT NET */	
							/* CALCUALTING CURRENT VAT */	
							var vat=(total-total/1.18);
							if(Number.isInteger(vat)){
									vat_amt = vat;
								}else{
									vat_amt = tFixed(vat,2);
								}

							var vat_value1 = parseFloat(vat_amt).toLocaleString(
								undefined, 
								{ minimumFractionDigits: 2 }
								);

								$(this).closest("tr").find('.vat').val(vat_amt);
								$(this).closest("tr").find('.lvat').text(vat_value1);

							/* END  VAT */	
									
					}				
				});
				
			
	             $('#submit').prop('disabled', false);

				
	  }		
			
<!--total calculation-->
   function calculate(){
	 var ftotal=0;
	 var fin_total=0;
	 var fnet_total=0;
	 var fvat=0;
	 var fgross=0;
	 var ldisc=0;
	 var footer_total=0;
	 //var fprice=0;
	 <!-- total discount-->
	 
				setTimeout(function(){
				jq('.discount').each(function() {
				var discount=jq(this).val()-0;
				ldisc+= discount;
				});
				var  total_disc = parseFloat(ldisc).toLocaleString(
				undefined, 
					{ minimumFractionDigits: 2 }
					);
				    document.getElementById("discount_amount_total").innerHTML  = total_disc;
				    document.getElementById("discount_amount_totali").value = ldisc;

				}, 200); 
			   
<!-- net total-->
		   setTimeout(function(){
                   jq('.net_amount').each(function() {
                   var net_total=jq(this).val()-0;
			      fnet_total+=net_total;			 
                     });
					
                   var net_total_value = parseFloat(fnet_total).toLocaleString( 
                     undefined, 
                     { minimumFractionDigits: 2 }
                      ); 
                  document.getElementById("net_amount_total").innerHTML  = net_total_value;
				  document.getElementById("net_amount_totali").value = fnet_total;
           
                }, 200);
				
<!-- vat total-->
		   setTimeout(function(){
                        
                   jq('.vat').each(function() {
                   var vat_total=jq(this).val()-0;
			       fvat+=vat_total;
			 
                     });
				
                 var vat_value = parseFloat(fvat).toLocaleString(
 
                     undefined, 
                     { minimumFractionDigits: 2 }
                      ); 
                   document.getElementById("vat_amount_total").innerHTML  = vat_value;
				   document.getElementById("vat_amount_totali").value = fvat;
				   
                }, 200);
				
<!-- gross total-->
		   setTimeout(function(){
                        
                   jq('.gross').each(function() {
                   var gross_total=jq(this).val()-0;
			       fgross+=gross_total;
			 
                     });
              var gross_value = fgross.toLocaleString(
 
                     undefined, 
                     { minimumFractionDigits: 2 }
                      );
                   document.getElementById("gross_amount_total").innerHTML  = gross_value;
				   document.getElementById("gross_amount_totali").value = fgross;
           
                }, 200);   


				<!-- total calculation-->
        setTimeout(function(){
                        
                  jq('.total').each(function() {
                  var total=jq(this).val()-0;
			      ftotal+=total;
			 
                     });
					 fin_total=fvat+fnet_total;
                   var total_value = fin_total.toLocaleString(
 
                     undefined, 
                     { minimumFractionDigits: 2 }
                    );
                   document.getElementById("invoice_amount_total").innerHTML  = total_value;
				   document.getElementById("invoice_amount_totali").value = fin_total;
               }, 200);

		<!-- total calculation-->
        setTimeout(function(){
                        
                  jq('.total').each(function() {
                  var total=jq(this).val()-0;
			      footer_total+=total;
			 
                     });
					 
                   var footer_total_value = footer_total.toLocaleString(
 
                     undefined, 
                     { minimumFractionDigits: 2 }
                    );
                   document.getElementById("footer_total").innerHTML  = footer_total_value;
				   document.getElementById("footer_totali").value = footer_total;
               }, 200);

			   
    } 
<!--end calculation	-->	
<!--add row	-->	
	var i=0;

	var brand_id = jq('#brand_id').val();
			$(".addRow").prop("disabled", true);

    jq('.addRow').on('click',function(){
		i++;
        addRow(i);
    });
	
<!--getting material of first row-->		
	$('#get_material_0').change(function(){
		var material_id1 =  jq('#get_material_0').val();
		jq('#row_0').addClass("stock_itm_"+material_id1);
		document.getElementById('row_0').style.border = "1px solid #e9ecef";
		 
		 var route12 = jq('#route_id1').val();
		   var row=0;
		   
		   reset_value1(row);
				 calculate(); 
		   get_material_details(material_id1,row);
		   is_vat(material_id1,row);
		var warehouse1_id =  jq('#warehouse_id').val();	
		
           if(warehouse1_id!=''){
		   			   
				   setTimeout(function(){
						   var uom_id =  jq('#uom_0').val();  
						   var warehouse1_id =  jq('#warehouse_id').val();	
										   
						   get_material_price(uom_id,material_id1,row,route12);
						   get_material_alt_packing_size(uom_id,material_id1,row);
				   
						}, 1000);
		   }
          else
		   {
			   Swal.fire({
				  icon: 'error',
				  title: 'Please Select Route First!',
				})
				   
		   }	
     });
<!--getting material of first row-->		 
	 jq('#uom_0').change(function(){
		 
		 var row=0;
		 document.getElementById('row_0').style.border = "1px solid #e9ecef";
		       var uom_id =  jq('#uom_0').val();
			   var route12 = jq('#route_id1').val();
			   var material_id =  jq('#get_material_0').val();
			     reset_value1(row);
				 calculate(); 
			   var warehouse1_id =  jq('#warehouse_id').val();	
             			   
				   get_material_price(uom_id,material_id,row,route12);
			   get_material_alt_packing_size(uom_id,material_id,row);
			   
             });
	
    function addRow(value){
    
        var tr='<tr id="row_'+value+'">'+
        '<td style="width: 15%;" id="mitem_"><select type="text" id="get_material_'+value+'"  name="material_name[]" class="form-control get_material" required=""><input autocomplete="off" value=""  id="get_brand_'+value+'" type="hidden" name="brand[]" class="form-control brand"><input autocomplete="off" value=""  id="get_material_category_'+value+'" type="hidden" name="material_category[]" class="form-control material_category" data-id="0"><input autocomplete="off" id="discount_item_'+value+'" type="hidden" name="discount_item[]" value="0" class="form-control discount_item"></td>'+
		
        '<td id="uitem_'+value+'" style="width: 10%;"><select type="text" id="uom_'+value+'" name="uom[]" class="form-control get_uom"><option value=""></option></select> </td>'+
		
        '<td id="qitem_'+value+'"><input autocomplete="off" type="text" value="" id="qty_'+value+'" name="quantity[]" class="form-control quantity" required="" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)"> <input autocomplete="off" id="rowm_'+value+'" type="hidden" name="rowm[]" value="'+value+'" class="form-control rowm" required=""> <input autocomplete="off" id="is_greatter_qty_'+value+'" type="hidden" name="is_greatter_qty[]" value="0" class="form-control is_greatter_qty"> </td>'+
		
        '<td id="pitem_'+value+'" style="text-align:right;"><label  class="lprice font-weight-bold  " id="lprice_'+value+'" for="comment">     </label><input autocomplete="off" readonly type="hidden" value="" id="price_'+value+'" name="price[]" class="form-control price">  <input autocomplete="off" readonly type="hidden" value="" id="packing_size_'+value+'" name="packing_size[]" class="form-control packing_size"> <input autocomplete="off" readonly type="hidden" value="" id="begpacking_size_'+value+'" name="begpacking_size[]" class="form-control begpacking_size"><input autocomplete="off" value="0"  id="pricing_plan'+value+'" type="hidden" name="pricing_plan[]" class="form-control pricing_plan"</td>'+
		
        '<td id="ditem_'+value+'" style="text-align:right;"><label   class="ldiscount font-weight-bold  " id="ldiscount_'+value+'" for="comment">     </label><input readonly type="hidden" value="" id="discount_'+value+'" name="discount[]" class="form-control discount" autocomplete="off" data-id="0"><input value="" id="discount_id'+value+'" type="hidden" name="discount_id[]" class="form-control discount_id" autocomplete="off"><input value="" id="discount_type'+value+'" type="hidden" name="discount_type[]" class="form-control discount_type" autocomplete="off"></td>'+
		
		'<td id="vitem_'+value+'" style="text-align:right;"><label   class="lvat font-weight-bold " id="lvat_'+value+'" for="comment">     </label><input autocomplete="off" readonly type="hidden" value="" id="vat_'+value+'" name="vat[]" class="form-control vat" required=""> <input autocomplete="off" readonly type="hidden" value="0" id="isvat_'+value+'" name="isvat[]" class="form-control isvat" required=""></td>'+
		
        '<td id="naitem_'+value+'" style="text-align:right;"><label  class="lnet_amount font-weight-bold  " id="lnet_amount_'+value+'" for="comment">  </label><input autocomplete="off" readonly type="hidden" value="" id="net_amount_'+value+'" name="net_amount[]" class="form-control net_amount"></td>'+
		
		 
		'<td id="basam_'+value+'" style="text-align:right;"><label  style="word-break: break-all;"  class="lbasic_amount font-weight-bold  " id="lbasic_amount_'+value+'" for="comment">  </label><input value="" id="gross_'+value+'" type="hidden" name="gross[]" class="form-control gross"></td>'+
		
        ' <td id="titem_'+value+'" style="text-align:right;"><label  class="ltotal font-weight-bold  " id="ltotal_'+value+'" for="comment">     </label><input autocomplete="off" readonly type="hidden" value="" id="total_'+value+'" name="total[]" class="form-control total">'+
		
        ' <td><button type="button" class="btn btn-danger font-weight-bold "  onclick="deleteRow(this,'+value+')"><i class="fa fa-trash" aria-hidden="true" ></i></button></td>'+
        '</tr>';
        jq('#dynmic_row').append(tr);
		
		<!--getting material name-->
		    get_material(value);
			
		<!--getting material uom-->	
		     $('#get_material_'+value+'').change(function(){
				var material_id =  jq('#get_material_'+value+'').val();
				jq('#row_'+value+'').addClass("stock_itm_"+material_id);
				 document.getElementById('row_'+value+'').style.border = "1px solid #e9ecef";
		       
			   var route12 = jq('#route_id1').val();
			   reset_value1(value);
			   calculate();
			   
			   get_material_details(material_id,value);
			   is_vat(material_id,value);
			   
			   var warehouse1_id =  jq('#warehouse_id').val();	
		
                if(warehouse1_id!=''){ 
		           
							setTimeout(function(){
							   var uom_id =  jq('#uom_'+value+'').val();  
								var warehouse1_id =  jq('#warehouse_id').val();		
							   get_material_price(uom_id,material_id,value,route12);
							   get_material_alt_packing_size(uom_id,material_id,value);
							}, 1000);
				   }
                 else
				   {
					   Swal.fire({
				          icon: 'error',
				          title: 'Select Route First!',
				        })
					    
				   }		
             });
			 
			 <!--getting material price-->	
			 jq('#uom_'+value+'').change(function(){
		       var uom_id =  jq('#uom_'+value+'').val();
			   var material_id =  jq('#get_material_'+value+'').val();
			   var route12 = jq('#route_id1').val();
			     reset_value1(value);
				 calculate(); 
			   document.getElementById('row_'+value+'').style.border = "1px solid #e9ecef";
			   var warehouse1_id =  jq('#warehouse_id').val();		   
				   		   
				   get_material_price(uom_id,material_id,value,route12);
			       get_material_alt_packing_size(uom_id,material_id,value);
			   
             });
		
    };	
<!--end add row	-->
  <!--get_material_uom-->
	function get_material_details(material_id1,row){
				 
		 jq.ajax({
		      url: "{{ URL('get_material_detailsUom/') }}"+"/" +material_id1+'/'+row,
              type:"GET",
              
          success:function(respons){
          
            if(respons)
			{
				jq('#uom_'+row+'').html(respons);
			}
         
          }
       });
     }
	 
	 function is_vat(material_id1,row){
		 
		 jq.ajax({
		      url: "{{ URL('get_material_vat/') }}"+"/" +material_id1,
              type:"GET",
              
          success:function(respons){
				 document.getElementById('isvat_'+row+'').value =respons;
          }
       });
     }
	
	    <!--get_material_price-->
	 function get_material_price(uom_id1,material_id1,row,route12){
	     
			
		 jq.ajax({
			  url: "{{ URL('get_material_price11') }}"+"/" +uom_id1+'/'+material_id1+'/'+route12,   
              type:"GET",
              
          success:function(respons){
          
            if(respons)
			{	
				var price_result=respons.split("-");
				console.log(price_result);
				document.getElementById('price_'+row+'').value =price_result[0];
				document.getElementById('pricing_plan'+row+'').value =price_result[1];
                check_pricing_plan();
			}
         
          }
       });
     }
	 
	  function check_availbl_stock(warehouse1_id,uom_id1,material_id1,row,quantity){
			 jq.ajax({
		      url: "{{ URL('check_availbl_stock/') }}"+"/" +warehouse1_id+'/'+uom_id1+'/'+material_id1,       
              type:"GET",
              
          success:function(respons){
				if(parseInt(quantity)>parseInt(respons)){
				   
					jq('#is_greatter_qty_'+row+'').val(1);
					document.getElementById('row_'+row+'').style.border = "solid red";
				}
				else
				{
					/* document.getElementById('row_'+row+'').style.border = "1px solid #e9ecef";
					get_material_price(warehouse1_id,uom_id1,material_id1,row); 
					jq('#is_greatter_qty_'+row+'').val(0); */

					$('.stock_itm_'+material_id1+'').each(function() {
                                 var row_id= $(this).attr('id');
								 document.getElementById(''+row_id+'').style.border = "1px solid #e9ecef";
								 $(this).closest("tr").find(".is_greatter_qty").val(0)
					            
					});
				}	
			
          }
       });
     }
	     <!--get_material_alt_packing_size-->
	 function get_material_alt_packing_size(uom_id1,material_id1,row){
			
		 jq.ajax({
		      url: "{{ URL('get_material_alt_packing_size/') }}"+"/" +uom_id1+'/'+material_id1,       
              type:"GET",
              
          success:function(respons) {
         
            if(respons)
			{
				
				 var	result=respons.split("-");
				document.getElementById('begpacking_size_'+row+'').value =result[0];
				document.getElementById('packing_size_'+row+'').value =result[0];
				jq('#get_material_category_'+row+'').attr('data-id',result[1]);
				jq('#discount_'+row+'').attr('data-id',result[1]);
				document.getElementById('get_brand_'+row+'').value =result[2];
				document.getElementById('discount_item_'+row+'').value =result[3];
			}
         
          }
       });
     }
	
	<!--get_material_name-->
	function get_material(value){
		 jq.ajax({
		      url: "{{ URL('get_material/') }}",
              type:"GET",
              
          success:function(respons){
          
            if(respons)
			{
				jq('#get_material_'+value+'').html(respons);
				$('#get_material_'+value+'').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	            $('#get_material_'+value+'')[0].sumo.reload(); 
			}
         
          }
       });
     }
	 
	 <!-- reseting Value-->
    	 function reset_value1(row){
		        document.getElementById('price_'+row+'').value ='';
		        document.getElementById('vat_'+row+'').value ='';
		        document.getElementById('total_'+row+'').value ='';
		        document.getElementById('net_amount_'+row+'').value ='';
		        document.getElementById('qty_'+row+'').value ='';
		        document.getElementById('discount_'+row+'').value ='';
		        document.getElementById('gross_'+row+'').value ='';
		        <!--for lebel-->
				document.getElementById('lprice_'+row+'').innerHTML='';
		        document.getElementById('ldiscount_'+row+'').innerHTML=''
		        document.getElementById('ltotal_'+row+'').innerHTML='';
				document.getElementById('lnet_amount_'+row+'').innerHTML='';
		        document.getElementById('lvat_'+row+'').innerHTML='';
		     }
		// inserting data here
		
   
<!-- Deleting row-->
 /*  function deleteRow(r,row) {
	 
        if(row==1){
			Swal.fire({
				  icon: 'error',
				  title: 'You Can Not Remove First Row!',
				})
             
        }
		else{

                    var quantity=$('#qty_'+row+'').val();
					var uom_id=$('#get_uom').val();

					var discount_flag=0;
					var dtotal=0;
					 
					var dmaterial_id=$('#get_material_'+row+'').val();
						var dbrand_id=$('#get_brand_'+row+'').val();
						var dcategory_id=$('#get_material_category_'+row+'').data('id');
						var customer_type=$('#distribution_type').val();

						var customer_segment=$('#customer_segment').val();
						var customer_region=$('#region').val();

						var value=$('#rowm_'+row+'').val();
							
						discount_for=2;
                       
						var cat_wise_total=0;
						
						  setTimeout(function(){
									jq('.material_category').each(function() {
									var category_id=jq(this).data('id');
									if(category_id==dcategory_id){
										var total=parseInt(jq(this).val());
										cat_wise_total+=total;

									}
								});

                          }, 1000);

						  

						var discount_applied_on = jq('#discount_applied_on').val();

						if(quantity==''){
							quantity=0; 
						}

						      
					get_discount(dmaterial_id,dcategory_id,cat_wise_total,dcategory_id,discount_for,quantity,customer_segment,customer_region,value);
					 		async  function  get_discount(dmaterial_id,dbrand_id,cat_wise_total,dcategory_id,discount_for,quantity,customer_segment,customer_region,value){
					await jq.ajax({
							url: "{{ URL('route_invoice_get_discount/') }}"+"/" +dmaterial_id+'/'+dbrand_id+"/" +cat_wise_total+"/" +dcategory_id+'/'+discount_for+'/'+quantity+'/'+customer_segment+'/'+customer_region,
							type:"GET",
							success:function(respons){
								var result=respons.split("-");
										if(result[1]>0){
											discount_flag=1;
										
										}else{
											  
												jq('.discount').each(function() {
													var category_id=jq(this).data('id');
													if(category_id==dcategory_id){
														jq(this).val(0);

													}
									
												});		
										}
								
								}
							});
					}

					setTimeout(function(){
					 	calculate();  
		            }, 1000);
  
            var i = r.parentNode.parentNode.rowIndex;
            document.getElementById("myTable").deleteRow(i);
		}
} */

function deleteRow(r,row) {
	$('.loadering').show();
	 
	 if(row==0){
			 Swal.fire({
				 icon: 'error',
				 title: 'You Can Not Remove First Row!',
				 })
				 $('.loadering').hide();

	 }
	 else{
			 


				 var quantity=$('#qty_'+row+'').val();
				 var uom_id=0;

				 var discount_flag=0;
				 var dtotal=0;
				 /* This section for discount */
				 var dmaterial_id=$('#get_material_'+row+'').val();
					 var dbrand_id=$('#get_brand_'+row+'').val();
					 var dcategory_id=$('#get_material_category_'+row+'').data('id');
					 var customer_type=$('#distribution_type').val();

					 var customer_segment=$('#customer_segment').val();
					 var customer_region=$('#region').val();

					 var value=$('#rowm_'+row+'').val();
						 
					 discount_for=2;

			 var i = r.parentNode.parentNode.rowIndex;
			 document.getElementById("myTable").deleteRow(i);


						/* STOCK CHECK START */

						const indexOfAll = (arr, val) => arr.reduce((acc, el, i) => (el === val ? [...acc, i] : acc), []);
						var baseqty = 0;
						var i=0;
						var item_array = [];
						var qty_array = [];
						var packing_size_array = [];

						$('.mat_sumo').each(function() {									
										item_array[i] =$(this).val();						
										i++;
									});
								
									var i=0;
									$('.quantity').each(function() {
										qty_array[i] = $(this).val();
										i++;
									});

									var i=0;
									$('.packing_size').each(function() {
										packing_size_array[i] = $(this).val();
										i++;
									});
				
					var index=indexOfAll(item_array , dmaterial_id);	
					//	alert(index);	 
					const iterator = index.values();				
								var i=0;
								for (const letter of iterator) {
										baseqty=baseqty+parseInt(packing_size_array[letter]);
									}
				
				 var warehouse1_id =  jq('#warehouse_id').val();	
				               	
			
				  check_availbl_stock(warehouse1_id,uom_id,dmaterial_id,row,baseqty);
                       
						/* STOCK CHECK END */
					
					 var cat_wise_total = 0;

								 jq('.total').each(function() {

									 var total_value=parseInt(jq(this).val());
										 cat_wise_total+=total_value;

								 });	 
					 var discount_applied_on = jq('#discount_applied_on').val();

					 if(quantity==''){
						 quantity=0; 
					 }

							/* This section for discount */
				 get_discount(dmaterial_id,dcategory_id,cat_wise_total,dcategory_id,discount_for,quantity,customer_segment,customer_region,value);
					 /*  alert(dmaterial_id+','+dcategory_id+','+dcategory_id+','+discount_for+','+quantity+','+customer_segment+','+customer_region+','+value); */
				 async  function  get_discount(dmaterial_id,dbrand_id,cat_wise_total,dcategory_id,discount_for,quantity,customer_segment,customer_region,value){
				 await jq.ajax({
						 url: "{{ URL('route_invoice_get_discount/') }}"+"/" +dmaterial_id+'/'+dbrand_id+"/" +cat_wise_total+"/" +dcategory_id+'/'+discount_for+'/'+quantity+'/'+customer_segment+'/'+customer_region,
						 type:"GET",
						 success:function(respons){
							 var result=respons.split("-");
									 if(result[1]>0){
										 discount_flag=1;
										 get_discount_reverse_calculation(result[1],result[2],1);
									 } else{

										 get_discount_reverse_calculation(1,0,0);
									 }
									
									 setTimeout(function(){
												
												calculate();  
											$('.loadering').hide();
										}, 1000);
							 	 }
						 });
				 }

			
		 
		 
	 }
}
		
</script>	


    

	

