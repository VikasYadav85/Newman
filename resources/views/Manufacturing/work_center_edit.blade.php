@include('theme_layout/header')
@include('theme_layout/nav')

<div class="app-main__outer"> 
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	 
	 <div>  
			{{ request()->route('id') ? 'Edit ' : 'Add ' }} 
			Work Center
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
			    <label for="fname" class="font-weight-bold mb-2">Work Center Code:<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i> </label>
               </div>
	         </div>
				<div class="col-md-4">
				<div class="position-relative form-group"> 
				<input name="work_center_code" id="work_center_code" placeholder="" type="text" class="form-control check_req" value="{{ request()->route('id') ? $get_data->work_center_code : $last_code}}" readonly="readonly" autocomplete="off" required>  
				</div>
			</div>
			 <input name="updated_id" id="updated_id" placeholder="" type="hidden" class="form-control check_req" value="{{$get_data->id}}"    required>  
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			    <label for="fname" class="font-weight-bold mb-2">Work Center Name:<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i> </label>
               </div>
	         </div>
			 <div class="col-md-4">
		        <div class="position-relative form-group"> 
			  <input name="work_center_name" id="work_center_name" placeholder="" type="text" class="form-control check_req" value="{{ request()->route('id') ? $get_data->work_center_name : ''}}"  autocomplete="off" required>  
	          </div>
	         </div>
			 </div>	 
			  <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			    <label for="fname" class="font-weight-bold mb-2">Cost Center <i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i> </label>
               </div>
	         </div>
				
			 <div class="col-md-4">
              <div class="position-relative form-group">
                     <select name="cost_center" id="cost_center" class="form-control check_req" autocomplete="off" required>
					 <option value=""> </option>
					 @foreach($cost_center as $cost_c)
					 <option {{ $get_data->cost_center == $cost_c->id ? 'selected' : '' }} value="{{ $cost_c->id }}">
						 {{ $cost_c->cost_center_code }} - {{ $cost_c->cost_center_name }}
					 </option>
				 @endforeach
				 
						
                      </select>
                   </div>
               </div>

			   <div class="col-md-2">
		       <div class="position-relative form-group">
			    <label for="fname" class="font-weight-bold mb-2">Plant<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i> </label>
               </div>
	         </div>
			 <div class="col-md-4">
				<select class="form-control" name="plant" id="plant_id">
				   <option value=""> </option>
				     	@foreach($plant as $key => $plant_data)
							<option value="{{ $plant_data->id }}" {{ $get_data->plant_id == $plant_data->id ? 'selected' : '' }}>
								{{ $plant_data->plant_code }} - {{ $plant_data->plant_name }}
							</option>
						@endforeach
			    </select>
			</div>

				
	     
				</div>  
				<div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			    <label for="fname" class="font-weight-bold mb-2">Operation Hour From:<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i> </label>
               </div>
	         </div>
			 <div class="col-md-4">
		        <div class="position-relative form-group">
				   <input  placeholder="" name="operation_hour" id="operation_hour" type="time" class="form-control" value="{{ request()->route('id') ? $get_data->operation_hour : ''}}"  autocomplete="off" required onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)"> 
	          </div> 
	         </div>
			 
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			    <label for="fname" class="font-weight-bold mb-2">To:<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i> </label>
               </div>
	         </div>
				<div class="col-md-4">
				<div class="position-relative form-group"> 
				<input name="to_hour" id="to_hour" placeholder="" type="time" class="form-control check_req" value="{{ request()->route('id') ? $get_data->to_hour : ''}}"  autocomplete="off" required onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)">  
				</div>
			  </div>
			  </div>
			  
			  <div class="row">
			  <div class="col-md-2">
					<div class="position-relative form-group">
						<label class="font-weight-bold mb-2" for="" class=""> Status :<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
					</div>
				</div>  
				<div class="col-md-4"> 
				<div class="position-relative form-group">
					<select class="mb-2 form-control check_req" name="status" id="status" required>  
					@if(request()->route('id')) 												
						<option></option>
						<option {{ $get_data->status == 'Active' ? 'selected' : '' }} value ="Active">Active</option>
						<option {{ $get_data->status == 'Inactive' ? 'selected' : '' }} value ="Inactive">Inactive</option>
						@else 
						<option></option>
						<option value ="Active">Active</option>
						<option value ="Inactive">Inactive</option>  
						@endif	 
					</select>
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
		   <th  id="um" style="min-width: 130px; text-align: center;"> Unit Per Hour</th>
		   
		   <th style="min-width:140px; text-align: center;">Cost</th>  
		   <th id="del"> </th>       
		 </tr>
	    </thead>

		<tbody class="tbody_dynmic" id="dynmic_row">
		@foreach($work_center_item_description_details as $keys=> $details)
		 <tr id="row_{{$keys}}">
		  <td style="" id="servicelabour_{{$keys}}" > 
		     <input autocomplete="off" value="{{$details->item_description}}" required  id="item_description_{{$keys}}" type="text" name="item_description[]" class="form-control item_description"> 
		  </td>

		  <td id="unite_per_houre_{{$keys}}">
		   <input autocomplete="off" value="{{$details->unite_per_hour}}" required  id="unite_per_hour_{{$keys}}" type="text" name="unite_per_hour[]" class="form-control unite_per_hour" > 
		  </td> 
 
		  <td id="serviceamount_{{$keys}}">  
		   <input autocomplete="off" value="{{$details->item_description_cost}}"  id="item_description_cost_0" type="text" name="item_description_cost[]" class="form-control item_description_cost" required=""> 
		  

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
		   <th id="mt" style="min-width:130px; text-align: center;">Operation</th>
		   <th  id="um" style="min-width:380px; text-align: center;">Operation Description</th>
		      <th id="del"> </th>       
		 </tr>
	    </thead>
							 
		<tbody id="dynmic_row1">
			@foreach($work_center_opration_details as $key=> $detail)
		 <tr id="row1_{{$key}}">
		  <td style="" id="sparepart_{{$key}}" > 
		   <input autocomplete="off" value="{{$detail->operation}}"  id="operation_{{$key}}" type="text" name="operation[]" class="form-control operation" required="" >

		  
		  </td> 

		  <td id="qitem_{{$key}}"> 
		   <input autocomplete="off" value="{{$detail->operation_description}}"  id="operation_description_{{$key}}" type="text" name="operation_description[]" class="form-control operation_description" required="" >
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
		 <input value="{{$k}}" id="labuer_and_service2" type="hidden" name="" class="form-control" autocomplete="off">
 
		</tbody> 
       </table>
		<td>
			<button type="button" class="btn btn-primary font-weight-bold text-white addRow1">
			<i class="fa fa-plus  text-white " aria-hidden="true" ></i> ADD</button>
		</td>
      </div>
        </section>
		 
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
			<a href="{{route('work_center_list')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Cancel</a> 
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
     $('#operation_0').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
     $('#cost_center').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
     $('#plant_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
     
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
  
	jq('.tbody_dynmic').delegate('.item_description_cost','focusout',function(){
		   
        var tr=jq(this).parent().parent();
        var unite_per_hour_time=tr.find('.item_description_cost').val();
      //  var rate_amounts=tr.find('.rate').val();
	    var value=tr.find('.rowm').val();
        var dtotal=0; 
		  
			/* Getting total */  

			if(unite_per_hour_time==''){ 
			reset_value();
			function reset_value(){
		      tr.find('.item_description_cost').val('');  
			  tr.find('.item_description_cost_text').text(''); 
		     }
	    }
		  
			/* Getting total */ 

    	   var total=(unite_per_hour_time);
		   var total_value1 = total.toLocaleString(
					undefined, 
					{ minimumFractionDigits: 2 }
					);

            tr.find('.item_description_cost_text').text(total_value1);
            tr.find('.item_description_cost').val(total);  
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
		'<td style="width: 15%;" id="servicelabour_'+value+'"> <input autocomplete="off" value="" required  id="item_description_'+value+'" type="text" name="item_description[]" class="form-control item_description"> </td>'+

		'<td id="unite_per_houre_'+value+'"> <input autocomplete="off" value=""  id="unite_per_hour_'+value+'" required type="text" name="unite_per_hour[]" class="form-control unite_per_hour" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)"></td>'+
  
		' <td id="serviceamount_'+value+'"> <input autocomplete="off" value=""  id="item_description_cost_'+value+'" type="text" name="item_description_cost[]" class="form-control item_description_cost" required="" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)">   </td>'+

		' <td><button type="button" class="btn btn-danger font-weight-bold " onclick="deleteRow(this,'+value+')"><i class="fa fa-trash" aria-hidden="true" ></i></button></td>'+
		'</tr>';
		jq('#dynmic_row').append(tr);
		 
		
		}


   var inc2='';
    var inc2=$('#labuer_and_service2').val();
	var i=inc2;
    jq('.addRow1').on('click',function(){
		i++;
        addRow1(i);
    }); 

	 
	 
		
		 function addRow1(value){
	 
		var tr='<tr id="row1_'+value+'">'+
		 '<td style="" id="sparepart_'+value+'" > <input autocomplete="off" value=""  id="operation_'+value+'" type="text" name="operation[]" class="form-control operation" required=""></td>'+

		  '<td id="qitem_'+value+'"> <input autocomplete="off" value=""  id="operation_description_'+value+'" type="text" name="operation_description[]" class="form-control operation_description" required="">  </td>'+

		  
		' <td><button type="button" class="btn btn-danger font-weight-bold " onclick="deleteRow1(this,'+value+')"><i class="fa fa-trash" aria-hidden="true" ></i></button></td>'+
		'</tr>';
		jq('#dynmic_row1').append(tr); 
		 
		}
	 
    	
    }); 

	<!--total calculation-->
    function calculate1(){
	
	  var ftotal=0;
	  var fitem_description_cost=0;
	   var final_spare_total=0; 
	  var final_service_total=0; 
	  var final_total=0;  
   
				<!-- total calculation-->
				 setTimeout(function(){
                        
                   jq('.item_description_cost').each(function() {
                   var item_description_cost=jq(this).val()-0;
			       fitem_description_cost+=item_description_cost;
			 
                     });
              var item_description_cost_value = fitem_description_cost.toLocaleString(
 
                     undefined, 
                     { minimumFractionDigits: 2 }
                      );
					   document.getElementById("item_description_total").innerHTML  = item_description_cost_value;
                    document.getElementById("item_description_totali").value = fitem_description_cost;
           
                }, 200);   
 
				 
    } 
  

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