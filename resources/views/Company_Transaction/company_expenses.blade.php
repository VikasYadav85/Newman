@include('theme_layout/header')
@include('theme_layout/nav')
     
<div class="app-main__outer">
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper"> 
    <div class="page-title-heading"> 
      
      <div>{{ request()->route('id') ? 'Edit' :'Add '}} Administration Expenses </div> 
     </div> 
     <div class="page-title-actions"> 
      <div class="d-inline-block dropdown">
       <a href="{{route('company_expenses_list')}}" class="mt-3 btn btn-primary btn-lg text-white"> 
       <i class="fa fa-arrow-left fa-w-20"></i> Back</a>
      </div> 
     </div> 
    </div>    <!--page-title-wrapper-->
   </div>     <!--app-page-title-->       
           
   <div class="tab-content">
    <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
     <div class="main-card mb-3 card">
      <div class="card-body">
       <form class="" onsubmit="return checkForm(this);" action="{{ route('company_expenses_store') }}" method="post" enctype="multipart/form-data">
       {{ csrf_field() }}
       <div class="form-row">
        <div class="col-md-4">
         <div class="position-relative form-group">
          <label class="font-weight-bold mb-2" for="expense_no" class="">Expense Code<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
          <input maxlength="20"name="expense_no" id="expense_no" value="{{$last_code}}" type="text" class="form-control" autocomplete="off" required readonly>
          <input name="updated_id" id="updated_id" value="{{ request()->route('id') }}" type="hidden" autocomplete="off">
         </div>   <!--position-relative form-group-->
        </div>
      
        @if(count($warehouse)>1)
            <div class="col-md-4" >
                 <div class="position-relative form-group">
                   <label for="select_warehouse" class="font-weight-bold"> Warehouse<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label> 
                      <select class="mb-2 form-control warehouse" name="warehouse" id="warehouse_id" >
                           <option value=""> </option>
                           @if(request()->route('id')) 
                           @foreach($warehouse as $warehouse_name)
                             <option {{$get_data->warehouse_id == $warehouse_name->id ? 'selected' : '' }} value="{{$warehouse_name->id}}">{{$warehouse_name->warehouse_code}} - {{$warehouse_name->warehouse_name}}  </option>
                           @endforeach
                           @else
                           @foreach($warehouse as $warehouse_name)
                             <option value="{{$warehouse_name->id}}">{{$warehouse_name->warehouse_code}} - {{$warehouse_name->warehouse_name}}  </option>
                           @endforeach
                           @endif
                        </select>
                  </div>         <!--position-relative form-group-->
            </div> 
          @else
          <input  maxlength="120" readonly name="warehouse" id="warehouse_id"  type="hidden" class="form-control" value="{{isset($warehouse[0]->id) ? $warehouse[0]->id : ''}}" autocomplete="off" required>
          @endif
  
        <div class="col-md-4">
        
         <div class="position-relative form-group">
          <label class="font-weight-bold mb-2" for="expense_type" class="">Expense Type<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
          <select class="mb-2 form-control" name="expense_type" id="expense_type" required>
         @if(request()->route('id')) 
    
          @foreach($expense_type as $expense_type_name)
            
           <option {{$get_data->expense_type == $expense_type_name->id ? 'selected' : '' }} value ="{{$expense_type_name->id}}">{{$expense_type_name->expense_code}} - {{$expense_type_name->expense_name}}
           </option>
        
          @endforeach
    
         @else 
           <option value=""> </option>
     
          @foreach($expense_type as $expense_type_name)
             
            <option  value ="{{$expense_type_name->id}}">{{$expense_type_name->expense_code}} - {{$expense_type_name->expense_name}}</option>
         
          @endforeach
     
         @endif
          </select>
         </div>    <!--position-relative form-group-->
        </div>

        <div class="col-md-4">
          <div class="position-relative form-group">
         <label class="font-weight-bold mb-2" for="expense_type" class="">Payment GL<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
         <select class="mb-2 form-control" name="exp_cr_gl" id="exp_cr_gl" required>
        @if(request()->route('id')) 
         @foreach($company_exp_gl as $exp_gl)
          <option {{$get_data->exp_cr_gl == $exp_gl->id ? 'selected' : '' }} value ="{{$exp_gl->id}}">{{$exp_gl->gl_code}} - {{$exp_gl->gl_name}}
          </option>
         @endforeach   
        @else 
          <option value=""> </option>    
          @foreach($company_exp_gl as $exp_gl)            
           <option  value ="{{$exp_gl->id}}">{{$exp_gl->gl_code}} - {{$exp_gl->gl_name}}</option>
         @endforeach
          @endif
         </select>
        </div>    <!--position-relative form-group-->
       </div>

       
		<div class="col-md-4">
		 <div class="position-relative form-group">
		  <label class="font-weight-bold mb-2" for="expense_date" class="">Expense Date<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		  <input  maxlength="120" name="expense_date" id="expense_date" placeholder="" type="date" class="form-control" value="{{ request()->route('id') ? $get_data->expense_date : '' }}" autocomplete="off" required>
		 </div>
		</div>
        
		<div class="col-md-4">
         <div class="position-relative form-group">
          <label  class="font-weight-bold mb-2" for="expense_amt" class="">Expense Amount<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
          <input maxlength="8" name="expense_amt" id="expense_amt" value="{{ request()->route('id') ? $get_data->expense_amount : ''}}"  type="text" class="form-control" onkeypress="return isNumber(event);" autocomplete="off" required>
         </div>    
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
          <label class="font-weight-bold mb-2" for="comment" class="">Comment<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
          <input maxlength="200" name="comment" id="comment"  type="text" value="{{ request()->route('id') ? $get_data->comment : ''}}"  class="form-control" autocomplete="off" required>
         </div>    <!--position-relative form-group-->
        </div>
       </div>    <!--form row-->
    
       <div class="full-with-box text-center">
                
         @if(request()->route('id'))
                  
          <button type="submit" name="btnsubmit" class="mt-3 btn btn-primary btn-lg">Update</button>
                  
         @else 
                   
          <button type="submit" name="btnsubmit" class="mt-3 btn btn-primary btn-lg">Save</button>
                  
         @endif
                  
         <a href="{{route('company_expenses_list')}}" class="mt-3 btn btn-secondary ml-2 btn-lg">Cancel</a>
        </div>    <!--form row-->
             
       </form>
      </div>    <!-- card body-->
     </div>     <!--main-card mb-3 card-->
    </div>     <!--tab-pane tabs-animation fade show active-->
   </div>    <!--tab-content-->
 </div>     <!--app-main__inner-->
        
@include('theme_layout/footer')
 <script>
 var jq = $.noConflict();
 function checkForm(form)
			{ 
		form.btnsubmit.disabled = true;
		return true;
			}
    jq(document).ready(function(){
	$('#warehouse_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	$('#expense_type').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	$('#exp_cr_gl').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
});
 </script>
        