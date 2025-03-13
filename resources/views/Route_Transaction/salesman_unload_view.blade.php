@include('theme_layout/header')
@include('theme_layout/nav')
	
@php
    $row2 = date("d M Y g:i a", strtotime($result->unload_time)); 
    $dateOnly = date("d-M-Y", strtotime($row2)); 
    $timeOnly = date("g:i a", strtotime($row2)); 
    @endphp
	 
<div class="app-main__outer">
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
    <div class="page-title-heading">
     
	  <div>Stock Unload </div>

	</div>    <!--page-title-heading-->

	<div class="page-title-actions"> 
	 <div class="d-inline-block dropdown">
		<a href="{{route('salesman_unload_list')}}" class="mb-2 mr-2 btn-icon btn-square btn btn-primary btn-lg">  
		<i class="fa fa-arrow-left fa-w-20"></i> Back</a>
	 </div>    <!--d-inline-block dropdown-->
	</div>     <!--page-title-actions-->
   </div>    <!--page-title-wrapper-->
  </div>      <!--app-page-title-->

  <div class="tab-content">
   <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
    <div class="main-card mb-3 card">
     <div class="card-body">
      <div class="container">
	   <div class="form-row">
	    <div class="col-md-4">
		 <div class="position-relative form-group">
		  <label class="font-weight-bold ml-2" for="salesman_id" class="">Unload Number</label>
		  <input maxlength="20" name="salesman_id" id="salesman_id" value="{{$result->unload_code}}"  type="text" class="form-control" readonly required >
		 </div>    <!--position-relative form-group-->
		</div>   
	    <div class="col-md-4">
		 <div class="position-relative form-group">
		  <label class="font-weight-bold ml-2" for="salesman_id" class="">Salesman</label>
		  <input maxlength="20" name="salesman_id" id="salesman_id" value="{{$result->salesman_code}} - {{$result->salesman_name}}"  type="text" class="form-control" readonly required >
		 </div>    <!--position-relative form-group-->
		</div>    <!--col-md-4-->
		
		<div class="col-md-4"> 
		 <div class="position-relative form-group">
		  <label class="font-weight-bold ml-2" for="route_id" class="">Route</label>
		  <input maxlength="20" name="route_id" id="route_id" value="{{ $result->route_code}} - {{ $result->route_name}}"  type="text" class="form-control" readonly required >
		 </div>    <!--position-relative form-group-->
		</div>    <!--col-md-4-->
		
		<div class="col-md-4"> 
		 <div class="position-relative form-group">
		  <label class="font-weight-bold ml-2" for="unload_time" class="">Unload Date</label>
		  <input maxlength="20" name="unload_time" id="unload_time" value="{{ $dateOnly}}"  type="text" class="form-control" required readonly>
		 </div>    <!--position-relative form-group-->
		</div>    <!--col-md-4-->
	  

		<div class="col-md-4"> 
		 <div class="position-relative form-group">
		  <label class="font-weight-bold ml-2" for="unload_time" class="">Unload Time</label>
		  <input maxlength="20" name="unload_time" id="unload_time" value="{{ $timeOnly }}"  type="text" class="form-control" required readonly>
		 </div>    <!--position-relative form-group-->
		</div>    <!--col-md-4-->
	   </div>    <!--form-row-->			  
	   <div class="mb-5" >
		<h5>

		</h5>
	   </div>

	   <table class="table   table-hover  table-bordered">
		<thead>
		 <tr>
		  <th style="text-align:left;width:120px;">Material Code</th>
		  <th style="text-align:left;width:120px;">Material Name</th>
		  <th style="text-align:left;width:50px;">UOM</th>
		  <th style="text-align:right;width:70px;">Qty</th> 
		  <th style="text-align:right;width:100px;">Unit Price</th>  
		  <th style="text-align:right;width:120px;">Total</th> 
		 </tr>
		</thead>

		<tbody >
		@foreach($result_details as $details)
		 
				<tr id="row_0">
					<td id="mitem_0" style="text-align:left;" > 
					<label type="text" id="get_material_0" name="material_name[]" class=" font-weight-bold ml-2 ">{{$details->material_code}}
					</label> 
					</td>

					<td id="mitem_0" style="text-align:left;" > 
					<label type="text" id="get_material_0" name="material_name[]" class=" font-weight-bold ml-2 ">{{$details->material_name}} 
					</label> 
					</td>

					<td id="uitem_0" style="text-align:left;" >
					<label  id="uom_0" name="uom[]" class=" font-weight-bold ml-2 " >{{$details->unit_notation}} </label> 
					</td> 
					<td id="qitem_0" style="text-align:right;" >
					<label  value=""  id="qty_0" type="text" name="quantity[]" class=" font-weight-bold ml-2 ">{{$details->quantity}}</label>
					</td> 
					<td id="pitem_0" style="text-align:right;" >
					<label style="text-align: center;" value="" readonly id="price_0" type="text" name="price[]"class=" font-weight-bold ml-2 ">{{number_format($details->unite_price,2)}} </label></td>
					 
					<td id="titem_0" style="text-align:right;" >
					<label  style="text-align: center;" value="" readonly id="total_0" type="text" name="total[]" class=" font-weight-bold ml-2 ">{{number_format($details->total,2)}}</label>
					</td> 
				</tr>
				
			@endforeach 
		</tbody>
	   </table>
	  </div>    <!--container-->
		     <br><br>
     </div>    <!--card-body-->
	</div>     <!--main-card mb-3 card-->
   </div>     <!--tab-pane tabs-animation fade show active-->
  </div>    <!--tab-content-->
 </div>    <!--app-main__inner-->
@include('theme_layout/footer')
</div>    <!--app-main__outer-->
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