@include('theme_layout/header')
@include('theme_layout/nav')
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />

<div class="app-main__outer">
   <div class="app-main__inner">
   <div class="row">   
   <div class="col-md-12 card">
		<div class="card-header-tab card-header-tab-animation card-header">
			<div class="card-header-title font-size-lg text-capitalize font-weight-normal"><i class="header-icon lnr-gift icon-gradient bg-love-kiss"> Dashboard </i></div>

			<div id="reportrange" class="mb-3" style="margin: 24px 0px 0px 111px;">
		   <i class="fa fa-calendar"></i>&nbsp;
		    <span id="date_picker">March 29, 2022 - April 27, 2022</span> <i class="fa fa-caret-down"></i>
	      </div>
			<ul class="nav">
				<li class="nav-item"><a data-toggle="tab" href="#tab11" class="nav-link show active">Sales</a></li>
				<li class="nav-item"><a data-toggle="tab" href="#tab22" class="nav-link show">Customer</a></li>
				<li class="nav-item"><a data-toggle="tab" href="#tab33" class="nav-link show ">Inventory</a></li>
				<li class="nav-item"><a data-toggle="tab" href="#tab44" class="nav-link show">Product</a></li>
			</ul>
		</div><br><br>
		<div class="row">
                                <div class="col-sm-12 col-md-3">
                                    <div class="card-shadow-primary mb-3 widget-chart widget-chart2 text-left card">
                                        <div class="widget-chat-wrapper-outer">
                                            <div class="widget-chart-content"><h6 class="widget-subheading">Today Collection</h6>
                                                <div class="widget-chart-flex">
                                                    <div class="widget-numbers mb-0 w-100">
                                                        <div class="widget-chart-flex">
                                                            <div class="fsize-2">
                                                                <small class="opacity-5">$</small>
                                                                {{number_format($today_collection[0]->today_collection,2)}}
                                                            </div>
                                                            <div class="ml-auto">
                                                                <div class="widget-title ml-auto font-size-lg font-weight-normal text-muted">
                                                                    <span class="text-success pl-2">+14%</span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-12 col-md-3">
                                    <div class="card-shadow-primary mb-3 widget-chart widget-chart2 text-left card">
                                        <div class="widget-chat-wrapper-outer">
                                            <div class="widget-chart-content">
                                                <h6 class="widget-subheading">Total Collection</h6>
                                                <div class="widget-chart-flex">
                                                    <div class="widget-numbers mb-0 w-100">
                                                        <div class="widget-chart-flex">
                                                            <div class="fsize-2 text-danger">
                                                                <small class="opacity-5 text-muted">$</small>
                                                                4,764
                                                            </div>
                                                            <div class="ml-auto">
                                                                <div class="widget-title ml-auto font-size-lg font-weight-normal text-muted">
                                                                    <span class="text-danger pl-2">
                                                                        <span class="pr-1">
                                                                            <i class="fa fa-angle-up"></i>
                                                                        </span>
                                                                        8%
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
                                <div class="col-sm-12 col-md-3">
                                    <div class="card-shadow-primary mb-3 widget-chart widget-chart2 text-left card">
                                        <div class="widget-chat-wrapper-outer">
                                            <div class="widget-chart-content">
                                                <h6 class="widget-subheading">Today Sale</h6>
                                                <div class="widget-chart-flex">
                                                    <div class="widget-numbers mb-0 w-100">
                                                        <div class="widget-chart-flex">
                                                            <div class="fsize-2">
                                                                <span class="text-success pr-2">
                                                                    <i class="fa fa-angle-down"></i>
                                                                </span>
                                                                <small class="opacity-5">$</small>
                                                                {{number_format($today_sales[0]->today_sales,2)}}
                                                            </div>
                                                            <div class="ml-auto">
                                                                <div class="widget-title ml-auto font-size-lg font-weight-normal text-muted">
                                                                    <span class="text-success pl-2">
                                                                        <span class="pr-1">
                                                                            <i class="fa fa-angle-down"></i>
                                                                        </span>
                                                                        15%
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
                                <div class="col-sm-12 col-md-3">
                                    <div class="card-shadow-primary mb-3 widget-chart widget-chart2 text-left card">
                                        <div class="widget-chat-wrapper-outer">
                                            <div class="widget-chart-content">
                                                <h6 class="widget-subheading">Total Sale</h6>
                                                <div class="widget-chart-flex">
                                                    <div class="widget-numbers mb-0 w-100">
                                                        <div class="widget-chart-flex">
                                                            <div class="fsize-2">
                                                                <small class="opacity-5">$</small>
                                                                31,564
                                                            </div>
                                                            <div class="ml-auto">
                                                                <div class="widget-title ml-auto font-size-lg font-weight-normal text-muted">
                                                                    <span class="text-warning pl-2">+76%</span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

		<div class="card-body">
			<div class="tab-content">
				<!-- Start Sales Dashboard -->
				<div class="tab-pane show active" id="tab11" role="tabpanel">
				<div class="row">	
					<div class="col-md-6">
					<div class="main-card  card">
						<div class="card-body" style="height: 440px; width:440px;">
						 <h6 class="widget-subheading">Sales By Year </h6>
							<!-- <h5 class="card-title">Total Customer Category</h5>-->
							<div id="year_wise_sales" style="height: 300px; width: 100%;"></div>
						</div>
						</div> 
					</div>

					<div class="col-md-6">
					<div class="main-card  card">
						<div class="card-body" style="height: 440px; width:440px;">
						<h6 class="widget-subheading">Sales By Month </h6>
							<!-- <h5 class="card-title">Total Customer Category</h5>-->
							<div id="month_wise_sales" style="height: 300px; width: 100%;">
						    
						    </div>
						</div>
						</div> 
					</div>
					</div>
                   <br> <br> <br>
					<div class="row">	
						<div class="col-md-6">
						<div class="main-card  card">
							<div class="card-body" style="height: 440px; width:440px;">
							<h6 class="widget-subheading">Brand Performance </h6>
								<!-- <h5 class="card-title">Total Customer Category</h5>-->
								<div id="year_wise_sales" style="height: 300px; width: 100%;">
								<table id="myTable" class=" table order-list table table-bordered ">
									<thead>
									<tr>
									    <th> Brand</th>
										<th> Total Sales</th>
										<th> Total Collection</th>
										<th> Total Return</th>
										<th> Total Exchange</th>
									</tr>
									</thead>				
								     <tbody>
									   <tr> 
									       <td>Brand A</td> 
											<td>5000</td>
											<td>5000</td>
											<td>5000</td>
											<td>5000</td>
                                       </tr>

									   <tr> <td>Brand B</td> 
											<td>5000</td>
											<td>5000</td>
											<td>5000</td>
											<td>5000</td>
                                      </tr>

									  <tr>  <td>Brand C</td> 
											<td>5000</td>
											<td>5000</td>
											<td>5000</td>
											<td>5000</td>
                                      </tr>
                                     </tbody>
                                  </table>
							   </div>
							</div>
							</div> 
						</div>

						<div class="col-md-6">
						<div class="main-card  card">
							<div class="card-body" style="height: 440px; width:440px;">
							<h6 class="widget-subheading">Material Group Performance</h6>
								<!-- <h5 class="card-title">Total Customer Category</h5>-->
								<table id="myTable" class=" table order-list table table-bordered ">
									<thead>
									<tr>
									    <th> Material Group</th>
										<th> Total Sales</th>
										<th> Total Collection</th>
										<th> Total Return</th>
										<th> Total Exchange</th>
									</tr>
									</thead>				
								     <tbody>
									   <tr> 
									       <td> Hair Care</td> 
											<td>5000</td>
											<td>5000</td>
											<td>5000</td>
											<td>5000</td>
                                       </tr>

									   <tr> <td>Baby Care</td> 
											<td>5000</td>
											<td>5000</td>
											<td>5000</td>
											<td>5000</td>
                                      </tr>

									  <tr>  <td>Face Care</td> 
											<td>5000</td>
											<td>5000</td>
											<td>5000</td>
											<td>5000</td>
                                      </tr>

									 
                                     </tbody>
                                  </table>
						
							</div>
							</div> 
						</div>
						</div>
						<br> <br> <br>

						 <div class="row">	
							<div class="col-md-6">
							<div class="main-card  card">
								<div class="card-body" style="height: 440px; width:440px;">
								<h6 class="widget-subheading">Sales By Distributors</h6>
									<!-- <h5 class="card-title">Total Customer Category</h5>-->
									<table id="myTable" class=" table order-list table table-bordered ">
										<thead>
										<tr>
											<th>Distributors</th>
											<th> Total Sales</th>
											<th> Total Collection</th>
											<th> Total Return</th>
											<th> Total Exchange</th>
										</tr>
										</thead>				
										<tbody>
										<tr> 
											<td> Robert & Sons Limited</td> 
												<td>5000</td>
												<td>5000</td>
												<td>5000</td>
												<td>5000</td>
										</tr>

										<tr> <td>Happy Distributors</td> 
												<td>5000</td>
												<td>5000</td>
												<td>5000</td>
												<td>5000</td>
										</tr>


										
										</tbody>
                                  </table>
								   
								</div>
								</div> 
							</div>
                         </div>
                   </div>
				<!-- End Sales Dashboard -->
				<div class="tab-pane show" id="tab22" role="tabpanel"><p>Like Aldus PageMaker including versions of Lorem. It has survived not only five centuries, but also the leap into electronic typesetting, remaining
					essentially unchanged. </p></div>
				<div class="tab-pane show " id="tab33" role="tabpanel"><p>Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a
					type specimen book. It has
					survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. </p></div>

				<div class="tab-pane show" id="tab44" role="tabpanel"><p>Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a
					type specimen book. It has
					survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. </p></div>
			</div>

			
		</div>
		
	</div>
  </div> <!--app-main__outer-->
 </div>
@include('theme_layout/footer')
</html>
<script type="text/javascript" src="https://cdn.jsdelivr.net/jquery/latest/jquery.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script> 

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

		var report_date =  $('#reportrange').text();
		var result=report_date.split("-");
		var from_date = new Date(result[0]).toLocaleDateString('fr-CA');
		var to_date=new Date(result[1]).toLocaleDateString('fr-CA');
        
			total_collection(from_date,to_date);
			total_invoice(from_date,to_date);
			total_brand_performance(from_date,to_date);
			total_material_group(from_date,to_date);
             
     	jq(".applyBtn ").click(function(){
			setTimeout(function(){
				   var report_date =  $('#reportrange').text();
			       var result=report_date.split("-");
				   var from_date = new Date(result[0]).toLocaleDateString('fr-CA');
                   var to_date=new Date(result[1]).toLocaleDateString('fr-CA');

					total_collection(from_date,to_date);
					total_invoice(from_date,to_date);
					total_brand_performance(from_date,to_date);
					total_material_group(from_date,to_date);
			}, 1000);
			
		})

		 jq(".ranges ul li ").click(function(){

			var label= jq(this).text();
			if(!label.localeCompare('Custom Range')==0){
				setTimeout(function(){
				   var report_date =  $('#reportrange').text();
			       var result=report_date.split("-");
				   var from_date = new Date(result[0]).toLocaleDateString('fr-CA');
                   var to_date=new Date(result[1]).toLocaleDateString('fr-CA');

	                total_collection(from_date,to_date);
					total_invoice(from_date,to_date);
					total_brand_performance(from_date,to_date);
					total_material_group(from_date,to_date);
		
				}, 1000);
			}
		}) 
	});

</script>
<script type="text/javascript" src="{{ url('../public/js/canvasjs.min.js')}}"></script> 
<script>
window.onload = function () {
 
var chart = new CanvasJS.Chart("year_wise_sales", {
	animationEnabled: true,  
	
	axisY: {
		valueFormatString: "#0,,.",
		suffix: "mn",
		prefix: "$"
	},
	data: [{
		type: "splineArea",
		color: "rgba(54,158,173,.7)",
		markerSize: 5,
		xValueFormatString: "YYYY",
		yValueFormatString: "$#,##0.##",
		dataPoints: [
			{ x: new Date(2000, 0), y: 3289000 },
			{ x: new Date(2001, 0), y: 3830000 },
			{ x: new Date(2002, 0), y: 2009000 },
			{ x: new Date(2003, 0), y: 2840000 },
			{ x: new Date(2004, 0), y: 2396000 },
			{ x: new Date(2005, 0), y: 1613000 },
			{ x: new Date(2006, 0), y: 2821000 },
			{ x: new Date(2007, 0), y: 2000000 },
			{ x: new Date(2008, 0), y: 1397000 },
			{ x: new Date(2009, 0), y: 2506000 },
			{ x: new Date(2010, 0), y: 2798000 },
			{ x: new Date(2011, 0), y: 3386000 },
			{ x: new Date(2012, 0), y: 6704000},
			{ x: new Date(2013, 0), y: 6026000 },
			{ x: new Date(2014, 0), y: 2394000 },
			{ x: new Date(2015, 0), y: 1872000 },
			{ x: new Date(2016, 0), y: 2140000 }
		]
	}]
	});
chart.render();

var chart = new CanvasJS.Chart("month_wise_sales", {
	animationEnabled: true,
	theme: "light2", // "light1", "light2", "dark1", "dark2"
	btitles: [{
		text: "In USD",
		fontSize: 16
	}],
	axisY: {
		prefix: "$",
		scaleBreaks: {
			customBreaks: [{
				startValue: 10000,
				endValue: 35000
			}]
		}
	},
	data: [{
		type: "column",
		yValueFormatString: "$#,##0.00",
		dataPoints: [
			{ label: "January", y: 57466.787 },
			{ label: "February", y: 49927.82 },
			{ label: "March", y: 39899.388 },
			{ label: "April", y: 37622.207 },
			{ label: "May", y: 8649.948 },
			{ label: "June", y: 8123.181 },
			{ label: "July", y: 3570.295 },
			{ label: "August", y: 1709.387 }	
		]
	}]
});
chart.render();


 
}    

function openNav() {
	 //alert("helo");
  document.getElementById("panel").style.width = "250px";
}

function closeNav() {
  document.getElementById("#panel").style.width = "0";
}   
</script>

<script type="text/javascript">
var jq = $.noConflict();

//fetch material ascending
function fetchdata()
{ 
//alert("heloo");
	jq('#mat_name').hide();
	jq('#material_fetch').show();
	  jq.ajax({
      url: "{{ URL('fetch_data_material/') }}" ,     
      type:"GET",
      success:function(respons)
      {
	    if(respons)
		{
			jq('#material_fetch').html(respons);
		}
     }
  });
}

//fetch material descending
function fetchdata_desc()
{   
	jq('#material_fetch').hide();
	jq('#mat_heading').show();
	jq('#mat_name').show();
}

//fetch salesman ascending
function fetchdata1()
{ 

	jq('#salesman_name').hide();
	jq('#salesman_fetch').show();
	  jq.ajax({
      url: "{{ URL('fetch_data_salesman/') }}" ,     
      type:"GET",
      success:function(respons)
      {
	    if(respons)
		{
			jq('#salesman_fetch').html(respons);
		}
     }
  });
}

//fetch salesman descending
function fetchdata_1()
{   
	jq('#salesman_fetch').hide();
	jq('#sale_heading').show();
	jq('#salesman_name').show();
}

//fetch route ascending
function fetchdata2()
{ 
	jq('#rout_name').hide();
	jq('#route_fetch').show();
	  jq.ajax({
      url: "{{ URL('fetch_data_route/') }}" ,     
      type:"GET",
      success:function(respons)
      {
	    if(respons)
		{
			jq('#route_fetch').html(respons);
		}
     }
  });
}

//fetch route descending
function fetchdata_2()
{   
	jq('#route_fetch').hide();
	jq('#rout_heading').show();
	jq('#rout_name').show();
}

//fetch customer ascending
function fetchdata3()
{ 
	jq('#customer_name').hide();
	jq('#customer_fetch').show();
	  jq.ajax({
      url: "{{ URL('fetch_data_customer/') }}" ,     
      type:"GET",
      success:function(respons)
      {
	    if(respons)
		{
			jq('#customer_fetch').html(respons);
		}
     }
  });
}
//fetch customer descending
function fetchdata4()
{   
	jq('#customer_fetch').hide();
	jq('#cust_heading').show();
	jq('#customer_name').show();
}
</script>