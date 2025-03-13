@include('theme_layout/header')
@include('theme_layout/nav')

<div class="app-main__outer">
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
    <div class="page-title-heading">
       
	 <div>View Competitor Promotion </div>
    </div>

	<div class="page-title-actions"> 
	 <div class="d-inline-block dropdown">
	  <a href="{{route('competitor_management_list')}}" class="mt-3 btn btn-primary btn-lg text-white"> 
	  <i class="fa fa-arrow-left fa-w-20"></i> Back</a> 
	 </div>     <!--d-inline-block dropdown-->
	</div>     <!--page-title-actions-->
   </div>     <!--page-title-wrapper-->
  </div>       <!--app-page-title-->          
  <br>
  
  <div class="tab-content">
   <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
	<div class="main-card mb-3 card">
	 <div class="card-body">
	 <form class="">
	  
	  <div class="form-row">
	   <div class="col-md-4">
		<div class="position-relative form-group">
		 <label for="question" class="">Route</label>
		 <input readonly="readonly" name="question" id="question" placeholder="Route" value="{{$get_data->route_name}}" type="text" class="form-control">
	    </div>     <!--position-relative form-group-->
	   </div>     <!--col-md-6"-->

	   
	   <div class="col-md-4">
		<div class="position-relative form-group">
		 <label for="answer" class="">Salesman</label>
		 <input readonly="readonly" name="answer" id="answer" placeholder="Salesman" value="{{$get_data->salesman_name}}" type="text" class="form-control">
		</div>     <!--position-relative form-group-->
	   </div>     <!--col-md-6-->

	   <div class="col-md-4">
		<div class="position-relative form-group">
		 <label for="question" class="">Company Name</label>
		 <input readonly="readonly" name="question" id="question" placeholder="Company Name" value="{{$get_data->company_name}}" type="text" class="form-control">
	    </div>     <!--position-relative form-group-->
	   </div>     <!--col-md-6"-->
	   
	   <div class="col-md-4">
		<div class="position-relative form-group">
		 <label for="answer" class="">Brand</label>
		 <input readonly="readonly" name="answer" id="answer" placeholder="Brand" value="{{$get_data->brand_name}}" type="text" class="form-control">
		</div>     <!--position-relative form-group-->
	   </div>     <!--col-md-6-->
	   <div class="col-md-4">
		<div class="position-relative form-group">
		 <label for="question" class="">Item Name</label>
		 <input readonly="readonly" name="question" id="question" placeholder="Item Name" value="{{$get_data->item_name}}" type="text" class="form-control">
	    </div>     <!--position-relative form-group-->
	   </div>     <!--col-md-6"-->
	   
	   <div class="col-md-4">
		<div class="position-relative form-group">
		 <label for="answer" class="">Price</label>
		 <input readonly="readonly" name="answer" id="answer" placeholder="Price" value="  {{number_format($get_data->price,2)}}" type="text" class="form-control">
		</div>     <!--position-relative form-group-->
	   </div>     <!--col-md-6-->
	   <div class="col-md-4">
		<div class="position-relative form-group">
		 <label for="question" class="">Promotion</label>
		 <input readonly="readonly" name="question" id="question" placeholder="" value="{{$get_data->promotions}}" type="text" class="form-control">
	    </div>     <!--position-relative form-group-->
	   </div>     <!--col-md-6"-->
	   
	   <div class="col-md-4">
		<div class="position-relative form-group">
		 <label for="answer" class="">Remark</label>
		 <input readonly="readonly" name="answer" id="answer" placeholder="Remark" value="{{$get_data->notes}}" type="text" class="form-control">
		</div>     <!--position-relative form-group-->
	   </div>     <!--col-md-6-->
	   

<div class="col-md-4">
    <div class="position-relative form-group"> 
        <label class="font-weight-bold" for="comment">Document 1</label>
        <div class="card">
		<a href="{{ asset('/public/images/salesman/' . $get_data->complaint_images) }}" data-lightbox="photos" id="expense_image_a">
            <img src="{{ asset('/public/images/salesman/' . $get_data->complaint_images) }}" width="100" height="100" id="expense_image">
        </a>
        </div>
    </div>    
</div>
<div class="col-md-4">
    <div class="position-relative form-group"> 
        <label class="font-weight-bold" for="comment">Document 2</label>
        <div class="card">
            <a href="{{ asset('/public/images/salesman/' . $get_data->complaint_images1) }}" data-lightbox="photos" id="expense_image_a">
                <img src="{{ asset('/public/images/salesman/' . $get_data->complaint_images1) }}" width="100" height="100" id="expense_image">
            </a>
        </div>
    </div>    
</div>
<div class="col-md-4">
    <div class="position-relative form-group"> 
        <label class="font-weight-bold" for="comment">Document 3</label>
        <div class="card">
            <a href="{{ asset('/public/images/salesman/' . $get_data->complaint_images2) }}" data-lightbox="photos" id="expense_image_a">
                <img src="{{ asset('/public/images/salesman/' . $get_data->complaint_images2) }}" width="100" height="100" id="expense_image">
            </a>
        </div>
    </div>   
</div>

		 
</div>
	  </div>     <!--form-row-->
	  </form>
	  
	 </div>     <!--card-body-->
	</div>      <!--main-card mb-3 card-->
   </div>     <!--tab-pane tabs-animation fade show active-->
  </div>      <!--tab-content-->
 </div>     <!--app-main__inner-->
</div>    <!--app-main__outer-->
</div> 

@include('theme_layout/footer')



                

