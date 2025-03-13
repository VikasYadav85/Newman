@include('theme_layout/header')
@include('theme_layout/nav')
<style>
 /* #reportdate
	{
		width:270px !important;

	} */
	 
   .canvasjs-chart-credit
{
    display: none !important;
}
/* .canvasjs-chart-canvas
{
	width: 100% !important; 
	height: 490px !important;
	 
} */
        
.switch {
  position: relative;
  display: inline-block;
  width: 60px;
  height: 34px;
}

.switch input { 
  opacity: 0;
  width: 0;
  height: 0;
}

.slider {
  position: absolute;
  cursor: pointer;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background-color: #ccc;
  -webkit-transition: .4s;
  transition: .4s;
}

.slider:before {
  position: absolute;
  content: "";
  height: 26px;
  width: 26px;
  left: 4px;
  bottom: 4px;
  background-color: white;
  -webkit-transition: .4s;
  transition: .4s;
}

input:checked + .slider {
  background-color: #2196F3;
}

input:focus + .slider {
  box-shadow: 0 0 1px #2196F3;
}

input:checked + .slider:before {
  -webkit-transform: translateX(26px);
  -ms-transform: translateX(26px);
  transform: translateX(26px);
}

/* Rounded sliders */
.slider.round {
  border-radius: 34px;
}

.slider.round:before {
  border-radius: 50%;
}

#target_graph-license-text{
	display: none !important;
}
.total{
	flex: 0 0 100%;
    max-width: 158%;
	max-height:100%
}
 
.month{
	margin:-64px 4px -138px 296px;
	padding:4.5rem 1rem; 
    width: 158%;
	height:100%;
}
.day{
	margin:-300px 4px -138px 856px;
	padding:1.5rem 1rem; 
    width: 158%;
	height:100%;
}


/* progress bar */
  
* {box-sizing: border-box}

.container {
  width: 100%;
  background-color: #ddd;
}

.skills {
  text-align: right;
  padding-top: 0px;
  padding-bottom: 10px;
  color: white;
}
  

/* tooltip */

.tooltip {
  position: relative;
  display: inline-block;
  border-bottom: 1px dotted black;
}

.tooltip .tooltiptext {
  visibility: hidden;
  width: 120px;
  background-color: black;
  color: #fff;
  text-align: center;
  border-radius: 6px;
  padding: 5px 0;

  /* Position the tooltip */
  position: absolute;
  z-index: 1;
}

.tooltip:hover .tooltiptext {
  visibility: visible;
}

.gradient-custom {
    /* fallback for old browsers */
    background: rgb(100, 181, 246);
  
    /* Chrome 10-25, Safari 5.1-6 */
    background: -webkit-linear-gradient(to bottom, rgba(106,17,203,0.5), rgba(37,117,252,0.5));
  
    /* W3C, IE 10+/ Edge, Firefox 16+, Chrome 26+, Opera 12+, Safari 7+ */
    background: linear-gradient(to bottom, rgb(100, 181, 246), rgb(100, 181, 246));
  }
  .gradient-custom1 {
    /* fallback for old browsers */
    background: #667eea;
  
    /* Chrome 10-25, Safari 5.1-6 */
    background: -webkit-linear-gradient(to bottom, rgba(102,126,234,0.5), rgba(118,75,162,0.5));
  
    /* W3C, IE 10+/ Edge, Firefox 16+, Chrome 26+, Opera 12+, Safari 7+ */
    background: linear-gradient(to bottom,#20c997, #20c997)
  }  
  .gradient-custom2 {
    /* fallback for old browsers */
    background: #48c6ef;
  
    /* Chrome 10-25, Safari 5.1-6 */
    background: -webkit-linear-gradient(to bottom, rgba(72,198,239,0.5), rgba(111,134,214,0.5));
  
    /* W3C, IE 10+/ Edge, Firefox 16+, Chrome 26+, Opera 12+, Safari 7+ */
    background: linear-gradient(to bottom, rgb(255 84 84 / 99%), rgb(255 84 89))
  }   
  .gradient-custom3 {
    /* fallback for old browsers */
    background: #4facfe;
  
    /* Chrome 10-25, Safari 5.1-6 */
    background: -webkit-linear-gradient(to bottom, rgba(79,172,254,0.5), rgba(0,242,254,0.5));
  
    /* W3C, IE 10+/ Edge, Firefox 16+, Chrome 26+, Opera 12+, Safari 7+ */
    background: linear-gradient(to bottom, rgb(227 174 0), rgb(227 174 0))
  }
  .gradient-custom4 {
    /* fallback for old browsers */
    background: #f093fb;
  
    /* Chrome 10-25, Safari 5.1-6 */
    background: -webkit-linear-gradient(to bottom, rgba(240,147,251,0.5), rgba(245,87,108,0.5));
  
    /* W3C, IE 10+/ Edge, Firefox 16+, Chrome 26+, Opera 12+, Safari 7+ */
    background: linear-gradient(to bottom, rgb(125, 140, 147), rgb(125, 140, 147));
  }
  .user-select-none{
	/* position: relative; */
    min-width: 270px !important;
    min-height: 200px;
    /* margin: -104px 0px -26px -60px; */
  } 
  .js-plotly-plot .plotly .main-svg {
    position: absolute;
	background: rgb(255 255 255 / 0%) !important;
    top: -61px;
    left: -64px;
    /* pointer-events: none; */
    /* height: 229px;
    width: 80%; */
  } 
  .js-plotly-plot .plotly .modebar {
    position: absolute;
    top: 2px;
    right: 2px;
	display:none;
}
</style>	
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css"/>
<link href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css" rel="stylesheet">
<link href="https://cdn.datatables.net/1.10.21/css/dataTables.bootstrap4.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<script src='https://kit.fontawesome.com/a076d05399.js' crossorigin='anonymous'></script>

  <div class="app-main__outer">
   <div class="app-main__inner">
    <div class="row">   
     <div class="col-md-12 card">
    
	  <div class="card-header-tab card-header-tab-animation card-header" style="height: 50px;">
	   <div class="card-header-title font-size-lg text-capitalize font-weight-normal icon-gradient bg-love-kiss"><i class="header-icon lnr-gift icon-gradient bg-love-kiss"> Order Analysis Dashboard  </i>
	  </div>
     </div>

		<div class="card-body">
		  <div class="row">

		  <div class="col-md-4"> 
		   <div id="reportdate" class="mb-2 " style="margin: 31px 0px 0 0px;font-size: 14px; font-weight: bold;">
			 <i class="fa fa-calendar"></i>&nbsp;
			  <span id="date_picker"></span> 
			  <!-- <i class="fa fa-caret-down"></i> -->
			</div> 
           </div>   
			 
		<div class="col-md-4">
		 <div class="position-relative form-group">
		  <label class="font-weight-bold mb-2 fontsize"  for="customer_name" class="">Order Type </label>
		   <select class="mb-2 form-control" name="order_type" id="order_type">
		   <!-- <option value=""></option>   -->
		    
			<option value="1">Key Account</option>  
			<option value="2">Distributor</option>  
			<option value="3">Pre Saler</option>  
			<option value="4">Merchandiser</option>  
	       	
		   </select>
		  </div>
		 </div>
		 
		<div class="col-md-4">
		 <div class="position-relative form-group">
		  <label class="font-weight-bold mb-2 fontsize"  for="customer_name" class=""> Specific Selection</label>
		  @if(count($distribute)< 0)
		   <select class="mb-2 form-control" name="distributer_id" id="distributer_id" >
		  </select>     
		  @else
		  <select class="mb-2 form-control" name="distributer_id" id="distributer_id" >
		    <option selected value="0" data-valuew="<?php echo $disId; ?>">Select All</option>
			 
        </select>
		  @endif   
		  </div>    
		 </div> 
		    
	 </div>

	<div class="tab-content">
	 <!-- Start Sales Dashboard -->
	  <div class="tab-pane show active" id="tab11" role="tabpanel">

	  <div class="row">
       <div class="col-md-3 mb-3">
        <div class="main-card card">
		 <div class="card-body" >
          <div class="row">	
      
           <div class="col-md-12">
            <div class="card-shadow-primary mb-3 widget-chart widget-chart2 text-left card gradient-custom text-white sales_click">  
			 <div class="widget-chat-wrapper-outer ">
			  <div class="widget-chart-content">
			   <h6 class="widget-subheading">Order
			   <i class="fas fa-poll ml-auto" aria-hidden="true" style='font-size:22px;color:#9b0000;'></i>
               </h6>
				<div class="widget-chart-flex">  
				 <div class="widget-numbers mb-0 w-100">
				  <div class="widget-chart-flex">
				   <div class="fsize-1">  
					<small  class="text-white" style="font-size:79%;">Total Order</small>
				 
					<small class="text-white" id="today_sales_count" style="font-size:79%;">{{$all_data_count}}
				 </small>
				   </div>
				   <img id="total_sales_data_img" style="width: 32px; height: 31px;" src="{{asset('/public/images/logos/load.png.gif')}}"   alt="Elite SoftLab" width="120" height="50">
				<div class="ml-auto">
				 <div class="widget-title ml-auto font-size-lg font-weight-normal text-muted fsize-1">
				  <span class="text-white" style="font-size:79%;">{{$currency->currency_notation}}</span>
				   <span class="text-white pl-2" id="today_sales" style="font-size:79%;">
				 
					  {{$all_data}} </span>
				 </div>       
				</div>          
			  </div>
		    </div>
	      </div>
        </div>
      </div>
    </div>
  </div> <!-- Col-md-12 -->

	 <div class="col-md-12">
      <div class="card-shadow-primary mb-3 widget-chart widget-chart2 text-left card gradient-custom1 text-white approved_click">
	   <div class="widget-chat-wrapper-outer">
		<div class="widget-chart-content">
		 <h6 class="widget-subheading">Approved Order
		 <i class="fas fa-check-circle ml-auto" aria-hidden="true" style='font-size:22px;color:#9b0000;'></i>
		 </h6>
		  <div class="widget-chart-flex">
		   <div class="widget-numbers mb-0 w-100">
	        <div class="widget-chart-flex">
		     <div class="fsize-1">
			   <small  class="text-white" style="font-size:79%;">Total Approved</small>
			    <small class="text-white" id="today_approved_data_count" style="font-size:79%;">{{$today_approved_count}} </small>
		      </div>   
			  <img id="total_approved_data_img" style="width: 32px; height: 31px;" src="{{asset('/public/images/logos/load.png.gif')}}"   alt="Elite SoftLab" width="120" height="50">
		   <div class="ml-auto">
			<div class="widget-title ml-auto font-size-lg font-weight-normal text-muted fsize-1">
			<span class="text-white" style="font-size:79%;">{{$currency->currency_notation}}</span>
					 <span class="text-white pl-2" id="today_approved_data" style="font-size:79%;">
					
				 {{$today_approved}}</span>
			</div>   
		  </div>  
	    </div>
	   </div>
	  </div>
	 </div>
	</div>
   </div>
 </div> <!-- Col-md-12 -->

    <div class="col-md-12">
     <div class="card-shadow-primary mb-3 widget-chart widget-chart2 text-left card gradient-custom2 text-white pending_click">
      <div class="widget-chat-wrapper-outer">
       <div class="widget-chart-content">
	    <h6 class="widget-subheading">Pending Order 
		<i class="fa fa-clock-o ml-auto" aria-hidden="true" style='font-size:22px;color:#9b0000;'></i>
		</h6>  
	     <div class="widget-chart-flex">
		  <div class="widget-numbers mb-0 w-100">
		   <div class="widget-chart-flex">
			<div class="fsize-1">
			  <small  class="text-white" style="font-size:79%;">Total Pending</small>
                <small class="text-white" id="today_pending_data_count" style="font-size:79%;">{{$today_pending_count}} </small>
			 </div>
			 <img id="total_pending_data_img" style="width: 32px; height: 31px;" src="{{asset('/public/images/logos/load.png.gif')}}"   alt="Elite SoftLab" width="120" height="50">
			<div class="ml-auto">
			 <div class="widget-title ml-auto font-size-lg font-weight-normal text-muted fsize-1">
			 <span class="text-white " style="font-size:79%;">{{$currency->currency_notation}}</span>
			  <span class="text-white pl-2" id="today_pending_data" style="font-size:79%;">
					   {{$today_pending}}</span>
			  </div>
			</div>
		   </div>
		  </div>
	     </div>
	    </div>
	  </div>
	</div>
   </div> <!-- Col-md-12 -->

   <div class="col-md-12">
    <div class="card-shadow-primary mb-3 widget-chart widget-chart2 text-left card gradient-custom3 text-white delivery_click">
	 <div class="widget-chat-wrapper-outer">
	  <div class="widget-chart-content">
	   <h6 class="widget-subheading">Delivery Note 
	   <i class='fas fa-shipping-fast ml-auto' style='font-size:22px;color:#9b0000;'></i>
	   </h6>
	    <div class="widget-chart-flex">
	     <div class="widget-numbers mb-0 w-100">
		  <div class="widget-chart-flex">
		   <div class="fsize-1">
		      <small  class="text-white" style="font-size:79%;">Total Delivery</small>
			 
			  <small class="text-white" id="today_delivery_data_count" style="font-size:79%;">{{$today_delivery_note_count}} </small>
		   </div>
		   <img id="total_delivery_data_img" style="width: 32px; height: 31px;" src="{{asset('/public/images/logos/load.png.gif')}}"   alt="Elite SoftLab" width="120" height="50">
			<div class="ml-auto">
			 <div class="widget-title ml-auto font-size-lg font-weight-normal text-muted fsize-1">
			 <span class="text-white " style="font-size:79%;">{{$currency->currency_notation}}</span>
				<span class="text-white pl-2" id="today_delivery_data" style="font-size:79%;">
				 
			    {{$today_delivery_note}} </span>
			 </div>
			</div>
		   </div>
	      </div>
	     </div>
	    </div>
	   </div>
	  </div>
     </div> <!-- Col-md-12 -->

  <div class="col-md-12">
   <div class="card-shadow-primary mb-3 widget-chart widget-chart2 text-left card gradient-custom4 text-white invoice_click">
	 <div class="widget-chat-wrapper-outer">
	  <div class="widget-chart-content">
	   <h6 class="widget-subheading">Invoice 
	   <i class='fas fa-file-invoice-dollar ml-auto' style='font-size:22px;color:#9b0000;'></i>
           
	   </h6>
	    <div class="widget-chart-flex">
	     <div class="widget-numbers mb-0 w-100">
	      <div class="widget-chart-flex">
		   <div class="fsize-1">

		     <small  class="text-white" style="font-size:79%;">Total Invoice</small>
			 <small class="text-white" id="today_invoice_data_count" style="font-size:79%;">{{$today_invoice_data_count}} </small>
		   </div>
		   <img id="total_invoice_data_img" style="width: 32px; height: 31px;" src="{{asset('/public/images/logos/load.png.gif')}}" alt="Elite SoftLab" width="120" height="50">
		  <div class="ml-auto">
		   <div class="widget-title ml-auto font-size-lg font-weight-normal text-muted fsize-1">
			<span class="text-white " style="font-size:79%;">{{$currency->currency_notation}}</span>
			<span class="text-white pl-2" id="today_invoice_data" style="font-size:79%;">
			  
			  {{$today_invoice_data}} </span>
           
		   </div>  
		  </div>
	     </div>
	    </div>
	   </div>
	  </div>
     </div>
    </div>
   </div> <!-- Col-md-12 -->

  </div>
 </div>
 </div><!-- Card Body -->
  

  
   </div><!-- row -->

   <div class="col-md-6">
	 <div class="main-card card">
	  <div class="card-body" style="height: 600px; ">
	   <h5 class="card-title mb-5" id="brand_month_text1">Order Trends (Based on Date)</h5>
		<div id="year_wise_sales1" > 
			<center>
		<img id="total_sales_img" style="width: 15%; height: 15%;" src="{{asset('/public/images/logos/load.png.gif')}}"   alt="Elite SoftLab" width="120" height="50"> </center>
		 </div>
		
	   </div>  
	  </div>        
	 </div> 

    <div class="col-md-3 mb-3"> 

	 <div class="main-card card mb-2" style="width: 100%; ">
	  <div class="card-body" style="height: 290px; ">
	   <h5 class="card-title" id="brand_month_text">Order Fullfill Rate</h5>
	     <div id="target_graph" style="height:95%;">
		  </div>
        </div>
       </div>   

	  <div class="main-card card" style="width: 100%; ">
	   <div class="card-body" style="height: 300px; ">
	     <h5 class="card-title" id="brand_month_text">Otif Hours</h5>
	     <div id="target_graph12" style="height:80%;">
		  </div>
	   </div>
      </div>   

     </div> 
 
     
    </div> 
        
	<div class="row">
	 <div class="col-md-12">
	  <div class="main-card card">
	 
	   <div class="card-body table-responsive all_table_sales" style="display:none;">
	      
		 <table class="table stripe row-border order-column " style="width:100%; height: 100%; overflow-x:auto;">
		  <thead>   
			<tr>
				<th style="min-width:110px; text-align: center;">Order No.</th>
				<th style="min-width:175px; text-align: center;">Order Date</th>
				<th style="min-width:175px; text-align: center;">Approved Date</th>
				<th style="min-width:130px; text-align: center;">Distributor Name	</th>
				<th style="min-width:121px; text-align: center;">Order Value</th>
				<th style="min-width:99px; text-align: center;">Invoice Value</th>
			</tr>   
		  </thead>
			<tbody id="distributer_salesdataa">           
			 </tbody>
			</table>
           </div>

		   <div class="card-body table-responsive table_sales" style="display:none;">  
		  
		 <table class="table table-bordered" style="width:100%; height: 100%; overflow-x:auto;">
		  <thead>   
			<tr>
				<th style="min-width:110px; text-align: center;">Order No.</th>
				<th style="min-width:175px; text-align: center;">Order Date</th>
				<th style="min-width:175px; text-align: center;">Approved Date</th>
				<th style="min-width:130px; text-align: center;">Customer Name	</th>
				<th style="min-width:121px; text-align: center;">Order Value</th>
				<th style="min-width:99px;  text-align: center;">Invoice Value</th>
			</tr>   
		  </thead>
			 <tbody id="salesdataa">
			    
			 </tbody>  
			</table>
           </div>

		 <div class="card-body table-responsive table_approved" style="display:none;">
		     
		 <table class="table table-bordered" style="width:100%; height: 100%; overflow-x:auto;">
		  <thead>   
			<tr>
				<th style="min-width:110px; text-align: center;">Order No.</th>
				<th style="min-width:175px; text-align: center;">Order Date</th>
				<th style="min-width:175px; text-align: center;">Approved Date</th>
				<th style="min-width:130px; text-align: center;">Customer Name	</th>
				<th style="min-width:121px; text-align: center;">Order Value</th>
				<th style="min-width:99px;  text-align: center;">Invoice Value</th>
			</tr>   
		  </thead>
			 <tbody id="approveddataa">
			 
			 </tbody>  
			</table>
           </div>

		   <div class="card-body table-responsive table_approved_distributer" style="display:none;">
		     
		 <table class="table table-bordered" style="width:100%; height: 100%; overflow-x:auto;">
		  <thead>   
			<tr>
				<th style="min-width:110px; text-align: center;">Order No.</th>
				<th style="min-width:175px; text-align: center;">Order Date</th>
				<th style="min-width:175px; text-align: center;">Approved Date</th>
				<th style="min-width:130px; text-align: center;">Distributor Name	</th>
				<th style="min-width:121px; text-align: center;">Order Value</th>
				<th style="min-width:99px;  text-align: center;">Invoice Value</th>
			</tr>   
		  </thead>
			 <tbody id="approveddataa_distributer">
			 
			 </tbody>  
			</table>
           </div>

		   <div class="card-body table-responsive table_pending" style="display:none;">  
		    
		 <table class="table table-bordered" style="width:100%; height: 100%; overflow-x:auto;">
		  <thead>   
			<tr>
				<th style="min-width:110px; text-align: center;">Order No.</th>
				<th style="min-width:175px; text-align: center;">Order Date</th>
				<th style="min-width:130px; text-align: center;">Customer Name	</th>
				<th style="min-width:121px; text-align: center;">Order Value</th>
				<th style="min-width:99px;  text-align: center;">Pending Days</th>
			</tr>   
		  </thead>
			 <tbody id="pendingdataa">
			 
			 </tbody>  
			</table>
           </div>

		   <div class="card-body table-responsive table_distributer_pending" style="display:none;">  
		    
		 <table class="table table-bordered" style="width:100%; height: 100%; overflow-x:auto;">
		  <thead>   
			<tr>
				<th style="min-width:110px; text-align: center;">Order No.</th>
				<th style="min-width:175px; text-align: center;">Order Date</th>
				<th style="min-width:130px; text-align: center;">Distributor Name	</th>
				<th style="min-width:121px; text-align: center;">Order Value</th>
				<th style="min-width:99px;  text-align: center;">Pending Days</th>
			</tr>   
		  </thead>
			 <tbody id="distributerpendingdataa">
			 
			 </tbody>  
			</table>
           </div>
		   
		 <div class="card-body table-responsive table_delivery" style="display:none;">    
		 <table class="table table-bordered" style="width:100%; height: 100%; overflow-x:auto;">
		  <thead>   
			<tr>
				<th style="min-width:110px; text-align: center;">Delivery Number</th>
				<th style="min-width:175px; text-align: center;">Delivery Date</th>
				<th style="min-width:175px; text-align: center;">Order Number</th>
				<th style="min-width:130px; text-align: center;">Customer</th>
				<th style="min-width:121px; text-align: center;">Order Value</th>
				<th style="min-width:99px;  text-align: center;">Delivery Value</th>
			</tr>   
		  </thead>
			 <tbody id="deliverydataa">
			 
			 </tbody>  
			</table>
           </div>

		<div class="card-body table-responsive table_delivery_distributer" style="display:none;">    
		 <table class="table table-bordered" style="width:100%; height: 100%; overflow-x:auto;">
		  <thead>   
			<tr>
			    <th style="min-width:110px; text-align: center;">Delivery Number</th>
				<th style="min-width:175px; text-align: center;">Delivery Date</th>
				<th style="min-width:175px; text-align: center;">Order Number</th>
				<th style="min-width:130px; text-align: center;">Distributor Name</th>
				<th style="min-width:121px; text-align: center;">Order Value</th>
				<th style="min-width:99px;  text-align: center;">GRN Value</th>
			</tr>   
		  </thead>
			 <tbody id="deliverydataa_distributer">
			 
			 </tbody>  
			</table>
           </div>

		   <div class="card-body table-responsive table_invoice_data" style="display:none;">    
		 <table class="table table-bordered" style="width:100%; height: 100%; overflow-x:auto;">
		  <thead>   
			<tr>
			    <th style="min-width:110px; text-align: center;">Invoice Number</th>
				<th style="min-width:175px; text-align: center;">Invoice Date</th>
				<th style="min-width:175px; text-align: center;">Order Number</th>
				<th style="min-width:130px; text-align: center;">Customer</th>
				<th style="min-width:121px; text-align: center;">Order Value</th>
				<th style="min-width:99px;  text-align: center;">Invoice Value</th>
			</tr>   
		  </thead>
			 <tbody id="invoicedataa">
			 
			 </tbody>  
			</table>
           </div>

	   <div class="card-body table-responsive table_invoice_dta_distributer" style="display:none;">    
		 <table class="table table-bordered" style="width:100%; height: 100%; overflow-x:auto;">
		  <thead>   
			<tr>
			    <th style="min-width:110px; text-align: center;">Invoice Number</th>
				<th style="min-width:175px; text-align: center;">Invoice Date</th>
				<th style="min-width:175px; text-align: center;">Order Number</th>
				<th style="min-width:130px; text-align: center;">Distibutor Name</th>
				<th style="min-width:121px; text-align: center;">GRN Value</th>
				<th style="min-width:99px;  text-align: center;">Invoice Value</th>
			</tr>   
		  </thead>
			 <tbody id="invoicedataa_distributer">
			 
			 </tbody>  
			</table>
           </div>

		 </div>
		</div>  

	</div><!-- row -->
 
	    
     </div>
    <!-- End Sales Dashboard -->
   <!-- Start customer Dashboard -->	
  </div>
 </div>
</div> <!--app-main__outer-->
</div>

@include('theme_layout/footer')

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.sumoselect/3.0.2/jquery.sumoselect.min.js"></script>
<style>
	  .align_right{
		text-align: right  !important; 
	 }
	 .align_left{
		text-align: left  !important; 
	 }
	 
	 </style>   
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js" defer>
 </script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.18.1/moment.min.js"></script>
<script>
	var jq = $.noConflict();

//   //here for date picker
	$(function() {

	var start = moment().subtract(6,'days');
	var end = moment();
		
	function cb(start, end) {
		$('#reportdate span').html(start.format('MMMM D, YYYY')+'-'+end.format('MMMM D, YYYY'));
	}   

	$('#reportdate').daterangepicker({
		startDate: start,
		endDate: end,
		ranges: {
			'Today': [moment(), moment()],
			'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
			'Last 7 Days': [moment().subtract(6, 'days'), moment()],
			'Last 30 Days': [moment().subtract(29, 'days'), moment()],
			'This Month': [moment().startOf('month'), moment().endOf('month')],
			'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
			}
	}, cb);   

	cb(start, end);

	});	
 
   jq(document).ready(function(){
	 
	  jq('#order_type').SumoSelect();
	  jq('#distributer_id').SumoSelect();
	    //   all_distributer=0;
	    //   order_type=0;
		var order_type = jq('#order_type').val();
         if(order_type== 1){ 
			 var report_date =  $('#reportdate').text();  
			var result=report_date.split("-"); 
			var from_date = new Date(result[0]).toLocaleDateString('fr-CA');
			var to_date=new Date(result[1]).toLocaleDateString('fr-CA');
			var year = new Date().getFullYear();
			const d = new Date();
			let month = d.getMonth();
             
			var distributer_value = jq('#distributer_id').val();
			 
		  if(distributer_value== 0){
       
			//   var element = $(this).find('option:selected'); 
			 var distributer_id = jq('#distributer_id').find('option:selected').attr("data-valuew");
			  all_distributer= distributer_id; 
			}else{

			var distributer_id = jq('#distributer_id').val();
			  all_distributer= distributer_id; 
			}  
           get_distributer(order_type);
	 
        }
               
		//On Order Type Change  
		jq("#order_type").change(function(){ 
		   var order_type = jq('#order_type').val();
		 get_distributer(order_type);
		 
		});  
		 
		jq("#distributer_id").change(function(){ 
           
			var report_date =  $('#reportdate').text();  
			var result=report_date.split("-"); 
			var from_date = new Date(result[0]).toLocaleDateString('fr-CA');
			var to_date=new Date(result[1]).toLocaleDateString('fr-CA');
			var year = new Date().getFullYear();
			const d = new Date();
			let month = d.getMonth();
           
		    var order_type = jq('#order_type').val();
            var distributer_value = jq('#distributer_id').val();
           
		if(distributer_value == 0){

			var element = $(this).find('option:selected'); 
			var distributer_id = element.attr("data-valuew");
			 all_distributer= distributer_id; 
			}else{

			var distributer_id = jq('#distributer_id').val();
			all_distributer= distributer_id; 
			}
			jq('#total_sales_img').show();
			jq('#total_sales_data_img').show();
			jq('#total_approved_data_img').show();
			jq('#total_pending_data_img').show();
			jq('#total_delivery_data_img').show();
			jq('#total_invoice_data_img').show();
			$('.table_approved_distributer').hide(); 

			$('.table_approved').hide(); 
			$('.table_pending').hide();
			$('.table_distributer_pending').hide();
			$('.table_delivery').hide(); 
			$('.table_invoice_data').hide(); 
			$('.table_invoice_dta_distributer').hide();

         today_sales(from_date,to_date,order_type,all_distributer);
         today_approved_data(from_date,to_date,order_type,all_distributer);
         today_pending_data(from_date,to_date,order_type,all_distributer);
         today_delivery_data(from_date,to_date,order_type,all_distributer);
         today_invoice_data(from_date,to_date,order_type,all_distributer);
		 today_otif_hours_kpi(from_date,to_date,order_type,all_distributer)

		 today_sales_count(from_date,to_date,order_type,all_distributer);
         today_approved_data_count(from_date,to_date,order_type,all_distributer);
         today_pending_data_count(from_date,to_date,order_type,all_distributer);
         today_delivery_data_count(from_date,to_date,order_type,all_distributer);
         today_invoice_data_count(from_date,to_date,order_type,all_distributer);
         today_sales_chart(year,order_type,all_distributer);
		 today_gauge_chart_kpi(from_date,to_date,order_type,all_distributer)
		 if(order_type==1 || order_type==3){
			 
            $('.table_sales').show(); 
		    $('.all_table_sales').hide(); 

		   today_sales_list(from_date,to_date,order_type,all_distributer);
		 }
		 else
		  {
		    $('.all_table_sales').show(); 
            $('.table_sales').hide(); 

		   today_sales_list(from_date,to_date,order_type,all_distributer);

		  }

		});  
       
		//date filter start
		 
		setTimeout(function(){
			 
			var report_date =  $('#reportdate').text();
		    var result=report_date.split("-");
	        var from_date = new Date(result[0]).toLocaleDateString('fr-CA');
		    var to_date=new Date(result[1]).toLocaleDateString('fr-CA');
		    var year = new Date().getFullYear();
            
			$('.table_approved').hide(); 
			$('.table_pending').hide();
			$('.table_distributer_pending').hide();
			$('.table_delivery').hide(); 
			$('.table_approved_distributer').hide(); 
            $('.table_invoice_data').hide(); 
			$('.table_invoice_dta_distributer').hide();

			today_sales(from_date,to_date,order_type,all_distributer);
			today_approved_data(from_date,to_date,order_type,all_distributer);
			today_pending_data(from_date,to_date,order_type,all_distributer);
			today_delivery_data(from_date,to_date,order_type,all_distributer);
			today_invoice_data(from_date,to_date,order_type,all_distributer);
			today_gauge_chart_kpi(from_date,to_date,order_type,all_distributer)
			today_otif_hours_kpi(from_date,to_date,order_type,all_distributer)

			today_sales_count(from_date,to_date,order_type,all_distributer);
			today_approved_data_count(from_date,to_date,order_type,all_distributer);
			today_pending_data_count(from_date,to_date,order_type,all_distributer);
			today_delivery_data_count(from_date,to_date,order_type,all_distributer);
			today_invoice_data_count(from_date,to_date,order_type,all_distributer);
			today_sales_chart(year,order_type,all_distributer);
		    if(order_type==1 || order_type==3){
			 
			 $('.table_sales').show(); 
			 $('.all_table_sales').hide(); 
 
			today_sales_list(from_date,to_date,order_type,all_distributer);
		  }
		  else
		   {
			 $('.all_table_sales').show(); 
			 $('.table_sales').hide(); 
 
			today_sales_list(from_date,to_date,order_type,all_distributer);
 
		   }   
		    
			}, 1000);
			
     	jq(".applyBtn").click(function(){
			
					jq('#total_sales_img').show();
					jq('#total_sales_data_img').show();
					jq('#total_approved_data_img').show();
					jq('#total_pending_data_img').show();
					jq('#total_delivery_data_img').show();
					jq('#total_invoice_data_img').show();
						
					$('.table_approved').hide(); 
					$('.table_pending').hide();
					$('.table_distributer_pending').hide();
					$('.table_delivery').hide(); 
					$('.table_approved_distributer').hide(); 
					$('.table_invoice_data').hide(); 
					$('.table_invoice_dta_distributer').hide();

					var report_date =  $('.drp-selected').text();
					var result=report_date.split("-");
				    var from_date = new Date(result[0]).toLocaleDateString('fr-CA');
					var to_date=new Date(result[1]).toLocaleDateString('fr-CA');
					var year = new Date().getFullYear();
			    
					 
				    today_sales(from_date,to_date,order_type,all_distributer);
					today_approved_data(from_date,to_date,order_type,all_distributer);
					today_pending_data(from_date,to_date,order_type,all_distributer);
					today_delivery_data(from_date,to_date,order_type,all_distributer);
					today_invoice_data(from_date,to_date,order_type,all_distributer);
					today_gauge_chart_kpi(from_date,to_date,order_type,all_distributer)
					today_otif_hours_kpi(from_date,to_date,order_type,all_distributer)

					today_sales_count(from_date,to_date,order_type,all_distributer);
					today_approved_data_count(from_date,to_date,order_type,all_distributer);
					today_pending_data_count(from_date,to_date,order_type,all_distributer);
					today_delivery_data_count(from_date,to_date,order_type,all_distributer);
					today_invoice_data_count(from_date,to_date,order_type,all_distributer);
					today_sales_chart(year,order_type,all_distributer);
					 
					if(order_type==1 || order_type==3){
			 
						$('.table_sales').show(); 
						$('.all_table_sales').hide(); 
			
						today_sales_list(from_date,to_date,order_type,all_distributer);
					}
					else
					{
						$('.all_table_sales').show(); 
						$('.table_sales').hide(); 
			
						today_sales_list(from_date,to_date,order_type,all_distributer);
			
					}
 
		})

		 jq(".ranges ul li ").click(function(){
			 
			   var label= jq(this).text();
			 if(!label.localeCompare('Custom Range')==0){
			      
				setTimeout(function(){
					jq('#total_sales_img').show();
					jq('#total_sales_data_img').show();
					jq('#total_approved_data_img').show();
					jq('#total_pending_data_img').show();
					jq('#total_delivery_data_img').show();
					jq('#total_invoice_data_img').show();

					$('.table_approved').hide(); 
					$('.table_pending').hide();
					$('.table_distributer_pending').hide();
					$('.table_delivery').hide(); 
					$('.table_approved_distributer').hide(); 
					$('.table_invoice_data').hide(); 
					$('.table_invoice_dta_distributer').hide();

					var report_date =  $('#reportdate').text();
					var result=report_date.split("-");
				    var from_date = new Date(result[0]).toLocaleDateString('fr-CA');
					var to_date=new Date(result[1]).toLocaleDateString('fr-CA');
					var year = new Date().getFullYear();

				    today_sales(from_date,to_date,order_type,all_distributer);
					today_approved_data(from_date,to_date,order_type,all_distributer);
					today_pending_data(from_date,to_date,order_type,all_distributer);
					today_delivery_data(from_date,to_date,order_type,all_distributer);
					today_invoice_data(from_date,to_date,order_type,all_distributer);
					today_otif_hours_kpi(from_date,to_date,order_type,all_distributer)

					today_sales_count(from_date,to_date,order_type,all_distributer);
					today_approved_data_count(from_date,to_date,order_type,all_distributer);
					today_pending_data_count(from_date,to_date,order_type,all_distributer);
					today_delivery_data_count(from_date,to_date,order_type,all_distributer);
					today_invoice_data_count(from_date,to_date,order_type,all_distributer);
					today_sales_chart(year,order_type,all_distributer);
					today_gauge_chart_kpi(from_date,to_date,order_type,all_distributer)
                     
					if(order_type==1 || order_type==3){
			 
						$('.table_sales').show(); 
						$('.all_table_sales').hide(); 
			
						today_sales_list(from_date,to_date,order_type,all_distributer);
					}
					else
					{
						$('.all_table_sales').show(); 
						$('.table_sales').hide(); 
			
						today_sales_list(from_date,to_date,order_type,all_distributer);
			
					}  

				}, 1000);
			}
		})  
     
		//date filter end

		$(".sales_click").click(function(){
			// jq('#total_sales_img').show();

			var report_date =  $('#reportdate').text();  
			var result=report_date.split("-"); 
			var from_date = new Date(result[0]).toLocaleDateString('fr-CA');
			var to_date=new Date(result[1]).toLocaleDateString('fr-CA');
			var year = new Date().getFullYear();
			const d = new Date();
			let month = d.getMonth();

			var order_type = jq('#order_type').val();
            var distributer_value = jq('#distributer_id').val();
		  if(distributer_value== 0){
       
			// var element = $(this).find('option:selected'); 
			var distributer_id = jq('#distributer_id').find('option:selected').attr("data-valuew");
			 
			all_distributer= distributer_id; 
			}else{

			var distributer_id = jq('#distributer_id').val();
			all_distributer= distributer_id; 
			}  
			 
			 
			$('.table_approved').hide(); 
			$('.table_pending').hide();
			$('.table_distributer_pending').hide();
			$('.table_delivery_distributer').hide();

			$('.table_delivery').hide(); 
			$('.table_approved_distributer').hide(); 
            $('.table_invoice_data').hide(); 
			$('.table_invoice_dta_distributer').hide();
			today_gauge_chart_kpi(from_date,to_date,order_type,all_distributer)

			if(order_type==1 || order_type==3){
			     
			 $('.table_sales').show(); 
			 $('.all_table_sales').hide(); 
			 today_sales_chart(year,order_type,all_distributer);
 
			today_sales_list(from_date,to_date,order_type,all_distributer);
		  }
		  else
		   {
			 $('.all_table_sales').show(); 
			 $('.table_sales').hide(); 
			 today_sales_chart(year,order_type,all_distributer);
 
			today_sales_list(from_date,to_date,order_type,all_distributer);
 
		   }
        
          });

		  $(".approved_click").click(function(){
			// jq('#total_sales_img').show();

			var report_date =  $('#reportdate').text();  
			var result=report_date.split("-"); 
			var from_date = new Date(result[0]).toLocaleDateString('fr-CA');
			var to_date=new Date(result[1]).toLocaleDateString('fr-CA');
			var year = new Date().getFullYear();
			const d = new Date();
			let month = d.getMonth();

			var order_type = jq('#order_type').val();
            var distributer_value = jq('#distributer_id').val();

		  if(distributer_value== 0){
			// var element = $(this).find('option:selected'); 
			var distributer_id = jq('#distributer_id').find('option:selected').attr("data-valuew");
 
			all_distributer= distributer_id; 
			}else{

			var distributer_id = jq('#distributer_id').val();
			all_distributer= distributer_id; 
			}  
           
			$('.all_table_sales').hide(); 
			$('.table_sales').hide(); 
			$('.table_pending').hide(); 
			$('.table_distributer_pending').hide();
            $('.table_delivery').hide();
			$('.table_delivery_distributer').hide();

            $('.table_invoice_data').hide(); 
			$('.table_invoice_dta_distributer').hide();
		    
		    today_approved_chart(year,order_type,all_distributer) 
			if(order_type==1 || order_type==3){
			 
			 $('.table_approved').show(); 
 
			 $('.table_approved_distributer').hide(); 

 
			 today_approved_list(from_date,to_date,order_type,all_distributer);
		  }
		  else
		   {
			$('.table_approved_distributer').show(); 
 
			$('.table_approved').hide();
 
			 today_approved_list(from_date,to_date,order_type,all_distributer);
 
		   }

          });

		  $(".pending_click").click(function(){
			// jq('#total_sales_img').show();
			var report_date =  $('#reportdate').text();  
			var result=report_date.split("-"); 
			var from_date = new Date(result[0]).toLocaleDateString('fr-CA');
			var to_date=new Date(result[1]).toLocaleDateString('fr-CA');
			var year = new Date().getFullYear();
			const d = new Date();
			let month = d.getMonth();

			var order_type = jq('#order_type').val();
            var distributer_value = jq('#distributer_id').val();

		  if(distributer_value== 0){
			// var element = $(this).find('option:selected'); 
			var distributer_id = jq('#distributer_id').find('option:selected').attr("data-valuew");
 
			all_distributer= distributer_id; 
			}else{

			var distributer_id = jq('#distributer_id').val();
			all_distributer= distributer_id; 
			}  
           
			$('.all_table_sales').hide(); 
			$('.table_sales').hide(); 
			$('.table_approved').hide(); 
			$('.table_delivery').hide(); 
			$('.table_delivery_distributer').hide();

			$('.table_approved_distributer').hide(); 
			$('.table_invoice_data').hide(); 
			$('.table_invoice_dta_distributer').hide();
			if(order_type==1 || order_type==3){
				$('.table_pending').show(); 
				$('.table_distributer_pending').hide();

				today_pending_list(from_date,to_date,order_type,all_distributer);
         	}else{
			$('.table_distributer_pending').show();
			$('.table_pending').hide(); 

			 today_distributer_pending_list(from_date,to_date,order_type,all_distributer);

			}
		     today_pending_chart(year,order_type,all_distributer)
			 
          });

		  $(".delivery_click").click(function(){
			// jq('#total_sales_img').show();
			var report_date =  $('#reportdate').text();  
			var result=report_date.split("-"); 
			var from_date = new Date(result[0]).toLocaleDateString('fr-CA');
			var to_date=new Date(result[1]).toLocaleDateString('fr-CA');
			var year = new Date().getFullYear();
			const d = new Date();
			let month = d.getMonth();

			var order_type = jq('#order_type').val();
            var distributer_value = jq('#distributer_id').val();

		  if(distributer_value== 0){
			// var element = $(this).find('option:selected'); 
			var distributer_id = jq('#distributer_id').find('option:selected').attr("data-valuew");
 
			all_distributer= distributer_id; 
			}else{

			var distributer_id = jq('#distributer_id').val();
			all_distributer= distributer_id; 
			}  
           
			$('.all_table_sales').hide(); 
			$('.table_sales').hide(); 
			$('.table_approved').hide(); 
			$('.table_pending').hide();
			$('.table_distributer_pending').hide(); 
			$('.table_invoice_data').hide(); 
			$('.table_invoice_dta_distributer').hide(); 
		    $('.table_approved_distributer').hide(); 
          if(order_type==1 || order_type==3){
			$('.table_delivery').show();
			$('.table_delivery_distributer').hide();

			today_delivery_list(from_date,to_date,order_type,all_distributer);

		  }else{
			$('.table_delivery').hide();
			$('.table_delivery_distributer').show();

			today_delivery_list(from_date,to_date,order_type,all_distributer);

		  }
		today_delivery_chart(year,order_type,all_distributer)
			 
          });

		  $(".invoice_click").click(function(){
			// jq('#total_sales_img').show();
			var report_date =  $('#reportdate').text();  
			var result=report_date.split("-"); 
			var from_date = new Date(result[0]).toLocaleDateString('fr-CA');
			var to_date=new Date(result[1]).toLocaleDateString('fr-CA');
			var year = new Date().getFullYear();
			const d = new Date();
			let month = d.getMonth();

			var order_type = jq('#order_type').val();
            var distributer_value = jq('#distributer_id').val();

		  if(distributer_value== 0){
			// var element = $(this).find('option:selected'); 
			var distributer_id = jq('#distributer_id').find('option:selected').attr("data-valuew");
 
			all_distributer= distributer_id; 
			}else{

			var distributer_id = jq('#distributer_id').val();
			all_distributer= distributer_id; 
			}  
           
			$('.all_table_sales').hide(); 
			$('.table_sales').hide(); 
			$('.table_approved').hide(); 
			$('.table_pending').hide();
			$('.table_distributer_pending').hide();   
			$('.table_delivery').hide();
			$('.table_delivery_distributer').hide(); 
			if(order_type==1 || order_type==3){
				$('.table_invoice_data').show(); 
			    $('.table_invoice_dta_distributer').hide();
			   today_invoice_list(from_date,to_date,order_type,all_distributer);
			}else{
				$('.table_invoice_data').hide(); 
			    $('.table_invoice_dta_distributer').show();
			   today_invoice_list(from_date,to_date,order_type,all_distributer);
			}
			
		today_invoice_chart(year,order_type,all_distributer)
		today_otif_hours_kpi(from_date,to_date,order_type,all_distributer)
			 
          });
  

		//Getting customer based on customer type
		function get_distributer(order_type)
		{
			
			jq.ajax({
			url: "{{ URL('get_order_distributer/') }}"+"/" +order_type,       
			type:"GET",
			success:function(respons)
			{
				if(respons)
				{	     
				jq('#distributer_id').html(respons); 
				jq('#distributer_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
				jq('#distributer_id')[0].sumo.reload();  
				}    
			}   
			});   
		}

		
		function today_sales_list(from_date,to_date,all_order_type,all_distributer)
		{ 
			jq.ajax({
				url: "{{ URL('fetch_today_sales_order_dashboard_list/') }}"+"/" +from_date+"/" +to_date+"/"+all_order_type+"/"+all_distributer,  
				type:"GET",
			   success:function(respons)
				{
					jq('#total_sales_img').hide();
		 
					var data = jQuery.parseJSON(respons);  
					 
			          $('#salesdataa').html(data.html);
			          $('#distributer_salesdataa').html(data.html);
					  
				}
			});
		}

		function today_sales_chart(year,all_order_type,all_distributer)
		{ 
			jq.ajax({
				url: "{{ URL('fetch_today_sales_order_dashboard_chart/') }}"+"/" +year+"/"+all_order_type+"/"+all_distributer,  
				type:"GET",
			   success:function(respons)
				{
					order_month_graph(respons);
					jq('#total_sales_img').hide();
  
				}
			});
		}

		function today_approved_chart(year,all_order_type,all_distributer)
		{ 
			jq.ajax({
				url: "{{ URL('fetch_today_sales_approved_dashboard_chart/') }}"+"/" +year+"/"+all_order_type+"/"+all_distributer,  
				type:"GET",
			   success:function(respons)
				{
					approved_month_graph(respons);
					jq('#total_sales_img').hide();
  
				}
			});
		}

		function today_pending_chart(year,all_order_type,all_distributer)
		{ 
			jq.ajax({
				url: "{{ URL('fetch_today_sales_pending_dashboard_chart/') }}"+"/" +year+"/"+all_order_type+"/"+all_distributer,  
				type:"GET",
			   success:function(respons)
				{
					pending_month_graph(respons);
					jq('#total_sales_img').hide();
 
				}
			});
		}

		function today_delivery_chart(year,all_order_type,all_distributer)
		{ 
			jq.ajax({
				url: "{{ URL('fetch_today_sales_devilery_data_dashboard_chart/') }}"+"/" +year+"/"+all_order_type+"/"+all_distributer,  
				type:"GET",
			   success:function(respons)
				{
					delivery_month_graph(respons);
					jq('#total_sales_img').hide();

 
				}
			});
		}

		function today_invoice_chart(year,all_order_type,all_distributer)
		{ 
			jq.ajax({
				url: "{{ URL('fetch_today_sales_invoice_data_dashboard_chart/') }}"+"/" +year+"/"+all_order_type+"/"+all_distributer,  
				type:"GET",
			   success:function(respons)
				{
					invoice_month_graph(respons);
					jq('#total_sales_img').hide();
 
				}
			});
		}

		function today_gauge_chart_kpi(from_date,to_date,all_order_type,all_distributer)
		{ 
			jq.ajax({
				url: "{{ URL('fetch_today_sales_gauge_kpi_dashboard/') }}"+"/" +from_date+"/" +to_date+"/"+all_order_type+"/"+all_distributer,  
				type:"GET", 
			   success:function(respons)
				{
					gauge_chart_kpi(respons);
					jq('#total_sales_img').hide();
 
				}
			});
		}

		function today_otif_hours_kpi(from_date,to_date,all_order_type,all_distributer)
		 {   
			jq.ajax({ 
				url: "{{ URL('fetch_today_sales_otif_hours_dashboard/') }}"+"/" +from_date+"/" +to_date+"/"+all_order_type+"/"+all_distributer,  
				type:"GET", 
			   success:function(respons)
				 {
					otif_hours_data(respons);
					jq('#total_sales_img').hide();
  
				 }
			});
		 }

		
		function today_approved_list(from_date,to_date,all_order_type,all_distributer)
		 { 
			jq.ajax({
				url: "{{ URL('fetch_today_sales_approved_data_dashboard_list/') }}"+"/" +from_date+"/" +to_date+"/"+all_order_type+"/"+all_distributer,  
				type:"GET",
			   success:function(respons)
				{
					jq('#total_sales_img').hide();
					 
					var data = jQuery.parseJSON(respons);  
			          $('#approveddataa').html(data.html);
			          $('#approveddataa_distributer').html(data.html);
					  
				}
			});
		 }

		 function today_pending_list(from_date,to_date,all_order_type,all_distributer)
		 { 
			jq.ajax({
				url: "{{ URL('fetch_today_sales_pending_data_dashboard_list/') }}"+"/" +from_date+"/" +to_date+"/"+all_order_type+"/"+all_distributer,  
				type:"GET",
			   success:function(respons)
				{
					jq('#total_sales_img').hide();
					 
					var data = jQuery.parseJSON(respons);  
			          $('#pendingdataa').html(data.html);
					  
				}
			});
		 }

		 function today_distributer_pending_list(from_date,to_date,all_order_type,all_distributer)
		 { 
			jq.ajax({ 
				url: "{{ URL('fetch_today_distributer_pending_data_dashboard_list/') }}"+"/" +from_date+"/" +to_date+"/"+all_order_type+"/"+all_distributer,  
				type:"GET",
			   success:function(respons)
				{
					jq('#total_sales_img').hide();
					 
					var data = jQuery.parseJSON(respons);  
			          $('#distributerpendingdataa').html(data.html);
					  
				}
			});
		 }

		 

		 function today_delivery_list(from_date,to_date,all_order_type,all_distributer)
		 { 
			jq.ajax({
				url: "{{ URL('fetch_today_sales_devilery_data_dashboard_list/') }}"+"/" +from_date+"/" +to_date+"/"+all_order_type+"/"+all_distributer,  
				type:"GET",
			   success:function(respons)
				{
					 
					var data = jQuery.parseJSON(respons);  
			          $('#deliverydataa').html(data.html);
			          $('#deliverydataa_distributer').html(data.html);
					  
				}
			});
		 }

		 function today_invoice_list(from_date,to_date,all_order_type,all_distributer)
		 { 
			jq.ajax({
				url: "{{ URL('fetch_today_sales_invoice_data_dashboard_list/') }}"+"/" +from_date+"/" +to_date+"/"+all_order_type+"/"+all_distributer,  
				type:"GET",
			   success:function(respons)
				{  
					 
					var data = jQuery.parseJSON(respons);  
			          $('#invoicedataa').html(data.html);
			          $('#invoicedataa_distributer').html(data.html);
					  
				}
			});
		 }

		function today_sales(from_date,to_date,all_order_type,all_distributer)
		{ 
			jq.ajax({
				url: "{{ URL('fetch_today_sales_order_dashboard/') }}"+"/" +from_date+"/" +to_date+"/"+all_order_type+"/"+all_distributer,  
				type:"GET",
				success:function(respons)
				{
					const options = { 
						minimumFractionDigits: 2,
						maximumFractionDigits: 2 
						};
					const formatted = Number(respons).toLocaleString('en', options);
					jq('#today_sales').text(formatted);
					jq('#total_sales_data_img').hide();
					jq('#total_sales_img').hide();

				}
			});
		}
 
		function today_sales_count(from_date,to_date,all_order_type,all_distributer)
		{ 
			jq.ajax({
				url: "{{ URL('fetch_today_sales_order_dashboard_count/') }}"+"/" +from_date+"/" +to_date+"/"+all_order_type+"/"+all_distributer,  
				type:"GET",
				success:function(respons)
				{
					// const options = { 
					// 	minimumFractionDigits: 2,
					// 	maximumFractionDigits: 2 
					// 	};
					// const formatted = Number(respons).toLocaleString('en', options);
					jq('#today_sales_count').text(respons);
					jq('#total_sales_data_img').hide();
					jq('#total_sales_img').hide();

				} 
			});
		}

		function today_approved_data(from_date,to_date,all_order_type,all_distributer)
		{ 
			jq.ajax({
				url: "{{ URL('fetch_today_sales_approved_data_dashboard/') }}"+"/" +from_date+"/" +to_date+"/"+all_order_type+"/"+all_distributer,  
				type:"GET",
				success:function(respons)
				{
					const options = { 
						minimumFractionDigits: 2,
						maximumFractionDigits: 2 
						};
					const formatted = Number(respons).toLocaleString('en', options);
					jq('#today_approved_data').text(formatted);
					jq('#total_approved_data_img').hide();
					jq('#total_sales_img').hide();

				}
			});
		}

		function today_approved_data_count(from_date,to_date,all_order_type,all_distributer)
		{ 
			jq.ajax({
				url: "{{ URL('fetch_today_sales_approved_data_dashboard_count/') }}"+"/" +from_date+"/" +to_date+"/"+all_order_type+"/"+all_distributer,  
				type:"GET",
				success:function(respons)
				{
					// const options = { 
					// 	minimumFractionDigits: 2,
					// 	maximumFractionDigits: 2 
					// 	};
					// const formatted = Number(respons).toLocaleString('en', options);
					jq('#today_approved_data_count').text(respons);
					jq('#total_approved_data_img').hide();
					jq('#total_sales_img').hide();

				}
			});
		}

		function today_pending_data(from_date,to_date,all_order_type,all_distributer)
		{ 
			jq.ajax({
				url: "{{ URL('fetch_today_sales_pending_data_dashboard/') }}"+"/" +from_date+"/" +to_date+"/"+all_order_type+"/"+all_distributer,  
				type:"GET",
				success:function(respons)
				{
					const options = { 
						minimumFractionDigits: 2,
						maximumFractionDigits: 2 
						};
					const formatted = Number(respons).toLocaleString('en', options);
					jq('#today_pending_data').text(formatted);
					jq('#total_pending_data_img').hide();
					jq('#total_sales_img').hide();

				}
			});
		}

		function today_pending_data_count(from_date,to_date,all_order_type,all_distributer)
		{ 
			jq.ajax({
				url: "{{ URL('fetch_today_sales_pending_data_dashboard_count/') }}"+"/" +from_date+"/" +to_date+"/"+all_order_type+"/"+all_distributer,  
				type:"GET",
				success:function(respons)
				{
					// const options = { 
					// 	minimumFractionDigits: 2,
					// 	maximumFractionDigits: 2 
					// 	};
					// const formatted = Number(respons).toLocaleString('en', options);
					jq('#today_pending_data_count').text(respons);
					jq('#total_pending_data_img').hide();
					jq('#total_sales_img').hide();

				}
			});
		}

		function today_delivery_data(from_date,to_date,all_order_type,all_distributer)
		{ 
			jq.ajax({
				url: "{{ URL('fetch_today_sales_devilery_data_dashboard/') }}"+"/" +from_date+"/" +to_date+"/"+all_order_type+"/"+all_distributer,  
				type:"GET",
				success:function(respons)
				{
					const options = { 
						minimumFractionDigits: 2,
						maximumFractionDigits: 2 
						};
					const formatted = Number(respons).toLocaleString('en', options);
					jq('#today_delivery_data').text(formatted);
					jq('#total_delivery_data_img').hide();
					jq('#total_sales_img').hide();

				}
			});
		}

		function today_delivery_data_count(from_date,to_date,all_order_type,all_distributer)
		{ 
			jq.ajax({
				url: "{{ URL('fetch_today_sales_devilery_data_dashboard_count/') }}"+"/" +from_date+"/" +to_date+"/"+all_order_type+"/"+all_distributer,  
				type:"GET",
				success:function(respons)
				{
					// const options = { 
					// 	minimumFractionDigits: 2,
					// 	maximumFractionDigits: 2 
					// 	};
					// const formatted = Number(respons).toLocaleString('en', options);
					jq('#today_delivery_data_count').text(respons);
					jq('#total_delivery_data_img').hide();
					jq('#total_sales_img').hide();

				}
			});
		}
    
		function today_invoice_data(from_date,to_date,all_order_type,all_distributer)
		{ 
			jq.ajax({
				url: "{{ URL('fetch_today_sales_invoice_data_dashboard/') }}"+"/" +from_date+"/" +to_date+"/"+all_order_type+"/"+all_distributer,  
				type:"GET",
				success:function(respons)
				{
					const options = { 
						minimumFractionDigits: 2,
						maximumFractionDigits: 2 
						};
					const formatted = Number(respons).toLocaleString('en', options);
					jq('#today_invoice_data').text(formatted);
					jq('#total_invoice_data_img').hide();
					jq('#total_sales_img').hide();

				}
			});
		}

		function today_invoice_data_count(from_date,to_date,all_order_type,all_distributer)
		{ 
			jq.ajax({
				url: "{{ URL('fetch_today_sales_invoice_data_dashboard_count/') }}"+"/" +from_date+"/" +to_date+"/"+all_order_type+"/"+all_distributer,  
				type:"GET",
				success:function(respons)
				{
					// const options = { 
					// 	minimumFractionDigits: 2,
					// 	maximumFractionDigits: 2 
					// 	};
					// const formatted = Number(respons).toLocaleString('en', options);
					jq('#today_invoice_data_count').text(respons);
					jq('#total_invoice_data_img').hide();
					jq('#total_sales_img').hide();

				}
			});
		}
 
  });
</script>

<script type="text/javascript" src="https://cdn.jsdelivr.net/jquery/latest/jquery.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script> 
<script nonce="undefined" src="https://cdn.zingchart.com/zingchart.min.js"></script>
 
<script src="https://canvasjs.com/assets/script/canvasjs.min.js"></script>
<script>

function order_month_graph(data){
	var chart = new CanvasJS.Chart("year_wise_sales1",{
	animationEnabled: true,
	
	legend:{
		cursor: "pointer",
		fontSize: 16,
		itemclick: toggleDataSeries
	},
	toolTip:{   
		shared: true
	},
	data: [
	{
		name: "Sales Order By Month",
		type: "spline",
		
		showInLegend: true,
		dataPoints: data
	}]
});
chart.render();
function toggleDataSeries(e){
	if (typeof(e.dataSeries.visible) === "undefined" || e.dataSeries.visible) {
		e.dataSeries.visible = false;
	}
	else{
		e.dataSeries.visible = true;
	}
	chart.render();
}

}

function approved_month_graph(data){
	var chart = new CanvasJS.Chart("year_wise_sales1",{
	animationEnabled: true,
	
	legend:{
		cursor: "pointer",
		fontSize: 16,
		itemclick: toggleDataSeries
	},
	toolTip:{   
		shared: true
	},
	data: [
	{
		name: "Approved Order By Month",
		type: "spline",
		
		showInLegend: true,
		dataPoints: data
	}]
});
chart.render();
function toggleDataSeries(e){
	if (typeof(e.dataSeries.visible) === "undefined" || e.dataSeries.visible) {
		e.dataSeries.visible = false;
	}
	else{
		e.dataSeries.visible = true;
	}
	chart.render();
}

}

function pending_month_graph(data){
	var chart = new CanvasJS.Chart("year_wise_sales1",{
	animationEnabled: true,
	
	legend:{
		cursor: "pointer",
		fontSize: 16,
		itemclick: toggleDataSeries
	},
	toolTip:{   
		shared: true
	},
	data: [
	{
		name: "Pending Order By Month",
		type: "spline",
		
		showInLegend: true,
		dataPoints: data
	}]
});
chart.render();
function toggleDataSeries(e){
	if (typeof(e.dataSeries.visible) === "undefined" || e.dataSeries.visible) {
		e.dataSeries.visible = false;
	}
	else{
		e.dataSeries.visible = true;
	}
	chart.render();
}

}

function delivery_month_graph(data){
	var chart = new CanvasJS.Chart("year_wise_sales1",{
	animationEnabled: true,
	
	legend:{
		cursor: "pointer",
		fontSize: 16,
		itemclick: toggleDataSeries
	},
	toolTip:{   
		shared: true
	},
	data: [
	{
		name: "Delivery Order By Month",
		type: "spline",
		
		showInLegend: true,
		dataPoints: data
	}]
});
chart.render();
function toggleDataSeries(e){
	if (typeof(e.dataSeries.visible) === "undefined" || e.dataSeries.visible) {
		e.dataSeries.visible = false;
	}
	else{
		e.dataSeries.visible = true;
	}
	chart.render();
}

}

function invoice_month_graph(data){
	
	var chart = new CanvasJS.Chart("year_wise_sales1",{
	animationEnabled: true,
	
	legend:{
		cursor: "pointer",
		fontSize: 16,
		itemclick: toggleDataSeries
	},
	toolTip:{   
		shared: true
	},
	data: [
	{
		name: "Invoice Order By Month",
		type: "spline",
		
		showInLegend: true,
		dataPoints: data
	}]
});
chart.render();
function toggleDataSeries(e){
	if (typeof(e.dataSeries.visible) === "undefined" || e.dataSeries.visible) {
		e.dataSeries.visible = false;
	}
	else{
		e.dataSeries.visible = true;
	}
	chart.render();
}

}
 
</script>
 
<script src="https://cdn.anychart.com/js/8.0.1/anychart-core.min.js"></script>
<script src="https://cdn.anychart.com/js/8.0.1/anychart-pie.min.js"></script>
 

<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.js"></script>  
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.0/jquery.validate.js"></script>
<script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/js/bootstrap.min.js"></script>
<script src="https://cdn.datatables.net/1.10.21/js/dataTables.bootstrap4.min.js"></script>
    
<script src='https://cdn.plot.ly/plotly-2.20.0.min.js'></script>
<script>
 
	function gauge_chart_kpi(data12){
		
	var data = [
		{
			domain: { x: [0,1], y: [0,1] },
			value: data12,
			title: { text: "" },
			type: "indicator",  
			mode: "gauge+number",
			gauge: {
			axis: { range: [0, 100], tickwidth: 1, tickcolor: "rgb(178, 178, 178)", tickmode: 'array', tickvals: [0,25,50,75, 100] },
			bar: { color: "rgb(0,128,0)", thickness: 1 },
			bordercolor: "rgb(178, 178, 178)",
			}             
		}    
	];         
	
	var layout = { width: 330, height: 330,}; 
	Plotly.newPlot('target_graph', data,layout);
	}         
  </script>              
	<script src="https://cdn.jsdelivr.net/npm/apexcharts@3.37.2/dist/apexcharts.min.js"></script>
	<link href="https://cdn.jsdelivr.net/npm/apexcharts@3.37.2/dist/apexcharts.min.css" rel="stylesheet">
	<script type="text/javascript" src="https://canvasjs.com/assets/script/canvasjs.min.js"></script>
<script>
	  
	function otif_hours_data(data){
          
		var chart = new CanvasJS.Chart("target_graph12",
          {
			axisY:{
				tickThickness: 0,
				minimum: 0,
                maximum:50
			 },
			 axisX:{
				 tickThickness: 0,
				 labelFormatter: function(){
				   return "";
				}
			 },
			 dataPointWidth: 10,
		   data: [     
			 {
				type: "column",
				yValueFormatString:"Hours #",
				indexLabelPlacement: "outside",
			    indexLabel: "{label}",
				indexLabelOrientation: "horizontal",
				dataPoints: data 
			 }        
			]       
		 
       });

	   
       chart.render();
   
	}
</script>