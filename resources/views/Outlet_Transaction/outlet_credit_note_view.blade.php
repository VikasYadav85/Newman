@include('theme_layout/header')
@include('theme_layout/nav')

    @php 
    $row1 = date("d M Y g:i a", strtotime($get_data->created_at)); 
    @endphp
								  
<div class="app-main__outer">
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	  
	 <div>Outlet Credit Note
	 </div>
	</div>
	
	<div class="page-title-actions"> 
	 <div class="d-inline-block dropdown">
	  <a id="back" class="mt-3 btn btn-primary btn-lg text-white"> 
	  <i class="fa fa-arrow-left fa-w-20 text-white"></i> Back</a>
	 </div>
	</div>     <!--page-title-actions--> 
   </div>     <!--page-title-wrapper--> 
  </div>      <!--app-page-title--> 
					
  <div class="tab-content">
   <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel"> 
    <div class="main-card mb-3 card">
     <div class="card-body">
	  <div class="container">
       <div class="form-group row">
	   
	   
	   
	   <div class="col-md-4">
		 <div class="position-relative form-group">
		   
			<label class="font-weight-bold mb-2" for="customer_name" class=""> Outlet Credit Note No. </label>
		    
			<input maxlength="20" name="customer_name" id="customer_name" value="{{$get_data->outlet_credit_note}}"  type="text" class="form-control" readonly  >
		     
		 </div>     <!--position-relative form-group-->
		</div>

		<div class="col-md-4">
		 <div class="position-relative form-group">
		   
			<label class="font-weight-bold mb-2" for="customer_name" class="">Outlet Return Sales No. </label>
		    
			<input maxlength="20" name="customer_name" id="customer_name" value="{{$get_data->return_nos}}"  type="text" class="form-control" readonly  >
		     
		 </div>     <!--position-relative form-group-->
		</div>
											 
		<div class="col-md-4"> 
		  <div class="position-relative form-group">
		   <label class="font-weight-bold mb-2" for="route_id" class="">Warehouse</label>
			 
			  <input maxlength="20" name="route_id" id="route_code" value="{{$get_data->warehouse_code}}-{{$get_data->warehouse_name}}"  type="text" class="form-control" readonly  > 
		  </div>    <!--position-relative form-group-->
		 </div>
		 <div class="col-md-4"> 
		  <div class="position-relative form-group">
		      <label class="font-weight-bold mb-2" for="route_id" class="">Outlet Warehouse</label>
			  
				<input maxlength="20" name="route_id" id="route_code" value="{{ $get_data->outlet_code}} - {{ $get_data->outlet_name}}"  type="text" class="form-control" readonly  >
			  
		  </div>       <!--position-relative form-group-->
		 </div> 
		 <div class="col-md-4">				
		 <div class="position-relative form-group">
		   <label class="font-weight-bold mb-2" for="invoice_date" class=""> Date</label>
  
			<input maxlength="20" name="invoice_date" id="invoice_date" value="{{$row1}}"  type="text" class="form-control"  readonly> 
		    
		 </div>        <!--position-relative form-group-->
	    </div>
		 <div class="col-md-4">										
		  <div class="position-relative form-group">
		   
			 <label class="font-weight-bold mb-2" for="comment" class="">Remark*</label>
			  
			 <input required maxlength="20" name="comment" id="comment" value="{{ $get_data->remark}}"  type="text" class="form-control"  readonly>
			  
		  </div>      <!--position-relative form-group-->
		 </div>  
	    </div>        <!--form-group row--> 
		<div class="form-group row"> 
	     </div>    <!--form-group row--> 
		 
			 <div class="panel panel-footer" style="    overflow-x: auto; width: 100%;" >							   
		  <table class="table   table-hover  table-bordered">
		   <thead>
			<tr>
			 <th style="min-width:130px; text-align: center;">Material Code</th>
			 <th style="min-width:260px; text-align: center;">Material Name</th> 
			 <th style="min-width:130px; text-align: center;">UOM</th>
			 <th style="min-width:130px; text-align: center;">Qty</th>
			 <th style="min-width:130px; text-align: center;">Unit Price</th>
			 <th style="min-width:150px; text-align: center;">Return Type</th>
			 <th style="min-width:180px; text-align: center;">Return Reason</th>
			 <th style="min-width:180px; text-align: center;">Total</th>									
			</tr> 
			
		  <tbody id="dynmic_row">
	       @foreach($get_data_details as $details)
		   
		   <tr id="row_0">
		   
			<td id="mitem_0" > 
			 <label style="float:left;" type="text" id="get_material_0" name="material_name[]"class="  font-weight-bold ml-2 "  >{{$details->material_code}}
			 </label> 
			</td>

			<td id="mitem_0" > 
			 <label style="float:left;" type="text" id="get_material_0" name="material_name[]"class="  font-weight-bold ml-2 "  >{{$details->material_name}} 
			 </label> 
			</td>
			<td id="uitem_0" >
			 <label style="float:left;"  id="uom_0" name="uom[]" class=" font-weight-bold ml-2 " >{{$details->unit_notation}}</label> 
			</td> 
			<td id="qitem_0">
			 <label style="float:right;"  value=""  id="qty_0" type="text" name="quantity[]" class=" font-weight-bold ml-2 " >{{$details->quantity}}</label>
			</td> 
			<td id="pitem_0">
			 <label style="float:right;" style="text-align: center;" value="" readonly id="price_0" type="text" name="price[]" class=" font-weight-bold ml-2 ">{{number_format($details->unite_price,2)}}</label>
			</td>
			<td id="rtitem_0">
			
  			 <label style="float:left;"   type="text" id="return_type" name="return_type[]" class="  font-weight-bold ml-2 "> 
			  @if($details->return_type==1)									  
			   Good Return
			   @else
			   Bad Return
			  @endif
			 </label>
			 
			</td>  
									
			<td id="ritem_0" > 
			 <label style="float:left;" readonly id="resion" name="resion" class="lresion font-weight-bold ml-2 " ="">
			 {{$details->reason_name}} 
			 </label>
			</td> 
			<td id="titem_0">
			 <label style="float:right;" style="text-align: center;" value="" readonly id="total_0" type="text" name="total[]" class="  font-weight-bold ml-2 ">{{number_format($details->total,2)}}</label>
			 
			</td>
		   </tr>
			@endforeach 
		  </tbody> 
		  </thead>
		 </table>
		 </div>
  <div class="full-width-box">
         <table class="table  table-bordered float-right auto-width-table">
		    @php
			$space=" ";
			@endphp
	
		  <tr>
			<td  class="bg-faded">
			 <strong class="float-left">Gross Amount:{{$space}}({{$get_data->currency_notation}})</strong>
			</td>
			<td id="gross_amount_total" ><span class="bg-white font-weight-bold ml-1 float-right">  {{number_format($get_data->total_gross,2)}}</span></td>
		  </tr> 
		  <tr>
			<td class="bg-faded">
			 <strong class="float-left">Return Total:{{$space}}({{$get_data->currency_notation}})</strong>
			</td>
			<td id="invoice_amount_total"><span class="bg-white font-weight-bold ml-1 float-right">  {{number_format($get_data->total_invoice_value,2)}}</span></td>
		  </tr> 
		 </table> 
		 </div>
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
   var jq = $.noConflict();
   jq(document).ready(function(){
	   
	   jq("#back").click(function(){
		   window.history.back();
	   })

   })
</script> 