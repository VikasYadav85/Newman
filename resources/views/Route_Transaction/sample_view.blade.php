@include('theme_layout/header')
@include('theme_layout/nav')
	<style>
		.loadering{
    position: absolute;
    top:0px;
    right:0px;
    width:100%;
    height:100%;
    background-color:#978e8e63;
    background-size:115px;
    background-repeat:no-repeat;
    background-position:center;
    z-index:10000000;
	}
		</style>
<div class="app-main__outer"> 
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
    <div class="page-title-heading">
     
	
	  Sample View
 
    </div>     <!--page-title-heading-->
                            
	<div class="page-title-actions"> 
     <div class="d-inline-block dropdown">
	  <a id="back" class="mt-3 btn btn-primary btn-lg text-white"> 
	   <i class="fa fa-arrow-left fa-w-20 text-white">
	   </i> Back</a>
     </div>
    </div>      <!--page-title-actions-->
   </div>        <!--page-title-wrapper-->
  </div>       <!--app-page-title-->            
					 
  <div class="tab-content">
   <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
	<div class="main-card mb-3 card">
	 <div class="card-body"><h5 class="card-title"></h5> 
	 <div class="loadering" style="display: none;"></div>
	  <form class="" data-toggle="validator" name="btnsubmit" id="btnsubmit" method="post">
	  {{ csrf_field() }}
	  

	  
	   <div class="form-group row"> 
	<div class="col-md-4">
		<div class="position-relative form-group">
		    <label  class="font-weight-bold" for="customer_type" class="">Nnvoice Number</label>
		    <input readonly autocomplete="off"  type="type" id="" name="" class="form-control" value="{{$getdata->invoice_number}}">
		</div>     <!--position-relative form-group--> 
	   </div> 

	   <div class="col-md-4">
		<div class="position-relative form-group">
		    <label  class="font-weight-bold" for="customer_type" class="">Invoice Date</label>
		  
		    <input  readonly autocomplete="off" type="text" id="invoice_date" name="invoice_date"VALUE="{{date('d-m-Y',strtotime($getdata->invoice_date))}}"class="form-control" required>
			  
		  
		</div>     <!--position-relative form-group--> 
	   </div>     

	 
	       
	   <div class="col-md-4"> 
		<div class="position-relative form-group">
		   <label  class="font-weight-bold ml-2" for="customer_type" class="">Warehouse</label>
		<input  readonly autocomplete="off" type="text" id="invoice_date" name="invoice_date"VALUE="{{$getdata->warehouse_code}} - {{$getdata->warehouse_name}}"class="form-control" required>
		</div>      <!--position-relative form-group--> 
	   </div> 

	   <div class="col-md-4"> 
		<div class="position-relative form-group">
		   <label  class="font-weight-bold ml-2" for="customer_type" class="">Salesman</label>
		<input  readonly autocomplete="off" type="text" id="invoice_date" name="invoice_date"VALUE="{{ucfirst($getdata->salesman_name)}}"class="form-control" required>
		</div>      <!--position-relative form-group--> 
	   </div>   
  <div class="col-md-4"> 
		<div class="position-relative form-group">
		   <label  class="font-weight-bold ml-2" for="customer_type" class="">Customer</label>
		<input  readonly autocomplete="off" type="text" id="invoice_date" name="invoice_date"VALUE="{{ucfirst($getdata->customer_name)}}"class="form-control" required>
		</div>      <!--position-relative form-group--> 
	   </div>   
      <div class="col-md-4">
		  <div class="position-relative form-group">
		    <label  class="font-weight-bold" for="customer_type" class="">Region</label>
		<input  readonly autocomplete="off" type="text" id="applied_by" name="applied_by"VALUE="{{$getdata->region_code}} - {{$getdata->region_name}}"class="form-control" required >
		  

		  </div>     <!--position-relative form-group--> 
	   </div>  

	    <div class="col-md-4">
		  <div class="position-relative form-group">
		    <label  class="font-weight-bold" for="customer_type" class="">Sub Region </label>
		<input  readonly autocomplete="off" type="text" id="applied_by" name="applied_by"VALUE="{{$getdata->sub_region_code}} - {{$getdata->sub_region_name}}"class="form-control" required >
		  

		  </div>     <!--position-relative form-group--> 
	   </div> 
	     <div class="col-md-4">
		  <div class="position-relative form-group">
		    <label  class="font-weight-bold" for="customer_type" class="">Route</label>
		<input  readonly autocomplete="off" type="text" id="applied_by" name="applied_by"VALUE=" {{$getdata->route_code}} - {{$getdata->route_name}}"class="form-control" required >
		  

		  </div>     <!--position-relative form-group--> 
	   </div>  
	     


	     <div class="col-md-4">
		  <div class="position-relative form-group">
		    <label  class="font-weight-bold" for="customer_type" class="">Trading Center</label>
		<input  readonly autocomplete="off" type="text" id="applied_by" name="applied_by"VALUE="{{$getdata->trading_center_code}} - {{$getdata->trading_name}}"class="form-control" required >
		  

		  </div>     <!--position-relative form-group--> 
	   </div>  


	    <div class="col-md-4">
		  <div class="position-relative form-group">
		    <label  class="font-weight-bold" for="customer_type" class="">Currency</label>
		<input  readonly autocomplete="off" type="text" id="applied_by" name="applied_by"VALUE="{{$getdata->currency_code}} - ({{$getdata->currency_notation}})"class="form-control" required >
		  

		  </div>     <!--position-relative form-group--> 
	   </div>  
	    <div class="col-md-4">
		  <div class="position-relative form-group">
		    <label  class="font-weight-bold" for="customer_type" class="">Trip</label>
		<input  readonly autocomplete="off" type="text" id="applied_by" name="applied_by"VALUE="{{$getdata->trip_code}}"class="form-control" required >
		  

		  </div>     <!--position-relative form-group--> 
	   </div>  
  <div class="col-md-4">
		  <div class="position-relative form-group">
		    <label  class="font-weight-bold" for="customer_type" class="">Created Date</label>
		<input  readonly autocomplete="off" type="text" id="applied_by" name="applied_by"VALUE="{{date('d-m-Y',strtotime($getdata->created_at))}}"class="form-control" required >
		  

		  </div>     <!--position-relative form-group--> 
	   </div>  
 <div class="col-md-4">
		  <div class="position-relative form-group">
		    <label  class="font-weight-bold" for="customer_type" class="">remark</label>
		<input  readonly autocomplete="off" type="text" id="applied_by" name="applied_by"VALUE="{{ucfirst($getdata->remark)}}"class="form-control" required >
		  

		  </div>     <!--position-relative form-group--> 
	   </div>  

		 </div>     <!--form-group row--> 


         <section> 
      <div class="panel panel-footer" >
	 <table class="table table-bordered" id="myTable" style="width:100%;">
        <thead id="dynmic_row">
            <tr> 
                <th style="min-width:100px; text-align: center;">Material Name</th>
                <th style="min-width:100px; text-align: center;">Quantity</th>
                <th style="min-width: 80px; text-align: center;">Uom</th>
                <th style="min-width: 80px; text-align: center;">Base Quantity</th>
            </tr>
        </thead>
        <tbody id="dynmic_body">
            <!-- Your PHP loop to generate table rows -->
            @foreach($getdetails as $details)
            <tr>
                <td><span>{{$details->material_code}}-{{$details->material_name}}</span></td>
                <td><span>{{$details->quantity}}</span></td>
                <td><span>{{$details->unit_notation}}</span></td>
                <td><span>{{$details->base_qty}}</span></td>
            </tr>
            @endforeach
             
        </tbody> 
		<table class="table table-bordered float-right" id="myTable" style="width:20%; ">
	<tbody>
	<tr>
                <td colspan="3" style="text-align: right; width:17%;"><strong>Total Quantity</strong></td>
                <td class=""id="totalBaseQty" style="text-align: center; width:17%;"></td>
            </tr>
	</tbody>
    </table>
	
	</table>
	
 
	   
					
					
	  </div>      
	
	 </form> 
	     
	 </div>     <!--card-body--> 
	</div>      <!--main-card mb-3 card--> 
   </div>      <!--tab-pane tabs-animation fade show active--> 
  </div>     <!--tab-content--> 
 </div>     <!--app-main__inner--> 

@include('theme_layout/footer')
       

 <script>
  
   var jq = $.noConflict();
	
   jq(document).ready(function(){
       window.onload = function() {
            var baseQtyElements = document.querySelectorAll("#dynmic_body td:nth-child(4) span");
            var totalBaseQty = 0;
            baseQtyElements.forEach(function(element) {
                totalBaseQty += parseInt(element.innerText);
            });
            document.getElementById("totalBaseQty").innerText = totalBaseQty;
        };
 
      
	   jq("#back").click(function(){
		   window.history.back();
	   });
<!--Trading Center-->
    $('#get_material_0').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
    $('#routename').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	$('#invoie_type').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	

 });
	
</script>	


    

	

