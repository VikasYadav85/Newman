@include('theme_layout/header')
@include('theme_layout/nav')
<style>
	/* chart */

	* {
  margin: 0;
  padding: 0;
}
#chart-container {
  position: relative;
  height: 100vh;
  overflow: hidden;
}


	/*  */
	table {
	display: block;
	height: 300px;
	overflow-y: scroll;
   }
   .canvasjs-chart-credit
    {
    display: none !important; 
    }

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
/* .container{
	  max-width:100%;
	   overflow-x: auto !important;
    } */
</style>	
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />

<div class="app-main__outer">
   <div class="app-main__inner">
   <div class="row">   
   <div class="col-md-12 card">
		<div class="card-header-tab card-header-tab-animation card-header" style="height: 80px;">
			<div class="card-header-title font-size-lg text-capitalize font-weight-normal icon-gradient bg-love-kiss"><i class="header-icon lnr-gift icon-gradient bg-love-kiss"> Customer Dashboard  </i></div>
			</div>   
		<div class="card-body">  
	    	<div class="row">
			@if(count($region)>1)	
					<div class="col-md-3">
						<div class="position-relative form-group">
						<label class="font-weight-bold mb-2 fontsize"  for="customer_name" class="">Region </label>
						<select class="mb-2 form-control" name="customer_category" id="region_filter">
						<option value=""></option>
						<option selected value="0" data-value="{{$regId}}">Select All</option>
							@foreach($region as $reg)
							<option value="{{$reg->id}}">{{$reg->region_name}}</option>
							@endforeach
						</select>
						</div>
					</div>
				@else  
				<input  maxlength="120" name="region" id="region_filter1"  type="hidden" class="form-control" value="{{$region[0]->id}}" autocomplete="off" required>

				@endif  
		 
		  @if(count($warehouse)>1)	
		   <div class="col-md-3">
			<div class="position-relative form-group">
			<label class="font-weight-bold mb-2 fontsize"  for="customer_name" class=""> Warehouse</label>
			<select class="mb-2 form-control" name="customer_category" id="warehouse_filter" >
			<option value=""></option>
			<option selected value="0" data-value="{{$warId}}">Select All</option>
			   @foreach($warehouse as $ware)
				   <option value="{{$ware->id}}">{{$ware->warehouse_name}}</option>
				@endforeach
			  </select>	</div>
		    </div> 
		     @else  
				<input  maxlength="120" name="warehouse" id="warehouse_filter1"  type="hidden" class="form-control" value="{{$warehouse[0]->id}}" autocomplete="off" required>

		    @endif  

			<div class="col-md-3">
			<div class="position-relative form-group">
			<label class="font-weight-bold mb-2"  for="customer_name" class="">Sales Area</label>
			<select class="mb-2 form-control" name="sales_area_filter" id="sales_area_filter" >
			<option value="0" data-valuesa="{{$salesareaId}}"
		  >Select All</option>
			    @foreach($salesarea as $routes)
				   <option value="{{$routes->id}}">{{ucfirst($routes->sales_area_name)}}</option>
				@endforeach
			</select>	</div>
		 </div>

		 <div class="col-md-3">
			<div class="position-relative form-group">
			 <label class="font-weight-bold mb-2 fontsize"  for="customer_name" class=""> Route</label>
			  <select class="mb-2 form-control" name="route_filter" id="route_filter" >
			   <option value=""></option>
			 </select>
				</div>
		    </div> 
			
		 
		    </div>
			<div class="tab-content">
			<!-- Start Sales Dashboard -->
				<div class="tab-pane show active" id="tab11" role="tabpanel">


				<div class="row" >	

				
					<div class="col-md-3">

						<div class="main-card  card">
						<div class="card-body" style="height: 435px;" >


						<div class="row">

							<div class="col-md-12">
								<div class="card-shadow-primary mb-3 widget-chart widget-chart2 bg-vicious-stance text-white text-left">
									<div class="widget-chat-wrapper-outer">
										<div class="widget-chart-content"><h6 class="widget-subheading">Today</h6>
											<div class="widget-chart-flex">
												<div class="widget-numbers mb-0 w-100">
													<div class="widget-chart-flex">
														<div class="fsize-2">
															<small class="opacity-5"></small>
															<img id="today_sales_img" style="display:none; width: 32px; height: 31px;" src="{{asset('/public/images/logos/load.png.gif')}}"   alt="Elite SoftLab" width="120" height="50">
															<small class="fsize-2 text-white" id="today_customer"> {{number_format($today_customer)}}</small>
															
														</div>
														<div class="ml-auto">
															<div class="widget-title ml-auto font-size-lg font-weight-normal text-muted">
																<span class="text-success pl-2"></span>
															</div>
														</div>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
							
							<div class="col-md-12">
								<div class="card-shadow-primary mb-3 widget-chart widget-chart2 text-left bg-night-sky text-white">
									<div class="widget-chat-wrapper-outer">
										<div class="widget-chart-content">
											<h6 class="widget-subheading">This Month</h6>
											<div class="widget-chart-flex">
												<div class="widget-numbers mb-0 w-100">
													<div class="widget-chart-flex">
														<div class="fsize-2 text-danger">
															<small class="opacity-5 text-muted"></small>

															<img id="total_sales_img" style=" display: none; width: 32px; height: 31px;" src="{{asset('/public/images/logos/load.png.gif')}}"   alt="Elite SoftLab" width="120" height="50">
															<small class="fsize-2 text-white" id="month_customer">{{number_format($month_customer)}} </small>
														</div>
														<div class="ml-auto">
															<div class="widget-title ml-auto font-size-lg font-weight-normal text-muted">
																<span class="text-danger pl-2">
																	<span class="pr-1">
																	</span>
																	
																</span>
															</div>
														</div>
													</div>
													
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
                        
							<div class="col-md-12">    
								<div class="card-shadow-primary mb-3 widget-chart widget-chart2 text-left card bg-focus text-white">
									<div class="widget-chat-wrapper-outer">
										<div class="widget-chart-content">
											<h6 class="widget-subheading">Total Customer </h6>
											<div class="widget-chart-flex">
												<div class="widget-numbers mb-0 w-100">
													<div class="widget-chart-flex">
														<div class="fsize-2">
															<span class="text-success pr-2">
															</span>
															<small class="opacity-5"></small>
															<img id="today_collection_img" style="display:none; width: 32px; height: 31px;" src="{{asset('/public/images/logos/load.png.gif')}}"   alt="Elite SoftLab" width="120" height="50">
															<small class="fsize-2" id="total_customer"> {{number_format($total_customer)}} </small>
															
														</div>
														<div class="ml-auto">
															<div class="widget-title ml-auto font-size-lg font-weight-normal text-muted">
																<span class="text-success pl-2">
																	<span class="pr-1">
																	</span>
																	
																</span>
															</div>
														</div>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
							<div class="col-md-12">
								<div class="card-shadow-primary mb-3 widget-chart widget-chart2 text-left card bg-asteroid text-white">
									<div class="widget-chat-wrapper-outer">
										<div class="widget-chart-content">
											<h6 class="widget-subheading">Pending Approval </h6>
											<div class="widget-chart-flex">
												<div class="widget-numbers mb-0 w-100">
													<div class="widget-chart-flex">
														<div class="fsize-2">
															<small  class="opacity-5"></small>
															<img id="total_collection_img" style=" display: none; width: 32px; height: 31px;" src="{{asset('/public/images/logos/load.png.gif')}}"   alt="Elite SoftLab" width="120" height="50">

															<small class="fsize-2" id="pending_approval">{{number_format($pending_customer)}} </small>
														</div>
														<div class="ml-auto">
															<div class="widget-title ml-auto font-size-lg font-weight-normal text-muted">
																<span class="text-warning pl-2"></span>
															</div>
														</div>
														
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
		
						</div><!-- row -->

						</div><!-- Main Card -->
						</div><!-- Card Body -->

					</div><!-- Col-md-2 -->


					<div class="col-md-6">
						<div class="main-card  card ">
						<div class="card-body" style="height: 100%;width: 100%;" >
							<div class="row">	
							<div class="col-md-6">
							<h6 style="width: 300px" class="widget-subheading"><b>Monthly Trend of Customers Creation</b></h6></br>
							</div>

							</div>
								<!-- <h5 class="card-title">Total Customer Category</h5>-->
								<div id="year_wise_sales" style="height: 347px; width: 100%;">
								<img id="sales_by_year_img" style=" display:none; margin: 123px 0px 0 140px; height: 49px; width: 53px;" src="{{asset('/public/images/logos/load.png.gif')}}"   alt="Elite SoftLab" width="120" height="50">
								</div>
						</div>
						</div> 

					</div> <!-- Col-md-6 -->       
 
					<div class="col-md-3">
                        <div class="row">
                           <div class="col-md-12 mb-2"> 
                              <div class="main-card card">
								<div class="card-body" style="height: 125px;">
                                  <div class="row">
								    <div class="col-6">
                                      <h6 style="font-size: 18px; " class="text-success">
											<span class="text-success pr-2">
												<i class="fa fa-angle-up"></i>
											</span><b>
											25.00%
											</b></h6>
											<p>Customer Satisfaction Score</p>
										</div>
										<div class="col-6">
											<p style="font-size: 14px;">Current Month <b>83.33%</b></p>
											<p style="font-size: 14px;">Last Month <b>66.67%</b></p>
										</div>
                                      </div>
                                 </div><!-- card-body -->
								</div><!-- main-card -->
                              </div>

							<div class="col-md-12">
								<div class="main-card card">
								<div class="card-body" style="height: 304px;">
								<h6 style="width: 300px" class="widget-subheading"><b>Net Promoter Score (NPS)</b></h6></br>

									<div id="nps_graph_chart212" style="height: 225px;">
									<!-- <div id="nps_graph_chart" style="height: 225px;"> -->
							       <div id="target_graph" style="height: 225px;">
     
									</div>
								</div><!-- card-body -->
								</div><!-- main-card -->

							</div>
							</div>

						</div>


					</div><!-- Col-md-3 -->

                </div><!-- row -->
			
           
				<div class="page-title-heading text-white"><h4 style="background:#5bb6e6; padding: 8px 3px 8px 10px;" > 
						Customer By  Region </h4></div>


				
					   <div id="chart">
					   <img id="sales_by_year_img" style=" display:none; margin: 123px 0px 0 140px; height: 49px; width: 53px;" src="{{asset('/public/images/logos/load.png.gif')}}"   alt="Elite SoftLab" width="120" height="200">
					   </div>
  					     
					<div class="row" style="margin: 15px 0px 0px 0px;">
						<div class="col-md-12">
							<div class="row">
   
								<div class="col-md-3" style="margin: 6px 0px 0px 0px;">
								<div class="position-relative form-group">
								<h4>Top Customer By </h4>

								</div>
								</div>

								<div class="col-md-3" style="margin: 0px 0px 0px -53px;">
								<div class="position-relative form-group">
								<select class="mb-2 form-control" name="customer_category" id="customer_filter">
								<option value="1" >Sales</option>
								<option value="2" >Pending Collection</option>
								</select>
								</div>
								</div>


								<div class="col-md-3" style="margin: 10px 0px 0px 0px;">
								<div id="reportrange" class="mb-2" >
								<i class="fa fa-calendar"></i>&nbsp;
								<span id="date_picker" class="date" >Date Selection</span> <i class="fa fa-caret-down"></i>
								
								</div>
								</div>
                                   
							</div><!-- Row closed -->  
							

						</div><!-- col-md-12 -->
					</div><!-- Row closed -->
					
      
					<div class="row">
						<div class="col-md-12">
							<div class="main-card card" style="height: 100%;">
							<div class="card-body">
							
							<table class=" table order-list table table-bordered sales " style="height:100%; width:100%;">  
								 <thead>
									 <th class='text-right'>S. No.</th>  
									 <th class='text-left'>Customer Code</th>
									 <th class='text-left'>Customer Name</th>
									 <th class='text-left'>Customer Segment</th>
									 <th class='text-left'>Last Transanction</th>
								     <!-- <th>Total Sales (Per Day)</th>   -->
									 <!-- <th >Total Target</th> -->
									 <th class='text-right'>Total Sales (Amount)</th>
									 <th class='text-right'>Total Collection</th>
									 <th class='text-right'>Total Return</th>
									 <th class='text-right'>Total Exchange</th>
									 <th class='text-right' style="min-width: 205px;">Pending Collection</th>
								 </thead>
								 <tbody> 
									 @php $i = 1; @endphp
									 @foreach($customer as $customer)
									 @if($customer->last_transaction!='0')
									 <tr>
									 
										 <td class='text-right'>
											 {{$i}}
										 </td>  
										<td class='font-weight-bold  text-left' class='clickable' data-target="_blank" data-href="customer_view/{{$customer->id}}">{{$customer->c_code}}
									   </td> 
										<td class='font-weight-bold  text-left' class='clickable' data-target="_blank" data-href="customer_view/{{$customer->id}}">   
											 {{ucfirst($customer->c_name)}}
										</td>
										<td class='font-weight-bold  text-left'>
											{{ucfirst($customer->customer_category_name)}}
										</td> 
										 
										<td class='font-weight-bold  text-left'> 
											{{$customer->date}}
										</td>
									   
										<!-- <td class='font-weight-bold  text-left'>   
										  {{number_format($customer->per_day,2)}} 
										 </td> -->
									   
										<td class='font-weight-bold  text-right'> 
											{{$customer->last_transaction}}
										</td>
										   
										<td class='font-weight-bold  text-right'>
											{{$customer->total_collection}}
										</td >
										<td class='font-weight-bold  text-right'>
											{{$customer->total_invoice_value}}
										</td>
										<td class='font-weight-bold  text-right'>
											{{$customer->amount}}
										</td>
										<td class='font-weight-bold  text-right'>
											{{$customer->total_invoice_amount}}
										</td>
									 
									 </tr>
									 @endif
									 @php $i++; @endphp
									 @endforeach
									 
								 </tbody>
							</table>
                                 
							<table class=" table order-list table table-bordered pending" style="height:100%; width:100%; display:none"> 
								 <thead>
									 <th class='text-right' >S. No.</th>
									 <th class='text-left'>Customer Code</th>
									 <th class='text-left'>Customer Name</th>
									 <th class='text-left'>Customer Segment</th>
									 <th class='text-left'>Last Transanction</th>
									 <!-- <th >Total Invoice (Per Day)</th> -->
									 <!-- <th >Total Target</th> -->
									 <th class='text-right'>Total Invoice (Amount)</th>
									 <th class='text-right'>Total Collection</th>
									 <th class='text-right'>Total Return</th>
									 <th class='text-right'>Total Exchange</th>
									 <th class='text-right'>Pending Amount</th>
								 </thead>
								
								 <tbody>
									 @php $i = 1; @endphp
									 
									 @foreach($pendingss as $pending)
									
									  @if($pending->last_transaction!='0' || $pending->total_invoice_amount!='0')
									 <tr>
										 <td class='font-weight-bold  text-right'>
											 {{$i}}
										 </td>    
										
										<td class='font-weight-bold  text-left' class='clickable' data-target="_blank" data-href="customer_view/{{$pending->id}}">{{$pending->customer_code}}
									   </td>     
 									     
										<td class='font-weight-bold  text-left' class='clickable' data-target="_blank" data-href="customer_view/{{$pending->id}}"> 
											 {{ucfirst($pending->customer_name)}}
										</td>
										<td class='font-weight-bold  text-left'>
											{{ucfirst($pending->customer_category_name)}} 
										</td> 
										 
										<td class='font-weight-bold  text-left'> 
											{{$pending->date}}
										</td>
										  
										<!-- <td class='font-weight-bold  text-left'> 
											{{$pending->per_day}}
										</td> -->
										<td class='font-weight-bold  text-right'> 
											{{$pending->last_transaction}}
										</td>
										<td class='font-weight-bold  text-right'>
											{{$pending->total_outstanding}}
										</td>
										<td class='font-weight-bold  text-right'>
											{{$pending->total_invoice_value}}
										</td>
										<td class='font-weight-bold  text-right'>
											{{$pending->amount}}
										</td>
										<td class='font-weight-bold  text-right'>
											{{$pending->total_invoice_amount}}
										</td>
										 
									 </tr>
									 @endif
									 @php $i++; @endphp
									 @endforeach
								 </tbody>
							</table>
                          
						<div class="container datess" id="report_data" style="display:none;"></div>
							 
							</div>
							</div>
						</div>
					</div>
 

                     </div> 
				<!-- End Sales Dashboard -->  
			   <!-- Start customer Dashboard --> 	
				

			
		</div>
		
	</div>
  </div> <!--app-main__outer-->
 </div>

@include('theme_layout/footer')
<script type="text/javascript" src="http://104.236.4.71/dms/index.php/../public/js/customer_by_region.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/jquery/latest/jquery.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script> 
<script nonce="undefined" src="https://cdn.zingchart.com/zingchart.min.js"></script>
<script type="text/javascript">

var jq = $.noConflict(); 
	 
  jq(document).ready(function() {
	$('#region_filter').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});	
	$('#warehouse_filter').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	$('#sales_area_filter').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	$('#customer_filter').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
   
	$(".clickable").click(function(){
		window.open($(this).data("href"), $(this).data("target"));
       
     });
	   

	     var report_date =  $('#reportrange').text();
		  var result=report_date.split("-");
		 var from_date = new Date(result[0]).toLocaleDateString('fr-CA');
		 var to_date=new Date(result[1]).toLocaleDateString('fr-CA');
	 

		 jq(".applyBtn ").click(function(){
			jq('.sales').hide();
			 jq('.pending').hide();
			 jq('.datess').show();
		      setTimeout(function(){
               var report_date =  $('#reportrange').text();
			   var result=report_date.split("-");
			   var from_date = new Date(result[0]).toLocaleDateString('fr-CA');
			   var to_date=new Date(result[1]).toLocaleDateString('fr-CA');
			      date_filter(from_date,to_date);
		}, 1000);  
		
	})



		 jq(".ranges ul li ").click(function(){
			$('.datess').show();
			 jq('.sales').hide();
			 jq('.pending').hide();
			
			 var label= jq(this).text();
			if(!label.localeCompare('Custom Range')==0){
			     setTimeout(function(){
				   var report_date =  $('#reportrange').text();
			       var result=report_date.split("-");
				   var from_date = new Date(result[0]).toLocaleDateString('fr-CA');
                   var to_date=new Date(result[1]).toLocaleDateString('fr-CA');
                     date_filter(from_date,to_date);
					 
				}, 1000);
			}
		})  
 

	function date_filter($from_date,$to_date){ 
		   jq.ajax({
			url: "{{ URL('date_filter/') }}"+"/"+$from_date+"/"+$to_date,     
			type:"GET",
			success:function(respons)
			{
				//var personObject = JSON.parse(respons)
				var data = jQuery.parseJSON(respons);
				  $('#report_data').html(data.html);
				 // alert(report_data);
			}
		   });
	}


	var all_region=0;
	var all_warehouse=0;
	var all_route=0;
	@if(isset($_GET['customer_filter']) && $_GET['customer_filter']==1)
		     jq('.sales').show();
			 
		 @endif
 
		
		var sales_area = jq('#sales_area_filter').val();
			if(sales_area == 0){
			var element = jq('#sales_area_filter').find('option:selected'); 
			var sales_area = element.attr("data-valuesa");
				all_sales_area= sales_area; 
			}else{
				var region = jq('#sales_area_filter').val();
				all_sales_area= sales_area;  
			}
			get_route(all_sales_area);
			 
		
	$('#customer_filter').change(function(){
    	 
		var customer=$('#customer_filter').val();
		  if(customer=='1'){
			jq('.sales').show();
			jq('.pending').hide();
			jq('.datess').hide();

		 }else{
			jq('.pending').show();
			jq('.sales').hide();
			jq('.datess').hide();
		 }
				});
	// On Page Load These Function Are Call

	monthlyTrend_graph_function(all_region,all_warehouse,all_route);
	customer_by_expense_chart(all_region,all_warehouse,all_route);
	// End 

	
	@if(count($region)<=1)	
              var region_value = jq('#region_filter1').val();
             // get_subregion(region_value); 
			   
			   all_region= region_value; 
            @endif

			@if(count($warehouse)<=1)	
              var warehouse_value = jq('#warehouse_filter1').val();
             // get_subregion(region_value); 
			   
				all_warehouse= warehouse_value; 
            @endif


	$("#region_filter").change(function(){
        var region_value = jq('#region_filter').val();
        
        if(region_value == 0){

        var element = $(this).find('option:selected'); 
        var region = element.attr("data-value");
            all_region= region; 
        }else{

            var region = jq('#region_filter').val();
			all_region= region; 
        }
		//KPI function call
		today_customer_function(all_region,all_warehouse,all_route);
		month_customer_function(all_region,all_warehouse,all_route);
		total_customer_function(all_region,all_warehouse,all_route);
		pending_approval_function(all_region,all_warehouse,all_route);
		monthlyTrend_graph_function(all_region,all_warehouse,all_route);
		customer_by_expense_chart(all_region,all_warehouse,all_route);

    });


	$("#warehouse_filter").change(function(){
        var warehouse_value = jq('#warehouse_filter').val();
        
        if(warehouse_value == 0){

          var element = $(this).find('option:selected'); 
          var warehouse = element.attr("data-value");
		   all_warehouse= warehouse; 
        }else{

            var warehouse = jq('#warehouse_filter').val();
			all_warehouse= warehouse; 
        }


		//KPI function call
		today_customer_function(all_region,all_warehouse,all_route);
		month_customer_function(all_region,all_warehouse,all_route);
		total_customer_function(all_region,all_warehouse,all_route);
		pending_approval_function(all_region,all_warehouse,all_route);

		monthlyTrend_graph_function(all_region,all_warehouse,all_route);
		customer_by_expense_chart(all_region,all_warehouse,all_route);

        
    });
	
	$("#sales_area_filter").change(function(){
           var sales_area = jq('#sales_area_filter').val();
			if(sales_area == 0){
				var element = $(this).find('option:selected'); 
				var sales_area = element.attr("data-valuesa");
				all_sales_area= sales_area; 
				}else{
					var sales_area = jq('#sales_area_filter').val();
					all_sales_area= sales_area; 
				}
				get_route(all_sales_area);

					 var route_values = jq('#route_filter').val();        
							 
								var elements = $(this).find('option:selected'); 
								var routes = elements.attr("data-valuert");
								all_route= routes; 
							 
								// alert(all_route);
							today_customer_function(all_region,all_warehouse,all_route);
							month_customer_function(all_region,all_warehouse,all_route);
							total_customer_function(all_region,all_warehouse,all_route);
							pending_approval_function(all_region,all_warehouse,all_route);
							monthlyTrend_graph_function(all_region,all_warehouse,all_route);
							customer_by_expense_chart(all_region,all_warehouse,all_route);	
					 								
											
  
        });

	$("#route_filter").change(function(){
        var route_value = jq('#route_filter').val();
        
        if(route_value == 0){

          var element = $(this).find('option:selected'); 
          var route = element.attr("data-valuert");
		   all_route= route; 
        }else{

            var route = jq('#route_filter').val();
			all_route= route; 
        }


		//KPI function call
		today_customer_function(all_region,all_warehouse,all_route);
		month_customer_function(all_region,all_warehouse,all_route);
		total_customer_function(all_region,all_warehouse,all_route);
		pending_approval_function(all_region,all_warehouse,all_route);

		monthlyTrend_graph_function(all_region,all_warehouse,all_route);
		customer_by_expense_chart(all_region,all_warehouse,all_route);
        
    });   

	monthlyTrend_graph();
	customer_by_expense_chart_graph();
	nps_graph();



	@foreach($region as $key => $regId)

	customer_region{{$key}}();

	@endforeach   
  
	@foreach($region as $key => $regId)

	customer_region_function{{$key}}();
	function customer_region_function{{$key}}(){ 
		   jq.ajax({
			url: "{{ URL('fetch_customer_region_function/') }}"+"/"+{{$regId->id}},     
			type:"GET",
			success:function(respons)
			{
				// jq('#today_customer').text(respons);
				customer_region{{$key}}(respons);
			}
		   });
	}
	@endforeach


	function get_route(all_sales_area)
			{				
               	jq.ajax({
				url: "{{ URL('get_route_filter_for_dashbord/') }}"+"/"+all_sales_area,     
				type:"GET",
					success:function(respons)
					{	
						 
						  jq('#route_filter').html(respons);
						  $('#route_filter').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
						  $('#route_filter')[0].sumo.reload(); 
						 // initial_filter();
					}
				});
       
			}

	});

</script>

<script type="text/javascript" src="{{ url('../public/js/canvasjs.min.js')}}"></script> 
<script src="
https://cdn.jsdelivr.net/npm/apexcharts@3.37.2/dist/apexcharts.min.js
"></script>
<link href="
https://cdn.jsdelivr.net/npm/apexcharts@3.37.2/dist/apexcharts.min.css
" rel="stylesheet">
<script>

function customer_by_expense_chart(all_region,all_warehouse,all_route){ 
		   jq.ajax({
			url: "{{ URL('customer_by_expense_graph_function/') }}"+"/"+all_region+"/"+all_warehouse+"/" +all_route,     
			type:"GET",
			success:function(respons)
			{
				customer_by_expense_chart_graph(respons);
			  }          
		   });  
          }        
    
function customer_by_expense_chart_graph(data1){
	          
    var options = {
          series: data1.ser,
          chart: {
          type: 'bar',
          height: 500,
          stacked: true,
        },
        plotOptions: {
          bar: {
            horizontal: true,
            dataLabels: {
              total: {
                enabled: true,
                offsetX: 0,
                style: {
                  fontSize: '13px',
                  fontWeight: 900
                }
              }
            }
          },
        },
        stroke: {
          width: 1,
          colors: ['#fff']
        },
        title: {
          text: ''
        },
        xaxis: {
          categories:data1.cat,
          labels: {
            formatter: function (val) {
              return val + ".0"
            }
          }
        },
        yaxis: {
          title: {
            text: undefined
          },
        },
        tooltip: {
          y: {
            formatter: function (val) {
              return val + ".0"
            }
          }
        },
        fill: {
          opacity: 1
        },
        legend: {
          position: 'top',
          horizontalAlign: 'left',
          offsetX: 40
        }
        };

        var chart = new ApexCharts(document.querySelector("#chart"), options);
        chart.render();
        
	          
	}

function today_customer_function(all_region,all_warehouse,all_route){ 
		   jq.ajax({
			url: "{{ URL('fetch_today_customer_function/') }}"+"/"+all_region+"/"+all_warehouse+"/" +all_route,     
			type:"GET",
			success:function(respons)
			{
				jq('#today_customer').text(respons);
			}
		   });
}

function month_customer_function(all_region,all_warehouse,all_route){ 
		   jq.ajax({
			url: "{{ URL('fetch_month_customer_function/') }}"+"/"+all_region+"/"+all_warehouse+"/" +all_route,     
			type:"GET",
			success:function(respons)
			{
				jq('#month_customer').text(respons);
			}
		   });
}

function total_customer_function(all_region,all_warehouse,all_route){ 
		   jq.ajax({
			url: "{{ URL('fetch_total_customer_function/') }}"+"/"+all_region+"/"+all_warehouse+"/" +all_route,     
			type:"GET",
			success:function(respons)
			{
				jq('#total_customer').text(respons);
			}
		   });
}

function pending_approval_function(all_region,all_warehouse,all_route){ 
		   jq.ajax({
			url: "{{ URL('fetch_pending_approval_function/') }}"+"/"+all_region+"/"+all_warehouse+"/" +all_route,     
			type:"GET",
			success:function(respons)
			{
				jq('#pending_approval').text(respons);
			}
		   });
}
  
function monthlyTrend_graph_function(all_region,all_warehouse,all_route){ 
		   jq.ajax({
			url: "{{ URL('fetch_monthly_trend_graph_function/') }}"+"/"+all_region+"/"+all_warehouse+"/" +all_route,     
			type:"GET",
			success:function(respons)
			{
				monthlyTrend_graph(respons);
			}
		   });
}
 

// Graph function start from here

function monthlyTrend_graph(datas1){
	  
var chart = new CanvasJS.Chart("year_wise_sales",{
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
		name: "Customer Creation Trend",
		type: "spline",
		
		showInLegend: true,
		dataPoints: datas1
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


function region_graph(){

	var chart = new CanvasJS.Chart("region_graph", {
	animationEnabled: true,
	title: {
		text: "Military Expenditure of Countries: 2016"
	},
	axisX: {
		interval: 1
	},
	axisY: {
		title: "Expenses in Billion Dollars",
		includeZero: true,
		scaleBreaks: {
			type: "wavy",
			customBreaks: [{
				startValue: 80,
				endValue: 210
				},
				{
					startValue: 230,
					endValue: 600
				}
		]}
	},
	data: [{
		type: "bar",
		toolTipContent: "<img src=\"https://canvasjs.com/wp-content/uploads/images/gallery/javascript-column-bar-charts/\"{url}\"\" style=\"width:40px; height:20px;\"> <b>{label}</b><br>Budget: ${y}bn<br>{gdp}% of GDP",
		dataPoints: [
			{ label: "Israel", y: 17.8, gdp: 5.8, url: "israel.png" },
			{ label: "United Arab Emirates", y: 22.8, gdp: 5.7, url: "uae.png" },
			{ label: "Brazil", y: 22.8, gdp: 1.3, url: "brazil.png"},
			{ label: "Australia", y: 24.3, gdp: 2.0, url: "australia.png" },
			{ label: "South Korea", y: 36.8, gdp: 2.7, url: "skorea.png" },
			{ label: "Germany", y: 41.1, gdp: 1.2, url: "germany.png" },
			{ label: "Japan", y: 46.1, gdp: 1.0, url: "japan.png" },
			{ label: "United Kingdom", y: 48.3, gdp: 1.9, url: "uk.png" },
			{ label: "India", y: 55.9, gdp: 2.5, url: "india.png" },
			{ label: "Russia", y: 69.2, gdp: 5.3, url: "russia.png" },
			{ label: "China", y: 215.7, gdp: 1.9, url: "china.png" },
			{ label: "United States", y: 611.2, gdp: 3.3, url: "us.png" }
		]
	}]
});
chart.render();

}




function nps_graph(){

	var gauge = {

  title:{text: ""},
  data : { y: 7 }, //gauge value 
  maximum : 10
};

var chart = new CanvasJS.Chart("nps_graph_chart");
createGauge(chart);

//Function for gauge
function createGauge(chart){
  //Caluculation of remaining parameters to render gauge with the help of doughnut
  gauge.unoccupied = {
    y: gauge.maximum - gauge.data.y , 
    color: "#DEDEDE", 
    toolTipContent: null, 
    highlightEnabled: false,
    click : function (){ gauge.unoccupied.exploded = true; }
  }
  gauge.data.click = function (){ gauge.data.exploded = true; };
  if(!gauge.data.color)
    gauge.data.color = "#69C434";
  gauge.valueText = {text: gauge.data.y.toString(), verticalAlign :"center"};

  var data = {
    type: "doughnut",
    dataPoints: [
      {
        y: gauge.maximum ,
        color: "transparent",
        toolTipContent: null
      },
      gauge.data,
      gauge.unoccupied
    ],
  };

  if(!chart.options.data)
    chart.options.data = [];
  chart.options.data.push(data);

  if(gauge.title){
    chart.options.title = gauge.title;
  }

  //For showing value
  if(!chart.options.subtitles)
    chart.options.subtitles = [];
  chart.options.subtitles.push(gauge.valueText);

  chart.render();
}
}


@foreach($region as $key => $regId)

	function customer_region{{$key}}(datas){

		var chart = new CanvasJS.Chart("region_graph_chart"+{{$key}}, {

		animationEnabled: true,
		title: {
			text: ""
		},
		axisX: {
			  
			interval:50,
			lineThickness: 0,
			tickLength: 0,
			labelFormatter: function(e) {
			return "";
			},
		},
		axisY: {
			title: "",
			suffix: "%",
			includeZero: false,
			interval:50,
			lineThickness: 0,
			tickLength: 0,
			labelFormatter: function(e) {
			return "";
			},
		 },
		data: [{
			type: "bar",
			yValueFormatString: "#",
			toolTipContent: "{y}%",
			dataPoints: datas  
		}]
	});
	chart.render();

	}

@endforeach




</script>

<script type="text/javascript">
	
var jq = $.noConflict();

</script>

<script>
    ZC.LICENSE = ["569d52cefae586f634c54f86dc99e6a9", "b55b025e438fa8a98e32482b5f768ff5"];
    var myConfig8 = {
      "type": "gauge",
      "scale-r": {
        "aperture": 200,
        "values": "0:100:20",
        "center": {
          "size": 5,
          "background-color": "#66CCFF #FFCCFF",
          "border-color": "none"
        },
        "ring": {
          "size": 10,
          "rules": [{
              "rule": "%v >= 0 && %v <= 20",
              "background-color": "red"
            },
            {
              "rule": "%v >= 20 && %v <= 40",
              "background-color": "orange"
            },
            {
              "rule": "%v >= 40 && %v <= 60",
              "background-color": "yellow"
            },
            {
              "rule": "%v >= 60 && %v <= 80",
              "background-color": "green"
            },
            {
              "rule": "%v >= 80 && %v <=100",
              "background-color": "blue"
            }
          ]
        },
        "labels": ["0"], //Scale Labels
        "item": { //Scale Label Styling
          "font-color": "purple",
          "font-family": "Georgia, serif",
          "font-size": 12,
          "font-weight": "bold", //or "normal"
          "font-style": "normal", //or "italic"
          "offset-r": 0,
          "angle": "auto"
        }
      },
      "plot": {
        "csize": "5%",
        "size": "100%",
        "background-color": "#000000"
      },
      "series": [{
        "values": [50]
      }]
    };
 
    zingchart.render({
      id: 'target_graph',
      data: myConfig8,
      height: "100%",
      width: "100%"
    });
  </script>