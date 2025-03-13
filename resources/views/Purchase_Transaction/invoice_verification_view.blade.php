@include('theme_layout/header')
@include('theme_layout/nav')

@php
	$row1 = date("d M Y g:i a", strtotime($get_data->created_at));
	@endphp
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
<div class="app-main__outer">
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading"> 
	 
	 <div>Vendor Invoice View</div>    
	</div>     <!--page-title-heading-->
	
	<div class="page-title-actions"> 
	 <div class="d-inline-block dropdown">
	  <a  href="{{route('invoice_verification_list')}}" class="mt-3 btn btn-primary btn-lg text-white">
	  <i class="fa fa-arrow-left fa-w-20 text-white"></i> Back</a>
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
	  
	    <div class="col-md-4"> 
		 <div class="position-relative form-group">
		   	<label class="font-weight-bold ml-2" for="customer_name" class=""> Order Type</label>
		   <input name="supplier_name" id="supplier_id" value="{{$order_type}}"  type="text" class="form-control" readonly  > 
		  </div>        <!--position-relative form-group-->
	    </div>

		<div class="col-md-4">
			<div class="position-relative form-group"  id="distribution_type1">
			 <label  class="font-weight-bold mb-2" for="distribution_type" class="">Vendor Invoice No.</label>
			 <input type="text" id="" name="" class="form-control" value="{{$get_data->invoice_code}}" autocomplete="off" readonly>
			</div>  
	    </div>

		<div class="col-md-4">				
		 <div class="position-relative form-group">
		   <label class="font-weight-bold mb-2" for="invoice_date" class="">Vendor Invoice Date</label> 
			<input maxlength="20" name="invoice_date" id="invoice_date" value="{{$row1}}"  type="text" class="form-control"  readonly>  
		 </div>        <!--position-relative form-group-->
	    </div>

		<div class="col-md-4" >
		<div class="position-relative form-group">
		<label for="purchase_order_id" class="font-weight-bold ml-2">Purchase Order</label>
		<input maxlength="20" name="purchase_order_id" id="purchase_order_id" value="{{$get_data->purchase_order_number}}"  type="text" class="form-control" readonly>
		
		</div>   <!--position-relative form-group-->
    </div> 

	
      <div class="col-md-4" >
       <div class="position-relative form-group">
        <label for="grn_id" class="font-weight-bold ml-2">Good Receipt Note</label>
                      
		<input maxlength="20" name="grn_id[]" id="grn_id" value="{{$grn_code}}"  type="text" class="form-control" readonly>
        
                     
                    </div>   <!--position-relative form-group--> 
            </div> 

		@if($get_data->order_type==2)
        <div class="col-md-4" >
			<div class="position-relative form-group">
			<label for="supplier_id" class="font-weight-bold ml-2">Supplier</label>
			
			<input maxlength="20" name="supplier_id" id="supplier_id" value="{{$get_data->supplier_name}}"  type="text" class="form-control" readonly>   

			</div>   <!--position-relative form-group-->
	    </div>
		@else
     
		<div class="col-md-4" >
			<div class="position-relative form-group">
			<label for="supplier_id" class="font-weight-bold ml-2">Manufacturer</label>
			
			<input maxlength="20" name="supplier_id" id="supplier_id" value="{{$get_data->supplier_name}}"  type="text" class="form-control" readonly>   

			</div>   <!--position-relative form-group-->
	    </div>

	 
	<div class="col-md-4" >
		<div class="position-relative form-group">
		<label for="purchase_order_id" class="font-weight-bold ml-2">Warehouse</label>
		<input maxlength="20" name="purchase_order_id" id="purchase_order_id" value="{{$get_data->warehouse_name}}"  type="text" class="form-control" readonly>
		
		</div>   <!--position-relative form-group-->
    </div>
	@endif 

		<div class="col-md-4"> 
		 <div class="position-relative form-group">
			<label class="font-weight-bold ml-2" for="invoice_date" class="">Created By</label>
			<input maxlength="20" name="invoice_date" id="invoice_date" value="{{$get_data->first_name}}" type="text" class="form-control"  readonly>
	     </div>      <!--position-relative form-group-->
	    </div>

        </div> 
    <br><br> 
    <!-- <div class="mb-5" >
	   <h5>
		<p id="code" class="font-weight-bold float-right mr-5">
		 Invoice Verification Number:  #{{$get_data->invoice_code}}
         
		</p> 
	   </h5>
	  </div>  -->
	  <div class="panel panel-footer" style="    overflow-x: auto; width: 100%;" >	
	   <table class="table table-bordered" id="myTable1">
                <thead>
                <tr>
                    <th style="min-width:120px; text-align: left;">Material Code</th>
                    <th style="min-width:290px; text-align: left;">Material Name</th> 
                    <th style="min-width:90px; text-align: left;">UOM</th>
                    <th style="min-width:90px; text-align: right;">Qty</th>
                    <th style="min-width:120px; text-align: right;">Unit Price</th>
                    <th style="min-width:100px; text-align: right;">Discount</th>
                    <th style="min-width:100px; text-align: right;">Vat</th>
                    <th style="min-width:100px; text-align: right;">Excise</th>
                    <th style="min-width:150px; text-align: right;">Total</th>     
                     
                </tr>
                </thead>

                    	 <tbody id="dynmic_row">
		  
		        @foreach($get_data_details as $details)

                   <tr id="row_0">
				   
			<td id="mitem_0" style="text-align:left;">
			 
			 <label type="text" id="get_material_0" name="material_name[]" class="lget_material font-weight-bold ml-2" value ="" required="" readonly>{{$details->material_code}} 
			 </label>
			</td>

			<td id="mitem_0" style="text-align:left;">
			 <label type="text" id="get_material_0" name="material_name[]" class="lget_material font-weight-bold ml-2" value ="" required="" readonly>{{$details->material_name}} 
			 </label>
			</td>
			
			<td id="uitem_0" style="text-align:left;">
			 <label  id="uom_0" name="uom[]" class=" font-weight-bold ml-2" readonly>{{$details->unit_notation}}</label>
			</td>
									
		    <td id="qitem_0" style="text-align:right;">
		     <label readonly value=""  id="qty_0" type="text" name="quantity[]" class=" font-weight-bold ml-2" required="">{{$details->quantity}}
		     </label>
		    </td>
		
		    <td id="pitem_0" style="text-align:right;">
		     <label value="" readonly id="price_0" type="text" name="price[]" class=" font-weight-bold ml-2">{{number_format($details->unit_price,2)}}
		      </label>
		    </td>
		
			<td id="ditem_0" style="text-align:right;">
			 <label value="" readonly id="discount_0" type="text" name="discount[]" class=" font-weight-bold ml-2">{{number_format($details->discount,2)}}
			 </label>
			</td>
			
			<td id="vitem_0" style="text-align:right;">
			 <label value="" readonly id="vat_0" type="text" name="vat[]" class=" font-weight-bold ml-2" required="">{{number_format($details->vat,2)}}
			 </label>
			</td>
			 
			<td id="naitem_0" style="text-align:right;">
			 <label value="" readonly id="net_amount_0" type="text" name="net_amount[]" class=" font-weight-bold ml-2 net_amount">{{number_format($details->net_amount,2)}}
			 </label>
			</td>
			
			<td id="titem_0" style="text-align:right;">
			 <label value="" readonly id="total_0" type="text" name="total[]" class=" font-weight-bold ml-2 total">{{number_format($details->total,2)}}
			 </label>
			</td>
			
	        </tr>
                    @endforeach
                    </tbody>

                </table>
				</div>
     <table class="table  table-bordered float-right mobile_side" style="width: 30%;">
				@php
				$space=" ";
				@endphp 
          <tr>
            <td  class="bg-faded" style=" background-color: #dfe2e8;"><strong class="float-left">Basic Amount:{{$space}}({{$get_data->currency_notation}})</strong></td>
            <td id="gross_amount_total"><span class="bg-white font-weight-bold ml-1 float-right" style="">  {{number_format($get_data->total_gross,2)}}</span></td>
          </tr>
          <tr>
            <td class="bg-faded" style=" background-color: #dfe2e8;"><strong class="float-left">VAT Amount:{{$space}} ({{$get_data->currency_notation}})</strong></td>
            <td id="vat_amount_total"><span class="bg-white font-weight-bold ml-1 float-right" style=";"> {{number_format($get_data->total_vat,2)}}</span></td>
          </tr> 
		  <tr>
            <td class="bg-faded" style=" background-color: #dfe2e8;"><strong class="float-left">Discount:{{$space}}({{$get_data->currency_notation}})</strong></td>
            <td class="bg-white font-weight-bold " style=";">  <span class="font-weight-bold ml-1 float-right " id="discount_amount_total"> {{number_format($get_data->total_discount,2)}} </span></td>
          </tr> 
          <tr>
            <td class="bg-faded" style=" background-color: #dfe2e8;"><strong class="float-left">Excise:{{$space}}({{$get_data->currency_notation}})</strong></td>
            <td class="bg-white font-weight-bold " style=""><span class="font-weight-bold ml-1 float-right" id="net_amount_total">  {{number_format($get_data->net_total_amount,2)}}  </span></td>
          </tr> 
          
		
          <tr>
            <td class="bg-faded" style=" background-color: #dfe2e8;"><strong class="float-left">Invoice Value:{{$space}}({{$get_data->currency_notation}})</strong></td>
            <td id="invoice_amount_total"><span class="bg-white font-weight-bold ml-1 float-right " style="">  {{number_format($get_data->total_invoice_value,2)}}</span></td>
          </tr> 
          </table> 
            <br><br><br><br>
		<br><br><br><br>
		<br><br><br><br>
        
    </div>  <!--return_table-->
        
    </form>
	</div>     <!--card-body-->
	</div>      <!--main-card mb-3 card-->
   </div>      <!--tab-pane tabs-animation fade show active-->
  </div>     <!--tab-content-->
	 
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