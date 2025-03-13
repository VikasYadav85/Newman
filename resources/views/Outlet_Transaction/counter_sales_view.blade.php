@include('theme_layout/header')
@include('theme_layout/nav')
	@php	 
	$row2 = date("d M Y ", strtotime($get_data->invoice_date));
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
     <div>Counter Sales
     </div>
    </div>        <!--page-title-heading-->							
	<div class="page-title-actions"> 
     <div class="d-inline-block dropdown">
	  <a id="back" class="mt-3 btn btn-primary btn-lg text-white">
	  <i class="fa fa-arrow-left fa-w-20 text-white"></i> Back</a>
	 </div>
	 <input type='hidden' id='sales_id' value='{{$get_data->id}}' >
	 @if($get_data->status=="Pending") 

	 <div class="dropdown d-inline-block">
		  <button style="margin: 24px 0px 0px 5px;
		   padding: 6px;" type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 dropdown-toggle btn btn-primary">Action </button>
			<div   class="dropdown-menu dropdown">
			 <div class="grid-menu grid-menu-3col">
				 <div class="no-gutters row">
				   <div class="col-sm-6 col-xl-6">
			  
				   <a id="approved" class="btn-icon-vertical btn-transition btn btn-outline-success"><i class="pe-7s-check btn-icon-wrapper"> </i>Approve</a>
					 </div>
					 
           <div class="col-sm-6 col-xl-6">
              <button data-toggle="modal" data-target="#myModal" id="cancel" class="btn-icon-vertical btn-transition btn btn-outline-danger"><i class="pe-7s-close-circle btn-icon-wrapper"> </i> Rejected </button>
              </div>
		   </div>
			</div>
			 </div>
		   
	   </div> 
     @endif
	</div>         <!--page-title-actions-->
   </div>        <!--page-title-wrapper-->
  </div>          <!--app-page-title-->
						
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
		   
		   <div class="form-row">
            <div class="col-md-12">
             <div class="position-relative form-group">
			 <input type="hidden" value="{{request()->route('id')}}" id="route_id" name="route_id">
			  <label for="region_name" class="ml-2 font-weight-bold">Please Enter Rejection Reason</label>
			  <Textarea maxlength="120" name="reason_name" id="reason_name" required placeholder="" type="text" value="" class="form-control"></Textarea>
			  
			 </div>      <!--position-relative form-group-->
            </div>      <!--col-md-12-->
           </div> 
       	   
		   <!--form-row-->
		   								
		   <div class="form-row">
            <div class="col-md-5"></div> 
			
			<button href="" id="submit" class="mt-3 btn btn-primary btn-lg">Save</button>
										 
			<div class="col-md-0.5"></div>
			
			<a href=" " class="mt-3 btn btn-danger  btn-lg">Cancel</a>
			
		   </div>      <!--form-row-->
		  
		  </div>	       <!--container-->
                  <!--end  region form-->   										 
         </div>      <!--modal-body-->
        </div>      <!--modal-content-->
       </div>      <!--modal-dialog mt-5-->
      </div > 

  <div class="tab-content">
   <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
	<div class="main-card mb-3 card">
	 <div class="card-body">
	  <div class="container"> 
	   <div class="form-group row"> 
	    
		<div class="col-md-4"> 
		 <div class="position-relative form-group">
		   <label class="font-weight-bold mb-2" for="route_id" class="">Warehouse</label>		   
			<input maxlength="20" name="route_id" id="route_code" value="{{$get_data->warehouse_code}} - {{ucfirst($get_data->warehouse_name)}}"  type="text" class="form-control" readonly  > 
		 </div>         <!--position-relative form-group-->
		</div>

		<div class="col-md-4">				
		 <div class="position-relative form-group">
		   <label class="font-weight-bold mb-2" for="invoice_date" class=""> Invoice Number</label>    
			<input maxlength="20" name="invoice_date" id="invoice_date" value="{{$get_data->counter_sales_no}}" type="text" class="form-control" autocomplete="off" readonly> 
		       </div>        <!--position-relative form-group-->
	    </div>     
 
		<div class="col-md-4">				
		 <div class="position-relative form-group">
		   <label class="font-weight-bold mb-2" for="invoice_date" class=""> Invoice Date</label>    
			<input maxlength="20" name="invoice_date" id="invoice_date" value="{{$row2}}" type="text" class="form-control" autocomplete="off" readonly> 		      
		 </div>        <!--position-relative form-group-->
	    </div>       
				  
		 <div class="col-md-4">
		  <div class="position-relative form-group">		 
		   <label  class="font-weight-bold mb-2" for="outlet" class=""> Customer Name
		   </label>		   
		   <input autocomplete="off" type="text"  id="cash_customer" value="{{ ucfirst($get_data->customer_code)}} - {{ ucfirst($get_data->c_name)}}" name="cash_customer" class="form-control" readonly> 			
		   </select> 
		</div>       <!--position-relative form-group-->
	   </div>  

	   <div class="col-md-4"> 				
		 <div class="position-relative form-group">		  
		    <label class="font-weight-bold mb-2" for="comment" class="">Remark</label>		   
		    <input required maxlength="20" name="comment" id="comment" value="{{ ucfirst($get_data->remark)}}"  type="text" class="form-control"  readonly> 	         
	     </div>        <!--position-relative form-group-->
	    </div>		
	   </div>         <!--form-group row-->	  

	   <div class="mb-3 card">
	   <div class="card-header card-header-tab-animation">
           <ul class="nav nav-justified">
             <li class="nav-item active">
				<a data-toggle="tab" href="#tab-eg115-1" class="nav-link active">Counter Sale Details</a>
			 </li>
             <li class="nav-item">
				<a data-toggle="tab" href="#tab-eg115-2" class="nav-link">Collection Details</a>
			 </li>
           </ul>
          </div><!--card-header card-header-tab-animation-->

	 <div class="card-body">
	  <div class="tab-content">

	 <div class="tab-pane active" id="tab-eg115-1" role="tabpanel">  
      <div class="panel panel-footer" style="overflow-x: auto; width: 100%;" >			 
		<table class="table table-hover  table-bordered">
		 <thead>
		  <tr>
	        <th style="min-width:300px; text-align: center;">Material</th>
		    <th style="min-width: 50px; text-align: center;">UOM</th>
		    <th style="width:9%; text-align: center;">Qty</th>
			<th style="width:13%; text-align: center;">Unit Price</th>
			<th style="min-width: 100px; text-align: left;">Vat</th>
	        <th style="min-width: 120px; text-align: left;">Remark</th>
			<th style="min-width: 120px; text-align: center;">Total</th>    
			 
		  </tr> 
		 <tbody id="dynmic_row">
	  
	        @foreach($get_data_details as $details)		  
				<tr id="row_0">
					<td id="mitem_0" > 
					<label style="float: left;" type="text" id="get_material_0" name="material_name[]" class=" font-weight-bold ml-2 ">{{$details->mat_code}}-{{$details->material_name}} 
					</label> 
					</td>
					 
					<td id="uitem_0" >
					<label style="float:left;"  id="uom_0" name="uom[]" class=" font-weight-bold ml-2 " >{{$details->unit_notation}} </label> 
					</td> 
					<td id="qitem_0">
					<label style="float:right;"  value=""  id="qty_0" type="text" name="quantity[]" class=" font-weight-bold ml-2 ">{{$details->quantity}}</label>
					</td> 
					<td id="pitem_0">
					<label style="float:right;" style="text-align: center;" value="" readonly id="price_0" type="text" name="price[]"class=" font-weight-bold ml-2 ">{{number_format($details->unite_price,2)}} </label></td>
					 <td id="vitem_0">
					<label style="float:right;" style="text-align: center;" value="" readonly id="vat_0" type="text" name="vat[]"class=" font-weight-bold ml-2 ">{{number_format($details->vat,2)}}</label></td>
					
					<td>

					<label style="float:right;" style="text-align: center;" value="" readonly id="vat_0" type="text" name="vat[]"class=" font-weight-bold ml-2 ">{{$details->remark,2}}</label>
                    </td>
					 
					<td id="titem_0">
					<label style="float:right;"  style="text-align: center;" value="" readonly id="total_0" type="text" name="total[]" class=" font-weight-bold ml-2 ">{{number_format($details->total,2)}}</label>
					</td> 
				</tr>				
			@endforeach 
	 	 </tbody> 
         </thead>   
		</table> 
		</div>
		<div class="full-width-box mobile_side">	
         <table class="table auto-width-table  table-bordered float-right">
				@php
				$space=" ";
				@endphp 
          <tr>
            <td  class="bg-faded text-left"><strong>Gross Amount: {{$space}}({{$get_data->currency_notation}})</strong></td>
            <td id="gross_amount_total" class="bg-white font-weight-bold ml-1 text-right"> {{number_format($get_data->total_gross,2)}}</td>
          </tr>
          <tr>
            <td class="bg-faded text-left"><strong>VAT Amount:{{$space}}({{$get_data->currency_notation}})</strong></td>
            <td id="vat_amount_total" class="bg-white font-weight-bold ml-1 text-right">  {{number_format($get_data->total_vat,2)}}</td>
          </tr> 
		  <tr>
			
            <td class="bg-faded text-left"><strong>Net Amount:{{$space}}({{$get_data->currency_notation}})</strong></td>
            <td id="vat_amount_total" class="bg-white font-weight-bold ml-1 text-right">  {{number_format($get_data->net_total_amount,2)}}</td>
          </tr> 
		  
          <tr>
            <td class="bg-faded text-left"><strong>Invoice Total:{{$space}} ({{$get_data->currency_notation}})</strong></td>
            <td id="invoice_amount_total" class="bg-white font-weight-bold ml-1 text-right "> {{number_format($get_data->total_invoice_value,2)}}</td>
          </tr> 
        </table> 
        </div>          
       </div>          
 
	  <div class="tab-pane" id="tab-eg115-2" role="tabpanel">
		<table class="table table-bordered">
			<thead>
              <tr>
			     <th>Total Outstanding</th>
			     <th>Collection Date</th>
                 <th>Paid Amount</th>
				 <th>Remaining Amount</th>

			  </tr>
		    </thead>
			<tbody>
				@foreach($collection_details as $collection_details_data)
				  <tr>
				    <td>{{number_format($collection_details_data->total_collection,2)}}</td>
				    <td>{{date("d-M-Y",strtotime($collection_details_data->created_at))}}</td>
                    <td>{{number_format($collection_details_data->paid_collection,2)}}</td>
					<td>{{number_format($collection_details_data->remaining_collection,2)}}</td>

				  </tr>
                @endforeach
			</tbody>
		</table>
      </div>
      </div>
      </div>

		<br><br>
     </div>        <!--card-body-->
	</div>        <!--main-card mb-3 card-->
   </div>        <!--tab-pane tabs-animation fade show active-->
  </div>        <!--tab-content-->
 </div>        <!--app-main__inner-->
 </div>     <!--app-main__outer--> 
 </div>        <!--app-main__inner-->
 </div>     <!--app-main__outer-->  
 </div>     <!--app-main__outer--> 
 @include('theme_layout/footer')
 
</div>     <!--app-main__outer--> 

<script>
   var jq = $.noConflict();
   jq(document).ready(function(){
	   
	   jq("#back").click(function(){
		   window.history.back();
	   })

	   
   })
   
</script>

<script src="//ajax.googleapis.com/ajax/libs/jquery/1.8.1/jquery.min.js"></script>


<script type="text/javascript">


$('#approved').click(function() {


var sales_id=$('#sales_id').val();

  $.ajaxSetup({
  headers: {
    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
  }
  });

  $.ajax({
     
  url: "{{ URL('sales_approved_counter12/') }}" +"/" + sales_id,
  type:"GET",

  success: function (responce) {

    $('#submit').prop('disabled', true);

  if(responce.status==true){
      Swal.fire({
      icon: 'success',
      title: ''+responce.message,
      showConfirmButton: false,
      timer: 1000
      }); 
    setTimeout(function(){
	   location.replace("{{ URL('counter_sales_list/') }}");
     }, 1000);
      
      }
      else{
      
      Swal.fire({
      icon: 'error',
      title: ''+responce.message,
      showCancelButton: false,
      confirmButtonText: 'Ok'
      });
	  
    }

    }
 });

});

</script>

<script src="//ajax.googleapis.com/ajax/libs/jquery/1.8.1/jquery.min.js"></script>


<script type="text/javascript">

  $('#submit').click(function() {


var sales_id=$('#sales_id').val();
var reason_name=$('#reason_name').val();

  $.ajaxSetup({
  headers: {
    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
  }
  });

  $.ajax({
     
  url: "{{ URL('sales_rejected_counter12/') }}" +"/" + sales_id+"/"+reason_name,
  type:"GET",

  success: function (responce) {

    $('#submit').prop('disabled', true);

  if(responce.status==true){
      Swal.fire({
      icon: 'success',
      title: ''+responce.message,
      showConfirmButton: false,
      timer: 1000
      }); 
    setTimeout(function(){
	   location.replace("{{ URL('counter_sales_list/') }}");
     }, 1000);
      
      }
      else{
      
      Swal.fire({
      icon: 'error',
      title: ''+responce.message,
      showCancelButton: false,
      confirmButtonText: 'Ok'
      });
	  
    }

  }
  
  });

});

</script>