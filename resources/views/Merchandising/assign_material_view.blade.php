@php
 $material1='';
 $uom1='';
@endphp  
@include('theme_layout/header')
@include('theme_layout/nav') 								
<div class="app-main__outer">
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
    <div class="page-title-heading">
	  
		<div>
	    View Assign Product</div>
	</div>
	  
        <div class="page-title-actions"> 
		 <div class="d-inline-block dropdown">
		  <a id="back" class="mt-3 btn btn-primary btn-lg text-white"> 
	  <i class="fa fa-arrow-left fa-w-20">
	  </i> Back</a>
	     </div>
	    </div> 	 <!--page-title-actions-->					
       </div> <!--page-title-wrapper-->
      </div>  <!--app-page-title-->
					
        <div class="tab-content">
	      <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
		   <div class="main-card mb-3 card">
	        <div class="card-body">
             <div class="form-row">
		      <div class="col-md-4">
			  <div class="position-relative form-group"><label for="" class="ml-2 font-weight-bold">Customer</label>
			  <input maxlength="10" name="customer" id="customername" placeholder="" type="text" value="{{$get_data->customer_code}} - {{$get_data->customer_name}}"  readonly="readonly" class="form-control" ></div>
		     </div>											

			<div class="col-md-4">
			  <div class="position-relative form-group"><label for="" class="ml-2 font-weight-bold">Shelf Display</label>
			  <input maxlength="10" name="shelfDisplay" id="shelfdisplay" placeholder="" type="text" value="{{$shelf_display}}"  readonly="readonly" class="form-control" ></div>
		    </div>
		   
		 	<div class="col-md-4">
				@if($get_data->brand_name == '')
			  	<div class="position-relative form-group"><label for="" class="ml-2 font-weight-bold">Brand</label><input maxlength="10" name="brand" id="brand" placeholder="" type="text" value="ALL" readonly="readonly" class="form-control" ></div>
		    	@else
				<div class="position-relative form-group"><label for="" class="ml-2 font-weight-bold">Brand</label><input maxlength="10" name="brand" id="brand" placeholder="" type="text" value="{{$get_data->brand_code}} - {{$get_data->brand_name}}" readonly="readonly" class="form-control" ></div>
				@endif
			</div>
			
				
			
	           </div>                      
        <!--  add row -->
	    <section>             
		 <div class="panel panel-footer" >
		  <!--current table-->
	       <table class="table table-bordered" id="myTable">
		   
		    <thead>
		     <tr>
		      <th style="width:20%; text-align: left;">Material Code</th>
		      <th style="width:20%; text-align: left;">Material Name</th>

		      <th style="width:15%; text-align: right;">UOM</th>
		      <th style="width:15%; text-align: right;">Qty</th>
		     </tr>
		    </thead>
			
		    <tbody id="dynmic_row">
	      
	      @foreach($get_data_details as $details)
			<tr id="row_0">
			 <td style="width: 15%; text-align:left;" id="mitem_0" >
			  <label type="text" id="get_material_0" name="material_name[]" class="lget_material font-weight-bold ml-2 " required="" readonly>
    		  {{$details->material_code}} 
			  </label>
			 </td>
			 <td style="width: 15%; text-align:left;" id="mitem_0" >
			  <label type="text" id="get_material_0" name="material_name[]" class="lget_material font-weight-bold ml-2 " required="" readonly>
    		{{$details->material_name}}
			  </label>
			 </td>
			 <td id="uitem_0"   style="width: 13%; text-align:right;">
			  <label  id="uom_0" name="uom[]" class="lget_material font-weight-bold ml-4 " readonly > {{$details->unit_notation}} </label>
			 </td>
			 <td id="qtyitem_0"   style="width: 13%; text-align:right;">
			  <label  id="qty_0" name="qty[]" class="lget_material font-weight-bold ml-4 " readonly > {{$details->qty}} </label>
			 </td>
			 </tr>
		   @endforeach
			 </tbody>
             </table>
            </div>
           </section>
	      </div> <!--card-body-->
	     </div> <!--main-card mb-3 card-->
	    </div> <!--tab-pane tabs-animation fade show active-->                        
	   </div> <!--tab-content-->
      </div> <!--app-main__inner-->
	@include('theme_layout/footer')
<script>

   var jq = $.noConflict();
   jq(document).ready(function(){
	   jq("#back").click(function(){
		   window.history.back();
	   })
	    $('#customer').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	  
   });
</script> 
   