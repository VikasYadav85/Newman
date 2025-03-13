 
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
	 <div>  
			{{ request()->route('id') ? 'Edit ' : 'Add ' }} 
			Counter Sales
	  </div>
	</div>       <!--page-title-heading-->
	
	<div class="page-title-actions"> 
	 <div class="d-inline-block dropdown">
	   <a id="back" class="mt-3 btn btn-primary btn-lg text-white"> 
	   <i class="fa fa-arrow-left fa-w-20 text-white"></i> Back</a>
	   
	 </div>        <!--d-inline-block dropdown-->
	</div>         <!--page-title-actions-->
   </div>          <!--page-title-wrapper-->
  </div>           <!--app-page-title-->

  <div class="tab-content">
   <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
	<div class="main-card mb-3 card">
	 <div class="card-body">
	 <h5 class="card-title"></h5>
	 <div class="loadering" style="display: none;"></div>

	 <form id="material_form" class="" onsubmit="return checkForm(this);" action="{{ route('company_counter_sales_store') }}" method="post">
				{{ csrf_field() }}
	  			
	  <div class="form-group row">	   
	   <div class="col-md-4">
		<div class="position-relative form-group">		 
		   <label  class="font-weight-bold mb-2" for="outlet" class=""> Warehouse<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px;"></i>
		   </label>		   
		   <select class="mb-2 form-control outlet" name="warehouse" id="warehouse" required > 
		   <option value=""> </option>
			@foreach($warehouse as $warehouse_data)
              <option value="{{$warehouse_data->id}}" {{$result->warehouse_id==$warehouse_data->id ? 'selected':''}}>{{$warehouse_data->warehouse_code}} - {{$warehouse_data->warehouse_name}} </option>
			@endforeach 
		   </select> 
		</div>       <!--position-relative form-group-->
	   </div>       <!--form-group row"-->

	  
	   <div class="col-md-4">
		<div class="position-relative form-group">
		    <label  class="font-weight-bold" for="customer_type" class=""> Invoice Number</label>		  
		   <input autocomplete="off" type="text" id="" name="" class="form-control" value="{{$result->counter_sales_code}}"  readonly>	

		   <input autocomplete="off" value="" id="customer_segment" type="hidden" name="customer_segment" class="form-control ">
		   <input autocomplete="off" value="{{$result->id}}" id="updated_id" type="hidden" name="updated_id" class="form-control ">

           <input autocomplete="off" value="" id="region" type="hidden" name="region" class="form-control ">

		   <input autocomplete="off" value="" id="payment_term" type="hidden" name="payment_term" class="form-control ">

          <input autocomplete="off" value="" id="credit_limit" type="hidden" name="credit_limit" class="form-control ">

          <input autocomplete="off" value="" id="credit_balance" type="hidden" name="credit_balance" class="form-control ">	  

          <input autocomplete="off" value="" id="credit_extra_per" type="hidden" name="credit_extra_per" class="form-control ">	  

		</div>     <!--position-relative form-group--> 
	   </div> 

	     <div class="col-md-4">
		<div class="position-relative form-group">
		    <label  class="font-weight-bold" for="customer_type" class="">Invoice Date</label>		  
		   <input autocomplete="off" type="date" id="invoice_date" name="invoice_date" class="form-control">		  
		</div>     <!--position-relative form-group--> 
	   </div> 
	   
	   
	   
	   <!-- <div class="col-md-4">
		<div class="position-relative form-group">
		   <label  class="font-weight-bold mb-2" for="outlet" class=""> Cash Customer<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px;"></i>
		   </label>		   
		   <select class="mb-2 form-control " name="cash_customer" id="cash_customer" required >  			
		   </select> 
		</div>      
	   </div>       form-group row"	 -->

	   <div class="col-md-4">
		<div class="position-relative form-group">
		   <label  class="font-weight-bold mb-2" for="outlet" class=""> Direct Customer<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px;"></i>
		   </label>		   
		   <select class="mb-2 form-control " name="cash_customer" id="cash_customer_id" required >  			
		  
		</select> 
		</div>       <!--position-relative form-group-->
	   </div>



	   <div class="col-md-4"> 
		<div class="position-relative form-group myform">
		    
			<label class="font-weight-bold mb-2"  for="comment" >Remark
				<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i>
			</label>
		   
		   <input  maxlength="200" name="comment" id="comment"  type="text" class="form-control" value="{{$result->remark}}"  autocomplete="off" required> 
		   <input  maxlength="120" name="is_counter" id="is_counter"  type="hidden" class="form-control" value="1" autocomplete="off" required>
		   <input value="" id="warehouse_id" type="hidden" name="warehaouse_id" class="form-control" autocomplete="off"> 
		   <input value="" id="route_id1" type="hidden" name="route_id1" class="form-control" autocomplete="off"> 
		   <input  type="hidden" id="counter_sales_code" name="counter_sales_code" class="form-control" value="{{$result->counter_sales_code}}" autocomplete="off">
			<input  maxlength="120" name="session_vat" id="session_vat"  type="hidden" class="form-control" value="{{Session::get('company_vat')}}" autocomplete="off" required>
			 
	    </div>       <!--position-relative form-group-->
	   </div>      
	     
      </div>       <!--form-group row-->
	  
		<section> 
	   
	  
		
	<div class="panel panel-footer" >
       <table class="table table-bordered" id="myTable">
        <thead>
		 <tr>
		 <th style="min-width:300px; text-align: center;">Material</th>
		   <th style="min-width: 50px; text-align: center;">UOM</th>
		   <th style="min-width: 50px; text-align: center;">Avaiable Qty</th>
		   <th style="width:9%; text-align: center;">Qty</th>
			<th style="width:13%; text-align: center;">Unit Price</th>
			<th style="min-width: 100px; text-align: left;">Vat</th>
			<th style="min-width: 100px; text-align: left;">Net Amount</th>
			 
			 <th style="min-width: 120px; text-align: center;">Total</th>    
			<th > </th>
		 </tr>
		</thead>
				
		<tbody id="dynmic_row">
		@foreach($detail as $key=> $details)
		        @php
				  $altpacksize1=$details->base_qty/$details->quantity;
				@endphp

				<?php 
					// checking availble stock
					if(isset($material_wise_total[$details->material_code])) {
						$material_wise_total[$details->material_code] += $altpacksize1 ;
					   }  else {
						$material_wise_total[$details->material_code] = $altpacksize1 ;
					   }
						
					// checking availble stock
					$stock_check = DB::table('tbl_warehouse_stock') ->select('tbl_warehouse_stock.qty')->where('warehouse_id','=',$result->warehouse_id)->where('material_id','=',$details->material_code)
					->get()->first();
                    
					$avalblestock=0;
					 $style= '';
                      if(is_object($stock_check)){
						if($stock_check->qty >= $material_wise_total[$details->material_code]){
							$avalblestock=0;
							  $style= '';
						   }  else{
							$avalblestock=1;
							$style= $avalblestock? 'solid red':'1px solid #e9ecef';
						   }   

					  }
					else{
						$avalblestock=1;
						$style= $avalblestock? 'solid red':'1px solid #e9ecef';

					  }
 
			
				?>
				  
		 <tr id="row_{{$key}}">

		  	<td style="width: 20%;" id="mitem_{{$key}}" > 
			<select type="text" id="get_material_{{$key}}" name="material_name[]" class="form-control get_material" required="" >
			 @foreach($material as $material_name)
			  <option {{$details->material_code==$material_name->id ? 'selected' : ''}} value ="{{$material_name->id}}">{{$material_name->material_code}} - {{$material_name->material_name}}
			 </option>
			 @endforeach
			</select> 
			</td>

			  <?php 
	            $material_master2 = DB::select('SELECT t2.id, t2.uom_name,t2.unit_notation FROM tbl_material_master as t1 LEFT JOIN tbl_unit_of_measurement as t2 ON find_in_set(t2.id,t1.alt_uom) WHERE t1.`id`='.$details->material_code.'');
			  ?>

			<td id="uitem_{{$key}}" style="width: 10%;">
			 <select  id="uom_{{$key}}" name="uom[]" class="form-control get_uom"> 
			     @foreach($material_master2 as $uom_name)
				   <option {{$details->uom_id==$uom_name->id ? 'selected':''}} value="{{$uom_name->id}}">{{$uom_name->unit_notation}}
				   </option>  
				  @endforeach
			 </select> 
			</td>

			<td id="avtem_{{$key}}">
		      <label style="text-align:center;"  class=" font-weight-bold ml-2 " id="avuom_{{$key}}" for="comment">{{$stock_check->qty}}
			  </label>
            </td>	
			 
			<td id="qitem_{{$key}}"> 
			  <input  value="{{$details->quantity}}"  id="qty_{{$key}}" type="text" name="quantity[]" class="form-control quantity" autocomplete="off" required="" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)">
			  <input autocomplete="off" id="rowm_{{$key}}" type="hidden" name="rowm[]" value="{{$key}}" class="form-control rowm" required>
		      <input autocomplete="off" id="is_greatter_qty_{{$key}}" type="hidden" name="is_greatter_qty[]" value="{{$avalblestock? '1':'0'}}" class="form-control is_greatter_qty">
           </td>

			<td id="pitem_{{$key}}">
			   <label class="lprice font-weight-bold ml-4 " id="lprice_{{$key}}"for="comment">{{number_format($details->unite_price,2)}} </label> 
              <input  value="{{$details->unite_price}}" autocomplete="off"  id="price_{{$key}}" type="hidden" name="price[]" class="form-control price" required="" >
              <input autocomplete="off" value="{{$details->base_qty}}"  id="packing_size_{{$key}}" type="hidden" name="packing_size[]" class="form-control packing_size">
			  <input autocomplete="off" value="{{$altpacksize1}}"  id="begpacking_size_{{$key}}" type="hidden" name="begpacking_size[]" class="form-control begpacking_size">

			</td>
		 				
			<td id="vitem_{{$key}}" >
			 <label  class="lvat font-weight-bold ml-4" id="lvat_{{$key}}" for="comment"> {{number_format($details->vat,2)}}    </label>
			 <input value="{{$details->vat}}"  id="vat_{{$key}}" type="hidden" name="vat[]" class="form-control vat" required="" autocomplete="off"> 
			 <input autocomplete="off" value="{{$details->vat}}"  id="isvat_{{$key}}" type="hidden" name="isvat[]" class="form-control isvat" required=""> 
			</td>

			<td id="naitem_{{$key}}">
			  <label class="lnet_amount font-weight-bold ml-4 " id="lnet_amount_{{$key}}" for="comment">{{number_format($details->net_amount,2)}}</label>
			  <input readonly type="hidden" value="{{$details->net_amount}}" id="net_amount_{{$key}}" name="net_amount[]" class="form-control net_amount">
			</td>

			 
			<td id="titem_{{$key}}">
			 <label class="ltotal font-weight-bold ml-4 " id="ltotal_{{$key}}" for="comment"> {{number_format($details->total,2)}}</label>
			 <input value="{{$details->total}}"  id="total_{{$key}}" type="hidden" name="total[]" class="form-control total" autocomplete="off">
		
			 <input value="{{$details->gross_total}}" id="gross_{{$key}}" type="hidden" name="gross[]" class="form-control gross" autocomplete="off">
			</td>
 
			<td> 
			 <button type="button" class="btn btn-danger font-weight-bold "  onclick="deleteRow(this,{{$key}})"><i class="fa fa-trash"  aria-hidden="true" ></i></button>
			</td> 

		 </tr>
		   @php
			$j=$key;
		   @endphp
								
		  @endforeach		
			 <input value="{{$j}}" id="inc" type="hidden" name="" class="form-control">	
		 </tbody>
        </table>
			
			<td>
			 <button type="button" class="btn btn-primary font-weight-bold text-white addRow">
			 <i class="fa fa-plus  text-white " aria-hidden="true" ></i> ADD</button>
			</td>
	    </div>       <!--panel panel-footer-->
	 </section>
  
		<input value="{{number_format($result->total_gross,2)}}" id="gross_amount_totali" type="hidden" name="gross_amount_totali" class="form-control" autocomplete="off">
		<input value="{{number_format($result->net_total_amount,2)}}" id="net_amount_totali" type="hidden" name="net_amount_totali" class="form-control" autocomplete="off">
										
		<input value="" id="price_amount_totali" type="hidden" name="price_amount_totali" class="form-control" autocomplete="off">
								
		<input value="{{number_format($result->total_vat,2)}}" id="vat_amount_totali" type="hidden" name="vat_amount_totali" class="form-control" autocomplete="off">
									
	    <input value="{{number_format($result->total_invoice_value,2)}}" id="invoice_amount_totali" type="hidden" name="invoice_amount_totali" class="form-control" autocomplete="off"> 
         
<!--  End add row -->	
      
	<div class="full-width-box">  
       <table class="table  table-bordered float-right auto-width-table">
			@php
			$space=" ";
			@endphp
        <tr>
         <td class="bg-faded text-left"><strong>Gross Amount:{{$space}}({{$login_user->currency_notation}})</strong></td>
         <td id="" class="font-weight-bold text-right">   
           	<span  class="font-weight-bold ml-1" id="gross_amount_total">{{number_format($result->total_gross,2)}}</span>
         </td> 
        </tr>
        
		<tr>
         <td class="bg-faded text-left"><strong>VAT Amount:{{$space}}({{$login_user->currency_notation}})</strong></td>
         <td id="" class="bg-white font-weight-bold text-right">  
            <span class="font-weight-bold ml-1"  id="vat_amount_total">{{number_format($result->total_vat,2)}}</span>
         </td>
        </tr> 
		<tr>
         <td class="bg-faded text-left"><strong>Net Amount:{{$space}}({{$login_user->currency_notation}})</strong></td>
         <td id="" class="font-weight-bold text-right">   
           	<span  class="font-weight-bold ml-1" id="net_amount_total">{{number_format($result->net_total_amount,2)}}</span>
         </td> 
        </tr>
		 
        <tr>
            <td class="bg-faded text-left"><strong>Invoice Total: {{$space}}({{$login_user->currency_notation}})</strong></td>
			<td id="" class="bg-white font-weight-bold text-right">   
            	<span class="font-weight-bold ml-1" id="invoice_amount_total">{{number_format($result->total_invoice_value,2)}}</span>
            </td>
        </tr>   
       </table>
	</div>
  <center>
	  
	   <div class="col-md-5 ml-5"></div>
		@if(request()->route('id'))
		<button id="submit" name="btnsubmit" class="mt-3 btn btn-primary btn-lg">Save</button>
		
		@else
		<button id="submit" name="btnsubmit" class="mt-3 btn btn-primary btn-lg">Save</button>
		
		@endif
		<a href="{{route('company_counter_sales_list')}}" class="btn-secondary mt-3 btn btn-danger ml-2  btn-lg">Cancel</a>  
		
	 
	  </center>
     </form>
    </div>       <!--card-body-->
   </div>       <!--main-card mb-3 card-->
  </div>        <!--tab-pane tabs-animation fade show active-->
 </div>       <!--tab-content-->
</div>       <!--app-main__inner-->

@include('theme_layout/footer')


    
          
<script> 

function checkForm(form)
			{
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
  
			}

   var jq = $.noConflict();
	 
   jq(document).ready(function(){
 $('#invoice_date').val(new Date().toJSON().slice(0,10));
	   jq("#back").click(function(){  
		   window.history.back();
	   })
	   $('#cash_customer_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	    $('#distributor').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	    $('.get_material').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	    $('#warehouse').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		  @if(request()->route('id'))
 				var warehouse= jq('#warehouse').val();
				 var warehouse_hidden= jq('#warehouse').val(); 
  				get_distiributor_id_hidden(warehouse_hidden);
			  get_cash_customer(warehouse_hidden);
		  @endif
		   
			  $("#warehouse").change(function(){
				 
				 var warehouse= jq('#warehouse').val();
				 var warehouse_hidden= jq('#warehouse').val(); 
				// jq('#dynmic_row').empty(); 
				// $(".addRow").removeAttr('disabled');
			    $("#gross_amount_total").html("0.00");
				 $("#vat_amount_total").html("0.00");
				 //$("#discount_amount_total").html("0.00");
				  $("#net_amount_total").html("0.00");
				 $("#invoice_amount_total").html("0.00");
				  i = 0;
				// $(".addRow").click(); 
				   inc1 =  jq('#inc').val();
                 i = inc1;
				 var warehouse= jq('#warehouse').val();
				 
			  get_distiributor_id_hidden(warehouse_hidden);
			  get_cash_customer(warehouse_hidden);
			});

			
function get_distiributor_id_hidden(warehouse_hidden) {
		
		jq.ajax({
			 url: "{{ URL('get_distiributor_id_hidden/') }}" +"/" + warehouse_hidden,
			 type:"GET",
			 
		 success:function(respons) {
		 
		   if(respons){
			   var res=respons.split("-");
			   jq('#distiributor_id_hidden').val(res[0]); 
		   }
		 }
	  });
	}


		   $("#cash_customer_id").change(function(){
				 
				 var cash_customer= jq('#cash_customer_id').val();
				 get_getcustor_region_category(cash_customer)
			  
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
							jq('#payment_term').val(res[2]);
							jq('#credit_limit').val(res[4]);
							jq('#credit_balance').val(res[5]);
							jq('#credit_extra_per').val(res[6]);
					
						}
		         }
	       });
	      }
		 
	  function get_outlet_warehouse(distibutor){
	    jq.ajax({
         url: "{{ URL('get_counter_sells_outlet_warehouse_list/') }}" +"/" +distibutor,
         type:"GET",
         success:function(respons){
			 
            jq('#warehouse').html(respons);
		  
			$('#warehouse').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
			$('#warehouse')[0].sumo.reload();
          
         }
        });
       }

	    function get_cash_customer(warehouse_hidden){
	    jq.ajax({
         url: "{{ URL('get_counter_sells_cash_customer_list/') }}" +"/" +warehouse_hidden,
         type:"GET",
         success:function(respons){
			 
            jq('#cash_customer_id').html(respons); 
			$('#cash_customer_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
			 $('#cash_customer_id')[0].sumo.reload();
          
         }
        });
       }


	   
	 
  
 });
	
<!--row calculation-->
	jq('tbody').delegate('.quantity,.price','keyup',function(){
		$('.loadering').show();
		var gst=18;
		var per=100;
        var tr=jq(this).parent().parent();
        var quantity=tr.find('.quantity').val();
		var begpacking_size1=tr.find('.begpacking_size').val();
		var dmaterial_id=tr.find('.get_material').val();
        var material_id=tr.find('.get_material').val();
		var uom_id=tr.find('.get_uom').val();
		var value=tr.find('.rowm').val();
		
		if(quantity=='')
		 {
			 
			 reset_value();
			function reset_value()
			 {
		        tr.find('.total').val('');
				tr.find('.gross').val('');
				tr.find('.vat').val('');
				tr.find('.net_amount').val('');
				tr.find('.ltotal').text('');
				tr.find('.lvat').text('');
				tr.find('.lnet_amount').text('');
				tr.find('.packing_size').text(begpacking_size1);
			 }
	     }
		else
		 {
			
            var price=tr.find('.price').val();
            var lprice=tr.find('.lprice').val();
			
			const options = { 
			     minimumFractionDigits: 2,
			     maximumFractionDigits: 2 
			  };
         
		    const formatted = Number(price).toLocaleString('en', options);
 	        tr.find('.lprice').text(formatted);
		    var isvat=tr.find('.isvat').val();
           
			if(isvat==1)
			{
				gst= jq('#session_vat').val();
			}

		   var actual_alt_packing_size=(quantity*begpacking_size1);
		   
	       <!--calculate vat for setting in input-->
 
			var vat= (price * gst / per) *quantity;
			var total= (quantity * price);
			var gross = (quantity * price);
		
			<!--for input hidden-->

			tr.find('.total').val(total);
			tr.find('.gross').val(total);
			tr.find('.vat').val(vat);
			tr.find('.packing_size').val(actual_alt_packing_size); 
			
		    var gross_value1 = gross.toLocaleString(
			    undefined, 
			    { minimumFractionDigits: 2 }
			  );

			var vat_value1 = vat.toLocaleString(
			     undefined, 
			    { minimumFractionDigits: 2 }
			  );

			var total_value1 = total.toLocaleString(
			    undefined, 
			    { minimumFractionDigits: 2 }
			  );
		
		    <!--for lebel -->

			tr.find('.ltotal').text(total_value1);
			tr.find('.lvat').text(vat_value1);
			
			<!--getting stored vat-->
			var get_vat    = tr.find('.vat').val();
			var net_amount = (total-get_vat);
			tr.find('.net_amount').val(net_amount);

			<!--for lebel -->
			var net_amount_value1 = net_amount.toLocaleString(
			  undefined, 
			  { minimumFractionDigits: 2 }
			);

			tr.find('.lnet_amount').text(net_amount_value1); 

		}

	        calculate(); 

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
						 
				var index=indexOfAll(item_array , dmaterial_id);	
				const iterator = index.values();				
				var i=0;
				 for (const letter of iterator)
				  {
					 baseqty=baseqty+parseInt(packing_size_array[letter]);
				  }
		         var warehouse1_id =  jq('#warehouse').val();	

				 check_availbl_qty(warehouse1_id,uom_id,material_id,value,baseqty);
				//   stock check end
        });
	
<!-- reset value-->
<!--total calculation-->

   function calculate()
    {
	  var ftotal=0;
	  var fnet_total=0;
	  var fvat=0;
	  var fgross=0;
	  var fprice=0;

<!-- total calculation-->

	setTimeout(function(){
				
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
			    { minimumFractionDigits: 2 }
			  );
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
				  { minimumFractionDigits: 2 }
				   );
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
		       $('.loadering').hide();
            }, 200);    

		setTimeout(function(){	
			
			$('.loadering').hide();	
			var cust_limit      = jq('#credit_limit').val();
			var cust_balance    = jq('#credit_balance').val();
			var payment_term    = jq('#payment_term').val();
            var tolerance_pr    = jq('#credit_extra_per').val();
            var fin_total       = jq('#invoice_amount_totali').val();
			var tolerance_value = (parseFloat(cust_limit)*parseFloat(tolerance_pr))/100;
			var final_balance   = parseFloat(cust_balance)+parseFloat(fin_total);
			var due_amount      = parseFloat(cust_limit)-parseFloat(cust_balance);
			
			if(payment_term!='3')
			 {

				if(parseFloat(final_balance) > (parseFloat(cust_limit)+parseFloat(tolerance_value)))
				 {
					
					Swal.fire({
						icon: 'error',
						title: 'Customer Cannot Place an Order for More than  his due amount  He has only '+due_amount+' amount limit left',
						})
		       	 }
				else
				 {

						$(".addRow").prop("disabled", false);
						$(".get_material").prop("disabled", false);
						$("#submit").prop("disabled", false);
				 }
			 }
			else
			 {
				$("#submit").prop("disabled", false);
			 }
			
		}, 1000);

    } 
<!--end calculation	-->	
<!--add row	-->	
    var inc1='';
    inc1 =  jq('#inc').val();
	var i=inc1;
	var brand_id = jq('#brand_id').val();
    jq('.addRow').on('click',function(){
		i++;
        addRow(i);
    });
	
<!--getting material of first row-->		
	$('#get_material_'+inc1+'').change(function(){

	         var material_id1 =  jq('#get_material_'+inc1+'').val();
	         var row=0;
	         reset_value1(inc1);
			 calculate(); 
	         get_material_details(material_id1,inc1);
	         is_vat(material_id1,inc1);
	   
	       setTimeout(function(){

			   var uom_id =  jq('#uom_'+inc1+'').val();     
			   get_material_price(uom_id,material_id1,inc1);
			   get_material_alt_packing_size(uom_id,material_id1,inc1);
			   var warehouse1_id =  jq('#warehouse').val();	
			   get_available_stock_material_salesman(warehouse1_id,material_id1,inc1)
	   
			}, 1000);

     });
  <!--getting material of first row-->
		 
	 jq('#uom_'+inc1+'').change(function(){

		   var row=0;
		   var uom_id =  jq('#uom_'+inc1+'').val();
		   var material_id =  jq('#get_material_'+inc1+'').val();
		  
			 reset_value1(inc1);
			 calculate(); 
		     get_material_price(uom_id,material_id,inc1);
		     get_material_alt_packing_size(uom_id,material_id,inc1);
		     $('.loadering').hide();
		   
		 });
	
    function addRow(value)
    {
        var tr='<tr id="row_'+value+'">'+
        '<td style="width: 15%;" id="mitem_'+value+'"><select type="text" id="get_material_'+value+'"  name="material_name[]" class="form-control get_material" required=""></td>'+
		
        '<td id="uitem_'+value+'" style="width: 10%;"><select type="text" id="uom_'+value+'" name="uom[]" class="form-control get_uom"><option value=""></option></select> </td>'+

		'<td id="avtem_'+value+'"><label  style="text-align:center;"  class=" font-weight-bold ml-2 " id="avuom_'+value+'" for="comment"></label></td>'+
		
		'<td id="qitem_'+value+'"><input autocomplete="off" type="text" value="" id="qty_'+value+'" name="quantity[]" class="form-control quantity" required="" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)"><input autocomplete="off" id="rowm_'+value+'" type="hidden" name="rowm[]" value="'+value+'" class="form-control rowm" required=""> <input autocomplete="off" id="is_greatter_qty_'+value+'" type="hidden" name="is_greatter_qty[]" value="0" class="form-control is_greatter_qty"></td>'+
		
        '<td id="pitem_'+value+'"><label class="lprice font-weight-bold ml-4 " id="lprice_'+value+'"for="comment"> </label><input  type="hidden" value="" id="price_'+value+'" name="price[]" class="form-control price" required="" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)"> <input autocomplete="off" readonly type="hidden" value="" id="packing_size_'+value+'" name="packing_size[]" class="form-control packing_size"> <input autocomplete="off" readonly type="hidden" value="" id="begpacking_size_'+value+'" name="begpacking_size[]" class="form-control begpacking_size"> </td>'+
		 
		'<td id="vitem_'+value+'"><label   class="lvat font-weight-bold ml-4" id="lvat_'+value+'" for="comment">     </label><input readonly type="hidden" value="" id="vat_'+value+'" name="vat[]" class="form-control vat" required=""> <input autocomplete="off" readonly type="hidden" value="0" id="isvat_'+value+'" name="isvat[]" class="form-control isvat" required=""></td>'+
		
        '<td id="naitem_'+value+'"><label class="lnet_amount font-weight-bold ml-4" id="lnet_amount_'+value+'" for="comment"></label><input readonly type="hidden" value="" id="net_amount_'+value+'" name="net_amount[]" class="form-control net_amount"></td>'+ 
		 
        ' <td id="titem_'+value+'"><label   class="ltotal font-weight-bold ml-4 " id="ltotal_'+value+'" for="comment">     </label><input readonly type="hidden" value="" id="total_'+value+'" name="total[]" class="form-control total"><input value="" id="gross_'+value+'" type="hidden" name="gross[]" class="form-control gross"></td>'+
		
        ' <td><button type="button" class="btn btn-danger font-weight-bold "  onclick="deleteRow(this,'+value+')"><i class="fa fa-trash" aria-hidden="true" ></i></button></td>'+

        '</tr>';
        jq('#dynmic_row').append(tr); 
		
		<!--getting material name-->
		var warehouse1_id =  jq('#warehouse').val();
		  get_material(value); 
			
		<!--getting material uom-->	
		     $('#get_material_'+value+'').change(function(){
		       var material_id =  jq('#get_material_'+value+'').val();
			   reset_value1(value);
			   calculate();
			   
			   get_material_details(material_id,value);
			   is_vat(material_id,value);
			   
			    setTimeout(function(){
                   var uom_id =  jq('#uom_'+value+'').val();  
                 				   
				   get_material_price(uom_id,material_id,value);
				   get_material_alt_packing_size(uom_id,material_id,value);
			       var warehouse1_id =  jq('#warehouse').val();	

		          get_available_stock_material_salesman(warehouse1_id,material_id,value)
           
                }, 1000);
             });
			 
			 <!--getting material price-->	
			 jq('#uom_'+value+'').change(function(){
		       var uom_id =  jq('#uom_'+value+'').val();
			   var material_id =  jq('#get_material_'+value+'').val();
			     reset_value1(value);
				 calculate(); 
			   
			   get_material_price(uom_id,material_id,value);
			   get_material_alt_packing_size(uom_id,material_id,value);
			   
             });
		
    };	
<!--end add row	-->
  <!--get_material_uom-->
	function get_material_details(material_id1,row){
		
		 jq.ajax({
		      url: "{{ URL('counter_sales_material_detailsUom2/') }}"+"/" +material_id1+'/'+row,
              type:"GET",
              
          success:function(respons)
          {
            if(respons)
			{
				jq('#uom_'+row+'').html(respons);
			}
         
          } 
       });
     }
	 
	  function is_vat(material_id1,row){
				 
		 jq.ajax({
		      url: "{{ URL('get_material_outlet_vat/') }}"+"/" +material_id1,
              type:"GET",
              
          success:function(respons)
          {
				 document.getElementById('isvat_'+row+'').value =respons;
          }
       });
     }
	    <!--get_material_price-->
	 function get_material_price(uom_id1,material_id1,row){
			
		 jq.ajax({
		      url: "{{ URL('get_material_price_outlets/') }}"+"/" +uom_id1+'/'+material_id1,       
              type:"GET",
              
          success:function(respons)
          {
            if(respons)
			{
				
				 document.getElementById('price_'+row+'').value =respons;
				 document.getElementById('lprice_'+row+'').innerHTML  =new Intl.NumberFormat('en-IN', { minimumFractionDigits: 2 }).format(respons);
				    
			}
         
          }
       });
     }
	 
	 function get_material_alt_packing_size(uom_id1,material_id1,row){
			 
		 jq.ajax({
		      url: "{{ URL('get_counter_material_alt_packing_s/') }}"+"/" +uom_id1+'/'+material_id1,       
              type:"GET",
              
          success:function(respons)
          {
            if(respons)
			{
				
				 document.getElementById('packing_size_'+row+'').value =respons;
				 document.getElementById('begpacking_size_'+row+'').value =respons;
				 var	result=respons.split("-");
				document.getElementById('begpacking_size_'+row+'').value =result[0];
				
			}
         
          }
       });
     }
	
	<!--get_material_name-->
	function get_material(value){
				 
		 jq.ajax({
		      url: "{{ URL('get_material_counter/') }}",
              type:"GET",
              
          success:function(respons)
          {
            if(respons)
			{
				jq('#get_material_'+value+'').html(respons);
				$('#get_material_'+value+'').SumoSelect({ selectAll:true,search: true,   triggerChangeCombined : true});
	            $('#get_material_'+value+'')[0].sumo.reload();   
			}
          }
       });
     }
	 
	 function check_availbl_qty(warehouse1_id,uom_id1,material_id1,row,quantity){
			
			jq.ajax({
			url: "{{ URL('check_availbl_qty/') }}"+"/" +warehouse1_id+'/'+uom_id1+'/'+material_id1,       
			type:"GET",
			
		success:function(respons){
			if(respons)  
			{
				 
				if(parseInt(quantity)>parseInt(respons)){
					jq('#is_greatter_qty_'+row+'').val(1);
					 
					document.getElementById('row_'+row+'').style.border = "solid red";
				}
				else
				{
					 
					document.getElementById('row_'+row+'').style.border = "1px solid #e9ecef";
					 
					jq('#is_greatter_qty_'+row+'').val(0);
				}	
			}
			}
		});
	}

	 <!-- reseting Value-->
    	 function reset_value1(row){
		        document.getElementById('price_'+row+'').value ='';
				document.getElementById('lprice_'+row+'').innerHTML='';
                document.getElementById('vat_'+row+'').value ='';
		        document.getElementById('total_'+row+'').value ='';
		        document.getElementById('net_amount_'+row+'').value ='';
		        document.getElementById('qty_'+row+'').value ='';
		       // document.getElementById('discount_'+row+'').value ='';
		        document.getElementById('gross_'+row+'').value ='';
		        <!--for lebel-->
				
		      //  document.getElementById('ldiscount_'+row+'').innerHTML=''
		        document.getElementById('ltotal_'+row+'').innerHTML='';
			 	document.getElementById('lnet_amount_'+row+'').innerHTML='';
		        document.getElementById('lvat_'+row+'').innerHTML='';
		     }
	 
<!-- Deleting row-->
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


            calculate();
			
			setTimeout(function(){	 			 
					  $('.loadering').hide();
				 }, 700);

				 var quantity=$('#qty_'+row+'').val();
					var uom_id=0;

					var discount_flag=0;
					var dtotal=0;
					/* This section for discount */
				   var dmaterial_id=$('#get_material_'+row+'').val();
					var value=$('#rowm_'+row+'').val();
			
					var i = r.parentNode.parentNode.rowIndex;
					document.getElementById("myTable").deleteRow(i);

					calculate();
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
					  
					const iterator = index.values();				
								var i=0;
								for (const letter of iterator) {
										baseqty=baseqty+parseInt(packing_size_array[letter]);
									}
				
				 var warehouse1_id =  jq('#warehouse').val();	
				               	
				 check_availbl_qty(warehouse1_id,uom_id,dmaterial_id,row,baseqty);
							 
						/* STOCK CHECK END */
         	}
		calculate();

}
 
	function get_available_stock_material_salesman(warehouse1_id,material_id,value){
			jq.ajax({
			url: "{{ URL('get_available_stock_material_salesman/') }}"+"/"+warehouse1_id+"/"+material_id,
			type:"GET",
			success:function(respons){
				 
				jq('#avuom_'+value+'').html(respons);
	 		   
			}
			});
		}

</script>	
 