@include('theme_layout/header')
@include('theme_layout/nav')

<div class="app-main__outer"> 
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	 
	 <div>  
			{{ request()->route('id') ? 'Edit ' : 'Add ' }} 
			  Repair Return 
	 </div>
	</div>      <!--page-title-heading-->
                            
	<div class="page-title-actions">
	 <div class="d-inline-block dropdown">
	 
     <a href="{{route('asset_repair_return_list')}}" class="mt-3 btn btn-primary btn-lg text-white">
		  <i class="fa fa-arrow-left fa-w-20"></i> Back</a>
	  
	 </div>      <!--d-inline-block dropdown-->
	</div>      <!--page-title-actions-->
   </div>      <!--page-title-wrapper-->
  </div>         <!--app-page-title-->         
					 
  <div class="tab-content">
   <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
	<div class="main-card mb-3 card">
	 <div class="card-body"><h5 class="card-title"></h5> 
	 
	 <form id="form" class="" onsubmit="return checkForm(this);" action="{{ route('asset_repair_return_save') }}" method="post">
			{{ csrf_field() }}

                    <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Returned No.:<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
               </div>
	         </div> 
                 <div class="col-md-8">
		        <div class="position-relative form-group">
                <input name="repair_return_code" id="repair_return_code" placeholder=""   maxlength="25" class="form-control" value="{{ request()->route('id') ? $last_code: $last_code }}" autocomplete="off" required readonly>
                  </div>
            </div>
            </div> 

        <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2"> Service No.:<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
               </div>
	         </div>
                 <div class="col-md-8">
		        <div class="position-relative form-group">
                <select class="mb-2 form-control" name="" id="send_for_repair_code" required > 
                <option value="">  </option>
				  {{ $total=count($asset) }}
				   @for ($i =0; $i < $total ; $i++ )
			      <option  value="{{ $asset[$i]->id }}">{{ $asset[$i]->send_for_repair_code }}</option>
                   @endfor 	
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
                <input name="check_out_date" id="check_out_date" placeholder="" type=""   class="form-control" value="{{ request()->route('id') ? $get_data->check_out_date: '' }}" autocomplete="off"  readonly>
                 <input name="send_for_repair_code" id="send_for_repair_id" placeholder="" type="hidden"   class="form-control" value="{{ request()->route('id') ? $get_data->send_for_repair_code: '' }}" autocomplete="off" >
                  </div>
            </div>
            </div> 

               <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Asset:</label>
               </div>
	         </div>
                 <div class="col-md-8">
		        <div class="position-relative form-group">
                <input name="" id="asset_description" placeholder="" type=""   class="form-control" value="{{ request()->route('id') ? $get_data->check_out_date: '' }}" autocomplete="off"  readonly>
                 <input name="asset" id="asset_id" placeholder="" type="hidden"   class="form-control" value="{{ request()->route('id') ? $get_data->check_out_date: '' }}" autocomplete="off"  >
                  </div>
            </div>
            </div>
             
            <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Asset Tag No:</label>
               </div>
	         </div> 
                 <div class="col-md-8">
		        <div class="position-relative form-group">
                <input name="tag_no" id="tag_no" placeholder=""    class="form-control" value="{{ request()->route('id') ? $get_data->tag_no: '' }}" autocomplete="off" required readonly>
                  </div>
            </div>
            </div> 

            <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Service Provider:</label>
               </div>
	         </div>
                 <div class="col-md-8">
		        <div class="position-relative form-group">
                <input name="" id="supplier_name" placeholder="" type=""   class="form-control" value="{{ request()->route('id') ? $get_data->check_out_date: '' }}" autocomplete="off"  readonly>
                 <input name="vendor_id" id="vendor_id" placeholder="" type="hidden"   class="form-control" value="{{ request()->route('id') ? $get_data->check_out_date: '' }}" autocomplete="off"  >
                  </div>
            </div>
            </div>

             <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Expected Return Date:</label>
               </div>
	         </div>
           <div class="col-md-8">
		        <div class="position-relative form-group">
                <input name="return_date" id="return_date" type=""    class="form-control" value="{{ request()->route('id') ? $get_data->return_date: '' }}" autocomplete="off"  readonly>
                  </div>
            </div>
            </div>

              <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Recived Location:<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
               </div>
	         </div>
                 <div class="col-md-8">
		        <div class="position-relative form-group">
               <select class="mb-2 form-control" name="location_id" id="location_id" required > 
                <option value=""> </option>
				  {{ $total=count($location) }}
				   @for ($i =0; $i < $total ; $i++ )
			      <option  value="{{ $location[$i]->id }}">{{ $location[$i]->asset_location_code}} - {{ $location[$i]->location_name }}</option>
                   @endfor 	
             </select> 
                  </div>
            </div>
            </div>

           <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Returned Date:</label>
               </div>
	         </div>
           <div class="col-md-8">
		        <div class="position-relative form-group">
                <input name="returned_date" id="returned_date" type="date"    class="form-control" value="{{ request()->route('id') ? $get_data->return_date: '' }}" autocomplete="off"  >
                  </div>
            </div>
            </div>

             <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Return Status:<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
               </div>
	         </div>
           <div class="col-md-8">
		        <div class="position-relative form-group">
                  <select class="mb-2 form-control check_req" name="status" id="status" required > 
			 @if(request()->route('id'))  
               <option> </option>
               <option {{ $get_data->status == 'Returned' ? 'selected' : '' }} value ="Returned">Returned</option>
               <option {{ $get_data->status == 'Non-Returned' ? 'selected' : '' }} value="Non-Returned">Non-Returned</option> 
			@else 
			 <option> </option>
             <option value ="Returned">Returned</option>
             <option value="Non-Returned">Non-Returned</option>
			@endif 
			</select>   
                  </div>
            </div>
            </div> 

             <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Return Remark:<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
               </div>
	         </div>
           <div class="col-md-8">
		        <div class="position-relative form-group">
                <input name="remark" id="remark" type="text"   maxlength="250" class="form-control" value="{{ request()->route('id') ? $get_data->remark: '' }}" autocomplete="off"  required>
                  </div>
            </div>
            </div>

             <div class="row">
			  <div class="col-md-2">
		       <div class="position-relative form-group">
			   <label for="warehouse" class="font-weight-bold mb-2">Return By:</label>
               </div>
	         </div>
                 <div class="col-md-8">
		        <div class="position-relative form-group">
                <input name="returned_by" id="returned_by" placeholder=""   maxlength="55" class="form-control" value="{{ request()->route('id') ? $get_data->returned_by: '' }}" autocomplete="off"  >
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
                <input name="" id="" placeholder="" readonly  maxlength="25" class="form-control" value="{{ request()->route('id') ? $get_data->description: $login_user[0]->first_name }}" autocomplete="off" required>
                  <input name="entered_by" id="entered_by" placeholder="" type="hidden"  maxlength="25" class="form-control" value="{{ request()->route('id') ? $get_data->description: $login_user[0]->id }}" autocomplete="off" required>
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
            <input name="entered_date" id="entered_date" placeholder="" readonly  maxlength="25" class="form-control" value="{{date('Y-m-d')}}" autocomplete="off" required>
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
			<a href=" " class="mt-3 btn btn-secondary ml-2  btn-lg">Cancel</a> 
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

         $('#send_for_repair_code').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
          $('#status').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
         $('#location_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});


     $("#send_for_repair_code").change(function(){
		var asset = jq('#send_for_repair_code').val();
		    get_datas(asset);		
        });
function get_datas(asset){	 
    jq.ajax({
                url: "{{ URL('get_forrepair_detials/') }}"+"/" +asset,       
                type:"GET", 
                success:function(respons)
                {
                    if(respons)
                    {
                        var json = JSON.parse(respons);
                        $('#tag_no').val(json.asset_tag_no); 
                          $('#asset_id').val(json.asset_id); 
                            $('#check_out_date').val(json.check_out_date); 
                              $('#vendor_id').val(json.vendor_id); 
                                $('#supplier_name').val(json.supplier_code+' - '+json.supplier_name); 
                                  $('#asset_description').val(json.asset_code+' - '+json.asset_description); 
                                    $('#return_date').val(json.return_date); 
                                    $('#send_for_repair_id').val(json.id); 

                                      
                    }
                }
	        });
    }  
});

</script>
       

