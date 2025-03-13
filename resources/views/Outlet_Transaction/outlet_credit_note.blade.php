@include('theme_layout/header')
@include('theme_layout/nav')

<div class="app-main__outer">
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	 
	 <div>  
			{{ request()->route('id') ? 'Edit ' : 'Add ' }} 
			Outlet Credit Note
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
	<form id="material_form" class="" onsubmit="return checkForm(this);" action="{{ route('outlet_credit_note_store') }}" method="post">  
	{{ csrf_field() }} 
	<div class="form-group row">
	@if(request()->route('order_no')) 

		<div class="col-md-4 "> 
			<div class="position-relative form-group">
				<label class="font-weight-bold ml-2" for="route" class="">Outlet Credit Note No. <i class="fa fa-asterisk" style="color:red; font-size: 8px;    font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
					<input maxlength="20" name="outlet_credit_note" id="outlet_credit_note" value="{{$last_code}}"  type="text" class="form-control" readonly> 
				
			</div>       <!--position-relative form-group-->
		</div>

		<div class="col-md-4 "> 
			<div class="position-relative form-group">
				<label class="font-weight-bold ml-2" for="route" class="">Warehouse<i class="fa fa-asterisk" style="color:red; font-size: 8px;    font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
				<select class="mb-2 form-control country1" name="warehouse_id" id="warehouse_id" required >  
					@foreach($warehouse as $warehouse_data)
					<option <?php if($warehouse_data->id == $ware) { echo 'selected'; } ?> value="{{$warehouse_data->id}}"> {{$warehouse_data->warehouse_code}} - {{$warehouse_data->warehouse_name}}  </option>
					@endforeach   
				</select>
			</div>       <!--position-relative form-group-->
		</div>

		@else

		<div class="col-md-4 "> 
			<div class="position-relative form-group">
				<label class="font-weight-bold ml-2" for="route" class="">Outlet Credit Note No. <i class="fa fa-asterisk" style="color:red; font-size: 8px;    font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
					<input maxlength="20" name="outlet_credit_note" id="outlet_credit_note" value="{{$last_code}}"  type="text" class="form-control" readonly> 
				
			</div>       <!--position-relative form-group-->
		</div>

		<div class="col-md-4 "> 
			<div class="position-relative form-group">
				<label class="font-weight-bold ml-2" for="route" class="">Warehouse<i class="fa fa-asterisk" style="color:red; font-size: 8px;    font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
				<select class="mb-2 form-control country1" name="warehouse_id" id="warehouse_id" required > 
					<option value=""> </option>
						@foreach($warehouse as $warehouse_data)
					<option value="{{$warehouse_data->id}}">{{$warehouse_data->warehouse_code}} - {{$warehouse_data->warehouse_name}} </option>
					@endforeach 
				
				</select>
			</div>       <!--position-relative form-group-->
		</div>
		@endif

	    <div class="col-md-4">
		<div class="position-relative form-group">
		   <label  class="font-weight-bold mb-2" for="order_number" class=""> Return Order No.<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i> </label>
		  <select class="mb-2 form-control order_number" name="order_number" id="order_number" required >  
			
           @if(request()->route('order_no'))
		  
		       @foreach($order_number as $number)
			    <option <?php if($number->id == $ord_no) { echo 'selected'; } ?> value="{{$number->id}}"> {{$number->outlet_return_sales_no}} </option>
                @endforeach  
           @endif
		  </select> 
		</div>       <!--position-relative form-group-->
	    </div>       <!--form-group row"-->

        @if(request()->route('order_no'))
		 
		<input maxlength="20" name="get_order_no" id="get_order_no" value="{{$ord_no}}"  type="hidden" class="form-control"> 
        @endif
      </div>       <!--form-group row-->
    @if(request()->route('order_no'))
    
    <div class="mb-5" > 
		    <h5>
			 <p class="font-weight-bold float-right"><bold>Outlet Return Sales Number:  #{{$get_data->outlet_return_sales_no}}</bold></p>
			</h5>
         </div>  
			 <div class="panel panel-footer"  style="overflow-x: auto; width: 100%;">							   
		  <table class="table   table-hover  table-bordered">
		   <thead>
			<tr>
			 <th style="min-width:120px; text-align: center;">Material Code</th>
			 <th style="min-width:240px; text-align: center;">Material Name</th> 
			 <th style="min-width:120px; text-align: center;">UOM</th>
			 <th style="min-width:110px; text-align: center;">Qty</th>
			 <th style="min-width:120px; text-align: center;">Unit Price</th>
			 <th style="min-width:130px; text-align: center;">Return Type</th>
			 <th style="min-width:150px; text-align: center;">Return Reason</th>
			 <th style="min-width:150px; text-align: center;">Total</th>									
			</tr> 
			
		  <tbody id="dynmic_row">
	       @foreach($get_data_details as $details)
		   
		   <tr id="row_0">
		   
			<td id="mitem_0" > 
			 <label type="text" id="get_material_0" name="material_name[]"class="  font-weight-bold ml-2 "  >{{$details->material_code}}
			 </label> 
			</td>

			<td id="mitem_0" > 
			 <label type="text" id="get_material_0" name="material_name[]"class="  font-weight-bold ml-2 "  >{{$details->material_name}} 
			 </label> 
			</td>
			<td id="uitem_0" >
			 <label  id="uom_0" name="uom[]" class=" font-weight-bold ml-2 " >{{$details->unit_notation}}</label> 
			</td> 
			<td id="qitem_0">
			 <label  value=""  id="qty_0" type="text" name="quantity[]" class=" font-weight-bold ml-2 " >{{$details->quantity}}</label>
			</td> 
			<td id="pitem_0">
			 <label style="text-align: center;" value="" readonly id="price_0" type="text" name="price[]" class=" font-weight-bold ml-2 ">{{number_format($details->unite_price,2)}}</label>
			</td>
			<td id="rtitem_0">
			
  			 <label  type="text" id="return_type" name="return_type[]" class="  font-weight-bold ml-2 "> 
			  @if($details->return_type==1)									  
			   Good Return
			   @else
			   Bad Return
			  @endif
			 </label>
			 
			</td>  
									
			<td id="ritem_0" > 
			 <label readonly id="resion" name="resion" class="lresion font-weight-bold ml-2 " ="">
			 {{$details->reason_name}} 
			 </label>
			</td> 
			<td id="titem_0">
			 <label style="text-align: center;" value="" readonly id="total_0" type="text" name="total[]" class="  font-weight-bold ml-2 ">{{number_format($details->total,2)}}</label>
			 
			</td>
		   </tr>
			@endforeach 
		  </tbody> 
		  </thead>
		 </table>
		 </div>

        <div class="full-width-box">
            <table class="table  table-bordered float-right auto-width-table">
		    @php
			$space=" ";
			@endphp
	
            <tr>
                <td  class="bg-faded">
                <strong class="float-left">Gross Amount:{{$space}}({{$get_data->currency_notation}})</strong>
                </td>
                <td id="gross_amount_total"><span class="bg-white font-weight-bold ml-1 float-right">  {{number_format($get_data->total_gross,2)}}</span></td>
            </tr> 
            <tr>
                <td class="bg-faded">
                <strong class="float-left">Return Total:{{$space}}({{$get_data->currency_notation}})</strong>
                </td>
                <td id="invoice_amount_total"><span class="bg-white font-weight-bold ml-1 float-right">  {{number_format($get_data->total_invoice_value,2)}}</span></td>
            </tr> 
		    </table> 
		</div>
	   
    @endif

					
	  <div class="full-width-box text-center">
		@if(request()->route('id'))
		@else
		<button id="submit" name="btnsubmit" class="mt-3 btn btn-primary btn-lg">Save</button>
		@endif
		<a href="{{route('outlet_credit_note_list')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Cancel</a>  
							
	  </div>
	 
     </form>
    </div>       <!--card-body-->
   </div>       <!--main-card mb-3 card-->
  </div>        <!--tab-pane tabs-animation fade show active-->
 </div>       <!--tab-content-->
</div>       <!--app-main__inner-->

@include('theme_layout/footer')
   <script> 

        var jq = $.noConflict();
		function checkForm(form)
		{ 
            form.btnsubmit.disabled = true;
            return true;
		}


    jq(document).ready(function(){

	   jq("#back").click(function(){
		   window.history.back();
	   })

	    $('#get_material_0').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});   
	    $('#warehouse_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true}); 
	
		$("#warehouse_id").change(function(){
                var warehouse_id =  jq('#warehouse_id').val();
			    get_order_number(0,warehouse_id);
	      
        });
 
        function get_order_number(get_ord, warehouse_id) 
        {
		   jq.ajax({
		        url: "{{ URL('outlet_credit_note_order_no') }}" +"/" + get_ord +"/" + warehouse_id,
                type:"GET",
                success:function(respons)
                {
			    if(respons)
			    {
				jq('#order_number').html(respons);  
                $('#order_number').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	            $('#order_number')[0].sumo.reload();			  
			    }
         
                }
        });
        }  
 
        $("#order_number").change(function(){
	          var distibutor = jq('#distributor').val();
	          var order_number = jq('#order_number').val();
			 
          location.replace("{{ URL('outlet_credit_note_details') }}"+"/"+distibutor+ "/" +order_number);   

	    });

      });
 
</script>