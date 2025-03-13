@include('theme_layout/header')
@include('theme_layout/nav')	
<div class="app-main__outer"> 
 <div class="app-main__inner">
  <div class="app-page-title">  
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	  
	 
	    <div> View Tax
		</div>
	</div> <!--page-title-heading-->
	
	    <div class="page-title-actions"> 
	     <div class="d-inline-block dropdown">
	      <a href="{{route('taxation_list')}}" class="mt-3 btn btn-primary btn-lg"> 
		   <i class="fa fa-arrow-left fa-w-20"></i> Back</a> 
	     </div>
	    </div> 
   </div> <!--page-title-wrapper-->
  </div>  <!--app-page-title-->          
					 
		<div class="tab-content">
		 <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
		  <div class="main-card mb-3 card">
		   <div class="card-body">
            <form  class="" >
             <div class="form-row"> 
              <div class="col-md-4">
	           <div class="position-relative form-group">
	           <label for="tax_code" class="ml-2 font-weight-bold">Tax Code </label>
			    <input maxlength="30" name="tax_code" id="tax_code" placeholder="" type="text" value="{{$get_data->tax_code}} - {{$get_data->tax_name}}" readonly="readonly" class="form-control" autocomplete="off"  >
	           </div>
              </div> 

		 
											
		<div class="col-md-4">
		 <div class="position-relative form-group">
			<label for="tax_percentage" class="ml-2 font-weight-bold">Tax Percentage</label>
			<input maxlength="100" name="tax_percentage" id="tax_percentage" placeholder="" type="text" value="{{$get_data->tax_percentage}}"  class="form-control" autocomplete="off" readonly>
			</div>
		  </div>
		 
		  <div class="col-md-4">
		   <div class="position-relative form-group">
		    <label for="tax_amount" class="ml-2 font-weight-bold">Tax Amount</label>
			<input maxlength="18" name="tax_amount" id="tax_amount" placeholder=" " type="text" value="{{number_format($get_data->tax_amount,2)}}" class="form-control" autocomplete="off" readonly> 		 
	     </div>
	   </div>

        <div class="col-md-4">
	    <div class="position-relative form-group">
	     <label for="status" class="ml-2 font-weight-bold">Status</label>
	      <input class="mb-2 form-control" name="status" id="status" value="{{ucfirst($get_data->status)}}" readonly >  
	     </div>
        </div> 
       </div> <!-- form-row-->
      </div>  <!--card-body-->
     </form>
    </div> <!--main-card mb-3 card-->
   </div> <!--tab-pane tabs-animation fade show active-->
  </div> <!--tab-content-->
 </div> <!--app-main__inner-->                         
@include('theme_layout/footer')