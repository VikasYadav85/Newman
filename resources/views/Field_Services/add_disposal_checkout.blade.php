
@include('theme_layout/header')
@include('theme_layout/nav')

<div class="app-main__outer"> 
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	 
	 <div>  
			{{ request()->route('id') ? 'Add ' : 'Add ' }} 
			Disposal CheckOut 
	 </div>
	</div>      <!--page-title-heading-->
                            
	 <div class="page-title-actions"> 
         <div class="d-inline-block dropdown">
		  <a id="back" class="mt-3 btn btn-primary btn-lg text-white"> <i class="fa fa-arrow-left fa-w-20 text-white"></i> Back</a>
		 </div>  
    </div>  
   </div>      <!--page-title-wrapper-->
  </div>         <!--app-page-title-->         
					 
  <div class="tab-content"> 
   <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
	<div class="main-card mb-3 card">
	 <div class="card-body"><h5 class="card-title"></h5> 
	 
	 <form id="form" class="" onsubmit="return checkForm(this);" action="{{ route('disposal_check_out_store') }}"   method="post"  enctype="multipart/form-data">
			{{ csrf_field() }}
				 
		 <div class="form-row">  
			 

				<div class="col-md-4">
		       <div class="position-relative form-group">
			    <label for="disposal_request_no" class="font-weight-bold mb-2">Disposal Request No.</label>
				@if(request()->route('id'))
				<select type="text" id="disposal_request_no" name="disposal_request_no" class="form-control" >
			 
			  @foreach($get_asset_all as $material_name)
			<option {{ $material_name->id==request()->route('id')? 'selected':''}}  value ="{{$material_name->id}}">{{$material_name->disposal_request_no}}</option>
			@endforeach
			 </select>
				@else
                 <select type="text" id="disposal_request_no" name="disposal_request_no" class="form-control" >
			 <option value=""></option>
			  @foreach($get_asset_all as $material_name)
			<option value ="{{$material_name->id}}">{{$material_name->disposal_request_no}}</option>
			@endforeach
			 </select>
			@endif
	          </div>
	         </div>
		 	  
			  <div class="col-md-4">
		       <div class="position-relative form-group">
			    <label for="disposal_request_date" class="font-weight-bold mb-2">Disposal Request Date<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
                <input name="disposal_request_date" id="disposal_request_date" placeholder="" type="date"  readonly class="form-control" value="{{ request()->route('id') ? $get_data->disposal_request_date : '' }}" autocomplete="off" required>
	          </div>
	         </div>
			 	 
		      <div class="col-md-4"> 
			   <div class="position-relative form-group">
				<label  class="font-weight-bold mb-2" for="" class="">Requested By<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i>  </label>
				<input   name="requested_by" id="requested_by" readonly value="{{ request()->route('id') ? $get_data->first_name : '' }} "   type="text" class="form-control" autocomplete="off" > 
				<input name="requested_by" id="requested_by"   type="hidden" class="form-control" value="{{$login_user->id}} " readonly autocomplete="off" required> 
			   
			   </div> 
			  </div> 
			  <div class="col-md-4">
		       <div class="position-relative form-group">
			    <label for="entered_by" class="font-weight-bold mb-2">Entered By<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label> 
                <input name="" id="" placeholder="" type="text" readonly  class="form-control" value="{{$login_user->first_name}} - {{$login_user->last_name}}" autocomplete="off" required>
				<input name="entered_by" id="entered_by"   type="hidden" class="form-control" value="{{$login_user->id}} " readonly autocomplete="off" required> 
	          </div>
	         </div> 
			 
			 <div class="col-md-4">
		       <div class="position-relative form-group">
			    <label for="entered_date" class="font-weight-bold mb-2">Entered Date<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label> 
                <input name="entered_date" id="entered_date" placeholder="" type="date"   class="form-control" value="  " autocomplete="off" required>
	          </div>
	         </div> 
			 
			 <div class="col-md-4">
		       <div class="position-relative form-group">
			    <label for="disposal_remark" class="font-weight-bold mb-2">Disposal Note<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label> 
                <input name="disposal_remark" id="disposal_remark"   type="text" class="form-control" value="{{ request()->route('id') ? $get_data->disposal_remark : '' }} " readonly autocomplete="off" required>
				
	          </div>
	         </div>
			  
		     </div>
			 
	 <section> 
	   
	<div class="panel panel-footer" style="    overflow-x: auto; width: 100%;" >
       <table class="table table-bordered" id="myTable" style="width:100%;">
        <thead>
		 <tr>
		 <th style="min-width:350px; text-align: center;">Asset</th>
		   <th style="min-width: 190px; text-align: center;">Asset Tag No</th>
		   
			<th style="min-width: 190px; text-align: center;">Age of Asset (Month)</th>
			<th style="min-width: 190px; text-align: left;">Expected Disposal Date</th>
			<th style="min-width: 190px; text-align: left;">Disposal Check Out Date</th>
			<th style="min-width: 300px; text-align: left;">Disponsal Note</th>
			  
			<th>  </th> 
		 </tr>
		</thead>     
							
		<tbody id="dynmic_row">
		@if(request()->route('id'))
		@foreach($get_data_details as $key=> $details)
		 <tr id="row_{{$key}}">
			<td style="width: 30%;" id="mitem_1" > 
			  <input  placeholder=" " type="text" required id="" value="{{$details->asset_code}} - {{$details->asset_description}}" name="" class="form-control mat1 material_sumo mat_sumo " readonly> 
			  <input  placeholder="{{$key}}" type="hidden" required id="orderget_material_{{$key}}" value="{{$details->asset_id}}" name="asset_m[]" class="form-control mat1 material_sumo mat_sumo order_material" readonly>
				 			    
				  
			</td>
							
			<td id="uitem_1" style="width: 10%;">
			<input readonly id="asset_tag_1" name="asset_tag[]" type="text" class="form-control" value="{{$details->asset_tag_no}}"> 
			 
			</td> 
									
			<td id="qitem_1"> 
			<input readonly value="{{$details->age_of_asset}}"  id="asset_of_age_1" type="text" name="asset_of_age[]" class="form-control " autocomplete="off" required="" >
			</td>
			<td id="pitem_1">
			 
			<input readonly value="{{$details->expected_disposal_date}}" autocomplete="off"  id=" " type="text" name="date_of_purchase[]" class="form-control price">
					 
			</td>
		 				@php $dates= date('Y-m-d', strtotime($details->expected_disposal_date)); @endphp
						 
			<td id="vitem_1" >  
			<input value="" min="$dates" id="net_book_v_1" type="date" name="check_out_date[]" class="form-control " required  autocomplete="off">  
			</td>
			
			 <td id="condition_codes_1" > 
			   
				<input type="text" id="get_condition_code_1" name="disposal_check_out_note[]" class="form-control" required="" >
			  
			</td> 
								
			<td> 
			<button type="button" class="btn btn-danger font-weight-bold "  onclick="deleteRow(this,{{$key}})"><i class="fa fa-trash" aria-hidden="true" ></i></button>
			</td> 
		 </tr>
		 @endforeach
		 @endif
		</tbody>
       </table>
			 
	  </div>       <!--panel panel-footer-->
		</section>
			  
        @if(request()->route('id'))
		
        <input name="updated_id" id="updated_id" placeholder="" type="hidden"   value="{{ request()->route('id') ? $get_data->id : '' }}" >
        @endif


	   <div class="full-width-box text-center">
			@if(request()->route('id'))
			<button id="submit" name="btnsubmit" class="mt-3 btn btn-primary btn-lg">Save</button> 
			@else
			<button id="submit" name="btnsubmit" class="mt-3 btn btn-primary btn-lg">Save</button> 
			@endif
			<a href="{{route('asset_disposal_checkout_list')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Cancel</a> 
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
	
	  function checkForm(form)
			{ 
		form.btnsubmit.disabled = true;
		return true;
			}
     
   jq(document).ready(function(){
 $('#invoice_date').val(new Date().toJSON().slice(0,10));
	   jq("#back").click(function(){
		   window.history.back();
	   }) 
			 
	$('#disposal_request_no').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
			 
		/*  $("#disposal_request_no").change(function(){
		var disposal_request_no = jq('#disposal_request_no').val();
		 
		if(disposal_request_no!=''){
		    disposal_request_no_data(disposal_request_no); 
			disposal_req_no_det(disposal_request_no);
		}else{
			$('#disposal_request_date').val(''); 
			$('#requested_by').val(''); 
			$('#requested_date').val(''); 
			$('#disposal_note').val(''); 
		}		
     });
	 
	 
	function disposal_request_no_data(disposal_request_no){ 
	  jq.ajax({
	   url: "{{ URL('disposal_request_no_data/') }}"+"/" +disposal_request_no,       
	   type:"GET", 
	   success:function(respons)
	   {  
		 if(respons)
		 { 
		 var json = JSON.parse(respons); 
		 $('#disposal_request_date').val(json.disposal_request_date); 
		 $('#requested_by').val(json.first_name +' - '+ json.last_name); 
		 $('#requested_date').val(json.requested_date); 
		 $('#disposal_note').val(json.disposal_remark);  
		 }
	   }
	}); 
  } 
  
  function disposal_req_no_det(disposal_request_no){ 
	  jq.ajax({
	   url: "{{ URL('disposal_req_no_det/') }}"+"/" +disposal_request_no,       
	   type:"GET", 
	   success:function(respons)
	   {  
	  // alert(respons);
		 if(respons)   
		 { 
		 var json = JSON.parse(respons); 
		 $('#disposal_request_date').val(json.disposal_request_date); 
		 $('#requested_by').val(json.first_name +' - '+ json.last_name); 
		 $('#requested_date').val(json.requested_date); 
		 $('#disposal_note').val(json.disposal_remark);  
		 }
	   }
	}); 
  } */ 
      $("#disposal_request_no").change(function(){
    var customer_type = jq('#customer_type').val();
 
    var disposal_request_no = jq('#disposal_request_no').val();
     
	// alert(disposal_request_no);
	if(disposal_request_no != '')
	{  
	  location.replace("{{ URL('add_disposal_checkout/') }}"+"/"+disposal_request_no);    	
	}
	  
    });
   
   $(function(){
    var dates = jq('#asset_of_age_1').val(); 
     
    // or instead:
    // var maxDate = dtToday.toISOString().substr(0, 10);

   // alert(dates);
    $('#txtDate').attr('min', dates);
}); 
  
 });	 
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
	 
		}
}  
		
</script>	
       

