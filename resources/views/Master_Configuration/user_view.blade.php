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
    
	 
         

    </div>
	
			 		
		<div class="page-title-actions">  
		 <div class="d-inline-block dropdown">
		  <a href="{{route('user_list')}}" class="mt-3 btn btn-primary btn-lg text-white">
		  <i class="fa fa-arrow-left fa-w-20"></i> Back</a> 
		 </div>
		</div> 
   </div>
  </div>            
  		 
		<div class="tab-content">
	     <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
		  <div class="main-card mb-3 card">
		   <div class="card-body">
		    <form id="" class="" onsubmit="return checkForm(this);" action="" method="post"  enctype="multipart/form-data">
		     {{ csrf_field() }}
		      <div class="mb-3 card">	
		       <div class="card-header card-header-tab-animation">
		        <ul class="nav nav-justified">
		         <li class="nav-item">
				  <a data-toggle="tab" href="#tab-eg115-0" class="active nav-link"> User Information</a></li>
			     <li class="nav-item">
				  <a data-toggle="tab" href="#tab-eg115-1" class="nav-link">Business Territory</a></li>
		         <li class="nav-item">
				  <a data-toggle="tab" href="#tab-eg115-2" class="nav-link">Block</a></li>
		        </ul>
		       </div>
											 
		<div class="card-body">	
		 <div class="tab-content">	
		  <div class="tab-pane active" id="tab-eg115-0" role="tabpanel">									  
		   <div class="form-row">
		   
		   
	     <div class="col-md-4">
		     <div class="position-relative form-group">
		   <label for="user_role" class="ml-2 font-weight-bold">User Role</label><input readonly="readonly" name="user_role" id="user_role" placeholder=" " type="text"  value="{{$get_data->role_name}}"class="form-control" required>
	      </div>
	     </div>  	    
		 								
	    <div class="col-md-4">
		 <div class="position-relative form-group">
		 <label for="user_code" class="ml-2 font-weight-bold">User Code<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		 <input maxlength="30" name="user_code" id="user_code" placeholder=" " type="text" value="{{$last_code}}" readonly="readonly" class="form-control" autocomplete="off" required>
		  <input name="updated_id" id="updated_id" value="{{ request()->route('id') }}"  type="hidden" autocomplete="off">
		 </div>
	    </div> 
		
	    <div class="col-md-4">
		 <div class="position-relative form-group">
		 <label for="user_name" class="ml-2 font-weight-bold">First Name<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		 <input maxlength="50" name="first_name" readonly="readonly" id="first_name" placeholder="" type="text" value="{{ request()->route('id') ? $get_data->first_name : '' }}" class="form-control" autocomplete="off" required>
		 </div>
	    </div>
      </div> <!--form-row-->
	 
        <div class="form-row">	
	     <div class="col-md-4"> 
		  <div class="position-relative form-group">
		  <label for="last_name" class="ml-2 font-weight-bold">Last Name<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i> </label>
		  <input maxlength="50" name="last_name" readonly="readonly" id="last_name" placeholder="" type="text" value="{{ request()->route('id') ? $get_data->last_name : '' }}" class="form-control" autocomplete="off" required>
		 </div>
	    </div>
											
	    <div class="col-md-4">
		 <div class="position-relative form-group">
		 <label for="user_name" class="ml-2 font-weight-bold">User Name<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i> </label>
		 <input maxlength="50" name="user_name"  readonly="readonly"id="user_name" placeholder="" type="text" value="{{ request()->route('id') ? $get_data->user_name : '' }}" class="form-control" autocomplete="off" required>
		</div>
	   </div> 
	   <div class="col-md-4">
		 <div class="position-relative form-group">
		 <label for="user_dob" class="ml-2 font-weight-bold">User DOB<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i> </label>
		 <input maxlength="50" readonly="readonly" name="user_dob" id="user_dob" placeholder="" type="date" value="{{ request()->route('id') ? $get_data->user_dob : '' }}" class="form-control" autocomplete="off" required>
		</div>
	   </div>
	
	    <div class="col-md-4">
		 <div class="position-relative form-group">
		 <label for="user_password" class="ml-2 font-weight-bold">User Password<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i> </label>
		 <input maxlength="30" readonly="readonly" name="user_password" id="user_password" placeholder="" type="password" value="" class="form-control" autocomplete="off" {{ request()->route('id') ?  '' : 'required' }}></div>
	     </div> 
      
	     <div class="col-md-4">
		  <div class="position-relative form-group"><label for="address" class="ml-2 font-weight-bold">Address</label><input readonly="readonly" name="address" id="address" placeholder="" type="text" value="{{ request()->route('id') ? $get_data->address : '' }}" class="form-control" autocomplete="off">
		 </div>
	    </div>
	
	    <div class="col-md-4">
		 <div class="position-relative form-group">
		 <label for="city" class="ml-2 font-weight-bold">City</label>
		 <input maxlength="50" name="city"  id="city" placeholder="" type="text" readonly="readonly" value="{{ request()->route('id') ? $get_data->city : '' }}" class="form-control" autocomplete="off">
		 </div>
	    </div>

		<div class="col-md-4">
		 <div class="position-relative form-group">
		 <label for="user_country" class="ml-2 font-weight-bold">Country</label>
		 <input maxlength="50" name="user_country" readonly="readonly" id="user_country" placeholder="" type="text" value="{{ request()->route('id') ? $get_data->user_country : '' }}" class="form-control" autocomplete="off">
		 </div>
	    </div>
	
	
	<div class="col-md-4">
	  <div class="position-relative form-group">
	   <label for="zip" class="ml-2 font-weight-bold">Zip </label>
	    <input maxlength="50" name="zip" id="zip" readonly="readonly" placeholder="" type="text" value="{{ request()->route('id') ? $get_data->zip : '' }}" class="form-control" autocomplete="off">
	  </div>
	</div>																						
   										
	     <div class="col-md-4">
		  <div class="position-relative form-group"><label for="email"  class="ml-2 font-weight-bold">Email<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label><input readonly="readonly" maxlength="50" name="email" id="email" placeholder="" type="email" value="{{ request()->route('id') ? $get_data->email : '' }}" class="form-control" autocomplete="off" required>
		 </div>
	    </div>
	
	    <div class="col-md-4">
		 <div class="position-relative form-group">
		  <label for="contact_no" class="ml-2 font-weight-bold">Contact No.<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		   <input readonly="readonly" type="text" name="contact_no" maxlength="15" id="myinput" value="{{ request()->route('id') ? $get_data->contact_no : '' }}" class="form-control" autocomplete="off" onkeypress="return isNumberKey(event)" required></div>
	    </div>
	
	     <div class="col-md-4"> 
	     <div class="position-relative form-group">
	       <label for="user_profile_pic" class="ml-2 font-weight-bold">User Profile Pic</label>
		   <a href="{{asset('storage/app/'.$get_data->user_profile_pic)}}" data-lightbox="mygallery"> 
		    <img src="{{asset('storage/app/'.$get_data->user_profile_pic)}}" alt="" height="80px" width="70px" class="ml-4"></a>
	      </div>
	     </div>
	   	   
      
	     <div class="col-md-4">
	     <div class="position-relative form-group">
	      <label for="company_name" class="ml-2 font-weight-bold">Company Name</label><input readonly="readonly" name="company_name" id="company_name" placeholder="" type="text"  value="{{$get_data->comp}}" class="form-control" required></div>
         </div>  
		 
	    <div class="col-md-4">
		 <div class="position-relative form-group"><label for="status" class="ml-2 font-weight-bold">Status<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		  <select readonly="readonly"class="mb-2 form-control" name="status" id="status" required > 
		    <option> </option>
		    <option {{ $get_data->status == 'active' ? 'selected' : '' }} value ="active">Active</option>
		    <option {{ $get_data->status == 'inactive' ? 'selected' : '' }} value="inactive">Inactive</option> 
		</select> 
	   </div>
	 </div> <!--col-md-4--> 
    </div> <!--form-row-->
   </div> <!--tab-pane active--> 
   
		<div style="height:350px;" class="tab-pane" id="tab-eg115-1" role="tabpanel">
		<div class="form-row">
		<div class="col-4" style="padding: 0px 0px 0px 70px;">
			<label class="font-weight-bold ml-2" for="fin_start_date"  style="margin: 20px 0px 0px 0px;">Adminstrator</label> 
		</div>
		 <div class="col-5">
			<label  class='switch'  style="margin: 15px 0px 0px 0px;">  
				<input  disabled class="all_gl" type='checkbox'id='checkbox' name='is_administrator' style='margin-left:100px'  value='1' {{ $get_data->is_administrator=="1"? 'checked':'' }}> 
					<span class='slider round'></span>
			</label> 
		</div>
		</div>
             
		<div class="form-row" style="margin: 8px 0px 0px 0px;">
		<div class="col-4" style="padding: 21px 0px 0px 66px;">
			<label class="font-weight-bold ml-2" for="fin_start_date">Route Access</label> 
		</div>
		<div class="col-5" >
		<label class='switch' style="margin: 15px 0px 0px 0px;"> 
			<input disabled class="specific_gl"  type='checkbox' id='checkbox' name='is_route_access' style='margin-left:100px'  value='1' {{ $get_data->is_route_access=="1"? 'checked':'' }}> 
				<span class='slider round'></span>
			</label> 
		</div>
	   </div>
       <br> <br><br>
	    
	 
        <div class="form-row"> 
        @if ($region[0]->id !='' || $region[0]->id !=0)   		
        <div class="col-md-3"> 
		 <div class="position-relative form-group"> 
		   	<label disabled for="customer" class="font-weight-bold ml-2">Region</label></br>
		    <!-- <input readonly="readonly" class="mb-2 form-control" name="customer" id="customer" value="">  -->
			<!-- Button trigger modal -->
			<button  name="button" type="button" class="btn btn-primary btn-lg" data-toggle="modal" data-target="#exampleModal">
			View Region 
			</button>
		  </div>
		  @endif
	    </div>      
		 
		
		<div class="modal modal-centered fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true" style="margin-top:130px;" ;>
		<div class="modal-dialog">
			<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="exampleModalLabel">Region</h5>
				<button  type="button" class="btn-close" data-dismiss="modal" aria-label="Close">X</button> 
			</div>
			<div class="modal-body">
				<table style="width: 100%;" id="example" class="table table-hover table-striped table-bordered">
				<thead>
				  <tr>                                    
		       <th class="text-left">#</th> 
		       <th class="text-left">Region</th>   
	          </tr>
				</thead>
				 <tbody>
	      @foreach($region  as $key =>  $subregion1)	
	       <tr>			 
		    <td class="font-weight-bold  text-left">{{$key+1}}</td>
		    <td class="font-weight-bold  text-left">{{$subregion1->region_code}} - {{$subregion1->region_name}}</td>                                   
		   </tr>
		  @endforeach	
		   </tbody>	
				</table>
			</div>
			</div>
		</div>
		</div> 
		
		@if ($subregion[0]->id !='' || $subregion[0]->id !=0)
		<div class="col-md-3">
		 <div class="position-relative form-group"> 
		   	<label for="customer" class="font-weight-bold ml-2">Sub Region</label></br>
		    <!-- <input readonly="readonly" class="mb-2 form-control" name="customer" id="customer" value="">  -->
			<!-- Button trigger modal -->
			<button type="button" class="btn btn-primary btn-lg" data-toggle="modal" data-target="#exampleModa2">
			View Sub Region
			</button>
		  </div>
	    </div> 
		 @endif 
		<div class="modal modal-centered fade" id="exampleModa2" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true" style="margin-top:130px;" ;>
		
		  
		<div class="modal-dialog">
			<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="exampleModalLabel">SubRegion</h5>
				<button type="button" class="btn-close" data-dismiss="modal" aria-label="Close">X</button>
			</div>
			<div class="modal-body">
				<table style="width: 100%;" id="example" class="table table-hover table-striped table-bordered">
				<thead>
				  <tr>                                    
		       <th class="text-left">#</th> 
		       <th class="text-left">Sub Region</th> 
	          </tr>
				</thead>
				 <tbody>
	      @foreach($subregion  as $key =>  $subregion)	 
	       <tr>			 
		    <td class="font-weight-bold  text-left">{{$key+1}}</td>
		    <td class="font-weight-bold  text-left">{{$subregion->sub_region_code}} - {{$subregion->sub_region_name}}</td>                                   
		   </tr>
		  @endforeach	
		   </tbody>	
				</table>   
			</div>
			</div>
		</div>
		</div>  
		 @if ($warehouse[0]->id !='' || $warehouse[0]->id !=0)
		 <div class="col-md-3">
		 <div class="position-relative form-group">
		   	<label for="customer" class="font-weight-bold ml-2">Distributor</label></br>
		    <!-- <input readonly="readonly" class="mb-2 form-control" name="customer" id="customer" value="">  -->
			<!-- Button trigger modal -->
			<button type="button" class="btn btn-primary btn-lg" data-toggle="modal" data-target="#exampleModa3">
			View Distributor
			</button>
		  </div>
	    </div>
		@endif 
		
		<div class="modal modal-centered fade" id="exampleModa3" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true" style="margin-top:130px;" ;>
		<div class="modal-dialog">
			<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="exampleModalLabel">Distributor</h5>
				<button type="button" class="btn-close" data-dismiss="modal" aria-label="Close">X</button>
			</div>
			<div class="modal-body">
				<table style="width: 100%;" id="example" class="table table-hover table-striped table-bordered">
				<thead>
				  <tr>                                    
		      <th class="text-left">#</th> 
		      <th class="text-left">Distributor</th> 
             </tr>
				</thead>
				 <tbody>
	      @foreach($warehouse  as $key =>  $subregion1)	
	       <tr>			 
		    <td class="font-weight-bold  text-left">{{$key+1}}</td>
		    <td class="font-weight-bold  text-left">{{$subregion1->customer_code}} - {{$subregion1->customer_name}}</td>                                   
		   </tr>
		  @endforeach	
		   </tbody>	
				</table>
			</div>
			</div>
		</div>
		</div>  
		
		@if ($get_data1[0]->id !='' || $get_data1[0]->id !=0)
		 <div class="col-md-3"> 
		 <div class="position-relative form-group">  
		   	<label for="customer" class="font-weight-bold ml-2">Warehouse</label></br> 
		    <!-- <input readonly="readonly" class="mb-2 form-control" name="customer" id="customer" value="">  -->
			<!-- Button trigger modal -->
			<button type="button" class="btn btn-primary btn-lg" data-toggle="modal" data-target="#exampleModa4">
			View Warehouse
			</button>
		  </div>
	    </div> 
		 @endif
		
		<div class="modal modal-centered fade" id="exampleModa4" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true" style="margin-top:130px;" ;>
		<div class="modal-dialog">
			<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="exampleModalLabel">Warehouse</h5>
				<button type="button" class="btn-close" data-dismiss="modal" aria-label="Close">X</button>
			</div>
			<div class="modal-body">
				<table style="width: 100%;" id="example" class="table table-hover table-striped table-bordered">
				<thead>
				  <tr>                                    
		      <th class="text-left">#</th> 
		      <th class="text-left">Warehouse</th> 
             </tr>
				</thead> 
				 <tbody>
	      @foreach($get_data1  as $key =>  $subregion1)  	 
	       <tr>			 
		    <td class="font-weight-bold  text-left">{{$key+1}}</td>
		    <td class="font-weight-bold  text-left">{{$subregion1->warehouse_code}} - {{$subregion1->warehouse_name}}</td>                                   
		   </tr>
		  @endforeach	
		   </tbody>	
				</table>  
			</div>
			</div>
		  </div>
		</div>   
		</div>
		
							
        </div> <!--tab-panetab-pane--> 

        <div class="tab-pane" id="tab-eg115-2" role="tabpanel"> 
	     <div class="form-row">
		  <div class="col-md-4">
		    <div class="position-relative form-group"><label for="block_from" class="ml-2 font-weight-bold">Block From </label><input readonly="readonly" maxlength="30" name="block_from" id="block_from" placeholder="" type="date" value="{{ request()->route('id') ? $get_data->block_from : '' }}" class="form-control" autocomplete="off"></div>
		  </div>
		  
		 <div class="col-md-4">
		  <div class="position-relative form-group"><label for="block_to" class="ml-2 font-weight-bold">Block To
		  </label>
		  <input readonly="readonly" maxlength="30" name="block_to" id="block_to" placeholder="" type="date" value="{{ request()->route('id') ? $get_data->block_to : '' }}" class="form-control" autocomplete="off">
	      </div>
		 </div> 
	    </div> <!--form-row-->											
       </div> <!--tab-pane-->
      </div> <!--tab-content-->
     </div> <!--card-body-->
    </div> <!--mb-3 card-->
	
		
		 </form>
		</div> <!--card-body-->
       </div>  <!--main-card mb-3 card-->
      </div> <!--tab-pane tabs-animation fade show active-->
     </div> <!--tab-content-->
    </div> <!--app-main__inner-->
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
	   $('#region').SumoSelect({okCancelInMulti:true, selectAll:true });
	   $('#user_role').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	   $('#company_name').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	   $('.image-link').magnificPopup({type:'image'}); 

	    var region ='';
	   $("#region").change(function(){
		 var region =  jq('#region').val();  
		 var subregion ='0';
		 
	    get_sub_region(region,subregion);
 
     });
	 
	 if(region =='') 
	 {
		 
	      var region_id =  jq('#region_id').val();
		  var sub_region_id =  jq('#sub_region_id').val();
		  
		 if(!region_id=='')
		 {
			 
			 get_sub_region(region_id, sub_region_id);
		 } 
	 }  
	 
	 
	 var subregionadd = '';
	   $('#subregionadd').change(function(){
		 var subregionadd =  jq(this).val();
		 var distibutors ='0';
		 
        get_distibutors(subregionadd, distibutors);
     });
	 
	 
	 
	 if(subregionadd =='') 
	 {
		 
	    var sub_region_id =  jq('#sub_region_id').val();
		 var distribution_id =  jq('#distribution_id').val();
		 
		 if(!sub_region_id=='')
		 {
			
			 get_distibutors(sub_region_id, distribution_id);
		 } 
	 } 

	 var distributer = '';
	   $('#distributionadd').change(function(){
		 var distributer =  jq(this).val();
		 var warehouse ='0';
		
		 get_warehouse(distributer, warehouse);
     });
	 
	 
	 
	 if(distributer =='') 
	 {
		 
	    var distributer_id =  jq('#distribution_id').val();
		 var warehouse_id =  jq('#warehouse_id').val();
		 
		 if(!distributer_id=='')
		 {
			
			get_warehouse(distributer_id, warehouse_id);
		 } 
	 } 
	 

  function get_sub_region(region, subregion)
     { 
		 jq.ajax({
		      url: "{{ URL('user/get_subregion/') }}" +"/" + region +'/'+subregion,
              type:"GET",
              
          success:function(respons)
          { 
				$('#sub_region_div').show();
				$('#subregionadd').html(respons);
				$('#subregionadd').SumoSelect({okCancelInMulti:true, selectAll:true });
                $('#subregionadd')[0].sumo.reload();
          }
       });
     }	
	 
	 function get_distibutors(subregion,distibutors)
     {
		 
		 jq.ajax({
		      url: "{{ URL('user/get_distibutors/') }}" +"/" + subregion +'/'+distibutors,
              type:"GET",
              
          success:function(respons)
          {
            
				      $('#warehouse_div').show();
				      $('#distributionadd').html(respons);
				      $('#distributionadd').SumoSelect({okCancelInMulti:true, selectAll:true });
                        $('#distributionadd')[0].sumo.reload();
			
          }
       });
     }

	 function get_warehouse(distibutors,warehouse)
     {
		 
		 jq.ajax({
		      url: "{{ URL('user/get_warehouse/') }}" +"/" + distibutors +'/'+warehouse,
              type:"GET",
              
          success:function(respons)
          {   
            
				      $('#warehouse_drop').show();
				      $('#warehouseadd').html(respons);
				      $('#warehouseadd').SumoSelect({okCancelInMulti:true, selectAll:true });
                      $('#warehouseadd')[0].sumo.reload();
			
          }  
       });
     }

	 function get_region()
     {
		 
		 jq.ajax({
		      url: "{{ URL('get_region_user') }}",
              type:"GET",
              
          success:function(respons)
          {   
             
				      $('#region').html(respons);
				      $('#region').SumoSelect({okCancelInMulti:true, selectAll:true });
                      $('#region')[0].sumo.reload();
			
          }  
       });
     }
	 
	 $(".specific_gl").change(function(){
		 
        if(this.checked){
			    $(".all_gl").prop('checked', false);
				jq('.specific_gl').val(1);
			  	$('#pop').show();
				 
				   }else{ 
				
			 	jq('.specific_gl').val(0);
			    $('#pop').hide();
			    $('#sub_region_div').hide();
		        $('#warehouse_div').hide();
		        $('#warehouse_drop').hide();
               get_region();
		   }

	  });
	 
 
	  $(".all_gl").change(function(){
		
		   if(this.checked){
			 $(".specific_gl").prop('checked', false);
			 jq('.all_gl').val(1);
			 
		   }else{
			jq('.all_gl').val(0);
		   }
		    $('#pop').hide();
		   $('#sub_region_div').hide();
		   $('#warehouse_div').hide();
		   $('#warehouse_drop').hide();
		   get_region();
	  });

	
});


		
</script> 	  