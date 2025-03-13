
@include('theme_layout/header')
@include('theme_layout/nav')
@php
	$row1 = date("d-m-Y", strtotime($get_data->check_out_date));
    $row2 = date("d-m-Y", strtotime($get_data->return_date));
    $row3 = date("d-m-Y", strtotime($get_data->entered_date)); 
	$row4 = date("d-m-Y", strtotime($get_data->cancel_date));
    $row5 = date("d-m-Y", strtotime($get_data->approved_date)); 
@endphp
<div class="app-main__outer"> 
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	 
	 <div>  
			 
			Send For Repair View
	 </div>
	</div>      <!--page-title-heading-->
                            
	 <div class="page-title-actions"> 
         <div class="d-inline-block dropdown">
		  <a id="back" class="mt-3 btn btn-primary btn-lg text-white"> <i class="fa fa-arrow-left fa-w-20 text-white"></i> Back</a>
		    @if($get_data->status=="Pending")  
	   <div class="dropdown d-inline-block">
		  <button style="margin: 24px 0px 0px 5px;
		   padding: 6px;" type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 dropdown-toggle btn btn-primary">Action </button>
			<div   class="dropdown-menu dropdown">
			 <div class="grid-menu grid-menu-3col">
				 <div class="no-gutters row">
				   <div class="col-sm-6 col-xl-6"> 
					<a href="{{ URL::to('send_for_repair_approved/'.$get_data->id)}}" id="approved" class="btn-icon-vertical btn-transition btn btn-outline-success"><i class="pe-7s-check btn-icon-wrapper"> </i>Approve</a>
					 </div> 
           <div class="col-sm-6 col-xl-6">
              <button data-toggle="modal" data-target="#myModal" id="cancel" class="btn-icon-vertical btn-transition btn btn-outline-danger"><i class="pe-7s-close-circle btn-icon-wrapper"> </i> Rejected </button>
              </div>
		   </div>
			</div>
			 </div> 
	   </div>     <!--ropdown-menu-xl rm-pointers dropdown-menu dropdown-menu-right--> 
		@endif
		 </div>  
    </div>  
   </div>      <!--page-title-wrapper-->
  </div>         <!--app-page-title-->         
					 
  <div class="tab-content"> 
   <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
	<div class="main-card mb-3 card">
	 <div class="card-body">

	   <!--start reson-->					
	  <div class="modal fade mt-5"  id="myModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" >
       <div class="modal-dialog mt-5 "  role="document">
        <div class="modal-content " >
         <div class="modal-header">
          
          <h5 class="modal-title" id="exampleModalLabel">Reason</h5>
		  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
         
		 </div>      <!--modal-header-->
		 
		 <div class="modal-body" id=""> 
	 <!--start region form-->
                                
		  <div class="container" id="region_body_id">
		  
		  <form id="" class="" action="{{ route('rejected_send_for_repair') }}" method="post">
			{{ csrf_field() }}   
		   <div class="form-row">
            <div class="col-md-12">
             <div class="position-relative form-group">
			 <input type="hidden" value="{{request()->route('id')}}" id="load_id" name="load_id">
			  <label for="region_name" class="ml-2 font-weight-bold">Write Reason For Rejected</label>
			  <Textarea maxlength="120" name="reason_name" id="reason_name" required placeholder="" type="text" value="" class="form-control"></Textarea>
			  	 </div>      <!--position-relative form-group-->
            </div>      <!--col-md-12-->
           </div>        	   
		   <!--form-row-->		   								
		    <center>
            <div class="col-md-5"></div> 
			
			<button href=" " id="submit"  class="mt-3 btn btn-primary btn-lg">Save</button>
										 
			<div class="col-md-0.5"></div>
			
			<a href=" " class="mt-3 btn btn-danger  btn-lg">Cancel</a>			
		    </center>
		  </form>	
		  </div>	       <!--container-->
                  <!--end  region form-->   										 
         </div>      <!--modal-body-->
        </div>      <!--modal-content-->
       </div>      <!--modal-dialog mt-5-->
      </div >      <!--modal fade mt-5-->                   
			<!--end reson -->	  
	 
	 <h5 class="card-title"></h5> 
	 
	 
				 
		  <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Service No.:</label>
               </div>
	         </div> 
                 <div class="col-md-8">
		        <div class="position-relative form-group">
                <input name="send_for_repair_code" id="send_for_repair_code" placeholder=""   maxlength="25" class="form-control" value="{{$get_data->send_for_repair_code}}" autocomplete="off" required readonly>
                  </div>
            </div>
            </div> 
			 
        <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2"> Asset:</label>
               </div>
	         </div>

                 <div class="col-md-8">
		        <div class="position-relative form-group">
                 <input name="send_for_repair_code" id="send_for_repair_code" placeholder=""   maxlength="25" class="form-control" value="{{$get_data->asset_code}} - {{$get_data->asset_description}}" autocomplete="off" required readonly>
                </div>
            </div>
             </div>

             
            <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Asset Tag No:</label>
               </div>
	         </div> 
                 <div class="col-md-8">
		        <div class="position-relative form-group">
                 <input name="send_for_repair_code" id="send_for_repair_code" placeholder=""   maxlength="25" class="form-control" value="{{$get_data->asset_tag_no}}" autocomplete="off" required readonly>
                  </div>
            </div>
            </div> 

              <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Asset Location:</label>
               </div>
	         </div>
                 <div class="col-md-8">
		        <div class="position-relative form-group">
                <input name="send_for_repair_code" id="send_for_repair_code" placeholder=""   maxlength="25" class="form-control" value="{{$get_data->asset_location_code}} - {{$get_data->location_name}}" autocomplete="off" required readonly>
                  </div>
            </div>
            </div>

             <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Check-Out Date:</label>
               </div>
	         </div>
                 <div class="col-md-8">
		        <div class="position-relative form-group">
                 <input name="send_for_repair_code" id="send_for_repair_code" placeholder=""   maxlength="25" class="form-control" value="{{$row1}}" autocomplete="off" required readonly>
                  </div>
            </div>
            </div>

             <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Requested By:</label>
               </div>
	         </div>
                 <div class="col-md-8">
		        <div class="position-relative form-group">
                 <input name="send_for_repair_code" id="send_for_repair_code" placeholder=""   maxlength="25" class="form-control" value="{{$get_data->requested_by}}" autocomplete="off" required readonly>
                  </div>
            </div>
            </div> 

             <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Service Provider:</label>
               </div>
	         </div>
                 <div class="col-md-8">
		        <div class="position-relative form-group">
                <input name="send_for_repair_code" id="send_for_repair_code" placeholder=""   maxlength="25" class="form-control" value="{{$get_data->supplier_code}} - {{$get_data->supplier_name}}" autocomplete="off" required readonly>
                  </div>
            </div>
            </div>

             <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Quantity:</label>
                </div>
	         </div>
                 <div class="col-md-8">
		       <div class="position-relative form-group"> 
                  	<input autocomplete="off"  type="text" name="quantity" maxlength="15" id="quantity" value="{{$get_data->quantity}}" required class="form-control " onkeypress="return isNumberKey(event)" readonly>
                  </div>
              </div>
             </div> 

             <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Repair Cost:</label>
               </div>
	         </div>
                 <div class="col-md-8">
		        <div class="position-relative form-group">
                <input name="repair_cost" id="repair_cost" placeholder=""   maxlength="25" class="form-control" value="{{$get_data->repair_cost}}" autocomplete="off"  onkeypress="return isNumberKey(event)" readonly>
                  </div>
            </div>
            </div>

             <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Problem Description:</label>
               </div>
	         </div>
                 <div class="col-md-8">
		        <div class="position-relative form-group">
                <input name="description" id="description" placeholder=""   maxlength="25" class="form-control" value="{{$get_data->description}}" autocomplete="off"  required readonly>
                  </div>
            </div>
            </div>

             <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Solution Recommendation:</label>
               </div>
	         </div>
                 <div class="col-md-8">
		        <div class="position-relative form-group">
                <input name="solution_recommendation" id="solution_recommendation" placeholder=""   maxlength="25" class="form-control" value="{{ $get_data->solution_recommendation}}" autocomplete="off" readonly >
                  </div>
            </div>
            </div>

             <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Expected Return Date:</label>
               </div>
	         </div>
           <div class="col-md-8">
		        <div class="position-relative form-group">
                <input name="return_date" id="return_date"   maxlength="25" class="form-control" value="{{$row2}}" autocomplete="off"  readonly>
                  </div>
            </div>
            </div>
           
       <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Entered By:</label>
               </div>
	         </div>
           <div class="col-md-8">
		        <div class="position-relative form-group">
                <input name="" id="" placeholder="" readonly  maxlength="25" class="form-control" value="{{$get_data->first_name}}" autocomplete="off" required>                  
                  </div>
            </div>
            </div>
            
            <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Entered Date:</label>
                    </div>
	             </div>
             <div class="col-md-8">
		     <div class="position-relative form-group">
            <input name="entered_date" id="entered_date" placeholder="" readonly  maxlength="25" class="form-control" value="{{$row3}}" autocomplete="off" required>
              </div>
            </div>
            </div>    

			 <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Status:</label>
                    </div>
	             </div>
             <div class="col-md-8">
		     <div class="position-relative form-group">
            <input name="entered_date" id="entered_date" placeholder="" readonly  maxlength="25" class="form-control" value="{{$get_data->status}}" autocomplete="off" required>
              </div>
            </div>
            </div>  
		@if($get_data->status=='Rejected')
			 <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Rejected By:</label>
                    </div>
	             </div>
             <div class="col-md-8">
		     <div class="position-relative form-group">
            <input name="entered_date" id="entered_date" placeholder="" readonly  maxlength="25" class="form-control" value="{{$get_data->cancel_name}}" autocomplete="off" required>
              </div>
            </div>
            </div>  

			 <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Rejected Date:</label>
                    </div>
	             </div>
             <div class="col-md-8">
		     <div class="position-relative form-group">
            <input name="entered_date" id="entered_date" placeholder="" readonly  maxlength="25" class="form-control" value="{{$row4}}" autocomplete="off" required>
              </div>
            </div>
            </div>  
			 <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Rejected Reason:</label>
                    </div>
	             </div>
             <div class="col-md-8">
		     <div class="position-relative form-group">
            <input name="entered_date" id="entered_date" placeholder="" readonly  maxlength="25" class="form-control" value="{{$get_data->reject_reson}}" autocomplete="off" required>
              </div>
            </div>
            </div>  
	  @endif

	  @if($get_data->status=='Approved')
			 <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Approved By:</label>
                    </div>
	             </div>
             <div class="col-md-8">
		     <div class="position-relative form-group">
            <input name="entered_date" id="entered_date" placeholder="" readonly  maxlength="25" class="form-control" value="{{$get_data->approved_name}}" autocomplete="off" required>
              </div>
            </div>
            </div>  

			 <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Approved Date:</label>
                    </div>
	             </div>
             <div class="col-md-8">
		     <div class="position-relative form-group">
            <input name="entered_date" id="entered_date" placeholder="" readonly  maxlength="25" class="form-control" value="{{$row5}}" autocomplete="off" required>
              </div>
            </div>
            </div>    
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
			 
	 jq("#submit").click(function(){  
		var reason_name = jq('#reason_name').val(); 
        if(reason_name == null || reason_name == ''){
            Swal.fire({
				  icon: 'error',
				  title: 'Please Enter Rejection Reason !', 
				})
        }  
	});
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
       

