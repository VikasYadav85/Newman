@include('theme_layout/header')
@include('theme_layout/nav')
<div class="app-main__outer">
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
    <div class="page-title-heading">         
      
          
        <div>  
         {{ request()->route('id') ? 'Edit ' : 'Add ' }}
          Account Sub Group 
        </div>        
         </div>  <!-- end page title heading -->
                            
        <div class="page-title-actions">          
         <div class="d-inline-block dropdown">
          <a href="{{route('account_sub_group_list')}}" class="mt-3 btn btn-primary btn-lg text-white"> 
           <i class="fa fa-arrow-left fa-w-20"></i> 
            Back
           </a>
         </div>        
        </div>  <!-- end page title actions --> 
      </div> <!-- end page title wrapper -->
    </div>    <!-- end app page title -->        
                     
        <div class="tab-content">
         <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
          <div class="main-card mb-3 card">
           <div class="card-body"><h5 class="card-title"></h5>
            <form class="" onsubmit="return checkForm(this);" id="group_form" method="post"  action="{{ route('account_sub_group_store') }}">
                {{ csrf_field() }}
                <div class="form-row">

                    <div class="col-md-4">
                    <div class="position-relative form-group">
                        <label for="group_name" class="ml-2 font-weight-bold">Group<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
                        <select  class="mb-6 form-control" name="account_group" id="account_group" required > 
                            <option> </option>
                            @if(request()->route('id'))
                            
                              @foreach($information as $data)
                              <option {{ $get_data[0]->group_id == $data->id ? 'selected' : '' }} value="{{$data->id}}"> {{$data->group_name}} </option>
                              @endforeach   
                            
                            @else
                            
                              @foreach($information as $data)
                              <option value="{{$data->id}}"> {{$data->group_name}} </option>
                              @endforeach   
                            
                            @endif

                        </select>
                    </div>
                    </div>
               
                    <div class="col-md-4">
                    <div class="position-relative form-group">
                    <label for="group_code" class="ml-2 font-weight-bold">Sub Code<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
					@if(request()->route('id'))
						<input  readonly autocomplete="off" maxlength="120" name="group_code" id="group_code" placeholder="" type="text" value="{{ $get_data[0]->sub_code }}" class="form-control" required>
                    <input autocomplete="off" name="updated_id" id="updated_id" value="{{ request()->route('id') }}" type="hidden">
					
					@else
                    <input  autocomplete="off" maxlength="120" name="group_code" id="group_code" placeholder="" type="text" value="{{$last_code}}" class="form-control" required readonly>
					@endif
                    
                    </div>
                    </div>     
                 
                    <div class="col-md-4">
                    <div class="position-relative form-group">
                    <label for="sub_account_group" class="ml-2 font-weight-bold">Sub Account Group<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
                    <input autocomplete="off" maxlength="120" name="sub_account_group" id="sub_account_group" placeholder="" type="text" value="{{ request()->route('id') ? $get_data[0]->sub_account_group : '' }}" class="form-control" required>
                    <input autocomplete="off" name="updated_id" id="updated_id" value="{{ request()->route('id') }}" type="hidden">
                    </div>
                    </div>     

                    <!-- Below Field is Based on Account Group Checked Box -->
                    <div class="col-md-4" id="">                  
                    <div class="position-relative form-group">
                    <label for="type" class="ml-2 font-weight-bold">Type<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
					 <input autocomplete="off" maxlength="120" name="type_edit_id" id="type_edit_id" placeholder="" type="hidden" value="{{ request()->route('id') ? $get_data[0]->type : '' }}" class="form-control" required>
                    <select class="mb-2 form-control" name="type" id="type"  >    
                    </select>
                    </div>                
                    </div>
                
                    <div class="col-md-4">                  
                    <div class="position-relative form-group">
                    <label for="status" class="ml-2 font-weight-bold">Status<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
                    <select class="mb-2 form-control" name="status" id="status" required >                     
                        @if(request()->route('id'))                             
                        <option value=""> </option>
                        <option {{ $get_data[0]->status == 'active' ? 'selected' : '' }} value ="active">Active</option>
                        <option {{ $get_data[0]->status == 'inactive' ? 'selected' : '' }} value="inactive">Inactive</option>				   
                        @else 
                        <option value=""> </option>
                        <option value ="active">Active</option>
                        <option value="inactive">Inactive</option>
                        @endif                  
                    </select>
                    </div>                
                    </div>

              </div>  
           </div>
          
				<div class="full-width-box text-center mb-3">
				  @if(request()->route('id'))
				   <button name="btnsubmit"  class="mt-3 btn btn-primary btn-lg">Update</button>
				    <div class="col-md-0.5"></div>					
				  @else
					<button name="btnsubmit" class="mt-3 btn btn-primary btn-lg">Save</button>
				  @endif
					<a href="{{route('account_sub_group_list')}}" class="mt-3 btn btn-secondary ml-2 btn-lg">Cancel</a>
				</div>
            </form>
           </div>
         </div>
        </div>
  </div>             
 @include('theme_layout/footer')  
<script>

    function checkForm(form)
    {
      
      form.btnsubmit.disabled = true;
      return true;
    }

    var jq = $.noConflict();
    jq(document).ready(function(){
	     
		
		$('#account_group').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		$('#status').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});    


    //After select Group getting it code 
		/* $("#account_group").change(function(){ 
		var group_id = jq('#account_group').val();
    get_code(group_id);
    }); */


        	
		//Get Code function
	 	/* function get_code(group_id)
		{
			jq.ajax({
			url: "{{ URL('account_sub_group_code/') }}"+"/" +group_id,    
			type:"GET",
			success:function(respons)
			{
				if(respons)
				{
                    
					jq('#group_code').val(respons);
					
					
				}
			} 
			});
		} */
    
    @if(request()->route('id')) 
      $("#type22").hide();
      
       var group_id = jq('#account_group').val();
       var j = jq('#type_edit_id').val();
      
       get_type(group_id,j);
      
    @endif


    $("#type22").hide();

    //After select Group getting its type 
		$("#account_group").change(function(){ 
		var group_id = jq('#account_group').val();
    var j=0;
     get_type(group_id,j);
    });

    //After select Group getting its type 
		$("#account_group").change(function(){ 
      $("#type22").hide();
    });
 
    //Get Code function
	 	function get_type(group_id,j)
		{
			jq.ajax({
			url: "{{ URL('account_sub_group_type/') }}"+"/" +group_id+"/" +j,    
			type:"GET",
			success:function(respons)
			{
				if(respons)
				{
          jq('#type22').show();
		  jq('#type').html(respons);
          $('#account_sub_group').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		  $('#account_sub_group')[0].sumo.reload(); 
				}
			}
			});
		}

    // jq('#account_sub_group').html(respons);
		  
		// 	$('#account_sub_group').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		// 	$('#account_sub_group')[0].sumo.reload();
 

    });



</script> 