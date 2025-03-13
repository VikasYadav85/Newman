@include('theme_layout/header')
@include('theme_layout/nav')
 
  @php 
	$inv_date=str_split($get_data->created_at,10);
    $row1 = date("d M Y g:i A", strtotime($get_data->order_date.' '.$inv_date[1])); 
    $row2 = date("d M Y g:i A", strtotime($get_data->created_at)); 
    @endphp
	@php
	$row11 = date("d M Y H:i:s", strtotime($get_data->approved_date));
	$row22 = date("d M Y H:i:s ", strtotime($get_data->cancel_date));
	$row3 = date("d M Y H:i:s ", strtotime($get_data->reverse_date));
	$dl_confirmation_timestamp = date("d M Y H:i:s ", strtotime($get_data->dl_confirmation_timestamp));
  @endphp

<div class="app-main__outer">
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper"> 
	<div class="page-title-heading"> 
	     
	 <div>Route Dispatch</div>    
	</div>     <!--page-title-heading-->
	    
	<div class="page-title-actions"> 
	 <div class="d-inline-block dropdown">
	  <a  href="{{route('route_delivery_list')}}" class="mt-3 btn btn-primary btn-lg text-white"> 
		<i class="fa fa-arrow-left fa-w-20 text-white"></i> Back</a> 
		@if($get_data->status=="pending")
	   <div class="dropdown d-inline-block">
		  <button style="margin: 24px 0px 0px 5px;
		   padding: 6px;" type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 dropdown-toggle btn btn-primary">Action </button>
			<div   class="dropdown-menu dropdown">
			 
			 <div class="grid-menu grid-menu-3col">
				 <div class="no-gutters row">
				   <div class="col-sm-6 col-xl-6"> 
					<a href="{{ URL::to('route_delivery_approval/'.$get_data->id)}}" id="approved" class="btn-icon-vertical btn-transition btn btn-outline-success"><i class="pe-7s-check btn-icon-wrapper"> </i>Approve</a>
					 </div> 
             <div class="col-sm-6 col-xl-6">
              <button data-toggle="modal" data-target="#myModal" id="cancel" class="btn-icon-vertical btn-transition btn btn-outline-danger"><i class="pe-7s-close-circle btn-icon-wrapper"> </i> Rejected </button>
            </div>
		   </div>
	      </div> 
	     </div> 
	    </div>     <!--ropdown-menu-xl rm-pointers dropdown-menu dropdown-menu-right--> 
	   @endif 
	   
	   @if($user_id=="1") 
	   @if($get_data->status=="approved" && $get_data->reverse_flag=="0") 
	   <div class="dropdown d-inline-block">
		  <button style="margin: 24px 0px 0px 5px;
		   padding: 6px;" type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 mr-2 dropdown-toggle btn btn-primary">Action </button>
			<div   class="dropdown-menu dropdown"> 
			@if($get_data->is_invoice=="0") 
			<div class="grid-menu grid-menu-3col">
			  <div class="no-gutters row"> 
                <div class="col-sm-6 col-xl-12">
				  <button data-toggle="modal" data-target="#myModal_reverse" id="cancel" class="btn-icon-vertical btn-transition btn btn-outline-success"><i class="pe-7s-check btn-icon-wrapper"> </i>Reverse</button>
              </div>
		     </div>
			  </div>
			 @else
			  <div class="grid-menu grid-menu-3col">
			  <div class="no-gutters row"> 
                <div class="col-sm-6 col-xl-12">
				  <button id="invice_done" class="btn-icon-vertical btn-transition btn btn-outline-success"><i class="pe-7s-check btn-icon-wrapper"> </i>Reverse</button>
              </div>
		     </div>
			  </div>
			  @endif 
			 </div> 
	   </div>     <!--ropdown-menu-xl rm-pointers dropdown-menu dropdown-menu-right--> 
		@endif
		@endif
	 </div>
	</div>  <!-- end page title actions --> 
   </div> <!-- end page title heading -->
  </div>  <!-- end page title wrapper -->            
		 
  <div class="tab-content">
   <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
	<div class="main-card mb-3 card">
	 <div class="card-body">
	 
	  <!--start reson-->					
	  <div class="modal fade mt-5"  id="myModal_reverse" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" >
       <div class="modal-dialog mt-5 "  role="document">
        <div class="modal-content " >
         <div class="modal-header"> 
          <h5 class="modal-title" id="exampleModalLabel">Reverse Reason</h5>
		  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button> 
		 </div>      <!--modal-header--> 
		 <div class="modal-body" id=""> 
									   <!--start region form--> 
		  <div class="container" id="region_body_id"> 
		  <form id="" class="" action="{{ route('route_delivery_reverse') }}" method="post">
			{{ csrf_field() }}
		   <div class="form-row">
            <div class="col-md-12">
             <div class="position-relative form-group">
			 <input type="hidden" value="{{request()->route('id')}}" id="reverse_id" name="reverse_id">
			  <label for="region_name" class="ml-2 font-weight-bold">Write Reason For Reverse</label>
			  <Textarea maxlength="120" name="reverse_reason_name" id="reverse_reason_name" required placeholder="" type="text" value="" class="form-control"></Textarea>
			   </div>      <!--position-relative form-group-->
            </div>      <!--col-md-12-->
           </div>  
		   <!--form-row--> 			
		   <div class="form-row">
            <div class="col-md-5"></div>  
			<button href=" " id="submits"  class="mt-3 btn btn-primary btn-lg">Save</button> 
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
		  <form id="" class="" action="{{ route('cancel_route_delivery') }}" method="post">
			{{ csrf_field() }}
		   <div class="form-row">  
            <div class="col-md-12">
             <div class="position-relative form-group">
			 <input type="hidden" value="{{request()->route('id')}}" id="route_id" name="route_id">
			  <label for="region_name" class="ml-2 font-weight-bold">Write Reason For Rejection</label>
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
			<label class="font-weight-bold ml-2" for="customer_name" class="">Order Type</label>
		  <input maxlength="20" name="customer_name" id="customer_name" value="{{$get_data->order_type == '1' ? 'Route Order - Delivery' : 'Route - Return - Delivery'}}"  type="text" class="form-control" readonly>
		 </div>     <!--position-relative form-group-->
		</div>

		<div class="col-md-4"> 
		 <div class="position-relative form-group">
			<label class="font-weight-bold ml-2" for="invoice_date" class="">Delivery Number</label>
			<input maxlength="20" name="invoice_date" id="invoice_date" value="{{$get_data->route_delivery_number}}" type="text" class="form-control"  readonly>
	     </div>      <!--position-relative form-group-->
	    </div>

		<div class="col-md-4"> 
		 <div class="position-relative form-group">
			<label class="font-weight-bold ml-2" for="invoice_date" class="">Delivery Salesman</label>
			<input maxlength="20" name="salesman" id="salesman" value="{{$get_data->salesman_code}}-{{$get_data->salesman_name}}" type="text" class="form-control"  readonly>
	     </div>      <!--position-relative form-group-->
	    </div>
		   
		   <div class="col-md-4"> 
			<div class="position-relative form-group">
			   <label class="font-weight-bold ml-2" for="invoice_date" class="">Delivery Date</label>
			   <input maxlength="20" name="invoice_date" id="invoice_date" value="{{$row1}}" type="text" class="form-control"  readonly>
			</div>      <!--position-relative form-group-->
		   </div>
		  
		 <div class="col-md-4"> 
		 <div class="position-relative form-group">
			<label class="font-weight-bold ml-2" for="customer_name" class="">Outlet Name</label>
			<input maxlength="20" name="customer_name" id="customer_name" value="{{$get_data->customer_code}} - {{$get_data->customer_name}}" type="text" class="form-control" readonly>
		 </div>     <!--position-relative form-group-->
		</div>
		 		
		<div class="col-md-4"> 
		 <div class="position-relative form-group">
			<label class="font-weight-bold ml-2" for="comment" class="">Warehouse</label>
			<input maxlength="20" name="comment" id="comment" value="{{ $get_data->warehouse_code}} - {{ $get_data->warehouse_name}}" type="text" class="form-control" readonly>
		 </div>     <!--position-relative form-group-->
		</div> 
		    
		
		<div class="col-md-4"> 
		 <div class="position-relative form-group">
			<label class="font-weight-bold ml-2" for="invoice_date" class="">Esitmated Delivery Date</label>
			<input maxlength="20" name="invoice_date" id="invoice_date" value="{{$row2}}" type="text" class="form-control"  readonly>
	     </div>      <!--position-relative form-group-->
	    </div>

		<div class="col-md-4"> 
		 <div class="position-relative form-group">
			<label class="font-weight-bold ml-2" for="invoice_date" class="">Order Number</label>
			<input maxlength="20" name="invoice_date" id="invoice_date" value="{{$get_data->order_number}}" type="text" class="form-control"  readonly>
	     </div>      <!--position-relative form-group-->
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

	@if($get_data->reverse_by > 0)	 
	 <div class="col-md-4">
	  <div class="position-relative form-group">
	   <label  class="font-weight-bold mb-2" for="expense_amt" class=""> Reverse Reason</label>
	   <input maxlength="8" name="expense_amt" id="expense_amt" value="{{$get_data->reverse_resoan}}"  type="text" class="form-control" autocomplete="off" readonly>
	  </div>    <!--position-relative form-group--> 
	 </div> 

	 <div class="col-md-4">
	  <div class="position-relative form-group">
	   <label  class="font-weight-bold mb-2" for="expense_amt" class=""> Reverse By</label>
	   <input maxlength="8" name="expense_amt" id="expense_amt" value="{{$get_data->reverse_uname}}"  type="text" class="form-control" autocomplete="off" readonly>
	  </div>    <!--position-relative form-group--> 
	 </div> 
	 <div class="col-md-4">
	  <div class="position-relative form-group">
	   <label  class="font-weight-bold mb-2" for="expense_amt" class=""> Reverse Date</label>
	   <input maxlength="8" name="expense_amt" id="expense_amt" value="{{$row3}}"  type="text" class="form-control" autocomplete="off" readonly>
	  </div>    <!--position-relative form-group--> 
	 </div> 	 
    @endif
	
	  @if($dl_confirmation_timestamp!='')
	  
		<div class="col-md-4">
		<div class="position-relative form-group">
		<label  class="font-weight-bold mb-2" for="expense_amt" class=""> Delivery Confirmation Date</label>
		<input maxlength="8" name="expense_amt" id="expense_amt" value="{{$dl_confirmation_timestamp}}"  type="text" class="form-control" autocomplete="off" readonly>
		</div>    <!--position-relative form-group--> 
		</div> 	
	  
	   @endif  

	   </div>     <!--form-group row-->

	   <div class="form-group row"> 
	   @if($get_data->sign!='')
			 
				<div class="col-md-4">
				<div class="position-relative form-group"> 
				<label for="" class="ml-2 font-weight-bold">Signature</label> 
					<a href="{{asset('public/images/salesmanload_sign/'.($get_data->sign))}}" data-lightbox="mygallery">
					<img src="{{asset('public/images/salesmanload_sign/'.($get_data->sign))}}" height="50px;" width="50px;" /></a> 
				</div>      <!--position-relative form-group-->   
			</div> 	
		 
		@endif  

	   @if($get_data->clicked_photo!='')
	  
		 <div class="col-md-4">
		<div class="position-relative form-group"> 
		<label for="" class="ml-2 font-weight-bold">Delivery Evidence</label> 
	        <a href="{{asset('public/images/salesmanload_sign/'.($get_data->clicked_photo))}}" data-lightbox="mygallery">
			<img src="{{asset('public/images/salesmanload_sign/'.($get_data->clicked_photo))}}" height="50px;" width="50px;" /></a> 
	      </div>      <!--position-relative form-group-->   
	     </div> 	
		 
		@endif  
 
	</div> 
	      
	   <div class="mb-3 card">
	     <div class="card-header card-header-tab-animation">
           <ul class="nav nav-justified">
            <li class="nav-item active"> 
			 <a data-toggle="tab" href="#tab-eg115-1" class="nav-link active"> Details </a></li>
            <li class="nav-item">
			 <a data-toggle="tab" href="#tab-eg115-2" class="nav-link">History Details</a></li>
           </ul>
         </div><!--card-header card-header-tab-animation-->
		 <div class="card-body">
		 <div class="tab-content">
		<div class="tab-pane active" id="tab-eg115-1" role="tabpanel">

		@if($get_data->order_type == '1') 
          <div class="panel panel-footer" style="overflow-x: auto; width: 100%;">
		  <table class="table table-hover table-bordered">
		   <thead>
			<tr>
				<th style="min-width:150px; text-align: left;">Material Code </th>
				<th style="min-width:360px; text-align: left;">Material Name</th>
				<th style="min-width: 80px; text-align: center;">Available Stock (Pcs)</th>
                <th style="min-width:90px; text-align: left;">UOM</th>
				<th style="min-width:90px; text-align: right;">Qty</th>
				<th style="min-width:130px; text-align: right;">Unit Price</th>
				<th style="min-width:130px; text-align: right;">Discount</th>
				<th style="min-width:140px; text-align: right;">Vat Amount</th>
				<th style="min-width:150px; text-align: right;">Net Amount</th>
				<th style="min-width:150px; text-align: right;">Basic Amount</th>
				<th style="min-width:140px; text-align: right;">Total (Vat Incl)</th>     
			</tr>
	                            
		 <tbody id="dynmic_row">
		 <input type="hidden" value="{{$get_data->warehouse_id}}" id="warehouse_stock_id" >
		   @php
			 $material_wise_total = array();
	    	@endphp
		  @foreach($get_data_details as $key =>$details)
		  @php
			  
			  $altpacksize1=$details->base_qty;
			  $altpacksize12=$details->base_qty*$details->quantity;
			 @endphp	
			 <?php 
					  $stock_av=0;
					  if(isset($material_wise_total[$details->material_id]))
					   {
						  $material_wise_total[$details->material_id] += $altpacksize1 ;
					   }
					  else
					   {
						  $material_wise_total[$details->material_id] = $altpacksize1 ;
					   }

					 // checking availble stock
					 $stock_check = DB::table('tbl_warehouse_stock') ->select('tbl_warehouse_stock.qty')->where('warehouse_id','=',$get_data->warehouse_id)->where('material_id','=',$details->material_id)
					 ->get()->first();
			 
					 $avalblestock=0;
					  $style= '';
					   if(is_object($stock_check))
					    {
						  $stock_av=$stock_check->qty ;
						 if($stock_check->qty >= $material_wise_total[$details->material_id])
						  {
							 $avalblestock=0;
							   $style= '';
						  }
					     else
						  {
							 $avalblestock=1;
							 $style= $avalblestock? 'solid red':'1px solid #e9ecef';
						  }   
                        }
					   else
					    {
						    $avalblestock=1;
						    $style= $avalblestock? 'solid red':'1px solid #e9ecef';
 
					    }
                        
				     ?>		

		    <tr id="row_{{$key}}" style="border:{{$style}}">
			
			<td id="mitem_{{$key}}" style="text-align:left;" >
			 <label type="text" id="get_material_{{$key}}" name="material_name[]" class="lget_material font-weight-bold ml-2" value ="" required="" readonly>{{$details->material_code}} 
			 </label>
			 
			</td>

			<td id="mitem_{{$key}}" style="text-align:left;" >
			 <label type="text" id="get_material_{{$key}}" name="material_name[]" class="lget_material font-weight-bold ml-2" value ="" required="" readonly>{{$details->material_name}} 
			 </label>
			</td>
			
			<td id="avail_{{$key}}">
			 <label  style="text-align:center;"  class=" font-weight-bold ml-2 " id="avail_qty_{{$key}}" for="comment">{{$stock_av>0 ? number_format($stock_av):'0'}} </label>
			 <input value="{{$altpacksize1}}"  type="hidden" name="altpacksize1[]" class="form-control altpacksize1">
			 <input value="{{$altpacksize12}}"  type="hidden" name="altpacksize12[]" class="form-control altpacksize12">

			</td>

			<td id="uitem_{{$key}}" style="text-align:left;" >
			 <label  id="uom_{{$key}}" name="uom[]" class=" font-weight-bold ml-2" readonly>{{$details->unit_notation}}</label>
			</td>
			 
		    <td id="qitem_{{$key}}" style="text-align:right;">
		     <label readonly value=""  id="qty_{{$key}}" type="text" name="quantity[]" class=" font-weight-bold ml-2" required="">{{$details->quantity}}
		     </label>
		    </td>
		
		    <td id="pitem_{{$key}}" style="text-align:right;">
		     <label value="" readonly id="price_{{$key}}" type="text" name="price[]" class=" font-weight-bold ml-2">{{number_format($details->unite_price,2)}}
		      </label>
		    </td>
		
			<td id="ditem_{{$key}}" style="text-align:right;">
			 <label value="" readonly id="discount_{{$key}}" type="text" name="discount[]" class=" font-weight-bold ml-2">{{number_format($details->discount,2)}}
			 </label>
			</td>
			
			<td id="vitem_{{$key}}" style="text-align:right;">
			 <label value="" readonly id="vat_{{$key}}" type="text" name="vat[]" class=" font-weight-bold ml-2" required="">{{number_format($details->vat,2)}}
			 </label>
			</td>
			 
			<td id="naitem_{{$key}}" style="text-align:right;">
			 <label value="" readonly id="net_amount_{{$key}}" type="text" name="net_amount[]" class=" font-weight-bold ml-2 net_amount">{{number_format($details->net_amount,2)}}
			 </label>
			</td>

			<td id="basic_{{$key}}" style="text-align:right;">
			 <label value="" readonly id="net_amount_{{$key}}" type="text" name="gross[]" class=" font-weight-bold ml-2 gross">{{number_format($details->gross_total,2)}}
			 </label>
			</td>
			
			<td id="titem_{{$key}}" style="text-align:right;">
			 <label value="" readonly id="total_{{$key}}" type="text" name="total[]" class=" font-weight-bold ml-2 total">{{number_format($details->total,2)}}
			 </label>
			</td>
	
	        </tr>
			</tr>
				   
		   @endforeach
			
		  </tbody>
	     </thead>
        </table>
      </div>
     <table class="table  table-bordered float-right mobile-size"  style="width:50%;">
		
		@php
		$space=" ";
		@endphp

		<tr>
			<td  class="bg-faded">
				<strong class="float-left">Total Amount:{{$space}}({{$get_data->currency_notation}})</strong>
			</td>
			
			<td id="gross_amount_total"><span class="bg-white font-weight-bold float-right">
			     {{number_format($get_data->footer_total,2)}}</span>
			</td>
			</tr>

			<tr>
			<td  class="bg-faded">
				<strong class="float-left">Basic Amount:{{$space}}({{$get_data->currency_notation}})</strong>
			</td>
			
			<td id="gross_amount_total"><span class="bg-white font-weight-bold float-right">
			     {{number_format($get_data->total_gross,2)}}</span>
			</td>
			</tr>
			<tr>
			<td class="bg-faded">
				<strong class="float-left">Discount:{{$space}}({{$get_data->currency_notation}})</strong>
			</td>
			
			<td class="bg-white font-weight-bold"><span class="font-weight-bold float-right" id="discount_amount_total">
				  {{number_format($get_data->total_discount,2)}}
				 </span>
			</td>
			</tr>   
			<tr>
			<td class="bg-faded">
				<strong class="float-left">Net Amount:{{$space}}({{$get_data->currency_notation}})</strong>
			</td>
			
			<td id="net_amount_total"><span class="bg-white font-weight-bold float-right">  {{number_format($get_data->net_total_amount,2)}}</span>
			</td>
			</tr>
			<tr>
			<td class="bg-faded">
			<strong class="float-left">VAT Amount:{{$space}}({{$get_data->currency_notation}})</strong>
			</td>
		
			<td id="vat_amount_total"><span class="bg-white font-weight-bold float-right">
			  {{number_format($get_data->total_vat,2)}}</span>
			</td>
			</tr>
	 			
							
			<tr>
			<td class="bg-faded">
				<strong class="float-left">Gross Total:{{$space}}({{$get_data->currency_notation}})</strong>
			</td>
			
			<td id="invoice_amount_totali"><span class="bg-white font-weight-bold float-right">
				  {{number_format($get_data->total_order_value,2)}}</span>
			</td>
			</tr>
					    
		</table>
		 

	    @else
		 
	  <div class="panel panel-footer" style="overflow-x: auto; width: 100%;" >		
		<table class="table   table-hover  table-bordered mobile-size">
	     <thead >
		  <tr>
			<th style="min-width:150px; text-align: center;">Material Code</th>
			<th style="min-width:280px; text-align: center;">Material Name</th>
			<th style="min-width:150px; text-align: center;">UOM</th>
			<th style="min-width:120px; text-align: center;">Qty</th>
			<th style="min-width:150px; text-align: center;">Unit Price</th>
			<th style="min-width:150px; text-align: center;">Return Type</th>
			<th style="min-width:180px; text-align: center;">Return Reason</th>
			<th style="min-width:180px; text-align: center;">Total</th>     
		  </tr>

		 <tbody id="dynmic_row">
	    @foreach($get_data_details as $details)
		
		  <tr id="row_0">
		  
			<td id="mitem_0" >
			 <label type="text" id="get_material_0" name="material_name[]" class="lget_material font-weight-bold ml-2" readonly>
			 <option value="">{{$details->material_code}}
			 </label>
			</td>
			<td id="mitem_0" >
			 <label type="text" id="get_material_0" name="material_name[]" class="lget_material font-weight-bold ml-2" readonly>
			 <option value="">{{$details->material_name}}
			 </label>
			</td>
			
			<td id="uitem_0" >
			 <label id="uom_0" name="uom[]" class=" font-weight-bold ml-2" readonly> {{$details->unit_notation}}</label>
			</td>
			
			<td id="qitem_0">
			 <label readonly value="" id="qty_0" type="text" name="quantity[]" class=" font-weight-bold ml-2" required="">{{$details->quantity}}
			 </label>
			</td>
				
			<td id="pitem_0">
			 <label value="" readonly id="price_0" type="text" name="price[]" class=" font-weight-bold ml-2">       {{number_format($details->unite_price,2)}}
			 </label>
			</td>
			
			<td id="rtitem_0">
			 <label readonly type="text" id="return_type" name="return_type[]" class="font-weight-bold ml-2" required="">
		   
			@if($details->return_type==1)									  
			  Good Return
			   @else
			  Bad Return
			 @endif
			 </label>
			</td>
		
			<td  id="ritem_0">
			 <label readonly type="text" id="resion" name="resion[]" class=" font-weight-bold ml-2" required=""> 
			 {{$details->reasion_type}}
			 </label>
			</td>
		
			 
			<td id="titem_0">
			 <label value="" readonly id="total_0" type="text" name="total[]" class="font-weight-bold ml-2"> {{number_format($details->total,2)}}
			 </label>					
			</td>
			</tr>
			</tr>

		@endforeach
		 </tbody>
		 </thead>
		</table>
   </div>
   <table class="table  table-bordered float-right" style="width:50%;">
		
		@php
		$space=" ";
		@endphp

			<tr>
			<td  class="bg-faded">
				<strong>Gross Amount:</strong>
			</td>
			
			<td id="gross_amount_total" class="bg-white font-weight-bold">
			   {{$get_data->currency_notation}} {{$space}} {{number_format($get_data->total_gross,2)}}
			</td>
			</tr>
					        
			 		
			<tr>
			<td class="bg-faded">
				<strong>Delivery Value:</strong>
			</td>
			
			<td id="invoice_amount_totali" class="bg-white font-weight-bold">
				{{$get_data->currency_notation}} {{$space}} {{number_format($get_data->total_order_value,2)}}
			</td>
			</tr>
					    
		</table>

		@endif
		</div><!-- tab-pan active -->


		<div class="tab-pane" id="tab-eg115-2" role="tabpanel">

		@if($get_data->order_type == '1') 
          <div class="panel panel-footer" style="overflow-x: auto; width: 100%;" >
		  <table class="table table-hover table-bordered">
		   <thead>
			<tr>
				<th style="min-width:150px; text-align: left;">Material Code </th>
				<th style="min-width:360px; text-align: left;">Material Name</th>

				<th style="min-width:90px; text-align: left;">UOM</th>
				<th style="min-width:90px; text-align: right;">Qty</th>
				<th style="min-width:130px; text-align: right;">Unit Price</th>
				<th style="min-width:130px; text-align: right;">Discount</th>
				<th style="min-width:140px; text-align: right;">Vat Amount</th>
				<th style="min-width:150px; text-align: right;">Net Amount</th>
				<th style="min-width:150px; text-align: right;">Basic Amount</th>
				<th style="min-width:140px; text-align: right;">Total (Vat Incl)</th>  
				<th style="min-width:164px; text-align: right;">Amendment history</th>    
			</tr>
	                            
		 <tbody id="dynmic_row">
		  
		  @foreach($get_data_details1 as $details1)
		   
		    <tr id="row_0">
			
			<td id="mitem_0" style="text-align:left;" >
			 <label type="text" id="get_material_0" name="material_name[]" class="lget_material font-weight-bold ml-2" value ="" required="" readonly>{{$details1->material_code}} 
			 </label>
			</td>

			<td id="mitem_0" style="text-align:left;" >
			 <label type="text" id="get_material_0" name="material_name[]" class="lget_material font-weight-bold ml-2" value ="" required="" readonly>{{$details1->material_name}} 
			 </label>
			</td>
			
			<td id="uitem_0" style="text-align:left;" >
			 <label  id="uom_0" name="uom[]" class=" font-weight-bold ml-2" readonly>{{$details1->unit_notation}}</label>
			</td>
									
		    <td id="qitem_0" style="text-align:right;">
		     <label readonly value=""  id="qty_0" type="text" name="quantity[]" class=" font-weight-bold ml-2" required="">{{$details1->quantity}}
		     </label>
		    </td>
		  
		    <td id="pitem_0" style="text-align:right;">
		     <label value="" readonly id="price_0" type="text" name="price[]" class=" font-weight-bold ml-2">{{number_format($details1->unite_price,2)}}
		      </label>
		    </td>
		
			<td id="ditem_0" style="text-align:right;">
			 <label value="" readonly id="discount_0" type="text" name="discount[]" class=" font-weight-bold ml-2">{{number_format($details1->discount,2)}}
			 </label>
			</td>
			
			<td id="vitem_0" style="text-align:right;">
			 <label value="" readonly id="vat_0" type="text" name="vat[]" class=" font-weight-bold ml-2" required="">{{number_format($details1->vat,2)}}
			 </label>
			</td>
			 
			<td id="naitem_0" style="text-align:right;">
			 <label value="" readonly id="net_amount_0" type="text" name="net_amount[]" class=" font-weight-bold ml-2 net_amount">{{number_format($details1->net_amount,2)}}
			 </label>
			</td>

			<td id="basic_0" style="text-align:right;">
			 <label value="" readonly id="net_amount_0" type="text" name="gross[]" class=" font-weight-bold ml-2 gross">{{number_format($details1->gross_total,2)}}
			 </label>
			</td>
			
			<td id="titem_0" style="text-align:right;">
			 <label value="" readonly id="total_0" type="text" name="total[]" class=" font-weight-bold ml-2 total">{{number_format($details1->total,2)}}
			 </label>
			</td>
			<td id="titem_0" style="text-align: right;" >
			 <label  style="text-align: center;" value="" readonly id="total_0" type="text" name="total[]" class=" font-weight-bold ml-2 ">{{$details1->count}}</label>
			</td> 
	        </tr>
			</tr>
				   
		   @endforeach
			
		  </tbody>
	     </thead>
        </table>
        </div>
        @else
		 
	    <div class="panel panel-footer" style="overflow-x: auto; width: 100%;" >		
		<table class="table table-hover table-bordered mobile-size">
	     <thead >
		  <tr>
			<th style="min-width:150px; text-align: center;">Material Code</th>
			<th style="min-width:280px; text-align: center;">Material Name</th>
			<th style="min-width:150px; text-align: center;">UOM</th>
			<th style="min-width:120px; text-align: center;">Qty</th>
			<th style="min-width:150px; text-align: center;">Unit Price</th>
			<th style="min-width:150px; text-align: center;">Return Type</th>
			<th style="min-width:180px; text-align: center;">Return Reason</th>
			<th style="min-width:180px; text-align: center;">Total</th> 
			<th style="min-width:180px; text-align: center;">Amendment history</th>     
		  </tr>

		 <tbody id="dynmic_row">
	    @foreach($get_data_details1 as $details1)
		
		  <tr id="row_0">
		  
			<td id="mitem_0" >
			 <label type="text" id="get_material_0" name="material_name[]" class="lget_material font-weight-bold ml-2" readonly>
			 <option value="">{{$details1->material_code}}
			 </label>
			</td>
			<td id="mitem_0" >
			 <label type="text" id="get_material_0" name="material_name[]" class="lget_material font-weight-bold ml-2" readonly>
			 <option value="">{{$details1->material_name}}
			 </label>
			</td>
			
			<td id="uitem_0" >
			 <label id="uom_0" name="uom[]" class=" font-weight-bold ml-2" readonly> {{$details1->unit_notation}}</label>
			</td>
			
			<td id="qitem_0">
			 <label readonly value="" id="qty_0" type="text" name="quantity[]" class=" font-weight-bold ml-2" required="">{{$details1->quantity}}
			 </label>
			</td>
				
			<td id="pitem_0">
			 <label value="" readonly id="price_0" type="text" name="price[]" class=" font-weight-bold ml-2">       {{number_format($details1->unite_price,2)}}
			 </label>
			</td>
			
			<td id="rtitem_0">
			 <label readonly type="text" id="return_type" name="return_type[]" class="font-weight-bold ml-2" required="">
		   
			@if($details1->return_type==1)									  
			  Good Return
			   @else
			  Bad Return
			 @endif
			 </label>
			</td>
		
			<td  id="ritem_0">
			 <label readonly type="text" id="resion" name="resion[]" class=" font-weight-bold ml-2" required=""> 
			 {{$details1->reasion_type}}
			 </label>
			</td>
		
			 
			<td id="titem_0">
			 <label value="" readonly id="total_0" type="text" name="total[]" class="font-weight-bold ml-2"> {{number_format($details1->total,2)}}
			 </label>					
			</td>

			<td id="titem_0" style="text-align: right;" >
			<label  style="text-align: center;" value="" readonly id="total_0" type="text" name="total[]" class=" font-weight-bold ml-2 ">{{$details1->count}}</label>
			</td> 
			</tr>
			</tr>

		@endforeach
		 </tbody>
		 </thead>
		</table>
         </div>
        @endif       
		</div>

		</div>
		</div>
		</div>
		 
		
	  </div>     <!--container-->
	 <br><br>
     </div>    <!--card-body-->
    </div>     <!--main-card mb-3 card-->
   </div>      <!--tab-pane tabs-animation fade show active-->
  </div>       <!--tab-content-->
 </div>      <!--app-main__inner-->

@include('theme_layout/footer')

</div>      <!--app-main__outer-->
<style>
			@media only screen and (max-width:480px) {
				.mobile-size
				{
				   width: 100% !important;

				} 
				.card-header-tab-animation
				 {
					margin-left: -0.625rem;
					height: 100%;
					width: -11% !important;
				}
				.app-page-title .btn
				 {
                     margin: -20px 0 !important;
			    }

				.dropdown-menu
			     {
					margin-left:40px!important;
					width:70% !important;
		     	}
}
		</style>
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
				  title: 'Please add Rejected Reason !', 
				})
        }  
	});

	jq("#submits").click(function(){  
		var reverse_reason_name = jq('#reverse_reason_name').val(); 
        if(reverse_reason_name == null || reverse_reason_name == ''){
            Swal.fire({
				  icon: 'error',
				  title: 'Please add Reverse Reason !', 
				})
        }   
	});

	jq("#invice_done").click(function(){  
		var invice_done = jq('#invice_done').val(); 
        if(invice_done == null || invice_done == ''){
            Swal.fire({
				  icon: 'error',
				  title: 'Invoice is Already Created Against this Delivery so Reverse Invoice First!', 
				})
        }   
	});
 
			});
</script> 			   