@include('theme_layout/header')
@include('theme_layout/nav')

@php

$row2 = date("d-m-Y", strtotime($get_data->stock_adjust_date));
$row1 = date("d-m-Y", strtotime($get_data->pi_count_date));

@endphp
<style>
	@media only screen and (max-width:480px) {

.overflow-x-auto
{
  overflow: scroll;
}
.data-table

{
width: 100% !important;
}
}
	</style>
<div class="app-main__outer">
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
    <div class="page-title-heading">
      

	 <div>Stock Adjustment
	 </div>
	 
    </div>      <!--page-title-heading-->
							
	<div class="page-title-actions"> 
	 <div class="d-inline-block dropdown">
	 
	    <a  id="back" class="mt-3 btn btn-primary btn-lg text-white">
		<i class="fa fa-arrow-left fa-w-20 text-white"></i>  Back</a>
		
	 </div>      <!--d-inline-block dropdown-->
	</div>       <!--page-title-actions-->
   </div>      <!--page-title-wrapper-->
  </div>        <!--app-page-title-->
	
  <div class="tab-content">
   <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
	<div class="main-card mb-3 card">
	 <div class="card-body">
	   
	  <form onsubmit="return checkForm(this);" id="material_form" class="" action=" " method="post">
	    {{ csrf_field() }}
	 
	    <div class="form-row"> 
		<div class="col-md-4">
             <div class="position-relative form-group">
               <label class="font-weight-bold ml-2" for="warehouse_code" class="">Stock Adjust Number</label>
                 <input  maxlength="10" name="warehouse_code" id="warehouse_code" type="text" autocomplete="off" class="form-control" value="{{$get_data->stock_adjustment_number}}" readonly required>
			 </div>
          </div>  

		  <div class="col-md-4">
             <div class="position-relative form-group">
               <label class="font-weight-bold ml-2" for="warehouse_code" class="">Stock Adjust Date</label>
                 <input  maxlength="10" name="stock_adjust_date" id="stock_adjust_date" type="" autocomplete="off" class="form-control" value="{{$row2}}"  readonly required>
			 </div>
          </div> 

				 <div class="col-md-4" > 
          <div class="position-relative form-group">
             <label for="select_warehouse" class="font-weight-bold">PI Count No</label>
            <input required autocomplete="off" maxlength="25"  name="pi_count_no" id="pi_count_no"  type="text" class="form-control" value="{{$get_data->p_count_code}}" readonly >
          </div>     <!--position-relative form-group-->
         </div>

		 <div class="col-md-4">
		  <div class="position-relative form-group">
			 <label  class="font-weight-bold" for="customer_type" class="">PI Count Date</label>
			  <input required autocomplete="off"  id="pi_count_date" name="pi_count_date" class="form-control" value="{{$row1}}" readonly>
		  </div>    <!--position-relative form-group-->
		 </div>
			 
		  <div class="col-md-4" > 
          <div class="position-relative form-group">
             <label for="select_warehouse" class="font-weight-bold">Warehouse</label>
            <input required autocomplete="off" maxlength="25"  name="warehouse" id="warehouse_id"  type="text" class="form-control" value="{{$get_data->warehouse_name}}" readonly >
          </div>     <!--position-relative form-group-->
         </div>
		    
	     <div class="col-md-4" > 
          <div class="position-relative form-group">
             <label for="select_warehouse" class="font-weight-bold">Entered By</label>
            <input required autocomplete="off" maxlength="25"  name="entered_by" id="entered_by"  type="text" class="form-control" value="{{ucfirst($get_data->user_code)}} - {{ucfirst($get_data->user_name)}}" readonly> 
          </div>     <!--position-relative form-group-->
         </div> 
		  


		 <div class="col-md-4">
			<div class="position-relative form-group">
			   <label  class="font-weight-bold" for="customer_type" class="">Opration Type</label>
			   <select class="mb-2 form-control" name="ura_opration_type" id="ura_opration_type" readonly> 			
							
					<option value="101"  {{ $get_data->ura_opration_type == 101 ? 'selected' : '' }} >Increase inventory</option>			
					<option value="102"  {{ $get_data->ura_opration_type == 102 ? 'selected' : '' }} >Inventory reduction</option>			
				
				</select> 
			</div>    <!--position-relative form-group-->
		</div>
		<div class="col-md-4 ura_stock_type">
			<div class="position-relative form-group">
			   <label  class="font-weight-bold" for="customer_type" class="">Stock Type</label>
			   <select class="mb-2 form-control ura_stock_type" name="ura_stock_type" readonly> 								
					<option value="101" {{ $get_data->ura_stock_type == 101 ? 'selected' : '' }}>Local Purchase </option>			
					<option value="102" {{ $get_data->ura_stock_type == 102 ? 'selected' : '' }}>Opening Stock</option>			
				
				</select> 
			</div>    <!--position-relative form-group-->
		</div>	
		@php
		$ura_argest_type = explode(",",$get_data->ura_adjust_type);	

		@endphp

		<div class="col-md-4 ura_argest_type">
			<div class="SumoSelect position-relative form-group">	
				<label  class="font-weight-bold" for="customer_type" class="">Adjustment Type</label>		
			   <select class="mb-2 SumoUnder " name="ura_argest_type[]" id="ura_argest_type" multiple readonly> 								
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
			   <input autocomplete="off" maxlength="200" value="{{ $get_data->ura_remark }} " name="ura_remark" id="ura_remark"  type="text" class="form-control" value="" >
			</div>    <!--position-relative form-group-->
		</div>




		 <div class="col-md-4">
		 <div class="position-relative form-group">
			<label class="font-weight-bold ml-2"  for="comment" class=""> EFRIS Status </label>
	     
			<input required autocomplete="off" maxlength="200" value="{{isset($efris) ? $efris :''}}" name="remark" id="remark"  type="text" class="form-control"  readonly>
		 </div>    <!--position-relative form-group-->
	    </div> 

		<div class="col-md-4">  
		 <div class="position-relative form-group">
			<label class="font-weight-bold ml-2"  for="comment" class=""> Remark</label>
	     
			<input required autocomplete="off" maxlength="200" value="{{ucfirst($get_data->remark)}}" name="remark" id="remark"  type="text" class="form-control"  readonly>
		 </div>    <!--position-relative form-group-->
	    </div> 
		
		 
		 
       </div>       <!--form-group row-->
	   
	  <br>
	  <br>
<!--  add row -->
	<section> 
	 <div class="panel panel-footer overflow-x-auto" >
	  <table class="table table-bordered " id="myTable" >
	   <thead>
          <tr>
		  <th style="width:15%; text-align: left;">Material Code</th>
		  <th style="width:35%; text-align: left;">Material Name</th>
		  <th style="width:12%; text-align: left;">Available Unit</th>
    	  <th style="width:12%; text-align: right;">Available Qty</th>
		  <th style="width:12%; text-align: right;">Onhand Qty</th>
		   <th style="width:12%; text-align: right;">Variance in Qty</th>
		   
		  </tr>
		 </thead>
	 
	   <tbody id="dynmic_row">
	 @foreach($get_data_details as $details)
		<tr id="row_0">
			<td style="text-align: left;" id="mitem_0" > 
			 <label type="text" id="get_material_0" name="material_name[]" class=" font-weight-bold ml-2 ">{{$details->material_code}}
			 </label> 
			</td>

			<td style="text-align: left;" id="mitem_0" > 
			 <label type="text" id="get_material_0" name="material_name[]" class=" font-weight-bold ml-2 ">{{$details->material_name}} 
			 </label> 
			</td>
			
			<td style="text-align: left;" id="uitem_0" style="width: 10%;">
			
			<!-- <input readonly id="uom_0" name="uom[]" class="form-control"> -->
			
			 <label   class="luom_0 font-weight-bold ml-4 " id="uom_0" >     </label>
			{{$details->unit_notation}}
			</td>
			
		 
			<td style="text-align: right;" id="pitem_0">
			 <label  style="word-break: break-all;"  class="lprice font-weight-bold ml-4 " id="lprice_0" for="comment">     </label>
			{{number_format($details->available_qty,2)}}
			</td>
			
			<td style="text-align: right;" id="qitem_0"> 
			 <label  style="word-break: break-all;"  class="lprice font-weight-bold ml-4 " id="lprice_0" for="comment">     </label>
			{{number_format($details->onhand_qty,2)}}
			 
			</td>
			
			<td style="text-align: right;" id="ditem_0">
			 <label  style="word-break: break-all;" class="ldiscount font-weight-bold ml-4 " id="ldiscount_0" for="comment">     </label>
			{{number_format($details->variance_qty,2)}}
			</td> 
		</tr> 
		@endforeach  
       </tbody> 
      </table> 
	 </div>      <!--panel panel-footer-->
    </section>
      <!--container-->
	 </form>
				<br><br>
     </div>      <!--card-body-->
	</div>      <!--main-card mb-3 card-->
   </div>      <!--tab-pane tabs-animation fade show active-->
  </div>      <!--tab-content-->
 </div>      <!--app-main__inner-->
  
@include('theme_layout/footer') 

</div>      <!--app-main__outer-->  

<script>

   var jq = $.noConflict();
   jq(document).ready(function(){	   
	   jq("#back").click(function(){
		   window.history.back();
	   })


		$('#ura_argest_type').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	   

		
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

   })
</script>   
 