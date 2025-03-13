@include('theme_layout/header')
@include('theme_layout/nav')

@php
    $row1 = date("d-m-Y", strtotime($get_data->work_center_date));
   
@endphp

<div class="app-main__outer"> 
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	 
	 <div>  
			Work Center View
	 </div>
	</div>      <!--page-title-heading-->
                            
	<div class="page-title-actions">
	 <div class="d-inline-block dropdown">
	 
     <a href="{{route('work_center_list')}}" class="mt-3 btn btn-primary btn-lg text-white">
		  <i class="fa fa-arrow-left fa-w-20"></i> Back</a>
	  
	 </div>      <!--d-inline-block dropdown-->
	</div>      <!--page-title-actions-->
   </div>      <!--page-title-wrapper-->
  </div>         <!--app-page-title-->         
					 
  <div class="tab-content">
   <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
	<div class="main-card mb-3 card">
	 <div class="card-body">  
	 
	 <form id="form" class="" onsubmit="return checkForm(this);" action="{{ route('work_center_store') }}" method="post" enctype="multipart/form-data">
			{{ csrf_field() }}
    <div class="mb-3 card">
		  <div class="card-header card-header-tab-animation">
        <ul class="nav nav-justified">
       <li class="nav-item"><a data-toggle="tab" href="#tab-eg115-0" class="active nav-link">Work Center</a></li>
	  <li id="account_details" class="nav-item"><a data-toggle="tab" href="#tab-eg115-1" class="nav-link">Overhead Cost</a></li>
	    <li id="account_details" class="nav-item"><a data-toggle="tab" href="#tab-eg115-2" class="nav-link">Operation</a></li>
		  
	 </ul>
	</div>
	<div class="card-body">
	  <div class="tab-content">
	   <div class="tab-pane active" id="tab-eg115-0" role="tabpanel">
         <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			    <label for="fname" class="font-weight-bold mb-2">Work Center Code: </label>
               </div>
	         </div>
				<div class="col-md-4">
				<div class="position-relative form-group"> 
				<input name="work_center_code" id="work_center_code" placeholder="" type="text" class="form-control check_req" value="{{ request()->route('id') ? $get_data->work_center_code : $last_code}}" readonly="readonly" autocomplete="off" readonly>  
				</div>
			</div>
			 
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			    <label for="fname" class="font-weight-bold mb-2">Work Center Name: </label>
               </div>
	         </div>
			 <div class="col-md-4">
		        <div class="position-relative form-group"> 
			  <input name="work_center_name" id="work_center_name" placeholder="" type="text" class="form-control check_req" value="{{ request()->route('id') ? $get_data->work_center_name : ''}}"  autocomplete="off" readonly>  
	          </div>
	         </div>
			 </div>	 
			 <input name="updated_id" id="updated_id" placeholder="" type="hidden" class="form-control check_req" value="{{$get_data->id}}"    required>  
			  <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			    <label for="fname" class="font-weight-bold mb-2">Cost Center </label>
               </div>
	         </div>
				<div class="col-md-4">
				<div class="position-relative form-group"> 
				<input name="work_center_date" id="work_center_date" placeholder="" type="" class="form-control check_req" value="{{ request()->route('id') ? $get_data->cost_center_name : ''}}"  autocomplete="off" readonly>  
				</div>
			</div>
			<div class="col-md-2">
		       <div class="position-relative form-group">
			    <label for="fname" class="font-weight-bold mb-2">Plant<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i> </label>
               </div>
	         </div>
			 <div class="col-md-4">
			 <input name="plant_id" id="plant_id" placeholder="" type="text" class="form-control " value="{{ request()->route('id') ? $plant->plant_code .'-'. $plant->plant_name : ''}}"  autocomplete="off" readonly >
				 
			</div>
			
        </div> 
			
		    <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			    <label for="fname" class="font-weight-bold mb-2">Operation Hour From: </label>
               </div>
	         </div>
			 <div class="col-md-4">
		        <div class="position-relative form-group">
				   <input  placeholder="" name="operation_hour" id="operation_hour" type="time" class="form-control" value="{{ request()->route('id') ? $get_data->operation_hour : ''}}"  autocomplete="off" readonly > 
	          </div> 
	         </div> 

			  <div class="col-md-2">
		       <div class="position-relative form-group">
			    <label for="fname" class="font-weight-bold mb-2">To: </label>
               </div>
	         </div>
				<div class="col-md-4">
				<div class="position-relative form-group"> 
				<input name="to_hour" id="to_hour" placeholder="" type="time" class="form-control check_req" value="{{ request()->route('id') ? $get_data->to_hour : ''}}"  autocomplete="off" readonly >  
				</div>
			</div>
 
			  </div>	
			  
			  
			  <div class="row">
		<div class="col-md-2">
		  <div class="position-relative form-group">
            <label class="font-weight-bold mb-2" for="" class=""> Status :</label>
	          </div>
			 </div>  
	    <div class="col-md-4"> 
	      <div class="position-relative form-group">
	         <input name="to_hour" id="to_hour" placeholder="" type="text" class="form-control check_req" value="{{$get_data->status}}"  autocomplete="off" readonly > 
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
		 
		   <th id="mt" style="min-width:380px; text-align: center;">Item Description </th>
		   <th  id="um" style="min-width: 130px; text-align: center;"> Unit / Count</th>
		   
		   <th style="min-width:140px; text-align: center;">Cost</th>  
		        
		 </tr>
	    </thead>

		<tbody class="tbody_dynmic" id="dynmic_row">
		@foreach($work_center_item_description_details as $keys=> $details)
		 <tr id="row_{{$keys}}">
		  <td style="" id="servicelabour_{{$keys}}" > 
		     <input autocomplete="off" value="{{$details->item_description}}" readonly  id="item_description_{{$keys}}" type="text" name="item_description[]" class="form-control item_description"> 
		  </td>

		  <td id="unite_per_houre_{{$keys}}">
		   <input autocomplete="off" value="{{$details->unite_per_hour}}" readonly  id="unite_per_hour_{{$keys}}" type="text" name="unite_per_hour[]" class="form-control unite_per_hour" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)"> 
		  </td> 
		  
		  <td id="serviceamount_{{$keys}}">  
		   <input autocomplete="off" value="{{number_format($details->item_description_cost,2)}}"  id="item_description_cost_0" type="text" name="item_description_cost[]" class="form-control item_description_cost" readonly="" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)"> 
		  </td>
 					
		  
		 </tr> 
		  @php
				$ks=$keys;
				@endphp
		 @endforeach  
		 <input value="{{$ks}}" id="labuer_and_service1" type="hidden" name="" class="form-control" autocomplete="off">
 
		</tbody> 
       </table>
		 
      </div>
        </section> 	 
		  <input autocomplete="off" value="{{$get_data->item_description_total}}" id="item_description_totali" type="hidden" name="item_description_totali" class="form-control "> 
		 <table class="table  table-bordered float-right" style="width: 30%;">
   
		@php
		$space=" ";
		@endphp
        <tr>
            <td  class="bg-faded" style=" background-color: #dfe2e8;">
			 <strong class="float-left">Item Description Total: </strong>
			</td>
            <td id="" class="font-weight-bold" style="width: 20%;">  
			 <span  class="font-weight-bold ml-1 float-right" id="item_description_total">{{number_format($get_data->item_description_total,2)}}</span>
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
		   <th id="mt" style="min-width:150px; text-align: center;">Operation</th>
		   <th  id="um" style="min-width: 330px; text-align: center;">Operation Description</th>
		          
		 </tr>
	    </thead>
							 
		<tbody id="dynmic_row1">
			@foreach($work_center_opration_details as $key=> $detail)
		 <tr id="row1_{{$key}}">
		  <td style="" id="sparepart_{{$key}}" > 
		   <input autocomplete="off" value="{{$detail->operation}}"  id="operation_{{$key}}" type="text" name="operation[]" class="form-control operation" readonly="" >

		  
		  </td> 

		  <td id="qitem_{{$key}}"> 
		   <input autocomplete="off" value="{{$detail->operation_description}}"  id="operation_description_{{$key}}" type="text" name="operation_description[]" class="form-control operation_description" readonly="" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)">
		   </td>
 
		 </tr> 

		   @php
				$k=$key;
				@endphp
		 @endforeach  
		 <input value="{{$k}}" id="labuer_and_service2" type="hidden" name="" class="form-control" autocomplete="off">
 
		</tbody> 
       </table>
		 
      </div>
        </section>
		 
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