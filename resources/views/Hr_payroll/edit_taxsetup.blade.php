@include('theme_layout/header')
@include('theme_layout/nav')
	<style>
		.loadering{
    position: absolute;
    top:0px;
    right:0px;
    width:100%;
    height:100%;
    background-color:#978e8e63;
    background-size:115px;
    background-repeat:no-repeat;
    background-position:center;
    z-index:10000000;
	}
		</style>
<div class="app-main__outer"> 
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
    <div class="page-title-heading">
     
	 <div>  
	   Edit Tax Setup
  </div>
    </div>     <!--page-title-heading-->
                            
	<div class="page-title-actions"> 
     <div class="d-inline-block dropdown">
	  <a id="back" class="mt-3 btn btn-primary btn-lg text-white"> 
	   <i class="fa fa-arrow-left fa-w-20 text-white">
	   </i> Back</a>
     </div>
    </div>      <!--page-title-actions-->
   </div>        <!--page-title-wrapper-->
  </div>       <!--app-page-title-->            
					 
  <div class="tab-content">
   <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
	<div class="main-card mb-3 card">
	 <div class="card-body"><h5 class="card-title"></h5> 
	 <div class="loadering" style="display: none;"></div>
	  <form class="" data-toggle="validator" name="btnsubmit" id="btnsubmit" method="post">
	  {{ csrf_field() }}
	  

	  <input  maxlength="120"  name="pricing_plan_applied" id="pricing_plan_applied"  type="hidden" class="form-control" value="" autocomplete="off" required>

	  <input  maxlength="120" name="discount_applied_on" id="discount_applied_on"  type="hidden" class="form-control" value="{{Session::get('discount_applied_on')}}" autocomplete="off" required>
	  
	   <div class="form-group row"> 
		  
		<div class="col-md-4">
			<div class="position-relative form-group">
			   <label for="city" class="ml-2 font-weight-bold">Tax Type <i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label> 
			   
			 <select class="mb-2 form-control" name="Tax_Type" id="Tax_Type" required>
          <option value="" selected disabled></option>
          <option value="NSSF" @if($getdata->Tax_Type == 'NSSF') selected @endif>NSSF</option>
          <option value="Local Service Tax" @if($getdata->Tax_Type  == 'Local Service Tax') selected @endif>Local Service Tax</option>
          <option value="Payee" @if($getdata->Tax_Type  == 'Payee') selected @endif>Payee</option>
          <option value="PF" @if($getdata->Tax_Type  == 'PF') selected @endif>PF</option>
     </select>
 
			</div>     <!--position-relative form-group-->    
		   </div>
		  
	   <div class="col-md-4">
		<div class="position-relative form-group">
		    <label  class="font-weight-bold" for="customer_type" class="">Valid from <i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		  
		    <input autocomplete="off" type="date" id="Valid_from" value="{{$getdata->Valid_from}}" name="Valid_from" class="form-control" required>
		 
		  
		</div>     <!--position-relative form-group--> 
	   </div>     

   
	   <div class="col-md-4">
		<div class="position-relative form-group">
		    <label  class="font-weight-bold" for="customer_type" class=""> Valid to  <i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		   
		    <input autocomplete="off" type="date" id="Valid_to" value="{{$getdata->Valid_to}}" name="Valid_to" class="form-control" required>
		     <input autocomplete="off" type="hidden" id="updated_id" value="{{$getdata->id}}" name="updated_id" class="form-control" required>
		  
		</div>     <!--position-relative form-group--> 
	   </div> 
	 
	   <div class="col-md-4">
		  <div class="position-relative form-group">
		    <label  class="font-weight-bold" for="customer_type" class="">Status<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		 
			<select class="mb-2 form-control" name="status" id="status" required>
        <option value="" selected disabled></option>
        <option value="active" @if($getdata->status === 'active') selected @endif>Active</option>
        <option value="inactive" @if($getdata->status === 'inactive') selected @endif>Inactive</option>
      </select>

		  </div>     <!--position-relative form-group--> 
	   </div>  

     <div class="col-md-4">
		  <div class="position-relative form-group">
		    <label  class="font-weight-bold" for="customer_type" class="">Applied By<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		 
			<select class="mb-2 form-control" name="applied_by" id="applied_by" required>
        <option value="" selected disabled></option>
        <option value="Amount" @if($getdata->applied_by === 'Amount') selected @endif>Amount</option>
        <option value="Percentage" @if($getdata->applied_by === 'Percentage') selected @endif>Percentage</option>
      </select>

		  </div>     <!--position-relative form-group--> 
	   </div>  

	
		 </div>     <!--form-group row--> 

	     
	 
<!--  add row -->
         <section> 
         <div class="panel panel-footer" >

	     <img id="img" style="display:none; position: fixed; left: 740px; top: 390px; z-index: 1;" src="{{asset('/public/images/logos/load.png.gif')}}"   alt="Elite SoftLab width="120" height="50">

		 	
		 </tbody> 
         </table>
	
        <table class="table table-bordered" id="myTable" style="width:100%;">
        <thead>
         <tr> 
		   <th style="min-width:100px; text-align: center;">Lower Cap</th>
		   <th style="min-width:360px; text-align: center;">Upper Cap</th>
		   <th style="min-width: 80px; text-align: center;">Tax Computation</th>
		   
		 </tr>
	    </thead>
	   
	
		<tbody id="dynmic_row">
	@foreach($getdatadetail as $key => $details)
    <tr id="row_{{ $key + 1 }}">
        <td style="width: 15%; text-align: center;">
         
			<input autocomplete="off" type="text" value="{{ $details->Lower_range }}" id="Lower_range_'+value+'" name="Lower_range[]" class="form-control Lower_range" required="">
           
        </td>
        <td id="mitem_{{ $key }}" style="width: 15%; text-align: center; ">
		
			<input autocomplete="off" type="text" value="{{ $details->Upper_range }}" id="Upper_range_'+value+'" name="Upper_range[]" class="form-control Upper_range" required="">
        </td>
        <td style="width: 10%; text-align: center;">
		 <input autocomplete="off" type="text" value="{{ $details->tax_amount }}" id="tax_amount_'+value+'" name="tax_amount[]" class="form-control tax_amount" required="">
		 
        </td>


		<td style="width:2%;"><button type="button" class="btn btn-danger font-weight-bold" onclick="deleteRow(this, '+value+')"><i class="fa fa-trash" aria-hidden="true"></i></button></td>
    </tr>
@endforeach

		 	
		</tbody>    
       </table>
		<td>
			<button type="button" class="btn btn-primary font-weight-bold text-white addRow">
			<i class="fa fa-plus  text-white " aria-hidden="true" ></i> ADD</button>
		</td>
      </div>
        </section>
	
		   
		
	  <div class="full-width-box">
	  
	  
   
   @php
   $space=" ";
   @endphp
   {{--  <table class="table auto-width-table table-bordered float-right">

         <tr>
			<td  class="bg-faded ">
				<strong class="float-left">Total Amount:{{$space}}({{$login_user->currency_notation}})</strong>
			</td>
			<td id="" class="font-weight-bold ">  
				<span  class="font-weight-bold ml-1 float-right" id="footer_total">0.00</span>
			</td> 
		 </tr>

		<tr>
			<td  class="bg-faded ">
				<strong class="float-left">Basic Amount:{{$space}}({{$login_user->currency_notation}})</strong>
			</td>
			<td id="" class="font-weight-bold ">  
				<span  class="font-weight-bold ml-1 float-right" id="gross_amount_total">0.00</span>
			</td> 
		</tr>
	
		
		<tr>
			<td class="bg-faded ">
				<strong class="float-left" >Discount:{{$space}}({{$login_user->currency_notation}})</strong>
			</td>
			<td class="bg-white font-weight-bold ">  
				<span class="font-weight-bold ml-1 float-right" id="discount_amount_total">0.00</span>
			</td>
		</tr>
		
	
		
		<tr>
			<td class="bg-faded">
				<strong class="float-left">Gross Amount:{{$space}}({{$login_user->currency_notation}})</strong>
			</td>
			<td id="" class="bg-white font-weight-bold"> 
				<span class="font-weight-bold ml-1 float-right" id="invoice_amount_total">0.00 </span>
			</td>
		</tr>
		</table>  --}}

	
	   
					
					
	  </div>         <!--container--> 
	  <div class="full-width-box text-center">
		<button id="submit" name="" class="mt-3 btn btn-primary btn-lg">Save</button>
		<a href="{{route('tax_setup_list')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Cancel</a>  
	  </div>
	 </form> 
	      <!--row--> 
	 </div>     <!--card-body--> 
	</div>      <!--main-card mb-3 card--> 
   </div>      <!--tab-pane tabs-animation fade show active--> 
  </div>     <!--tab-content--> 
 </div>     <!--app-main__inner--> 

@include('theme_layout/footer')"
       

<script>
 
   var jq = $.noConflict();
	
   jq(document).ready(function(){
      
	   jq("#back").click(function(){
		   window.history.back();
	   });
<!--Trading Center-->
    $('#get_material_0').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
    $('#routename').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	$('#Tax_Type').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	$('#applied_by').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	$('#status').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	
	

   
	
  
	 <!-- get customer -->
	
	 


 });


    function deleteRow(button, value) {
        // Get the row to be deleted
        var row = button.parentNode.parentNode;

        // Check if the row is not the header row
        if (!row.classList.contains('header-row')) {
            // Remove the row
            row.parentNode.removeChild(row);
        }
    }



     
	var i=0;

	
			//$(".addRow").prop("disabled", true);

    jq('.addRow').on('click',function(){
		i++;
        addRow(i);
    });
	

	
    function addRow(value){
        var tr='<tr id="row_'+value+'">'+
    '<td id="qitem_'+value+'"><input autocomplete="off" type="text" value="" id="Lower_range_'+value+'" name="Lower_range[]" class="form-control Lower_range" required=""></td>'+
    '<td id="pitem_'+value+'" style="text-align:right;"><input autocomplete="off" type="text" value="" id="Upper_range_'+value+'" name="Upper_range[]" class="form-control Upper_range" required=""></td>'+
    '<td id="ditem_'+value+'" style="text-align:right;"><input autocomplete="off" type="text" value="" id="tax_amount_'+value+'" name="tax_amount[]" class="form-control tax_amount" required=""></td>'+
    '<td style="width: 2%;"><button type="button" class="btn btn-danger font-weight-bold" onclick="deleteRow(this, '+value+')"><i class="fa fa-trash" aria-hidden="true"></i></button></td>'+
'</tr>';


		  
        jq('#dynmic_row').append(tr);
		
	}
	


		// inserting data here
		$("#submit").click(function(){ 
  
			
  const tax_amount=[];
  const Upper_range=[];
  const Lower_range=[]; 

  var Tax_Type=$('#Tax_Type').val();
  var Valid_from=$('#Valid_from').val();
  var Valid_to=$('#Valid_to').val();
  var status=$('#status').val();
  var applied_by=$('#applied_by').val();
var updated_id=$('#updated_id').val();

  $.each($(".tax_amount"), function() {
	  tax_amount.push($(this).val()); 
  }); 

  $.each($(".Upper_range"), function() {
	  Upper_range.push($(this).val()); 
  });

  $.each($(".Lower_range"), function() {
	  Lower_range.push($(this).val()); 
  });

 

  $('#submit').attr('disabled',true);  

  let formData = new FormData();
  
  formData.append("Tax_Type", Tax_Type);  
  formData.append("Valid_from", Valid_from); 
  formData.append("Valid_to", Valid_to);
  formData.append("status", status);
  formData.append("applied_by", applied_by);
  formData.append("updated_id", updated_id);

  formData.append("Lower_range", Lower_range);
  formData.append("Upper_range", Upper_range);
  formData.append("tax_amount", tax_amount);
  //formData.append("header_id", customer_type);
  $.ajaxSetup({
  headers: {
  'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
  }
  });

  $.ajax({
  url:"{{route('tax_setup_edit_store')}}",    
  data: formData,
  processData: false,
  contentType: false,
  type: 'POST',

  success: function (response) {
console.log(response.successMessage);

  $('#submit').prop('disabled', true);

  if (response.success) {
    Swal.fire({
        icon: 'success',
        title: '' + response.successMessage,
        showConfirmButton: false,
        timer: 1000
    });

    setTimeout(function () {
        location.replace("{{ url('tax_setup_list') }}"); // Use url() instead of URL()
    }, 1000);
} else {
    Swal.fire({
        icon: 'error',
        title: '' + response.errorMessage,
        showCancelButton: false,
        confirmButtonText: 'Ok'
    });
}
  

  }

  });
  return false;

  }); 
   		
</script>	


    

	

