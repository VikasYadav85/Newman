@include('theme_layout/header')
@include('theme_layout/nav')
<style>
	table {
	display: block;
	overflow-y: auto;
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
.total{
	flex: 0 0 100%;
    max-width: 158%;
	max-height:100%
}
 
/* .month{
	margin:-64px 4px -138px 296px;
	padding:4.5rem 1rem; 
    width: 158%;
	height:100%;
} */
/* .day{
	margin:-300px 4px -138px 856px;
	padding:1.5rem 1rem; 
    width: 158%;
	height:100%;
} */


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
 
.fontsize{
	font-size: 12px;
}

 
</style>	
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />

<div class="app-main__outer">
   <div class="app-main__inner">
   <div class="row">   
   <div class="col-md-12 card">
		<div class="card-header-tab card-header-tab-animation card-header" style="height: 55px;">
			<div class="card-header-title font-size-lg text-capitalize font-weight-normal icon-gradient bg-love-kiss" style="height: 55px;"><i class="header-icon lnr-gift icon-gradient bg-love-kiss"> Route Analysis  </i></div>
       </div>
		 <div class="card-body">
	    	<div class="row">
			    <div class="col-md-4"> 
				<div class="position-relative form-group">
				<label class="font-weight-bold mb-2 " > </label>
				 <div id="reportrange" class="mb-2" style="font-weight: bold;">
				   <i class="fa fa-calendar"></i>&nbsp;
					<span id="date_picker">March 29, 2022 - April 27, 2022</span> <i class="fa fa-caret-down"></i>
				</div> 
				</div> 
              </div>
			  
		 @if(count($region)>1)	
					<div class="col-md-2">
						<div class="position-relative form-group">
						<label class="font-weight-bold mb-2 "  for="customer_name" class=""><b>Region </b></label>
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
			 
					<div class="col-md-2">
						<div class="position-relative form-group">
						<label class="font-weight-bold mb-2 "  for="customer_name" class=""><b>Sub Region </b></label>
						<select class="mb-2 form-control" name="customer_category" id="sub_region_filter">
						<option value=""></option>
						 
						</select>
						</div>
					</div>
				  
		  @if(count($warehouse)>1)	
		   <div class="col-md-2">
			<div class="position-relative form-group">
			<label class="font-weight-bold mb-2 "  for="customer_name" class=""><b> Warehouse </b></label>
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

			@if(count($route)>1)
		 <div class="col-md-2">
			<div class="position-relative form-group">
			<label class="font-weight-bold mb-2"  for="customer_name" class=""><b>Route </b></label>
			<select class="mb-2 form-control" name="customer_category" id="route_filter" >
			<option value=""></option>
			<option selected value="0" data-value="{{$routeId}}"
		  >Select All</option>
			    @foreach($route as $routes)
				   <option value="{{$routes->id}}">{{ucfirst($routes->route_name)}}</option>
				@endforeach
			</select>	</div>
		 </div>
		 @else  
				<input  maxlength="120" name="route" id="route_filter1"  type="hidden" class="form-control" value="{{$route[0]->id}}" autocomplete="off" required>

		    @endif  
		 
		    </div>
			<div class="tab-content">
			<!-- Start Sales Dashboard -->
				<div class="tab-pane show active" id="tab11" role="tabpanel">

				<div class="main-card  card">
					<div class="card-body" style="height: 640px;">

					<div class="row">	

						<div class="col-md-3">


								<div class="card-shadow-primary mb-3 widget-chart widget-chart2 text-left card bg-asteroid text-white">
								<div class="widget-chat-wrapper-outer">
									<div class="widget-chart-content">
										<h6 class="widget-subheading">Total Routes</h6>
										<div class="widget-chart-flex">
											<div class="widget-numbers mb-0 w-100">
												<div class="widget-chart-flex">
											 
													<div class="fsize-2">
														<small  class="opacity-5"> </small>
														 <img id="total_route_img" style="width: 32px; height: 31px;" src="{{asset('/public/images/logos/load.png.gif')}}"   alt="Elite SoftLab" width="120" height="50"> 
  
														<small class="fsize-2" id="janu">{{number_format($routess)}} </small>
													</div>
													<div class="ml-auto">
														<div class="widget-title ml-auto font-size-lg font-weight-normal text-muted">
															<span class="text-warning pl-2"> </span>
														</div>
													</div>
													
												</div>
											</div>
										</div>
									</div>
								</div>
								</div>


						</div> <!-- Col-md-3 -->

						<div class="col-md-3">
								<div class="card-shadow-primary mb-3 widget-chart widget-chart2 text-left card bg-asteroid text-white">
								<div class="widget-chat-wrapper-outer">
									<div class="widget-chart-content">
										<h6 class="widget-subheading">Total Salesmans </h6>
										<div class="widget-chart-flex">
											<div class="widget-numbers mb-0 w-100">
												<div class="widget-chart-flex">
													<div class="fsize-2">
														<small  class="opacity-5"> </small>
														<img id="total_salesman_img" style=" width: 32px; height: 31px;" src="{{asset('/public/images/logos/load.png.gif')}}"   alt="Elite SoftLab" width="120" height="50">

														<small class="fsize-2" id="babu">{{number_format($salesmans)}} </small>
													</div>
													<div class="ml-auto">
														<div class="widget-title ml-auto font-size-lg font-weight-normal text-muted">
															<span class="text-warning pl-2"> </span>
														</div>
													</div>
													
												</div>
											</div>
										</div>
									</div>
								</div>
								</div>
						</div> <!-- Col-md-3 -->
						<div class="col-md-3">
								<div class="card-shadow-primary mb-3 widget-chart widget-chart2 text-left card bg-asteroid text-white">
								<div class="widget-chat-wrapper-outer">
									<div class="widget-chart-content">
										<h6 class="widget-subheading">Total Customer </h6>
										<div class="widget-chart-flex">
											<div class="widget-numbers mb-0 w-100">
												<div class="widget-chart-flex">
													<div class="fsize-2">
														<small  class="opacity-5"> </small>
														<img id="total_outlet_img" style=" width: 32px; height: 31px;" src="{{asset('/public/images/logos/load.png.gif')}}"   alt="Elite SoftLab" width="120" height="50">

														<small class="fsize-2" id="darling">{{number_format($outlets)}} </small>
													</div>
													<div class="ml-auto">
														<div class="widget-title ml-auto font-size-lg font-weight-normal text-muted">
															<span class="text-warning pl-2"> </span>
														</div>
													</div>
													
												</div>
											</div>
										</div>
									</div>
								</div>
								</div>
						</div> <!-- Col-md-3 -->
						<div class="col-md-3">
								<div class="card-shadow-primary mb-3 widget-chart widget-chart2 text-left card bg-asteroid text-white">
								<div class="widget-chat-wrapper-outer">
									<div class="widget-chart-content">
										<h6 class="widget-subheading">Avg.Customers Per Route </h6>
										<div class="widget-chart-flex">
											<div class="widget-numbers mb-0 w-100">
												<div class="widget-chart-flex">
													<div class="fsize-2">
														<small  class="opacity-5"> </small>
														<img id="total_customer_img" style=" width: 32px; height: 31px;" src="{{asset('/public/images/logos/load.png.gif')}}"   alt="Elite SoftLab" width="120" height="50"> 
														@php 
														  $avrage_route=  $outlets / $routess;
                                                          $actual_val=round($avrage_route);
														@endphp
														<small class="fsize-2" id="love_kiss">{{$actual_val}} </small>
													</div>
													<div class="ml-auto">
														<div class="widget-title ml-auto font-size-lg font-weight-normal text-muted">
															<span class="text-warning pl-2"> </span>
														</div>
													</div>
													
												</div>
											</div>
										</div>
									</div>
								</div>
								</div>

							
						</div> <!-- Col-md-3 -->

					</div> </br>
						
					<div class="row">
						<div class="col-md-3">
							<div class="main-card  card" style="height:108%;width: 100%;">
							<div class="card-body" >
							<h6 style="width: 300px" class="widget-subheading"><b>Route Completion Rate</b></h6>
</br>

								<div id="completion_rate_id">

									<p style="margin: 0px 0px 12px 0px;">Route Completion Rate</p>
									<div class="container">
									<div class="skills complition " id="complition" style="width: 0%; height: 20px; background-color: #2405cf;"> .</div> 

									</div>

									<p style="margin: 16px 0px 12px 0px;">Route Success Rate</p>
									<div class="container">
									<div class="skills success" id="success" style="width: 0%; height: 20px; background-color: #32CD32;">.</div>
									</div>

									<p style="margin: 16px 0px 12px 0px;">Route Incompletion Rate</p>
									<div class="container  ">
									<div class="skills  incomplition" id="incomplition" style="width: 0%; height: 20px; background-color: #FF0000;">. </div>
									</div>
 
								</div><!-- completion_rate_id -->

							</div><!-- Main Card -->
							</div><!-- Card Body -->

						</div>
						<div class="col-md-5">
							<div class="main-card  card" style="height: 108%; width: 100%;">
							<div class="card-body" >
							<h6 style="width: 350px" class="widget-subheading"><b>Monthly Comparison Trend</b></h6>
</br>
							<div id="monthly_comparison" style="height: 350px;  ">
			 	 </div>
				</div> 
			   </div> 

						</div> <!-- Col-md-6 -->
						<div class="col-md-4">

							<div class="main-card  card" style="height: 51%; width: 100%;">
							<div class="card-body" >
							<h6 style="width: 250px" class="widget-subheading"><b>Drop Size by Revenue</b></h6>
</br>
							<div id="drop_size_by_revenue_c" style="height: 80%; width: 100%;"></div>
						 
							</div>
							</div> 
							</br> 
							<div class="main-card  card" style="height: 52%; width: 100%;">
							<div class="card-body" >
							<h6 style="width: 250px" class="widget-subheading"><b>Drop Size by Volume</b></h6>
</br>
							<div id="drop_size_by_valume_c" style="height: 80%; width: 100%;"></div>
							</div>
							</div> 

							
						</div>
					</div><!-- row -->

					</div><!-- Main Card -->
				</div><!-- Card Body -->

				<div class="page-title-heading text-white"><h4 style="background:#5bb6e6; padding: 8px 3px 8px 10px;" > 
				Route Performance</h4></div>
				<div class="main-card  card">
					<div class="card-body" style="" >

					<div class="row" style="">
						<div class="col-md-12" >

							<div class="main-card card" style="height: 80px;" >
							<div class="card-body">

							<div class="row">

								<div class="col-md-3" style="margin: 6px 0px 0px 0px;">
								<div class="position-relative form-group">
								<h4>Top Performance </h4>

								</div>
								</div>

								<div class="col-md-3" style="margin: 0px 0px 0px -50px;">
								<div class="position-relative form-group">
								<select class="mb-2 form-control" name="top_performance_option" id="top_performance_option">
							 	<option selected value="1" >Route</option>
								<option value="2" >Salesman</option>
								</select>
								</div>
								</div>


								<div class="col-md-6" style="margin: 10px 0px 0px 15px;" style="" id="total_route_performances">
								<div class="position-relative form-group">
								<h4>Monthly Route Performance </h4>

								</div>
								</div>
								
								
								<br>
								<br>
								<br>
								<br>
								
								<div class="col-md-6" style="margin: 10px 0px 0px 15px;" style="display:none;" id="total_salesman_performances">
								<div class="position-relative form-group">
								<h4>Monthly Salesman Performance </h4>

								</div>
								</div>

							</div><!-- Row closed -->

							</div><!-- main-card -->
							</div><!-- card-body -->


						</div><!-- col-md-12 -->
					</div><!-- Row closed -->
					</br>
				 
					 <div class="row" style="" id="total_route_performance">
                   <div class="col-md-6"> 
						<div class="main-card  card">
							<div class="card-body" style="height: 100%; width: 100%;">
							 <h5 class="card-title">TOP PERFORMER </h5>
								<!-- <h5 class="card-title">Total Customer Category</h5>-->
								<div id="" >
									
								<table  class=" table order-list table table-bordered " style="height: 100%;width: 100%;font-size: 12px;">
									<thead>
									<tr>
									    <th class="fontsize text-left" style="min-width: 145px;"> Route</th>
										<th class="fontsize text-right" style="min-width: 145px;"> Total Sales</th>
										<th class="fontsize text-right" style="min-width: 145px;"> Total Collection</th>
										<th class="fontsize text-right" style="min-width: 160px;"> Total Return</th>
									</tr>
									</thead>				
								     <tbody id="brand_get_data">
									
							 		 <img id="total_route_performance_img" style="margin: 20px 0px 0 10px; width: 32px; height: 31px;;" src="{{asset('/public/images/logos/load.png.gif')}}"   alt="Elite SoftLab" width="120" height="50">
									 
                                     </tbody>
                                  </table>
							   </div>
							</div>
							</div> 
						</div>
						 
					  <div class="col-md-6">
					 <div class="main-card  card">
					  <div class="card-body" style="height: 364px; width: 100%;">
					     <h5 class="card-title" id="brand_month_text"> </h5>
						
							<!-- <h5 class="card-title">Total Customer Category</h5>-->
							<div id="year_wise_sales" style="height: 94%; width: 100%;">								
							<img id="route_year_img" style="display:none; margin: 20px 0px 0 140px; height: 49px; width: 53px;" src="{{asset('/public/images/logos/load.png.gif')}}"   alt="Elite SoftLab" width="120" height="50">
						    </div>
						</div>
						</div> 
					  </div> 
				  </div> 
				 
					   <div class="row" style="display:none;" id="total_salesman_performance">
                   <div class="col-md-6"> 
						<div class="main-card  card">
							<div class="card-body" style="height: 364px;width: 100%;">
							 <h5 class="card-title">TOP PERFORMER   </h5>
								<!-- <h5 class="card-title">Total Customer Category</h5>-->
								<div id="" >
									
								<table  class=" table order-list table table-bordered " style="height: 294px; width: 100%; font-size: 12px;">
									<thead>
									<tr>
									    <th class="fontsize text-left" style="min-width: 76px;"> Salesman</th>
										<th class="fontsize text-right"> Total Sales</th>
										<th class="fontsize text-right"> Total Collection</th>
										<th class="fontsize text-right"> Total Return</th>
										<th class="fontsize text-right"> Total Exchange</th>
									</tr>
									</thead>				
								     <tbody id="salesman_get_data">
									
							 		 <img id="total_salesman_performance_img" style="margin: 20px 0px 0 10px; width: 32px; height: 31px;;" src="{{asset('/public/images/logos/load.png.gif')}}"   alt="Elite SoftLab" width="120" height="50">
									 
                                     </tbody>
                                  </table>
							   </div>
							</div>
							</div> 
						</div>
						 
					  <div class="col-md-6">
					 <div class="main-card  card">
					  <div class="card-body" style="height: 370px;width: 160px;">
					     <h5 class="card-title" id="salesman_month_text"></h5>
						
							<!-- <h5 class="card-title">Total Customer Category</h5>-->
							<div id="salesman_year_wise_sales" style="height: 300px;width: 490px;">
						 <img id="salesman_year_img" style="display:none; margin: 20px 0px 0 140px; height: 49px; width: 53px;" src="{{asset('/public/images/logos/load.png.gif')}}"   alt="Elite SoftLab" width="120" height="50">
						    </div>
						</div>
						</div> 
					  </div> 
				  </div> 
				 
					</div><!-- Main Card -->
				</div><!-- Card Body -->

				<div class="page-title-heading text-white"><h4 style="background:#5bb6e6; padding: 8px 3px 8px 10px;" > 
				Route Expense Analysis</h4></div>

				<div class="main-card  card">
					<div class="card-body">
					
					 <div class="row" >
                   <div class="col-md-6"> 
						<div class="main-card  card">
							<div class="card-body" style="height: 364px; width: 100%;"> 
							 <h5 class="card-title">Expense By Route</h5>
								<!-- <h5 class="card-title">Total Customer Category</h5>-->
								<div id="" >
								<table  class=" table order-list table table-bordered " style="height: 294px; width: 100%; font-size: 12px;">
								 
									<thead>
									<tr>
									    <th class="fontsize text-left" style="min-width: 285px;"> Route</th>
										<th class="fontsize text-right" style="min-width: 285px;"> Total Expense</th>											
										 
									</tr>
									</thead>				
								     <tbody id="route_exp_get_data">
									
							 		 <img id="total_route_exp_performance_img" style="margin: 20px 0px 0 10px; width: 32px; height: 31px;;" src="{{asset('/public/images/logos/load.png.gif')}}"   alt="Elite SoftLab" width="120" height="50">
									 
                                     </tbody>
                                  </table>
							   </div>
							</div>
							</div> 
						</div>
						 
					  <div class="col-md-6">
					 <div class="main-card  card">
					  <div class="card-body" style="height: 100%;width: 100%;">
					     <h5 class="card-title" id="route_exp_month_text"></h5>
						
							<!-- <h5 class="card-title">Total Customer Category</h5>-->
							<div id="route_exp_year_wise_sales" style="height: 296px;width: 100%;">
						 <img id="route_exp_year_img" style="display:none; margin: 20px 0px 0 140px; height: 49px; width: 53px;" src="{{asset('/public/images/logos/load.png.gif')}}"   alt="Elite SoftLab" width="120" height="50">
						    </div>
						</div>
						</div> 
					  </div> 
				  </div>  
					</div><!-- Main Card -->
				</div><!-- Card Body -->
 
				<div class="page-title-heading text-white"><h4 style="background:#5bb6e6; padding: 8px 3px 8px 10px;" > 
				Route Efficency Overview</h4></div>

				<div class="row">
						<div class="col-md-12">
							<div class="main-card card" style="height: 100%;">
							<div class="card-body">

							<table class=" table order-list table table-bordered  w-auto" style="height: 100%;">
								 <thead > 

									 <th style="min-width:70px; text-align: left;">S. No.</th>
									 <th style="min-width:120px; text-align: left;">Route</th>
									 <th style="min-width:200px; text-align: left;">Warehouse</th>
									 <th style="min-width:150px; text-align: left;">Salesman	</th>
									 <th style="min-width:120px; text-align: right;">Total Customer</th>
									 <th style="min-width:120px; text-align: right;">Total Visit Days</th>
									 <th style="min-width:120px; text-align: right;">Planned Visit</th>
									 <th style="min-width:120px; text-align: right;">Unplanned Visit </th>
									 <th style="min-width:120px; text-align: right;">Drop Rate %</th>
									 <th style="min-width:120px; text-align: right;">Avg. time Spend Per Outlet</th>
									 <th style="min-width:120px; text-align: right;">Total Invoice No.</th>	
									 <th style="min-width:120px; text-align: right;">Avg. Invoice Per day</th>
									 <th style="min-width:120px; text-align: right;">Sales (Inv. Value)</th>
									 <th style="min-width:120px; text-align: right;">Sales Per Day</th>
									 <th style="min-width:120px; text-align: right;">Total Collection</th>
									 <th style="min-width:120px; text-align: right;">Collection Per Day</th>
									 <th style="min-width:120px; text-align: right;">Pending Collection</th>
								 </thead>
							  <tbody id="route_overview_get_data">
								  
									<img id="route_overview_img" style="margin: 20px 0px 0 10px; width: 32px; height: 31px;;" src="{{asset('/public/images/logos/load.png.gif')}}"   alt="Elite SoftLab" width="120" height="50">
								   
								   </tbody>
							</table>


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

<script type="text/javascript" src="https://cdn.jsdelivr.net/jquery/latest/jquery.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script> 
<script nonce="undefined" src="https://cdn.zingchart.com/zingchart.min.js"></script>
<script type="text/javascript">

var jq = $.noConflict();
	//here for date picker
$(function() {

    var start = moment().subtract(29, 'days');
    var end = moment();

    function cb(start, end) {
        $('#reportrange span').html(start.format('Y-m-d') + ' - ' + start.format('Y-m-d'));
    }

    $('#reportrange').daterangepicker({
        startDate: start,
        endDate: end,
       
    }, cb);

    cb(start, end);

});

  jq(document).ready(function() {
	$('#region_filter').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});	
	$('#warehouse_filter').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});	
	$('#route_filter').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	$('#top_performance_option').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	$('#sub_region_filter').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});

	  
	   var all_region=0;
		var all_warehouse=0;
		var all_route=0;
		var salesman=0;
		 
	var report_date =  $('#reportrange').text();
		
		var result=report_date.split("-");
		
		var from_date = new Date(result[0]).toLocaleDateString('fr-CA');
		var to_date=new Date(result[1]).toLocaleDateString('fr-CA');
		var year = new Date().getFullYear();

		     const d = new Date();
            let month = d.getMonth(); 

			@if(count($region)<=1)	
              var region_value = jq('#region_filter1').val();
             // get_subregion(region_value); 
			   /*  today_collection(all_region);
				today_invoice(all_region);
				total_collection(all_region);
				total_invoice(all_region);
				get_year_chart(all_region);
			    get_month_chart(all_region); 
				total_region(all_region);
			    total_brand_performance(all_region);
				total_material_group(all_region);
				total_customer_segment(all_region); */
			   all_region= region_value; 
            @endif

			@if(count($warehouse)<=1)	
              var ware_value = jq('#warehouse_filter1').val();
             // get_subregion(region_value); 
			   /*  today_collection(all_region);
				today_invoice(all_region);
				total_collection(all_region);
				total_invoice(all_region);
				get_year_chart(all_region);
			    get_month_chart(all_region); 
				total_region(all_region);
			    total_brand_performance(all_region);
				total_material_group(all_region);
				total_customer_segment(all_region); */
				all_warehouse= ware_value; 
            @endif
	   
      $("#region_filter").change(function(){
        var region_value = jq('#region_filter').val(); 
        if(region_value == 0){ 
        var element = $(this).find('option:selected'); 
        var region  = element.attr("data-value");
            all_region= region ;  
        }else{
              var region = jq('#region_filter').val();
			all_region= region ;  
        }
		/* loader */
		          jq('#total_customer_img').show();
		          jq('#total_salesman_img').show();
		           jq('#route_year_img').show();
		           jq('#total_route_performance_img').show();
		           jq('#total_route_img').show();
				   jq('#route_overview_img').show();
				    jq('#salesman_year_img').show();
		          jq('#total_salesman_performance_img').show();
				   jq('#total_route_exp_img').show();
		          jq('#route_exp_year_img').show();
				    jq('#total_route_exp_performance_img').show();
		          jq('#total_outlet_img').show();
		          jq('#monthly_comparison_trend_graph_img').show();
			 /* End loader */
		 region_data(from_date,to_date,all_region,all_warehouse,all_route);
         sales_data(from_date,to_date,all_region,all_warehouse,all_route);
         outlet_data(from_date,to_date,all_region,all_warehouse,all_route);
         customer_data(from_date,to_date,all_region,all_warehouse,all_route);
		 // sales_year_chart_route_dashboard(from_date,to_date,all_route,salesman);
		   //date_wise(from_date,to_date,all_region,all_warehouse,all_route);
		  route_completion_rate_dashboard(from_date,to_date,month,all_region,all_route);
		  route_completion_rate_dashboard1(from_date,to_date,month,all_region,all_route);
		  route_completion_rate_dashboard2(from_date,to_date,month+1,all_region,all_route);
		  monthly_comparison_trend_graph_function(month+1,all_region,all_warehouse,all_route);
		  sales_route_year_chart_dashboard(year,all_region,all_warehouse,all_route);
		  fetch_total_route_dashboard(from_date,to_date,all_region,all_warehouse,all_route);
		  fetch_total_salesman_dashboard(from_date,to_date,all_region,all_warehouse,all_route,salesman);
		sales_salesman_year_chart_dashboard(year,all_region,all_warehouse,all_route,salesman);
		fetch_total_route_expense_dashboard(from_date,to_date,all_region,all_warehouse,all_route);
		route_expense_year_chart_dashboard(year,all_region,all_warehouse,all_route);
		fetch_route_efficency_overview(from_date,to_date,all_region,all_warehouse,all_route);
		drop_size_by_revenue_chart(from_date,to_date,month+1,all_region,all_route);
		drop_size_by_volume_chart(from_date,to_date,month+1,all_region,all_route);
	 	get_subregion(all_region); 
        });

		 
		
		var report_date =  $('#reportrange').text();
		
		var result=report_date.split("-");
		$("#warehouse_filter").change(function(){
        var ware_value = jq('#warehouse_filter').val();
       
        if(ware_value == 0){
         var element = $(this).find('option:selected'); 
         var warehouse  = element.attr("data-value");
            all_warehouse= warehouse ; 
        }else{
               var warehouse = jq('#warehouse_filter').val();
			all_warehouse= warehouse ; 
			  
        }
		/* loader */
		          jq('#total_customer_img').show();
		          jq('#total_salesman_img').show();
		          jq('#total_route_img').show();
		          jq('#route_year_img').show();
				  jq('#route_overview_img').show();
		          jq('#total_route_performance_img').show();
				   jq('#salesman_year_img').show();
		          jq('#total_salesman_performance_img').show();
				   jq('#total_route_exp_img').show();
		          jq('#route_exp_year_img').show();
				    jq('#total_route_exp_performance_img').show();
		          jq('#total_outlet_img').show();
		          jq('#monthly_comparison_trend_graph_img').show();
			 /* End loader */
		 region_data(from_date,to_date,all_region,all_warehouse,all_route);
         sales_data(from_date,to_date,all_region,all_warehouse,all_route);
         outlet_data(from_date,to_date,all_region,all_warehouse,all_route);
         customer_data(from_date,to_date,all_region,all_warehouse,all_route);
		//  sales_year_chart_route_dashboard(from_date,to_date,all_route,salesman);
		// date_wise(from_date,to_date,all_region,all_warehouse,all_route);
		  route_completion_rate_dashboard(from_date,to_date,month,all_region,all_route);
		  route_completion_rate_dashboard1(from_date,to_date,month,all_region,all_route); 
		  route_completion_rate_dashboard2(from_date,to_date,month+1,all_region,all_route);
		  monthly_comparison_trend_graph_function(month+1,all_region,all_warehouse,all_route);
		  sales_route_year_chart_dashboard(year,all_region,all_warehouse,all_route);
		  fetch_total_route_dashboard(from_date,to_date,all_region,all_warehouse,all_route);
		  fetch_total_salesman_dashboard(from_date,to_date,all_region,all_warehouse,all_route,salesman);
		sales_salesman_year_chart_dashboard(year,all_region,all_warehouse,all_route,salesman);
		fetch_total_route_expense_dashboard(from_date,to_date,all_region,all_warehouse,all_route);
		route_expense_year_chart_dashboard(year,all_region,all_warehouse,all_route);
		fetch_route_efficency_overview(from_date,to_date,all_region,all_warehouse,all_route);
		drop_size_by_revenue_chart(from_date,to_date,month+1,all_region,all_route);
		drop_size_by_volume_chart(from_date,to_date,month+1,all_region,all_route);
        });
		
		$("#route_filter").change(function(){
        var rr_value = jq('#route_filter').val();
       
        if(rr_value == 0){
          
        var element = $(this).find('option:selected'); 
        var route  = element.attr("data-value");
            all_route= route ; 
        }else{
               var route = jq('#route_filter').val();
			all_route= route ; 
			  
        }
		/* loader */
		          jq('#total_customer_img').show();
		         jq('#total_salesman_img').show();
		          jq('#total_route_img').show();
		          jq('#route_year_img').show();
		          jq('#total_route_performance_img').show();
				   jq('#total_route_exp_img').show();
		          jq('#route_exp_year_img').show();
				  jq('#route_overview_img').show();
				    jq('#total_route_exp_performance_img').show();
				  jq('#salesman_year_img').show();
		          jq('#total_salesman_performance_img').show();
		          jq('#total_outlet_img').show();
		          jq('#monthly_comparison_trend_graph_img').show();
			 /* End loader */
		 region_data(from_date,to_date,all_region,all_warehouse,all_route);
		 sales_data(from_date,to_date,all_region,all_warehouse,all_route);
		 outlet_data(from_date,to_date,all_region,all_warehouse,all_route);
		 customer_data(from_date,to_date,all_region,all_warehouse,all_route);
		  //sales_year_chart_route_dashboard(from_date,to_date,all_route,salesman);
		// date_wise(from_date,to_date,all_region,all_warehouse,all_route);
		route_completion_rate_dashboard(from_date,to_date,month,all_region,all_route);
		route_completion_rate_dashboard1(from_date,to_date,month,all_region,all_route);
		route_completion_rate_dashboard2(from_date,to_date,month+1,all_region,all_route);
		monthly_comparison_trend_graph_function(month+1,all_region,all_warehouse,all_route);
		sales_route_year_chart_dashboard(year,all_region,all_warehouse,all_route);
		fetch_total_route_dashboard(from_date,to_date,all_region,all_warehouse,all_route);
		fetch_total_salesman_dashboard(from_date,to_date,all_region,all_warehouse,all_route,salesman);
		sales_salesman_year_chart_dashboard(year,all_region,all_warehouse,all_route,salesman);
		fetch_total_route_expense_dashboard(from_date,to_date,all_region,all_warehouse,all_route);
		route_expense_year_chart_dashboard(year,all_region,all_warehouse,all_route);
		fetch_route_efficency_overview(from_date,to_date,all_region,all_warehouse,all_route);
		drop_size_by_revenue_chart(from_date,to_date,month+1,all_region,all_route);
		drop_size_by_volume_chart(from_date,to_date,month+1,all_region,all_route);
        });
		 var report_date =  $('#reportrange').text();
		
		var result=report_date.split("-");
         function region_data(from_date,to_date,all_region,all_warehouse,all_route)
         { 
		   jq.ajax({
			url: "{{ URL('route_data/') }}"+"/"+from_date+"/"+to_date+"/"+all_region+"/"+all_warehouse+"/" +all_route,     
			type:"GET",
			success:function(respons)
			{
				
				 jq('#janu').text(respons);
				jq('#total_route_img').hide();
				
			}
		   });
          }
		  var report_date =  $('#reportrange').text();
		
		var result=report_date.split("-");
		  function sales_data(from_date,to_date,all_region,all_warehouse,all_route)
           { 
		   jq.ajax({
			url: "{{ URL('sales_data/') }}"+"/"+from_date+"/"+to_date+"/"+all_region+"/"+all_warehouse+"/" +all_route,     
			type:"GET",
			success:function(respons)
			{
				  
				jq('#babu').text(respons);
				jq('#total_salesman_img').hide();
				
			}
		   });
           }
		   var report_date =  $('#reportrange').text();
		
		var result=report_date.split("-");
		   function outlet_data(from_date,to_date,all_region,all_warehouse,all_route)
           { 
		   jq.ajax({
			url: "{{ URL('outlet_data/') }}"+"/"+from_date+"/"+to_date+"/"+all_region+"/"+all_warehouse+"/" +all_route,     
			type:"GET",
			success:function(respons)
			{
				  
				jq('#darling').text(respons);
				jq('#total_outlet_img').hide();
				
			}
		   });
           }
 
 var report_date =  $('#reportrange').text();
		
		var result=report_date.split("-");
		 function customer_data(from_date,to_date,all_region,all_warehouse,all_route)
				   { 
				   jq.ajax({
					url: "{{ URL('customer_data/') }}"+"/"+from_date+"/"+to_date+"/"+all_region+"/"+all_warehouse+"/"+all_route,     
					type:"GET",
					success:function(respons)
					{
						
						 jq('#love_kiss').text(respons);
						jq('#total_customer_img').hide();
						
					}
				   });
				   }
        
		$("#top_performance_option").change(function(){
			var performance=jq('#top_performance_option').val();
			 
			  if(performance==1){
				   jq('#route_year_img').show();
				   jq('#total_route_performance_img').show();
				 //  jq('#salesman_year_img').hide();  
			      // jq('#total_salesman_performance_img').hide(); 
			       jq('#total_route_performance').show(); 
			       jq('#total_route_performances').show(); 
			       jq('#total_salesman_performance').hide(); 
			       jq('#total_salesman_performances').hide(); 
				 sales_route_year_chart_dashboard(year,all_region,all_warehouse,all_route);
				 fetch_total_route_dashboard(from_date,to_date,all_region,all_warehouse,all_route);
			}
			else if(performance==2){
				jq('#salesman_year_img').show();
				 jq('#total_salesman_performance_img').show();
				 jq('#total_salesman_performances').show();
				 // jq('#route_year_img').hide();  
			      // jq('#total_route_performance_img').hide(); 
			       jq('#total_salesman_performance').show(); 
			       jq('#total_route_performance').hide(); 
			       jq('#total_route_performances').hide(); 
			 	sales_salesman_year_chart_dashboard(year,all_region,all_warehouse,all_route,salesman);
				 fetch_total_salesman_dashboard(from_date,to_date,all_region,all_warehouse,all_route,salesman);
			}
            
		});
		  
	 
	 function fetch_total_route_dashboard(from_date,to_date,all_region,all_warehouse,all_route)
		{ 
		jq.ajax({
			url: "{{ URL('fetch_total_route_dashboard/') }}"+"/"+from_date+"/"+to_date+"/"+all_region+"/"+all_warehouse+"/"+all_route, 
			type:"GET",
			success:function(respons)
			{
				var data = jQuery.parseJSON(respons);
				$('#brand_get_data').html(data.html);
				 jq('#total_route_performance_img').hide(); 

				 sales_route_year_chart_dashboard(year,all_region,all_warehouse,all_route);
		    	}
		});
		}
		 
	 function sales_route_year_chart_dashboard(year,all_region,all_warehouse,all_route)
			{
				var routes  = $('.route_sales').first().attr('brand_id');
				 var route_name  = $('.route_sales').first().attr('route_name');
			  var flag=0; 
				jq.ajax({
				url: "{{ URL('sales_route_year_chart_dashboard/') }}"+"/"+year+"/"+routes+"/"+all_region+"/"+all_warehouse+"/"+all_route+"/"+flag,     
				type:"GET",
					success:function(respons)
					{
						yearwise_graph(respons);
						jq('#route_year_img').hide();
					}
				});
			}

			   $(document).on('click', '.route_sales', function(e) {
			jq('#route_year_img').show();
		    e.preventDefault();
			
            var routes  = $(this).attr('brand_id');
            var route_name  = $(this).attr('route_name');
			 
			 jq('#brand_month_text').text(route_name);
			 var report_date =  $('#reportrange').text();
		     var result=report_date.split("-");
		     var from_date = new Date(result[0]).toLocaleDateString('fr-CA');
		     var to_date=new Date(result[1]).toLocaleDateString('fr-CA');
			  var flag=1;
			 jq.ajax({ 
				url: "{{ URL('sales_route_year_chart_dashboard/') }}"+"/"+year+"/"+routes+"/"+all_region+"/"+all_warehouse+"/"+all_route+"/"+flag,     
				type:"GET",
					success:function(respons)
					{
						yearwise_graph(respons); 
						  jq('#route_year_img').hide(); 
					}
				});
 
		     });  
			 
			
	  function fetch_total_salesman_dashboard(from_date,to_date,all_region,all_warehouse,all_route,salesman)
		  { 
		jq.ajax({
			url: "{{ URL('fetch_total_salesman_dashboard/') }}"+"/"+from_date+"/"+to_date+"/"+all_region+"/"+all_warehouse+"/"+all_route+"/"+salesman, 
			type:"GET",
			success:function(respons)
			{
				var data = jQuery.parseJSON(respons);
				$('#salesman_get_data').html(data.html);
				 jq('#total_salesman_performance_img').hide(); 

				 sales_salesman_year_chart_dashboard(year,all_region,all_warehouse,all_route,salesman);
		    	}
		});
		}
			 function sales_salesman_year_chart_dashboard(year,all_region,all_warehouse,all_route,salesman)
			{
				var salesman  = $('.salesman_sales').first().attr('salesman_ids'); 
                var salesman_name  = $('.salesman_sales').first().attr('salesman_name');
			 var flag=0; 
				jq.ajax({
				url: "{{ URL('sales_salesman_year_chart_dashboard/') }}"+"/"+year+"/"+salesman+"/"+all_region+"/"+all_warehouse+"/"+all_route+"/"+salesman+"/"+flag,     
				type:"GET",
					success:function(respons)
					{
						salesman_yearwise_graph(respons);
						jq('#salesman_year_img').hide();
					}
				});
			}

			   $(document).on('click', '.salesman_sales', function(e) {
			jq('#salesman_year_img').show();
		    e.preventDefault();
			
            var salesman  = $(this).attr('salesman_ids');
            var salesman_name  = $(this).attr('salesman_name');
			 
			 jq('#salesman_month_text').text(salesman_name);
			 var report_date =  $('#reportrange').text();
		     var result=report_date.split("-");
		     var from_date = new Date(result[0]).toLocaleDateString('fr-CA');
		     var to_date=new Date(result[1]).toLocaleDateString('fr-CA');
			  var flag=1;
			 jq.ajax({ 
				url: "{{ URL('sales_salesman_year_chart_dashboard/') }}"+"/"+year+"/"+salesman+"/"+all_region+"/"+all_warehouse+"/"+salesman+"/"+all_route+"/"+flag,     
				type:"GET",
					success:function(respons)
					{
						 salesman_yearwise_graph(respons); 
						  jq('#salesman_year_img').hide(); 
					}
				});
 
		     });  

    function fetch_total_route_expense_dashboard(from_date,to_date,all_region,all_warehouse,all_route)
		  { 
		jq.ajax({
			url: "{{ URL('fetch_total_route_expense_dashboard/') }}"+"/"+from_date+"/"+to_date+"/"+all_region+"/"+all_warehouse+"/"+all_route, 
			type:"GET",
			success:function(respons)
			{
				var data = jQuery.parseJSON(respons);
				$('#route_exp_get_data').html(data.html);
				 jq('#total_route_exp_performance_img').hide(); 

				 route_expense_year_chart_dashboard(year,all_region,all_warehouse,all_route);
		    	}
		});
		}
			 function route_expense_year_chart_dashboard(year,all_region,all_warehouse,all_route)
			{
				var route_expense  = $('.route_expense_s').first().attr('r_expense_ids'); 
                var route_expense_name  = $('.route_expense_s').first().attr('route_expense_name');
			 var flag=0; 
				jq.ajax({
				url: "{{ URL('route_expense_year_chart_dashboard/') }}"+"/"+year+"/"+route_expense+"/"+all_region+"/"+all_warehouse+"/"+all_route+"/"+flag,     
				type:"GET",
					success:function(respons)
					{
						route_exp_yearwise_graph(respons);
						jq('#route_exp_year_img').hide();
					}
				});
			}

			   $(document).on('click', '.route_expense_s', function(e) {
			jq('#route_exp_year_img').show();
		    e.preventDefault();
			
            var route_expense  = $(this).attr('r_expense_ids');
            var route_expense_name  = $(this).attr('route_expense_name');
			 
			 jq('#route_exp_month_text').text(route_expense_name);
			 var report_date =  $('#reportrange').text();
		     var result=report_date.split("-");
		     var from_date = new Date(result[0]).toLocaleDateString('fr-CA');
		     var to_date=new Date(result[1]).toLocaleDateString('fr-CA');
			  var flag=1;
			 jq.ajax({ 
				url: "{{ URL('route_expense_year_chart_dashboard/') }}"+"/"+year+"/"+route_expense+"/"+all_region+"/"+all_warehouse+"/"+all_route+"/"+flag,     
				type:"GET",
					success:function(respons)
					{
						route_exp_yearwise_graph(respons); 
						  jq('#route_exp_year_img').hide(); 
					}
				});
 
		     }); 
			 
			 
			 //fetch_route_efficency_overview

	 function fetch_route_efficency_overview(from_date,to_date,all_region,all_warehouse,all_route)
		{ 
		jq.ajax({
			url: "{{ URL('fetch_route_efficency_overview/') }}"+"/"+from_date+"/"+to_date+"/"+all_region+"/"+all_warehouse+"/"+all_route, 
			type:"GET",
			success:function(respons)
			{
				var data = jQuery.parseJSON(respons);
				$('#route_overview_get_data').html(data.html);
				 jq('#route_overview_img').hide(); 

				  
		    	}
		});
		}

	 function drop_size_by_revenue_chart(from_date,to_date,month,all_region,all_route)
		{ 
		jq.ajax({
			url: "{{ URL('drop_size_by_revenue_chart/') }}"+"/"+from_date+"/"+to_date+"/"+month+"/"+all_region+"/"+all_route, 
			type:"GET",
			success:function(respons)
			{
				//var data = jQuery.parseJSON(respons);
				//$('#drop_size_by_revenues').html(data.html);
				drop_size_by_revenues(respons);
				// jq('#drop_size_by_revenue_img').hide(); 

				  
		    	}
		});
		}

   function drop_size_by_volume_chart(from_date,to_date,month,all_region,all_route)
		{ 
		jq.ajax({
			url: "{{ URL('drop_size_by_volume_chart/') }}"+"/"+from_date+"/"+to_date+"/"+month+"/"+all_region+"/"+all_route, 
			type:"GET",
			success:function(respons)
			{
				//var data = jQuery.parseJSON(respons);
				//$('#drop_size_by_revenues').html(data.html);
				drop_size_by_valume(respons);
				// jq('#drop_size_by_revenue_img').hide(); 

				  
		    	}
		});
		}
		
		//	var report_date =  $('#reportrange').text();
		
		//var result=report_date.split("-");
	   function date_wise(from_date,to_date,all_region,all_warehouse,all_route)
				   { 
				   jq.ajax({
					url: "{{ URL('date_wise/') }}"+"/"+from_date+"/"+to_date+"/"+all_region+"/"+all_warehouse+"/" +all_route,     
					type:"GET",
					success:function(respons)
					{
						  
					//	jq('#reportrange').text(respons);
						// jq('#total_customer_img').hide();
						
					}
				   });
				   } 
				   
	   
	  /*  function sales_year_chart_route_dashboard(from_date,to_date,all_route,salesman)
			{
				var brand  = $('.route_sales').first().attr('brand_id');
			 var flag=0;
				jq.ajax({
				url: "{{ URL('sales_year_chart_route_dashboard/') }}"+"/"+from_date+"/"+to_date+"/"+all_route+"/"+salesman+"/"+flag,     
				type:"GET",
					success:function(respons)
					{
						top_performance(respons); 
						  jq('#mat_group_by_region_img').hide(); 
					}
				});
			} */
				      
					  var report_date =  $('#reportrange').text();
		
		var result=report_date.split("-");
				    function route_completion_rate_dashboard(from_date,to_date,month,all_region,all_route)
				   { 
				   jq.ajax({
					url: "{{ URL('route_completion_rate_dashboard/') }}"+"/"+from_date+"/"+to_date+"/"+month+"/"+all_region+"/"+all_route,     
					type:"GET",
					success:function(respons)
					{ 
						  jq('#complition').text(respons + '%');
						  document.getElementById('complition').style.width =  respons + '%' ;
						 
					}
				   });
				   }
				    var report_date =  $('#reportrange').text();
		
		var result=report_date.split("-");
				    function route_completion_rate_dashboard1(from_date,to_date,month,all_region,all_route)
				   { 
				   jq.ajax({
					url: "{{ URL('route_completion_rate_dashboard1/') }}"+"/"+from_date+"/"+to_date+"/"+month+"/"+all_region+"/"+all_route,      
					type:"GET",
					success:function(respons)
					{ 
						  jq('#success').text(respons + '%');
						  document.getElementById('success').style.width =  respons + '%' ;
						 
					}
				   });
				   }
				   
				    var report_date =  $('#reportrange').text();
		
		var result=report_date.split("-");
				    function route_completion_rate_dashboard2(from_date,to_date,month,all_region,all_route)
				   { 
				   jq.ajax({
					url: "{{ URL('route_completion_rate_dashboard2/') }}"+"/"+from_date+"/"+to_date+"/"+month+"/"+all_region+"/"+all_route,     
					type:"GET",
					success:function(respons)
					{ 
						  jq('#incomplition').text(respons + '%');
						  document.getElementById('incomplition').style.width =  respons + '%' ;
						 
					}
				   });

				   }  
 var report_date =  $('#reportrange').text();
		
		var result=report_date.split("-");
				   function monthly_comparison_trend_graph_function(month,all_region,all_warehouse,all_route)
				   { 
				   jq.ajax({
					url: "{{ URL('monthly_comparison_trend_graph_function/') }}"+"/"+month+"/"+all_region+"/"+all_warehouse+"/"+all_route,     
					type:"GET",
					success:function(respons)
					{ 
						   completion_rates(respons);
						    jq('#monthly_comparison_trend_graph_img').hide(); 
					}
				   });

				   }

 
			
	  
		  
var report_date =  $('#reportrange').text();
		
		var result=report_date.split("-");
		
		var from_date = new Date(result[0]).toLocaleDateString('fr-CA');
		var to_date=new Date(result[1]).toLocaleDateString('fr-CA');
		var year = new Date().getFullYear();
			 region_data(from_date,to_date,all_region,all_warehouse,all_route);
		     sales_data(from_date,to_date,all_region,all_warehouse,all_route);
		     outlet_data(from_date,to_date,all_region,all_warehouse,all_route);
		     customer_data(from_date,to_date,all_region,all_warehouse,all_route);
		    // sales_year_chart_route_dashboard(from_date,to_date,all_route,salesman);	
		     monthly_comparison_trend_graph_function(month+1,all_region,all_warehouse,all_route);	
		     route_completion_rate_dashboard(from_date,to_date,month,all_region,all_route);	
		     route_completion_rate_dashboard1(from_date,to_date,month,all_region,all_route);	
		     route_completion_rate_dashboard2(from_date,to_date,month+1,all_region,all_route);	
			 sales_route_year_chart_dashboard(year,all_region,all_warehouse,all_route);
			 fetch_total_route_dashboard(from_date,to_date,all_region,all_warehouse,all_route);
			 fetch_total_salesman_dashboard(from_date,to_date,all_region,all_warehouse,all_route,salesman);
		sales_salesman_year_chart_dashboard(year,all_region,all_warehouse,all_route,salesman);
		fetch_total_route_expense_dashboard(from_date,to_date,all_region,all_warehouse,all_route);
		route_expense_year_chart_dashboard(year,all_region,all_warehouse,all_route);
		fetch_route_efficency_overview(from_date,to_date,all_region,all_warehouse,all_route);
		drop_size_by_revenue_chart(from_date,to_date,month+1,all_region,all_route);
		drop_size_by_volume_chart(from_date,to_date,month+1,all_region,all_route);
		     
     	jq(".applyBtn ").click(function(){
			//alert(applyBtn);   
			      jq('#total_customer_img').show();
		          jq('#total_salesman_img').show();
		          jq('#total_route_img').show();
		          jq('#route_year_img').show();
		          jq('#total_route_performance_img').show();
				   jq('#total_route_exp_img').show();
				   jq('#route_overview_img').show();
		          jq('#route_exp_year_img').show();
				    jq('#total_route_exp_performance_img').show();
				   jq('#salesman_year_img').show();
		          jq('#total_salesman_performance_img').show();
		          jq('#total_outlet_img').show();
				  jq('#mat_group_by_region_img').show();
				  jq('#monthly_comparison_trend_graph_img').show();
			setTimeout(function(){

				   var report_date =  $('#reportrange').text();
			       var result=report_date.split("-");
				   var from_date = new Date(result[0]).toLocaleDateString('fr-CA');
                   var to_date=new Date(result[1]).toLocaleDateString('fr-CA');
				     region_data(from_date,to_date,all_region,all_warehouse,all_route);
					 sales_data(from_date,to_date,all_region,all_warehouse,all_route);
					 outlet_data(from_date,to_date,all_region,all_warehouse,all_route);
					 customer_data(from_date,to_date,all_region,all_warehouse,all_route);
					 // sales_year_chart_route_dashboard(from_date,to_date,all_route,salesman);
					  monthly_comparison_trend_graph_function(month+1,all_region,all_warehouse,all_route);
					 route_completion_rate_dashboard(from_date,to_date,month,all_region,all_route);
					 route_completion_rate_dashboard1(from_date,to_date,month,all_region,all_route);
					 route_completion_rate_dashboard2(from_date,to_date,month+1,all_region,all_route);
					 sales_route_year_chart_dashboard(year,all_region,all_warehouse,all_route);
					 fetch_total_route_dashboard(from_date,to_date,all_region,all_warehouse,all_route);
					 fetch_total_salesman_dashboard(from_date,to_date,all_region,all_warehouse,all_route,salesman);
		             sales_salesman_year_chart_dashboard(year,all_region,all_warehouse,all_route,salesman);
					 fetch_total_route_expense_dashboard(from_date,to_date,all_region,all_warehouse,all_route);
					 route_expense_year_chart_dashboard(year,all_region,all_warehouse,all_route);
					 fetch_route_efficency_overview(from_date,to_date,all_region,all_warehouse,all_route);
					 drop_size_by_revenue_chart(from_date,to_date,month+1,all_region,all_route);
					 drop_size_by_volume_chart(from_date,to_date,month+1,all_region,all_route);
					
			}, 1000);  
			
		})
		
		
		jq(".ranges ul li ").click(function(){
			     jq('#total_customer_img').show();
		         jq('#total_salesman_img').show();
		          jq('#total_route_img').show();
		          jq('#route_year_img').show();
				    jq('#total_route_performance_img').show();
					 jq('#total_route_exp_img').show();
					 jq('#route_overview_img').show();
		          jq('#route_exp_year_img').show();
				    jq('#total_route_exp_performance_img').show();
				   jq('#salesman_year_img').show();
		          jq('#total_salesman_performance_img').show(); 
		          jq('#total_outlet_img').show();
				   jq('#mat_group_by_region_img').show();
				   jq('#monthly_comparison_trend_graph_img').show();
			var label= jq(this).text();
			if(!label.localeCompare('Custom Range')==0){
			
				setTimeout(function(){
				   var report_date =  $('#reportrange').text();
			       var result=report_date.split("-");
				   var from_date = new Date(result[0]).toLocaleDateString('fr-CA');
                   var to_date=new Date(result[1]).toLocaleDateString('fr-CA');
                      region_data(from_date,to_date,all_region,all_warehouse,all_route);
					  sales_data(from_date,to_date,all_region,all_warehouse,all_route);
					  outlet_data(from_date,to_date,all_region,all_warehouse,all_route);
					  customer_data(from_date,to_date,all_region,all_warehouse,all_route);
					  //  date_wise(from_date,to_date,all_region,all_warehouse,all_route);
					 // sales_year_chart_route_dashboard(from_date,to_date,all_route,salesman);
					 monthly_comparison_trend_graph_function(month+1,all_region,all_warehouse,all_route); 
					 route_completion_rate_dashboard(from_date,to_date,month,all_region,all_route);
					 route_completion_rate_dashboard1(from_date,to_date,month,all_region,all_route);
					 route_completion_rate_dashboard2(from_date,to_date,month+1,all_region,all_route);
					 sales_route_year_chart_dashboard(year,all_region,all_warehouse,all_route);
					 fetch_total_route_dashboard(from_date,to_date,all_region,all_warehouse,all_route);
					 fetch_total_salesman_dashboard(from_date,to_date,all_region,all_warehouse,all_route,salesman);
					 sales_salesman_year_chart_dashboard(year,all_region,all_warehouse,all_route,salesman);
					fetch_total_route_expense_dashboard(from_date,to_date,all_region,all_route);
					route_expense_year_chart_dashboard(year,all_region,all_warehouse,all_route);
					fetch_route_efficency_overview(from_date,to_date,all_region,all_warehouse,all_route);
					drop_size_by_revenue_chart(from_date,to_date,month+1,all_region,all_route);
					drop_size_by_volume_chart(from_date,to_date,month+1,all_region,all_route);
				}, 1000);
			}
		}) 


		function get_subregion(region)
			{
				
               	jq.ajax({
				url: "{{ URL('get_subregion_for_dashbord/') }}"+"/"+region,     
				type:"GET",
					success:function(respons)
					{	
						 
						  jq('#sub_region_filter').html(respons);
						  $('#sub_region_filter').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
						  $('#sub_region_filter')[0].sumo.reload(); 
						  initial_filter();
					}
				});
			}

		 
	 var region_value = jq('#region_filter').val(); 
				if(region_value == 0){ 
        var element = $(this).find('option:selected'); 
        var region  = element.attr("data-value");
		get_subregion(region); 
		 
        } 
		
	 	/* var sub_region = jq('#sub_region_filter').val();
        
		if(sub_region == 0){

		var element = jq('#sub_region_filter').find('option:selected'); 
		var sub_region = element.attr("data-valuew");
		all_sub_region= sub_region; 
		}else{

			var sub_region = jq('#sub_region_filter').val();
			all_sub_region= sub_region; 
		}  
               
			}*/
		
	}); 

</script>

<script type="text/javascript" src="{{ url('../public/js/canvasjs.min.js')}}"></script> 


<script>
  
 function completion_rates(data){

	var chart = new CanvasJS.Chart("monthly_comparison", {
	animationEnabled: true,
	title:{
		text: ""
	},	
	axisY: {
		title: "",
		// indexLabel: "{z}%",
		titleFontColor: "#4F81BC",
		lineColor: "#4F81BC",
		labelFontColor: "#4F81BC",
		tickColor: "#4F81BC"
	},
	axisY2: {
		title: "",
		titleFontColor: "#C0504E",
		lineColor: "#C0504E",
		labelFontColor: "#C0504E",
		tickColor: "#C0504E"
	},	
	toolTip: {
		shared: true
	},
	legend: {
		cursor:"pointer",
		itemclick: toggleDataSeries
	},
	  data: [{
		type: "column",
		name: "Completion",
		  legendText: "Completion",
		//  toolTipContent: "{y}%",
		 showInLegend: true,  
		dataPoints: data[0]
	},   
	{
		type: "column",	
		name: "Success",
		color: "#32CD32", 
		 legendText: "Success",
		 axisYType: "secondary",
		//  toolTipContent: "{y}%",
		showInLegend: true,
		dataPoints: data[1]  
		
	},
          {
		type: "column",	
		name: "Incompletion",
		 color: "#FF0000", 
		 legendText: "Incompletion",
		 axisYType: "secondary",
		 // toolTipContent: "{y}%",
		showInLegend: true,
		dataPoints: data[2] 
	}]
});
chart.render();

function toggleDataSeries(e) {
	if (typeof(e.dataSeries.visible) === "undefined" || e.dataSeries.visible) {
		e.dataSeries.visible = false;
	}
	else {
		e.dataSeries.visible = true;
	}
	chart.render();
}
 
}   
 
function drop_size_by_revenues(data_revenue){
 
	var chart = new CanvasJS.Chart("drop_size_by_revenue_c", {
	animationEnabled: true,
	theme: "light2",
	title:{
		text: ""
	},
	data: [{        
		type: "line",
      	indexLabelFontSize: 16,
		dataPoints:  data_revenue 
		
	}]
	});
chart.render();
  
}


function drop_size_by_valume(data_valume){

var chart = new CanvasJS.Chart("drop_size_by_valume_c", {
animationEnabled: true,
theme: "light2",
title:{
	text: ""
},
data: [{        
	type: "line",
	 // indexLabelFontSize: 16,
	dataPoints: data_valume
	
}]
});
chart.render();

}
 

function yearwise_graph(data1){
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
		name: "Sales By Year",
		type: "spline",
		
		showInLegend: true,
		dataPoints: data1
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

function salesman_yearwise_graph(data2){
var chart = new CanvasJS.Chart("salesman_year_wise_sales",{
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
		name: "Sales By Year",
		type: "spline",
		
		showInLegend: true,
		dataPoints: data2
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

function route_exp_yearwise_graph(data3){
var chart = new CanvasJS.Chart("route_exp_year_wise_sales",{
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
		name: "Monthly Expense By Route",
		type: "spline",
		
		showInLegend: true,
		dataPoints: data3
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
 /* 
function top_performance2(){
	var chart = new CanvasJS.Chart("top_performance2", {
	animationEnabled: true,
	
	title:{
		text:""
	},
	axisX:{
		interval: 1
	},
	axisY2:{
		interlacedColor: "rgba(1,77,101,.2)",
		gridColor: "rgba(1,77,101,.1)",
		title: ""
	},
	data: [{
		type: "bar",
		name: "companies",
		axisYType: "secondary",
		color: "#014D65",
		dataPoints: [
			{ y: 3, label: "Sweden" },
			{ y: 7, label: "Taiwan" },
			{ y: 5, label: "Russia" },
			{ y: 9, label: "Spain" },
			{ y: 7, label: "Brazil" },
			{ y: 7, label: "India" },
			{ y: 9, label: "Italy" },
		]
	}]
});
chart.render();
}


function monthly_performance(data){

	var chart = new CanvasJS.Chart("monthly_performance", {
   animationEnabled: true,
	
	legend:{
		cursor: "pointer",
		fontSize: 16,
		itemclick: toggleDataSeries
	},
	toolTip:{
		shared: true
	},
	data: [{
		name: "Sales By Month",
		type: "spline",
		color: "rgba(54,158,173,.7)",
		 
		showInLegend: true,
		dataPoints:data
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


function monthly_performance2(){

var chart = new CanvasJS.Chart("monthly_performance2", {
axisY: {
	valueFormatString: "#0,,.",
	suffix: "mn",
	prefix: "$"
},
data: [{
	name: "Sales By Month",
	type: "spline",
	color: "rgba(54,158,173,.7)",
	yValueFormatString: "#0.## °C",
	showInLegend: true,
	dataPoints:[{"label":"Jan","y":0},{"label":"Feb","y":0},{"label":"Mar","y":0},{"label":"Apr","y":0},{"label":"May","y":117550},{"label":"Jun","y":0},{"label":"Jul","y":0},{"label":"Aug","y":0},{"label":"Sep","y":0},{"label":"Oct","y":0},{"label":"Nov","y":0},{"label":"Dec","y":0}]
}]
});
chart.render();

} */

</script>

<script type="text/javascript">
	
var jq = $.noConflict();

</script>

