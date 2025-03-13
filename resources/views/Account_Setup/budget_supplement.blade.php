@include('theme_layout/header')
@include('theme_layout/nav')
<style>
.swal2-popup{
	display: grid;
    width: 480px;
    height: 325px; 
    
} 
.parent-div{
	display: flex;
	justify-content: center; 
	align-items: center;
	
}
 .noborders > td {
  border: none;
}

</style>
<div class="app-main__outer"> 
 <div class="app-main__inner">
  <div class="app-page-title">  
   <div class="page-title-wrapper">
    <div class="page-title-heading"> 
      
<div>  
{{ request()->route('id') ? 'Edit ' : 'Add ' }} 
Budget Allocation
@php 
$year='';
$month='';
$performance_chart='';

@endphp
@if(Session::has('year'))
@php 
$year  = Session::get('year');
$month = Session::get('month');
$performance_chart = Session::get('get_data_chart');
@endphp
@endif
</div> 
           </div>
		 <div class="page-title-actions"> 
          <div class="d-inline-block dropdown">
		<a href="{{route('budget_supplement_list')}}" class="mt-3 btn btn-primary btn-lg"> <i class="fa fa-arrow-left fa-w-20"></i> Back</a> 
      </div>
    </div>  
  </div>
</div>    
        
<div class="tab-content">
 <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
  <div class="main-card mb-3 card">
   <div class="card-body">
    <form id="" class=""  onsubmit="return checkForm(this);" action="{{ route('budget_supplement_store') }}" method="post">
{{ csrf_field() }}
     <div class="form-row">
      <div class="col-md-4">
       <div class="position-relative form-group">
        <label class="font-weight-bold mb-2" for="budget_code" class="">Budget Supplement Code</label>
@if(request()->route('id'))
         <input name="updated_id" id="updated_id" value="{{ request()->route('id') }}" type="hidden" autocomplete="off">
         <input maxlength="20"name="budget_supplement_code" id="budget_supplement_code" value="{{$get_data->budget_supplement_code}}" type="text" class="form-control" autocomplete="off" required readonly>
@else
         <input maxlength="20"name="budget_supplement_code" id="budget_supplement_code" value="{{$last_code}}" type="text" class="form-control" autocomplete="off" required readonly> 
@endif
       </div>   <!--position-relative form-group-->
      </div>
	 
  	 
	<div class="col-md-4">
	  	<div class="position-relative form-group">
	   	<label class="font-weight-bold ml-2" for="cost_center" class="">Cost Center</label>
		@if(request()->route('id'))
       	<input name="updated_id" id="updated_id" value="{{ request()->route('id') }}" type="hidden" autocomplete="off">  
		 <input  autocomplete="off"    name="" id="" type="text" class="form-control" 
		 value="{{ucfirst($get_data->cost_center_code)}} - {{ucfirst($get_data->cost_center_name)}}" readonly > 
		  <input  autocomplete="off"   required name="cost_center_id" id="cost_center_id" type="hidden" class="form-control" 
		 value="{{ucfirst($get_data->cost_center_id)}}"  >   
		@else
        <select required name="cost_center_id" id="cost_center" class="form-control cost_center_empty">
		 	<option value=""> </option>
		 	@foreach($costcenter as $deviceName)
         	<option value="{{ $deviceName->id }}">{{ $deviceName->cost_center_code }} - {{ ucfirst($deviceName->cost_center_name) }}  
		 	</option>
		 	@endforeach
        </select>
		@endif
      	</div>   
	</div> 

	 <div class="col-md-4">
       <label class="font-weight-bold mb-2" >Year</label>
       <select class="form-control" name="year" id="year_id"> 
	   @if(request()->route('id'))
	    @for ($year = 2024; $year <= 2030; $year++)
            <option value="{{ $year }}" @if($year == $get_data->year) selected @endif>{{ $year }}</option>
        @endfor)
		@else 
        <option value=""></option>
         @for ($year = 2024; $year <= 2030; $year++)
                <option value="{{ $year }}">{{ $year }}</option>
            @endfor
			@endif
     </select> 
      </div> 
 

	<div class="col-md-4">
    <label class="font-weight-bold mb-2">Month</label>
    <select class="form-control" name="monthss" id="month_id"> 
		@if(request()->route('id'))
       
		 @for ($month = 1; $month <= 12; $month++)
            @php
                $monthName = date('F', mktime(0, 0, 0, $month, 1));
            @endphp
			 <option value="{{ $monthName }}" @if($get_data->month == $monthName) selected @endif>{{ $monthName }}</option>            
        @endfor
       
		@else
		 <option value=""></option>
 @for ($month = 1; $month <= 12; $month++)
            <option value="{{ date('F', mktime(0, 0, 0, $month, 1)) }}">{{ date('F', mktime(0, 0, 0, $month, 1)) }}</option>
        @endfor
		
		@endif
    </select>
</div> 

			 
	 <div class="col-md-4">
	  <div class="position-relative form-group">
	   <label class="font-weight-bold ml-2" for="budget_amount" class="">Budget Amount</label>
	   <input onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)" autocomplete="off"   required name="budget_amount" id="budget_amount" type="text" class="form-control" value="{{ request()->route('id') ? $get_data->budget_amount : '' }}"  >  
	  </div>  
	 </div>  
  

 </div>  
	 <div class="full-width-box text-center"> 
@if(request()->route('id'))
     <button id="submit" name="btnsubmit" class="mt-3 btn btn-primary btn-lg">Update</button> 
@else
	 <button id="submit" name="btnsubmit" class="mt-3 btn btn-primary btn-lg">Save</button>
@endif				
     <a href="{{route('budget_supplement_list')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Cancel</a>
	 </div>
    </form>
   </div>
  </div>
 </div>
</div>   
</div> 
@include('theme_layout/footer')
			 
 <script>
  
	 var jq = $.noConflict();
	  
	    jq(document).ready(function(){ 

			$('#status').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});	 
			$('#year_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
			$('#cost_center').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
			$('#month_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	
			@if(request()->route('id'))
			 
			 
			 
			 @endif 
		 
				
			 
			   
				 
		    
		 });
		 
		  
		    
 </script>
   
                

