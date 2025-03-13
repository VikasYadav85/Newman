@include('theme_layout/header')
@include('theme_layout/nav')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
<style>

.icon {  
  float: left;
  font-size:500%;
  position: absolute;
  top:0rem;
  /* right:11rem; */
  opacity: .16;
}


#container
{
  width: 100%;
  display: flex;
}

.grey-dark
{
  background: #6a66a1f2;
  color: #efefef;
}

.red-gradient {
  background: linear-gradient(180deg, rgba(207,82,82,1) 0%, rgba(121,9,9,1) 80%);
  color: #fff;
}
.red {
  background: #db6161;
  color: #fff;
}


.purple
{
  background: #18829b;
  color: #fff;
}

.orange {
  background: #0477b9;
  color: #fff;
}

.kpi-card
{
  overflow: hidden;
  position: relative;
  box-shadow: 1px 1px 3px rgba(0,0,0,0.75);;
  display: inline-block;
  float: left;
  padding: 1em;
  border-radius: 0.3em;
  /* font-family: sans-serif;   */
  width: 100%;
  /* min-width: 180px; */
  /* margin-left: 0.5em;
  margin-top: 0.5em; */
}

.card-value {
  display: block;
  font-size:14px;  
  font-weight: bolder;
}

.card-text {
  display:block;
  font-size: 12px;
  padding-left:15em;
}
 
</style>	
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />

<div class="app-main__outer">
   <div class="app-main__inner">
   <div class="row">   
   <div class="col-md-12 card">
		<div class="card-header-tab card-header-tab-animation card-header" style="height: 50px;">
			<div class="card-header-title font-size-lg text-capitalize font-weight-normal icon-gradient bg-love-kiss"><i class="header-icon lnr-gift icon-gradient bg-love-kiss"> Asset Dashboard  </i></div>
       </div>
		 <div class="card-body">

		 <div class="row mb-4">
		 <div id="container">

		            <div class="col-md-3">
					<div class="kpi-card orange">
					<span class="card-value text-right" style="padding-left: 8em;"> Asset Total </span>

					<span class="card-text text-right" style="padding-left: 10em;">{{$asset_total->id}}</span>
					<!-- <span class="text-left"> -->
					<i class="fa fa-puzzle-piece icon" aria-hidden="true"></i> 
				    <!-- </span> -->
					 
					</div>  
					</div>

		            <div class="col-md-3">
                    <div class="kpi-card purple">
					<span class="card-value text-right" style="padding-left: 8em;"> Asset Value </span>
					<span class="card-text text-right" style="padding-left: 10em;"> {{number_format($asset_value->purchase_cost,2)}}</span>
					<i class="fas fa-shopping-cart icon"></i>
					</div>
					</div> 

		            <div class="col-md-3">
                    <div class="kpi-card red">
					<span class="card-value text-right" style="padding-left: 4em;"> Asset Net Book Value </span>
					<span class="card-text text-right" style="padding-left: 10em;">{{number_format($asset_net_book->net_book_value,2)}}</span>
					<i class="fa fa-bar-chart icon" ></i>
					</div>
					</div>

		            <div class="col-md-3">
                    <div class="kpi-card grey-dark">
					<span class="card-value text-right" style="padding-left: 3em;"> Asset Repair Cost Value </span>
					<span class="card-text text-right" style="padding-left: 10em;">{{number_format($send_for_repaire->repair_cost,2)}}</span>
					<i class="fa fa-globe icon" aria-hidden="true"></i>
					</div>
					</div>

					</div>
               	</div>

				<div class="row">

				 <div class="col-md-6">
				  <div class="card">
					 <div class="card-body">
					  <div id="pichart" style="height:400px;"></div>
					 </div>
					</div>	
				  </div>

				<div class="col-md-6">
				  <div class="card">
					<div class="card-body">
					 <div id="pichart1" style="height:400px;"></div>
					</div>
				  </div>
				 </div>

				</div>

		</div>
	 </div>
  </div> <!--app-main__outer-->
 </div>

@include('theme_layout/footer')

<script src="https://cdn.anychart.com/js/8.0.1/anychart-core.min.js"></script>
<script src="https://cdn.anychart.com/js/8.0.1/anychart-pie.min.js"></script>

<script>
 
   var chartData = @json($chartData);
     
	anychart.onDocumentReady(function() {

		  var data = [];
 
		for (var i = 0; i < chartData.length; i++) {
			var entry = chartData[i];  
			var xArray = entry.xArray;  
			var valueArray = entry.valueArray;  
			var yArray = entry.yArray;  
			data.push({ x: xArray, value: valueArray,y:yArray});
		}
		
		// create the chart
		var chart = anychart.pie();

		// set the chart title
		chart.title("Asset By Class");
		
		// add the data
		chart.data(data);

		  // Customize data labels
	    // chart.labels().format("{%y}");
		// Customize labels
		chart.labels().format('{%y}');
        chart.tooltip().format("Asset Class: {%y} \n Purchase Cost: {%value}");
		// set legend position
		chart.legend().position("right");
		// set items layout
		chart.legend().itemsLayout("vertical");  

		// display the chart in the container
		chart.container('pichart');
		chart.draw();
 
   });

</script>

<script>

var categchartData1 = @json($categchartData1);

	anychart.onDocumentReady(function() {

				var data = [];
		
		for (var i = 0; i < categchartData1.length; i++) {
			var entry = categchartData1[i];  
			var xArray = entry.xArray;  
			var valueArray = entry.valueArray;  
			var yArray = entry.yArray;  
			data.push({ x: xArray, value: valueArray,y:yArray});
		}

		// create the chart
		var chart = anychart.pie();

		// set the chart title
		chart.title("Asset By Category");

		// add the data
		chart.data(data);

		chart.labels().format('{%y}');
		// chart.tooltip().format('{%value}');
		chart.tooltip().format("Asset Category: {%y} \n Purchase Cost: {%value}");
		// set legend position
		chart.legend().position("right");
		// set items layout
		chart.legend().itemsLayout("vertical");  

		// display the chart in the container
		chart.container('pichart1');
		chart.draw();

});

</script>