@include('theme_layout/header')
@include('theme_layout/nav')

@php
    $row1 = date("d-m-Y", strtotime($get_data->work_order_date));
    $row2 = date("d-m-Y", strtotime($get_data->next_service_date));
    $row3 = date("d-m-Y", strtotime($get_data->expected_start_date));
    $row4 = date("d-m-Y", strtotime($get_data->expected_end_date));
    $row5 = date("d-m-Y", strtotime($get_data->maintenance_request_date));
@endphp

<div class="app-main__outer"> 
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	 
	 <div>  
			Work Order View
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
			    <label for="fname" class="font-weight-bold mb-2">Work Order No. : </label>
               </div>
	         </div>
				<div class="col-md-4">
				<div class="position-relative form-group"> 
				<input name="work_order_no" id="work_order_no" placeholder="" type="text" class="form-control check_req" value="{{$get_data->work_order_no}}" readonly="readonly" autocomplete="off" readonly>  
				</div>
			</div>
			 
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			    <label for="fname" class="font-weight-bold mb-2">Maintenance Request No.: </label>
               </div>
	         </div>
			 <div class="col-md-4">
		        <div class="position-relative form-group"> 
				<input name="work_order_date" id="work_order_date" placeholder="" type=" " class="form-control check_req" value="{{$get_data->maintance_code}}"  autocomplete="off" readonly>   
	          </div>
	         </div>
			 </div>	 
			  <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			    <label for="fname" class="font-weight-bold mb-2">Work Order Date : </label>
               </div>
	         </div>
				<div class="col-md-4">
				<div class="position-relative form-group"> 
				<input name="work_order_date" id="work_order_date" placeholder="" type=" " class="form-control check_req" value="{{$row1}}"  autocomplete="off" readonly>  
				</div>
			</div>
			 
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			    <label for="fname" class="font-weight-bold mb-2">Maintenance Request Date: </label>
               </div>
	         </div>
			 <div class="col-md-4">
		        <div class="position-relative form-group">
				   <input  placeholder="" name="maintenance_request_date" id="maintenance_request_date" type="" class="form-control" value="{{$row5}}"  autocomplete="off" readonly readonly> 
	          </div> 
	         </div>
			 </div>	 
			  <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			    <label for="fname" class="font-weight-bold mb-2">Next Service Date : </label>
               </div>
	         </div>
				<div class="col-md-4">
				<div class="position-relative form-group"> 
				<input name="next_service_date" id="next_service_date" placeholder="" type="" class="form-control check_req" value="{{$row2}}"  autocomplete="off" readonly>  
				</div>
			</div>
			 
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			    <label for="fname" class="font-weight-bold mb-2">Priority : </label>
               </div>
	         </div>
			 <div class="col-md-4">
		        <div class="position-relative form-group">
				   <input  placeholder="" name="priority" id="priority" type="" class="form-control" value="{{$get_data->priority}}"  autocomplete="off" readonly readonly> 
	          </div>
	         </div>
			 </div>	 
			  <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			    <label for="fname" class="font-weight-bold mb-2">Expected Start Date : </label>
               </div>
	         </div>
				<div class="col-md-4">
				<div class="position-relative form-group"> 
				<input name="expected_start_date" id="expected_start_date" placeholder="" type="" class="form-control check_req" value="{{$row3}}"  autocomplete="off" readonly>  
				</div>
			</div>
			 
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			    <label for="fname" class="font-weight-bold mb-2">Asset Description : </label>
               </div>
	         </div>
			 <div class="col-md-4">
		        <div class="position-relative form-group">
				   <input  placeholder="" name="" id="asset_description_name" type="" class="form-control" value="{{$get_data->asset_code}} - {{$get_data->asset_description}}"  autocomplete="off" readonly readonly>
				     
	          </div>
	         </div>
			 </div>	 
			  <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			    <label for="fname" class="font-weight-bold mb-2">Expected End Date : </label>
               </div>
	         </div>
				<div class="col-md-4">
				<div class="position-relative form-group"> 
				<input name="expected_end_date" id="expected_end_date" placeholder="" type="" class="form-control check_req" value="{{$row4}}"  autocomplete="off" readonly>  
				</div>
			</div>
			 
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			    <label for="fname" class="font-weight-bold mb-2">Location : </label>
               </div>
	         </div>
			 <div class="col-md-4">
		        <div class="position-relative form-group">
				   <input  placeholder="" name="" id="location_names" type="" class="form-control" value="{{$get_data->asset_location_code}} - {{$get_data->location_name}}"  autocomplete="off" readonly readonly>  
	          </div>
	         </div>
			 </div>	 
			  <div class="row">

			   <div class="col-md-2">
		  <div class="position-relative form-group">
            <label class="font-weight-bold mb-2" for="" class="">Work Status  :</label>
	          </div>
			 </div>  
	    <div class="col-md-4"> 
	      <div class="position-relative form-group">
	         <input  placeholder="" name="" id="location_names" type="" class="form-control" value="{{ucfirst($get_data->status)}}"  autocomplete="off" readonly readonly>  
         </div>
        </div> 
			 
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			    <label for="fname" class="font-weight-bold mb-2">Customer : </label>
               </div>
	         </div>
			 <div class="col-md-4">
		        <div class="position-relative form-group">
				   <input  placeholder="" name="" id="customer_names" type="" class="form-control" value="{{$get_data->customer_code}} - {{$get_data->c_name}}"  autocomplete="off" readonly readonly> 
				     </div>
	         </div>
			 </div>	 
			  <div class="row">

			   <div class="col-md-2">
		       <div class="position-relative form-group">
			    <label for="fname" class="font-weight-bold mb-2">Technician : </label>
               </div>
	         </div>
				<div class="col-md-4">
				<div class="position-relative form-group"> 
	         <input  placeholder="" name="" id="location_names" type="" class="form-control" value="{{$get_data->emp_code}} - {{$get_data->emp_name}}"  autocomplete="off" readonly readonly>  
				  
				</div>
			</div>

			  <div class="col-md-2">
		       <div class="position-relative form-group">
			    <label for="fname" class="font-weight-bold mb-2">Request Note : </label>
               </div>
	         </div>
			 <div class="col-md-4">
		        <div class="position-relative form-group">
				   <input  placeholder="" name="request_note" id="request_note" type="" class="form-control" value="{{ucfirst($get_data->request_note)}}"  autocomplete="off" readonly readonly> 
	          </div>
	         </div>
			 </div>	 
			  <div class="row"> 
			    <div class="col-md-2">
		       <div class="position-relative form-group">
			    <label for="fname" class="font-weight-bold mb-2">Work Manual : </label>
               </div>
	         </div>
				<div class="col-md-4">
				<div class="position-relative form-group"> 
				<input name="work_manual" id="work_manual" placeholder="" type="text" class="form-control check_req" value="{{ucfirst($get_data->work_manual)}}"  autocomplete="off" readonly>  
				</div>
			</div>

			  <div class="col-md-2">
		       <div class="position-relative form-group">
			    <label for="fname" class="font-weight-bold mb-2">Work Description : </label>
               </div>
	         </div>
				<div class="col-md-4">
				<div class="position-relative form-group"> 
				<input name="work_description" id="work_description" placeholder="" type="text" class="form-control check_req" value="{{ucfirst($get_data->work_description)}}"  autocomplete="off" readonly>  
				</div>
			   </div> 
			  </div>	 
	         </div>
	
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
		       
		 </tr>
	    </thead>
							 
		<tbody class="tbody_dynmic" id="dynmic_row">
		@foreach($get_data_labour_and_service as $keys=> $details)
		 <tr id="row_{{$keys}}">
		  <td style="" id="servicelabour_{{$keys}}" > 
		     <input autocomplete="off" value="{{$details->service_labour}}" readonly  id="service_labour_{{$keys}}" type="text" name="service_labour[]" class="form-control service_labour"> 
		  </td>

		  <td id="hourse_{{$keys}}">
		   <input autocomplete="off" value="{{$details->hours}}" readonly  id="hours_{{$keys}}" type="text" name="hours[]" class="form-control hours" > 
		  </td> 

		  <td id="rates_{{$keys}}"> 
		   <input autocomplete="off" value="{{number_format($details->rate,2)}}"  id="rate_{{$keys}}" type="text" name="rate[]" class="form-control rate" readonly="" >
		   </td>

		  <td id="serviceamount_{{$keys}}"> 
		    <input autocomplete="off" value="{{number_format($details->service_amount,2)}}"  id="service_amount_0" type="" name="service_amount[]" class="form-control service_amount" readonly="" > 
		    </td> 
		 </tr> 
		  @php
				$ks=$keys;
				@endphp
		 @endforeach  
		</tbody> 
       </table>
		 
      </div>
        </section>
		 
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
		       
		 </tr>
	    </thead>
							 
		<tbody id="dynmic_row1">
	@foreach($get_data_spare_part_details as $key=> $spare_details)
		 <tr id="row1_{{$key}}">
		  <td style="" id="sparepart_{{$key}}" > 
		   <input type="text" id="spare_part_{{$key}}" name="spare_part[]" class="form-control spare_part"   value ="{{$spare_details->spare_code}} - {{$spare_details->spare_name}}" readonly="" >
		  
		  </td> 

		  <td id="qitem_{{$key}}"> 
		   <input autocomplete="off" value="{{$spare_details->quantity}}"  id="qty_{{$key}}" type="text" name="quantity[]" class="form-control quantity" readonly="" >
		   </td>

		    <td id="priceperunite_{{$key}}">
		   <input autocomplete="off" value="{{number_format($spare_details->price_per_unite,2)}}"  id="price_per_unite_{{$key}}" type="text" name="price_per_unite[]" readonly class="form-control price_per_unite" > 
		 
		  </td> 

		  <td id="spareamunt_{{$key}}"> 
		    <input autocomplete="off" value="{{number_format($spare_details->spare_amunt,2)}}"  id="spare_amunt_0" type=" " name="spare_amunt[]" class="form-control spare_amunt" readonly=""  readonly> 
		    </td> 
		 </tr>  
		 @endforeach  
	 
		</tbody> 
       </table>
		 
      </div>
        </section>

		 
		 <table class="table  table-bordered float-right" style="width: 30%;">   
		@php
		$space=" ";
		@endphp
        <tr>
            <td  class="bg-faded" style=" background-color: #dfe2e8;">
			 <strong class="float-left">Material Total: </strong>
			</td>
            <td id="" class="font-weight-bold" style="width: 20%;">  
			 <span  class="font-weight-bold ml-1 float-right " id="spare_material_total">{{number_format($get_data->spare_material_total,2)}}</span>
			</td> 
        </tr> 
		 <tr>
            <td  class="bg-faded" style=" background-color: #dfe2e8;">
			 <strong class="float-left">Labour Total: </strong>
			</td>
            <td id="" class="font-weight-bold" style="width: 20%;">  
			 <span  class="font-weight-bold ml-1 float-right " id="colcutl_labour_total">{{number_format($get_data->service_labour_total,2)}}</span>
			</td> 
        </tr> 
		  <tr>
            <td  class="bg-faded" style=" background-color: #dfe2e8;">
			 <strong class="float-left">Total Maintenance Cost: </strong>
			</td>
            <td id="" class="font-weight-bold" style="width: 20%;">  
			 <span  class="font-weight-bold ml-1 float-right" id="maintaence_cost_total">{{number_format($get_data->maintaence_cost_total,2)}}</span>
			</td> 
        </tr>        
       </table>
   </div>
  
  </div>
 </div>
</div> <!--mb-3 card-->
		 
	      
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
     
   });
                      
</script>   

<script>
  $(document).ready(function() {
   $('.image-link').magnificPopup({type:'image'});
  });
</script>	