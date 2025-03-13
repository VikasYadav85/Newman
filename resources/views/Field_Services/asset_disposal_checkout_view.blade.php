
@include('theme_layout/header')
@include('theme_layout/nav')

<div class="app-main__outer"> 
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	 
	 <div>  
			 
			Disposal CheckOut View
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
	 
	 
				 
		 <div class="form-row">  
			 

				<div class="col-md-4">
		       <div class="position-relative form-group">
			    <label for="disposal_request_no" class="font-weight-bold mb-2">Disposal Request No.</label>
				 
				<input type="text" id="disposal_request_no" value="{{$get_data->disposal_request_no}}" name="disposal_request_no" class="form-control" readonly>
			 
			 
	          </div>
	         </div>
		 	  
			  <div class="col-md-4">
		       <div class="position-relative form-group">
			    <label for="disposal_request_date" class="font-weight-bold mb-2">Disposal Request Date</label>
                <input name="disposal_request_date" id="disposal_request_date" placeholder="" type=""  readonly class="form-control" value="{{ request()->route('id') ? date('d-m-Y',strtotime($get_data->disposal_request_date)) : '' }}" autocomplete="off" required>
	          </div>
	         </div>
			 
		      <div class="col-md-4"> 
			   <div class="position-relative form-group">
				<label  class="font-weight-bold mb-2" for="" class="">Requested By  </label>
				<input   name="requested_by" id="requested_by" readonly value="{{ request()->route('id') ? $get_data->user_n2 : '' }} "   type="text" class="form-control" autocomplete="off" >  
			   </div> 
			  </div> 
			  
			  <div class="col-md-4">
		       <div class="position-relative form-group">
			    <label for="entered_by" class="font-weight-bold mb-2">Entered By</label> 
                <input name="" id="" placeholder="" type="text" readonly  class="form-control" value="{{$get_data->user_n1}} {{$get_data->user_n22}}" autocomplete="off" required> 
	          </div>
	         </div> 
			 
			 <div class="col-md-4">
		       <div class="position-relative form-group">
			    <label for="entered_date" class="font-weight-bold mb-2">Entered Date</label> 
                <input name="entered_date" id="entered_date" placeholder="" type=""   class="form-control" value="{{date('d-m-Y',strtotime($get_data->entered_date))}}  " readonly autocomplete="off" required>
	          </div>
	         </div> 
			 
			 <div class="col-md-4">
		       <div class="position-relative form-group">
			    <label for="disposal_remark" class="font-weight-bold mb-2">Disposal Note</label> 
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
			<th style="min-width: 500px; text-align: left;">Disponsal Note</th>
			   
		 </tr>
		</thead>     
							
		<tbody id="dynmic_row">
		@if(request()->route('id'))
		@foreach($get_details as $key=> $details)
		 <tr id="row_{{$key}}">
			<td style="width: 30%;" id="mitem_1" > 
			  <input  placeholder=" " type="text" required id="" value="{{$details->asset_code}} - {{$details->asset_description}}" name="" class="form-control mat1 material_sumo mat_sumo " readonly>  
			</td>
							
			<td id="uitem_1" style="width: 10%;">
			<input readonly id="asset_tag_1" name="asset_tag[]" type="text" class="form-control" value="{{$details->asset_tag_no}}"> 
			 
			</td> 
									
			<td id="qitem_1"> 
			<input readonly value="{{$details->age_of_asset}}"  id="asset_of_age_1" type="text" name="asset_of_age[]" class="form-control " autocomplete="off" required="" >
			</td>
			<td id="pitem_1">
			 
			<input readonly value="{{date('d-m-Y',strtotime($details->date_of_purchase))}}" autocomplete="off"  id=" " type="text" name="date_of_purchase[]" class="form-control price">
					 
			</td>
		 				@php $dates= date('Y-m-d', strtotime($details->expected_disposal_date)); @endphp
						 
			<td id="vitem_1" >  
			<input min="$dates" id="net_book_v_1" value="{{date('d-m-Y',strtotime($details->check_out_date))}}" type="" name="check_out_date[]" class="form-control " required  autocomplete="off" readonly>  
			</td>
			
			 <td id="condition_codes_1" > 
			   
				<input type="text" id="get_condition_code_1" value="{{$details->disposal_check_out_note}}" name="disposal_check_out_note[]" class="form-control" required="" readonly>
			  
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
       

