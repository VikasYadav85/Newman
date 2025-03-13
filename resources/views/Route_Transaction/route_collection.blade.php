@include('theme_layout/header')
@include('theme_layout/nav')

<div class="app-main__outer">
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
    <div class="page-title-heading">
       
      <div>Add Route Collection</div>
    </div>  <!--page-title-heading-->
            
    <div class="page-title-actions"> 
     <div class="d-inline-block dropdown">
	   <a id="back" class="mt-3 btn btn-primary btn-lg text-white"> 
		<i class="fa fa-arrow-left fa-w-20 text-white"></i>Back</a>
     </div>  <!--page-title-actions-->
    </div>   <!--page-title-actions-->
   </div>   <!--page-title-wrapper-->
  </div>    <!--page-title-title-->        
	
  <div class="tab-content">
   <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
    <div class="main-card mb-3 card">
     <div class="card-body"><h5 class="card-title"></h5>
	   <form id="material_form" class="" action="{{ route('route_collection_store') }}" method="post" onsubmit="return checkForm(this);">
	    {{ csrf_field() }}
		
         <div class="form-group row">
		 
		 <div class="col-md-4">
			<div class="position-relative form-group"  id="distribution_type1">
			 <label  class="font-weight-bold mb-2" for="distribution_type" class=""> Collection Number<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
			 <input readonly type="text" id="" name="" class="form-control" value="{{$last_code}}" autocomplete="off">
			</div>     <!--position-relative form-group-->
	     </div> 
		 @if(request()->route('cus_id')) 
		 <div class="col-md-4">
			<div class="position-relative form-group"  id="distribution_type1">
			 <label  class="font-weight-bold mb-2" for="distribution_type" class=""> Collection Date<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
			 <input type="date" id="collection_date" name="collection_date" class="form-control" value="{{request()->route('collection_date') ? : ''}}" autocomplete="off" required>
			</div>     <!--position-relative form-group-->
	     </div> 
		 @else
		 <div class="col-md-4">
			<div class="position-relative form-group"  id="distribution_type1">
			 <label  class="font-weight-bold mb-2" for="distribution_type" class=""> Collection Date<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
			 <input type="date" id="collection_date" name="collection_date" class="form-control" value="" autocomplete="off" required>
			</div>     <!--position-relative form-group-->
	     </div> 
		 @endif

		 @if(request()->route('cus_id')) 
			@else
		 <div class="col-md-4">
		   <div class="position-relative form-group">
			  <label  class="font-weight-bold ml-2" for="customer_type" class="">Outlet Name <i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label> 
			<select class="mb-2 form-control" name="customer_type" id="customer_add" required >  
			<option value=""> </option>
			 @foreach($cus_outstanding as $customer_type_name)
				<option  value="{{$customer_type_name->customer_id}}" > {{$customer_type_name->customer_code}} - {{$customer_type_name->customer_name}}
				</option>
			  @endforeach
			  </select>  
		   </div>  <!--position-relative form-group-->
		  </div>
		  @endif

		 @if(request()->route('cus_id'))
		 @foreach($cus_outstanding as $cus_outs)

		 <div class="col-md-4">	
			<div class="position-relative form-group">
				<label  class="font-weight-bold ml-2" for="route" class="">Outlet Name<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label> 
				<input class="mb-2 form-control country1"  name="" id="" value="{{$cus_outs->customer_code}} - {{$cus_outs->customer_name}}"  readonly>  
				<input class="mb-2 form-control country1" type="hidden" name="customer_type" id="customer_add" value="{{$cus_outs->customer_id}}" required >    
			</div>   <!--position-relative form-group-->
			</div> 
			
			<div class="col-md-4">	
			<div class="position-relative form-group">
			 <label  class="font-weight-bold ml-2" for="route" class="">Route<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label> 
			 <input class="mb-2 form-control country1"  name="" id="" value="{{$cus_outs->route_code}} - {{$cus_outs->route_name}}"  readonly>  
			 <input class="mb-2 form-control country1" type="hidden" name="route" id="routename" value="{{$cus_outs->route_id}}" required >    
			 <input class="mb-2 form-control country1" type="hidden" name="region" id="regionname" value="{{$cus_outs->region}}" required >    
			</div>   <!--position-relative form-group-->
			</div> 
		   
									
		  <div class="col-md-4">
		   <div class="position-relative form-group">
			  <label  class="font-weight-bold ml-2" for="Trading_center" class="">Trading Center <i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
			 <input class="mb-2 form-control" name="" id="" value="{{$cus_outs->trading_center_code}} - {{$cus_outs->trading_name}}"  readonly>  
			 <input class="mb-2 form-control" type="hidden" name="trading_type" id="trading_add" value="{{$cus_outs->trading_center_id}} " required > 
			  
		   </div>  <!--position-relative form-group-->
		  </div> 
		  @endforeach
		  @endif 
		  <div class="col-md-4">	
		   <div class="position-relative form-group">
		    <label  class="font-weight-bold ml-2" for="outstanding" class="">Total Outstanding </label>
			<input readonly class="mb-2 form-control" name="" value="{{request()->route('cus_id')?  number_format($total_outstanding,2): ''}}" id="" autocomplete="off"> 
			 <input readonly class="mb-2 form-control" type="hidden" name="total_outstanding" value="{{request()->route('cus_id')?  $total_outstanding: ''}}" id="total_outstanding" autocomplete="off"> 
		   </div>    <!--position-relative form-group-->
		  </div>
		  
		  <div class="col-md-4">
		   <div class="position-relative form-group">
			  <label  class="font-weight-bold ml-2" for="collection_type" class="">Collection Type<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
			 <select class="mb-2 form-control" name="collection_type" id="collection_type" required> 
			   <option  value=""></option>
			   <option  value="1">Cash</option>
			   <option  value="2">Cheque</option>
			   <option  value="3">Transfer</option>
			  </select>
		   </div>   <!--position-relative form-group-->
		  </div> 

		  <div class="col-md-4"  style="display:none;" id="cash">
		   <div class="position-relative form-group">
			  <label  class="font-weight-bold mb-2" for="cheque_number" class="">GL Bank</label>
			  <select type="text" id="gl_bank" name="gl_bank" class="form-control gl_bank" >
			 <option value=""></option> 
			 @foreach($gl_bank as $glmaster)
			 <option value ="{{$glmaster->id}}">{{$glmaster->gl_code}} - {{$glmaster->gl_name}}</option>
			 @endforeach 
			 </select> 
		   </div>   
		  </div>

		  <div class="col-md-4"  style="display:none;" id="other_cash">
		   <div class="position-relative form-group">
			  <label  class="font-weight-bold mb-2" for="cheque_number" class="">GL Bank</label>
			  <select type="text" id="gl_banks" name="gl_banks" class="form-control gl_banks" >
			 <option value=""></option>
			 @foreach($gl_banks as $glmaster)
			 <option value ="{{$glmaster->id}}" gl_name="{{$glmaster->gl_bank}}">{{$glmaster->gl_code}} - {{$glmaster->gl_name}}</option>
			 @endforeach
			 </select> 
		   </div>   
		  </div> 
		 
			   
		 <div class="col-md-4" style="display:none;" id="transfer">
		 <div  class="position-relative form-group">
		  <label  class="font-weight-bold ml-2" for="bank_name" class="">Bank Name </label>
		   <input type="text"  class="mb-2 form-control" name=" " value="" id="bank_name" readonly> 
		   <input name="bank_name" id="bank_name1"  type="hidden" class="form-control" value="" onkeypress="return this.value.length < 15;" oninput="if(this.value.length>=15) { this.value = this.value.slice(0,15); }" autocomplete="off"/>
		  </div>
		</div>
		  <div class="col-md-4" style="display:none;" id="transfer1">
		   <div class="position-relative form-group">
			  <label class="font-weight-bold ml-2" for="account_number" class="">Account Number:</label> 
			  <input type="text"  class="mb-2 form-control" name=" " value="" id="account_number" autocomplete="off" readonly>  
			  <input name="account_number" id="account_number1"  type="hidden" class="form-control" value=""  onkeypress="return this.value.length < 20;" oninput="if(this.value.length>=20) { this.value = this.value.slice(0,20); }" autocomplete="off"/>
			 </div>  <!--position-relative form-group-->
	      </div> 
 	  
		 				
		  <div class="col-md-4" style="display:none;" id="cheque">
		   <div class="position-relative form-group">
			  <label  class="font-weight-bold ml-2" for="cheque_number" class="">Cheque Number:</label>
			 <input maxlength="20" class="mb-2 form-control" name="cheque_number" value="" id="cheque_number" autocomplete="off">
		   </div>   <!--position-relative form-group-->
		  </div>
								
		  <div class="col-md-4" style="display:none;" id="cheque1">
		   <div class="position-relative form-group">
			  <label  class="font-weight-bold ml-2" for="cheque_date" class="">Cheque Date:</label>
			  <input maxlength="20" class="mb-2 form-control" type="date" name="cheque_date" value="" id="cheque_date" autocomplete="off"> 
		   </div>   <!--position-relative form-group-->
		  </div>
		  <div class="col-md-4">
			<div class="position-relative form-group"  id="distribution_type1">
			 <label  class="font-weight-bold mb-2" for="distribution_type" class="">Remark*</label>
			 <input type="text" id="remark" name="remark" class="form-control" value="" autocomplete="off" required>
			</div>     <!--position-relative form-group-->
	     </div> 
		 </div>
				 
		 
		 <!--  add row -->
	     <!--for distributor-->
		 
         <div id="distributor_table" class="panel panel-footer" >
          <table class="table table-bordered" id="myTable">
           <thead>
            <tr>
			<th style="width:6%; text-align: center;">Invoice Code</th>
			<th style="width:12%; text-align: center;">Invoice Date</th>
			<th style="width:19%; text-align: center;">Outlet Name</th>
			<th style="width:10%; text-align: center;">Route</th>
			<th style="width:10%; text-align: center;">Paid Amount</th>
			<th style="width:10%; text-align: center;">Outstanding</th>
			
			<th style="width:10%; text-align: center;">Paid Now</th>
			</tr>
		   </thead>
		   
		   <tbody id="dynmic_row">
		  
		@if(request()->route('cus_id'))	
			 @foreach($outstanding1 as $key=> $details )
			
			   <tr id="row_0">
				
			   <td id="pitem_{{$key}}" style="text-align:left;">
				<label  style="text-align:center;"  class="linvoice_number font-weight-bold ml-2 " id="linvoice_number_{{$key}}" for="comment"> {{$details->invoice_number}}  
				</label>
				 
				<input  value="{{$details->invoice_number}}"  id="invoice_number_{{$key}}" type="hidden" name="invoice_number[]" class="form-control invoice_number" autocomplete="off">
				<input  value="{{$details->id}}"  id="out_id{{$key}}" type="hidden" name="out_id[]" class="form-control out_id" autocomplete="off">
				<input  value="{{$details->salesman_id}}"  id="salesman_id{{$key}}" type="hidden" name="salesman_id[]" class="form-control salesman_id" autocomplete="off">
			   </td>
									
			   <td id="ditem_{{$key}}" style="text-align:left;">
				<label   class="lnurration font-weight-bold ml-2 " id="lnurration_{{$key}}" for="comment">     {{$details->invoice_date}} 
				</label>
				 
				<input value="{{$details->invoice_date}}"  id="nurration_{{$key}}" type="hidden" name="invoice_dates[]" class="form-control nurration" autocomplete="off">
			   </td>
			   
			   <td id="ditem_{{$key}}" style="text-align:left;">
				<label   class="lnurration font-weight-bold ml-2 " id="lnurration_{{$key}}" for="comment">     {{$details->customer_code}}-{{$details->customer_name}} 
				</label>
			   </td>
			   
			   <td id="ditem_{{$key}}" style="text-align:left;">
				<label   class="lnurration font-weight-bold ml-2 " id="lnurration_{{$key}}" for="comment">     {{$details->route_code}}-{{$details->route_name}} 
				</label>
			   </td>

			   <td id="vitem_{{$key}}" style="text-align:right;">
				<label  class="loutstanding font-weight-bold" id="loutstanding_{{$key}}" for="comment">{{number_format($details->amount_paid,2)}}
				</label>
					 
				<input value="{{$details->amount_outsatnding}}"  id="outstanding_{{$key}}" type="hidden" name="outstanding[]" class="form-control outstanding" autocomplete="off">
				<input value="{{$details->invoice_id}}"  id="invoice_id_{{$key}}" type="hidden" name="invoice_id[]" class="form-control invoice_id" autocomplete="off">
				
				<input value="{{$details->total_invoice_amount}}"  id="invoice_id_{{$key}}" type="hidden" name="total_invoice_amount[]" class="form-control invoice_id" autocomplete="off">
			   </td>
									
			   <td id="vitem_{{$key}}" style="text-align:right;">
				<label  class="loutstanding font-weight-bold " id="loutstanding_{{$key}}" for="comment">{{number_format($details->amount_outsatnding,2)}}
				</label>
				 
			   		
			   <td id="naitem_{{$key}}">
				<input value="0"  id="paid_now_{{$key}}" name="paid_now[]" onblur="amount({{$key}})" class="form-control paid_now" autocomplete="off">
			   </td>
			</tr>
				@endforeach
				 @if(count($outstanding1)>0)
					 
				  <input value="{{$outstanding1[0]->route_id}}" id="warehouse" type="hidden" name="warehouse"  class="form-control" autocomplete="off">
				 @endif
				@endif
		   </tbody>
		  </table>
		 </div>  
                  <!--  End add row -->	

	     <div class="full-with-box text-center">
	      
		   
		   @if(request()->route('id'))
			<!--<button class="mt-3 btn btn-primary btn-lg">Update</button>
						-->
			@else
			 <button id="submit" class="mt-3 btn btn-primary btn-lg" name="btnsubmit">Save</button>
			@endif
			 <a href="{{route('credit_collection_list')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Cancel</a>   		  
				  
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
 
   jq(document).ready(function(){
	   jq("#back").click(function(){
		   window.history.back();
	   })
	   

   $('#collection_type').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
   $('#customer_add').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
$('#trading_add').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});  			              
$('#routename').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true}); 		
            $('#gl_bank').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});	
			$('.gl_banks').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});		              
 // var jq = $.noConflict();



	/* function amount(key) {
      var outstanding1=jq('#outstanding_'+key+'').val();
      var paid_now1=jq('#paid_now_'+key+'').val();
				  alert("i");
	   if(Number(paid_now1)>Number(outstanding1)) 
		 {
			 Swal.fire({
				  icon: 'error',
				  title: 'You Can Not Enter Amount Greater Than Outstanding!',
				})
		    
	       document.getElementById("submit").disabled = true;
		 }
		 else
		 {
		  document.getElementById("submit").disabled = false;
	     }
        } */
		
		jq(document).ready(function(){
	      var outstanding=jq('#total_outstanding').val();
		   if(outstanding<1)
		   {
			 document.getElementById("submit").disabled = true;
		   }
		
$("#routename").change(function(){
  var route = jq('#routename').val();
  get_trading(route);
  get_customer(0);
        });
/* 
 @if(count($route)<=1 && request()->route('route_id')=='')
		  var route = jq('#routename').val();
          get_trading(route);
          get_customer(0);
   @endif */
			
$("#trading_add").change(function(){
  var route = jq('#trading_add').val();
  get_customer(route);
        });	
		
		 
$("#collection_type").change(function(){
    var collection_type = jq('#collection_type').val();
	  if(collection_type=='2'){
	   jq('#cash').hide();
	   jq('#other_cash').show();
	   jq('#cheque').show();
	   jq('#cheque1').show();
	   jq('#transfer').hide();
	   jq('#transfer1').hide();
       jq(".paid_now"). prop('readonly', false);			  
		}
		 if(collection_type=='3') {
			jq('#cash').hide();
	        jq('#other_cash').show();
			jq('#transfer').show();
			jq('#transfer1').show();
			jq('#cheque').hide();
			jq('#cheque1').hide();
			jq(".paid_now"). prop('readonly', false);
		      }
		  
		 if(collection_type=='1')
		  {
			jq('#cash').show();
	  		 jq('#other_cash').hide();
			  jq('#transfer').hide();  
			  jq('#transfer1').hide();
			  jq('#cheque').hide();
			  jq('#cheque1').hide();
			  jq(".paid_now"). prop('readonly', false);
		  }
		  
		 if(collection_type=='4')
		  {
			jq('#cash').hide();
	  		 jq('#other_cash').show();
			  jq('#transfer').hide();  
			  jq('#transfer1').hide();
			  jq('#cheque').hide();
			  jq('#cheque1').hide(); 
		      jq(".paid_now"). prop('readonly', true);
		  }
		  
        }); 

	  	$("#gl_banks").change(function(){
		  var bank_acount =  jq('#gl_banks').val(); 
	      get_bank_acount_no(bank_acount);
		  get_bank_acount_nos(bank_acount);
	   });

	 
	 function get_bank_acount_no(bank_acount)
		{ 
		 
		 jq.ajax({
		      url: "{{ URL('get_bank_acount_nu') }}" +"/" + bank_acount,
              type:"GET",
              
          success:function(respons)
          { 
				  jq('#account_number').val(" ");
			      var result=respons.split("-"); 
				  jq('#account_number').val(result[0]);
				  jq('#account_number1').val(result[0]);
		  }
       });
     }

	 function get_bank_acount_nos(bank_acount)
		{ 
		 
		 jq.ajax({
		      url: "{{ URL('get_bank_acount_nus') }}" +"/" + bank_acount,
              type:"GET",
              
          success:function(respons)
          {
			     jq('#bank_name').val(" ");
			      var result=respons.split("-"); 
				  jq('#bank_name').val(result[0]);
				  jq('#bank_name1').val(result[0]);
              
		  }
       });
     }  
	  
		
$("#customer_add").change(function(){
   var route = jq('#routename').val();
   var customer = jq('#customer_add').val();
   var trading = jq('#trading_add').val();
   var collection_date = jq('#collection_date').val(); 
 
	   if(collection_date!='')
		 {
			location.replace("{{ URL('route_collection') }}"+"/"+customer+"/"+collection_date);	       
		 }else{ 			
			Swal.fire({
				  icon: 'error',
				  title: 'Please Select Collection Date!',
				})			
		 } 
    });
	  
	function get_trading(route_id){
		jq.ajax({
		url: "{{ URL('route_collection/get_trading/') }}"+"/" +route_id,       
        type:"GET",
        success:function(respons)
        {
              if(respons){
				jq('#trading_add').html(respons);
				$('#trading_add').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
				
                $('#trading_add')[0].sumo.reload();
				 }
        }
          });
        }

function get_customer(route_id){
		jq.ajax({
		url: "{{ URL('route_collection/get_customer/') }}"+"/" +route_id,       
        type:"GET",
        success:function(respons)
        {
              if(respons){
				jq('#customer_add').html(respons);
				$('#customer_add').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
				
                $('#customer_add')[0].sumo.reload();
				 }
        }
          });
        } 
		// end of get customer function
		
 function get_outstanding(customer_add){

	jq.ajax({
	url: "{{ URL('route_collection/get_outstanding') }}"+"/" +customer_add,       
    type:"GET",
    success:function(respons){

	if(respons){
		jq('#outstanding').val(respons);
		$('#outstanding').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	 
	 $('#outstanding')[0].sumo.reload();
				}
              }
           });
         }    // end of get outstanding function
	 });

	 /*  Insert record */			 
	$("#submit").click(function(){
	      
		  var token =  $('input[name="csrfToken"]').attr('value'); 
		  const invoice_number=[];
		  const nurration=[];  
		  const paid_now=[];
		  const outstanding=[];
		  const invoice_id=[];
		  const total_invoice_amount=[];
		  const out_id=[];
		  const salesman_id=[];
		   
		  var collection_date=$('#collection_date').val();
		  var customer_add=$('#customer_add').val();
		  var collection_type=$('#collection_type').val();
		  var remark=$('#remark').val();
		  var routename=$('#routename').val();
		  var regionname=$('#regionname').val();
		  var trading_add=$('#trading_add').val();
		  var gl_bank=$('#gl_bank').val();
		  var gl_banks=$('#gl_banks').val();
		  var cheque_number=$('#cheque_number').val();
		  var cheque_date=$('#cheque_date').val();
		  var bank_name1=$('#bank_name1').val();
		  var account_number1=$('#account_number1').val();
		  
		  
		  $.each($(".invoice_number"), function() {
  
			  invoice_number.push($(this).val()); 
		  });
		  $.each($(".salesman_id"), function() {
  
			 salesman_id.push($(this).val()); 
			 });
		  $.each($(".out_id"), function() {
  
		 out_id.push($(this).val()); 
		 });
   
		  $.each($(".nurration"), function() {
  
			  nurration.push($(this).val()); 
		  });
  
		  $.each($(".outstanding"), function() {
  
			  outstanding.push($(this).val()); 
		  });
   
		  $.each($(".invoice_id"), function() {
  
			  invoice_id.push($(this).val()); 
		  });
  
		  $.each($(".invoice_id"), function() {
  
			 total_invoice_amount.push($(this).val()); 
		  });
   
		  $.each($(".paid_now"), function() {
	
			  paid_now.push($(this).val()); 
		  });
		  
		 
				  $('#submit').attr('disabled',true); 
				  let formData = new FormData();
  
				  formData.append("collection_date", collection_date); 
				  formData.append("customer_type", customer_add); 
				  formData.append("collection_type", collection_type);  
				  formData.append("remark", remark); 
				  formData.append("route", routename); 
				  formData.append("region", regionname); 
				  formData.append("trading_type", trading_add);
				  formData.append("gl_bank", gl_bank);
				  formData.append("gl_banks", gl_banks);
				  formData.append("invoice_number", invoice_number);
				  formData.append("invoice_dates", nurration);
				  formData.append("outstanding", outstanding);
				  formData.append("invoice_id", invoice_id);
				  formData.append("total_invoice_amount", total_invoice_amount);
				  formData.append("paid_now", paid_now);
				  formData.append("cheque_number", cheque_number);
				  formData.append("cheque_date", cheque_date);
				  formData.append("bank_name", bank_name1);
				  formData.append("account_number", account_number1);
				  formData.append("out_id", out_id);
				  formData.append("salesman_id", salesman_id);
					
				  $.ajaxSetup({
				  headers: {
				  'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
				  }
				  });
  
			$.ajax({
				  url:"{{route('route_collection_store')}}",
				  data: formData,
				  processData: false,
				  contentType: false,
				  type: 'POST',
			   success: function (responce) {
					   
					  if(responce.status==true){
							   Swal.fire({
								  
								  icon: 'success',
								  title: ''+responce.message,
								  showConfirmButton: false,
								  timer: 1000
								  });
								  setTimeout(function(){
										location.replace("{{ URL('credit_collection_list/') }}");
							  }, 1000); 
									
							  }else{
								  Swal.fire({
								  icon: 'error',
								  title: 'Something Went Wrong',
								  showCancelButton: false,
								  confirmButtonText: 'Ok'
								  }) 
								  
							  }
					 
				  }
				   
			});
				  return false;
   
	});

	
	 });


	 function amount(key) {
      var outstanding1=jq('#outstanding_'+key+'').val();
      var paid_now1=jq('#paid_now_'+key+'').val();
	 
	   if(Number(paid_now1)>Number(outstanding1))
		 {
			 Swal.fire({
				  icon: 'error',
				  title: 'You Can Not Enter Amount Greater Than Outstanding!',
				})
		    
	       document.getElementById("submit").disabled = true;
		 }
		 else
		 {
		  document.getElementById("submit").disabled = false;
	     }
        }
	
</script>	