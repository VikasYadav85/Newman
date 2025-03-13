@include('theme_layout/header')
@include('theme_layout/nav')
	<style>
.lprice 
{
	max-width: 118px !important;
}
		.ltotal 
		{
			max-width: 118px !important;
		}
		#img
		{
			
			left: 965px !important;
            top: 402px !important;
            
		}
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
	  
	 <div>  
		{{ request()->route('id') ? 'Edit ' : 'Add ' }}
        Return Order 
	 </div> 
	</div>     <!--page-title-heading-->
	 	
	<div class="page-title-actions">
	 <div class="d-inline-block dropdown"> 
	
	  <a id="back" class="mt-3 btn btn-primary btn-lg text-white"> 
	  <i class="fa fa-arrow-left fa-w-20 text-white"></i> Back</a>
	 </div>
	</div>      <!--page-title-actions-->
   </div>    <!--page-title-wrapper-->
  </div>     <!--app-page-title-->       
	 
  <div class="tab-content">
   <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
	<div class="main-card mb-3 card">
	 <div class="card-body">
	  <h5 class="card-title"></h5>
	 <div class="loadering" style="display: none;"></div>

       <form id="material_form" class="" action="{{ route('return_sales_store') }}" method="post" onsubmit="return checkForm(this);">
		{{ csrf_field() }}

	 
	  <div class="form-group row">
	  <div class="col-md-4">
		<div class="position-relative form-group">
		   <label  class="font-weight-bold" for="invoice_date" class="">Return Order No.<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		      <input  type="text" id="invoice_number" name="return_number" class="form-control" value="{{$last_code}}" autocomplete="off" readonly> 
			  <input  maxlength="120" name="session_vat" id="session_vat"  type="hidden" class="form-control" value="{{Session::get('company_vat')}}" autocomplete="off" required>
			<input  name="vat_flag_store" id="vat_flag_store"  type="hidden" class="form-control" value=""  required>

		</div>     <!--position-relative form-group-->
	   </div>

	   <div class="col-md-4">
		<div class="position-relative form-group">
		   <label  class="font-weight-bold" for="invoice_date" class="">Return Order Date<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label> 
		   <input  type="date" id="invoice_date" name="invoice_date" class="form-control" autocomplete="off" required> 
		</div>     <!--position-relative form-group-->
	   </div>

<!-- Sales Area -->
<div class="col-md-4">
	  	<div class="position-relative form-group">
		   <label  class="font-weight-bold ml-2" for="customer_type" class="">Sales Area<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		   <select class="mb-2 form-control" name="sales_area_name" id="sales_area_name"    required >  
		   <option   disable> </option>
		   @foreach($sales_area as $allsalesarea)   
			<option  value="{{$allsalesarea->id}}"> {{$allsalesarea->sales_area_name}}</option>  
			@endforeach 
		   </select>  
		</div>    
	   </div> 
<!-- Sales Area -->


	  @include('Common_dropdown.commonDropdown', ['type' => 'route', 'routedata' => $route])
	        <input  maxlength="120" name="order_typehidden" id="order_typehidden" type="hidden" class="form-control" value="" autocomplete="off" required>
			<input  maxlength="120" name="updated_id" id="updated_id" type="hidden" class="form-control" value="" autocomplete="off" required>
			<input autocomplete="off"  type="hidden" id="created_by_salesman" name="created_by_salesman" class="form-control" value="0">
	
	   <div class="col-md-4">
		<div class="position-relative form-group">
		  <label for="city" class="ml-2 font-weight-bold">Trading Center<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		    						
		   @if(request()->route('id')) 
		   <input name="route_id" id="route_id" value="{{ request()->route('id') ? $get_data->route_id : '' }}" type="hidden" autocomplete="off"> 
		   <input name="trading_center_id" id="trading_center_id" value="{{ request()->route('id') ? $get_data->trading_center_id : '' }}" type="hidden" autocomplete="off"> 
		   <select class="mb-2 form-control" name="trading_center" id="trading_add" autocomplete="off" required > 
		   </select> 
		   @else 
		   <select class="mb-2 form-control" name="trading_center" id="trading_add" required >
		   </select>	
		   @endif   
		</div>     <!--position-relative form-group-->
	   </div> 
	   
	   <div class="col-md-4">
	  	<div class="position-relative form-group">
		   <label  class="font-weight-bold ml-2" for="customer_type" class="">Outlet Name <i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		  
		   <select class="mb-2 form-control" name="customer_type" id="customer_add" required > 
		   </select> 
		</div>     <!--position-relative form-group-->
	   </div> 

	   @if(count($route)>0)
	  <div class="col-md-4">
		<div class="position-relative form-group">
		  <label for="city" class="ml-2 font-weight-bold">Salesman<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		    <select class="mb-2 form-control" name="salesman" id="salesman_return_sales" required >
		   </select>	
		 </div>     <!--position-relative form-group-->
	   </div> 
	   @endif
	   		 
	   <div class="col-md-4">
		 <div class="position-relative form-group">
		  <label for="status" class="ml-2 font-weight-bold">Vat Calculation<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		     <select class="mb-2 form-control" name="vat_flagllllll" id="vat_flag" required>  
				<option value=""></option>
				<option value="0">Without VAT</option>
				<option value="1">With VAT</option> 
		    </select>
		 </div>
	    </div>

	   <div class="col-md-4"> 
		<div class="position-relative form-group">
		   <label class="font-weight-bold ml-2"  for="comment" class="">Remark<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>    
		  
		   <input  maxlength="200" name="comment" id="comment"  type="text" class="form-control" value="" autocomplete="off" >
		   <input value="" id="warehouse_id" type="hidden" name="warehaouse_id" autocomplete="off" class="form-control ">
		   <input value="" id="route_id1" type="hidden" name="route_id1" autocomplete="off" class="form-control "> 
		</div>    <!--position-relative form-group-->
	   </div>
	  </div>     <!--form-group row-->
         
<!--  add row -->  
	  <section>

	  
	 <div class="panel panel-footer">
	 <img id="img" style="display:none; position: fixed; left: 740px; top: 390px; z-index: 1;" src="{{asset('/public/images/logos/load.png.gif')}}"   alt="Elite SoftLab"  width="120" height="50">
       <table class="table table-bordered" id="myTable" style="width:100%;">
        <thead>
         <tr>
		 
		   <th style="min-width:400px; text-align: center;">Material</th>
		   <th style="min-width: 100px; text-align: center;">UOM</th>
		   <th style="width: 15%; text-align: center;">Qty</th>
		   <th style="min-width: 110px; text-align: center;">Unit Price</th> 
		   <!-- <th style="min-width: 84px; text-align: center;">Vat</th> -->
		   <th style="min-width: 120px; text-align: center;">Return Type</th> 
		   <th style="min-width: 116px; text-align: center;">Return Reason</th> 
		   <th style="min-width: 160px; text-align: center;">Total</th>     
		   <th> </th>      
		 </tr>
		 
		</thead>
		
		<tbody id="dynmic_row">
		 <tr id="row_1">
		  <td style="max-width:271px; " id="mitem_1" >
		   <select type="text" id="get_material_1" name="material_name[]" class="form-control" required="">
		   <option value=""></option>
		    @foreach($material as $material_name)
		   <option value ="{{$material_name->id}}">{{$material_name->material_code}} - {{$material_name->material_name}}</option>
		    @endforeach
		   </select>
					
		  </td>
		  
		  <td id="uitem_1" style="width: 11%;">
		   <select  id="uom_1" name="uom[]" class="form-control uom">
		   <option value=""></option> 
		   </select>
		  </td>
					
		  <td id="qitem_1">
		   <input  value=""  id="qty_1" type="text" name="quantity[]" class="form-control quantity" required="" autocomplete="off" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)">
		  </td>
		  
					
		  <td id="pitem_1" style="text-align:right;">
		   <label   class="lprice font-weight-bold " id="lprice_1" for="comment"> 
		   </label>
					
		   <input  value=""  id="price_1" type="hidden" name="price[]" class="form-control price" autocomplete="off">
		   <input autocomplete="off" value=""  id="packing_size_1" type="hidden" name="packing_size[]" class="form-control packing_size">
		   <input autocomplete="off" value=""  id="begpacking_size_1" type="hidden" name="begpacking_size[]" class="form-control begpacking_size">
		   <input autocomplete="off" value="0"  id="pricing_plan0" type="hidden" name="pricing_plan[]" class="form-control pricing_plan">
		   <input value=""  id="vat_1" type="hidden" name="vat[]" class="form-control vat" autocomplete="off">
			<input autocomplete="off" value="{{ Session::get('company_vat') }}"  id="isvat_1" type="hidden" name="isvat[]" class="form-control isvat" required=""> 
			<input value=""  id="net_amount_1" type="hidden" name="net_amount[]" class="form-control net_amount" autocomplete="off">	
		  </td> 
 
		  <td style="width: 15%;" id="rtitem_1"> 
		   <select type="text" id="return_type_1" name="return_type[]" class="form-control return_type" required="">
		   <option value=""></option>									
		   <!-- <option value="1">Good Return</option> -->
		   <option value="2">Bad Return</option>
		   </select>
		  </td>
					
		  <td style="width: 15%; " id="ritem_1">
		   <select type="text" id="resion_type_1" name="resion[]" class="form-control resion" required=""> 
		   <option value=""></option>
		   </select>
		  </td>
			
		  <td id="titem_1" style="text-align:right;">
		   <label class="ltotal font-weight-bold " id="ltotal_1" for="comment"></label>
		   <input value=""  id="total_1" type="hidden" name="total[]" class="form-control total" autocomplete="off">
		   <input value="" id="gross_1" type="hidden" name="gross[]" class="form-control gross" autocomplete="off">

		  </td>
					
		  <td>
		   <button type="button" class="btn btn-danger font-weight-bold "  onclick="deleteRow(this,1)">
		    <i class="fa fa-trash" aria-hidden="true" >
			</i>
		   </button>
		  </td>
		  			
		 </tr>
		 </tr>
			
		</tbody>
	   </table>
        
	   <td>
		 <button type="button" class="btn btn-primary font-weight-bold text-white addRow">
		  <i class="fa fa-plus  text-white " aria-hidden="true" ></i>  ADD</button>
	   </td>
      </div>     <!--panel panel-footer-->
     </section>

	<input value="" id="gross_amount_totali" type="hidden" name="gross_amount_totali" class="form-control" autocomplete="off">
	<input value="" id="price_amount_totali" type="hidden" name="price_amount_totali" class="form-control" autocomplete="off">
	<input value="" id="vat_amount_totali" type="hidden" name="vat_amount_totali" class="form-control " autocomplete="off">
	<input value="" id="net_amount_totali" type="hidden" name="net_amount_totali" class="form-control " autocomplete="off">
	<input value="" id="invoice_amount_totali" type="hidden" name="invoice_amount_totali" class="form-control " autocomplete="off">


<!--  End add row -->	

	 <div class="full-width-box">

	  <table class="table  table-bordered float-right auto-width-table">

	   @php
	   $space=" ";
	   @endphp
	   <tr>
	   
		<td  class="bg-faded">
			<strong class="float-left">Gross Amount:{{$space}}({{$login_user->currency_notation}})</strong>
		</td>
		<td id="" class="bg-white font-weight-bold ml">   
			<span  class="font-weight-bold ml-1 float-right " id="gross_amount_total">0.00 </span>
		</td>

	   </tr>
	   <tr id="tr_vat">
		 <td  class="bg-faded text-left">
		 <strong>VAT Amount: {{$space}} ({{$login_user->currency_notation}})</strong>
		 </td>
		 		            
		 <td id="" class="bg-white font-weight-bold text-right"> 
		    <span class="font-weight-bold"  id="vat_amount_total">0.00 </span>
		 </td>
		 </tr>

		 <tr id="tr_net">
		 <td class="bg-faded text-left">
		   	<strong>Net Amount:{{$space}}  ({{$login_user->currency_notation}})</strong>
		 </td>
				            
		 <td id="" class="bg-white font-weight-bold text-right"> 
		    <span class="font-weight-bold" id="net_amount_total">0.00</span>
		 </td>
		 </tr>
		 
	   <tr>
		<td class="bg-faded">
		   <strong class="float-left">Return Total:{{$space}}({{$login_user->currency_notation}})</strong></td>
		<td id="" class="bg-white font-weight-bold ml ">   
		   <span class="font-weight-bold ml-1 float-right "  id="invoice_amount_total">0.00 </span></td>
	   </tr>
      </table>
		</div>     <!--container-->			
					
					
	  <div class="full-width-box text-center">	   
		@if(request()->route('id'))
		@else
		<button id="submit" class="mt-3 btn btn-primary btn-lg" name="btnsubmit">Save</button>
		@endif
		<a href="{{route('return_sales_list')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Cancel</a>   
							
	  </div>
	 
     </form>
	</div>   <!--card-body-->
   </div>   <!--main-card mb-3 card-->
  </div>    <!--tab-pane tabs-animation fade show active-->
 </div>    <!--tab-content-->
</div>    <!--app-main__inner-->

@include('theme_layout/footer')
<script>
    var companyVat = {{ Session::get('company_vat') }};
</script>
<script>
	function checkForm(form)
			{ 
		form.btnsubmit.disabled = true;
		return true;
			}

   var jq = $.noConflict();

   jq(document).ready(function(){
	    
	@if(count($route)<=1)
 
    var routename =  jq('#routename').val();
	var res = routename.split("-");
    document.getElementById("warehouse_id").value = res[1];
	document.getElementById("route_id1").value = res[0];
	   get_trading(res[0]);
        salesman_return(res[0]);
		get_getcustomer();
		 
		jq('#dynmic_row').empty();

		$("#gross_amount_total").html("0.00");
		$("#invoice_amount_total").html("0.00");

		$(".addRow").removeAttr('disabled');
		$("#get_material_1").removeAttr('disabled');

		i = 0;
		$(".addRow").click();

	@endif
	   jq("#back").click(function(){
		   window.history.back();
	   })
 
	   $('#get_material_0').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		$('#routename').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
     
      <!--Trading Center-->
     $('#sales_area_name').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
     $('#vat_flag').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});

      $("#vat_flag").change(function(){
		var vat_flag = $('#vat_flag').val();
		 $('#vat_flag_store').val(vat_flag);
		 
		if(vat_flag == '1') {
			$('#session_vat').val(companyVat);
		} else {
			$('#session_vat').val(0);
		}
			$("#vat_flag").prop('disabled', true);  
			$("#get_material_1").prop('disabled', false);  
	  }); 
        var routename = '';
	   $("#routename").change(function(){
	    var routename =  jq('#routename').val();
	   
	    var res = routename.split("-");
        document.getElementById("warehouse_id").value = res[1];
        document.getElementById("route_id1").value = res[0];
        get_trading(res[0]);
        salesman_return(res[0]);
		get_getcustomer();
		document.getElementById("order_typehidden").value = res[0];
  
		jq('#dynmic_row').empty();

		$("#gross_amount_total").html("0.00");
		$("#invoice_amount_total").html("0.00");

		$(".addRow").removeAttr('disabled');
		// $("#get_material_1").removeAttr('disabled');

		i = 0;
		$(".addRow").click();
		$("#get_material_1").prop('disabled', true);  

     });
	
  function get_trading(route_id){
				 
		 jq.ajax({
		      url: "{{ URL('return_sales/get_trading/') }}" +"/" + route_id,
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
	 
	 function salesman_return(route_id){
				 
		 jq.ajax({
		      url: "{{ URL('return_sales/salesman_return/') }}" +"/" + route_id,
              type:"GET",
              
          success:function(respons){
          
            if(respons){
			
				jq('#salesman_return_sales').html(respons);
				$('#salesman_return_sales').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	            $('#salesman_return_sales')[0].sumo.reload(); 
			}
          }
       });
     }
	 <!-- get customer -->
	
	 $("#trading_add").change(function(){
		
		
        var trading_id =  jq('#trading_add').val();
	      
           get_getcustomer(trading_id);  
     });
	 
	
	 function get_getcustomer(trading_id){
     
				 
		 jq.ajax({
		      url: "{{ URL('return_sales/get_customer/') }}" +"/" + trading_id,
              type:"GET",
              
          success:function(respons){
          
            if(respons){
			
				jq('#customer_add').html(respons);
				$('#customer_add').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	            $('#customer_add')[0].sumo.reload(); 
			}
         
          }
       });
     }

 });
	
	
	
<!--row calculation-->
		jq('tbody').delegate('.quantity,.price','keyup',function(){
			$('#submit').prop('disabled', true);
			
		})
	jq('tbody').delegate('.quantity','focusout',function(){
		$('.loadering').show();
		jq('#img').show();


	 var gst=0;
	 var per=100;
        var tr=jq(this).parent().parent();
        var quantity=tr.find('.quantity').val();
		var begpacking_size1=tr.find('.begpacking_size').val();
		
		if(quantity==''){
		
			reset_value();
			function reset_value(){
		
		      tr.find('.total').val('');
              tr.find('.gross').val('');
		      tr.find('.vat').val('');
		      tr.find('.net_amount').val('');
			  tr.find('.ltotal').text('');
			  tr.find('.lprice').text('');
			  tr.find('.packing_size').text(begpacking_size1);
              tr.find('.lvat').text('');
		     }
		
	    }
		else{
			var isvat=tr.find('.isvat').val();
		    var isexcise=tr.find('.isexcise').val();
		
			if(isvat==1){
			
				gst = jq('#session_vat').val();
				
			}
		 
		if(isexcise!=0){
		
			exc=isexcise;
		}
        var price=tr.find('.price').val();
		 
		 const options = { 
			  minimumFractionDigits: 2,
			  maximumFractionDigits: 2 
			};
		   const formatted = Number(price).toLocaleString('en', options);
 
		      tr.find('.lprice').text(formatted);
		
	<!--calculate vat for setting in input-->
	var actual_alt_packing_size=(quantity*begpacking_size1);
		
		var total=(quantity*price);
		var gross=(quantity*price);
		var vat_gst=0;
		var vat_gst= $('#session_vat').val();

		var vat=(total*vat_gst/per);
		
        tr.find('.total').val(total);
        tr.find('.gross').val(total);
		tr.find('.vat').val(vat);
		tr.find('.packing_size').val(actual_alt_packing_size);
			
		

		<!--for lebel -->
		
		       var total_value1 = total.toLocaleString(
                      undefined, 
                      { minimumFractionDigits: 2 }
                      );
              tr.find('.ltotal').text(total_value1);
        
			  var vat_value1 = vat.toLocaleString(
					undefined, 
					{ minimumFractionDigits: 2 }
					);
					tr.find('.lvat').text(vat_value1);
		<!--getting stored vat-->
		var get_vat=tr.find('.vat').val();
		var net_amount=(total-get_vat);
		tr.find('.net_amount').val(net_amount);
		}
		   
		setTimeout(function(){
			tr.find('.quantity').prop('readonly', false);
			jq('#img').hide();
		    calculate();  
		}, 1000);
			

    });
	
<!-- reset value-->
	
	
<!--total calculation-->
   function calculate(){
	 var ftotal=0;
	 var fgross=0;
	 var fprice=0;
	 var fnet_total=0;
	 var fvat=0;
<!-- total calculation-->
        setTimeout(function(){

		
			setTimeout(function(){	 			 
					  $('.loadering').hide();
					  jq('#img').hide();
				 }, 700);  
                  jq('.total').each(function() {
                  var total=jq(this).val()-0;
			      ftotal+=total;
			 
                     });
                     var total_value = ftotal.toLocaleString(
 
                     undefined, 
                     { minimumFractionDigits: 2 }
                    );
                   document.getElementById("invoice_amount_total").innerHTML  = total_value;
				   document.getElementById("invoice_amount_totali").value = ftotal;
                   
               }, 200);

			  
  <!-- vat total-->
   setTimeout(function(){
   jq('.vat').each(function() {
   var vat_total=jq(this).val()-0;
  
   fvat+=vat_total;
	});
	 var vat_value = fvat.toLocaleString(
     undefined, 
     { minimumFractionDigits: 2 });
	 
     document.getElementById("vat_amount_total").innerHTML  = vat_value;
     document.getElementById("vat_amount_totali").value = fvat;
     }, 200);

	 <!-- net total-->
	   setTimeout(function(){
       jq('.net_amount').each(function() {
       var net_total=jq(this).val()-0;
       fnet_total+=net_total;
		});
	   var net_total_value = fnet_total.toLocaleString(
       undefined, 
       { minimumFractionDigits: 2 });
	  
       document.getElementById("net_amount_total").innerHTML  = net_total_value;
       document.getElementById("net_amount_totali").value = fnet_total;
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

<!-- price total-->
		   setTimeout(function(){
                        
                   jq('.price').each(function() {
                   var price_total=jq(this).val()-0;
			       fprice+=price_total;
			 
                     });
					 var ftotalprice = fprice.toLocaleString(
						undefined, 
						{ minimumFractionDigits: 2 });
                //    document.getElementById("price_amount_total").innerHTML  = ftotalprice;
				   document.getElementById("price_amount_totali").value = fprice;
           
                }, 200);  
				
				setTimeout(function(){			  
					$('.loadering').hide();	
					$('#submit').prop('disabled', false);		  
	            }, 1000);
    } 
 

<!--end calculation	-->	
<!--add row	-->	
	var i=0;

	$(".addRow").prop("disabled", true);

	$("#get_material_1").prop("disabled", true);


    jq('.addRow').on('click',function(){
		i++;
        addRow(i);
    });
	
<!--getting material of first row-->		
	$('#get_material_0').change(function(){
		 var material_id1 =  jq('#get_material_0').val();
	      
		   var row=0;
		   
		   reset_value1(row);
				 calculate(); 
		   get_material_details(material_id1,row);
		
		   setTimeout(function(){
                   var uom_id =  jq('#uom_0').val();     
				   get_material_price(uom_id,material_id1,row);
				   get_material_alt_packing_size(uom_id,material_id1,row);
           
                }, 1000);
        
     });
	 
<!--getting return type-->
   
   jq('#return_type_0').change(function(){
		 var return_type =  jq('#return_type_0').val();
	      
		   var row=0;
		  
		   get_resion(return_type,row);
     });
<!--getting material of first row-->		 
	 jq('#uom_0').change(function(){
		 var row=0;
		       var uom_id =  jq('#uom_0').val();
			  
			   var material_id =  jq('#get_material_0').val();
			     reset_value1(row);
				 calculate(); 
			   get_material_price(uom_id,material_id,row);
			   get_material_alt_packing_size(uom_id,material_id,row);
			   
             });
	
    function addRow(value){
    
        var tr='<tr id="row_'+value+'">'+
        '<td style="max-width:271px;" id="mitem_"><select type="text" id="get_material_'+value+'"  name="material_name[]" class="form-control get_material" required=""></td>'+
		
        '<td id="uitem_'+value+'" style="width: 10%;"><select type="text" id="uom_'+value+'" name="uom[]" class="form-control uom"><option value=""></option></select> </td>'+
		
        '<td id="qitem_'+value+'"><input type="text" value="" id="qty_'+value+'" name="quantity[]" class="form-control quantity" required="" autocomplete="off" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)"></td>'+
		
        '<td id="pitem_'+value+'"><label style="max-width: 41px; text-align:right;"  class="lprice font-weight-bold " id="lprice_'+value+'" for="comment">     </label><input readonly type="hidden" value="" id="price_'+value+'" name="price[]" class="form-control price" autocomplete="off"><input autocomplete="off" readonly type="hidden" value="" id="packing_size_'+value+'" name="packing_size[]" class="form-control packing_size"> <input autocomplete="off" readonly type="hidden" value="" id="begpacking_size_'+value+'" name="begpacking_size[]" class="form-control begpacking_size"><input autocomplete="off" value="0"  id="pricing_plan'+value+'" type="hidden" name="pricing_plan[]" class="form-control pricing_plan"><input readonly type="hidden" value="" id="vat_'+value+'" name="vat[]" class="form-control vat" autocomplete="off" required=""> <input autocomplete="off" readonly type="hidden" value="'+companyVat+'" id="isvat_'+value+'" name="isvat[]" class="form-control isvat" required=""><input readonly type="hidden" value="" id="net_amount_'+value+'" name="net_amount[]" autocomplete="off" class="form-control net_amount"></td>'+
		 
        ' <td style="width: 15%;" id="rtitem_'+value+'"><select type="text" id="return_type_'+value+'" name="return_type[]" class="form-control return_type" required=""><option value=""></option> <option value="2">Bad Return</option></select></td>'+
		
		
		'<td style="width: 15%;" id="ritem_'+value+'"><select type="text" id="resion_type_'+value+'" name="resion[]" class="form-control resion" required=""> <option value=""></option></select></td>'+
		
        ' <td id="titem_'+value+'" style="max-width: 68px; text-align:right;"><label style="max-width: 28px;" class="ltotal font-weight-bold " id="ltotal_'+value+'" for="comment">     </label><input readonly type="hidden" value="" id="total_'+value+'" name="total[]" class="form-control total" autocomplete="off"><input value="" id="gross_'+value+'" type="hidden" name="gross[]" autocomplete="off" class="form-control gross"></td>'+
		
        ' <td><button type="button" class="btn btn-danger font-weight-bold "  onclick="deleteRow(this,'+value+')"><i class="fa fa-trash" aria-hidden="true" ></i></button></td>'+
        '</tr>';
        jq('#dynmic_row').append(tr);
		style="text-align:right;"
		<!--getting material name-->
		    get_material(value);
			
		<!--getting material uom-->	
		    $('#get_material_'+value+'').change(function(){
		       var material_id =  jq('#get_material_'+value+'').val();
			   
			   
			   get_material_details(material_id,value);
			   
			    setTimeout(function(){
                   var uom_id =  jq('#uom_'+value+'').val();  
                 				   
				   get_material_price(uom_id,material_id,value);
				    get_material_alt_packing_size(uom_id,material_id,value);
           
                }, 1000);
				
				reset_value1(value);
			   calculate();
			   
             });
			 
			 <!--getting material price-->	
			 jq('#uom_'+value+'').change(function(){
		       var uom_id =  jq('#uom_'+value+'').val();
			   var material_id =  jq('#get_material_'+value+'').val();
			     reset_value1(value);
			   
			   get_material_price(uom_id,material_id,value);
			    get_material_alt_packing_size(uom_id,material_id,value);
			    calculate(); 
			   
             });
			 
			  jq('#return_type_'+value+'').change(function(){
		        var return_type =  jq('#return_type_'+value+'').val();
		 
		     get_resion(return_type,value);
	    
     });
		
    };	
<!--end add row	-->
  <!--get_material_uom-->
	function get_material_details(material_id1,row){
	     		 
		 jq.ajax({
		      url: "{{ URL('return_sales_detailsUom/') }}"+"/" +material_id1+'/'+row,
              type:"GET",
              
          success:function(respons){
          
            if(respons){
			
				jq('#uom_'+row+'').html(respons);
			}
         
          }
       });
     }
	 
<!--get_resion-->
	function get_resion(get_resion,row){
	     		 
		 jq.ajax({
		      url: "{{ URL('get_resion/') }}"+"/" +get_resion,
              type:"GET",
              
          success:function(respons){
          
            if(respons){
			
				jq('#resion_type_'+row+'').html(respons);
			}
         
          }
       });
     }
	 
	  <!--get_material_alt_packing_size-->
	 function get_material_alt_packing_size(uom_id1,material_id1,row){
			
		 jq.ajax({
		      url: "{{ URL('get_material_return_alt_packing_size/') }}"+"/" +uom_id1+'/'+material_id1,       
              type:"GET",
              
          success:function(respons){
          
            if(respons){
				
				  document.getElementById('packing_size_'+row+'').value =respons;
				 document.getElementById('begpacking_size_'+row+'').value =respons; 
			}
         
          }
       });
     }
	 
    <!--get_material_price-->
	 function get_material_price(uom_id1,material_id1,row){
		var route12=jq('#route_id1').val();
		
		 jq.ajax({
		      url: "{{ URL('get_material_price11/') }}"+"/" +uom_id1+'/'+material_id1+'/'+route12,       
              type:"GET",
              
          success:function(respons){
          
            if(respons){
				
				var price_result=respons.split("-");
			  
				document.getElementById('price_'+row+'').value =price_result[0];
				document.getElementById('pricing_plan'+row+'').value =price_result[1];
			}
          }
       });
     }
	<!--get_material_name-->
	function get_material(value) {
		 jq.ajax({
		      url: "{{ URL('return_sales_get_material/') }}",
              type:"GET",
              
          success:function(respons){
          
            if(respons){
			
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
		        
		        document.getElementById('total_'+row+'').value ='';
		       
		        document.getElementById('qty_'+row+'').value ='';
		     
		        document.getElementById('gross_'+row+'').value ='';
				 <!--for lebel-->
				document.getElementById('lprice_'+row+'').innerHTML='';
		       
		        document.getElementById('ltotal_'+row+'').innerHTML='';
				;
		     }
	 

			// sales_area_name on change

	 $("#sales_area_name").change(function(){ 
           var trading_id1 =  jq('#sales_area_name').val();
		   get_route(trading_id1);   
     });
	 
	 function get_route(trading_id1){
		 jq.ajax({
		      url: "{{ URL('return_sales/get_route') }}"+"/" +trading_id1,       
              type:"GET",
              
          success:function(respons){
          
            if(respons){
			
				jq('#routename').html(respons);
				$('#routename').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	            $('#routename')[0].sumo.reload(); 
			}
         
          }
       });
     }
// end on change

/*  Insert record */			 
$("#submit").click(function(){
	
	var token =  $('input[name="csrfToken"]').attr('value'); 
	
	const get_material=[];
	const uom=[];
	const quantity=[]; 
	const price=[];
	const packing_size=[];
	const pricing_plan=[];
	const vat=[];
	const net_amount=[];
	const discount=[];
	const gross=[];
	const total=[];
	const return_type=[];
	const resion=[];

	var vat_flag_store=$('#vat_flag_store').val();

	var invoice_number=$('#invoice_number').val();
	var session_vat=$('#session_vat').val();
	var invoice_date=$('#invoice_date').val();
	var sales_area_name=$('#sales_area_name').val();
	var route_id1=$('#route_id1').val();
	var warehouse_id=$('#warehouse_id').val();
	var trading_add=$('#trading_add').val();
	var customer_add=$('#customer_add').val();
	var salesman_return_sales=$('#salesman_return_sales').val();
	var comment=$('#comment').val();
	var gross_amount_totali=$('#gross_amount_totali').val();
	var price_amount_totali=$('#price_amount_totali').val();
	var vat_amount_totali=$('#vat_amount_totali').val();
	var net_amount_totali=$('#net_amount_totali').val();
	var invoice_amount_totali=$('#invoice_amount_totali').val();
	var order_typehidden=$('#order_typehidden').val();
	var created_by_salesman=$('#created_by_salesman').val();
	
	$.each($(".get_material"), function() {

		get_material.push($(this).val()); 
	});

	$.each($(".uom"), function() {

		uom.push($(this).val()); 
	});

	$.each($(".quantity"), function() {

		quantity.push($(this).val()); 
	});

	$.each($(".price"), function() {

		price.push($(this).val()); 
	});

	$.each($(".packing_size"), function() {

		packing_size.push($(this).val()); 
	});

	$.each($(".pricing_plan"), function() {

		pricing_plan.push($(this).val()); 
	});

	$.each($(".vat"), function() {

		 vat.push($(this).val()); 
	});

	$.each($(".net_amount"), function() {

		net_amount.push($(this).val()); 
	});

	$.each($(".return_type"), function() {

		return_type.push($(this).val()); 
	});

	$.each($(".resion"), function() {

		resion.push($(this).val()); 
	});

	$.each($(".total"), function() {

	total.push($(this).val()); 
	});

	$.each($(".gross"), function() {

	gross.push($(this).val()); 
	});

			$('#submit').attr('disabled',true); 
			let formData = new FormData();

			formData.append("return_number", invoice_number); 
			formData.append("session_vat", session_vat); 
			formData.append("invoice_date", invoice_date);  
			formData.append("sales_area_name", sales_area_name); 
			formData.append("route_id1", route_id1); 
			formData.append("warehaouse_id", warehouse_id);
			formData.append("trading_center", trading_add);
			formData.append("order_typehidden", order_typehidden);
			formData.append("created_by_salesman", created_by_salesman);
			formData.append("customer_type", customer_add);
			formData.append("salesman", salesman_return_sales);
			formData.append("comment", comment);
			formData.append("gross_amount_totali", gross_amount_totali);
			formData.append("price_amount_totali", price_amount_totali);
			formData.append("vat_amount_totali", vat_amount_totali);
			formData.append("net_amount_totali", net_amount_totali);
			formData.append("invoice_amount_totali", invoice_amount_totali);
            formData.append("vat_flag_store", vat_flag_store); 
			 
			formData.append("material_name", get_material);
			formData.append("uom", uom);
			formData.append("quantity", quantity);
			formData.append("price", price);
			formData.append("packing_size", packing_size);
			formData.append("pricing_plan", pricing_plan);
			formData.append("vat", vat);
			formData.append("net_amount", net_amount); 
			formData.append("return_type", return_type); 
			formData.append("resion", resion); 
			formData.append("total", total); 
			formData.append("gross", gross); 
			  
			$.ajaxSetup({
			headers: {
			'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
			}
			});

	  $.ajax({
		  
			url:"{{route('return_sales_store')}}",
			data: formData,
			processData: false,
			contentType: false,
			type: 'POST',
		 success: function (responce) {
				 
				if(responce.status==true){
						 Swal.fire({
							
							icon: 'success',
							title: ''+responce.message,
							showConfirmButton: false,
							timer: 1000
							});
							setTimeout(function(){
								  location.replace("{{ URL('return_sales_list/') }}");
						}, 1000); 
							  
						}else{
							Swal.fire({
							icon: 'error',
							title: 'Something Went Wrong',
							showCancelButton: false,
							confirmButtonText: 'Ok'
							}) 
							
						}
			   
			}
			 
	  });
			return false;

});


<!-- Deleting row-->
  function deleteRow(r,row) {
	$('.loadering').show();
	$('#submit').prop('disabled', true);	
	 
        if(row==1){
            Swal.fire({
				  icon: 'error',
				  title: 'You Can Not Remove First Row!',
				})
				$('.loadering').hide();
				$('#submit').prop('disabled', false);	

        }
		else{
			var i = r.parentNode.parentNode.rowIndex;
          document.getElementById("myTable").deleteRow(i);

         calculate();
         
		}
 
}
		
</script>	


    

	

