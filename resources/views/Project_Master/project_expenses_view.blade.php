 
@include('theme_layout/header')
@include('theme_layout/nav')
	 
<div class="app-main__outer">
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
    <div class="page-title-heading">
	 
	 <div>Project Expenses 
	 </div>
    </div>   <!--page-title-heading-->
		<div class="page-title-actions"> 
	 <div class="d-inline-block dropdown">
	  <a id="back" class="mt-3 btn btn-primary btn-lg text-white"> 
	  <i class="fa fa-arrow-left fa-w-20 text-white"></i> Back</a>

	  @if($get_data->status=="Pending") 
	   
	   <div class="dropdown d-inline-block">
		  <button style="margin: 24px 0px 0px 5px;
		   padding: 6px;" type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 dropdown-toggle btn btn-primary">Action </button>
			<div   class="dropdown-menu dropdown">
			 <div class="grid-menu grid-menu-3col">
				 <div class="no-gutters row">
				   <div class="col-sm-6 col-xl-6">
			  
					<a href="{{ URL::to('project_expenses_approval/'.$get_data->id)}}" id="approved" class="btn-icon-vertical btn-transition btn btn-outline-success"><i class="pe-7s-check btn-icon-wrapper"> </i>Approve</a>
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
	 
   </div>     <!--page-title-wrapper-->
  </div>      <!--app-page-title-->
					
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
		  
		  <form id="" class="" action="{{ route('cancel_project') }}" method="post">
			{{ csrf_field() }}
		   <div class="form-row">
            <div class="col-md-12">
             <div class="position-relative form-group">
			 <input type="hidden" value="{{request()->route('id')}}" id="route_id" name="route_id">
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
      <div class="container"> 
	   <div class="form-row">
	  <div class="col-md-4">
	   <div class="position-relative form-group">
	    <label  class="font-weight-bold" for="project_expense_code" class=""> Expense Code</label>
		 <input maxlength="120"name="project_expense_code" id="project_expense_code" value="{{$get_data->project_expense_code}}"  type="text" autocomplete="off" class="form-control" required readonly > 
	   </div>   <!--position-relative form-group-->
	  </div> 
	 
	  <div class="col-md-4">
	   <div class="position-relative form-group ">
	    <label class="font-weight-bold" for="route" class="">Expense Type</label>
		 <input maxlength="120"name="project_expense_code" id="project_expense_code" value="{{$get_data->expense_code}} - {{$get_data->expense_name}}"  type="text" autocomplete="off" class="form-control" required readonly > 
	   </div>     <!--position-relative form-group-->
	  </div>

	    <div class="col-md-4">
          <div class="position-relative form-group">
         <label class="font-weight-bold mb-2" for="expense_type" class="">Payment GL</label>
		  <input maxlength="120"name="project_expense_code" id="project_expense_code" value="{{$get_data->gl_code}} - {{$get_data->gl_name}}"  type="text" autocomplete="off" class="form-control" required readonly >
         
        </div>    <!--position-relative form-group-->
       </div> 

	  <div class="col-md-4">
          <div class="position-relative form-group">
         <label class="font-weight-bold mb-2" for="expense_type" class="">Project</label>
		   <input maxlength="120"name="project_expense_code" id="project_expense_code" value="{{$get_data->project_no}}-{{$get_data->project_title}}"  type="text" autocomplete="off" class="form-control" required readonly > 
        </div>    <!--position-relative form-group-->
       </div> 
	  
	  <div class="col-md-4">
       <div class="position-relative form-group">
	   
	    <label class="font-weight-bold" for="expense_date" class=""> Expense Date</label>
		<input  maxlength="120" name="expense_date" id="expense_date" placeholder="" type="date" class="form-control" value="{{$get_data->expense_date}}" autocomplete="off" required readonly>
		
	   </div>    <!--position-relative form-group-->
      </div>
	   
	  <div class="col-md-4">
	   <div class="position-relative form-group">
	   
		<label  class="font-weight-bold" for="expense_amount" class=""> Expense Amount</label>
		<input maxlength="15" name="expense_amount" id="expense_amount" value="{{$get_data->expense_amount}}"  type="text" class="form-control" onkeypress="return isNumber(event);" autocomplete="off" required readonly>
		
	   </div>     <!--position-relative form-group-->
	  </div>
  
		 <div class="col-md-4">
          <div class="position-relative form-group">
           <label  class="font-weight-bold mb-2" for="expense_amt" class="">Entered By</label>
           <input maxlength="8" name="expense_amt" id="expense_amt" value="{{ $get_data->enterd_user}}"  type="text" class="form-control" autocomplete="off" readonly>
          </div>    <!--position-relative form-group--> 
         </div> 
	   
	  <div class="col-md-4">
	   <div class="position-relative form-group"> 
		<label class="font-weight-bold" for="comment" class="">Remark</label>
		<input maxlength="20" name="remark" id="remark"  type="text" value="{{$get_data->remark}}"  class="form-control" autocomplete="off" required readonly> 
	   </div>      <!--position-relative form-group-->
	  </div> 

	   <div class="col-md-4">
	   <div class="position-relative form-group"> 
		<label class="font-weight-bold" for="comment" class="">Status</label>
		<input maxlength="20" name="expense_image" id="expense_image"  type="" value="{{ucfirst($get_data->status)}}"  class="form-control" autocomplete="off"  readonly> 
	   </div>      <!--position-relative form-group-->
	  </div>  

         @if($get_data->approved_by > 0)
	   <div class="col-md-4">
		<div class="position-relative form-group">
		  
		<label for="" class="ml-2 font-weight-bold">Approved By</label>
		 
		   <input maxlength="10" name="load_date" id="load_date" placeholder="" type="text" value="{{ucfirst($get_data->first_name)}} {{ucfirst($get_data->last_name)}}" readonly="readonly" class="form-control"> 
		  
	    </div>      <!--position-relative form-group-->
       </div> 
     
	   @php
	    $appr_date = date("d M Y g:i a", strtotime($get_data->approved_date));
	   @endphp	
	   <div class="col-md-4">
		<div class="position-relative form-group">
		  
		<label for="" class="ml-2 font-weight-bold">Approved Date</label>
		 
		   <input maxlength="10" name="load_date" id="load_date" placeholder="" type="text" value="{{$appr_date}}" readonly="readonly" class="form-control"> 
		  
	    </div>      <!--position-relative form-group-->
       </div> 

	   @endif

	   @if($get_data->rejected_by > 0)

	   <div class="col-md-4">
		<div class="position-relative form-group">
		<label for="" class="ml-2 font-weight-bold">Reason For Rejection</label>
		  <input maxlength="10" name="load_date" id="load_date" placeholder="" type="text" value="{{ucfirst($get_data->rejected_reason)}}" readonly="readonly" class="form-control"> 
		 </div>      <!--position-relative form-group-->
       </div> 

	    <div class="col-md-4">
		<div class="position-relative form-group">
		<label for="" class="ml-2 font-weight-bold">Rejected By</label>
		  <input maxlength="10" name="load_date" id="load_date" placeholder="" type="text" value="{{$get_data->canceled_user}}" readonly="readonly" class="form-control"> 
		 </div>      <!--position-relative form-group-->
       </div> 
 
	   @php
	    $cancel_date = date("d M Y g:i a", strtotime($get_data->rejected_date));
	   @endphp	
	   <div class="col-md-4">
		<div class="position-relative form-group">
		  
		  <label for="" class="ml-2 font-weight-bold">Rejection Date</label>
		 
		   <input maxlength="10" name="load_date" id="load_date" placeholder="" type="text" value="{{$cancel_date}}" readonly="readonly" class="form-control"> 
		  
	    </div>      <!--position-relative form-group-->
       </div> 
     @endif
	    <div class="col-md-4">
	   <div class="position-relative form-group"> 
		@if(request()->route('id'))
		<label class="font-weight-bold" for="comment" class="">Upload Document</label>
		  <div class="card col-md-4">
		   <a href="{{ asset('storage/app/public/images/'.$get_data->expense_image) }}" data-lightbox="photos">
		      <img src="{{ asset('storage/app/public/images/'.$get_data->expense_image) }}" width="100" height="100">
			</a>
         </div>
		@else 
		<label class="font-weight-bold" for="comment" class="">Upload Document</label>
		<div class="card col-md-4">
	 	<a href="{{ asset('storage/app/public/images/'.$get_data->expense_image) }}" data-lightbox="photos">
		  <img src="{{ asset('storage/app/public/images/'.$get_data->expense_image) }}" width="100" height="100"> 
		 </a>
         </div>
		 
		@endif 
	   </div>      <!--position-relative form-group-->
	  </div>  

	 
	 </div>        <!--form-row-->
		
      </div>     <!--container-->  
       <br>  <br>
     </div>     <!--card-body-->
    </div>      <!--main-card mb-3 card-->
   </div>     <!--tab-pane tabs-animation fade show active-->
  </div>     <!--tab-content-->
 </div>      <!--app-main__inner-->
 @include('theme_layout/footer')
</div>       <!--app-main__outer-->

   <script>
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
                

