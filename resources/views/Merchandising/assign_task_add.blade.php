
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
		 Assign Task
	 </div>
	</div>      <!--page-title-heading-->
                            
	<div class="page-title-actions">
	 <div class="d-inline-block dropdown">
	 
     <a href="{{route('assign_task_list')}}" class="mt-3 btn btn-primary btn-lg text-white">
		  <i class="fa fa-arrow-left fa-w-20"></i> Back</a>
	  
	 </div>      <!--d-inline-block dropdown-->
	</div>      <!--page-title-actions-->
   </div>      <!--page-title-wrapper-->
  </div>         <!--app-page-title-->         
					 
  <div class="tab-content">
   <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
	<div class="main-card mb-3 card">
	 <div class="card-body"><h5 class="card-title"></h5> 
      
    <form id="form" class="" onsubmit="return checkForm(this);" action="{{ route('assign_task_save') }}"method="post">
			{{ csrf_field() }}
				<div class="form-row"> 
				<div class="col-md-4">
                <div class="position-relative form-group">
                <label for="assign_code" class="ml-2 font-weight-bold">Assign Code<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
                <input id="assign_task_code" name="assign_task_code" placeholder="" type="hidden" maxlength="25" class="form-control" value="{{ request()->route('id') ? $result->assign_task_code : $last_code }}" autocomplete="off" required>
                <input name="assign_task_code" id="assign_task_code" placeholder="" type="text" maxlength="25" class="form-control" value="{{ request()->route('id') ? $result->assign_task_code: $last_code }}" autocomplete="off" disabled="true" required>                 
                </div>
                </div>
                <div class="col-md-4">
                <div class="position-relative form-group">
                <label for="valied_from" class="ml-2 font-weight-bold">From Date<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
                <input type="date" class="form-control" name="valied_from" id="valied_from"  value="{{ request()->route('id') ? $result->valied_from : $last_code }}" autocomplete="off">
                </div>
                </div>
                <div class="col-md-4">
                <div class="position-relative form-group">
                <label for="valied_to" class="ml-2 font-weight-bold">To Date<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
                <input type="date" class="form-control" name="valied_to"  id="valied_to"  value="{{ request()->route('id') ? $result->valied_to : $last_code }}" autocomplete="off">
				</div>
				</div>
				 
				@if(count($data)>1)
				<div class="col-md-4">
                <div class="position-relative form-group">
                <label for="merchandiser" class="ml-2 font-weight-bold">Merchandiser<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
                <select class="mb-2 form-control" name="merchandiser_id[]" id="merchandiser_id" value="" required multiple > 
               
				    @if(request()->route('id'))
					@php $marchant = explode(',',$result->merchandiser_id);  @endphp
                    @foreach($data as $customer)
                   
                    <option value="{{ $customer->id }}" {{ in_array($customer->id, $marchant) ? 'selected' : '' }}>
						{{ $customer->customer_code }}-{{ $customer->customer_name }}
					</option>
                    @endforeach
					@else
					@foreach($data as $customer)
					<option value="{{$customer->id}}">{{$customer->customer_code}}-{{$customer->customer_name}}</option>
					@endforeach 
					@endif
                  </select>
             </div>
            </div>
			@else  
          <input  maxlength="120" readonly name="merchandiser_id" id="merchandiser_id"  type="hidden" class="form-control" value="{{isset($data[0]->id) ? $data[0]->id : ''}}" autocomplete="off" required>
	     @endif
        </div>
<!-- select -->
			<input class="all_baths" name="add_task" type="hidden" value="">   
			<div style="height:300px;" class="tab-pane" id="tab-eg115-1" role="tabpanel">
			@foreach($status as $teast)
			<div class="form-row" style="margin: 0px 0px 0px -70px;">
			<div class="col-4" style="padding: 0px 0px 0px 70px;" >
			<label class="font-weight-bold ml-2" for="fin_start_date"  style="margin: 20px 0px 0px 67px;">{{$teast->assign_task_name}}</label> 
			</div>
			<div class="col-5">
			 <label class='switch'  style="margin: 15px 0px 0px -20px;"> 
			<input class="all_gl" type='checkbox' id='checkbox' name='task[]' style='margin-left:100px'  value='{{$teast->id}}' @if(in_array($teast->id, $select)) checked="checked" @endif > 
			 <span class='slider round'></span>
			</label> 
		</div>  
		</div>
        @endforeach
		</div>
        @if(request()->route('id'))
        <input name="updated_id" id="updated_id" placeholder="" type="hidden"   value="{{ request()->route('id') ? $result->id : '' }}" >
        @endif
	   <div class="full-width-box text-center">
			@if(request()->route('id'))
			<button id="submit" name="btnsubmit" class="mt-3 btn btn-primary btn-lg">Update</button> 
			@else
			<button id="submit" name="btnsubmit" class="mt-3 btn btn-primary btn-lg">Save</button> 
			@endif
			<a href="{{route('asset_class_list')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Cancel</a> 
	   </div>      <!--row-->
	 </form>	   
	 </div>      <!--card-body-->
    </div>      <!--main-card mb-3 card-->
   </div>      <!--tab-pane tabs-animation fade show active-->
  </div>      <!--tab-content-->
 </div>      <!--app-main__inner-->
 @include('theme_layout/footer')
 <script>
    var jq = $.noConflict();
	 function checkForm(form)
			{ 
		form.btnsubmit.disabled = true;
		return true;
			}
    
    jq(document).ready(function()
    {
        $('input.all_gl').click(function(){
            var vals = [];
        $('.all_gl:checked').each(function(){ //could also use .map here
            vals.push($(this).val());
        });
         $('.all_baths').val(vals.join(','));
          });
     
         $('#merchandiser_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});

		 @if(count($data)<=1)
		 var distibutor_id= jq('#merchandiser_id').val();
		   @endif

         $("#merchandiser_id").change(function(){
		  var distibutor_id= jq('#merchandiser_id').val();
                 
            });  
     });
</script>
       

