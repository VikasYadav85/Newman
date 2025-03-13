@include('theme_layout/header')
@include('theme_layout/nav')
<style>
.swal2-popup{
	display: grid;
    width: 403px;
    height: 278px;
  margin-right: 70%; 
} 
</style>
<div class="app-main__outer"> 
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
    <div class="page-title-heading">  
            <div>  
		   {{ request()->route('id') ? 'Edit ' : 'Add ' }} 
			 Asset Depreciation    
		   </div> 
           </div>
		<div class="page-title-actions">
	 <div class="d-inline-block dropdown">
	 
     <a href="{{route('asset_depreciation_list')}}" class="mt-3 btn btn-primary btn-lg text-white">
		  <i class="fa fa-arrow-left fa-w-20"></i> Back</a>
	  
	 </div>      <!--d-inline-block dropdown-->
	</div>  
  </div>
</div>    
        
		<div class="tab-content">
          <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
             <div class="main-card mb-3 card">
               <div class="card-body">
                 <form id="" class="" action="{{ route('asset_depreciation_store') }}" method="post"> 
				  {{ csrf_field() }}
                   <div class="form-row">
				   
				   <div class="col-md-4">
                    <div class="position-relative form-group">
                    <label class="font-weight-bold ml-2" for="asset_class_id" class="">Asset Class<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
					 <select required  name="asset_class_id" id="asset_class_id" class="form-control"> 
					 <option value=""></option>
					  @if(request()->route('id')) 
					    
				     @foreach($asset_class as $get_data1)
				     <option {{$get_data->asset_class_id == $get_data1->id ? 'selected' : '' }} value ="{{ $get_data1->id }}">
				     {{ $get_data1->asset_class_code }} - {{ ucfirst($get_data1->asset_class_name) }} </option>
				     @endforeach		
                     <input name="updated_id" id="updated_id" value="{{ request()->route('id') }}" type="hidden" autocomplete="off"> 				
			         @else   
					 @foreach($get_data as $get_data)
                     <option value="{{ $get_data->id }}">
					  {{ $get_data->asset_class_code }} - {{ ucfirst($get_data->asset_class_name) }}
					 </option>
					 @endforeach
					 @endif
					  </select>  
					 </div> 
                    </div> 
					
					<div class="col-md-4">
                       <div class="position-relative form-group">
                          <label class="font-weight-bold ml-2" for="asset_category_name" class="">Asset Category<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
						  @if(request()->route('id'))
							<input name="updated_id" id="updated_id" value="{{ request()->route('id') }}" type="hidden" autocomplete="off"> 
						  <input  name="asset_category_id" id="asset_category_id_edit" value="{{ request()->route('id') ? $get_data->asset_category_id : '' }}" type="hidden">
							  <select required  name="asset_Category_id" id="asset_Category_id" class="form-control">  </select>
							  @else
                           <select required  name="asset_Category_id" id="asset_Category_id" class="form-control">  </select>
					   @endif
					   </div>  
                    </div>
					 
			  <div class="col-md-4">
				<div class="position-relative form-group">
				 <label for="depreciaton_method" class="ml-2 font-weight-bold">Depreciation Method<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label> 
				  <select name="depreciaton_method" id="depreciaton_method" class="form-control " required>
					<option value=""></option>   
					@if(request()->route('id'))
					@foreach($depreciaton_method as $depreciaton_method)
					<option {{$get_data->depreciaton_method == $depreciaton_method->id ? 'selected' : '' }} value="{{$depreciaton_method->id}}">{{$depreciaton_method->depresion_code}} - {{ucfirst($depreciaton_method->description)}}</option>
					@endforeach
					@else
					@foreach($depreciaton_method as $depreciaton_method)
					<option value="{{$depreciaton_method->id}}">{{$depreciaton_method->depresion_code}} - {{ucfirst($depreciaton_method->description)}}</option>
					@endforeach
					@endif
				 </select>
			   </div>
			 </div> 
					 
					<div class="col-md-4">
                       <div class="position-relative form-group">
                          <label class="font-weight-bold ml-2" for="depreciation_apply" class="">Depreciation Apply<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
                           <select required  name="depreciation_apply" id="depreciation_apply" class="form-control">
						   @if(request()->route('id'))
							 <option value=""> </option>
							<option {{ $get_data->depreciaton_apply == 'Monthly' ? 'selected' : '' }} value="Monthly">Monthly</option>
							<option {{ $get_data->depreciaton_apply == 'Yearly' ? 'selected' : '' }} value="Yearly">Yearly</option> 
							   
					       @else
							<option value=""> </option>
							<option value="Monthly">Monthly</option>
							<option value="Yearly">Yearly</option> 
						   @endif
						   </select>
					   </div>  
                    </div>
					  
				   <div class="col-md-4">
                       <div class="position-relative form-group">
                          <label class="font-weight-bold ml-2" for="depreciation_value" class="">Depreciation Value<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
                          <input autocomplete="off" required name="depreciation_value" id="depreciation_value" type="text" class="form-control" value="{{ request()->route('id') ? $get_data->depreciaton_value : '' }}"   onkeypress="return isNumberKey(event)"> 
					   </div>  
                    </div> 
    
					<div class="col-md-4">
			 <div class="position-relative form-group">
				<label class="font-weight-bold ml-2">Debit Gl<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
				<input autocomplete="off" required name="debit_gl" id="debit_gl" type="text" class="form-control" value="{{ request()->route('id') ? number_format($get_data->debit_gl,2) : '' }}"   onkeypress="return isNumberKey(event)"> 
			 </div>  
		   </div>

		   <div class="col-md-4">
			 <div class="position-relative form-group">
				<label class="font-weight-bold ml-2">Credit Gl<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
				<input autocomplete="off" required name="credit_gl" id="credit_gl" type="text" class="form-control" value="{{ request()->route('id') ? number_format($get_data->credit_gl,2) : '' }}"   onkeypress="return isNumberKey(event)"> 
			 </div>  
		   </div>   

					<input autocomplete="off" maxlength="120" name="asset_depreciation_id_edit" id="asset_depreciation_id_edit"  type="hidden" class="form-control" value="{{ request()->route('id') ? $get_data->id : '' }}" required > 
				    
	  <div class="col-md-4">
         <div class="position-relative form-group"><label for="status" class="ml-2 font-weight-bold"> Status<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
			<select class="mb-2 form-control" name="status" id="status" required > 
			 @if(request()->route('id'))  
               <option> </option>
               <option {{ $get_data->status == 'active' ? 'selected' : '' }} value ="active">Active</option>
               <option {{ $get_data->status == 'inactive' ? 'selected' : '' }} value="inactive">Inactive</option> 
			@else 
			 <option> </option>
             <option value ="active">Active</option>
             <option value="inactive">Inactive</option>
			@endif 
			</select>    
		</div>
       </div>
      </div>   
	  
		<div class="full-width-box text-center"> 
				 @if(request()->route('id'))
				<button class="mt-3 btn btn-primary btn-lg">Update</button>
				 @else
				 <button id="submit" class="mt-3 btn btn-primary btn-lg">Save</button>
				 @endif				
				<a href="" class="mt-3 btn btn-secondary ml-2  btn-lg">Cancel</a>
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
		form.btnsubmit.disabled = true;
		return true;
			}
			 function isNumberKey(evt)
			{
				var charCode = (evt.which) ? evt.which : evt.keyCode;
				if (charCode != 46 && charCode > 31 
				&& (charCode < 48 || charCode > 57))
				return false;
				return true;
			}
	 
	    jq(document).ready(function(){
			
	$('#asset_class_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	$('#status').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	$('#depreciaton_method').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	$('#depreciation_apply').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	 
	@if(request()->route('id'))
    var asset_class =  jq('#asset_class_id').val(); 
    var selcted_cat = jq('#asset_category_id_edit').val();
    get_category(asset_class,selcted_cat); 
    @endif	
	
	$("#asset_class_id").change(function(){ 
        var asset_class  = jq('#asset_class_id').val(); 
        var selcted_cat = 0;
        get_category(asset_class,selcted_cat);
     });
	
	 function get_category(asset_class,selcted_cat)
    {
      jq.ajax({
        url: "{{ URL('get_category_data/') }}"+"/" +asset_class+"/" +selcted_cat,       
        type:"GET",
        success:function(respons)
        {
        if(respons) 
        {
          jq('#asset_Category_id').html(respons);
          $('#asset_Category_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
          $('#asset_Category_id')[0].sumo.reload();  
        }
      }
    });
    }
	 
   });
 
 </script>
   
                

