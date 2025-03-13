@include('theme_layout/header')
@include('theme_layout/nav')

<div class="app-main__outer"> 
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	 
	 <div>  
			{{ request()->route('id') ? 'Edit ' : 'Add ' }} 
			Work Order
	 </div>
	</div>      <!--page-title-heading-->
                            
	<div class="page-title-actions">
	 <div class="d-inline-block dropdown">
	 
     <a href="{{route('asset_work_order_list')}}" class="mt-3 btn btn-primary btn-lg text-white">
		  <i class="fa fa-arrow-left fa-w-20"></i> Back</a>
	  
	 </div>      <!--d-inline-block dropdown-->
	</div>      <!--page-title-actions-->
   </div>      <!--page-title-wrapper-->
  </div>         <!--app-page-title-->         
					 
  <div class="tab-content">
   <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
	<div class="main-card mb-3 card">
	 <div class="card-body">  
	 
	 <form id="form" class="" onsubmit="return checkForm(this);" action="{{ route('asset_work_order_store') }}" method="post" enctype="multipart/form-data">
			{{ csrf_field() }}
     <div class="mb-3 card">
		  <div class="card-header card-header-tab-animation">
        <ul class="nav nav-justified">
       <li class="nav-item"><a data-toggle="tab" href="#tab-eg115-0" class="active nav-link">Work Order Detail</a></li>
	  <li id="account_details" class="nav-item"><a data-toggle="tab" href="#tab-eg115-1" class="nav-link">Service and Labour Detail</a></li>
	    <li id="account_details" class="nav-item"><a data-toggle="tab" href="#tab-eg115-2" class="nav-link">Spare Part Detail</a></li>
		  
	 </ul>
	</div>
	<div class="card-body">
	  <div class="tab-content">
	   <div class="tab-pane active" id="tab-eg115-0" role="tabpanel">
         <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			    <label for="fname" class="font-weight-bold mb-2">Work Order No.:<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i> </label>
               </div>
	         </div>
				<div class="col-md-4">
				<div class="position-relative form-group"> 
				<input name="work_order_no" id="work_order_no" placeholder="" type="text" class="form-control check_req" value="{{ request()->route('id') ? $get_data->work_order_no : $last_code}}" readonly="readonly" autocomplete="off" required>  
				</div>
			</div>
			 
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			    <label for="fname" class="font-weight-bold mb-2">Maintenance Request No.:<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i> </label>
               </div>
	         </div>
			 <div class="col-md-4">
		        <div class="position-relative form-group"> 
			   <select name="maintenance_request_no" id="maintenance_request_no" class="form-control check_req" required>
				<option value=""></option>   
				@if(request()->route('id'))
				@foreach($maintance_request as $maintance_request)
				<option {{$get_data->maintenance_request_no == $maintance_request->id ? 'selected' : '' }} value="{{$maintance_request->id}}">{{$maintance_request->maintenance_request_no}}</option>
				@endforeach
				 
				@endif
				</select>
	          </div>
	         </div>
			 </div>	 
			  <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			    <label for="fname" class="font-weight-bold mb-2">Work Order Date:<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i> </label>
               </div>
	         </div>
				<div class="col-md-4">
				<div class="position-relative form-group"> 
				<input name="work_order_date" id="work_order_date" placeholder="" type="date" class="form-control check_req" value="{{ request()->route('id') ? $get_data->work_order_date : ''}}"  autocomplete="off" required>  
				</div>
			</div>
			 
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			    <label for="fname" class="font-weight-bold mb-2">Maintenance Request Date:<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i> </label>
               </div>
	         </div>
			 <div class="col-md-4">
		        <div class="position-relative form-group">
				   <input  placeholder="" name="maintenance_request_date" id="maintenance_request_date" type="" class="form-control" value="{{ request()->route('id') ? $get_data->maintenance_request_date : ''}}"  autocomplete="off" required readonly> 
	          </div> 
	         </div>
			 </div>	 
			  <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			    <label for="fname" class="font-weight-bold mb-2">Next Service Date:<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i> </label>
               </div>
	         </div>
				<div class="col-md-4">
				<div class="position-relative form-group"> 
				<input name="next_service_date" id="next_service_date" placeholder="" type="date" class="form-control check_req" value="{{ request()->route('id') ? $get_data->next_service_date : ''}}"  autocomplete="off" required>  
				</div>
			</div>
			 
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			    <label for="fname" class="font-weight-bold mb-2">Priority:<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i> </label>
               </div>
	         </div>
			 <div class="col-md-4">
		        <div class="position-relative form-group">
				   <input  placeholder="" name="priority" id="priority" type="" class="form-control" value="{{ request()->route('id') ? $get_data->priority : ''}}"  autocomplete="off" required readonly> 
	          </div>
	         </div>
			 </div>	 
			  <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			    <label for="fname" class="font-weight-bold mb-2">Expected Start Date:<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i> </label>
               </div>
	         </div>
				<div class="col-md-4">
				<div class="position-relative form-group"> 
				<input name="expected_start_date" id="expected_start_date" placeholder="" type="date" class="form-control check_req" value="{{ request()->route('id') ? $get_data->expected_start_date : ''}}"  autocomplete="off" required>  
				</div>
			</div>
			 
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			    <label for="fname" class="font-weight-bold mb-2">Asset Description:<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i> </label>
               </div>
	         </div>
			 <div class="col-md-4">
		        <div class="position-relative form-group">
				   <input  placeholder="" name="" id="asset_description_name" type="" class="form-control" value="{{ request()->route('id') ? $get_data->asset_description : ''}}"  autocomplete="off" required readonly>
				    <input  placeholder="" name="asset_description" id="asset_description_id" type="hidden" class="form-control" value="{{ request()->route('id') ? $get_data->asset_description : ''}}"  autocomplete="off" required readonly>    
	          </div>
	         </div>
			 </div>	 
			  <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			    <label for="fname" class="font-weight-bold mb-2">Expected End Date:<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i> </label>
               </div>
	         </div>
				<div class="col-md-4">
				<div class="position-relative form-group"> 
				<input name="expected_end_date" id="expected_end_date" placeholder="" type="date" class="form-control check_req" value="{{ request()->route('id') ? $get_data->expected_end_date : ''}}"  autocomplete="off" required>  
				</div>
			</div>
			 
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			    <label for="fname" class="font-weight-bold mb-2">Location:<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i> </label>
               </div>
	         </div>
			 <div class="col-md-4">
		        <div class="position-relative form-group">
				   <input  placeholder="" name="" id="location_names" type="" class="form-control" value="{{ request()->route('id') ? $get_data->location : ''}}"  autocomplete="off" required readonly> 
				<input  placeholder="" name="location" id="location_id" type="hidden" class="form-control" value="{{ request()->route('id') ? $get_data->location : ''}}"   autocomplete="off" required readonly> 
	          </div>
	         </div>
			 </div>	 
			  <div class="row">

			   <div class="col-md-2">
		  <div class="position-relative form-group">
            <label class="font-weight-bold mb-2" for="" class="">Work Status :<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
	          </div>
			 </div>  
	    <div class="col-md-4"> 
	      <div class="position-relative form-group">
	        <select class="mb-2 form-control check_req" name="status" id="status" required>  
	          @if(request()->route('id')) 												
	            <option></option>
				<option {{ $get_data->status == 'Open' ? 'selected' : '' }} value ="Open">Open</option>
				<option {{ $get_data->status == 'Pending' ? 'selected' : '' }} value ="Pending">Pending</option>
				<option {{ $get_data->status == 'In-progress' ? 'selected' : '' }} value ="In-progress">In-progress</option> 
				<option {{ $get_data->status == 'Hold-Part' ? 'selected' : '' }} value ="Hold-Part">Hold-Part</option> 
				<option {{ $get_data->status == 'Hold-Labour' ? 'selected' : '' }} value ="Hold-Labour">Hold-Labour</option> 
	            <option {{ $get_data->status == 'Completed' ? 'selected' : '' }} value ="Completed">Completed</option>
	            <option {{ $get_data->status == 'Closed' ? 'selected' : '' }}   value="Closed">Closed</option>                                            
	        
	         @endif	 
			 
	      </select>
         </div>
        </div> 
			 
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			    <label for="fname" class="font-weight-bold mb-2">Customer:<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i> </label>
               </div>
	         </div>
			 <div class="col-md-4">
		        <div class="position-relative form-group">
				   <input  placeholder="" name="" id="customer_names" type="" class="form-control" value="{{ request()->route('id') ? $get_data->customer : ''}}"  autocomplete="off" required readonly> 
				    <input  placeholder="" name="customer" id="customer_id" type="hidden" class="form-control" value="{{ request()->route('id') ? $get_data->customer : ''}}"  autocomplete="off" required > 
	          </div>
	         </div>
			 </div>	 
			  <div class="row">

			   <div class="col-md-2">
		       <div class="position-relative form-group">
			    <label for="fname" class="font-weight-bold mb-2">Technician:<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i> </label>
               </div>
	         </div>
				<div class="col-md-4">
				<div class="position-relative form-group"> 
				<select name="technician" id="technician" class="form-control check_req" required>
				<option value=""></option>   
				@if(request()->route('id'))
				@foreach($technician as $technic)
				<option {{$get_data->technician == $technic->id ? 'selected' : '' }} value="{{$technic->id}}">{{$technic->emp_code}} - {{$technic->emp_name}}</option>
				@endforeach
				@else
				@foreach($technician as $technic)
				<option value="{{$technic->id}}">{{$technic->emp_code}} - {{$technic->emp_name}} </option>
				@endforeach
				@endif
				</select>
				 
				</div>
			</div>

			  <div class="col-md-2">
		       <div class="position-relative form-group">
			    <label for="fname" class="font-weight-bold mb-2">Request Note:<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i> </label>
               </div>
	         </div>
			 <div class="col-md-4">
		        <div class="position-relative form-group">
				   <input  placeholder="" name="request_note" id="request_note" type="" class="form-control" value="{{ request()->route('id') ? $get_data->request_note : ''}}"  autocomplete="off" required readonly> 
	          </div>
	         </div>
			 </div>	 
			  <div class="row"> 
			    <div class="col-md-2">
		       <div class="position-relative form-group">
			    <label for="fname" class="font-weight-bold mb-2">Work Manual:<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i> </label>
               </div>
	         </div>
				<div class="col-md-4">
				<div class="position-relative form-group"> 
				<input name="work_manual" id="work_manual" placeholder="" type="text" class="form-control check_req" value="{{ request()->route('id') ? $get_data->work_manual : ''}}"  autocomplete="off" required>  
				</div>
			</div>

			  <div class="col-md-2">
		       <div class="position-relative form-group">
			    <label for="fname" class="font-weight-bold mb-2">Work Description:<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i> </label>
               </div>
	         </div>
				<div class="col-md-4">
				<div class="position-relative form-group"> 
				<input name="work_description" id="work_description" placeholder="" type="text" class="form-control check_req" value="{{ request()->route('id') ? $get_data->work_description : ''}}"  autocomplete="off" required>  
				 
				</div>
			   </div> 
			  </div>	 
	         </div>
	<input name="updated_id" id="updated_id" placeholder="" type="hidden" class="form-control check_req" value="{{$get_data->id}}"    required>  
  <div class="tab-pane " id="tab-eg115-1" role="tabpanel">
     <section> 
      
	  <div class="panel panel-footer "  > 
       <table class="table table-bordered users " id="myTable" style="width: 100%;">
        <thead>
         <tr>
		 
		   <th id="mt" style="min-width:380px; text-align: center;">Service and Labour Description</th>
		   <th  id="um" style="min-width: 130px; text-align: center;">Hours</th>
		   <th  id="qt" style="min-width:130px; text-align: center;">Rate</th>
		   <th style="min-width:140px; text-align: center;">Amount</th>  
		   <th id="del"> </th>       
		 </tr>
	    </thead>
							 
		<tbody class="tbody_dynmic" id="dynmic_row">
		@foreach($get_data_labour_and_service as $keys=> $details)
		 <tr id="row_{{$keys}}">
		  <td style="" id="servicelabour_{{$keys}}" > 
		     <input autocomplete="off" value="{{$details->service_labour}}" required  id="service_labour_{{$keys}}" type="text" name="service_labour[]" class="form-control service_labour"> 
		  </td>

		  <td id="hourse_{{$keys}}">
		   <input autocomplete="off" value="{{$details->hours}}" required  id="hours_{{$keys}}" type="text" name="hours[]" class="form-control hours" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)"> 
		  </td> 

		  <td id="rates_{{$keys}}"> 
		   <input autocomplete="off" value="{{$details->rate}}"  id="rate_{{$keys}}" type="text" name="rate[]" class="form-control rate" required="" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)">
		   </td>

		  <td id="serviceamount_{{$keys}}"> 
		   <label  class="service_amount_text font-weight-bold ml-4 " id="service_amount_text_{{$keys}}" for="comment">{{number_format($details->service_amount,2)}} </label>
		   <input autocomplete="off" value="{{$details->service_amount}}"  id="service_amount_0" type="hidden" name="service_amount[]" class="form-control service_amount" required="" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)"> 
		    </td>
 					
		  <td>
		   <button type="button" class="btn btn-danger font-weight-bold "  onclick="deleteRow(this,{{$keys}})">
		    <i class="fa fa-trash" aria-hidden="true" ></i>
		   </button>
		  </td>
		 </tr> 
		  @php
				$ks=$keys;
				@endphp
		 @endforeach  
		 <input value="{{$ks}}" id="labuer_and_service1" type="hidden" name="" class="form-control" autocomplete="off">
 
		</tbody> 
       </table>
		<td>
			<button type="button" class="btn btn-primary font-weight-bold text-white addRow">
			<i class="fa fa-plus  text-white " aria-hidden="true" ></i> ADD</button>
		</td>
      </div>
        </section>
		  <input autocomplete="off" value="{{$get_data->service_labour_total}}" id="service_labour_totali" type="hidden" name="service_labour_totali" class="form-control "> 

		 <table class="table  table-bordered float-right" style="width: 30%;">
   
		@php
		$space=" ";
		@endphp
        <tr>
            <td  class="bg-faded" style=" background-color: #dfe2e8;">
			 <strong class="float-left">Labour Total: </strong>
			</td>
            <td id="" class="font-weight-bold" style="width: 20%;">  
			 <span  class="font-weight-bold ml-1 float-right" id="service_labour_total">{{number_format($get_data->service_labour_total,2)}}</span>
			</td> 
        </tr>
        
       </table>
   </div>
   
   <div class="tab-pane " id="tab-eg115-2" role="tabpanel">
     <section> 
      
	  <div class="panel panel-footer "  > 
       <table class="table table-bordered users " id="myTable1" style="width: 100%;">
        <thead>
         <tr> 
		   <th id="mt" style="min-width:380px; text-align: center;">Spare Part</th>
		   <th  id="um" style="min-width: 130px; text-align: center;">Quantity</th>
		   <th  id="qt" style="min-width:130px; text-align: center;">Price Per Unit</th>
		   <th style="min-width:140px; text-align: center;">Amount</th>  
		   <th id="del"> </th>       
		 </tr>
	    </thead>
							 
		<tbody id="dynmic_row1">
	@foreach($get_data_spare_part_details as $key=> $spare_details)
		 <tr id="row1_{{$key}}">
		  <td style="" id="sparepart_{{$key}}" > 
		   <select type="text" id="spare_part_{{$key}}" name="spare_part[]" class="form-control spare_part" required="" >
		   
			@foreach($spare_parts as $spare_parts_name)
		   <option {{$spare_details->spare_part==$spare_parts_name->id ? 'selected' : ''}}  value ="{{$spare_parts_name->id}}">{{$spare_parts_name->spare_code}} - {{$spare_parts_name->spare_name}}</option>
			@endforeach
		   </select> 
		  </td> 

		  <td id="qitem_{{$key}}"> 
		   <input autocomplete="off" value="{{$spare_details->quantity}}"  id="qty_{{$key}}" type="text" name="quantity[]" class="form-control quantity" required="" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)">
		   </td>

		    <td id="priceperunite_{{$key}}">
		   <input autocomplete="off" value="{{$spare_details->price_per_unite}}"  id="price_per_unite_{{$key}}" type="text" name="price_per_unite[]" required class="form-control price_per_unite" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)"> 
		 
		  </td> 

		  <td id="spareamunt_{{$key}}"> 
		   <label  class="spare_amunt_text font-weight-bold ml-4 " id="spare_amunt_text_{{$key}}" for="comment"> {{number_format($spare_details->spare_amunt,2)}}    </label>
		   <input autocomplete="off" value="{{$spare_details->price_per_unite}}"  id="spare_amunt_0" type="hidden" name="spare_amunt[]" class="form-control spare_amunt" required="" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)" readonly> 
		    </td>
 					
		  <td>
		   <button type="button" class="btn btn-danger font-weight-bold "  onclick="deleteRow1(this,{{$key}})">
		    <i class="fa fa-trash" aria-hidden="true" ></i>
		   </button>
		  </td>
		 </tr> 
		  
		   @php
				$k=$key;
				@endphp   
		 @endforeach  
		 <input value="{{$k}}" id="spare_and_part1" type="hidden" name="" class="form-control" autocomplete="off">

		</tbody> 
       </table>
		<td>
			<button type="button" class="btn btn-primary font-weight-bold text-white addRow1">
			<i class="fa fa-plus  text-white " aria-hidden="true" ></i> ADD</button>
		</td>
      </div>
        </section>

		  <input autocomplete="off" value="{{$get_data->spare_material_total}}" id="spare_material_totali" type="hidden" name="spare_material_totali" class="form-control ">
		   <input autocomplete="off" value="{{$get_data->maintaence_cost_total}}" id="maintaence_cost_totali" type="hidden" name="maintaence_cost_totali" class="form-control "> 
		 <table class="table  table-bordered float-right" style="width: 30%;">   
		@php
		$space=" ";
		@endphp
        <tr>
            <td  class="bg-faded" style=" background-color: #dfe2e8;">
			 <strong class="float-left">Material Total: </strong>
			</td>
            <td id="" class="font-weight-bold" style="width: 20%;">  
			 <span  class="font-weight-bold ml-1 float-right " id="spare_material_total">{{$get_data->spare_material_total}}</span>
			</td> 
        </tr> 
		 <tr>
            <td  class="bg-faded" style=" background-color: #dfe2e8;">
			 <strong class="float-left">Labour Total: </strong>
			</td>
            <td id="" class="font-weight-bold" style="width: 20%;">  
			 <span  class="font-weight-bold ml-1 float-right " id="colcutl_labour_total">{{$get_data->service_labour_total}}</span>
			</td> 
        </tr> 
		  <tr>
            <td  class="bg-faded" style=" background-color: #dfe2e8;">
			 <strong class="float-left">Total Maintenance Cost: </strong>
			</td>
            <td id="" class="font-weight-bold" style="width: 20%;">  
			 <span  class="font-weight-bold ml-1 float-right" id="maintaence_cost_total">{{$get_data->maintaence_cost_total}}</span>
			</td> 
        </tr>        
       </table>
   </div>
  
  </div>
 </div>
</div> <!--mb-3 card-->
		 
	      <div class="full-width-box text-center">
			@if(request()->route('id'))
			<button id="submit" name="btnsubmit" class="mt-3 btn btn-primary btn-lg submit1" >Update</button> 
			@else
			<button id="submit" name="btnsubmit" class="mt-3 btn btn-primary btn-lg submit1">Save</button> 
			@endif
			<a href="{{route('asset_work_order_list')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Cancel</a> 
	   </div>      <!--row-->
	  </form> 
	 </div>      <!--card-body-->
    </div>      <!--main-card mb-3 card-->
   </div>      <!--tab-pane tabs-animation fade show active-->
  </div>      <!--tab-content-->
 </div>      <!--app-main__inner-->
 @include('theme_layout/footer')
 
 <script>
   var jq = $.noConflict();
     
			$(".submit1").click(function(){
	 var flag='';
	   jq('.check_req').each(function(){
		   var check=jq(this).val();
		   
        if(!check){
			flag=1;
		  
        } 
	  
    });
	
	if(flag==1){
		
		Swal.fire({
	   
	  icon: 'error',
	  title: 'Please Fill All Mandatory Fields',
	  showConfirmButton: false,
	
	  timer: 2000
		})
	}
	
  });
			
			function isNumberKey(evt)
			{
				var charCode = (evt.which) ? evt.which : evt.keyCode;
				if (charCode != 46 && charCode > 31 
				&& (charCode < 48 || charCode > 57))
				return false;
				return true;
			} 
   jq(document).ready(function(){
     $('#maintenance_request_no').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
     $('#status').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true}); 
     $('#technician').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
     $('#spare_part_0').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
     
     @if(request()->route('id'))
	  var reserv_edit = jq('#maintenance_request_no').val();
		if(reserv_edit!=''){ 
			get_maintnace_request_data(reserv_edit);
		}
       
	 @endif  
	  $("#maintenance_request_no").change(function(){
		var maintnace_request = jq('#maintenance_request_no').val();
		if(maintnace_request!=''){
		    get_maintnace_request_data(maintnace_request);
		} 
     });
		<!--get_material_price-->
   function get_maintnace_request_data(maintnace_request){ 
		 
	  jq.ajax({
		   url: "{{ URL('get_maintnace_request_data/') }}"+"/" +maintnace_request,       
		   type:"GET",
		   
	   success:function(respons)
	   {
		 if(respons) 
		  {
			  var json = JSON.parse(respons);
			   
			 $('#maintenance_request_date').val(json.maintenance_request_date);
			 $('#priority').val(json.priority);
			 $('#asset_description_name').val(json.asset_code +" - "+ json.asset_name);
			 $('#asset_description_id').val(json.asset_description);
			 
             $('#location_names').val(json.asset_location_code +" - "+ json.location_name);
			 $('#location_id').val(json.location);
			 $('#customer_names').val(json.customer_code +" - "+ json.customer_name);
			 $('#customer_id').val(json.customer);
			 $('#request_note').val(json.request_note);
			 
			  
		 }
	   }
	});
  } 

	 
<!--row calculation-->
  
	jq('tbody').delegate('.quantity,.price_per_unite','focusout',function(){
		 
        var tr=jq(this).parent().parent();
        var quantity=tr.find('.quantity').val();
		var price_unite=tr.find('.price_per_unite').val();
        var value=tr.find('.rowm').val();
        var dtotal=0;
		   
		if(quantity==''){ 
			reset_value();
			function reset_value(){
		      tr.find('.spare_amunt').val('');  
			  tr.find('.spare_amunt_text').text(''); 
		     }
	    }
		  
			/* Getting total */ 

    	   var total=(quantity*price_unite);
		   var total_value1 = total.toLocaleString(
					undefined, 
					{ minimumFractionDigits: 2 }
					);

            tr.find('.spare_amunt_text').text(total_value1);
            tr.find('.spare_amunt').val(total); 
			 
		     calculate();   
			
    });


	jq('.tbody_dynmic').delegate('.hours,.rate','focusout',function(){
		   
        var tr=jq(this).parent().parent();
        var hours_time=tr.find('.hours').val();
        var rate_amounts=tr.find('.rate').val();
	    var value=tr.find('.rowm').val();
        var dtotal=0; 
		  
			/* Getting total */  

			if(hours_time==''){ 
			reset_value();
			function reset_value(){
		      tr.find('.service_amount').val('');  
			  tr.find('.service_amount_text').text(''); 
		     }
	    }
		  
			/* Getting total */ 

    	   var total=(hours_time*rate_amounts);
		   var total_value1 = total.toLocaleString(
					undefined, 
					{ minimumFractionDigits: 2 }
					);

            tr.find('.service_amount_text').text(total_value1);
            tr.find('.service_amount').val(total);  
		     calculate1();   
			 
    });

	
    var inc1='';
    var inc1=$('#labuer_and_service1').val();
	var i=inc1;
	 
    jq('.addRow').on('click',function(){
		i++;
        addRow(i);
    });
	  function addRow(value){
	 
		var tr='<tr id="row_'+value+'">'+
		'<td style="width: 15%;" id="servicelabour_'+value+'"> <input autocomplete="off" value="" required  id="service_labour_'+value+'" type="text" name="service_labour[]" class="form-control service_labour"> </td>'+

		'<td id="hourse_'+value+'"> <input autocomplete="off" value=""  id="hours_'+value+'" required type="text" name="hours[]" class="form-control hours" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)"></td>'+

		'<td id="rates_'+value+'"><input autocomplete="off" value=""  id="rate_'+value+'" type="text" name="rate[]" class="form-control rate" required="" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)"></td>'+

		' <td id="serviceamount_'+value+'"> <label  class="service_amount_text font-weight-bold ml-4 " id="service_amount_text_'+value+'" for="comment"> </label> <input autocomplete="off" value=""  id="service_amount_'+value+'" type="hidden" name="service_amount[]" class="form-control service_amount" required="" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)">   </td>'+

		' <td><button type="button" class="btn btn-danger font-weight-bold " onclick="deleteRow(this,'+value+')"><i class="fa fa-trash" aria-hidden="true" ></i></button></td>'+
		'</tr>';
		jq('#dynmic_row').append(tr);
		 
		
		}


  var inc2='';
    var inc2=$('#spare_and_part1').val();
	var i=inc2;
	 
    jq('.addRow1').on('click',function(){
		i++;
        addRow1(i);
    }); 

	$('#spare_part_1').change(function(){
            var element = $(this).find('option:selected'); 
	    	var spare_part = element.attr("spare_part");
			$('#glname_1').text(spare_part);
		/* reset_value1(i);
		calculate();  */

        });
	 
		 function addRow1(value){
	 
		var tr='<tr id="row1_'+value+'">'+
		 '<td style="" id="sparepart_'+value+'" ><select type="text" id="spare_part_'+value+'" name="spare_part[]" class="form-control spare_part" required="" ></td>'+

		  '<td id="qitem_'+value+'"> <input autocomplete="off" value=""  id="qty_'+value+'" type="text" name="quantity[]" class="form-control quantity" required="" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)">  </td>'+

		    '<td id="priceperunite_'+value+'">  <input autocomplete="off" value=""  id="price_per_unite_'+value+'" type="text" name="price_per_unite[]" class="form-control price_per_unite" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)" required>  </td> '+

		  '<td id="spareamunt_'+value+'"> <label  class="spare_amunt_text font-weight-bold ml-4 " id="spare_amunt_text_'+value+'" for="comment">   </label> <input autocomplete="off" value=""  id="spare_amunt_'+value+'" type="hidden" name="spare_amunt[]" class="form-control spare_amunt" required="" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)" readonly> </td>'+

		' <td><button type="button" class="btn btn-danger font-weight-bold " onclick="deleteRow1(this,'+value+')"><i class="fa fa-trash" aria-hidden="true" ></i></button></td>'+
		'</tr>';
		jq('#dynmic_row1').append(tr); 
			get_spare_part(value);
		$('#spare_part_'+value+'').change(function(){
			var element = $(this).find('option:selected'); 
	    	var spare_part = element.attr("spare_part");
			$('#glname_'+value+'').text(spare_part);
		
		});
		}
	 
    	
    });

	function get_spare_part(value){
			   jq.ajax({
						url: "{{ URL('get_spare_part_work_order') }}",
						type:"GET",

						 success:function(respons){
						  if(respons)
							{
								jq('#spare_part_'+value+'').html(respons);
								$('#spare_part_'+value+'').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
								$('#spare_part_'+value+'')[0].sumo.reload(); 
							}
		                 }
		              });
	    	   }

	<!--total calculation-->
   function calculate(){
	  var final_spare_total=0; 
	  var final_service_total=0; 
	  var final_total=0; 
	  var fspare_total=0; 
 
<!-- spare total-->
		   setTimeout(function(){
                        
                   jq('.spare_amunt').each(function() {
                   var spare_totals=jq(this).val()-0;
			       fspare_total+=spare_totals;
			 
                     });
              var spare_value = fspare_total.toLocaleString(
 
                     undefined, 
                     { minimumFractionDigits: 2 }
                      );
                   document.getElementById("spare_material_total").innerHTML  = spare_value;
				   document.getElementById("spare_material_totali").value = fspare_total;
           
                }, 200);   
 setTimeout(function(){
				var final_spare_total=jq('#spare_material_totali').val();
				var final_service_total=jq('#service_labour_totali').val();
				var final_total = parseFloat(final_spare_total) + parseFloat(final_service_total);

				 var final_value = final_total.toLocaleString(
 
                     undefined, 
                     { minimumFractionDigits: 2 }
                      );
                   document.getElementById("maintaence_cost_total").innerHTML  = final_value;
				   document.getElementById("maintaence_cost_totali").value = final_total;
           
                }, 200);
<!-- maintaence cost  total-->
			   
				 
    } 
<!--end calculation	-->	

<!--total calculation-->
   function calculate1(){
	
	  var ftotal=0;
	  var fservice_amount=0;
	   var final_spare_total=0; 
	  var final_service_total=0; 
	  var final_total=0;  
   
				<!-- total calculation-->
				 setTimeout(function(){
                        
                   jq('.service_amount').each(function() {
                   var service_amount=jq(this).val()-0;
			       fservice_amount+=service_amount;
			 
                     });
              var service_amount_value = fservice_amount.toLocaleString(
 
                     undefined, 
                     { minimumFractionDigits: 2 }
                      );
                   document.getElementById("service_labour_total").innerHTML  = service_amount_value;
                   document.getElementById("colcutl_labour_total").innerHTML  = service_amount_value;
				   document.getElementById("service_labour_totali").value = fservice_amount;
           
                }, 200);   

				setTimeout(function(){
			
				var final_service_total=jq('#service_labour_totali').val();
					var final_spare_total=jq('#spare_material_totali').val();
				var final_total =  parseFloat(final_service_total) + parseFloat(final_spare_total);

				 var final_values = final_total.toLocaleString(
 
                     undefined, 
                     { minimumFractionDigits: 2 }
                      );
                   document.getElementById("maintaence_cost_total").innerHTML  = final_values;
				   document.getElementById("maintaence_cost_totali").value = final_total;
           
                }, 200); 
			      
				 
    } 
<!--end calculation	-->	
  

	  <!-- Deleting row-->
  function deleteRow(r,row) { 
	 
        if(row==0){
           Swal.fire({
				  icon: 'error',
				  title: 'You Can Not Remove First Row!',
				})
        }
		else{
   var i = r.parentNode.parentNode.rowIndex;
     document.getElementById("myTable").deleteRow(i);

	  calculate1(); 

		}
}

  function deleteRow1(r,row) { 
	 
        if(row==0){
           Swal.fire({
				  icon: 'error',
				  title: 'You Can Not Remove First Row!',
				})
        }
		else{ 
        var i = r.parentNode.parentNode.rowIndex;
       document.getElementById("myTable1").deleteRow(i);

	    calculate(); 

		}
}
                      
</script>   

<script>
  $(document).ready(function() {
   $('.image-link').magnificPopup({type:'image'});
  });
</script>	