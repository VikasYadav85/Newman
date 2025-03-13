@include('theme_layout/header')
@include('theme_layout/nav')

    @php 
	$inv_date=str_split($get_data->created_at,10);
    $row1 = date("d M Y g:i a", strtotime($get_data->invoice_date.' '.$inv_date[1])); 
    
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
	  
	 <div>Return Order   
	 </div>
	</div>
			
	<div class="page-title-actions"> 
	 <div class="d-inline-block dropdown">
	  <a id="back" class="mt-3 btn btn-primary btn-lg text-white"> 
	  <i class="fa fa-arrow-left fa-w-20 text-white"></i> Back</a>
	  @if($get_data->status=="pending")  
	  <div class="dropdown d-inline-block">
         <button style="margin: 24px 0px 0px 5px;
          padding: 6px;" type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 dropdown-toggle btn btn-primary">Action </button>
           <div style="margin: 0 0px 0px -260px;" tabindex="-1" role="menu" aria-hidden="true" class="dropdown-menu-lg dropdown-menu">
             <div class="dropdown-menu-header bg-primary">
                   <div class="dropdown-menu-header-inner bg-primary ">
                    <div class="menu-header-image" style="background-image: url('assets/images/dropdown-header/city2.jpg');"></div>
                    <div class="menu-header-content"><h5 class="menu-header-title">Stock Action</h5></div>
                   </div>
              </div>
               <div class="grid-menu grid-menu-3col">
                <div class="no-gutters row">
                  <div class="col-sm-6 col-xl-4">
					<a href="{{ URL::to('route_return_approval/'.$get_data->id)}}" id="approved" class="btn-icon-vertical btn-transition btn btn-outline-success"><i class="pe-7s-check btn-icon-wrapper"> </i>Approve</a>
					 </div>
					 <div class="col-sm-6 col-xl-4">
                    <button id="modified" class="btn-icon-vertical btn-transition btn btn-outline-warning"><i class="pe-7s-edit btn-icon-wrapper"> </i>Modify</button>
                  </div> 
                  <div class="col-sm-6 col-xl-4">
                   <button data-toggle="modal" data-target="#myModal" id="cancel" class="btn-icon-vertical btn-transition btn btn-outline-danger"><i class="pe-7s-close-circle btn-icon-wrapper"> </i> Rejected </button>
                  </div>
		       </div>
			  </div>
			 </div> 
	   </div>     <!--ropdown-menu-xl rm-pointers dropdown-menu dropdown-menu-right--> 
		@endif
	 </div>
	</div>     <!--page-title-actions--> 
   </div>     <!--page-title-wrapper--> 
  </div>      <!--app-page-title--> 
					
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
		  
		  <form id="" class="" action="{{ route('cancel_route_return') }}" method="post">
			{{ csrf_field() }}
		   <div class="form-row">
            <div class="col-md-12">
             <div class="position-relative form-group">
			 <input type="hidden" value="{{request()->route('id')}}" id="return_id" name="return_id">
			  <label for="region_name" class="ml-2 font-weight-bold">Please Enter Rejection Reason</label>
			  <Textarea maxlength="120" name="reason_name" id="reason_name" required placeholder="" type="text" value="" class="form-control"></Textarea>
			  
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
			 <label class="font-weight-bold ml-2" for="invoice_date" class="">Return Order No.</label> 
			 <input maxlength="20" name="invoice_date" id="invoice_date" value="{{$get_data->return_number}}"  type="text" class="form-control"  readonly>  
			 <input  maxlength="120" name="session_vat" id="session_vat"  type="hidden" class="form-control" value="{{Session::get('company_vat')}}" autocomplete="off" required>
		   </div>      <!--position-relative form-group-->
		  </div>
		  <div class="col-md-4">										
		  <div class="position-relative form-group">  
			 <label class="font-weight-bold ml-2" for="invoice_date" class="">Return Order Date</label> 
			 <input maxlength="20" name="invoice_date" id="invoice_date" value="{{$row1}}"  type="text" class="form-control"  readonly>  
		   </div>      <!--position-relative form-group-->
		  </div>
	   
		<div class="col-md-4">
		 <div class="position-relative form-group"> 
			<label class="font-weight-bold ml-2" for="customer_name" class="">Outlet Name </label> 
			<input maxlength="20" name="customer_name" id="customer_name" value="{{$get_data->customer_code}} - {{$get_data->customer_name}}"  type="text" class="form-control" readonly  >
	 	 </div>     <!--position-relative form-group-->
		</div>
											 
		<div class="col-md-4"> 
		  <div class="position-relative form-group">
		   <label class="font-weight-bold ml-2" for="route_id" class="">Warehouse</label> 
			  <input maxlength="20" name="route_id" id="route_code" value="{{$get_data->warehouse_name}}"  type="text" class="form-control" readonly  > 
		  </div>    <!--position-relative form-group-->
		 </div>
		 <div class="col-md-4"> 
		  <div class="position-relative form-group">
		      <label class="font-weight-bold ml-2" for="route_id" class="">Route</label> 
				<input maxlength="20" name="route_id" id="route_code" value="{{ $get_data->route_name}}"  type="text" class="form-control" readonly  >
		   </div>       <!--position-relative form-group-->
		 </div>  
		 
		  <div class="col-md-4"> 
		  <div class="position-relative form-group">
		     <label class="font-weight-bold ml-2" for="trading_name" class="">Salesman</label> 
		     <input maxlength="20" name="trading_name" id="trading_name" value="{{$get_data->salesman_name}} "  type="text" class="form-control"  readonly> 
	      </div>    <!--position-relative form-group-->
	     </div>
		  

		  <div class="col-md-4">					
		 <div class="position-relative form-group">
		   <label class="font-weight-bold ml-2" for="comment" class="">Created By</label>
		    <input required maxlength="20" name="comment" id="comment" value="{{ $get_data->first_name}}"  type="text" class="form-control"  readonly> 
	       </div>        <!--position-relative form-group-->
	     </div> 

		 @if($get_data->approved_by > 0) 
		 
         <div class="col-md-4">
          <div class="position-relative form-group">
           <label  class="font-weight-bold mb-2" for="expense_amt" class=""> Approved By</label>
           <input maxlength="8" name="expense_amt" id="expense_amt" value="{{$get_data->usname}}"  type="text" class="form-control" autocomplete="off" readonly>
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
           <input maxlength="8" name="expense_amt" id="expense_amt" value="{{$get_data->uname}}"  type="text" class="form-control" autocomplete="off" readonly>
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
		  <label for="status" class="ml-2 font-weight-bold">Vat Calculation<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i>
		  </label>
		   <input maxlength="20" name="" id="" value="{{$get_data->vat_flag == 1 ? 'With VAT' : 'Without VAT'}}"  type="text" class="form-control"  readonly>
		     <input  name="vat_flag" id="vat_flag"  type="hidden" class="form-control" value="{{$get_data->vat_flag}}"  required></div>
		  </div> 

		  <div class="col-md-4">										
		  <div class="position-relative form-group"> 
			 <label class="font-weight-bold ml-2" for="comment" class="">Remark*</label> 
			 <input required maxlength="20" name="comment" id="comment" value="{{ $get_data->remark}}"  type="text" class="form-control"  readonly> 
		  </div>      <!--position-relative form-group-->
		 </div>
		  
	    </div>        <!--form-group row--> 
		<div class="form-group row"> 
	     </div>    <!--form-group row--> 
	 
		 <section>             
      <div class="panel panel-footer" >
				<div class="panel panel-footer" style="overflow-x: auto; width: 100%;" >				   
		  <table class="table   table-hover  table-bordered" id="myTable">
		   <thead>
			<tr>
			 <th style="min-width:120px; text-align: left;">Material Code</th>
			 <th style="min-width:230px; text-align: left;">Material Name</th>
			 <th style="min-width:90px; text-align: left;">UOM</th>
			 <th style="min-width:90px; text-align: right;">Qty</th>
			 <th style="min-width:120px; text-align: right;">Unit Price</th>
			 {{--  <th style="min-width: 84px; text-align: center;">Vat</th>  --}}
			 
             <th style="min-width:130px; text-align: left;">Return Type</th>
			 <th style="min-width:150px; text-align: left;">Return Reason</th>
			 
			 <th style="min-width:130px; text-align: right;">Total</th>									
			</tr> 
			
		  <tbody id="dynmic_row">
	       @foreach($get_data_details as $details)
		   
		   <tr id="row_0">
		   
			<td id="mitem_0" style="text-align:left;"> 
			 <label type="text" id="get_material1_0" name="material_name1[]"class="  font-weight-bold ml-2 "  >{{$details->material_code}}
			 </label> 
			</td>

			<td id="mitem_0" style="text-align:left;"> 
			 <label type="text" id="get_material1_0" name="material_name1[]"class="  font-weight-bold ml-2 "  >{{$details->material_name}} 
			 </label> 
			</td>
			<td id="uitem_0" style="text-align:left;">
			 <label  id="uom_0" name="uom[]" class=" font-weight-bold ml-2 " >{{$details->unit_notation}}</label> 
			</td> 
			<td id="qitem_0" style="text-align:right;">
			 <label  value=""  id="qty1_0" type="text" name="quantity1[]" class=" font-weight-bold ml-2 " >{{$details->quantity}}</label>
			</td> 
			<td id="pitem_0" style="text-align:right;">
			 <label style="text-align: center;" value="" readonly id="price_0" type="text" name="price[]" class=" font-weight-bold ml-2 ">{{number_format($details->unite_price,2)}}</label>
			</td>
			{{--  <td id="vitem_1">
			<label  class="lvat1 font-weight-bold ml-2" id="lvat_1s" for="comment">{{$details->vat}}</label>
			<input value="{{$details->vat}}"  id="vat_1s" type="hidden" name="vat[]" class="form-control vats" autocomplete="off">
			<input autocomplete="off" value=""  id="isvat_1s" type="hidden" name="isvat1[]" class="form-control isvats" required=""> 
			<input value="{{$details->net_amount}}"  id="net_amount_1s" type="hidden" name="net_amount[]" class="form-control net_amounts" autocomplete="off">
		</td>  --}}
	
			<td id="rtitem_0" style="text-align:left;">
			
  			 <label  type="text" id="return_type" name="return_type[]" class="  font-weight-bold ml-2 "> 
			   @if($details->return_type >0)
			  @if($details->return_type==1)									  
			   Good Return
			   @else
			   Bad Return
			  @endif
			  @endif	
			 </label>
			 
			</td>  
								
			<td id="ritem_0" style="text-align:left;" > 
			 <label readonly id="resion" name="resion" class="lresion font-weight-bold ml-2 " ="">
			 {{$details->reason_name}} 
			 </label>
			</td> 
			<td id="titem_0" style="text-align:right;">
			 <label style="text-align: center;" value="" readonly id="total_0" type="text" name="total[]" class="  font-weight-bold ml-2 ">{{number_format($details->total,2)}}</label>
			 
			</td>
		   </tr>
			@endforeach 


			
			 
				<?php
				$total_amt = 0;  

				foreach($get_data_details as $get_data_detailss) {
					$total_amt += $get_data_detailss->total;  
				}
				 
				?>
		<tr>
		<td colspan="7" style="text-align:right;">
        
    </td>
    <td   style="text-align:right;">
        <label style="text-align: center;" class="font-weight-bold ml-2">Total</label>
    </td>
    <td style="text-align:right;">
        <label style="text-align: center;" class="font-weight-bold ml-2">{{ number_format($total_amt, 2) }}</label>
    </td>
</tr>

		  </tbody> 
		  </thead>
		 </table>
  </div>
				  <!--modify table table-->
			@php
			$j='';
			@endphp
			 
	  <div style="display:none" id="distributor_table" class="panel panel-footer">
	   <form id="material_form" action="{{ route('route_return_modified') }}" method="post"  onsubmit="return checkForms(this);"> 
	      {{ csrf_field() }}
	  	
	   <table class="table table-bordered" id="myTable1">
		<thead>
		<tr>
		 
		 <th style="min-width:330px; text-align: center;">Material</th>
		 <th style="min-width: 100px; text-align: center;">UOM</th>
		 <th style="min-width: 100px; text-align: center;">Qty</th>
		 <th style="text-align: center;">Unit Price</th> 
		 <!-- <th style="min-width: 84px; text-align: center;">Vat</th> -->
         <th style="text-align: center;">Return Type</th>
		 <th style="min-width: 150; text-align: left;">Return Reason</th>
		 
		 <th style="min-width: 120px; text-align: center;">Total</th>     
		 <th> </th>      
	   </tr>
		</thead> 			
		<tbody id="dynmic_row1"> 
			@foreach($get_data_details as $key=> $details)
			 			
		 <tr id="row_{{$key}}"   >
		   
		  <td style="width: 15%;" id="mitem_0" >
							  
			 <select  type="text" id="get_material_{{$key}}"  class="form-control get_material">
 
			 <option value=""></option>
								       
			@foreach($material as $material_name)
								       
			 <option {{$details->material_id==$material_name->id ? 'selected' : ''}} value ="{{$material_name->id}}">{{$material_name->material_code}} - {{$material_name->material_name}}
			 </option>
						         
			@endforeach
								
			 </select>
			  <input value="{{$key}}" id="increment" type="hidden" name="" class="form-control">
			  <input value="{{$details->material_id}}"  type="hidden" name="material_name[]" class="form-control">
 					
			</td>
 
		  <td id="uitem_{{$key}}" style="width: 10%;">
			<label readonly  id="uom_0" name="uom[]" class="lget_material font-weight-bold ml-2 ">{{$details->unit_notation}}</label>
			<input  value="{{$details->uom}}"  id="uom_{{$key}}" type="hidden" name="uom[]" class="form-control uom" autocomplete="off">
			<input type="hidden" value="{{request()->route('id')}}" id="return_id1" name="return_id1">
		  </td>		 
		  <td id="qitem_{{$key}}">
			<input value="{{$details->quantity}}" id="qty_{{$key}}" type="text" name="quantity[]" class="form-control quantity" autocomplete="off">
			 <input autocomplete="off" id="rowm_{{$key}}" type="hidden" name="rowm[]" value="{{$key}}" class="form-control rowm" required> 
			    
		  </td>
		  <td id="pitem_{{$key}}">
			<label  style="text-align:center;"  class="lprice font-weight-bold ml-2 " id="lprice_{{$key}}" for="comment">   {{number_format($details->unite_price,2)}} 
			 </label>
			<input  value="{{$details->unite_price}}"  id="price_{{$key}}" type="hidden" name="price[]" class="form-control price" autocomplete="off">
		   <input autocomplete="off" value="{{$details->base_qty}}"  id="packing_size_{{$key}}" type="hidden" name="packing_size[]" class="form-control packing_size">
		   <input value="{{$details->vat}}"  id="vat_1{{$key}}" type="hidden" name="vat[]" class="form-control vat" autocomplete="off">
			<input autocomplete="off" value="{{Session::get('company_vat')}}"  id="isvat_1{{$key}}" type="hidden" name="isvat[]" class="form-control isvat" required=""> 
			<input value="{{$details->net_amount}}"  id="net_amount_1{{$key}}" type="hidden" name="net_amount[]" class="form-control net_amount" autocomplete="off">
			   </td> 
 

			   <td style="width: 15%;" id="rtitem_{{$key}}"> 
		          <select type="text" id="return_type_{{$key}}" name="return_type[]" class="form-control" required="">
		           <option value=""></option>									
		           <option {{$details->return_type ==1? 'selected':''}} value="1">Good Return</option>
		           <option {{$details->return_type ==2? 'selected':''}} value="2">Bad Return</option>
		           </select>
		         </td>
					
		         <td style="width: 15%;" id="ritem_{{$key}}">
		          <select type="text" id="resion_type_{{$key}}" name="resion[]" class="form-control"> 
							    
				  @foreach($reason as $details1)
							     
					<option {{$details->resion == $details1->id ? 'selected' : '' }} value ="{{$details1->id}}"> {{$details1->reasion_type}}
					</option>
							 
				  @endforeach
							 
				 </select>
		         </td>
		  <td id="titem_{{$key}}">
			<label   class="ltotal font-weight-bold ml-2 " id="ltotal_{{$key}}" for="comment">  {{number_format($details->total,2)}}   </label>
			<input value="{{$details->total}}"  id="total_{{$key}}" type="hidden" name="total[]" class="form-control total" autocomplete="off">
			<input value="{{$details->gross_total}}" id="gross_{{$key}}" type="hidden" name="gross[]" class="form-control gross" autocomplete="off">
          </td>
			
		  <td>
			<button type="button" class="btn btn-danger font-weight-bold" onclick="deleteRow(this,{{$key}})">
			<i class="fa fa-trash" aria-hidden="true" ></i>
			</button>
		  </td>
	     </tr>
	       
			@php
			$j=$key;
			@endphp
			@endforeach		
			 
		</tbody>
	   </table>
		
		<td>
		 <button type="button" class="btn btn-primary font-weight-bold text-white addRow">
		 <i class="fa fa-plus  text-white " aria-hidden="true"></i> 
		    ADD
		 </button>
		</td>
		  
		   <input value="{{$j}}" id="inc" type="hidden" name="" class="form-control">
            <input value="{{$get_data->total_gross}}" id="gross_amount_totali" type="hidden" name="gross_amount_totali" class="form-control" autocomplete="off">
			<input value="{{$get_data->total_invoice_value}}" id="price_amount_totali" type="hidden" name="price_amount_totali" class="form-control" autocomplete="off">
			<input value="{{$get_data->total_vat}}" id="vat_amount_totali" type="hidden" name="vat_amount_totali" class="form-control " autocomplete="off">
			<input value="{{$get_data->net_total_amount}}" id="net_amount_totali" type="hidden" name="net_amount_totali" class="form-control " autocomplete="off">	
			<input  autocomplete="off" value="{{$get_data->total_invoice_value}}" id="invoice_amount_totali" type="hidden" name="invoice_amount_totali" class="form-control ">	

		<br><br>
         <table class="table  table-bordered float-right mobile_side" style="width: 50%;">
		    @php
			$space=" ";
			@endphp 
			<tr>
	   
		<td  class="bg-faded">
			<strong class="float-left">Gross Amount:{{$space}}({{$login_user->currency_notation}})</strong>
		</td>
		<td id="" class="bg-white font-weight-bold ml">   
			<span  class="font-weight-bold ml-1 float-right " id="gross_amount_total">{{number_format($get_data->total_gross,2)}}</span>
		</td>

	   </tr>
	   <tr id="tr_vat">
		 <td  class="bg-faded text-left">
		 <strong>VAT Amount: {{$space}} ({{$login_user->currency_notation}})</strong>
		 </td>
		 		            
		 <td id="" class="bg-white font-weight-bold text-right"> 
		    <span class="font-weight-bold"  id="vat_amount_total">{{number_format($get_data->total_vat,2)}}</span>
		 </td>
		 </tr>

		 <tr id="tr_net">
		 <td class="bg-faded text-left">
		   	<strong>Net Amount:{{$space}}  ({{$login_user->currency_notation}})</strong>
		 </td>
				            
		 <td id="" class="bg-white font-weight-bold text-right"> 
		    <span class="font-weight-bold" id="net_amount_total">{{number_format($get_data->net_total_amount,2)}}</span>
		 </td>
		 </tr>

		  <tr>
			<td class="bg-faded">
			 <strong class="float-left">Return Total:{{$space}}({{$get_data->currency_notation}})</strong>
			</td>
			<td id="invoice_amount_total" class="bg-white font-weight-bold text-right"><span class="bg-white font-weight-bold ml-1 float-right">  {{number_format($get_data->total_invoice_value,2)}}</span></td>
		  </tr>    
		 </table> 

	  <div class="full-width-box text-center">	   
		   <button id="submit" class="mt-3 btn btn-primary btn-lg btnsubmit" name="btnsubmit">Save</button>
	  </div> 
	 
	    </form>     
	     
	    </form>		
      </div>      <!--panel panel-footer-->
		<!--end modify table table--> 
	</section>  
	
      </div>    <!--container-->
	<br><br>
	 </div>   <!--card-body-->
	</div>    <!--main-card mb-3 card--> 
   </div>    <!--tab-pane tabs-animation fade show active-->
  </div>     <!--tab-content-->
 </div>     <!--app-main__inner-->
 
	@include('theme_layout/footer') 
</div>     <!--app-main__outer-->
<script>
    var companyVat = {{ Session::get('company_vat') }};
</script>
<script>
  var jq = $.noConflict();
  
function checkForms(form)
			{ 
			// alert("11111");
				var fqty=0;
	               jq('.is_g_qty').each(function() {
                      var count_g_qty=jq(this).val()-0;
			          fqty+=count_g_qty;
			 
                     });
				
					 if(parseInt(fqty)<=0)
                     { 
						
						form.btnsubmit.disabled = true; 
				        return true;
					 }else{
						Swal.fire({
							icon: 'error',
							title: 'Material Is Out Of Stock!',
							})
						 
						return false;

					 }
			}

 
      function checkForm(id)
			{ 
            
				var finalqty=0;
	               jq('.is_greatter_qty').each(function() {
                      var count_greatter_qty=jq(this).val()-0;
			          finalqty+=count_greatter_qty;
			 
                     });

					 if(parseInt(finalqty)<=0)
                     {
						location.replace("{{ URL('get_approved/') }}"+"/"+id);
						
					 }else{
						Swal.fire({
							icon: 'error',
							title: 'Material Is Out Of Stock!',
							})
							
						 
						return false;

					 }
			}    
    
     jq(document).ready(function(){ 
	    jq("#back").click(function(){
		   window.history.back();
	     })
	   
	 $('.get_material').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	 
		var vat_flag = $('#vat_flag').val();
		 $('#vat_flag_store').val(vat_flag);
		
	 
		if(vat_flag == '1') {
			$('#session_vat').val(companyVat);
		} else {
			$('#session_vat').val(0);
		}
			$("#vat_flag").prop('disabled', true);  
	 
<!--Trading Center-->
	 
		jq('#cancel').on('click',function(){
				var cancel=jq('#return_id').val();
				
		});

		jq('#modified').on('click',function(){
			
			   var modified=jq('#return_id').val();
				 
				 jq('#myTable').hide();
				 jq('#distributor_table').show();
		});

		jq('#submit').on('click',function(){
			  var cancel=jq('#return_id').val();
			   var reson_name=jq('#reson_name').val();
			
				 get_cancel(reson_name,cancel);
		});

		
		
		
		function get_cancel(reson,cancel)
		{

				jq.ajax({
				url: "{{ URL('get_cancel_load/') }}" +"/" + reson+'/'+cancel,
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

<!--row calculation-->
/* jq('tbody').delegate('.quantity,.price','keyup',function(){
var gst=18;
var per=100;
var tr=jq(this).parent().parent();
var quantity=tr.find('.quantity').val();

if(quantity=='')
{
reset_value();
function reset_value(){

tr.find('.total').val('');
tr.find('.gross').val('');
tr.find('.vat').val('');
tr.find('.net_amount').val('');
tr.find('.ltotal').text('');

}

} */


<!--row calculation  and stock availble-->
jq('tbody').delegate('.quantity','focusout',function(){
			 
		var gst=0;
		var per=100;
		var tr=jq(this).parent().parent();
		var quantity=tr.find('.quantity').val();
		var begpacking_size1=tr.find('.begpacking_size').val();
		var uom_id=tr.find('.uom').val();
        var material_id=tr.find('.get_material').val();
        var value=tr.find('.rowm').val();

		if(quantity==''){
		
		reset_value();
		function reset_value(){

				tr.find('.total').val('');
				tr.find('.gross').val('');
				tr.find('.vat').val('');
				tr.find('.net_amount').val('');
				tr.find('.ltotal').text('');
				tr.find('.lprice').text('');
				tr.find('.packing_size').val(0);
				tr.find('.lvat').text('');
				var warehouse1_id =  jq('#warehouse_stock_id').val();	
				 var packing_size=tr.find('.packing_size').val();	   
		    	check_availbl_stocks(warehouse1_id,uom_id,material_id,value,packing_size);
		}
		}
		
		else{
			var isvat=tr.find('.isvat').val();
		    var isexcise=tr.find('.isexcise').val();
		
			if(isvat==1){
			   gst = jq('#session_vat').val();
			}
		
			if(isexcise!=0){
			   exc=isexcise;
			}

			var price=tr.find('.price').val();
			const options = { 
				minimumFractionDigits: 2,
				maximumFractionDigits: 2 
				};
		    const formatted = Number(price).toLocaleString('en', options);
		    tr.find('.lprice').text(formatted);
		    var actual_alt_packing_size=(quantity*begpacking_size1);

		<!--calculate vat for setting in input-->
		
			//var vat1=Math.trunc(vat);
			var total=(quantity*price);
			var gross=(quantity*price);
			var vat_gst=0;
		    var vat_gst= $('#session_vat').val();
			var vat=(total*vat_gst/per);
			tr.find('.total').val(total);
			tr.find('.gross').val(total);
			tr.find('.vat').val(vat);
			tr.find('.packing_size').val(actual_alt_packing_size);

        //   var gross_value1 = gross.toLocaleString(
		// 	  undefined, 
		// 	  { minimumFractionDigits: 2 }
		// 	  );  

			      var vat_value1 = vat.toLocaleString(
					undefined, 
					{ minimumFractionDigits: 2 }
					);
					//   tr.find('.vat').text(vat_value1);
					//   $(this).closest("tr").find('.vat').val(vat_value1);


			  var total_value1 = total.toLocaleString(
			  undefined, 
			  { minimumFractionDigits: 2 }
			  );
            tr.find('.ltotal').text(total_value1);

      <!--getting stored vat-->

		var get_vat=tr.find('.vat').val();
		var net_amount=(total-get_vat);
		tr.find('.net_amount').val(net_amount);
			var warehouse1_id =  jq('#warehouse_stock_id').val();	
			var packing_size=tr.find('.packing_size').val();	   
		    check_availbl_stocks(warehouse1_id,uom_id,material_id,value,packing_size);
		  }

		calculate();   
		});

  function calculate(){
			 var ftotal=0;
			 var fgross=0;
			 var fprice=0;
			 var fnet_total=0;
			 var fvat=0;
	
   
<!-- total calculation-->
        setTimeout(function(){
                        
                  jq('.total').each(function() {
                  var total=jq(this).val()-0;
			      ftotal+=total;
			 
                     });
                  var total_value = ftotal.toLocaleString(
 
                     undefined, 
                     { minimumFractionDigits: 2 }
                    );
                   document.getElementById("invoice_amount_total").innerHTML  = total_value;
				   document.getElementById("invoice_amount_totali").value = ftotal;
                   
               }, 200);

			   <!-- vat total-->
   setTimeout(function(){
   jq('.vat').each(function() {
   var vat_total=jq(this).val()-0;
  
   fvat+=vat_total;
	});
	 var vat_value = fvat.toLocaleString(
     undefined, 
     { minimumFractionDigits: 2 });
	 
     document.getElementById("vat_amount_total").innerHTML  = vat_value;
     document.getElementById("vat_amount_totali").value = fvat;
     }, 200);

	 <!-- net total-->
	   setTimeout(function(){
       jq('.net_amount').each(function() {
       var net_total=jq(this).val()-0;
       fnet_total+=net_total;
		});
	   var net_total_value = fnet_total.toLocaleString(
       undefined, 
       { minimumFractionDigits: 2 });
	  
       document.getElementById("net_amount_total").innerHTML  = net_total_value;
       document.getElementById("net_amount_totali").value = fnet_total;
       }, 200);
				
	   
<!-- gross total-->
		   setTimeout(function(){
                        
                   jq('.gross').each(function() {
                   var gross_total=jq(this).val()-0;
				    
			       fgross+=gross_total;
			 
                     });
                    var gross_value = fgross.toLocaleString(
 
                     undefined, 
                     { minimumFractionDigits: 2 }
                      );
					 
                   document.getElementById("gross_amount_total").innerHTML  = gross_value;
				   document.getElementById("gross_amount_totali").value = fgross;
           
                }, 200);     

<!-- price total-->
		   setTimeout(function(){
                        
                   jq('.price').each(function() {
                   var price_total=jq(this).val()-0;
			       fprice+=price_total;
			 
                     });
					 var ftotalprice = fprice.toLocaleString(
						undefined, 
						{ minimumFractionDigits: 2 });
                //    document.getElementById("price_amount_total").innerHTML  = ftotalprice;
				   document.getElementById("price_amount_totali").value = fprice;
           
                }, 200);  				
    } 

    

		
	<!-- reset value-->


	<!--total calculation-->


	<!--end calculation -->
	<!--add row -->
	inc1 =  jq('#inc').val();

	var i=inc1;

	jq('.addRow').on('click',function(){
		i++;
		addRow(i);
		 
	});

	jq('#get_material_0').change(function(){
		var material_id1 = jq('#get_material_0').val();

		var row=0;
		reset_value1(row);
						
		calculate(); 
		get_material_details(material_id1,row);

		setTimeout(function(){
			var uom_id = jq('#uom_0').val();
			get_material_price(uom_id,material_id1,row);
			get_material_alt_packing_size(uom_id,material_id1,row);

		}, 1000);

	});


	jq('#uom_0').change(function(){
		var row=0;
		var uom_id = jq('#uom_0').val();
		var route_id = jq('#route_id').val();
		var material_id = jq('#get_material_0').val();
		reset_value1(row);
		calculate(); 
	 
	get_material_price(uom_id,material_id,row,route_id);
	get_material_alt_packing_size(uom_id,material_id,row);

	});

<!--getting return type-->
   
   jq('#return_type_0').change(function(){
		 var return_type =  jq('#return_type_0').val();
	      var row=0;
		  get_resion(return_type,row);
     });

	function addRow(value)
	{
		var tr='<tr id="row_'+value+'">'+
		'<td style="width: 15%;" id="mitem_"><select type="text" id="get_material_'+value+'" name="material_name[]" class="form-control get_material" required=""></td>'+

		'<td id="uitem_'+value+'" style="width: 10%;"><select type="text" id="uom_'+value+'" name="uom[]" class="form-control uom"><option value=""></option></select> </td>'+

		'<td id="qitem_'+value+'"><input autocomplete="off" type="text" value="" id="qty_'+value+'" name="quantity[]" class="form-control quantity" required="" onkeypress="return /^-?[0-9]*$/.test(this.value+event.key)"><input autocomplete="off" id="rowm_'+value+'" type="hidden" name="rowm[]" value="'+value+'" class="form-control rowm" required=""> <input autocomplete="off" id="is_g_qty_'+value+'" type="hidden" name="is_g_qty[]" value="0" class="form-control is_g_qty"></td>'+

		'<td id="pitem_'+value+'"><label    class="lprice font-weight-bold ml-2 " id="lprice_'+value+'" for="comment">     </label><input autocomplete="off" readonly type="hidden" value="" id="price_'+value+'" name="price[]" class="form-control price"> <input autocomplete="off" readonly type="hidden" value="" id="packing_size_'+value+'" name="packing_size[]" class="form-control packing_size"> <input autocomplete="off" readonly type="hidden" value="" id="begpacking_size_'+value+'" name="begpacking_size[]" class="form-control begpacking_size"><input readonly type="hidden" value="" id="vat_'+value+'" name="vat[]" class="form-control vat" autocomplete="off" required=""> <input autocomplete="off" readonly type="hidden" value="'+companyVat+'" id="isvat_'+value+'" name="isvat[]" class="form-control isvat" required=""><input readonly type="hidden" value="" id="net_amount_'+value+'" name="net_amount[]" autocomplete="off" class="form-control net_amount"></td>'+
		
		' <td style="width: 15%;" id="rtitem_'+value+'"><select type="text" id="return_type_'+value+'" name="return_type[]" class="form-control" required=""><option value=""></option><option value="1">Good Return</option> <option value="2">Bad Rtuen</option></select></td>'+
		'<td style="width: 15%;" id="ritem_'+value+'"><select type="text" id="resion_type_'+value+'" name="resion[]" class="form-control" required=""> <option value=""></option></select></td>'+
				
		' <td id="titem_'+value+'"><label   class="ltotal font-weight-bold ml-2 " id="ltotal_'+value+'" for="comment">     </label><input autocomplete="off" readonly type="hidden" value="" id="total_'+value+'" name="total[]" class="form-control total"><input value="" id="gross_'+value+'" type="hidden" name="gross[]" autocomplete="off" class="form-control gross"> </td>'+
        
		' <td><button type="button" class="btn btn-danger font-weight-bold " onclick="deleteRow(this,'+value+')"><i class="fa fa-trash" aria-hidden="true" ></i></button></td>'+
		'</tr>';
	   jq('#dynmic_row1').append(tr);

         get_material(value);
	    
	$('#get_material_'+value+'').change(function(){
		 
		var material_id = jq('#get_material_'+value+'').val();
		var route_id = jq('#route_id').val();
		get_material_details(material_id,value);
        
		setTimeout(function(){
			var uom_id = jq('#uom_'+value+'').val();

			reset_value1(value);
			calculate();
			get_material_price(uom_id,material_id,value,route_id);
			get_material_alt_packing_size(uom_id,material_id,value);

		}, 1000);
 
	});

	$('#uom_'+value+'').change(function(){
		var route_id = jq('#route_id').val();
		var uom_id = jq('#uom_'+value+'').val();
		var material_id = jq('#get_material_'+value+'').val();
	 
		reset_value1(value);
		calculate();
		get_material_price(uom_id,material_id,value,route_id);
		get_material_alt_packing_size(uom_id,material_id,value);

	});

        jq('#return_type_'+value+'').change(function(){
		    var return_type =  jq('#return_type_'+value+'').val();
		    get_resion(return_type,value);
		 });

  };
<!--end add row -->
<!--get_material_uom-->
	function get_material_details(material_id1,row)
	 {
	
		jq.ajax({
		url: "{{ URL('get_material_detailsUom_route_return/') }}"+"/" +material_id1+'/'+row,
		type:"GET",

		success:function(respons)
		 {
			if(respons)
			{
			  jq('#uom_'+row+'').html(respons);
			}

		 }
		});
	 }

 <!-- reseting Value-->
    	 function reset_value1(row){
		        document.getElementById('price_'+row+'').value ='';
		    
		        document.getElementById('total_'+row+'').value ='';
		     
		        document.getElementById('qty_'+row+'').value ='';
		       
		     
		        <!--for lebel-->
				document.getElementById('lprice_'+row+'').innerHTML='';
		       
		        document.getElementById('ltotal_'+row+'').innerHTML='';
				
		     }

			 <!--get_resion-->
	function get_resion(get_resion,row){
	     		 
		 jq.ajax({
		      url: "{{ URL('get_resion/') }}"+"/" +get_resion,
              type:"GET",
              
          success:function(respons){
          
            if(respons){
			
				jq('#resion_type_'+row+'').html(respons);
			}
         
          }
       });
     }
<!--get_material_price-->
function get_material_price(uom_id1,material_id1,row,route_id)
{

jq.ajax({
url: "{{ URL('get_material_price11') }}"+"/" +uom_id1+'/'+material_id1+'/'+route_id,
type:"GET",

success:function(respons)
{
if(respons)
{

// document.getElementById('price_'+row+'').value =respons;
//  document.getElementById('lprice_'+row+'').innerHTML  = new Intl.NumberFormat('en-IN', { minimumFractionDigits: 2 }).format(respons);

var price_result=respons.split("-");
// console.log(price_result);
document.getElementById('price_'+row+'').value =price_result[0];
document.getElementById('pricing_plan'+row+'').value =price_result[1];

}

}
});
}

function get_material_alt_packing_size(uom_id1,material_id1,row){
			
		 jq.ajax({
		      url: "{{ URL('get_load_material_alt_packing_size/') }}"+"/" +uom_id1+'/'+material_id1,       
              type:"GET",
              
          success:function(respons){
          
            if(respons)
			{	
		         
				 document.getElementById('packing_size_'+row+'').value =respons;
				 document.getElementById('begpacking_size_'+row+'').value =respons;
			}
          }
       });
     }

<!--get_material_name-->
	 function get_material(value)
	   {

			jq.ajax({
			url: "{{ URL('get_material1/') }}",
			type:"GET",

			success:function(respons)
			{
			  if(respons)
				{
				jq('#get_material_'+value+'').html(respons); 
				$('#get_material_'+value+'').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	            $('#get_material_'+value+'')[0].sumo.reload();
			    }

			}
			});
		}

    function check_availbl_stocks(warehouse1_id,uom_id1,material_id1,row,quantity){
				    // console.log(warehouse1_id+','+uom_id1+','+material_id1+','+row,quantity);
				jq.ajax({
				url: "{{ URL('check_availbl_stocks/') }}"+"/" +warehouse1_id+'/'+uom_id1+'/'+material_id1,       
				type:"GET",
				
			success:function(respons){
			
				if(respons)
				{
					if(parseInt(quantity)>parseInt(respons)) 
					{
						document.getElementById('row_'+row+'').style.border = "1px solid #e9ecef";
						//get_material_price(warehouse1_id,uom_id1,material_id1,row); 
						jq('#is_g_qty'+row+'').val(0);
					}	
				}
			  }
	    	});
		}
		
  /* <!-- Deleting row-->
function deleteRow(r,row) {

if(row==0){
alert("you can not remove first row");
}
else{

var i = r.parentNode.parentNode.rowIndex;
document.getElementById("myTable1").deleteRow(i);
}
calculate();
} */
<!-- Deleting row-->
		function deleteRow(r,row) {

		

		var i = r.parentNode.parentNode.rowIndex;
document.getElementById("myTable1").deleteRow(i);

calculate();
		} 
 
</script>
<script>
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