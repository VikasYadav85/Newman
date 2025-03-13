@include('theme_layout/header')
@include('theme_layout/nav')
<div class="app-main__outer">			
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	 <div class="page-title-icon">
	  <i class="pe-7s-graph text-success">
	  </i>
	 </div>  <!--page-title-icon-->
	 
		<div> {{ request()->route('id') ? 'Edit ' : 'Add ' }}
			Expense Category 
		</div>
	</div>
		
		<div class="page-title-actions">			 
		 <div class="d-inline-block dropdown">
		  <a href="{{route('expense_category_list')}}" class="mt-3 btn btn-primary btn-lg text-white"> <i class="fa fa-arrow-left fa-w-20"></i> Back</a> 
		   </div>
		</div>   </div> <!--page-title-wrapper-->
  </div>     <!--app-page-title-->       
					 
		<div class="tab-content">
		 <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
		  <div class="main-card mb-3 card">
		   <div class="card-body"><h5 class="card-title"></h5>
			<form class="" action="{{ route('expense_category_store') }} " method="post">
			 @csrf
			  <div class="form-row">
			   <div class="col-md-4">
				<div class="position-relative form-group"><label for="expense_category_code" class="ml-2 font-weight-bold">Expense Category Code</label><input autocomplete="off" maxlength="20" name="expense_category_code" id="expense_category_code" value="{{$last_code}}"  type="text" class="form-control" readonly required></div>
			   </div>
			   
		<div class="col-md-4">
		 <div class="position-relative form-group"><label for="expense_category" class="ml-2 font-weight-bold">Expense Category</label>
		  <input autocomplete="off" maxlength="120" name="expense_category" id="expense_category" value="{{ request()->route('id') ? $get_data->expense_category : '' }}" type="text" class="form-control" required>
		   <input autocomplete="off" name="updated_id" id="updated_id" value="{{ request()->route('id') }}" type="hidden">
		 </div>
		</div>
		
		<div class="col-md-4">
		 <div class="position-relative form-group"><label for="status" class="ml-2 font-weight-bold">Status</label>
		 <select class="mb-2 form-control" name="status" id="status" required> 
		  @if(request()->route('id')) 			
		   <option value=""> </option>
		   <option {{ $get_data->status == 'active' ? 'selected' : '' }} value ="active">Active</option>
		   <option {{ $get_data->status == 'inactive' ? 'selected' : '' }} value="inactive">Inactive</option>		   
		  @else 
		   <option value=""> </option>
		   <option value ="active">Active</option>
		   <option value="inactive">Inactive</option>
		  @endif  		
		 </select></div> <!--position-relative form-group-->
		</div> <!--col-md-4-->
	</div> <!--form-row-->
			
		<div class="form-row">
		 <div class="col-md-5"></div>
		  @if(request()->route('id'))
		   <button class="mt-3 btn btn-primary btn-lg">Update</button>
		    <div class="col-md-0.5"></div>		
		  @else
		   <button class="mt-3 btn btn-primary btn-lg">Save</button>
	      @endif
		   <div class="col-md-0.5"></div>
		   <a href="{{route('expense_category_list')}}" class="mt-3 btn btn-danger  btn-lg">Cancel</a>	   
         </form>
       </div>  <!--form-row-->
	  </div>	 <!--card-body-->
     </div>  <!--main-card mb-3 card-->
    </div> <!--tab-pane tabs-animation fade show active-->
   </div> <!--tab-content-->
  </div> <!--app-main__inner-->
 @include('theme_layout/footer')