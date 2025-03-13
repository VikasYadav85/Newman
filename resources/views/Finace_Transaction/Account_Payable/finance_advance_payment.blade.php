@include('theme_layout/header')
@include('theme_layout/nav')
     
<div class="app-main__outer">
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper"> 
    <div class="page-title-heading"> 
      
      <div>{{ request()->route('id') ? 'Edit' :'Add '}} Advance Payment</div> 
     </div> 
     <div class="page-title-actions"> 
      <div class="d-inline-block dropdown">
       <a href="{{route('finance_advance_payment_list')}}" class="mt-3 btn btn-primary btn-lg text-white"> 
       <i class="fa fa-arrow-left fa-w-20"></i> Back</a>
      </div> 
     </div> 
    </div>    <!--page-title-wrapper-->
   </div>     <!--app-page-title-->       
           
   <div class="tab-content">
    <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
     <div class="main-card mb-3 card">
      <div class="card-body">
       <form class="" onsubmit="return checkForm(this);" action="{{ route('finance_advance_payment_store') }}" method="post" enctype="multipart/form-data">
       {{ csrf_field() }}
       <div class="form-row">
        <div class="col-md-4">
         <div class="position-relative form-group">
          <label class="font-weight-bold mb-2" for="fin_advance_paym_code" class="">Advance Payment Code<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
          <input maxlength="20"name="fin_advance_paym_code" id="fin_advance_paym_code" value="{{$last_code}}" type="text" class="form-control" autocomplete="off" required readonly>
          <input name="updated_id" id="updated_id" value="{{ request()->route('id') }}" type="hidden" autocomplete="off">
		     </div>   <!--position-relative form-group-->
        </div>

        <div class="col-md-4">
		 <div class="position-relative form-group">
		  <label class="font-weight-bold mb-2" for="adv_date" class="">Advance Payment Date<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		  <input  maxlength="120" name="adv_date" id="adv_date" placeholder="" type="date" class="form-control" value="{{ request()->route('id') ? $get_data->adv_date : '' }}" autocomplete="off" required>
		 </div>
		</div>
        
      	<div class="col-md-4">
		 <div class="position-relative form-group">
		  <label class="font-weight-bold mb-2" for="supplier_id" class=""> Vender<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		 
      <select type="text" id="supplier_id" name="supplier_id" class="form-control supplier_id" required>
			 
       @if(request()->route('id'))
			 @foreach($vender as $suppli)
			 <option {{$get_data->supplier_id == $suppli->id ? 'selected' : ''}} value ="{{$suppli->id}}" >{{$suppli->supplier_code}} - {{$suppli->supplier_name}} </option>
       
       @endforeach
       @else
       <option value=""></option>
       @foreach($vender as $suppli)
			 <option   value ="{{$suppli->id}}" >{{$suppli->supplier_code}} - {{$suppli->supplier_name}}</option>
			 @endforeach
       @endif
			 </select> 
        </div>
		</div>
      
    <div class="col-md-4"  style=" ">
		   <div class="position-relative form-group">
			  <label  class="font-weight-bold mb-2" for="adv_bank_gl" class="">Select GL</label>
			  <select type="text" id="adv_bank_gl" name="adv_bank_gl" class="form-control adv_bank_gl" required>
			  @if(request()->route('id'))
			 @foreach($glmaster as $glmaster)
			 <option  {{$get_data->adv_bank_gl == $glmaster->id ? 'selected' : ''}} value ="{{$glmaster->id}}" >{{$glmaster->gl_code}} - {{$glmaster->gl_name}}</option>
			 @endforeach
       @else
       <option value=""></option>
       @foreach($glmaster as $glmaster)
			 <option value ="{{$glmaster->id}}" >{{$glmaster->gl_code}} - {{$glmaster->gl_name}}</option>
			 @endforeach
       @endif
			 </select> 
		   </div>   
		  </div>

      <div class="col-md-4">
		 <div class="position-relative form-group">
		  <label class="font-weight-bold mb-2" for="cost_center_id" class=""> Cost Center<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		 
      <select type="text" id="cost_center_id" name="cost_center_id" class="form-control cost_center_id" required>
			 
       @if(request()->route('id'))
			 @foreach($cost_center as $cost)
			 <option {{$get_data->cost_center_id == $cost->id ? 'selected' : ''}} value ="{{$cost->id}}" >{{$cost->cost_center_code}} - {{$cost->cost_center_name}} </option>
       
       @endforeach
       @else
       <option value=""></option> 
       @foreach($cost_center as $cost)
			 <option   value ="{{$cost->id}}" >{{$cost->cost_center_code}} - {{$cost->cost_center_name}}</option>
			 @endforeach
       @endif
			 </select> 
        </div>
		</div>
         
		<div class="col-md-4">
         <div class="position-relative form-group">
          <label  class="font-weight-bold mb-2" for="adv_amount" class="">Advance Amount<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
          <input maxlength="8" name="adv_amount" id="adv_amount" value="{{ request()->route('id') ? $get_data->adv_amount : ''}}"  type="text" class="form-control" onkeypress="return isNumber(event);" autocomplete="off" required>
         </div>    
        </div>

        <div class="col-md-12">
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
                  
         <a href="{{route('finance_advance_payment_list')}}" class="mt-3 btn btn-secondary ml-2 btn-lg">Cancel</a>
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
	$('#adv_bank_gl').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	$('#cost_center_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true}); 
	$('#supplier_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});

});
 </script>
        