@include('theme_layout/header')
@include('theme_layout/nav')

	@php
	$row11 = date("d M Y H:i:s", strtotime($get_data->approved_date));
	$row22 = date("d M Y H:i:s ", strtotime($get_data->cancel_date));

	  
	@endphp
<style>
.swal2-popup{
	display: grid;
    width: 480px;
    height: 325px; 
    
} 
.parent-div{
	display: flex;
	justify-content: center; 
	align-items: center;
	
}
 .noborders > td {
  border: none;
}

</style>
<div class="app-main__outer"> 
 <div class="app-main__inner">
  <div class="app-page-title">  
   <div class="page-title-wrapper">
    <div class="page-title-heading"> 
      
<div>  
 
Budget Supplement View
@php 
$year='';
$month='';
$performance_chart='';

@endphp
@if(Session::has('year'))
@php 
$year  = Session::get('year');
$month = Session::get('month');
$performance_chart = Session::get('get_data_chart');
@endphp
@endif
</div> 
           </div>
		 <div class="page-title-actions"> 
          <div class="d-inline-block dropdown">
		<a href="{{route('budget_supplement_list')}}" class="mt-3 btn btn-primary btn-lg"> <i class="fa fa-arrow-left fa-w-20"></i> Back</a> 

		 <!-- start in apprval-->	
	  @if($get_data->status=="Pending") 
	   
	   <div class="dropdown d-inline-block">
		  <button style="margin: 24px 0px 0px 5px;
		   padding: 6px;" type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 dropdown-toggle btn btn-primary">Action </button>
			<div   class="dropdown-menu dropdown">
			 <div class="grid-menu grid-menu-3col">
				 <div class="no-gutters row">
				   <div class="col-sm-6 col-xl-6">
			  
					<a href="{{ URL::to('suppliment_approval/'.$get_data->id)}}" id="approved" class="btn-icon-vertical btn-transition btn btn-outline-success"><i class="pe-7s-check btn-icon-wrapper"> </i>Approve</a>
					 </div>
					 
           <div class="col-sm-6 col-xl-6">
              <button data-toggle="modal" data-target="#myModal" id="cancel" class="btn-icon-vertical btn-transition btn btn-outline-danger"><i class="pe-7s-close-circle btn-icon-wrapper"> </i> Rejected </button>
              </div>
		   </div>
			</div>
			 </div> 
	   </div>     <!--ropdown-menu-xl rm-pointers dropdown-menu dropdown-menu-right--> 
		@endif
		 <!-- End in apprval-->	
      </div>
    </div>  
  </div>
</div>    
        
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
		  
		  <form id="" class="" action="{{ route('suppliment_cancel') }}" method="post">
			{{ csrf_field() }}
		   <div class="form-row">
            <div class="col-md-12">
             <div class="position-relative form-group">
			 <input type="hidden" value="{{request()->route('id')}}" id="route_id" name="route_id">
			  <label for="region_name" class="ml-2 font-weight-bold">Please Enter Rejection Reason </label>
			  <Textarea required maxlength="120" name="reason_name" id="reason_name"   placeholder=""  type="text" value="" class="form-control"></Textarea>
			  
			 </div>      <!--position-relative form-group-->
            </div>      <!--col-md-12-->
           </div> 
       	   
		   <!--form-row-->
		   								
		   <div class="form-row">
            <div class="col-md-5"></div> 
			
			<button href=" " id="submit"  class="mt-3 btn btn-primary btn-lg">Save</button>
										 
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


    <form id="" class=""  onsubmit="return checkForm(this);" action="" method="post">
		{{ csrf_field() }}
     <div class="form-row">
      <div class="col-md-4">
       <div class="position-relative form-group">
        <label class="font-weight-bold mb-2" for="budget_code" class="">Budget Supplement Code</label>
          <input maxlength="20"name="budget_supplement_code" id="budget_supplement_code" value="{{$get_data->budget_supplement_code}}" type="text" class="form-control" autocomplete="off" required readonly> 
       </div>   <!--position-relative form-group-->
      </div> 
  	 
	<div class="col-md-4">
	  	<div class="position-relative form-group">
	   	<label class="font-weight-bold ml-2" for="cost_center" class="">Cost Center</label>
		  <input  autocomplete="off"    name="" id="" type="text" class="form-control" 
		 value="{{ucfirst($get_data->cost_center_code)}} - {{ucfirst($get_data->cost_center_name)}}" readonly >  
      	</div>   
	</div> 

	 <div class="col-md-4">
       <label class="font-weight-bold mb-2" >Year</label>
        <input  autocomplete="off"    name="" id="" type="text" class="form-control" 
		 value="{{ucfirst($get_data->year)}} " readonly > 
      </div>  

	<div class="col-md-4">
    <label class="font-weight-bold mb-2">Month</label>
     <input  autocomplete="off"    name="" id="" type="text" class="form-control" 
		 value="{{ucfirst($get_data->month)}} " readonly > 
</div>  
			 
	 <div class="col-md-4">
	  <div class="position-relative form-group">
	   <label class="font-weight-bold ml-2" for="budget_amount" class="">Budget Amount</label>
	   <input onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)" autocomplete="off"   required name="budget_amount" id="budget_amount" type="text" class="form-control" value="{{number_format($get_data->budget_amount,2)}}"  readonly> 	  	     
	  </div>  
	 </div>  
					 
	 <div class="col-md-4">
      <div class="position-relative form-group"><label for="status" class="ml-2 font-weight-bold">Status</label> 
	 <input  autocomplete="off"    name="" id="" type="text" class="form-control" 
		 value="{{ucfirst($get_data->status)}} " readonly >  
	  </div>
     </div>  

	  @if($get_data->approved_by > 0) 
		 
         <div class="col-md-4">
          <div class="position-relative form-group">
           <label  class="font-weight-bold mb-2" for="expense_amt" class=""> Approved By</label>
           <input maxlength="8" name="expense_amt" id="expense_amt" value="{{$get_data->first_name}}"  type="text" class="form-control" autocomplete="off" readonly>
          </div>    <!--position-relative form-group--> 
         </div> 
         <div class="col-md-4">
          <div class="position-relative form-group">
           <label  class="font-weight-bold mb-2" for="expense_amt" class=""> Approved Date</label>
           <input maxlength="8" name="expense_amt" id="expense_amt" value="{{$row11}}"  type="text" class="form-control" autocomplete="off" readonly>
          </div>    <!--position-relative form-group--> 
         </div> 
		 
         @endif
    @if($get_data->cancel_by > 0)
	 
	    <div class="col-md-4">
          <div class="position-relative form-group">
           <label  class="font-weight-bold mb-2" for="expense_amt" class=""> Cancel By</label>
           <input maxlength="8" name="expense_amt" id="expense_amt" value="{{$get_data->name}}"  type="text" class="form-control" autocomplete="off" readonly>
          </div>    <!--position-relative form-group--> 
         </div> 

         <div class="col-md-4">
          <div class="position-relative form-group">
           <label  class="font-weight-bold mb-2" for="expense_amt" class=""> Rejected Reason</label>
           <input maxlength="8" name="expense_amt" id="expense_amt" value="{{$get_data->reject_reson}}"  type="text" class="form-control" autocomplete="off" readonly>
          </div>    <!--position-relative form-group--> 
         </div>  
        
         <div class="col-md-4">
          <div class="position-relative form-group">
           <label  class="font-weight-bold mb-2" for="expense_amt" class=""> Cancel Date</label>
           <input maxlength="8" name="expense_amt" id="expense_amt" value="{{$row22}}"  type="text" class="form-control" autocomplete="off" readonly>
          </div>    <!--position-relative form-group--> 
         </div>  
    @endif 
 </div>   
    </form>
   </div>
  </div>
 </div>
</div>   
</div> 
@include('theme_layout/footer')
			 
 <script>
  
	 var jq = $.noConflict();
	  
	    jq(document).ready(function(){ 

			$('#status').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});	 
			$('#year_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
			$('#cost_center').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
			$('#month_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	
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
   
                

