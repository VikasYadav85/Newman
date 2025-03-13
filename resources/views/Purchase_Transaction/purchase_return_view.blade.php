@include('theme_layout/header')
@include('theme_layout/nav')
	
@php
	 
$row1 = date("d-m-Y ", strtotime($get_data->delevary_date));
$row2 = date("d-m-Y", strtotime($get_data->pu_return_date));
	  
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
                     
     <div>Return Order</div>
    </div> <!-- end page title heading --> 
				   
	<div class="page-title-actions">
	 <div class="d-inline-block dropdown">
	  	<a  id="back" class="mt-3 btn btn-primary btn-lg text-white"> <i class="fa fa-arrow-left fa-w-20 text-white"></i> Back</a>
		  @if($get_data->status=="Pending")  
	   <div class="dropdown d-inline-block">
		  <button style="margin: 24px 0px 0px 5px;
		   padding: 6px;" type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 dropdown-toggle btn btn-primary">Action </button>
			<div   class="dropdown-menu dropdown">
			 <div class="grid-menu grid-menu-3col">
				 <div class="no-gutters row">
				   <div class="col-sm-6 col-xl-6"> 
					<a href="{{ URL::to('p_return_approval/'.$get_data->id)}}" id="approved" class="btn-icon-vertical btn-transition btn btn-outline-success"><i class="pe-7s-check btn-icon-wrapper"> </i>Approve</a>
					 </div> 
           <div class="col-sm-6 col-xl-6">
              <button data-toggle="modal" data-target="#myModal" id="cancel" class="btn-icon-vertical btn-transition btn btn-outline-danger"><i class="pe-7s-close-circle btn-icon-wrapper"> </i> Rejected </button>
              </div>
		   </div>
			</div>
			 </div> 
	   </div>     <!--ropdown-menu-xl rm-pointers dropdown-menu dropdown-menu-right--> 
		@endif
	 </div>
	</div>  <!-- end page title action -->
   </div>  <!-- end page title wrapper -->
  </div>  <!-- end app page title -->          
		   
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
		  
		  <form id="" class="" action="{{ route('cancel_p_return') }}" method="post">
			{{ csrf_field() }}
		   <div class="form-row">
            <div class="col-md-12">
             <div class="position-relative form-group">
			 <input type="hidden" value="{{request()->route('id')}}" id="route_id" name="route_id">
			  <label for="region_name" class="ml-2 font-weight-bold">Please Enter Rejection Reason </label>
			  <Textarea required maxlength="120" name="reason_name" id="reason_name"   placeholder=""  type="text" value="" class="form-control"></Textarea>
			  
			 </div>      <!--position-relative form-group-->
            </div>      <!--col-md-12-->
           </div> 
       	   
		   <!--form-row-->
		   								
		   <div class="form-row">
            <div class="col-md-5"></div> 
			
			<button href=" " id="submit"  class="mt-3 btn btn-primary btn-lg">Save</button>
										 
			<div class="col-md-0.5"></div>
			
			<a href=" " class="mt-3 btn btn-danger  btn-lg">Cancel</a>
			
		   </div>      <!--form-row-->
		  </form>	
		  </div>	       <!--container-->
                  <!--end  region form-->   										 
         </div>      <!--modal-body-->
        </div>      <!--modal-content-->
       </div>      <!--modal-dialog mt-5-->
      </div >      <!--modal fade mt-5-->
                   
			<!--end reson -->	

      <div class="container">
	   <div class="form-group row">
		<div class="col-md-4">										
         <div class="position-relative form-group">
            <label class="font-weight-bold ml-2" for="customer_name" class="">Order Type</label>
            <input maxlength="20" name="customer_name" id="customer_name" value="{{$order_type}}"  type="text" class="form-control" readonly>
         </div>       <!--position-relative form-group-->
        </div>

		<div class="col-md-4">
	   <div class="position-relative form-group">
		<label  class="font-weight-bold" for="customer_type" class=""> Return Number <i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		  <input required  type="text" id="" name="" class="form-control" autocomplete="off" value=" {{$get_data->purchase_return_code}}" readonly>
	     </div>     <!--position-relative form-group-->
	  </div>	

	  <div class="col-md-4">
	   <div class="position-relative form-group">
		<label  class="font-weight-bold" for="customer_type" class="">  Return Date<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		  <input required  type="" id="pu_return_date" name="pu_return_date" class="form-control" autocomplete="off"   value=" {{$row2}}" readonly>
	    </div>     <!--position-relative form-group-->
	  </div>	

				 
		@if($get_data->customer_type==2)
		    
        @endif
		 
		<div class="col-md-4"> 
         <div class="position-relative form-group">
            <label class="font-weight-bold ml-2" for="comment" class="">Warehouse</label>
            <input maxlength="20" name="comment" id="comment" value="{{ $get_data->warehouse_name}}"  type="text" class="form-control"  readonly>
         </div>      <!--position-relative form-group-->
        </div>
     
				
     @if($get_data->order_type == 2)	 
		 <div class="col-md-4"> 
            <div class="position-relative form-group">
            <label class="font-weight-bold ml-2" for="comment" class="">Supplier</label>
            <input maxlength="20" name="comment" id="comment" value="{{ $get_data->supplier_code}}-{{ $get_data->supplier_name}}"  type="text" class="form-control"  readonly>
         </div>      <!--position-relative form-group-->
        </div> 
		 
			<div class="col-md-4">										
	     <div class="position-relative form-group">
	        <label class="font-weight-bold ml-2" for="invoice_date" class="">Delivery Date</label>
		  <input maxlength="20" name="invoice_date" id="invoice_date" value="{{$row1}}" type="text" class="form-control"  readonly>
	     </div>      <!--position-relative form-group-->
        </div>  
	   @endif			
		 
	    @if($get_data->order_type == 1) 
		<div class="col-md-4"> 
            <div class="position-relative form-group">
            <label class="font-weight-bold ml-2" for="comment" class="">Supplier</label>
            <input maxlength="20" name="comment" id="comment" value="{{ $get_data->supplier_code}}-{{ $get_data->supplier_name}}"  type="text" class="form-control"  readonly>
         </div>      <!--position-relative form-group-->
        </div>

	   <div class="col-md-4">										
	     <div class="position-relative form-group">
	        <label class="font-weight-bold ml-2" for="invoice_date" class="">Delivery Date</label>
		  <input maxlength="20" name="invoice_date" id="invoice_date" value="{{$row1}}" type="text" class="form-control"  readonly>
	     </div>      <!--position-relative form-group-->
        </div>  
	@endif

	<div class="col-md-4">					
		 <div class="position-relative form-group">
		   <label class="font-weight-bold ml-2" for="comment" class="">Created By</label>
		    <input required maxlength="20" name="comment" id="comment" value="{{ $get_data->f_nam}}"  type="text" class="form-control"  readonly> 
	       </div>        <!--position-relative form-group-->
	     </div> 

		 @if($get_data->approved_by > 0) 
		 
         <div class="col-md-4">
          <div class="position-relative form-group">
           <label  class="font-weight-bold mb-2" for="expense_amt" class=""> Approved By</label>
           <input maxlength="8" name="expense_amt" id="expense_amt" value="{{$get_data->first_name}}"  type="text" class="form-control" autocomplete="off" readonly>
          </div>    <!--position-relative form-group--> 
         </div> 
         <div class="col-md-4">
          <div class="position-relative form-group">
           <label  class="font-weight-bold mb-2" for="expense_amt" class=""> Approved Date</label>
           <input maxlength="8" name="expense_amt" id="expense_amt" value="{{$row11}}"  type="text" class="form-control" autocomplete="off" readonly>
          </div>    <!--position-relative form-group--> 
         </div> 
		 
         @endif
    @if($get_data->cancel_by > 0)
	 
         <div class="col-md-4">
          <div class="position-relative form-group">
           <label  class="font-weight-bold mb-2" for="expense_amt" class=""> Rejected Reason</label>
           <input maxlength="8" name="expense_amt" id="expense_amt" value="{{$get_data->rejected_reason}}"  type="text" class="form-control" autocomplete="off" readonly>
          </div>    <!--position-relative form-group--> 
         </div> 

         <div class="col-md-4">
          <div class="position-relative form-group">
           <label  class="font-weight-bold mb-2" for="expense_amt" class=""> Cancel By</label>
           <input maxlength="8" name="expense_amt" id="expense_amt" value="{{$get_data->name}}"  type="text" class="form-control" autocomplete="off" readonly>
          </div>    <!--position-relative form-group--> 
         </div> 
         <div class="col-md-4">
          <div class="position-relative form-group">
           <label  class="font-weight-bold mb-2" for="expense_amt" class=""> Cancel Date</label>
           <input maxlength="8" name="expense_amt" id="expense_amt" value="{{$row22}}"  type="text" class="form-control" autocomplete="off" readonly>
          </div>    <!--position-relative form-group--> 
         </div> 
		 
    @endif
	<div class="col-md-4">					
		 <div class="position-relative form-group">
		   <label class="font-weight-bold ml-2" for="comment" class="">Remark</label>
		    <input required maxlength="20" name="comment" id="comment" value="{{ $get_data->remark}}"  type="text" class="form-control"  readonly> 
	       </div>        <!--position-relative form-group-->
	     </div> 

		 <div class="col-md-4">					
		 <div class="position-relative form-group">
		   <label class="font-weight-bold ml-2" for="comment" class="">Return Type</label>
		    <input required maxlength="20" name="comment" id="comment" value="{{$return_type_data}}"  type="text" class="form-control"  readonly> 
	       </div>        <!--position-relative form-group-->
	     </div> 
		 
	</div>         <!--form-group row-->

	 <div class="panel panel-footer" style="    overflow-x: auto; width: 100%;" >
		<table class="table   table-hover  table-bordered">
         <thead>
          <tr>
		   <th style="min-width:120px; text-align: left;">Material Code</th>
		   <th style="min-width:280px; text-align: left;">Material Name</th>
		   <th style="min-width:90px; text-align: left;">UOM</th>
		   <th style="min-width:90px; text-align: right;">Qty</th>
		   <th style="min-width:120px; text-align: right;">Unit Price</th>
		   <th style="min-width:130px; text-align: right;">Vat</th>
			<th style="min-width:130px; text-align: right;">Excise</th>   
		   <th style="min-width:130px; text-align: right;">Total</th>     
		  </tr>
	  
	     <tbody id="dynmic_row">
	     
	     @foreach($get_data_details as $details)

		 
		  <tr id="row_0">    
		   <td id="mitem_0" style="text-align:left;">
		    <label type="text" id="get_material_0" name="material_name[]" class="lget_material font-weight-bold ml-2 " required=""  readonly>{{$details->material_code}}
			</label>
		   </td>

		   <td id="mitem_0" style="text-align:left;">
		    <label type="text" id="get_material_0" name="material_name[]" class="lget_material font-weight-bold ml-2 " required=""  readonly>{{$details->material_name}}
			</label>
		   </td>

		   <td id="uitem_0" style="text-align:left;">
			<label  id="uom_0" name="uom[]" class="luom font-weight-bold ml-2 " readonly >{{$details->unit_notation}} </label>
		   </td>
									
		   <td id="qitem_0" style="text-align:right;">
			<label readonly  id="lqty_0" type="text" name="quantity[]" class="lquantity font-weight-bold ml-2 " required="">{{$details->quantity}}
			</label>
			 
		   </td>
									
		   <td id="pitem_0" style="text-align:right;">
			<label value=""  id="lprice_0" type="text" name="price[]" class="lprice font-weight-bold ml-2 "> {{number_format($details->unite_price,2)}}
			</label>
		   </td>
									
		   <td id="vitem_0" style="text-align:right;">
					<label  style="text-align: center;" value="" readonly id="vat_0" type="text" name="vat[]"class=" font-weight-bold ml-2 ">{{number_format($details->vat,2)}}</label></td>
					<td id="naitem_0" style="text-align:right;">
					<label  style="text-align: center;" value="" readonly id="net_amount_0" type="text" name="net_amount[]" class=" font-weight-bold ml-2 ">{{number_format($details->excise_amount,2)}}</label></td>
									
		   <td id="titem_0" style="text-align:right;">
		   <label  style="text-align: center;" value="" readonly id="vat_0" type="text" name="vat[]"class=" font-weight-bold ml-2 ">
			{{number_format($details->total,2)}}
		    </label>
		   </td>
		  </tr>
		  </tr>
		 @endforeach
		 </tbody>
	    </thead>
		 <tbody>
		  <tr></tr>
		 </tbody>
       </table>
       </div>

		
	   <div class="full-width-box">	
         <table class="table auto-width-table  table-bordered float-right">
				@php
				$space=" ";
				@endphp 
          <tr>
            <td  class="bg-faded"><strong class="float-left">Basic Amount:{{$space}}({{$get_data->currency_notation}})</strong></td>
            <td id="gross_amount_total"><span class="bg-white font-weight-bold ml-1 float-right">  {{number_format($get_data->total_gross,2)}}</span></td>
          </tr>
          <tr>
            <td class="bg-faded"><strong class="float-left">VAT Amount:{{$space}}({{$get_data->currency_notation}})</strong></td>
            <td id="vat_amount_total"><span class="bg-white font-weight-bold ml-1 float-right">  {{number_format($get_data->total_vat,2)}}</span></td>
          </tr> 
		  <tr>
            <td class="bg-faded"><strong class="float-left">Discount:{{$space}}({{$get_data->currency_notation}})</strong></td>
            <td class="bg-white font-weight-bold"> <span class="font-weight-bold ml-1 float-right" id="discount_amount_total"> {{number_format($get_data->total_discount,2)}}  </span></td>
          </tr> 
          <tr>
            <td class="bg-faded"><strong class="float-left">Excise: {{$space}}({{$get_data->currency_notation}})</strong></td>
            <td id="net_amount_total"><span class="bg-white font-weight-bold ml-1 float-right"> {{number_format($get_data->total_excise,2)}}</span></td>
          </tr>
		
          <tr>
            <td class="bg-faded"><strong class="float-left">Order Value:{{$space}}({{$get_data->currency_notation}})</strong></td>
            <td id="invoice_amount_total"><span class="bg-white font-weight-bold ml-1 float-right">  {{number_format($get_data->total_order_value,2)}}</span></td>
          </tr> 
          </table> 
		  </div>    <!--container-->
              <br><br>
     </div>     <!--card-body-->
    </div>     <!--main-card mb-3 card-->
   </div>      <!--tab-pane tabs-animation fade show active-->
  </div>       <!--tab-content-->
 </div>      <!--app-main__inner-->
    
    @include('theme_layout/footer')
         
</div>      <!--app-main__outer-->

<script>
   var jq = $.noConflict(); 
   jq(document).ready(function(){
			 jq("#back").click(function(){
				   window.history.back();
			   }) 
			
	  jq("#submit").click(function(){  
		var reason_name = jq('#reason_name').val(); 
        if(reason_name == null || reason_name == ''){
            Swal.fire({
				  icon: 'error',
				  title: 'Please Enter Rejection Reason !', 
				})
        }  
	});

			});
</script> 
   