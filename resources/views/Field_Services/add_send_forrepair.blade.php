@include('theme_layout/header')
@include('theme_layout/nav')

<div class="app-main__outer"> 
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	 
	 <div>  
			{{ request()->route('id') ? 'Edit ' : 'Add ' }} 
			Send For Repair
	 </div>
	</div>      <!--page-title-heading-->
                            
	<div class="page-title-actions">
	 <div class="d-inline-block dropdown">
	 
     <a href="{{route('asset_send_for_repair_list')}}" class="mt-3 btn btn-primary btn-lg text-white">
		  <i class="fa fa-arrow-left fa-w-20"></i> Back</a>
	  
	 </div>      <!--d-inline-block dropdown-->
	</div>      <!--page-title-actions-->
   </div>      <!--page-title-wrapper-->
  </div>         <!--app-page-title-->         
					 
  <div class="tab-content">
   <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
	<div class="main-card mb-3 card">
	 <div class="card-body"><h5 class="card-title"></h5> 
	 
	 <form id="form" class="" onsubmit="return checkForm(this);" action="{{ route('send_forrepair_save') }}" method="post">
			{{ csrf_field() }}

                    <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Service No.:<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
               </div>
	         </div> 
                 <div class="col-md-8">
		        <div class="position-relative form-group">
                <input name="send_for_repair_code" id="send_for_repair_code" placeholder=""   maxlength="25" class="form-control" value="{{ request()->route('id') ? $get_data->send_for_repair_code: $last_code }}" autocomplete="off" required readonly>
                  </div>
            </div>
            </div> 

        <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2"> Asset:<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
               </div>
	         </div>

                 <div class="col-md-8">
		        <div class="position-relative form-group">
                <select class="mb-2 form-control" name="asset" id="asset" required > 
                <option value="">  </option>
                 @if(request()->route('id'))
                        
                       @foreach($asset as $asset_id)
                       <option {{$get_data->asset_id == $asset_id->id ? 'selected' : '' }} value="{{$asset_id->id}}">{{$asset_id->asset_code}} - {{$asset_id->asset_description}} </option>
                       @endforeach

                       @else
				  {{ $total=count($asset) }}
				   @for ($i =0; $i < $total ; $i++ )
			      <option  value="{{ $asset[$i]->id }}">{{ $asset[$i]->asset_code }} - {{ $asset[$i]->asset_description }}</option>
                   @endfor 
                   @endif	
             </select> 
                </div>
            </div>
             </div>

             
            <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Asset Tag No:<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
               </div>
	         </div> 
                 <div class="col-md-8">
		        <div class="position-relative form-group">
                <input name="tag_no" id="tag_no" placeholder=""   maxlength="25" class="form-control" value="{{ request()->route('id') ? $get_data->asset_tag_no: '' }}" autocomplete="off" required readonly>
                  </div>
            </div>
            </div> 

              <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Asset Location:<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
               </div>
	         </div>
                 <div class="col-md-8">
		        <div class="position-relative form-group">
               <select class="mb-2 form-control" name="location_id" id="location_id" required > 
                <option value=""> </option>
                 @if(request()->route('id'))
                        
                       @foreach($location as $location)
                       <option {{$get_data->location_id == $location->id ? 'selected' : '' }} value="{{$location->id}}">{{$location->asset_location_code}} - {{$location->location_name}} </option>
                       @endforeach

                       @else
				  {{ $total=count($location) }}
				   @for ($i =0; $i < $total ; $i++ )
			      <option  value="{{ $location[$i]->id }}">{{ $location[$i]->asset_location_code}} - {{ $location[$i]->location_name }}</option>
                   @endfor 
                   @endif	
             </select> 
                  </div>
            </div>
            </div>

             <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Check-Out Date:</label>
               </div>
	         </div>
                 <div class="col-md-8">
		        <div class="position-relative form-group">
                <input name="check_out_date" id="check_out_date" placeholder="" type="date"  maxlength="25" class="form-control" value="{{ request()->route('id') ? $get_data->check_out_date: '' }}" autocomplete="off"  >
                  </div>
            </div>
            </div>

             <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Requested By:<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
               </div>
	         </div>
                 <div class="col-md-8">
		        <div class="position-relative form-group">
                <input name="requested_by" id="requested_by" placeholder=""   maxlength="55" class="form-control" value="{{ request()->route('id') ? $get_data->requested_by: '' }}" autocomplete="off"  required>
                  </div>
            </div>
            </div> 

             <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Service Provider:<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
               </div>
	         </div>
                 <div class="col-md-8">
		        <div class="position-relative form-group">
               <select class="mb-2 form-control" name="vendor_id" id="vendor_id" required > 
                <option value=""> </option>
                 @if(request()->route('id'))
                        
                       @foreach($vendor as $vendor)
                       <option {{$get_data->vendor_id == $vendor->id ? 'selected' : '' }} value="{{$vendor->id}}">{{$vendor->supplier_code}} - {{$vendor->supplier_name}} </option>
                       @endforeach

                       @else
				  {{ $total=count($vendor) }}
				   @for ($i =0; $i < $total ; $i++ )
			      <option  value="{{ $vendor[$i]->id }}">{{ $vendor[$i]->supplier_code}} - {{ $vendor[$i]->supplier_name }}</option>
                   @endfor 
                   @endif	
             </select> 
                  </div>
            </div>
            </div>

             <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Quantity:<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
                </div>
	         </div>
                 <div class="col-md-8">
		       <div class="position-relative form-group"> 
                  	<input autocomplete="off"  type="text" name="quantity" maxlength="15" id="quantity" value="{{ request()->route('id') ? $get_data->quantity : '' }}" required class="form-control " onkeypress="return isNumberKey(event)">
                  </div>
              </div>
             </div> 

             <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Repair Cost:</label>
               </div>
	         </div>
                 <div class="col-md-8">
		        <div class="position-relative form-group">
                <input name="repair_cost" id="repair_cost" placeholder=""   maxlength="25" class="form-control" value="{{ request()->route('id') ? $get_data->repair_cost: '' }}" autocomplete="off"  onkeypress="return isNumberKey(event)">
                  </div>
            </div>
            </div>

             <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Problem Description:<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
               </div>
	         </div>
                 <div class="col-md-8">
		        <div class="position-relative form-group">
                <input name="description" id="description" placeholder=""   maxlength="25" class="form-control" value="{{ request()->route('id') ? $get_data->description: '' }}" autocomplete="off"  required>
                  </div>
            </div>
            </div>

             <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Solution Recommendation:</label>
               </div>
	         </div>
                 <div class="col-md-8">
		        <div class="position-relative form-group">
                <input name="solution_recommendation" id="solution_recommendation" placeholder=""   maxlength="25" class="form-control" value="{{ request()->route('id') ? $get_data->solution_recommendation: '' }}" autocomplete="off"  >
                  </div>
            </div>
            </div>

             <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Expected Return Date:<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
               </div>
	         </div>
           <div class="col-md-8">
		        <div class="position-relative form-group">
                <input name="return_date" id="return_date" type="date"   maxlength="25" class="form-control" value="{{ request()->route('id') ? $get_data->return_date: '' }}" autocomplete="off"  required>
                  </div>
            </div>
            </div>
           
       <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Entered By:<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
               </div>
	         </div>
           <div class="col-md-8">
		        <div class="position-relative form-group">
                     @if(request()->route('id'))
				<input name="enter_by34" id="enter_by123" placeholder=""   maxlength="25" class="form-control" value="{{$login_users[0]->first_name}}" autocomplete="off" readonly required>
				<input name="entered_by"  placeholder="" type="hidden" maxlength="25" class="form-control" value="{{$login_users[0]->id}}" autocomplete="off" required>
			    @else
                <input name="" id="" placeholder="" readonly  maxlength="25" class="form-control" value="{{ request()->route('id') ? $get_data->description: $login_user[0]->first_name }}" autocomplete="off" required>
                  <input name="entered_by" id="entered_by" placeholder="" type="hidden"  maxlength="25" class="form-control" value="{{ request()->route('id') ? $get_data->description: $login_user[0]->id }}" autocomplete="off" required>
                  @endif
                  </div>
            </div>
            </div>
            
                  <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Entered Date:<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
                    </div>
	             </div>
             <div class="col-md-8">
		     <div class="position-relative form-group">
           <input name="entered_date" id="entered_date" placeholder="" readonly  maxlength="25" class="form-control" value="{{date('m/d/Y')}}" autocomplete="off" required>
              </div>
            </div>
            </div> 

        @if(request()->route('id'))
        <input name="updated_id" id="updated_id" placeholder="" type="hidden"   value="{{ request()->route('id') ? $get_data->id : '' }}" >
        @endif


	   <div class="full-width-box text-center">
			@if(request()->route('id'))
			<button id="submit" name="btnsubmit" class="mt-3 btn btn-primary btn-lg">Update</button> 
			@else
			<button id="submit" name="btnsubmit" class="mt-3 btn btn-primary btn-lg">Save</button> 
			@endif
			<a href="{{route('asset_send_for_repair_list')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Cancel</a> 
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

                  function isNumberKey(evt)
			{
				var charCode = (evt.which) ? evt.which : evt.keyCode;
				if (charCode != 46 && charCode > 31 
				&& (charCode < 48 || charCode > 57))
				return false;
				return true;
			}
                  
    
     jq(document).ready(function(){

         $('#asset').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
         $('#vendor_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
         $('#location_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});


     $("#asset").change(function(){
		var asset = jq('#asset').val();
		    get_tagdata(asset);		
        });
function get_tagdata(asset){	 
    jq.ajax({
                url: "{{ URL('get_forrepair_tag/') }}"+"/" +asset,       
                type:"GET", 
                success:function(respons)
                {
                    if(respons)
                    {
                        var json = JSON.parse(respons);
                        $('#tag_no').val(json.asset_tag_id); 
                    }
                }
	        });
    }  
});

</script>
       

