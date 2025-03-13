@include('theme_layout/header')
@include('theme_layout/nav')
 							  
<div class="app-main__outer">
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper"> 
	<div class="page-title-heading">
	  <div>Complaint Management View </div>
	</div>
			
	<div class="page-title-actions"> 
	 <div class="d-inline-block dropdown">
	  <a id="back" class="mt-3 btn btn-primary btn-lg text-white"> 
	   <i class="fa fa-arrow-left fa-w-20 text-white"></i> Back</a>
        @if($getdata->status!="responseded") 
		  <div class="dropdown d-inline-block">
			<button style="margin: 24px 0px 0px 5px;
			padding: 6px;" type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 dropdown-toggle btn btn-primary">Action </button>
			 <div class="dropdown-menu dropdown">
			  <div class="grid-menu grid-menu-3col">
			   <div class="no-gutters row">
			    <div class="col-sm-12 col-xl-12">
			     <button data-toggle="modal" data-target="#myModal" id="cancel" class="btn-icon-vertical btn-transition btn btn-outline-danger"><i class="pe-7s-close-circle btn-icon-wrapper"> </i> Responded </button>
			    </div>
			   </div>
			  </div>
			 </div>
		 </div>    
	    @endif

	 </div>
	</div>     <!--page-title-actions--> 
   </div>     <!--page-title-wrapper--> 
  </div>      <!--app-page-title--> 
					
  <div class="tab-content">
   <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel"> 
    <div class="main-card mb-3 card">
     <div class="card-body">
	  <div class="container">
             
       <div class="form-group row">

	    <div class="col-md-4"> 
		 <div class="position-relative form-group">
		      <label class="font-weight-bold">Complaint No</label>
			  <input name="exchange_number" id="exchange_number" value="{{$getdata->complaint_no}}" type="text" class="form-control" readonly  >
		  </div>       <!--position-relative form-group-->
		</div> 

  <div class="col-md-4"> 
		 <div class="position-relative form-group">
		      <label class="font-weight-bold">Complaint Type</label>
			  <input name="exchange_number" id="exchange_number" value="{{$getdata->code}} - {{$getdata->name}}" type="text" class="form-control" readonly  >
		  </div>       <!--position-relative form-group-->
		</div> 
	    <div class="col-md-4">										
		 <div class="position-relative form-group">
		   <label class="font-weight-bold">Brand Name</label>
		   <input name="exchange_date" id="exchange_date" value="{{$getdata->brand_name}}"  type="text" class="form-control" readonly> 
		 </div>      <!--position-relative form-group-->
		</div>
	   
		<div class="col-md-4">
		 <div class="position-relative form-group">
		    <label class="font-weight-bold" >Material Name </label>
		    <input name="customer_name" id="customer_name" value="{{$getdata->material_name}}"  type="text" class="form-control" readonly  >
		 </div>     <!--position-relative form-group-->
		</div>

		<div class="col-md-4"> 
		  <div class="position-relative form-group">
		     <label class="font-weight-bold">Salesman</label>
		     <input name="salesman_name" id="salesman_name" value="{{$getdata->salesman_code}} - {{$getdata->salesman_name}}"  type="text" class="form-control"  readonly> 
	      </div>    <!--position-relative form-group-->
	    </div>

		<div class="col-md-4"> 
		  <div class="position-relative form-group">
		    <label class="font-weight-bold">Complain</label>
			 <input name="warehouse_name" id="warehouse_name" value="{{$getdata->complain}}"  type="text" class="form-control" readonly  > 
		  </div>    <!--position-relative form-group-->
		</div>

		<div class="col-md-4"> 
		  <div class="position-relative form-group">
		   <label class="font-weight-bold">Status</label>
			 <input name="route_name" id="route_name" value="{{ucfirst($getdata->status)}}"  type="text" class="form-control" readonly  > 
		  </div>    <!--position-relative form-group-->
		</div>
		
		
		
		<div class="col-md-4"> 
		  <div class="position-relative form-group">
		   <label class="font-weight-bold">About</label>
			 <input name="amount" id="amount" value="{{$getdata->about}}"  type="text" class="form-control" readonly  > 
		  </div>    <!--position-relative form-group-->
		</div>

		<div class="col-md-4"> 
		  <div class="position-relative form-group">
			 <label class="font-weight-bold" >Complain</label>
			  <a href="{{$getdata->complaint_image}}" data-lightbox="complaint-images">Preview image</a>
		  </div>
		</div>
		@if($getdata->status=="responded")
		<div class="col-md-4"> 
		  <div class="position-relative form-group">
		    <label class="font-weight-bold">Responded By</label>
			 <input name="route_name" id="route_name" value="{{$getdata->first_name}}"  type="text" class="form-control" readonly> 
		  </div>    <!--position-relative form-group-->
		</div>

		<div class="col-md-4"> 
		  <div class="position-relative form-group">
		   <label class="font-weight-bold">Responded Date</label>
			 <input name="route_name" id="route_name" value="{{date('d-m-Y',strtotime($getdata->responsed_date))}}"  type="text" class="form-control" readonly> 
		  </div>    <!--position-relative form-group-->
		</div>

		<div class="col-md-4"> 
		  <div class="position-relative form-group">
		   <label class="font-weight-bold">Feedback</label>
		     <textarea name="route_name" id="route_name" class="form-control" readonly>{{$getdata->responsed_message}}</textarea>
		  </div>    <!--position-relative form-group-->
		</div>
	    @endif
   
		</div>        <!--form-group row-->
      </div>    <!--container-->

		 <!--start reson-->					
		 <div class="modal fade mt-5" id="myModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
       <div class="modal-dialog mt-5" role="document">
        <div class="modal-content " >
         <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">Feedback</h5>
		  <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
         </div>      <!--modal-header-->
		 
		 <div class="modal-body" id=""> 
		  <div class="container" id="region_body_id">
		   <form id="" class="" action="{{ route('complainet_responsed_submit') }}" method="post">
			{{ csrf_field() }}
		   <div class="form-row">
            <div class="col-md-12">
             <div class="position-relative form-group">
			  <input type="hidden" value="{{request()->route('id')}}" id="complainet_id" name="complainet_id">
			   <label for="region_name" class="ml-2 font-weight-bold">Please Write Feedback</label>
			    <Textarea name="reason_name" id="reason_name" required placeholder="" type="text" value="" class="form-control">
			     </Textarea>
			  </div>      <!--position-relative form-group-->
             </div>      <!--col-md-12-->
            </div> 
       	    					
		   <div class="form-row">
            <div class="col-md-5">
			  <button id="submit" class="mt-3 btn btn-primary btn-lg">Save</button>
			   <a href="" class="mt-3 btn btn-danger btn-lg">Cancel</a>
            </div> 
		   </div>      <!--form-row-->
		  </form>	
		 </div>	       <!--container-->
        </div>      <!--modal-body-->
       </div>      <!--modal-content-->
      </div>      <!--modal-dialog mt-5-->
     </div >      <!--modal fade mt-5-->
                   
			<!--end reson -->

	  <br><br>
	 </div>   <!--card-body-->
	</div>    <!--main-card mb-3 card--> 
   </div>    <!--tab-pane tabs-animation fade show active-->
  </div>     <!--tab-content-->
 </div>     <!--app-main__inner-->
 
	@include('theme_layout/footer')
	
</div>     <!--app-main__outer-->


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
   })
   
</script>  