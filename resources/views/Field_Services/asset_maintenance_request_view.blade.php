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
			 
			Maintainance Request View
	 </div>
	</div>      <!--page-title-heading-->
                            
	 <div class="page-title-actions"> 
         <div class="d-inline-block dropdown">
		  <a id="back" class="mt-3 btn btn-primary btn-lg text-white"> <i class="fa fa-arrow-left fa-w-20 text-white"></i> Back</a>
		 </div>  
    </div>  
    </div>   <!--page-title-wrapper-->
   </div>     <!--app-page-title-->

						 
        <div class="tab-content">
	     
           <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
	       <div class="main-card mb-3 card">
		   <div class="card-body">
		  
			
			<div class="page-title-heading text-white "><h4 style="background:#5bb6e6;"> Inspections Details</h4></div>	
	       <div class="form-row">
		   <div class="col-md-4">
		  <div class="position-relative form-group">
	     <label for="time_in" class="ml-2 font-weight-bold">Maintainance Request No</label><input maxlength="125" class="mb-2 form-control" name="daily_inspection_maintainance" id="daily_inspection_maintainance" value="{{$get_data->maintainance_request}}" type="text" autocomplete="off" required readonly> 
	    </div>
	   </div>  

		   <div class="col-md-4">
		  <div class="position-relative form-group">
	     <label for="time_in" class="ml-2 font-weight-bold">Time In</label><input maxlength="125" class="mb-2 form-control" name="time_in" id="time_in" value="{{$get_data->time_in}}" type="time" autocomplete="off" required readonly> 
	    </div>
	   </div>  

	   <div class="col-md-4" id="valid_from1">
		   <div class="position-relative form-group">
			<label for="valid_from" class="ml-2 font-weight-bold">Time Out</label><input maxlength="25" name="time_out" id="time_out" placeholder="" type="time" value="{{$get_data->time_out}}" class="form-control" autocomplete="off" required readonly>
			 
		  </div>
		</div>
		
		<div class="col-md-4" id="valid_to1" >
		   <div class="position-relative form-group">
			<label for="valid_to" class="ml-2 font-weight-bold">Call Duratiion</label><input maxlength="25" name="call_duration" id="call_duration" placeholder="" type="text" value="{{$get_data->call_duration}}" class="form-control" autocomplete="off" required readonly>
			<input name="updated_id" id="updated_id" value="{{ request()->route('id') }}" type="hidden">
		  </div>
		</div>
	   </div> 
       <div class="container" id="all_data">
		 <div class="page-title-heading text-white"><h4 style="background:#5bb6e6;" >Customer Details</h4></div>
		 <div class="form-row">
           <div class="col-md-4">
				<div class="position-relative form-group">
				<label for="price_applied_on" class="ml-2 font-weight-bold">Customer</label>
				  <input class="mb-2 form-control customer" name="customer" id="customer" value="{{$get_data->customer_name}}" readonly> 
					  
				</div>
			</div> 

			<div class="col-md-4"  id="distributor_div">
			  <div class="position-relative form-group">
				<label for="cat_region" class="ml-2 font-weight-bold">Address</label>
				 <input maxlength="25" name="address" id="address" placeholder="" type="text" value="{{$get_data->address}}" class="form-control" autocomplete="off" required readonly>
			  </div>
            </div>
			<div class="col-md-4"  id="distributor_div">
			  <div class="position-relative form-group">
				<label for="cat_region" class="ml-2 font-weight-bold">Country</label>
				 <input maxlength="25" name="time_out" id="time_out" placeholder="" type="text" value="{{$get_data->country_name}}" class="form-control" autocomplete="off" required readonly>
			  </div>
            </div>

			<div class="col-md-4"  id="distributor_div">
			  <div class="position-relative form-group">
				<label for="cat_region" class="ml-2 font-weight-bold">City</label>
				 <input maxlength="25" name="time_out" id="time_out" placeholder="" type="text" value="{{$get_data->city_name}}" class="form-control" autocomplete="off" required readonly>
			  </div>
            </div>

			<div class="col-md-4"  id="distributor_div">
			  <div class="position-relative form-group">
				<label for="cat_region" class="ml-2 font-weight-bold">Contact Number </label>
				 <input maxlength="25" name="contanct_no" id="contanct_no" placeholder="" type="text" value="{{$get_data->contanct_no}}" class="form-control" autocomplete="off" required readonly>
			  </div>
            </div> 

			<div class="col-md-4"  id="distributor_div">
			  <div class="position-relative form-group">
				<label for="cat_region" class="ml-2 font-weight-bold">Email</label>
				 <input maxlength="25" name="email" id="email" placeholder="" type="text" value="{{$get_data->email_id}}" class="form-control" autocomplete="off" required readonly>
			  </div>
            </div>

			<div class="col-md-4"  id="distributor_div">
			  <div class="position-relative form-group">
				<label for="cat_region" class="ml-2 font-weight-bold">Technician Name</label>
				 <input maxlength="25" name="time_out" id="time_out" placeholder="" type="text" value="{{$get_data->salesman_name}}" class="form-control" autocomplete="off" required readonly> 
			  </div>
            </div>

			<div class="col-md-4"  id="distributor_div">
			  <div class="position-relative form-group">
				<label for="cat_region" class="ml-2 font-weight-bold">Technician Comment</label>
				 <input maxlength="25" name="time_out" id="time_out" placeholder="" type="text" value="{{$get_data->technician_comment}}" class="form-control" autocomplete="off" required readonly>  
			  </div>
            </div>

			 <div class='col-md-4'  id='distributor_div'>
           <div class='position-relative form-group'>
             <label for='cat_region' class='ml-2 font-weight-bold'>Show On Map</label></br>
             <i class='fas fa-map-marker-alt' data-toggle='modal' data-target='#myModal1' style='font-size:40px; color:red; margin-left: 50px;' > </i>
		<input id='customer_latitude' value="{{$get_data->latitude}}"  type='hidden'>
        <input id='customer_longitude' value="{{$get_data->longitude}}" type='hidden'>
			</div>
         </div>
		</div>  

		<div class="page-title-heading text-white"><h4 style="background:#5bb6e6;" >Asset Details</h4></div>
		 <div class="form-row">
          
		 <div class="col-md-4"  id="distributor_div">
			  <div class="position-relative form-group">
				<label for="cat_region" class="ml-2 font-weight-bold">Asset Code </label>
				 <input maxlength="25" name="asset_code" id="asset_code" placeholder="" type="text" value="{{$get_data->asset_code}}" class="form-control" autocomplete="off" required readonly>
			  </div>
            </div>

			<div class="col-md-4"  id="distributor_div">
			  <div class="position-relative form-group">
				<label for="cat_region" class="ml-2 font-weight-bold">Model Number</label>
				 <input maxlength="25" name="model_number" id="model_number" placeholder="" type="text" value="{{$get_data->model_no}}" class="form-control" autocomplete="off" required readonly>
			  </div>
            </div>
			

			<div class="col-md-4"  id="distributor_div">
			  <div class="position-relative form-group">
				<label for="cat_region" class="ml-2 font-weight-bold">Serial Number</label>
				 <input maxlength="25" name="serial_number" id="serial_number" placeholder="" type="text" value="{{$get_data->serial_no}}" class="form-control" autocomplete="off" required readonly>
			  </div>
            </div>
      <div class='col-md-4'  id='distributor_div'>
         <div class='position-relative form-group'>
           <label for='cat_region' class='ml-2 font-weight-bold' class='dropdown-item' data-toggle='modal' data-toggle='modal' type='text' data-target='#view '><i class='fas fa-qrcode qrcode' aria-hidden='true'> View QR Code </i></label>
             </br>
             <i  class='fa fa-qrcode'  style='font-size:45px'  class='dropdown-item' data-toggle='modal' data-toggle='modal' type='text' data-target='#view '> </i>
             <a >  </a>
    </div> 
         </div>	 
       </div>  

	  @if(isset($get_data_bd->bd_ticket) && !empty($get_data_bd->bd_ticket))
		
	  	<div class="page-title-heading text-white"><h4 style="background:#5bb6e6; padding: 8px 3px 8px 10px;" >Ticket</h4></div>
		<label for="cat_region" class="ml-2 font-weight-bold">Do you want to generate BD ticket?</label>
		 
		<div class="form-row">	<!--form-row open-->	
           	<div class="col-md-2"  id=""> 
			  <div class="position-relative form-group">
				 
				 <br>
				 <input readonly type="radio" name="bd_ticket"   {{ ($get_data_bd->bd_ticket=="1")? "checked" : "" }} > Yes <br>
				 <input readonly type="radio" name="bd_ticket"    > No  <br>
               </div>
            </div>
		
				<!--ticket_bd_yes div open-->	
			<div class="col-md-3 ticket_bd_yes"  id=""  >
			<div class="position-relative form-group">
				<label for="price_applied_on" class="ml-2 font-weight-bold">Ticket Type</label>
				<input class="mb-2 form-control " readonly name="ticket_type" id="ticket_type" value="{{$get_data_bd->ticket_type}}"> 
					  
				</div>
            </div>

			<div class="col-md-3 ticket_bd_yes"  >
			<div class="position-relative form-group">
				<label for="price_applied_on" class="ml-2 font-weight-bold">Ticket Number</label>
				<input maxlength="25" readonly name="maintainance_request_ticket_no" id="maintainance_request_ticket_no" placeholder="" type="text" value="{{$get_data_bd->maintainance_request_ticket_no}}" class="form-control" autocomplete="off" readonly>
				</div>
            </div>

			<div class="col-md-3 ticket_bd_yes"  >
				<div class="position-relative form-group">
				<label for="price_applied_on" class="ml-2 font-weight-bold">Ticket Date</label>
				<input maxlength="25" readonly name="ticket_date" id="ticket_date" placeholder="" type="date" value="{{$get_data_bd->ticket_date}}" class="form-control" autocomplete="off" >
				</div>
            </div>
			<div class='col-md-3 ticket_bd_yes' >
				<div class='position-relative form-group'>
				<label for='price_applied_on' class='ml-2 font-weight-bold'>Complaint</label>
				<input maxlength='25' readonly name='complaint' id='complaint' placeholder='' type='text' value='{{$get_data_bd->complaint}}' class='form-control' autocomplete='off' >
			   	</div>
            </div>
			 
			 
				<div class='col-md-3 ticket_bd_yes' >
				<div class='position-relative form-group'>
				<label for='price_applied_on' class='ml-2 font-weight-bold'>Status</label>
				<input maxlength='25'  name='status' id='status' placeholder='Pending' type='text' value='{{$get_data_bd->status}}' class='form-control' autocomplete='off' readonly >
				</div>
            </div> 
		   </div>  <!--form-row close-->
		  
		  @endif   
	   <div class="page-title-heading text-white"><h4 style="background:#5bb6e6;" >Check List </h4></div>
		
       <!--   @foreach($get_details as $check_d)
		  
		  <b><u>
		  {{ucfirst($check_d->description)}} </b></u> 
		  
 	    <div class='form-row'> 
		
		 
		  
      
		 
    <div class='col-md-4'  id='distributor_div'>
		<div class='position-relative form-group'>
             <label for='cat_region' class='ml-2 font-weight-bold'>
			 
			 {{ucfirst($check_d->check_list)}}   </label> 
               <input maxlength='25' name='check_list_name1[]' id='check_list_name'  class='form-control' autocomplete='off' required value=" {{$check_d->check_list_name}}" readonly>
			     </div> 
             </div>    
          
         
      </div>
       @endforeach  -->
	   
		 
		 @foreach($check_data as $pm_ss)
		 
		   <h6><u><b>
		 {{ucfirst($pm_ss['name'])}}</b></u></h6><br>
         @foreach($pm_ss as $key => $pm_s)
		 @foreach($pm_s as $pm_s1)
		
	    <div class='col-md-6'  id='distributor_div'>
		        <div class='position-relative form-group'>
              <label for='cat_region' class='ml-2 font-weight-bold'>
			        {{ucfirst($pm_s1->check_list)}}  </label>
				  @if($pm_s1->check_box=='1') 
        <div class='col-md-4' style='margin-top:-30px;'>
		 <label class='switch' style='margin:0px 0px 0px 80px; !important'>
		     <input type='hidden' id='checkbox' name='check_box' style='margin-left:100px' checked value='0' >
                <input type='checkbox' id='checkbox' name='check_box' style='margin-left:100px' checked value='1' >
                     <span class='slider round'></span>
              </label>
             </div> 
			@else
			 <div class='col-md-4' style='margin-top:-30px;'>
		 <label class='switch' style='margin:0px 0px 0px 80px; !important'>
		     <input type='hidden' id='checkbox' name='check_box' style='margin-left:100px'    >
                <input type='checkbox' id='checkbox' name='check_box' style='margin-left:100px'    >
                     <span class='slider round'></span>
              </label> 
             </div> 
			    @endif  
			 <div style='margin:0px 0px 0px 40px;'>
               <input maxlength='25' name='' id='check_list_name' readonly class='form-control' autocomplete='off' 
                 value='{{$pm_s1->check_list_name}}' type='text' style='margin: -39px 0px 0px 200px;' placeholder=''>
			          </div> 
            </div>  
      </div> 
	    @endforeach
		@break
	    @endforeach
	    @endforeach
	   
       <div class="page-title-heading text-white"><h4 style="background:#5bb6e6;"> Asset Condition</h4></div>
        <div class="form-row">
		@if($get_data->before_service_image!='')
		  <div class="col-md-4">
		   <div class="position-relative form-group">
			<label class= "font-weight-bold ml-2" for="before_service_image" class="font-weight-bold mb-2">Before Service Image</label>
			<a href="{{asset('storage/app/'.$get_data->before_service_image)}}"  data-lightbox="mygallery">
			 <img src="{{asset('storage/app/'.$get_data->before_service_image)}}" alt="" height="80px" width="70px" class="ml-4"></a>
		   </div>  
		  </div>
		 @else
			 
		<div class="col-md-4">
		  <div class="position-relative form-group">
		   <br>
			<br>
			 <label class="font-weight-bold mb-2" for="before_service_image" class="font-weight-bold mb-2">Before Service Image is not uploaded</label>
			</div>  
		  </div>
	     @endif
		 
		 @if($get_data->after_service_image!='')
		  <div class="col-md-4">
		   <div class="position-relative form-group">
			<label class= "font-weight-bold ml-2" for="after_service_image" class="font-weight-bold mb-2">After Service Image</label>
			<a href="{{asset('storage/app/'.$get_data->after_service_image)}}"  data-lightbox="mygallery">
			 <img src="{{asset('storage/app/'.$get_data->after_service_image)}}" alt="" height="80px" width="70px" class="ml-4"></a>
		   </div>  
		  </div>
		 @else
			 
		<div class="col-md-4">
		  <div class="position-relative form-group">
		   <br>
			<br>
			 <label class="font-weight-bold mb-2" for="after_service_image" class="font-weight-bold mb-2">After Service Image is not uploaded</label>
			</div>  
		  </div>
	     @endif
		 
		 @if($get_data->asset_working_image!='')
		  <div class="col-md-4">
		   <div class="position-relative form-group">
			<label class= "font-weight-bold ml-2" for="asset_working_image" class="font-weight-bold mb-2">Before Service Image</label>
			<a href="{{asset('storage/app/'.$get_data->asset_working_image)}}"  data-lightbox="mygallery">
			 <img src="{{asset('storage/app/'.$get_data->asset_working_image)}}" alt="" height="80px" width="70px" class="ml-4"></a>
		   </div>  
		  </div>
		 @else
			 
		<div class="col-md-4">
		  <div class="position-relative form-group">
		   <br>
			<br>
			 <label class="font-weight-bold mb-2" for="asset_working_image" class="font-weight-bold mb-2">Asset Working Image is not uploaded</label>
			</div>  
		  </div>
	     @endif
		 
		 @if($get_data->customre_singnature!='')
		  <div class="col-md-4">
		   <div class="position-relative form-group">
			<label class= "font-weight-bold ml-2" for="customre_singnature" class="font-weight-bold mb-2">Customer Signature</label>
			<a href="{{asset('storage/app/'.$get_data->customre_singnature)}}"  data-lightbox="mygallery">
			 <img src="{{asset('storage/app/'.$get_data->customre_singnature)}}" alt="" height="80px" width="70px" class="ml-4"></a>
		   </div>  
		  </div>
		 @else
			 
		<div class="col-md-4">
		  <div class="position-relative form-group">
		   <br>
			<br>
			 <label class="font-weight-bold mb-2" for="customre_singnature" class="font-weight-bold mb-2">Customer Signature is not uploaded</label>
			</div>  
		  </div>
	     @endif
		 
		   <div class="col-md-12 ">
                   <div class="position-relative form-group">
				      <label for="" class="ml-2 font-weight-bold">Any Comment</label>
				  	   <textarea readonly name="any_comment" id="any_comment" placeholder=""  class="form-control" autocomplete="off" style="height: 130px;">{{$get_data->any_comment}} </textarea>
                    </div>
                 </div>
		</div> 
		
	<div class='modal mt-5 fade'  id='view' role='dialog' abindex='-1' aria-labelledby='exampleModalLabel' aria-hidden='true'>
         <div class='modal-dialog mt-5 ' role='document'>
         <div class='modal-content ' > 
           <div class='modal-header'>
           <h5 class='modal-title' id='exampleModalLabel'>QR Code</h5>
             <button type='button' class='close' data-dismiss='modal' aria-label='Close'>
             <span aria-hidden='true'>&times;</span>
             </button>
           </div> 
           <div class='modal-body'>
             <div class='card-body d-flex justify-content-center'>  
                <?php
			    $code = "Serial Number : $get_data->serial_no \nAsset Code : $get_data->asset_code \nModel Number : $get_data->model_no ";  
			    ?>
                     
                     {!! QrCode::size(300)->generate($code) !!} 
                   
         			
            </div>  
           </div>  
           <div class='modal-footer'>
           <button type='button' class='btn btn-default' data-dismiss='modal'>Close</button>
          </div>
         </div>  
        </div>  
       </div> 
	   
	    <div class="modal fade" id="myModal1" role="dialog">
    <div class="modal-dialog">
    
      <!-- Modal content-->
      <div class="modal-content" 
    style="margin-top: 130px; width:650px; height: 350px;">
        <div class="modal-header">
		<button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
        <div id="map-body" class="modal-body">
          <p>Some text in the modal.</p>
        </div>
        <div class="modal-footer">
        </div>
      </div>
	    
      </div> 
     </div>
    </div> <!--tab-pane tabs-animation fade show active-->
   </div> <!--tab-content-->
  </div> <!--app-main__inner-->
 @include('theme_layout/footer') 
    
     
<script>
 
    var jq = $.noConflict();
	 
	 
    jq(document).ready(function(){
		
		var customer_latitude=$("#customer_latitude").val();
						var customer_longitude=$("#customer_longitude").val();

						myMap(customer_latitude,customer_longitude)
                        
						  $("#checkbox").click(function(){
								if($(this).prop("checked") == true){
								  
								}else{
								    
								}
							});  
		
		jq("#back").click(function(){
		   window.history.back();
	   }) 
		
		  $('#customer').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		  $('#material_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		  $('#ticket_type').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});


		// On time out select
		$("#time_out").change(function(){


		var timeOfCall = $('#time_in').val();
        var timeOfResponse = $('#time_out').val();
        var hours = timeOfResponse.split(':')[0] - timeOfCall.split(':')[0];
        var minutes = timeOfResponse.split(':')[1] - timeOfCall.split(':')[1];

		minutes = minutes.toString().length<2?'0'+minutes:minutes;
		if(minutes<0){ 
			hours--;
			minutes = 60 + minutes;
		}
		hours = hours.toString().length<2?'0'+hours:hours;
		$('#call_duration').val(hours + ':' + minutes);

		});
           
          $("#customer").change(function(){
			   	var customer_id=$("#customer").val();

				get_customer_asset_request(customer_id);


				 
		   });
     
		function get_customer_asset_request(customer_id){
			var edit_id=0;
		   jq.ajax({
					url: "{{ URL('get_customer_asset_request/') }}"+"/" +customer_id,
					type:"GET",
                  success:function(respons)
					{
						var data = jQuery.parseJSON(respons);
						$('#all_data').html(data.html);
						$(".yes_any_bd_ticket").click(function(){
						$(".ticket_bd_yes").show();
						});
						$(".no_any_bd_ticket").click(function(){
						$(".ticket_bd_yes").hide();
						});

		  				$('#customer').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		  				$('#ticket_type').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
 
						$("#customer").change(function(){
						var customer_id=$("#customer").val();

						get_customer_asset_request(customer_id);
								
						});

						var customer_latitude=$("#customer_latitude").val();
						var customer_longitude=$("#customer_longitude").val();

						myMap(customer_latitude,customer_longitude)
                        
						  $("#checkbox").change(function(){
								if($(this).prop("checked") == true){
								  
								}else{
								    
								}
							});  
					 }
			});
			
			
		}
		   
			//On Any BD Ticket "yes" radio check
			$(".yes_any_bd_ticket").click(function(){
			   $(".ticket_bd_yes").show();
			   });
	 
		// On Any BD Ticket "no" radio check
		$(".no_any_bd_ticket").click(function(){
           $(".ticket_bd_yes").hide();
         	});

	 
    
	function fun_change_item_plan(){
	var material =$("#material_id").val();
	    if(material=='')
		 	   {
					Swal.fire({
					icon: 'error',
					title: 'Please Select Material',
					})
              }
            else{
				  get_material_plan_price(material);
                }
    }

	function get_material_plan_price(material){
		  var edit_id=0;
		 jq.ajax({
					url: "{{ URL('pricing_get_price_plan/') }}"+"/" +material+"/"+edit_id,
					type:"GET",

                    success:function(respons)
					{
						if(respons){
							$('#save_button').prop("disabled", false);
								
							jq('#dynmic_row').html(respons);
						}
						else{
                            $('#save_button').prop("disabled", true);
						 }
					}
			   });
	}
  
		/* function get_route(sub_region){
			var edit_id=0;
		   jq.ajax({
					url: "{{ URL('pricing_get_route/') }}"+"/" +sub_region+"/" +edit_id,
					type:"GET",

					success:function(respons)
					{
				
						jq('#route_id').html(respons);
						$('#route_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		                $('#route_id')[0].sumo.reload(); 
						$(".route_div").show();
					
		    	}
			});
		} */
		
		 
	});


function myMap(lat,long) {
	
var mapProp= {
  center:new google.maps.LatLng(lat,long),
  zoom:10,
};
var map = new google.maps.Map(document.getElementById("map-body"),mapProp);
}

</script>

<script src="https://maps.googleapis.com/maps/api/js?key=&callback=myMap"></script>
 