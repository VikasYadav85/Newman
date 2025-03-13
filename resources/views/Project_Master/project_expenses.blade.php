comming_range_    @include('theme_layout/header')
@include('theme_layout/nav')

<div class="app-main__outer"> 
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
    <div class="page-title-heading">
      
	 <div>  
      {{ request()->route('id') ? 'Edit ' : 'Add ' }} 
	   Project Expenses 
	 </div> 
	</div>     <!--page-title-heading-->
	    @php 
	         $role=login_role_info();
			 $route1=explode(",",$role->route_id);
		@endphp 
 
    <div class="page-title-actions"> 
     <div class="d-inline-block dropdown">
	 
      <a id="back" class="mt-3 btn btn-primary btn-lg text-white">
      <i class="fa fa-arrow-left fa-w-20 text-white"></i> Back</a>
	  
     </div>     <!--d-inline-block dropdown-->
    </div>       <!--page-title-actions-->
   </div>        <!--page-title-wrapper-->
  </div>         <!--app-page-title-->     

  <div class="tab-content">
   <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
    <div class="main-card mb-3 card">
     <div class="card-body">
	  <form class="" action="{{ route('project_expenses_store') }}" method="post" enctype="multipart/form-data" onsubmit="return checkForm(this);">
	   {{ csrf_field() }}
	 <div class="form-row">
	  <div class="col-md-4">
	   <div class="position-relative form-group">
	   
	    <label  class="font-weight-bold" for="project_expense_code" class=""> Expense Code<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		 <input maxlength="120"name="project_expense_code" id="project_expense_code" value="{{ request()->route('id') ? $get_data->project_expense_code : $last_code }}"  type="text" autocomplete="off" class="form-control" required readonly > 
		 <input name="updated_id" id="updated_id" value="{{ request()->route('id') }}" type="hidden" autocomplete="off">
		 
	   </div>   <!--position-relative form-group-->
	  </div>
	  
	   <div class="col-md-4">
	   <div class="position-relative form-group">
	    <label class="font-weight-bold" for="expense_type" class="">Expense Type<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
	    <select class="mb-2 form-control" name="project_type_id" id="project_type_id" required >
		
		@if(request()->route('id')) 
		@foreach($project_type as $expense_type_name)
		<option {{$get_data->project_type_id == $expense_type_name->id ? 'selected' : '' }} value ="{{$expense_type_name->id}}">{{$expense_type_name->expense_code}} - {{$expense_type_name->expense_name}}</option>
		@endforeach 
		@else 
		
     	<option value=""> </option> 
		@foreach($project_type as $expense_type_name)
		<option  value ="{{$expense_type_name->id}}">{{$expense_type_name->expense_code}} - {{$expense_type_name->expense_name}}</option>
		@endforeach 
		@endif 
		</select>
	   </div>       <!--position-relative form-group-->
	  </div>         
	  
	  
	  <div class="col-md-4">
          <div class="position-relative form-group">
         <label class="font-weight-bold mb-2" for="expense_type" class="">Project<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
         <select class="mb-2 form-control" name="supplier_id" id="supplier_id" required>
        @if(request()->route('id')) 

			@foreach($project as $suppl)
			<option {{$get_data->supplier_id == $suppl->id ? 'selected' : '' }} value ="{{$suppl->id}}">{{$suppl->project_no}}-{{$suppl->project_title}}
			</option>
			@endforeach   

        @else 		 

            <option value=""> </option>    
			@foreach($project as $suppl)            
			<option  value ="{{$suppl->id}}">{{$suppl->project_no}}-{{$suppl->project_title}}</option>
			@endforeach

          @endif
         </select>
        </div>    <!--position-relative form-group-->
       </div>


	    <div class="col-md-4">
          <div class="position-relative form-group">
         <label class="font-weight-bold mb-2" for="expense_type" class="">Payment GL<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
         <select class="mb-2 form-control" name="project_expense_gl" id="project_expense_gl" required>
        @if(request()->route('id')) 
         @foreach($projec_exp_gl as $exp_gl)
          <option {{$get_data->project_expense_gl == $exp_gl->id ? 'selected' : '' }} value ="{{$exp_gl->id}}">{{$exp_gl->gl_code}} - {{$exp_gl->gl_name}}
          </option>
         @endforeach   
        @else 
          <option value=""> </option>    
          @foreach($projec_exp_gl as $exp_gl)            
           <option  value ="{{$exp_gl->id}}">{{$exp_gl->gl_code}} - {{$exp_gl->gl_name}}</option>
         @endforeach
          @endif
         </select>
        </div>    <!--position-relative form-group-->
       </div>
      
	  
	  <div class="col-md-4">
       <div class="position-relative form-group">
	   
	    <label class="font-weight-bold" for="expense_date" class=""> Expense Date<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		<input  maxlength="120" name="expense_date" id="expense_date" placeholder="" type="date" class="form-control" value="{{ request()->route('id') ? $get_data->expense_date : '' }}" autocomplete="off" required>
		
	   </div>    <!--position-relative form-group-->
      </div>
	   
	  <div class="col-md-4">
	   <div class="position-relative form-group">
	   
		<label  class="font-weight-bold" for="expense_amount" class=""> Expense Amount<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		<input maxlength="15" name="expense_amount" id="expense_amount" value="{{ request()->route('id') ? $get_data->expense_amount : '' }}"  type="text" class="form-control" onkeypress="return isNumber(event);" autocomplete="off" required >
		
	   </div>     <!--position-relative form-group-->
	  </div>

	  <div class="col-md-4">
         <div class="position-relative form-group">
          <label  class="font-weight-bold mb-2" for="expense_amt" class="">Entered By<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
          <input maxlength="8" name="" id="" value="{{$login_user->first_name}}"  type="text" class="form-control" readonly onkeypress="return isNumber(event);" autocomplete="off" required>
          <input   name="entered_by" id="entered_by" value="{{ $login_user->id}}"  type="hidden" class="form-control" onkeypress="return isNumber(event);" autocomplete="off" required>
        
        </div>    
        </div>
	   
	  <div class="col-md-4">
	   <div class="position-relative form-group">
	   
		<label class="font-weight-bold" for="comment" class="">Remark<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		<input maxlength="20" name="remark" id="remark"  type="text" value="{{ request()->route('id') ? $get_data->remark : '' }}"  class="form-control" autocomplete="off" required >
		
	   </div>      <!--position-relative form-group-->
	  </div> 

	   <div class="col-md-4">
	   <div class="position-relative form-group">
	   @if(request()->route('id'))
		<label class="font-weight-bold" for="comment" class="">Upload Document</label>
		  <a href="{{ asset('storage/app/public/images/'.$get_data->expense_image) }}" data-lightbox="photos"> view </a>
		<input maxlength="20" name="expense_image" id="expense_image"  type="file" value="{{ request()->route('id') ? $get_data->expense_image : '' }}"  class="form-control" autocomplete="off"  >
		@else 
		<input maxlength="20" name="expense_image" id="expense_image"  type="file" value="{{ request()->route('id') ? $get_data->expense_image : '' }}"  class="form-control" autocomplete="off"  >
		 
		@endif
	   </div>      <!--position-relative form-group-->
	  </div> 

	 </div>        <!--form-row-->
	
	<div class="full-with-box text-center">
	
	  @if(request()->route('id'))
	  <button type="submit" class="mt-3 btn btn-primary btn-lg" name="btnsubmit">Update</button>
	  @else 
	  <button type="submit" class="mt-3 btn btn-primary btn-lg" name="btnsubmit">Save</button>
	  @endif
	   <a href="{{route('route_expenses_list')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Cancel</a>
	     
	</div>      <!--form-row-->
    </form>
   </div>       <!--card-body-->
  </div>       <!--main-card mb-3 card-->
 </div>       <!--tab-pane tabs-animation fade show active-->
</div>       <!--tab-content-->
</div>      <!--app-main__inner-->

@include('theme_layout/footer')
				
<script>

function checkForm(form)
			{ 
		form.btnsubmit.disabled = true;
		return true;
			}

 var jq = $.noConflict();
   jq(document).ready(function(){
	    jq("#back").click(function(){
		   window.history.back();
	   })
   
	   $('#project_type_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	   $('#expense_type').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	   $('#project_expense_gl').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	   $('#supplier_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
 
   });
</script>		