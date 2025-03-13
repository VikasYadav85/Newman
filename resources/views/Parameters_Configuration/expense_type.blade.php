@include('theme_layout/header')
@include('theme_layout/nav')
<div class="app-main__outer">			
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	  
		<div> {{ request()->route('id') ? 'Edit ' : 'Add ' }}
				Expense Type
		</div>
	</div> <!--page-title-heading-->
			 
		<div class="page-title-actions">			 
		 <div class="d-inline-block dropdown">
		  <a href="{{route('expense_type_list')}}" class="mt-3 btn btn-primary btn-lg text-white"> <i class="fa fa-arrow-left fa-w-20"></i> Back</a>			
		 </div>
		</div>   </div> <!--page-title-wrapper-->
  </div>   <!--app-page-title-->          

		<div class="tab-content">
		 <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
		  <div class="main-card mb-3 card">
	       <div class="card-body"><h5 class="card-title"></h5>
		    <form id="" class="" onsubmit="return checkForm(this);"
            action="{{ route('expense_type_store') }}" method="post">
			 {{ csrf_field() }}
			  <div class="form-row">
			   <div class="col-md-4">
				<div class="position-relative form-group"><label for="expense_code" class="ml-2 font-weight-bold">Expense Code<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label><input autocomplete="off" maxlength="20" name="expense_code" id="expense_code" placeholder=" " type="text" class="form-control" value="{{$last_code}}" readonly="readonly" required></div>
			   </div>
				
		<div class="col-md-4">
		 <div class="position-relative form-group"><label for="expense_name" class="ml-2 font-weight-bold">Expense Type<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label><input autocomplete="off" maxlength="120" name="expense_name" id="expense_name" placeholder=" " type="text" class="form-control" value="{{ request()->route('id') ? $get_data->expense_name : '' }}" required>			
		  <input autocomplete="off" name="updated_id" id="updated_id" value="{{ request()->route('id') }}" type="hidden">			
		 </div>
		</div>
				
		<div class="col-md-4">
		 <div class="position-relative form-group"><label for="status" class="ml-2 font-weight-bold">Expense Category<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		  <select class="mb-2 form-control" name="expense_category" id="expense_category" required > 			
	       @if(request()->route('id')) 			
			@foreach($expense_cat as $expense_cat_name)
			 <option {{$get_data->expense_category == $expense_cat_name->id ? 'selected' : '' }} value ="{{$expense_cat_name->id}}">{{$expense_cat_name->expense_category_code}} - {{$expense_cat_name->expense_category}}
			 </option>
			@endforeach		   
		   @else 
			 <option value="">   </option>
			 @foreach($expense_cat as $expense_cat_name)
			  <option value="{{$expense_cat_name->id}}">{{$expense_cat_name->expense_category_code}} - {{$expense_cat_name->expense_category}} </option>			  
			 @endforeach
		   @endif  		
		  </select> 
		 </div>
		</div> <!--col-md-4"-->

		<div class="col-md-4">
		 <div class="position-relative form-group"><label for="status" class="ml-2 font-weight-bold">Debit GL<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		  <select class="mb-2 form-control" name="account_group" id="account_group" required > 			
	       @if(request()->route('id')) 			
			@foreach($account_group as $account_group)
			 <option {{$get_data->account_group_id == $account_group->id ? 'selected' : '' }} value ="{{$account_group->id}}">{{$account_group->gl_code}} - {{ucfirst($account_group->gl_name)}}
			 </option>
			@endforeach		   
		   @else 
			 <option value="">   </option>
			 @foreach($account_group as $account_group)
			  <option value="{{$account_group->id}}">{{$account_group->gl_code}} - {{ucfirst($account_group->gl_name)}} </option>			  
			 @endforeach
		   @endif  		
		  </select> 
		 </div>
		</div> <!--col-md-4"-->

		<div class="col-md-4">
		 <div class="position-relative form-group"><label for="status" class="ml-2 font-weight-bold">Credit GL<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		  <select class="mb-2 form-control" name="account_type" id="account_type" required > 			
	       @if(request()->route('id')) 			
			@foreach($account_type as $account_type)
			 <option {{$get_data->account_type_id == $account_type->id ? 'selected' : '' }} value ="{{$account_type->id}}">{{$account_type->gl_code}} - {{ucfirst($account_type->gl_name)}}
			 </option>
			@endforeach		   
		   @else 
			 <option value="">   </option>
			 @foreach($account_type as $account_type)
			  <option value="{{$account_type->id}}">{{$account_type->gl_code}} - {{ucfirst($account_type->gl_name)}} </option>			  
			 @endforeach
		   @endif  		
		  </select> 
		 </div>
		</div>
				
		<div class="col-md-4">
		 <div class="position-relative form-group"><label for="status" class="ml-2 font-weight-bold">Status<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		  <select class="mb-2 form-control" name="status" id="status" required > 			
	       @if(request()->route('id')) 		
			<option value="">   </option>
			<option {{ $get_data->status == 'active' ? 'selected' : '' }} value ="active">Active</option>
			<option {{ $get_data->status == 'inactive' ? 'selected' : '' }} value="inactive">Inactive</option>		   
		   @else 
			<option value="">   </option>
			<option value ="active">Active</option>
			<option value="inactive">Inactive</option>
		   @endif  		
		  </select> 
		  </div>
		</div> <!--col-md-4-->
				
			<!--	<div class="col-md-4">
					<div class="position-relative form-group"><label for="examplePassword11" class="">Currency Notation</label><input name="password" id="examplePassword11" placeholder="Enter Currency Notation" type="password" class="form-control"></div>
				</div>-->
			</div> <!--form-row-->
			
		<div class="full-width-box text-center">
		  @if(request()->route('id'))
		   <button name="btnsubmit" class="mt-3 btn btn-primary btn-lg">Update</button>
		  @else
		   <button name="btnsubmit" class="mt-3 btn btn-primary btn-lg">Save</button>
	      @endif
	        <a href="{{route('expense_type_list')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Cancel</a>				
		    </form>
	    </div> <!--form-row-->
       </div> <!--card-body-->
      </div> <!--main-card mb-3 card-->
     </div> <!--tab-pane tabs-animation fade show active-->
    </div> <!--tab-content-->
   </div> <!--app-main__inner-->
 @include('theme_layout/footer')
<script>
var jq = $.noConflict();
function checkForm(form)
  {
     
    form.btnsubmit.disabled = true;
    return true;
  }
jq(document).ready(function(){	
$('#expense_category').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
$('#account_group').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});

$('#account_type').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
$('#status').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});

})
</script>