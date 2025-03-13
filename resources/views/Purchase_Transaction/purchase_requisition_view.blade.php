@include('theme_layout/header')
@include('theme_layout/nav')

	@php
	$row1 = date("d-m-Y ", strtotime($get_data->requisition_date));
	$row2 = date("d-m-Y ", strtotime($get_data->required_date));

	$row11 = date("d M Y H:i:s", strtotime($get_data->approved_date));
	$row22 = date("d M Y H:i:s ", strtotime($get_data->cancel_date));
	@endphp
	
	<style>
			@media only screen and (max-width:480px) {
				.mobile_side
				{
					width: 50% !important;
                    margin-left:60% !important;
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

.toggle.ios, .toggle-on.ios, .toggle-off.ios { border-radius: 20px;  }
  .toggle.ios .toggle-handle { border-radius: 20px; }
  .toggle.btn.btn-light {
     min-width: 130px;
     min-height: 37px; 
}
.toggle.btn.btn-default {
     min-width: 130px;
     min-height: 37px; 
}
.toggle.btn.btn-primary {
     min-width: 130px;
     min-height: 37px; 
}
		</style>					
<div class="app-main__outer">
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
    <div class="page-title-heading">
      
     <div>Purchase Requisition View
     </div>
    </div>        <!--page-title-heading-->
		
	<div class="page-title-actions"> 
     <div class="d-inline-block dropdown">
	  <a id="back" class="mt-3 btn btn-primary btn-lg text-white">
	  <i class="fa fa-arrow-left fa-w-20 text-white"></i> Back</a>
	   <!-- start in apprval-->	
	  @if($get_data->status=="Pending") 
	   
	   <div class="dropdown d-inline-block">
		  <button style="margin: 24px 0px 0px 5px;
		   padding: 6px;" type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 dropdown-toggle btn btn-primary">Action </button>
			<div   class="dropdown-menu dropdown">
			 <div class="grid-menu grid-menu-3col">
				 <div class="no-gutters row">
				   <div class="col-sm-6 col-xl-6">
			  
					<a href="{{ URL::to('p_requisition_approval/'.$get_data->id)}}" id="approved" class="btn-icon-vertical btn-transition btn btn-outline-success"><i class="pe-7s-check btn-icon-wrapper"> </i>Approve</a>
					 </div>
					 
           <div class="col-sm-6 col-xl-6">
              <button data-toggle="modal" data-target="#myModal" id="cancel" class="btn-icon-vertical btn-transition btn btn-outline-danger"><i class="pe-7s-close-circle btn-icon-wrapper"> </i> Rejected </button>
              </div>
		   </div>
			</div>
			 </div> 
	   </div>     <!--ropdown-menu-xl rm-pointers dropdown-menu dropdown-menu-right--> 
		@endif
		 <!-- End in apprval-->	
	 </div>
	</div>         <!--page-title-actions-->
   </div>        <!--page-title-wrapper-->
  </div>          <!--app-page-title-->
					
  <div class="tab-content">
   <div class=" tabs-animation fade show active" id="tab-content-0" role="tabpanel">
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
		  
		  <form id="" class="" action="{{ route('cancel_p_requisitions') }}" method="post">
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
 
	  
   <!--start reson-->					
   <div class="modal fade mt-5"  id="myModal_id" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel_id" aria-hidden="true" >
    <div class="modal-dialog mt-5 "  role="document">
     <div class="modal-content " >
      <div class="modal-header">
       
       <h5 class="modal-title" id="exampleModalLabel_id">Selection</h5>
   <button type="button" class="close" data-dismiss="modal" aria-label="Close">
         <span aria-hidden="true">&times;</span>
       </button>
      
  </div>     
  
  <div class="modal-body" id="">                
   <div class="container" id="region_body_id">
   
   <form id="" class="" action="" method="post">
   {{ csrf_field() }}
    <div class="form-row">
         <div class="col-md-12">
          <div class="position-relative form-group">
    <input type="hidden" value="{{request()->route('id')}}" id="route_id" name="route_id">
     <label for="region_name" class="ml-2 font-weight-bold">Please Select  </label>
     <Textarea required maxlength="120" name="reason_name" id="reason_name"   placeholder=""  type="text" value="" class="form-control"></Textarea>
     
    </div>      
         </div>      
        </div> 
    <div class="form-row">
         <div class="col-md-5"></div> 
   
   <button href=" " id="submit"  class="mt-3 btn btn-primary btn-lg">Save</button>
                  
   <div class="col-md-0.5"></div>
   
   <a href=" " class="mt-3 btn btn-danger  btn-lg">Cancel</a>
   
    </div>     
   </form>	
  </div>	       <!--container-->
  <!--end  region form-->   										 
</div>      <!--modal-body-->

</div>      <!--modal-content-->
</div>      <!--modal-dialog mt-5-->
</div > 
	                
			<!--end reson -->	
	  <div class="container">  
	  
  <div class="form-group row">		   
	  <input  maxlength="120"  name="pricing_plan_applied" id="pricing_plan_applied"  type="hidden" class="form-control" value="" autocomplete="off" required>
     <div class="col-md-4">
	   <div class="position-relative form-group">
		<label  class="font-weight-bold" for="customer_type" class=""> Requisition Number: </label>
		  <input type="text" id="" name="" class="form-control" value="{{$get_data->purchase_requisition_number}}" autocomplete="off" readonly >
		  <input type="hidden" id="requestion_id" name="requestion_id" class="form-control" value="{{$get_data->id}}" >
	    </div>     <!--position-relative form-group-->
	  </div>
	  
	  <div class="col-md-4">
	   <div class="position-relative form-group">
		<label  class="font-weight-bold" for="customer_type" class=""> Requisition Date: </label>
		  <input readonly  type="" id="requisition_date" value="{{$row1}}" name="requisition_date" class="form-control" autocomplete="off"  >
	    </div>     <!--position-relative form-group-->
	  </div>	
	    
	   <div class="col-md-4">
		<div class="position-relative form-group">
		 
		   <label  class="font-weight-bold ml-2" for="outlet" class=""> Department 
		   </label>		   
		   	 <input readonly  type="" id="requisition_date" value="{{$get_data->names}}" name="requisition_date" class="form-control" autocomplete="off">
		</div>       <!--position-relative form-group-->
	   </div> 

	   <div class="col-md-4">
		<div class="position-relative form-group">
		    <label  class="font-weight-bold ml-2" for="outlet" class=""> Cost Center 
		    </label>		   
		   	 <input readonly  type="" id="requisition_date" value="{{$get_data->cost_center_code}} - {{$get_data->cost_center_name}}" name="requisition_date" class="form-control" autocomplete="off">
		</div>       <!--position-relative form-group-->
	   </div>

	    <div class="col-md-4">
	   <div class="position-relative form-group">
		<label  class="font-weight-bold" for="customer_type" class=""> Required Date: </label>
	     <input readonly  type="" id="requisition_date" value="{{$row2}}" name="requisition_date" class="form-control" autocomplete="off">
	    </div>     <!--position-relative form-group-->
	  </div>	

	  <div class="col-md-4">
		<div class="position-relative form-group">		 
		   <label  class="font-weight-bold ml-2" for="outlet" class=""> Warehouse 
		   </label>		   
		    <input readonly  type="" id="requisition_date" value="{{$get_data->warehouse_name}}" name="requisition_date" class="form-control" autocomplete="off">
		</div>       <!--position-relative form-group-->
	   </div> 
	@if($get_data->department=='1')
		 <div class="col-md-4" >
		<div class="position-relative form-group">		 
		   <label  class="font-weight-bold ml-2" for="outlet" class=""> Project 
		   </label>		   
		       <input readonly  type="" id="requisition_date" value="{{$get_data->project_no}} - {{$get_data->project_description}}" name="requisition_date" class="form-control" autocomplete="off">
		</div>       <!--position-relative form-group-->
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
           <label  class="font-weight-bold mb-2" for="expense_amt" class=""> Rejected By</label>
           <input maxlength="8" name="expense_amt" id="expense_amt" value="{{$get_data->name}}"  type="text" class="form-control" autocomplete="off" readonly>
          </div>    <!--position-relative form-group--> 
         </div> 
         <div class="col-md-4">
          <div class="position-relative form-group">
           <label  class="font-weight-bold mb-2" for="expense_amt" class=""> Rejected Date</label>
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
		   <label class="font-weight-bold ml-2" for="comment" class="">Status</label>
		    <input required maxlength="20" name="comment" id="comment" value="{{ $get_data->status}}"  type="text" class="form-control"  readonly> 
	       </div>        <!--position-relative form-group-->
	     </div> 
	</div> 
	  
	   <div class="mb-3 card">
	     <div class="card-header card-header-tab-animation">
           <ul class="nav nav-tabs nav-fill mb-3" id="ex2-tabs" role="tablist">
            <li class="nav-item active"><a data-toggle="tab" id="ex2-tab-1" href="#tab-eg115-1" class="nav-link active" aria-controls="tab-eg115-1"> <b>Purchase Requisition </b></a></li>
			<li class="nav-item"><a data-toggle="tab" id="ex2-tab-2" href="#tab-eg115-2" class="nav-link" aria-controls="tab-eg115-2"><b>Quatation Overview</b></a></li>
		   </ul>
          </div><!--card-header card-header-tab-animation-->
			      
			<div class="card-body">
			<div class="tab-content">
			
		 <!--tab-pane active--> 
		
	    <div class="tab-pane fade show active" id="tab-eg115-1" role="tabpanel" aria-labelledby="ex2-tab-1">
		<div class="panel panel-footer" style="    overflow-x: auto; width: 100%;" >
		<table class="table   table-hover  table-bordered">
		 <thead>
		 <tr>		 
		   <th id="" style="width:70; text-align: center;">Material Code</th>
		    <th id="" style="width:390; text-align: center;">Material Name</th>
		   <th  id="" style="width: 120px; text-align: center;">UOM</th> 
		   <th style="width:120px; text-align: center;">Unit Price</th> 
		   <th style="text-align: center; width:160px;">Available Qty</th>  
		   <th style="width: 160px; text-align: center;">Required Qty</th> 
		         
		 </tr>
		 <tbody id="dynmic_row">
	  
	        @foreach($get_data_details as $details)
		  
				<tr id="row_0">
					<td id="mitem_0" style="text-align:left;"> 
					<label type="text" id="get_material_0" name="material_name[]" class=" font-weight-bold ml-2 ">{{$details->mat_code}}
					</label> 
					</td>
					<td id="mitem_0" style="text-align:left;"> 
					<label type="text" id="get_material_0" name="material_name[]" class=" font-weight-bold ml-2 ">{{$details->material_name}} 
					</label> 
					</td>
					<td id="uitem_0"  style="text-align:left;" style="width: 13%;">
					<label  id="uom_0" name="uom[]" class=" font-weight-bold ml-2 " >{{$details->unit_notation}} </label> 
					</td> 
					<td id="qitem_0" style="text-align:right;">
					<label  value=""  id="qty_0" type="text" name="quantity[]" class=" font-weight-bold ml-2 ">{{number_format($details->unite_price,2)}} </label>
					</td> 
					<td id="pitem_0" style="text-align:right;">
					<label style="text-align: center;" value="" readonly id="price_0" type="text" name="price[]"class=" font-weight-bold ml-2 ">{{number_format($details->requisition_qty)}} </label></td>
					<td id="pitem_0" style="text-align:right;">
					<label style="text-align: center;" value="" readonly id="price_0" type="text" name="price[]"class=" font-weight-bold ml-2 ">{{number_format($details->purchase_qty)}} </label></td>
				 
				</tr>
				
			@endforeach 
	 	  </tbody> 
         </thead>
        </table>
	   </div>
	  </div> 

	  <div class="tab-pane fade" id="tab-eg115-2" role="tabpanel" aria-labelledby="ex2-tab-2">
		  @if(count($get_quatation)==0) 
		   <center><div class="error  text-danger"  > There Is No Purchase Quatation Against This Purchase Requisition</div></center>
          @else	  
		  @foreach($get_quatation as $key=> $pqdetails)  
		  
		 <h5>
		 <div class="toggle-container">

			<bold>  RFQ No  -  {{$pqdetails->purchase_quatation_no}}</bold> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
			<bold>  RFQ Date  -  {{ date_format(date_create($pqdetails->created_at), 'd M Y ') }}  </bold>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
			<bold>  Supplier  -  {{$pqdetails->supplier_name}}  </bold>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
            @if($get_data->rfq_id)
               <input id="toggle_event_{{$key}}" class="toggle_event" type="checkbox" data-toggle="toggle" data-on="Selected" data-off="Select" {{($get_data->rfq_id==$pqdetails->id) ? 'checked' :''}} value="{{$get_data->toggle_id}}" disabled>
				<input id="console-event_{{$key}}" class="console-event" type="hidden" name="console-event" value=""> 
				<input id="rfq_id_{{$key}}" class="rfq_id" type="hidden" name="rfq_id" value=""> 
		    @else
				<input id="toggle_event_{{$key}}" class="toggle_event" type="checkbox" data-toggle="toggle" data-on="Selected" data-off="Select">
				<input id="console-event_{{$key}}" class="console-event" type="hidden" name="console-event" value=""> 
				<input id="rfq_id_{{$key}}" class="rfq_id" type="hidden" name="rfq_id" value="{{$pqdetails->id}}"> 
			@endif
			</div>

         </h5>   
              
		 <div class="panel panel-footer" style="    overflow-x: auto; width: 100%;" >
		 <table class="table   table-hover  table-bordered"> 
		   <thead> 
		     <tr>
			 <th style="min-width:120px; text-align: left;">Material Code</th>
			 <th style="min-width:240px; text-align: left;">Material Name</th>
			 <th style="min-width:80px; text-align: right;">UOM</th>  
			 <th style="min-width:80px; text-align: right;">PR Qty</th>  
			 <th style="min-width:90px; text-align: right;">Unit Price</th> 
			 <th style="min-width:100px; text-align: center;">Lead Time</th> 
		     <th style="min-width: 90px; text-align: center;">Total</th>                  
			</tr> 
		  <tbody>
		   		@php 
				$get_quatation_details =DB::table('tbl_purchase_quatation_details')
				->leftJoin('tbl_material_master', 'tbl_purchase_quatation_details.material_id', '=', 'tbl_material_master.id')
				->leftJoin('tbl_unit_of_measurement', 'tbl_purchase_quatation_details.uom', '=', 'tbl_unit_of_measurement.id')
				->select('tbl_purchase_quatation_details.*','tbl_material_master.material_name', 'tbl_material_master.material_code as mat_code','tbl_unit_of_measurement.unit_notation')
				->where('tbl_purchase_quatation_details.header_id', '=', $pqdetails->id)->get()->all();
				@endphp
        @foreach($get_quatation_details as $key1 =>  $subdetails)  
			 
		@php
	   $row_date = date("d-m-Y ", strtotime($subdetails->lead_time));	 
	   @endphp
		   <tr> 
            <td style="text-align:left;">  
			 <label type="text" id="material_name" name="material_name" class="font-weight-bold ml-2"  >{{$subdetails->mat_code}} 
			 </label>   
			</td>

			<td style="text-align:left;">  
			 <label type="text" id="material_name" name="material_name" class="font-weight-bold ml-2"  >
			  {{$subdetails->material_name}} 
			 </label>   
			</td>
			<td style="text-align:left;">  
			 <label type="text" id="material_name" name="material_name" class="font-weight-bold ml-2"  >
			  {{$subdetails->unit_notation}} 
			 </label>   
			</td>
			 <td style="text-align:right;" style="width: 15%;" id="ritem_0" > 
			 <label readonly id="resion" name="order_qty" class="lresion font-weight-bold ml-2 " ="">
			 {{$subdetails->pr_qty}}
			 </label>
			</td> 
            <td style="text-align:right;">
			 <label  value=""  id="qty_0" type="text" name="quantity" class=" font-weight-bold ml-2 " >  {{number_format($subdetails->unite_price,2)}}</label>
			</td>  
			 <td style="text-align:right;"> 
			 <label type="text" id="amount" name="pending_qty"class="  font-weight-bold ml-2 "  > {{$row_date}}
			 </label> 
			</td> 
			<td style="text-align:right;"> 
			 <label type="text" id="amount" name="pending_qty"class="  font-weight-bold ml-2 "  > {{number_format($subdetails->total,2)}}
			 </label> 
			</td> 
           </tr> 
		   @endforeach 		

               	   
		  </tbody>  
		   </thead>
		   </table>
		   </div>
		   <div class="full-width-box mobile_side">	
         <table class="table auto-width-table  table-bordered float-right  ">
				@php
				$space=" ";
				@endphp 
          <tr>
            <td  class="bg-faded"><strong class="float-left">Basic Amount:{{$space}}({{$pqdetails->currency_notation}})</strong></td>
            <td id="gross_amount_total"><span class="bg-white font-weight-bold ml-1 float-right">  {{number_format($pqdetails->total_gross,2)}}</span></td>
          </tr>
          <tr>
            <td class="bg-faded"><strong class="float-left">VAT Amount:{{$space}}({{$pqdetails->currency_notation}})</strong></td>
            <td id="vat_amount_total"><span class="bg-white font-weight-bold ml-1 float-right">  {{number_format($pqdetails->total_vat,2)}}</span></td>
          </tr> 
		  
          <tr>
            <td class="bg-faded"><strong class="float-left">Order Value:{{$space}}({{$pqdetails->currency_notation}})</strong></td>
            <td id="invoice_amount_total"><span class="bg-white font-weight-bold ml-1 float-right">  {{number_format($pqdetails->total_invoice_value,2)}}</span></td>
          </tr> 
          </table> 
		  </div>
		  @endforeach  
		  
		   @endif
		 </div>
		 
     </div> 
    </div> 	  <!--container-->
	 <br><br>
    </div>        <!--card-body-->
	 
		  
        </div> 
	   </div> 
	  </div> 	  <!--container-->
	 <br><br>
    </div>        <!--card-body-->
   </div>        <!--main-card mb-3 card-->
  </div>        <!--tab-pane tabs-animation fade show active-->
 </div>        <!--tab-content-->
</div>        <!--app-main__inner-->
 
 @include('theme_layout/footer')
 
</div>     <!--app-main__outer--> 
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<!-- <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script> -->

<link rel="stylesheet" href="https://gitcdn.github.io/bootstrap-toggle/2.2.2/css/bootstrap-toggle.min.css">
<script src="https://gitcdn.github.io/bootstrap-toggle/2.2.2/js/bootstrap-toggle.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
<link rel="stylesheet" href="{{ asset('public/css/projectoverview.css') }}">

<script>
    jQuery.noConflict();
    jQuery(document).ready(function ($) {

          $('.toggle_event').on('change', function () {
			  var currentToggle = $(this);
			   var rfq_id = currentToggle.closest('.toggle-container').find('.rfq_id').val();
 
			Swal.fire({
				icon: 'success',
				title: 'Are You Sure You Want To Select It?',
				showConfirmButton: true,
				showCancelButton: true,
				confirmButtonText: 'Yes',
				cancelButtonText: 'No',
                cancelButtonColor: '#d33', 
			}).then((result) => {
				 
				if (result.value === true)
				 {
                    var toggleValue = currentToggle.prop('checked') ? '0' : '1';
                    $('.console-event').val(toggleValue);
					
					var requestion_id = $('#requestion_id').val();
				 
                     $.ajax({
                       url:"{{URL('update_details_quation_toggle')}}"+"/"+requestion_id+"/"+toggleValue+"/"+rfq_id,
					   type:'GET',
					   success:function(response)
					    {
							 
							if(response.success===true){
								    Swal.fire({
			                            icon: 'success',
										title: 'RFQ Details Update Successful',
										showConfirmButton: false,
										timer: 2000
										});
										setTimeout(function(){
								          location.replace("{{ URL('purchase_requisition_list/') }}");
						             }, 1000); 
							}
							else{
								Swal.fire({
			                    icon: 'warning',
								title: 'Something Went Wrong Please Try Again',
								showConfirmButton: false,
								timer: 4000
								})
								setTimeout(function(){
								          location.replace("{{ URL('purchase_requisition_list/') }}");
						             }, 1000);
							}
						}
					 });

                    $('.toggle_event').bootstrapToggle('disable');
                    Swal.close();
                 }
				else if (result.dismiss === Swal.DismissReason.cancel)
				 {
                    $('.toggle_event').bootstrapToggle('enable');
					currentToggle.bootstrapToggle('off');
					currentToggle.closest('.toggle.btn.btn-primary').removeClass('btn-primary').addClass('btn-light off');
					Swal.close();
                 }
			});

			
        });
 
    });
</script>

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
  
	      jq('#ex2-tab-1').css({
              'background-color': 'initial',
              'color': 'initial'
          });

          jq('#ex2-tab-2').css({
              'background-color': '#001b2b',
              'color': 'white'
          });

		  jq('#ex2-tabs a').on('click', function (e) {
              e.preventDefault();
 
              jq('#ex2-tabs a').removeClass('active').css({
                  'background-color': '#001b2b',
                  'color': 'white'
              });
 
              jq(this).addClass('active').css({
                  'background-color': 'initial',
                  'color': 'initial'
              });
              jq('.tab-pane').removeClass('show');
              jq(jq(this).attr('href')).addClass('show');
			 
          });


	});
 
</script> 
 
