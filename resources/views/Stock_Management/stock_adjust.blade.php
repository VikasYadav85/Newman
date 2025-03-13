@include('theme_layout/header')
@include('theme_layout/nav')
	
<div class="app-main__outer">
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
    <div class="page-title-heading">
     
              
     <div>Add Stock Adjust</div>
            
    </div>  <!-- end page title heading -->
                            
	<div class="page-title-actions">
     <div class="d-inline-block dropdown">
		<a id="back" class="mt-3 btn btn-primary btn-lg text-white">
		 <i class="fa fa-arrow-left fa-w-20 text-white"></i>
		  Back
		</a>
     </div>
    </div>  <!-- end page title action -->
   </div> <!-- end page title wrapper -->
  </div> <!-- end app page title -->            
					 
  <div class="tab-content">
   <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
	<div class="main-card mb-3 card">
	 <div class="card-body">
	  <h5 class="card-title"></h5>
		<form id="material_form" onsubmit="return checkForm(this);" action="{{ route('stock_adjust_store') }}" method="post">
		  {{ csrf_field() }}
	            
	    <div class="form-group row">
	   
	 <!-- FOR DISTRIBUTOR PORTAL -->	
 
           <input  maxlength="120" name="session_vat" id="session_vat"  type="hidden" class="form-control" value="{{Session::get('company_vat')}}" autocomplete="off" required> 
			
		     <input  maxlength="120"  name="order_typehidden" id="order_typehidden"  type="hidden" class="form-control" value="1" autocomplete="off" required>
			
		    <input  type="hidden" id="stock_adjustment_number" name=" stock_adjustment_number" autocomplete="off" class="form-control" value="{{$last_codes}}">
	   
	     
		<input  maxlength="120" name="session_vat" id="session_vat"  type="hidden" class="form-control" value="{{Session::get('company_vat')}}" autocomplete="off" required>
		
		
		    
		 <div class="col-md-4">			      
	      <div class="position-relative form-group">
			<label class="font-weight-bold mb-2" for="customer_type" class="">PI Count No<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i> </label>
		     <select class="mb-2 form-control" name="pi_count_no_id" id="pi_count_no_id" required> 
			   <option> </option>
		        @if(request()->route('id'))
		          @foreach($order_name as $supplier )
			        <option {{request()->route('id')==$supplier->id ? 'selected':''}} value="{{$supplier->id}}">{{$supplier->pi_count_no}} - {{$supplier->pi_count_date}} </option>
		          @endforeach 
		        @else	
			      @foreach($order_name as $supplier )
			       <option value="{{$supplier->id}}">{{$supplier->pi_count_no}} - {{$supplier->pi_count_date}}  </option>
			      @endforeach
		        @endif 
			 </select>
		  </div>    <!--position-relative form-group-->
		 </div>
		
		 @if(request()->route('id')) 
		 <div class="col-md-4">
             <div class="position-relative form-group">
               <label class="font-weight-bold ml-2" for="warehouse_code" class="">Stock Adjust Number<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
                 <input  maxlength="10" name="warehouse_code" id="warehouse_code" type="text" autocomplete="off" class="form-control" value="{{$last_codes}}" readonly required>
			 </div>
          </div>  

		  <div class="col-md-4">
             <div class="position-relative form-group">
               <label class="font-weight-bold ml-2" for="warehouse_code" class="">Stock Adjust Date<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
                 <input  maxlength="10" name="stock_adjust_date" id="stock_adjust_date" type="date" autocomplete="off" class="form-control" value="" min="<?php echo date("Y-m-d"); ?>"  required>
			 </div>
          </div> 
 
		  <div class="col-md-4">			      
	      <div class="position-relative form-group">
			  <label class="font-weight-bold mb-2" for="customer_type" class="">Warehouse </label>
			<input readonly type="text" name="" class="form-control"
	            value="{{$get_order_number->warehouse_code}} - {{$get_order_number->warehouse_name}}">
			<input readonly type="hidden" name="warehouse_id" class="form-control"
	            value="{{$get_order_number->id}}">
				<input readonly type="hidden" name="distibutor" class="form-control"
	            value="{{$get_order_number->id}}">
				<input readonly type="hidden" name="pi_count_date" class="form-control"
	            value="{{$get_order_number->id}}">
		</div>    <!--position-relative form-group-->
		 </div>
		<div class="col-md-4">
			<div class="position-relative form-group">
			   <label  class="font-weight-bold" for="customer_type" class="">Opration Type</label>
			   <select class="mb-2 form-control ura_opration_type" name="ura_opration_type" id="ura_opration_type" readonly>
					<option value="101" {{ $get_order_number->ura_opration_type == '101' ? 'selected' : '' }}   >Increase inventory</option>			
					<option value="102" {{ $get_order_number->ura_opration_type == '102' ? 'selected' : '' }}   >Inventory reduction</option>			
				
				</select> 
			</div>    <!--position-relative form-group-->
		</div>	
		
		<div class="col-md-4 ura_stock_type">
			<div class="position-relative form-group">
			   <label  class="font-weight-bold" for="customer_type" class="">Stock Type</label>
			   <select class="mb-2 form-control ura_stock_type" name="ura_stock_type" readonly>
					<option {{ $get_order_number->ura_stock_type == '101' ? 'selected' : '' }}  value="101">Local Purchase </option>			
					<option  {{ $get_order_number->ura_stock_type =='102' ? 'selected' : '' }} value="102" >Opening Stock</option>	
				</select> 
			</div>    <!--position-relative form-group-->
		</div>			
		
		 
		@php
		$ura_argest_type = explode(",",$get_order_number->ura_adjust_type);	
		@endphp
	    
		<div class="col-md-4 ura_argest_type">
			<div class="SumoSelect  position-relative form-group">		
				<label  class="font-weight-bold" for="customer_type" class="">Adjustment Type</label>		
			   <select class="mb-2  SumoUnder" name="ura_argest_type[]" id="ura_argest_type" multiple readonly>	
			        <option value="101"  {{ in_array(101 ,$ura_argest_type) ? 'selected' : '' }} >Expired Goods</option>			
					<option value="102"  {{ in_array(102 ,$ura_argest_type) ? 'selected' : '' }} >Damaged Goods</option>			
					<option  value="103" {{ in_array(103 ,$ura_argest_type) ? 'selected' : '' }} >Personal Uses</option>				
					<option id="ura_argest_remark" value="104" {{ in_array(104 ,$ura_argest_type) ? 'selected' : '' }}>Raw Material(s)</option>			
					<option value="105" {{in_array(105 ,$ura_argest_type) ? 'selected' : '' }}>Others. (Please specify)</option>
				</select> 
			</div>    <!--position-relative form-group-->
		</div>
		
		<div class="col-md-4 ura_remark"> 
			<div class="position-relative form-group">
			   <label class="font-weight-bold ml-2"  for="ura_remark" class="">EFRIS Remark</label>			
			   <input readonly autocomplete="off" maxlength="200" value="{{ $get_order_number->ura_remark }} " name="ura_remark" id="ura_remark"  type="text" class="form-control" value="" >
			</div>    <!--position-relative form-group-->
		</div>



		 <div class="col-md-4">			      
	      <div class="position-relative form-group">
			  <label class="font-weight-bold mb-2" for="customer_type" class=""> Created By </label>
			<input readonly type="text" name="" class="form-control"
	            value="{{$get_order_number->first_name}}">
			<input readonly type="hidden" name="entered_by" class="form-control"
	            value="{{$get_order_number->entered_by}}">
		</div>    <!--position-relative form-group-->
		 </div>
		  
		  <div class="col-md-4">			      
	      <div class="position-relative form-group">
			  <label class="font-weight-bold mb-2" for="customer_type" class=""> Remark </label>
			<input readonly type="text" name="" class="form-control"
	            value="{{$get_order_number->remark}}">
			<input readonly type="hidden" name="remark" class="form-control"
	            value="{{$get_order_number->id}}">
		</div>    <!--position-relative form-group-->
		 </div>
		@endif
		
		
        </div>   <!-- form-group row -->
		 
		@php
		$j='';
		@endphp
			     
		@if(request()->route('id'))
			     
		 
                       
        <div id="distributor_table" class="panel panel-footer"  style="overflow-x: auto; width: 100%;">
         <table class="table table-bordered" id="myTable">
		  <thead>
           <tr>
		   <th style="width:15%; text-align: center;">Material Code</th>
		  <th style="width:40%; text-align: center;">Material Name</th>
		  <th style="width:15%; text-align: center;">Available Unit</th>
    	  <th style="width:15%; text-align: center;">Available Qty</th>
		  <th style="width:15%; text-align: center;">Onhand Qty</th>
		   <th style="width:15%; text-align: center;">Variance in Qty</th>
		    
		  </tr>
		  </thead>
		  					
		  <tbody id="dynmic_row">
					
			@foreach($get_data_details as $key=> $details)
						
			<tr id="row_{{$key}}">
			<td style="width: 15%; text-align:left;" id="mitem_0" >
				<label  style="text-align:left;" class="lprice font-weight-bold ml-2"  for="comment"> {{$details->mate_code}}
				</label>
			   
			   
			</td>	   
			<td style="width: 15%; text-align:left;" id="mitem_0" >
				<label  style="text-align:left;" class="lprice font-weight-bold ml-2"  for="comment">  {{$details->material_name}}
				</label>
			   
			   <input type="hidden" id="get_material_{{$key}}" name="material_name[]" value ="{{$details->material_id}}">
			</td>
							
			<td id="uitem_{{$key}} " style="width: 10%; text-align:left;">
			     <label  style="text-align:left;" class="lprice font-weight-bold ml-2"  for="comment">{{$details->unit_notation }} 
				 </label>
			     <input type="hidden" name="uom_id[]" class="form-control"
	            value="{{$details->uom_id}}">
			  
			</td>		
			<td id="qitem_{{$key}}" style="text-align:right;">
			    <label  style="text-align:right;" class="lprice font-weight-bold ml-2"  for="comment"> {{number_format($details->available_qty,2)}}  
				 </label>
				<input  value="{{$details->available_qty}}" id="" type="hidden" name="available_qty[]" class="form-control quantity" autocomplete="off" >
			</td>
			
			<td id="pitem_{{$key}}" style="text-align:right;">
			   <label  style="text-align:right;" class="lprice font-weight-bold ml-2" id="" for="comment">    {{number_format($details->onhand_qty,2)}}   
			   </label>
			   <input  value="{{$details->onhand_qty}}"  id="" type="hidden" name="onhand_qty[]" class="form-control price" autocomplete="off">
			   
			   
			</td>
			  			
			<td id="vitem_{{$key}}" style="text-align:right;">
			   <label  style="text-align:right;" class="lvat font-weight-bold ml-2" id="" for="comment">   {{number_format($details->variance_qty,2)}}</label>
			   <input value="{{$details->variance_qty}}"  id="vat_{{$key}}" type="hidden" name="variance_qty[]" class="form-control vat" autocomplete="off">
			</td>
			 
		    </tr>
		    </tr>
						
			@php
			$j=$key;
			@endphp
						
			@endforeach		
					    
			 <input value="{{$j}}" id="inc" type="hidden" name="" class="form-control" autocomplete="off">				 
				    </tbody>
			     </table>
			   </div>

	       
            
									
			<!--  End add row -->
			
                 @endif
        
		<div class="full-width-box">	
        <center>
          <div class="col-md-5 ml-0"></div>
			<button id="submit" name="btnsubmit" class="mt-3 btn btn-primary btn-lg">Save</button>
			 <a href="{{route('stock_adjust_list')}}" class="mt-3 btn btn-danger ml-2 btn-secondary  btn-lg">Cancel</a>
		 </center>
		 </div>
        </form>
     </div>    <!--card-body-->
    </div>   <!--main-card mb-3 card-->
   </div>    <!--tab-pane tabs-animation fade show active-->
  </div>    <!--tab-content-->
 </div>     <!--app-main__inner-->
 
@include('theme_layout/footer')
       

<script>
    var jq = $.noConflict();
	 function checkForm(form)
			{ 
		form.btnsubmit.disabled = true;
		return true;
			}
			
    jq(document).ready(function(){ 
		$(".ura_argest_type").hide();
		$(".ura_stock_type").hide();
		$(".ura_remark").hide();

	 jq("#back").click(function(){
	window.history.back();
	 })
	 $('#pi_count_no_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	//$('#pi_count_no').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	$('#order_number').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	$('#ura_argest_type').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
   
    
   
  
  $("#pi_count_no_id").change(function(){
    var pi_count_no_id = jq('#pi_count_no_id').val();
    
	  
			location.replace("{{ URL('stock_adjust_no/') }}"+"/"+pi_count_no_id); 
			  
	 
  });


		
        var ura_opration = $('#ura_opration_type').val();            
			if(ura_opration == 101){
				$(".ura_stock_type").show();
				$(".ura_argest_type").hide();
			}
			else{
				$(".ura_stock_type").hide();
				$(".ura_argest_type").show();
			}
			var ura_argest_type =$('#ura_argest_type'). val();
			console.log(ura_argest_type);		
			if(jQuery.inArray("104", ura_argest_type) !== -1){
				$(".ura_remark").show();
			}
			else{
				$(".ura_remark").hide();
			}

		// jq("#submit").click(function(){  
		// 	var reason_name = jq('#reason_name').val(); 
		// 	if(reason_name == null || reason_name == ''){
		// 		Swal.fire({
		// 			icon: 'error',
		// 			title: 'Please Enter Rejection Reason !', 
		// 			})
		// 	}  
		// });


  /*  function get_pi_count(pi_count_no_id)
	 {
	  jq.ajax({
      url: "{{ URL('stock_adjust_pi/') }}"+"/" +pi_count_no_id,       
      type:"GET",
      success:function(respons)
       {
	    if(respons)
		{	
			jq('#pi_count_no_id').html(respons);
			 
			$('#pi_count_no_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
			$('#pi_count_no_id')[0].sumo.reload();  
			
		  }
       }
     });
    } 
	    */ 
	  
});
	
	
 
<!-- Deleting row-->
  function deleteRow(r,row) {
	 if(row==0)
	 {
		 Swal.fire({
				  icon: 'error',
				  title: 'You Can Not Remove First Row!',
				})
 
     }
	else
	{
         var i = r.parentNode.parentNode.rowIndex;
	     var order_type = jq('#order_type').val();
	     
		 if(order_type==''){
		  }
	      if(order_type=='1'){
	      	 
           document.getElementById("myTable").deleteRow(i);
	       calculate();
	      }
	      if(order_type=='2') {
		 
	      document.getElementById("myTable1").deleteRow(i);
		  calculate();
		  }
	}
}
		
</script>	


    

	

