@php
$customer1='';
@endphp 
@include('theme_layout/header')
@include('theme_layout/nav')
<div class="app-main__outer">               
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
    <div class="page-title-heading">
      
	 
	    <div>View Asset Master
	   </div>
    </div> <!--page-title-heading-->
	
        <div class="page-title-actions">                                
	     <div class="d-inline-block dropdown">
	      <a href="{{route('asset_master_list')}}" class="mt-3 btn btn-primary btn-lg text-white"> 
		   <i class="fa fa-arrow-left fa-w-20"></i> Back</a>                                  
	     </div>
        </div>
       </div> <!--page-title-wrapper-->
     </div> <!--app-page-title-->
	 
	<div class="tab-content">
	     <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
		   <div class="main-card mb-3 card">
			 <div class="card-body">
				 <div class="mb-3 card">
				  <div class="card-header card-header-tab-animation">
				<ul class="nav nav-justified">
			   <li class="nav-item"><a data-toggle="tab" href="#tab-eg115-0" class="active nav-link">Asset Detail</a></li>
			  <li id="account_details" class="nav-item"><a data-toggle="tab" href="#tab-eg115-1" class="nav-link">Location Detail</a></li>
				<li id="account_details" class="nav-item"><a data-toggle="tab" href="#tab-eg115-2" class="nav-link">Purchase Detail</a></li>
				  <li id="account_details" class="nav-item"><a data-toggle="tab" href="#tab-eg115-3" class="nav-link">Depreciation Detail</a></li>
			 
			 </ul>
			</div>
			<div class="card-body">
			  <div class="tab-content">
			<div class="tab-pane active" id="tab-eg115-0" role="tabpanel">
			   <div class="form-row">
				<div class="col-md-4">
						<div class="position-relative form-group">
						<label for="asset_code" class="ml-2 font-weight-bold">Asset Code</label>  
						<input maxlength="25" name="asset_code" id="asset_code" placeholder="" type="text" class="form-control check_req" value="{{ucfirst($get_data->asset_code)}}" readonly autocomplete="off" required > 
						</div>
					</div>
					
			 <div class="col-md-4">
			  <div class="position-relative form-group">
			   <label for="asset_description" class="ml-2 font-weight-bold">Asset Description </label><input maxlength="500" name="asset_description" id="asset_description" placeholder="" type="text" value="{{ucfirst($get_data->asset_description)}}" class="form-control check_req" required readonly> 
			  </div>
			 </div> 
			  
			<div class="col-md-4">
			 <div class="position-relative form-group">
			   <label for="asset_class" class="ml-2 font-weight-bold">Asset Class</label><input value="{{ucfirst($get_data->asset_class_code)}} - {{ucfirst($get_data->asset_class_name)}}" name="asset_class" id="asset_class" class="form-control check_req" required readonly>
					 
				</div>
			 </div> 
			 
			  <div class="col-md-4">
				<div class="position-relative form-group">
				 <label for="asset_category" class="ml-2 font-weight-bold">Asset Category</label>
				 	 
					<input value="{{ucfirst($get_data->category_code)}} - {{ucfirst($get_data->category_name)}}" class="mb-2 form-control" name="asset_category" id="asset_category" readonly> 
					 		                                                 
				 
				</div>
			  </div>
			  
			<div class="col-md-4">
			 <div class="position-relative form-group">
			   <label for="asset_tag_id" class="ml-2 font-weight-bold">Asset Tag Id</label><input maxlength="120" name="asset_tag_id" id="asset_tag_id" placeholder="" type="text" value="{{ucfirst($get_data->asset_tag_id)}}" class="form-control check_req" readonly>
				
			  </div>
			 </div>  
			 
			 <div class="col-md-4">
			  <div class="position-relative form-group">
			   <label class="font-weight-bold mb-2" for="serial_number" class="">Serial No.</label> <input class="mb-2 form-control check_req" name="serial_number" id="serial_number" value="{{ucfirst($get_data->serial_number)}}" required readonly>  
			  </div>
			 </div>
			  
			 <div class="col-md-4">
			  <div class="position-relative form-group">
			   <label class="font-weight-bold mb-2" for="sap_code" class="">ERP Code</label> <input class="mb-2 form-control check_req" name="sap_code" id="sap_code" value="{{ucfirst($get_data->sap_code)}}" readonly>  
			  </div>
			 </div>
			 
			 <div class="col-md-4">
			  <div class="position-relative form-group">
			   <label class="font-weight-bold mb-2" for="model_number" class="">Model No.</label> <input class="mb-2 form-control check_req" name="model_number" id="model_number" value="{{ucfirst($get_data->model_number)}}" required readonly>  
			  </div>
			 </div>
			 
			 <div class="col-md-4">
			  <div class="position-relative form-group">
			   <label class="font-weight-bold mb-2" for="brand" class="">Brand</label> <input class="mb-2 form-control check_req" name="brand" id="brand" value="{{ucfirst($get_data->brand)}}" required readonly>  
			  </div>
			 </div>
			   		
	   <div class="col-md-4">
         <div class="position-relative form-group">
		  <label for="asset_pic" class =" font-weight-bold">Asset Picture</label>
		  <a href="{{asset('storage/app/'.$get_data->asset_pic)}}"  data-lightbox="mygallery">
           <img src="{{asset('storage/app/'.$get_data->asset_pic)}}" alt="" height="100px" width="100px" class="ml-4"></a>
          </div>
        </div> 
			 
			 <div class="col-md-4">
			  <div class="position-relative form-group">
			   <label class="font-weight-bold mb-2" for="asset_bar_code" class="">Asset Barcode</label> <input class="mb-2 form-control check_req" name="asset_bar_code" id="asset_bar_code" value="{{ucfirst($get_data->asset_bar_code)}}" readonly>  
			  </div>
			 </div>
			
			 <div class="col-md-4">
			  <div class="position-relative form-group">
			   <label class="font-weight-bold mb-2" for="depreciable_asset" class="">Depreciable Asset</label> <input   value="{{$get_data->depreciable_asset == 1 ? "Yes" : "No"}}"  type="text" class="form-control" readonly  >  
				 
			  </div>
			 </div>
			 
			 <div class="col-md-4">
				  <div class="position-relative form-group">
					<label class="font-weight-bold mb-2" for="status" class="">Status</label><input value="{{ucfirst($get_data->status)}}" class="mb-2 form-control check_req" name="status" id="status" required  readonly> 
				 </div>
			   </div>		
			</div><!--form-row--> 
			</div>
				<div class="tab-pane " id="tab-eg115-1" role="tabpanel">
				<div class="form-row">
				
			 <div class="col-md-4">
			  <div class="position-relative form-group">
			   <label for="site" class="ml-2 font-weight-bold">Site </label> <input value="{{ucfirst($get_data->site_code)}} - {{ucfirst($get_data->site_name)}}" name="site" id="site" class="form-control check_req" required readonly>
					 
			  </div>
			 </div> 
			  
			<div class="col-md-4">
			 <div class="position-relative form-group">
			   <label for="position" class="ml-2 font-weight-bold">Location </label><input value="{{ucfirst($get_data->asset_location_code)}} - {{ucfirst($get_data->location_name)}}" name="location" id="location" class="form-control check_req" required readonly>
					 
				</div>
			 </div> 
			 
			<div class="col-md-4">
			 <div class="position-relative form-group">
			   <label for="mobile_no" class="ml-2 font-weight-bold">City</label> 
			  <input value="{{ucfirst($get_data->city_code)}} - {{ucfirst($get_data->city_name)}}" name="city" id="city" class="form-control check_req" required readonly>
					 
				</div>
			 </div>
			  
			<div class="col-md-4">
			 <div class="position-relative form-group">
			   <label for="department" class="ml-2 font-weight-bold">Department</label><input value="{{ucfirst($get_data->department_code)}} - {{ucfirst($get_data->name)}}" name="department" id="department" class="form-control check_req" readonly>
					 
			  </div>
			 </div> 
			 
			 <div class="col-md-4">
			 <div class="position-relative form-group">
			   <label for="person" class="ml-2 font-weight-bold">Person</label><input maxlength="120" name="person" id="person" placeholder="" type="text" value="{{$get_data->emp_code}} - {{ucfirst($get_data->emp_name)}}" class="form-control check_req" readonly> 
			  </div>
			 </div> 
			 
			 <div class="col-md-4">
			 <div class="position-relative form-group">
			   <label for="assigned_date" class="ml-2 font-weight-bold">Assiged Date </label><input maxlength="120" name="assigned_date" id="assigned_date" placeholder="" type="" value="{{date('d-m-Y',strtotime($get_data->assigned_date))}}" class="form-control check_req" readonly> 
			  </div>
			 </div> 
			 
			 <div class="col-md-4">
			 <div class="position-relative form-group">
			   <label for="valid_upto_date" class="ml-2 font-weight-bold">Valid Upto</label><input maxlength="120" name="valid_upto_date" id="valid_upto_date" placeholder="" type="" value="{{ucfirst($get_data->valid_upto_date)}}" class="form-control check_req" readonly> 
			  </div>
			 </div> 
			</div><!--form-row--> 
		   </div>
		   
		   <div class="tab-pane " id="tab-eg115-2" role="tabpanel">
			 <div class="form-row"> 
			   <div class="col-md-4">
				 <div class="position-relative form-group">
				  <label for="supplier_id" class="ml-2 font-weight-bold">Supplier</label>
				  <input name="supplier_id" id="supplier_id" placeholder="" type="text" maxlength="25" class="form-control check_req" value="{{$get_data->supplier_code}} - {{ucfirst($get_data->supplier_name)}}" autocomplete="off" required readonly>
				</div>
			  </div>

			  <div class="col-md-4">
				<div class="position-relative form-group">
				<label for="manufacturer" class="ml-2 font-weight-bold">Manufacturer</label>
				<input name="manufacturer" id="manufacturer" placeholder="" type="text" maxlength="25" class="form-control check_req" value="{{ucfirst($get_data->manufacturer)}}" autocomplete="off" required readonly></div>
			  </div> 
			 
			<div class="col-md-4">
			 <div class="position-relative form-group">
			   <label for="purchase_date" class="ml-2 font-weight-bold">Purchase Date</label> 
			   <input autocomplete="off" required type="" name="purchase_date" maxlength="15" id="purchase_date" value="{{date('d-m-Y',strtotime($get_data->purchase_date))}}" class="form-control check_req" readonly>	
				</div>
			 </div>
			  
			<div class="col-md-4">
			 <div class="position-relative form-group">
			   <label for="purchase_cost" class="ml-2 font-weight-bold">Purchase Cost</label><input maxlength="120" name="purchase_cost" id="purchase_cost" placeholder="" type="text" value="{{ucfirst($get_data->purchase_cost)}}" class="form-control check_req" required readonly> 
			  </div>
			 </div>

			 <div class="col-md-4">
			 <div class="position-relative form-group">
			   <label for="country_of_origin" class="ml-2 font-weight-bold">Country of Origin</label><input maxlength="120" name="country_of_origin" id="country_of_origin" placeholder="" type="text" value="{{ucfirst($get_data->country_of_origin)}}" class="form-control check_req" readonly> 
			  </div>
			 </div> 
			</div><!--form-row--> 
		   </div>
		   
		   <div class="tab-pane " id="tab-eg115-3" role="tabpanel">
				<div class="form-row">
				
			 <div class="col-md-4">
			  <div class="position-relative form-group">
			   <label for="aquisition_date" class="ml-2 font-weight-bold">Acquisition Date </label><input maxlength="500" name="aquisition_date" id="aquisition_date" placeholder="" type="" value="{{date('d-m-Y',strtotime($get_data->aquisition_date))}}" class="form-control check_req" readonly> 
				<input name="updated_id" id="updated_id" value="{{ request()->route('id') }}"  type="hidden" autocomplete="off">
			  </div>
			 </div> 
			  
			<div class="col-md-4">
			 <div class="position-relative form-group">
			   <label for="deprecation_start_date" class="ml-2 font-weight-bold">Depreciation Start Date</label><input maxlength="500" name="deprecation_start_date" id="deprecation_start_date" placeholder="" type="" value="{{date('d-m-Y',strtotime($get_data->deprecation_start_date))}}" class="form-control check_req" readonly>
			   </div>
			 </div> 
			 
			 <div class="col-md-4">
			 <div class="position-relative form-group">
			   <label for="asset_life" class="ml-2 font-weight-bold">Asset Life (Months)</label><input maxlength="500" name="asset_life" id="asset_life" placeholder="" type="text" value="{{ucfirst($get_data->asset_life)}}" class="form-control check_req" readonly>
			   </div>
			 </div> 
			 
			 <div class="col-md-4">
			 <div class="position-relative form-group">
			   <label for="deprecation_value" class="ml-2 font-weight-bold">Depreciation Value</label><input maxlength="500" name="deprecation_value" id="deprecation_value" placeholder="" type="text" value="{{ucfirst($get_data->deprecation_value)}}" class="form-control check_req" readonly>
			   </div>
			 </div> 
			 
			 <div class="col-md-4">
			 <div class="position-relative form-group">
			   <label for="salvage" class="ml-2 font-weight-bold">Salvage Value</label><input maxlength="500" name="salvage" id="salvage" placeholder="" type="text" value="{{ucfirst($get_data->salvage)}}" class="form-control check_req" readonly>
			   </div>
			 </div> 
			 
			 <div class="col-md-4">
			 <div class="position-relative form-group">
			   <label for="accum_deprecation" class="ml-2 font-weight-bold">Accum Depreciation</label><input maxlength="500" name="accum_deprecation" id="accum_deprecation" placeholder="" type="text" value="{{ucfirst($get_data->accum_deprecation)}}" class="form-control check_req" readonly>
			   </div>
			 </div> 
			 
			 <div class="col-md-4">
			 <div class="position-relative form-group">
			   <label for="accum_method" class="ml-2 font-weight-bold">Depreciation Method</label> 
			   <input value="{{ucfirst($get_data->depresion_code)}} - {{ucfirst($get_data->description)}}" name="accum_method" id="accum_method" class="form-control check_req" readonly>
					 
			   </div>
			 </div> 
			 <!-- 
			 <div class="col-md-4">
			  <div class="position-relative form-group">
			   <label class="font-weight-bold mb-2" for="depreciable_asset" class="">Depreciable Asset</label> <select class="mb-2 form-control check_req" name="depreciable_asset" id="depreciable_asset" required>  
				@if(request()->route('id')) 												
						<option>   </option>
						<option {{ $get_data->depreciable_asset == '1' ? 'selected' : '' }} value ="1">Yes</option>
						<option {{ $get_data->depreciable_asset == '2' ? 'selected' : '' }}   value="2">No</option>                                            
					 @else 
						<option>   </option>
						<option value ="1">Yes</option>
						<option value="2">No</option>
					 @endif	
			   
			   </select>
			  </div>
			 </div>
			 -->
			 
			 <div class="col-md-4">
			 <div class="position-relative form-group">
			   <label for="net_book_value" class="ml-2 font-weight-bold">Netbook Value</label><input maxlength="500" name="net_book_value" id="net_book_value" placeholder="" type="text" value="{{ucfirst($get_data->net_book_value)}}" class="form-control check_req" readonly>
			   </div>
			 </div>  
			 
			</div><!--form-row--> 
		   </div>
		   </div>
		   </div>
		  </div> <!--mb-3 card-->
                    </div> <!--card-body-->
                </div> <!--main-card mb-3 card-->                           
            </div> <!--tab-pane tabs-animation fade show active-->                        
        </div> <!--tab-content-->
        </div> <!--tab-content-->
 @include('theme_layout/footer')

