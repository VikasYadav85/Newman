@include('theme_layout/header')
@include('theme_layout/nav')
<div class="app-main__outer">               
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	  
	  
		<div>View Promotion		   
		</div>
	</div> <!--page-title-heading-->

	    <div class="page-title-actions">                                
		 <div class="d-inline-block dropdown">
		  <a href="{{route('promotion_list')}}" class="mt-3 btn btn-primary btn-lg text-white"> <i class="fa fa-arrow-left fa-w-20"></i> Back</a>                                  
		 </div>
	    </div>
       </div> <!--page-title-wrapper-->
      </div> <!--app-page-title-->
	  
	    <div class="tab-content">
		 <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
		  <div class="main-card mb-3 card">
		   <div class="card-body">
			<form class="">
			 <div class="form-row">
				 
			  	<div class="col-md-4">
				<div class="position-relative form-group">
			    	<label for="material" class="font-weight-bold ml-2">Material Code</label>
			     	<input readonly="readonly" name="material" id="material" placeholder="" value="{{$get_data->material_code}}" type="text" class="form-control">
				</div>
				</div>

				<div class="col-md-4">
				<div class="position-relative form-group">
			    	<label for="material" class="font-weight-bold ml-2">Material Name</label>
			     	<input readonly="readonly" name="material" id="material" placeholder="" value="{{ucfirst($get_data->material_name)}}" type="text" class="form-control">
				</div>
				</div>
			
        <div class="col-md-4">
		 <div class="position-relative form-group">
		  <label for="from_date" class="font-weight-bold ml-2">From date</label>
		   <input readonly="readonly" name="from_date" id="from_date" placeholder="" value="{{date('d-m-Y',strtotime($get_data->from_date))}}" type="text" class="form-control"></div>
	   </div> 
	   
										
       </div>	<!--form-row-->		
	   
        <div class="form-row">

		<div class="col-md-4">
		 <div class="position-relative form-group">
		  <label for="to_date" class="font-weight-bold ml-2">To Date</label>
		  <input readonly="readonly" name="to_date" id="to_date" placeholder="" value="{{date('d-m-Y',strtotime($get_data->to_date))}}" type="text" class="form-control"></div>
	    </div>	

	     <div class="col-md-4">
		  <div class="position-relative form-group">
		   <label for="amount" class="font-weight-bold ml-2">Amount</label>
		    <input readonly="readonly" name="amount" id="amount" placeholder="" value="{{$login_user->currency_notation}} {{$get_data->amount}}" type="text" class="form-control"></div>
	     </div>
		
	    <div class="col-md-4">
		 <div class="position-relative form-group">
		  <label for="status" class="font-weight-bold ml-2">Status</label>
		   <input readonly="readonly" class="mb-2 form-control" name="status" id="status" value="{{ucfirst($get_data->status)}}">
		  </div>
	     </div>
        </div> <!--form-row-->
      </form>
     </div> <!--card-body-->
     </div> <!--card-body-->
    </div> <!--main-card mb-3 card-->                           
   </div> <!--tab-pane tabs-animation fade show active-->                        
  </div> <!--tab-content-->
 @include('theme_layout/footer')