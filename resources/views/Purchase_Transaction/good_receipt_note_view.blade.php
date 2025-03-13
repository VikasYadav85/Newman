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
	 
	 <div>Good Receipt Note</div>    
	</div>     <!--page-title-heading-->
	
	<div class="page-title-actions"> 
	 <div class="d-inline-block dropdown">
	  <a  href="{{route('good_receipt_note_list')}}" class="mt-3 btn btn-primary btn-lg text-white"> <i class="fa fa-arrow-left fa-w-20 text-white"></i> Back</a>
	 </div>
	</div>  <!-- end page title actions --> 
   </div> <!-- end page title heading -->
  </div>  <!-- end page title wrapper -->            
		 
  <div class="tab-content">
   <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
	<div class="main-card mb-3 card">
	 <div class="card-body">
	  <div class="container">
	  <div class="form-group row"> 
	 
	   @if($get_data->order_type==1)
	 
	    
	   <div class="col-md-4">	 
		 <div class="position-relative form-group">
			<label class="font-weight-bold ml-2" for="customer_name" class="">Order Type </label>
		  <input maxlength="20" name="customer_name" id="customer_name" value="{{$order_type}}"  type="text" class="form-control" readonly>
		 </div>     <!--position-relative form-group-->
		</div>

		<div class="col-md-4"> 
		 <div class="position-relative form-group">
		   <label class="font-weight-bold ml-2" for="tin_no" class="">GRN No</label>
		    <input maxlength="20" name="customer_name" id="customer_name" value="{{$get_data->grn_code}}"  type="text" class="form-control" readonly  > 
		 </div>         <!--position-relative form-group-->
		</div>
		
		<div class="col-md-4"> 
		 <div class="position-relative form-group">
			<label class="font-weight-bold ml-2" for="comment" class="">GRN Date</label>
			<input maxlength="20" name="comment" id="comment" value="{{date('d-m-Y',strtotime($get_data->delivery_date))}}" type="text" class="form-control" readonly>
		 </div>     <!--position-relative form-group-->
		</div> 

		<div class="col-md-4"> 
		 <div class="position-relative form-group">
		   <label class="font-weight-bold ml-2" for="tin_no" class="">Order No</label>
		    <input maxlength="20" name="customer_name" id="customer_name" value="{{$get_data->purchase_order_number}}"  type="text" class="form-control" readonly  > 
		 </div>         <!--position-relative form-group-->
		</div>
		 <div class="col-md-4"> 
		 <div class="position-relative form-group">
			<label class="font-weight-bold ml-2" for="comment" class="">Order Date</label>
			<input maxlength="20" name="comment" id="comment" value="{{$row1}}" type="text" class="form-control" readonly>
		 </div>     <!--position-relative form-group-->
		</div>  
		
		<div class="col-md-4">	 
		 <div class="position-relative form-group">
			<label class="font-weight-bold ml-2" for="customer_name" class="">Supplier </label>
		  <input maxlength="20" name="customer_name" id="customer_name" value="{{$get_data->supplier_name}}"  type="text" class="form-control" readonly>
		 </div>     <!--position-relative form-group-->
		</div>
	   
		 
		@if($login_details['role']==1)
			@php 
		         $class='col-md-12';
		    @endphp
		@else
			@php 
		         $class='col-md-4';
		    @endphp
		<div class="col-md-4"> 
		 <div class="position-relative form-group">
			<label class="font-weight-bold ml-2" for="warehouse_name" class="">Warehouse</label>
			<input maxlength="20" name="warehouse_name" id="warehouse_name" value="{{$get_data->warehouse_code}}-{{$get_data->warehouse_name}}" type="text" class="form-control"  readonly>
	     </div>      <!--position-relative form-group-->
	    </div>
		@endif 
	  
	   @else

	   <div class="col-md-4"> 
		 <div class="position-relative form-group">
			<label class="font-weight-bold ml-2" for="comment" class="">Order Date</label>
			<input maxlength="20" name="comment" id="comment" value="{{$row1}}" type="text" class="form-control" readonly>
		 </div>     <!--position-relative form-group-->
		</div>  
		
		<div class="col-md-4"> 
		 <div class="position-relative form-group">
		   <label class="font-weight-bold ml-2" for="tin_no" class="">GRN No</label>
		    <input maxlength="20" name="customer_name" id="customer_name" value="{{$get_data->grn_code}}"  type="text" class="form-control" readonly  > 
		 </div>         <!--position-relative form-group-->
		</div>
		<div class="col-md-4"> 
		 <div class="position-relative form-group">
			<label class="font-weight-bold ml-2" for="comment" class="">GRN Date</label>
			<input maxlength="20" name="comment" id="comment" value="{{date('d-m-Y',strtotime($get_data->delivery_date))}}" type="text" class="form-control" readonly>
		 </div>     <!--position-relative form-group-->
		</div> 

	    <div class="col-md-4">	 
		 <div class="position-relative form-group">
			<label class="font-weight-bold ml-2" for="customer_name" class="">Order Type </label>
		  <input maxlength="20" name="customer_name" id="customer_name" value="{{$order_type}}"  type="text" class="form-control" readonly>
		 </div>     <!--position-relative form-group-->
		</div>
		<div class="col-md-4"> 
		 <div class="position-relative form-group">
		   <label class="font-weight-bold ml-2" for="tin_no" class="">Order No</label>
		    <input maxlength="20" name="customer_name" id="customer_name" value="{{$get_data->purchase_order_number}}"  type="text" class="form-control" readonly  > 
		 </div>         <!--position-relative form-group-->
		</div>
		
	   
         <div class="col-md-4">	 
		 <div class="position-relative form-group">
			<label class="font-weight-bold ml-2" for="customer_name" class="">Supplier </label>
		  <input maxlength="20" name="customer_name" id="customer_name" value="{{$get_data->supplier_name}}"  type="text" class="form-control" readonly>
		 </div>     <!--position-relative form-group-->
		</div>
		 
		 
		
		@if($login_details['role']==1)
			@php 
		         $class='col-md-8';
		    @endphp
		@else
			@php 
		         $class='col-md-4';
		    @endphp
		<div class="col-md-4"> 
		 <div class="position-relative form-group">
			<label class="font-weight-bold ml-2" for="warehouse_name" class="">Warehouse</label>
			<input maxlength="20" name="warehouse_name" id="warehouse_name" value="{{$get_data->warehouse_name}}" type="text" class="form-control"  readonly>
	     </div>      <!--position-relative form-group-->
	    </div>
		@endif
        
	
 @endif

      <div class="col-md-4"> 
		 <div class="position-relative form-group">
			<label class="font-weight-bold ml-2" for="invoice_date" class="">Created By</label>
			<input maxlength="20" name="invoice_date" id="invoice_date" value="{{$get_data->first_name}}" type="text" class="form-control"  readonly>
	     </div>      <!--position-relative form-group-->
	    </div>

		<div class="col-md-4"> 
		 <div class="position-relative form-group">
			<label class="font-weight-bold ml-2" for="invoice_date" class="">EFRIS Status</label>
			<input maxlength="20" name="invoice_date" id="invoice_date" value="{{isset($efris) ? $efris: ''}}" type="text" class="form-control"  readonly>
	     </div>      <!--position-relative form-group-->
	    </div>

       <div class="col-md-4"> 
		 <div class="position-relative form-group">
			<label class="font-weight-bold ml-2" for="invoice_date" class="">Remark</label>
			<input maxlength="20" name="invoice_date" id="invoice_date" value="{{$get_data->remark}}" type="text" class="form-control"  readonly>
	     </div>      <!--position-relative form-group-->
	    </div>
		</div>
          
		  <div class="panel panel-footer" style="    overflow-x: auto; width: 100%;" >
		<table class="table   table-hover  table-bordered">
		  <thead>
			<tr>
				<th style="min-width:130px; text-align: left;">Material Code</th>
				<th style="min-width:260px; text-align: left;">Material Name</th>
				<th style="min-width:130px; text-align: left;">UOM</th>
				<th style="min-width:130px; text-align: right;">Unit Price</th>
				<th style="min-width:130px; text-align: right;"> Order Qty</th>
				<th style="min-width:130px; text-align: right;"> GRN  Qty</th> 
				<th style="min-width:180px; text-align: right;">Total</th>     
			</tr>
		
		 <tbody id="dynmic_row">
		  
		  @foreach($get_data_details as $details)
		   
		    <tr id="row_0">
			
			<td id="mitem_0" style="text-align:left;">
			 <label type="text" id="get_material_0" name="material_name[]" class="lget_material font-weight-bold ml-2" value ="" required="" readonly>{{$details->material_code}} 
			 </label>
			</td>

			<td id="mitem_0" style="text-align:left;>
			 <label type="text" id="get_material_0" name="material_name[]" class="lget_material font-weight-bold ml-2" value ="" required="" readonly>{{$details->material_name}} 
			 </label>
			</td>
			
			<td id="uitem_0" style="text-align:left; >
			 <label  id="uom_0" name="uom[]" class=" font-weight-bold ml-2" readonly>{{$details->unit_notation}}</label>
			</td>
									
		   <td id="pitem_0" style="text-align:right;>
		     <label value="" readonly id="price_0" type="text" name="price[]" class=" font-weight-bold ml-2">{{number_format($details->unite_price,2)}}
		      </label>
		    </td>
			
			 
			
			
			 <td id="qitem_0" style="text-align:right;>
		     <label readonly value=""  id="qty_0" type="text" name="quantity[]" class=" font-weight-bold ml-2" required="">{{$details->order_qty}}
		     </label>
		    </td>
			
			<td id="qitem_0" style="text-align:right;>
		     <label readonly value=""  id="qty_0" type="text" name="quantity[]" class=" font-weight-bold ml-2" required="">{{$details->quantity}}
		     </label>
		    </td>
		
			
			
			<td id="titem_0" style="text-align:right;>
			 <label value="" readonly id="total_0" type="text" name="total[]" class=" font-weight-bold ml-2 total">{{number_format($details->total,2)}}
			 </label>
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
            <td  class="bg-faded"><strong class="float-left">Basic Amount:{{$space}}({{$get_data->currency_notation}}) </strong></td>
            <td id="gross_amount_total"><span class="bg-white font-weight-bold ml-1 float-right"> {{number_format($get_data->total_gross,2)}}</span></td>
          </tr>
         
          <tr>
            <td class="bg-faded"><strong class="float-left">GRN Value:{{$space}}({{$get_data->currency_notation}})</strong></td>
            <td id="invoice_amount_total"><span class="bg-white font-weight-bold ml-1 float-right">  {{number_format($get_data->total_grn_value,2)}}</span></td>
          </tr> 
          </table> 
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

<script>

   var jq = $.noConflict();
   jq(document).ready(function(){
	   
	   jq("#back").click(function(){
		   window.history.back();
	   })
   })
</script> 			   