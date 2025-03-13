
@include('theme_layout/header')
@include('theme_layout/nav')
@php
	$row1 = date("d M Y H:i:s", strtotime($get_data->approved_date));
	$row2 = date("d M Y H:i:s ", strtotime($get_data->cancel_date));
	@endphp
<div class="app-main__outer">
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper"> 
    <div class="page-title-heading"> 
       
      Advance Payment View
    </div>   <!--page-title-heading-->
    <div class="page-title-actions"> 
	 <div class="d-inline-block dropdown">
	  <a id="back" class="mt-3 btn btn-primary btn-lg text-white"> 
	  <i class="fa fa-arrow-left fa-w-20 text-white"></i> Back</a> 
	  @if($get_data->status=="pending")  
	   <div class="dropdown d-inline-block">
		  <button style="margin: 24px 0px 0px 5px;
		   padding: 6px;" type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 dropdown-toggle btn btn-primary">Action </button>
			<div   class="dropdown-menu dropdown">
			 <div class="grid-menu grid-menu-3col">
				 <div class="no-gutters row">
				   <div class="col-sm-6 col-xl-6"> 
					<a href="{{ URL::to('finance_advance_payment_approval/'.$get_data->id)}}" id="approved" class="btn-icon-vertical btn-transition btn btn-outline-success"><i class="pe-7s-check btn-icon-wrapper"> </i>Approve</a>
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
	 
  <!--  <div class="page-title-actions"> 
     <div class="d-inline-block dropdown">
      <a href="{{route('company_expenses_list')}}" class="mt-3 btn btn-primary btn-lg text-white"> 
      <i class="fa fa-arrow-left fa-w-20"></i> Back</a>
     </div> 
    </div>    --> 
   </div>    <!--page-title-wrapper-->
  </div>     <!--app-page-title-->      
           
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
		  
		  <form id="" class="" action="{{ route('cancel_finance_advance_payment') }}" method="post">
			{{ csrf_field() }}
		   <div class="form-row">
            <div class="col-md-12">
             <div class="position-relative form-group">
			 <input type="hidden" value="{{request()->route('id')}}" id="adv_id" name="adv_id">
			  <label for="region_name" class="ml-2 font-weight-bold">Please Enter Rejection Reason</label>
			  <Textarea maxlength="120" name="reason_name" id="reason_name" required placeholder="" type="text" value="" class="form-control"></Textarea>
			  
			 </div>      <!--position-relative form-group-->
            </div>      <!--col-md-12-->
           </div> 
       	   
		   <!--form-row-->
		   								
		   <div class="form-row">
            <div class="col-md-5"></div> 
			
			<button href=" " id="submit"   class="mt-3 btn btn-primary btn-lg">Save</button>
										 
			<div class="col-md-0.5"></div>
			
			<a href=" " class="mt-3 btn btn-danger  btn-lg">Cancel</a>
			
		   </div>      <!--form-row-->
		  </form>	
		  </div>	       <!--container-->
                  <!--end  region form-->   										 
         </div>      <!--modal-body-->
        </div>      <!--modal-content-->
       </div>      <!--modal-dialog mt-5-->
      </div >      <!--modal fade mt-5-->
                   
			<!--end reson -->	
       <form class="">
        <div class="form-row">
         <div class="col-md-4">
          <div class="position-relative form-group">
           <label class="font-weight-bold mb-2" for="expense_no" class="">Advance Payment Code</label>
           <input maxlength="20"name="expense_no" id="expense_no" value="{{$get_data->fin_advance_paym_code}}" type="text" class="form-control" autocomplete="off" readonly>
           <input name="updated_id" id="updated_id" value="{{ request()->route('id') }}" type="hidden" autocomplete="off">
          </div>    <!--position-relative form-group-->
         </div>
			 
         <div class="col-md-4">
          <div class="position-relative form-group ">
            <label class="font-weight-bold mb-2" for="warehouse" class="">Vender</label>
            <input class="mb-2 form-control" name="warehouse_id" id="warehouse_id"  value="{{$get_data->supplier_code}} - {{$get_data->supplier_name}}" readonly> 
          </div>     <!--position-relative form-group-->
         </div>

         <div class="col-md-4"> 
          <div class="position-relative form-group">
           <label class="font-weight-bold mb-2" for="expense_type" class="">Paid By</label>
           <input class="mb-2 form-control" name="expense_type" id="expense_type"  value="{{$get_data->gl_code}} - {{$get_data->gl_name}}" readonly > 
          </div>       <!--position-relative form-group-->
         </div> 

         <div class="col-md-4">
		      <div class="position-relative form-group">
		       <label class="font-weight-bold mb-2" for="cost_center_id" class=""> Cost Center<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		      <input type="text" id="cost_center_id" name="cost_center_id" class="mb-2 form-control" readonly  value ="{{$get_data->cost_center_code}} - {{$get_data->cost_center_name}}" >
			   </div>
	    	</div>
   
		 <div class="col-md-4">
		  <div class="position-relative form-group">
		   <label class="font-weight-bold mb-2" for="expense_date" class=""> Date</label>
		   <input  maxlength="120" name="expense_date" id="expense_date" placeholder="" type="date" class="form-control" value="{{ request()->route('id') ? $get_data->adv_date : '' }}" autocomplete="off" readonly>
		  </div>     <!--position-relative form-group-->
		 </div>	
		 
		 <div class="col-md-4">
          <div class="position-relative form-group">
           <label  class="font-weight-bold mb-2" for="expense_amt" class="">Advance Amount</label>
           <input maxlength="8" name="expense_amt" id="expense_amt" value="{{ request()->route('id') ? $get_data->adv_amount : ''}}"  type="text" class="form-control" autocomplete="off" readonly>
          </div>    <!--position-relative form-group--> 
         </div> 

         <div class="col-md-4">
          <div class="position-relative form-group">
           <label  class="font-weight-bold mb-2" for="expense_amt" class="">Entered By</label>
           <input maxlength="8" name="expense_amt" id="expense_amt" value="{{ $get_data->u_name}}"  type="text" class="form-control" autocomplete="off" readonly>
          </div>    <!--position-relative form-group--> 
         </div> 


         @if($get_data->approved_by > 0) 
         <div class="col-md-4">
          <div class="position-relative form-group">
           <label  class="font-weight-bold mb-2" for="expense_amt" class=""> Approved By</label>
           <input maxlength="8" name="expense_amt" id="expense_amt" value="{{ request()->route('id') ? $get_data->first_name : ''}}"  type="text" class="form-control" autocomplete="off" readonly>
          </div>    <!--position-relative form-group--> 
         </div> 
         <div class="col-md-4">
          <div class="position-relative form-group">
           <label  class="font-weight-bold mb-2" for="expense_amt" class=""> Approved Date</label>
           <input maxlength="8" name="expense_amt" id="expense_amt" value="{{ request()->route('id') ? $row1 : ''}}"  type="text" class="form-control" autocomplete="off" readonly>
          </div>    <!--position-relative form-group--> 
         </div> 
         @endif
    @if($get_data->cancel_by > 0)

         <div class="col-md-4">
          <div class="position-relative form-group">
           <label  class="font-weight-bold mb-2" for="expense_amt" class=""> Rejected Reason</label>
           <input maxlength="8" name="expense_amt" id="expense_amt" value="{{ request()->route('id') ? $get_data->rejected_reason : ''}}"  type="text" class="form-control" autocomplete="off" readonly>
          </div>    <!--position-relative form-group--> 
         </div> 

         <div class="col-md-4">
          <div class="position-relative form-group">
           <label  class="font-weight-bold mb-2" for="expense_amt" class=""> Cancel By</label>
           <input maxlength="8" name="expense_amt" id="expense_amt" value="{{ request()->route('id') ? $get_data->user_name : ''}}"  type="text" class="form-control" autocomplete="off" readonly>
          </div>    <!--position-relative form-group--> 
         </div> 
         <div class="col-md-4">
          <div class="position-relative form-group">
           <label  class="font-weight-bold mb-2" for="expense_amt" class=""> Cancel Date</label>
           <input maxlength="8" name="expense_amt" id="expense_amt" value="{{ request()->route('id') ? $row2 : ''}}"  type="text" class="form-control" autocomplete="off" readonly>
          </div>    <!--position-relative form-group--> 
         </div> 
    @endif
		 <div class="col-md-4"> 
          <div class="position-relative form-group">
           <label  class="font-weight-bold mb-2" for="expense_amt" class="">Comment </label>
           <input required maxlength="8" name="comment" id="comment" value="{{ request()->route('id') ? $get_data->comment : ''}}"  type="text" class="form-control" autocomplete="off" readonly>
          </div>    <!--position-relative form-group-->
         </div> 
        </div>    <!-- form row-->
                
       </form> 
      </div>     <!--card-body-->
    </div>    <!--main-card mb-3 card-->
   </div>
  </div>   <!--tab-content-->
 </div>     <!--app-main__inner-->
@include('theme_layout/footer')
<script>
    var jq = $.noConflict();
   jq(document).ready(function(){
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

			});
</script> 
              