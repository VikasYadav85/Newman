@include('theme_layout/header')
@include('theme_layout/nav')

<style>
	.switch {
	  position: relative;
	  display: inline-block;
	  width: 60px;
	  height: 34px;
	}
	
	.switch input { 
	  opacity: 0;
	  width: 0;
	  height: 0;
	}
	
	.slider {
	  position: absolute;
	  cursor: pointer;
	  top: 0;
	  left: 0;
	  right: 0;
	  bottom: 0;
	  background-color: #ccc;
	  -webkit-transition: .4s;
	  transition: .4s;
	}
	
	.slider:before {
	  position: absolute;
	  content: "";
	  height: 26px;
	  width: 26px;
	  left: 4px;
	  bottom: 4px;
	  background-color: white;
	  -webkit-transition: .4s;
	  transition: .4s;
	}
	
	input:checked + .slider {
	  background-color: #2196F3;
	}
	
	input:focus + .slider {
	  box-shadow: 0 0 1px #2196F3;
	}
	
	input:checked + .slider:before {
	  -webkit-transform: translateX(26px);
	  -ms-transform: translateX(26px);
	  transform: translateX(26px);
	}
	
	/* Rounded sliders */
	.slider.round {
	  border-radius: 34px;
	}
	
	.slider.round:before {
	  border-radius: 50%;
	}
	</style>
<div class="app-main__outer">               
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
    <div class="page-title-heading">
	  
	 
	    <div>  
		 {{ request()->route('id') ? 'Edit ' : 'Add ' }}
		 Opening Balance
	    </div>					 		   
    </div>
	
		<div class="page-title-actions">                                
		 <div class="d-inline-block dropdown">
		  <a href="{{route('opening_balance_list')}}" class="mt-3 btn btn-primary btn-lg"> <i class="fa fa-arrow-left fa-w-20"></i> Back</a>                                  
		 </div>
		</div>   
   </div>
  </div>  

		<div class="tab-content">
		 <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
		  <div class="main-card mb-3 card">
		   <div class="card-body">
			<form  id="" class="" onsubmit="return checkForm(this);" action="{{ route('opening_balance_store') }}" method="post">
			{{ csrf_field() }}
			 

			  
		<div class="form-row">

		<div class="col-md-4" style="padding: 11px 0px 0px 80px;">
		 <div class="position-relative form-group"><label class="font-weight-bold ml-2" for="fin_start_date" class="">Financial Year<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>

		 </div>
	    </div>

		<div class="col-md-5">
			<select class="mb-2 form-control" name="financial_year" id="financial_year" required="required"> 
				<option value=""></option>
				@foreach($financial_year as $financial_year)
			     <option value="{{$financial_year->start_date}} / {{$financial_year->end_date}}" >{{ $financial_year->start_date}} - {{$financial_year->end_date}}</option>	
			   @endforeach
		   </select>
		 </div>
		</div>

		<div class="form-row">

		<div class="col-4" style="padding: 0px 0px 0px 70px;">
			<label class="font-weight-bold ml-2" for="fin_start_date"  style="margin: 20px 0px 0px 0px;">All GL Code</label> 
		</div>

		 <div class="col-5">
			<label class='switch'  style="margin: 15px 0px 0px 0px;"> 
				<input class="all_gl" type='checkbox' id='checkbox' name='checkbox' style='margin-left:100px'  value=''> 
					<span class='slider round'></span>
			</label> 
		</div>

		</div>

		<div class="form-row" style="margin: 8px 0px 0px 0px;">

		<div class="col-4" style="padding: 21px 0px 0px 66px;">
			<label class="font-weight-bold ml-2" for="fin_start_date">Specific GL Code</label> 
		</div>

		<div class="col-5" >
		<label class='switch' style="margin: 15px 0px 0px 0px;"> 
			<input class="specific_gl" type='checkbox' id='checkbox' name='checkbox' style='margin-left:100px'  value=''> 
					<span class='slider round'></span>
			</label> 
		</div>

		</div>



		<input class="" type='hidden' id='filter_gl' name='filter_gl' style='margin-left:100px'  value='0'> 	
		
		<div class="form-row " id="gl_div" style="display: none; margin: 25px 0px 0px 0px;">

			<div class="col-md-4" style="padding: 17px 0px 0px 80px;">
				<div class="position-relative form-group">
				<label for="gl_code" class="ml-2 font-weight-bold">GL Code</label>
				</div>
			</div>	

			<div class="col-md-5">
			<select class="mb-2 form-control" name="gl_id" id="gl_id"  > 
				<option value=""></option>
				@if(request()->route('id'))
				@foreach($gl as $gl1)
				<option <?php if($data->gl_id == $gl1->id) echo 'selected'; ?> value="{{$gl1->id}}" >{{ $gl1->gl_code}} - {{$gl1->gl_name}}</option>	
				@endforeach
				@else
				@foreach($gl as $gl1)
				<option value="{{$gl1->id}}" >{{ $gl1->gl_code}} - {{$gl1->gl_name}}</option>	
				@endforeach
				@endif
			</select> 
			<input type="hidden" id="updated_id" name="updated_id" value="{{ request()->route('id') ? $data->id : '' }}">
			</div>
				
	    
      	</div>
										   									
		<div class="full-width-box text-center">
		  @if(request()->route('id'))
		   <button name="btnsubmit" class="mt-3 btn btn-primary btn-lg">Update</button>
		  @else 
		   <button name="btnsubmit" type="submit" class="mt-3 btn btn-primary btn-lg">Save</button>
		  @endif
		    <a href="{{route('opening_balance_list')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Cancel</a>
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
		function checkForm(form)
			{ 
                var specific_gl=jq('.specific_gl').val();
				var all_gl=jq('.all_gl').val();
				if(!all_gl)
				{
					if(specific_gl = null || specific_gl == 0)
					{
						Swal.fire({
								icon: 'error',
								title: 'Please Check Specific GL Or All GL !',
								})
						return false;
					}
				}

				
				form.btnsubmit.disabled = true;
				return true;



			}
			
   jq(document).ready(function(){

	$('#gl_id').SumoSelect({ selectAll:true,search: true,   triggerChangeCombined : true});
	$('#financial_year').SumoSelect({ selectAll:true,search: true,   triggerChangeCombined : true});

	$(".specific_gl").change(function(){
		  jq('#filter_gl').val(1);
		 
        if(this.checked){
				$(".all_gl").prop('checked', false);
				jq('.specific_gl').val(1);
				$("gl_id").prop('required',true);
		   		$('#gl_div').show();
		   }else{
			   	jq('.specific_gl').val(0);
			   	$("gl_id").prop('required',false);
		   		$('#gl_div').hide();
		   }

	  });


	  $(".all_gl").change(function(){
		  jq('#filter_gl').val(0);
		   if(this.checked){
			 $(".specific_gl").prop('checked', false);
			 jq('.all_gl').val(1);
		   }else{
			jq('.all_gl').val(0);
		   }
		   $("gl_id").removeAttr("required", "required");
		   $('#gl_div').hide();
	  });

   });

</script>