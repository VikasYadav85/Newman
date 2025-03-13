 @include('theme_layout/header')
@include('theme_layout/nav') 
@php
	     $row1 = date("d M Y g:i a", strtotime($get_data->created_at));
	     @endphp
		 @php
	$row11 = date("d M Y H:i:s", strtotime($get_data->approved_date));
	$row22 = date("d M Y H:i:s ", strtotime($get_data->cancel_date));
	@endphp
	  
<div class="app-main__outer">
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	 
        <div>View Updated Customer        
        </div>
    </div>
	 
        <div class="page-title-actions"> 
         <div class="d-inline-block dropdown">
		 
		   <a id="back" class="mt-3 btn btn-primary btn-lg text-white"> 
	  <i class="fa fa-arrow-left fa-w-20 text-white"></i> Back</a>
		  
		   @if($get_data->approval_status=="Pending") 
	   
      <div class="dropdown d-inline-block">
         <button style="margin: 24px 0px 0px 5px; padding: 6px;" type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 dropdown-toggle btn btn-primary">Action </button>
		 <div style="margin: 0 0px 0px -20px;" tabindex="-1" role="menu" aria-hidden="true" class="dropdown-menu-lg dropdown-menu">
             <div class="dropdown-menu-header bg-primary">
                   <div class="dropdown-menu-header-inner bg-primary ">
                    <div class="menu-header-image" style="background-image: url('assets/images/dropdown-header/city2.jpg');">
				    </div>
                    <div class="menu-header-content"><h5 class="menu-header-title">Stock Action</h5>
				   </div>
                   </div>
              </div>
           <!-- <div class="dropdown-menu dropdown" >   -->
		    <div class="grid-menu grid-menu-3col">
                <div class="no-gutters row">

                  <div class="col-sm-6 col-xl-6">
                   <a href="{{ URL::to('get_approvals/'.$get_data->id)}}" id="approved" class="btn-icon-vertical btn-transition btn btn-outline-success"><i class="pe-7s-check btn-icon-wrapper"> </i>Approval</a>
				    </div> 

				   <div class="col-sm-6 col-xl-6">  
				     <button data-toggle="modal" data-target="#myModal" id="cancel" class="btn-icon-vertical btn-transition btn btn-outline-danger"><i class="pe-7s-close-circle btn-icon-wrapper"> </i> Reject </button>
				    </div>

                  <!-- </div> -->
		        </div>
		      </div>
		      </div>
		       
		     </div>     <!--ropdown-menu-xl rm-pointers dropdown-menu dropdown-menu-right-->
	     
				
       @endif
         </div><!--d-inline-block dropdown-->
        </div>
   </div><!--page-title-wrapper-->
  </div> <!--app-page-title-->           
					 
        <div class="tab-content">
         <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
          <div class="main-card mb-3 card">
           <div class="card-body">
		   <!--start reson-->					
	  <div class="modal fade mt-5"  id="myModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" >
       <div class="modal-dialog mt-5 "  role="document">
        <div class="modal-content " >
         <div class="modal-header">
          
          <h5 class="modal-title" id="exampleModalLabel">Reason</h5>
		  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
         
		 </div>      <!--modal-header-->
		 
		 <div class="modal-body" id=""> 
									   <!--start region form-->
                                
		  <div class="container" id="region_body_id">
		  
		  <form id="" class="" action="{{ route('get_reject_loads') }}" method="post">
			{{ csrf_field() }}   
		   <div class="form-row">
            <div class="col-md-12">
             <div class="position-relative form-group">
			 <input type="hidden" value="{{request()->route('id')}}" id="load_id" name="load_id">
			  <label for="region_name" class="ml-2 font-weight-bold">Write Reason For Rejected</label>
			  <Textarea maxlength="120" required name="region_name" id="reson_name" placeholder="" type="text" value="" class="form-control"></Textarea>
			  
			 </div>      <!--position-relative form-group-->
            </div>      <!--col-md-12-->
           </div> 
       	   
		   <!--form-row-->
		   								
		    <center>
            <div class="col-md-5"></div> 
			
			<button href=" " id="submit" class="mt-3 btn btn-primary btn-lg submits">Save</button>
										 
			<div class="col-md-0.5"></div>
			
			<a href=" " class="mt-3 btn btn-danger  btn-lg">Cancel</a>
			
		    </center>
		  </form>	
		  </div>	       <!--container-->
                  <!--end  region form-->   										 
         </div>      <!--modal-body-->
        </div>      <!--modal-content-->
       </div>      <!--modal-dialog mt-5-->
      </div >      <!--modal fade mt-5-->
                   
			<!--end reson -->
		    <form class="form_edit1" >
		     <div class="mb-3 card">
              <div class="card-header card-header-tab-animation">
               <ul class="nav nav-justified">
               <li class="nav-item"><a data-toggle="tab" href="#tab-eg115-0" class="active nav-link">Customer Details</a></li>
               <li class="nav-item"><a data-toggle="tab" href="#tab-eg115-1" class="nav-link">Account Details</a></li>
               <li class="nav-item"><a data-toggle="tab" href="#tab-eg115-2" class="nav-link">Address Information</a></li>
              </ul>
            </div><!--card-header card-header-tab-animation-->
			
        <div class="card-body">
         <div class="tab-content">
          <div class="tab-pane active" id="tab-eg115-0" role="tabpanel">
		   <div class="form-row">
			<div class="col-md-4">
			 <div class="position-relative form-group">
			  <label class="font-weight-bold"  for="customer_code" class="">Outlet Name</label><input name="customer_code_id" id="customer_code_id"  type="text" class="form-control" value="{{$get_data->customer_name}} - {{$get_data->customer_code}}" readonly="readonly" required >
			 </div>
		   </div>
		    <div class="col-md-4">
	         <div class="position-relative form-group"><label  class="font-weight-bold" for="customer_type" class="">Outlet Type</label><input readonly="readonly" class="mb-2 form-control" name="customer_type_id" value="{{$get_data->customer_type_code}} - {{$get_data->customer_type_name}}" id="customer_type"> 
		   </div>
	       </div>
		
	    <div class="col-md-4">
	     <div class="position-relative form-group">
		  <label class="font-weight-bold" for="customer_category" class="">Customer Category</label><input readonly="readonly" class="mb-2 form-control" name="customer_category_id" value="{{$get_data->customer_category_code}} - {{$get_data->customer_category_name}}" id="customer_category_id" readonly="readonly"> 
	     </div>
	    </div>
	  </div><!--form-row-->

       <div class="form-row">
	    <div class="col-md-4">
	     <div class="position-relative form-group">
		  <label class="font-weight-bold" for="tin_no" class="">Tin No.</label><input name="tin_no_id" id="tin_no_id"  type="text" class="form-control" value="{{$get_data->tin_no}}" readonly="readonly" required >
	    </div>
	   </div>

        <div class="col-md-4">
	     <div class="position-relative form-group">
		  <label class="font-weight-bold" for="email" class="">Email</label><input name="email_id" id="email_id"  type="text" class="form-control" value="{{$get_data->email}}" readonly="readonly" required >
	    </div>
	   </div>
	    <div class="col-md-4">
		  <div class="position-relative form-group">
		  <label class="font-weight-bold" for="contact_no" class="">Contact No.</label><input name="contact_no_id" id="contact_no_id"  type="text" class="form-control" value="{{$get_data->contact_no}}" readonly="readonly" required >
	     </div>
       </div>
      </div><!--form-row-->

	    <div class="form-row">
	    <div class="col-md-4">
	     <div class="position-relative form-group">
		  <label class="font-weight-bold" for="credit_days" class="">Credit Days</label><input name="credit_days_id" id="credit_days_id"  type="text" class="form-control" value="{{$get_data->credit_days}}" readonly="readonly" required >
	     </div>
	    </div>
	
	<div class="col-md-4">
	  <div class="position-relative form-group">
		<label class="font-weight-bold" for="region" class="">Region</label><input name="region_id" id="region_id"  type="text" class="form-control" value="{{$get_data->region_code}} - {{$get_data->region_name}}" readonly="readonly" required >
	  </div>
	 </div>
	 <div class="col-md-4">
	  <div class="position-relative form-group">
		  <label  class="font-weight-bold" for="sub_region" class="">Sub Region</label><input name="sub_region_id" id="sub_region_id"  type="text" class="form-control" value="{{$get_data->sub_region_code}} - {{$get_data->sub_region_name}}" readonly="readonly" required >
	  </div>
	</div>
	</div>	<!--form-row-->
	
	<div class="form-row">
	 <div class="col-md-4">
	  <div class="position-relative form-group">
	    <label class="font-weight-bold" for="erp_customer" class="">ERP Outlet </label><input class="mb-2 form-control" name="erp_customer_id" value="{{$get_data->erp_customer}}" id="erp_customer_id" readonly="readonly" required > 
       </div>
	</div>
	
	<div class="col-md-4">
	  <div class="position-relative form-group">
		<label class="font-weight-bold" for="route" class="">Route</label><input class="mb-2 form-control" name="route_id" value="{{$get_data->route_code}} - {{$get_data->route_name}}" id="route_id" readonly="readonly" required >
	  </div>
	</div>
	
	<div class="col-md-4">
		<div class="position-relative form-group">
	       <label class="font-weight-bold" for="trading_center" class="">Trading Center</label><input class="mb-2 form-control" name="trading_center_id" value="{{$get_data->trading_center_code}} - {{$get_data->trading_name}}" id="trading_center_id" readonly="readonly" required > 
	    </div>
	</div>
	</div><!--form-row-->
	<div class="form-row">
	<div class="col-md-4">
	  <div class="position-relative form-group">
	    <label class="font-weight-bold" for="payment_term" class="">Payment Term</label><input name="payment_term_id" id="payment_term_id"  type="text" class="form-control" value="{{$get_data->payment_code}} - {{$get_data->payment_term}}" readonly="readonly" required >
	  </div>
	</div>
														
	<div class="col-md-4">
	  <div class="position-relative form-group">
		<label class="font-weight-bold" for="credit_limit" class="">Credit Limit.</label><input name="credit_limit_id" id="credit_limit_id"  type="text" class="form-control" value="{{$get_data->credit_limit}}" readonly="readonly" required >
	  </div>
	</div>
	<div class="col-md-4">
		<div class="position-relative form-group">
		  <label class="font-weight-bold" for="credit_balance" class="">Credit Balance</label><input name="credit_balance_id" id="credit_balance_id"  type="text" class="form-control" value="{{$get_data->credit_balance}}" readonly="readonly" required >
		</div>
	  </div>
	</div><!--form-row-->
	
	<div class="form-row">
	<div class="col-md-4">
		<div class="position-relative form-group">
		  <label class="font-weight-bold" for="language" class="">Language</label><input name="language_id" id="language_id"  type="text" class="form-control" value="{{$get_data->language}}" readonly="readonly" required >
		</div>
	  </div>

	  
	@if($get_data->efris_category =='1')
	<div class="col-md-4">
	  <div class="position-relative form-group">
	    <label class="font-weight-bold mb-2" for="revenu_gl" class="">EFRIS Customer Type</label><input name="revenu_gl" id="revenu_gl"  type="text" class="form-control" value=" B2B - Business to Business " readonly="readonly" required >
	  </div>
	</div>
	@endif

	@if($get_data->efris_category =='2')
	<div class="col-md-4">
	  <div class="position-relative form-group">
	    <label class="font-weight-bold mb-2" for="revenu_gl" class="">EFRIS Customer Type</label><input name="revenu_gl" id="revenu_gl"  type="text" class="form-control" value=" B2C - Business to Consumer" readonly="readonly" required >
	  </div>
	</div>
	@endif

	@if($get_data->efris_category =='3')
	<div class="col-md-4">
	  <div class="position-relative form-group">
	    <label class="font-weight-bold mb-2" for="revenu_gl" class="">EFRIS Customer Type</label><input name="revenu_gl" id="revenu_gl"  type="text" class="form-control" value=" B2G - Business to Goverment" readonly="readonly" required >
	  </div>
	</div>
	@endif
	@if($get_data->efris_category =='')
	<div class="col-md-4">
	  <div class="position-relative form-group">
	    <label class="font-weight-bold mb-2" for="revenu_gl" class="">EFRIS Customer Type</label><input name="revenu_gl" id="revenu_gl"  type="text" class="form-control" value="" readonly="readonly" required >
	  </div>
	</div>
	@endif
	 <div class="col-md-4">
	  <div class="position-relative form-group">
		<label class="font-weight-bold" for="status" class="">Approval Status</label><input class="mb-2 form-control" name="approval_status_id" value="{{$get_data->approval_status}}" id="approval_status_id" readonly="readonly" required >
	  </div>
	</div>

	@if($get_data->approved_by > 0) 
		 
         <div class="col-md-4">
          <div class="position-relative form-group">
           <label  class="font-weight-bold mb-2" for="expense_amt" class=""> Approved By</label>
           <input maxlength="8" name="expense_amt_id" id="expense_amt_id" value="{{$get_data->usname}}"  type="text" class="form-control" autocomplete="off" readonly>
          </div>    <!--position-relative form-group--> 
         </div> 
         <div class="col-md-4">
          <div class="position-relative form-group">
           <label  class="font-weight-bold mb-2" for="expense_amt" class=""> Approved Date</label>
           <input maxlength="8" name="expense_amt_id" id="expense_amt_id" value="{{$row11}}"  type="text" class="form-control" autocomplete="off" readonly>
          </div>    <!--position-relative form-group--> 
         </div> 
		 
         @endif
    @if($get_data->cancel_by > 0)
	 
         <div class="col-md-4">
          <div class="position-relative form-group">
           <label  class="font-weight-bold mb-2" for="expense_amt" class=""> Rejected Reason</label>
           <input maxlength="8" name="expense_amt_id" id="expense_amt_id" value="{{$get_data->reject_reson}}"  type="text" class="form-control" autocomplete="off" readonly>
          </div>    <!--position-relative form-group--> 
         </div> 

         <div class="col-md-4">
          <div class="position-relative form-group">
           <label  class="font-weight-bold mb-2" for="expense_amt_id" class=""> Cancel By</label>
           <input maxlength="8" name="expense_amt_id" id="expense_amt_id" value="{{$get_data->uname}}"  type="text" class="form-control" autocomplete="off" readonly>
          </div>    <!--position-relative form-group--> 
         </div> 
         <div class="col-md-4">
          <div class="position-relative form-group">
           <label  class="font-weight-bold mb-2" for="expense_amt" class=""> Cancel Date</label>
           <input maxlength="8" name="expense_amt_id" id="expense_amt_id" value="{{$row22}}"  type="text" class="form-control" autocomplete="off" readonly>
          </div>    <!--position-relative form-group--> 
         </div> 
		 
    @endif


	<div class="col-md-4">				
		 <div class="position-relative form-group">
		   <label class="font-weight-bold mb-2" for="invoice_date" class=""> Date</label>
  
			<input maxlength="20" name="invoice_date_id" id="invoice_date_id" value="{{$row1}}"  type="text" class="form-control"  readonly> 
		    
		 </div>        <!--position-relative form-group-->
	    </div>
		
		<div class="col-md-4">				
		 <div class="position-relative form-group">
		   <label class="font-weight-bold mb-2" for="invoice_date" class="">Created By</label>
  
			<input maxlength="20" name="created_by" id="created_by" value="{{ $get_data->first_name}}"  type="text" class="form-control"  readonly> 
		    
		 </div>        <!--position-relative form-group-->
	    </div>   

		<div class="col-md-4">
	  <div class="position-relative form-group">
	    <label class="font-weight-bold" for="owner_name" class="">Owner</label><input name="owner_name_id" id="owner_name_id"  type="text" class="form-control" value="{{$get_data->owner_name}}" readonly="readonly" required >
	  </div>
	</div>

	<div class="col-md-4">
		 <div class="position-relative form-group">
		  <label class="font-weight-bold">Profile</label>
		   <a href="{{asset('public/images/customer_update/'.$get_data->image)}}" data-lightbox="mygallery">
		  <img src="{{asset('public/images/customer_update/'.$get_data->image)}}" alt="" height="80px" width="70px" class="ml-5"></a> 
		 </div>  
	    </div>
		
    </div><!--form-row-->
    </div><!--tab-pane active-->
												
	<div class="tab-pane" id="tab-eg115-1" role="tabpanel">
	  <div class="form-row"> 
		<div class="col-md-4">
		  <div class="position-relative form-group">
		      <label  class="font-weight-bold" for="bank_account_name1" class="">Bank Account Name1 </label><input name="bank_account_name1_id" id="bank_account_name1_id" type="text" class="form-control" value="{{$get_data->bank_account_name1}}" readonly="readonly" required >
		   </div>
		</div>
	
	<div class="col-md-4">
	  <div class="position-relative form-group">
		  <label class="font-weight-bold" for="bank_account_number1" class="">Bank Account Number1 </label><input name="bank_account_number1_id" id="bank_account_number1_id" type="text" class="form-control " value="{{$get_data->bank_account_number1}}" readonly="readonly" required >
	  </div>
	</div>
														  
	<div class="col-md-4">
	  <div class="position-relative form-group">
		<label class="font-weight-bold" for="bank_branch1" class="">Bank Branch1</label><input name="bank_branch1_id" id="bank_branch1_id"  type="text" class="form-control" value="{{$get_data->bank_branch1}}" readonly="readonly" required >
	  </div>
	</div>
    </div><!--form-row-->
	
	<div class="form-row"> 
	<div class="col-md-4">
	 <div class="position-relative form-group">
		<label class="font-weight-bold" for="bank_account_name2" class="">Bank Account Name2</label><input name="bank_account_name2_id" id="bank_account_name2_id"  type="text" class="form-control" value="{{$get_data->bank_account_name2}}" readonly="readonly" required >
	  </div>
	</div>
														
	<div class="col-md-4">
	  <div class="position-relative form-group">
		 <label class="font-weight-bold" for="bank_account_number2" class="">Bank Account Number2 </label><input name="bank_account_number2_id" id="bank_account_number2_id"  type="text" class="form-control" value="{{$get_data->bank_account_number2}}" readonly="readonly" required >
	  </div>
	</div>
														
	<div class="col-md-4">
	  <div class="position-relative form-group">
		<label class="font-weight-bold" for="bank_branch2" class="">Bank Branch2</label><input name="bank_branch2_id" id="bank_branch2_id"  type="text" class="form-control" value="{{$get_data->bank_branch2}}" readonly="readonly" required >
	   </div>
	  </div>
	 
	 </div><!--form-row-->
    </div><!--tab-pane-->
		
	<div class="tab-pane" id="tab-eg115-2" role="tabpanel">
	 <div class="form-row">
	   <div class="col-md-4">
		<div class="position-relative form-group">
		 <label class="font-weight-bold" for="address" class="">Address</label><input name="address_id" id="address_id"  type="text" class="form-control" value="{{$get_data->address}}" readonly="readonly" required >
		 </div>
	   </div>
				
	<div class="col-md-4">
	 <div class="position-relative form-group">
		<label class="font-weight-bold" for="country" class="">Country</label><input name="country_id" id="country_id"  type="text" class="form-control" value="{{$get_data->country_code}} - {{$get_data->country_name}}"  readonly="readonly"required >
	  </div>
	 </div>
	
	<div class="col-md-4">
		<div class="position-relative form-group">
		<label class="font-weight-bold" for="city" class="">City</label><input name="city_id" id="city_id"  type="text" class="form-control" value="{{$get_data->city_code}} - {{$get_data->city_name}}" readonly="readonly" required ></div>
	  </div>
     </div>
	
	<div class="form-row">
	 <div class="col-md-4">
	  <div class="position-relative form-group">
		<label class="font-weight-bold" for="latitude" class="">Latitude</label><input name="latitude_id" id="latitude_id" type="text" class="form-control" value="{{$get_data->latitude}}" readonly="readonly" required >
	  </div>
	 </div>
	  
    <div class="col-md-4">
	 <div class="position-relative form-group">
	  <label class="font-weight-bold" for="longitude" class="">Longitude</label><input name="longitude_id" id="longitude_id" p type="text" class="form-control" value="{{$get_data->longitude}}" readonly="readonly" required >
	 </div>
    </div>
	   
	    <div class="col-md-4">
	     <div class="position-relative form-group">
	       <label class="font-weight-bold" for="thresold_frequency" class="">Threshold Frequency (Mtr) </label><input name="thresold_frequency_id" id="thresold_frequency_id"  type="text" class="form-control" value="{{$get_data->thresold_frequency}}" readonly="readonly" required >
	       </div>
	      </div> 
		 
	     </div> <!--form-row-->
        </div><!--tab-pane-->
       </div><!--tab-content-->
      </div><!--card-body-->
     </div> <!--mb-3 card-->
    </form>
        

   </div><!--card-body-->
  </div> <!--main-card mb-3 card-->
 </div> <!--tab-pane tabs-animation fade show active-->
 </div><!--tab-content-->
 </div><!--app-main__inner-->
@include('theme_layout/footer')   
</div><!--app-main__outer--> 

<script>
  var jq = $.noConflict();
   
   
     jq(document).ready(function(){
	    jq("#back").click(function(){
		   window.history.back();
	     })

		   
		 jq(document).ready(function(){
	    jq("#back").click(function(){
		   window.history.back();
	     }) 
		
		 
		 $('#payment_term').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		 $('#efris_category').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true}); 
		 $(".submit").click(function(){
	 
            });

		 jq('#modified').on('click',function(){
		 
			    jq('.form_edit1').hide();
			    jq('.form_edit').show();
	   });
 
	//    $("#country").change(function(){
	// 	 var country =  jq('#country').val();
	// 	  var city='0';
	//       jq('.city_hide').show();
	// 	  jq('.city_hide1').hide();
	// 	  get_city(country,city);
    //  });

	   $("#routename").change(function(){
		 var routename =  jq('#routename').val();
		 var trading ='0';
		 var region ='0';
		 jq('.trading_center_dive1').hide();
		 jq('#trading_center_dive').show();
		 jq('#routeregion_div').show();
		 jq('#routeregion_div1').hide();
		 jq('#subregion_hide').show();
		 jq('#subregion_hide1').hide();
		  
		get_region(routename);
		get_subregion(routename);
		get_trading_pending(routename, trading);
     });
	 
	function get_region(routename)    
     {   
		 jq.ajax({
		      url: "{{ URL('get_region_pending/') }}" +"/" + routename,
              type:"GET",
              
          success:function(respons)
           {
			if(respons)
			{
				 
			     jq('#region_ids').html(respons);
			     $('#region_ids').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
				 $('#region_ids')[0].sumo.reload();
		     }
			}
         });
     }

	 function get_subregion(routename)    
     {
		  
		 jq.ajax({
		      url: "{{ URL('get_subregion_pending/') }}" +"/" + routename,
              type:"GET",
              
          success:function(respons)
           {
			if(respons)
			{
				 
			     jq('#sub_region_id_data').html(respons);
			     $('#sub_region_id_data').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
				 $('#sub_region_id_data')[0].sumo.reload();
		     }
			}
         });
     }

	//  function get_city(country_id, city)  
    //  {
	// 	 //alert(city);
	// 	 jq.ajax({
	// 	      url: "{{ URL('get_country_pending/') }}" +"/" + country_id +'/'+city,
    //           type:"GET", 
    //       success:function(respons)
    //       {
    //         if(respons)
	// 		{
	// 			jq('#citys_ids').html(respons);
	// 			 $('#citys_ids').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	// 			 $('#citys_ids')[0].sumo.reload();
	// 		} 
    //       }   
    //    });
    //  }  

	 function get_trading_pending(route_id, trading_center_id)
     {
		
		 jq.ajax({
		      url: "{{ URL('customer/get_trading/') }}" +"/" + route_id +'/'+trading_center_id,
              type:"GET",
              
          success:function(respons)
          {
            if(respons)
			{
				jq('#trading_add').html(respons);
				 $('#trading_add').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	             $('#trading_add')[0].sumo.reload();
			} 
          }
       });
     }	
 
<!--Trading Center-->
		

		jq('#cancel').on('click',function(){
				var cancel=jq('#load_id').val();
				
		});

		 

		jq('#submit').on('click',function(){
			  var cancel=jq('#load_id').val();
			   var reson_name=jq('#reson_name').val();
			
				 get_cancel(reson_name,cancel);
		});

	/* 	$("#submit_c").click(function(){
			  
			  var reson_name = jq('#reson_name').val(); 
			  alert(reson_name);
			  if(reson_name == null || reson_name == ''){
				  Swal.fire({
						icon: 'error',
						title: 'Please Enter Rejection Reason !', 
					  })
			  }  
		  }); */
			  
		
		
		function get_cancel(reject_reson,cancel)
		{

				jq.ajax({
				url: "{{ URL('get_reject_loads/') }}" +"/" + reject_reson+'/'+cancel,
				type:"GET",

				success:function(respons)
					{
						if(respons)
						{
						 jq('#salesman_add').html(respons);
						}

					}
				});
		}

});
</script>
<!-- view -->
     <style>
			@media only screen and (max-width:480px) {
				.mobile_side
                {
				width: 100% !important;

                }
			.card-header-tab-animation {
				margin-left: -0.625rem;
				height: 100%;
				width: -11% !important;
			}
				.app-page-title .btn {
               margin: -20px 0 !important;
}
          .dropdown-menu

			{
			margin-left:40px!important;
			width:70% !important;
			}
}
		</style>