@include('theme_layout/header')
@include('theme_layout/nav')
<style>
	#reportrange
	{
		width:270px !important;

	}
	/* new bsdk */
.mobile_4
{
	width: 409px  !important;

}
.mobile_3
{
	width: 409px  !important;

}
.mobile_2{
	width: 409px  !important;
}
.mobile_show 
{ 
	width: 409px  !important;
}
/* #target_graph
{
	width: 445px !important;
} */
/* .canvasjs-chart-canvas
{
	width: 419px !important; 
	height: 327px !important;
	margin-left: -10px; 
}
  */
 
/* new bsdk */
	table {
	display: block;
	/* height: 300px; */
    overflow: auto;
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
.canvasjs-chart-toolbar{
	display: none !important;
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
	  <div class="card-header" style="height: 50px;">
	   <div class="card-header-title font-size-lg text-capitalize font-weight-normal icon-gradient bg-love-kiss"><i class="header-icon lnr-gift icon-gradient bg-love-kiss"> Sales Dashboard  </i>
	   </div>

	    <div class="row" style="margin: 0px 0px 0 800px;font-size: 14px; font-weight: bold;">
		   <div class="col-md-2">
		    <div id="reportrange" class="mb-2" style="margin: 31px 0px 0 0px;font-size: 14px; font-weight: bold;">
			 <i class="fa fa-calendar"></i>
			  <span id="date_picker">March 29,2022-April 27,2022</span> <i class="fa fa-caret-down"></i>
			</div> 
      	   </div> 
		  </div>
         </div>  
	
		<div class="card-body">
	     <div class="row">
			@if(count($region)>1)	
			<div class="col-md-2">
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
		 
		 @if(count($distibutor)>1)	
		  <div class="col-md-2">
		   <div class="position-relative form-group">
			<label class="font-weight-bold mb-2 fontsize"  for="customer_name" class=""> Distributor</label>
			 <select class="mb-2 form-control" name="customer_category" id="distributor_filter" >
			  <option value=""></option>
			  <option selected value="0" data-valued="{{$distId}}">Select All</option>
			   @foreach($distibutor as $dist)
				   <option value="{{$dist->id}}">{{$dist->customer_name}}</option>
				@endforeach
			  </select>	</div>
		    </div> 
		  @else  
			 <input  maxlength="120" name="distributor" id="distributor_filter1"  type="hidden" class="form-control" value="{{$distibutor[0]->id}}" autocomplete="off" required>

		 @endif 

		  <div class="col-md-2">
			<div class="position-relative form-group">
			 <label class="font-weight-bold mb-2 fontsize"  for="customer_name" class=""> Warehouse</label>
			  <select class="mb-2 form-control" name="customer_category" id="warehouse_filter" >
			   <option value=""></option>
			 </select>	</div>
		    </div> 
	 

		 <div class="col-md-2">
		  <div class="position-relative form-group">
		   <label class="font-weight-bold mb-2 fontsize"  for="customer_name" class="">Brand</label>
			<select class="mb-2 form-control" name="customer_category" id="brand_filter" >
			     <option value=""></option>
			     <option selected value="0" data-valueb="{{$brandId}}">Select All</option>
			    @foreach($brand as $brandi)
				 <option value="{{$brandi->id}}">{{$brandi->brand_name}}</option>
				@endforeach
			</select>
		  </div>
		 </div>

		 <div class="col-md-2">
		  <div class="position-relative form-group">
		   <label class="font-weight-bold mb-2 fontsize"  for="customer_name" class="">Material Group</label>
			<select class="mb-2 form-control" name="customer_category" id="mat_group_filter" >
			      <option value=""></option>
			      <option selected value="0" data-valuem="{{$mat_groupId}}">Select All</option>
			   @foreach($material_group as $mat_group)
				   <option value="{{$mat_group->id}}">{{$mat_group->category_name}}</option>
				@endforeach
			</select>
		  </div>
		 </div>

		 <div class="col-md-2">
		  <div class="position-relative form-group">
		   <label class="font-weight-bold mb-2 fontsize"  for="customer_name" class="">Material</label>
			<select class="mb-2 form-control" name="material_filter" id="mat_list_filter" >
			      <option value=""></option> 
			      <option selected value="0" data-valuemt="{{$mat_listId}}">Select All</option>
			   @foreach($material_list as $mat_list)
				   <option value="{{$mat_list->id}}">{{$mat_list->material_name}}</option>
				@endforeach
			</select>
		  </div>
		 </div>
       </div>

	  
		
	<div class="tab-content">
	 <!-- Start Sales Dashboard -->
	 <div class="tab-pane show active" id="tab11" role="tabpanel">
	  <div class="row">

	   <div class="col-sm-7 col-md-2"> 
	    <div class="card-shadow-primary mb-3 widget-chart widget-chart2 bg-vicious-stance text-white text-left">
		  <div class="widget-chat-wrapper-outer">
		   <div class="widget-chart-content fontsize"><h6 class="widget-subheading">Today Sales</h6>
			 <div class="widget-chart-flex">
			  <div class="widget-numbers mb-0 w-100">
			   <div class="widget-chart-flex">
				<div class="fsize-1">
				 <small>{{$currency->currency_notation}}</small>
				  <img id="today_sales_img" style="display:none; width: 32px; height: 31px;" src="{{asset('/public/images/logos/load.png.gif')}}"   alt="Elite SoftLab" width="120" height="50">
				 <small class="text-white" id="today_sales"> {{number_format($today_sales->today_sales,2)}}</small>
				</div>
				<div class="ml-auto">
				  <div class="widget-title ml-auto font-size-lg font-weight-normal text-muted">
					<span class="text-success pl-2 fontsize">+14%</span>
				   </div>
				 </div> 
				</div>
			  </div>
		    </div>
	      </div>
		</div>
	  </div>
    </div>

	<div class="col-sm-7 col-md-2"> 
	 <div class="card-shadow-primary mb-3 widget-chart widget-chart2 text-left bg-night-sky text-white">
	  <div class="widget-chat-wrapper-outer">
	   <div class="widget-chart-content">
		<h6 class="widget-subheading ">Total Sales</h6>
		 <div class="widget-chart-flex">
		  <div class="widget-numbers mb-0 w-100">
			<div class="widget-chart-flex">

			 <div class="fsize-1">
			   <small>{{$currency->currency_notation}}</small>
                <img id="total_sales_img" style="width: 32px; height: 31px;" src="{{asset('/public/images/logos/load.png.gif')}}"   alt="Elite SoftLab" width="120" height="50">
				<small class="text-white" id="total_sales_month"> </small>
			 </div>

			<div class="ml-auto">
			  <div class="widget-title ml-auto font-size-lg font-weight-normal text-muted">
				<span class="text-danger pl-2">
				 <span class="pr-1">
				  <i class="fa fa-angle-up"></i>
				 </span>8% </span>
			   </div>
			</div>

		</div>
	  </div>
	 </div>
	</div>
   </div>
  </div>
</div>

			<div class="col-sm-7 col-md-2"> 
			  <div class="card-shadow-primary mb-3 widget-chart widget-chart2 text-left card bg-focus text-white">
				<div class="widget-chat-wrapper-outer">
				 <div class="widget-chart-content">
				  <h6 class="widget-subheading ">Today Collection </h6>
				   <div class="widget-chart-flex">
					<div class="widget-numbers mb-0 w-100">
					 <div class="widget-chart-flex">

					  <div class="fsize-1">
					   <small >{{$currency->currency_notation}}</small>
						 <img id="today_collection_img" style="display:none; width: 32px; height: 31px;" src="{{asset('/public/images/logos/load.png.gif')}}"   alt="Elite SoftLab" width="120" height="50">
					  <small id="total_collection"> {{number_format($today_collection->today_collection,2)}}</small>
					 </div>

					<div class="ml-auto">
					 <div class="widget-title ml-auto font-size-lg font-weight-normal text-muted">
					  <span class="text-success pl-2">
					   <span class="pr-1">
					    <i class="fa fa-angle-down"></i>
						 </span> 15% </span>
					 </div>
					</div>
				   </div>
			      </div>
		         </div>
	           </div>
			  </div>
			 </div>
		  </div>

		  <div class="col-sm-7 col-md-2"> 
			<div class="card-shadow-primary mb-3 widget-chart widget-chart2 text-left card bg-asteroid text-white">
			 <div class="widget-chat-wrapper-outer">
			  <div class="widget-chart-content">
			   <h6 class="widget-subheading " >Total Collection</h6>
				<div class="widget-chart-flex">
				 <div class="widget-numbers mb-0 w-100">
				  <div class="widget-chart-flex">
					<div class="fsize-1">
					 <small>{{$currency->currency_notation}}</small>
					  <img id="total_collection_img" style="width: 32px; height: 31px;" src="{{asset('/public/images/logos/load.png.gif')}}"   alt="Elite SoftLab" width="120" height="50">
                     <small class="" id="total_collection_month"> </small>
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
 
	  <div class="col-sm-7 col-md-2"> 
	    <div class="card-shadow-primary mb-3 widget-chart widget-chart2 bg-vicious-stance text-white text-left">
		  <div class="widget-chat-wrapper-outer">
		   <div class="widget-chart-content fontsize"><h6 class="widget-subheading">Today Return</h6>
			 <div class="widget-chart-flex">
			  <div class="widget-numbers mb-0 w-100">
			   <div class="widget-chart-flex">
				<div class="fsize-1">
				 <small>{{$currency->currency_notation}}</small>
				  <img id="today_return_img" style="display:none; width: 32px; height: 31px;" src="{{asset('/public/images/logos/load.png.gif')}}"   alt="Elite SoftLab" width="120" height="50">
				 <small class="text-white" id="today_return"> {{number_format($today_return->today_return,2)}}</small>
				</div>
				<div class="ml-auto">
				  <div class="widget-title ml-auto font-size-lg font-weight-normal text-muted">
					<span class="text-success pl-2 fontsize">+14%</span>
				   </div>
				 </div> 
				</div>
			  </div>
		    </div>
	      </div>
		</div>
	  </div>
    </div>

	<div class="col-sm-7 col-md-2"> 
	 <div class="card-shadow-primary mb-3 widget-chart widget-chart2 text-left bg-night-sky text-white">
	  <div class="widget-chat-wrapper-outer">
	   <div class="widget-chart-content">
		<h6 class="widget-subheading ">Total Return</h6>
		 <div class="widget-chart-flex">
		  <div class="widget-numbers mb-0 w-100">
			<div class="widget-chart-flex">
			 <div class="fsize-1">
			   <small>{{$currency->currency_notation}}</small>
                <img id="total_return_img" style="width: 32px; height: 31px;" src="{{asset('/public/images/logos/load.png.gif')}}"   alt="Elite SoftLab" width="120" height="50">
				<small class="text-white" id="total_return_month"> </small>
			 </div>
			<div class="ml-auto">
			  <div class="widget-title ml-auto font-size-lg font-weight-normal text-muted">
				<span class="text-danger pl-2">
				 <span class="pr-1">
				  <i class="fa fa-angle-up"></i>
				 </span>8% </span>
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

		<div class="row">	

		 <div class="col-md-5">
		  <div class="main-card  card">
			<div class="card-body" style="height: 400px;width: 100%;" >
 
			  <div class="row">
             
				<div class="col-md-6">
				 <h5 class="card-title " style="width: 100%">Sales By Year Trends</h5>
				</div>

				 <div class="col-md-6">
				  <div class="dropdown float-right">
				   <button id="year_button" type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 dropdown-toggle btn  btn-sm btn-primary">Select Year
					</button>    
				    <div id="year_toggle" style="height: 146px;  position: absolute; will-change: transform; top: 0px; left: 0px; transform: translate3d(0px, -75px, 0px);" tabindex="-1" role="menu" aria-hidden="true" class="dropdown-menu-lg dropdown-menu" x-placement="top-start">
					<input type="text" style="width: 304px; margin: 20px;" class="yearpicker form-control" value="" />
					<a href="javascript:;" style="margin: -14px 0px 0px 108px;" id="year_filter" class="btn btn-primary"> Submit</a>
				  </div>
				 </div>
				</div>
			 
			   </div>
			  
			    <div id="year_wise_sales" style="height: 300px;width: 100%;">
			     <img id="sales_by_year_img" style="margin: 123px 0px 0 140px; height: 49px; width: 53px;" src="{{asset('/public/images/logos/load.png.gif')}}"   alt="Elite SoftLab" width="120" height="50">
			    </div>

		       </div>
		     </div> 
	        </div>


		<div class="col-md-4">
		 <div class="main-card  card">
		  <div class="card-body" style="height: 400px;width: 100%;">
		   <div class="row">	
			<div class="col-md-6">
			 <h5 class="card-title " style="width: 100%"><!-- Sales By Month --> Sales By Monthly Trends</h5>
			</div>
			<div class="col-md-6">
			 <div class="dropdown float-right">
			  <button id="month_button"  type="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown" class="mb-2 dropdown-toggle btn btn-sm btn-primary">Select Month </button>
			   <div id="month_toggle" style=" height: 146px;  position: absolute; will-change: transform; top: 0px; left: 0px; transform: translate3d(0px, -75px, 0px);" tabindex="-1" role="menu" aria-hidden="true" class="dropdown-menu-lg dropdown-menu" x-placement="top-start">
				<input type="month" style="width: 304px; margin: 20px; " class="month_picker form-control" value="" />
				 <a href="javascript:;" style="margin: -14px 0px 0px 108px;" id="month_filter" class="btn btn-primary "> Submit</a>
			   </div>
			  </div>
			 </div>
			</div>
			<!-- <h5 class="card-title">Total Customer Category</h5>-->
			  <div id="month_wise_sales" style="height: 300px;width: 100%;">
			   <img id="sales_by_month_img" style="margin: 123px 0px 0 140px; height: 49px; width: 53px;" src="{{asset('/public/images/logos/load.png.gif')}}"   alt="Elite SoftLab" width="120" height="50">
			  </div>
		     </div>
		    </div> 
	       </div> 

		<div class="col-md-3"> 
		 <div class="main-card  card" >
		  <div class="card-body" style="height: 398px;">
		   <div class="row"> 
			<input type="hidden" id="finaltotalGrossYear" value="{{$finaltotalGrossYear}}">
			<input type="hidden" id="finaltotalGrossMonth" value="{{$finaltotalGrossMonth}}">
			<div class="col-md-8">
			  <label class="card-title" style=" margin-left: 18%; margin-right: 6%;">DTM</label>
			   <label class="switch" >
				<input type="checkbox" checked value="1" id="checkboxx">
				<span class="slider round"></span>
			  </label>
			  <label class="card-title">MTY</label>
			</div> 
		   </div>    
		   <br>
 
			<div class="col-md-3 text-center"> <!-- Add the 'text-center' class -->
			<h5 class="card-title" style="width: 580%">Sales :<b>{{ number_format($totalGrossYear, 2) }}</b></h5>
			<h5 class="card-title" style="width: 540%">Target :<b>{{ number_format($totalTargetYear, 2) }}</b></h5>
			</div>

  

		 
	     	<!-- <h5 class="card-title">Total Customer Category</h5>-->
		  <div id="target_graph" style="height: 65%; width: 90%;">
			<!-- <img id="sales_by_target_img" style="display:none; margin: 123px 0px 0 140px; height: 49px; width: 53px;" src="{{asset('/public/images/logos/load.png.gif')}}"   alt="Elite SoftLab" width="120" height="50"> -->
		  </div>  
		  <div class="col-md-3">  
		  <h5 class="card-title " style="width: 740%">Sales Revenue VS Target </h5>	
			</div>  
		 </div>
	   </div> 
	  </div>
     </div>


	    <div class="page-title-heading text-white">
		  <h4 style="background:#5bb6e6; padding: 8px 3px 8px 10px;" > Region Performance </h4>
         </div>

	    <div class="row"> 
         <div class="col-md-4">
		   <div class="main-card  card">
			<div class="card-body" style="height: 400px;width: 100%;" >
			 <h5 class="card-title">Region Performance</h5>
			  <table  class=" table order-list table table-bordered " style="height: 335px;width: 100%;font-size: 12px;">
				<thead>
				 <tr>
					<th class="fontsize"> Region</th>
					<th class="fontsize"> Total Sales</th>
					<th class="fontsize"> Total Collection</th>
					<th class="fontsize"> Total Return</th>
					<!-- <th class="fontsize"> Total Exchange</th> -->
				 </tr>
				</thead>				
				  <tbody id="region_data">
					
					<img id="total_rg_performance_img" style="display:none; margin: 123px 0px 0 10px; width: 32px; height: 31px;" src="{{asset('/public/images/logos/load.png.gif')}}"   alt="Elite SoftLab" width="120" height="50">
					
				  </tbody>
				</table>
	          </div>
		    </div> 
	       </div>

		<div class="col-md-4">
		 <div class="main-card  card">
		  <div class="card-body" style="height: 400px;width: 100%;">
		   <h5 class="card-title" id="region_sales_pi_text">Sales By Region Contribution</h5>
			 <!--<h5 class="card-title">Total Customer Category</h5>-->
			 <div id="region_wise_sales" style="height: 300px;width: 100%;">
			   <img id="sales_by_region_img" style="margin: 123px 0px 0 140px; height: 49px; width: 53px;" src="{{asset('/public/images/logos/load.png.gif')}}"   alt="Elite SoftLab" width="120" height="50">
			 </div>
			</div>
		   </div> 
		  </div>

		<div class="col-md-4">
		 <div class="main-card  card">
		  <div class="card-body" style="height: 400px;width: 100%;">
			<h5 class="card-title" id="region_sales_month_text">Region Monthly Sales Trend</h5>
			<!-- <h5 class="card-title">Total Customer Category</h5>-->
			 <div id="region_wise_month_sales" style="height: 300px;width: 100%;">
			  <img id="sales_by_region_month_img" style="display:none; margin: 123px 0px 0 140px; height: 49px; width: 53px;" src="{{asset('/public/images/logos/load.png.gif')}}"   alt="Elite SoftLab" width="120" height="50">
			 </div>
		    </div>
		   </div> 
		  </div>
	     </div>

		<div class="page-title-heading text-white">
		 <h4 style="background:#5bb6e6; padding: 8px 3px 8px 10px;"> Brand Performance </h4>
		</div>

		<div class="row">
		 <div class="col-md-4">
		  <div class="main-card  card">
			<div class="card-body" style="height: 400px;width: 100%;">
			  <h5 class="card-title">Brand Performance</h5>
				<!-- <h5 class="card-title">Total Customer Category</h5>-->
				 <div id="year_wise_sales" >
				  <table  class=" table order-list table table-bordered " style="height: 335px;width: 100%;font-size: 12px;">
					<thead>
					  <tr>
						<th class="fontsize" style="width: 95px;"> Brand</th>
						<th style="width: 98px;" class="fontsize"> Total Sales</th>
						<th style="width: 129px;" class="fontsize"> Total Collection</th>
						<th style="width: 104px;" class="fontsize"> Total Return</th>
						<!-- <th class="fontsize"> Total Exchange</th> -->
					  </tr>
					</thead>				
                      <tbody id="brand_get_data">
					
						<img id="total_brand_performance_img" style="margin: 123px 0px 0 10px; width: 32px; height: 31px;;" src="{{asset('/public/images/logos/load.png.gif')}}"   alt="Elite SoftLab" width="120" height="50">

					  </tbody>
				   </table>
				  </div>
				 </div>
				</div> 
			   </div>
						
			<div class="col-md-4">
			  <div class="main-card  card">
				<div class="card-body" style="height: 400px;width: 100%;">
				  <h5 class="card-title" id="brand_text">Sales By Brand  Contribution</h5>
				   <!-- <h5 class="card-title">Total Customer Category</h5>-->
					<div id="brand_wise_sales" style="height: 300px;width: 100%;">
					  <img id="sales_by_brand_img" style="margin: 123px 0px 0 140px;; height: 49px; width: 53px;" src="{{asset('/public/images/logos/load.png.gif')}}"   alt="Elite SoftLab" width="120" height="50">
					</div>
				   </div>
				  </div> 
				</div>

			<div class="col-md-4">
			 <div class="main-card  card">
			  <div class="card-body" style="height: 400px;width: 100%;">
				<h5 class="card-title" id="brand_month_text">Brand Monthly Sales Trend</h5>
			     <!-- <h5 class="card-title">Total Customer Category</h5>-->
				  <div id="brand_wise_month_sales" style="height: 300px;width: 100%;">
				   <img id="sales_by_brand_month_img" style="display:none; margin: 123px 0px 0 140px; height: 49px; width: 53px;" src="{{asset('/public/images/logos/load.png.gif')}}"   alt="Elite SoftLab" width="120" height="50">
				</div>
			   </div>
			  </div> 
			</div>
          </div>

		 <div class="page-title-heading text-white">
		  <h4 style="background:#5bb6e6; padding: 8px 3px 8px 10px;" >Material Group Performance </h4>
		 </div>

	  <div class="row">
		<div class="col-md-4">
		  <div class="main-card  card">
			<div class="card-body" style="height: 400px;width: 100%;">
			 <h5 class="card-title"> Material Group</h5>
			  <!-- <h5 class="card-title">Total Customer Category</h5>-->
		       <table  class=" table order-list table table-bordered " style="height: 335px;width: 100%;font-size: 12px;">
				 <thead>
				  <tr>
					<th class="fontsize"> Material Group</th>
					<th class="fontsize"> Total Sales</th>
					<th class="fontsize"> Total Collection</th>
					<th class="fontsize"> Total Return</th>
					<!-- <th class="fontsize"> Total Exchange</th> -->
				  </tr>
				 </thead>				
				  <tbody id="material_group_data">
					
					<img id="total_mg_performance_img" style="margin: 123px 0px 0 10px; width: 32px; height: 31px;" src="{{asset('/public/images/logos/load.png.gif')}}"   alt="Elite SoftLab" width="120" height="50">
					
				  </tbody>
				</table>
			   </div>
			  </div> 
			 </div>

		<div class="col-md-4">
		  <div class="main-card  card">
			<div class="card-body" style="height: 400px;width: 100%;">
			  <h5 class="card-title" id="mt_group_text">Sales By Material Group Contribution</h5>
			   <!-- <h5 class="card-title">Total Customer Category</h5>-->
				<div id="mat_group_wise_sales" style="height: 300px;width: 100%;">
				 <img id="mat_group_by_region_img" style=" margin: 123px 0px 0 140px; height: 49px; width: 53px;" src="{{asset('/public/images/logos/load.png.gif')}}"   alt="Elite SoftLab" width="120" height="50">
				</div>
			  </div>
			</div> 
		   </div>

			<div class="col-md-4">
			 <div class="main-card  card">
			  <div class="card-body" style="height: 400px;width: 100%;">
			    <h5 class="card-title" id="mt_group_month_text">Material Group Monthly Sales Trend</h5>
				 <!-- <h5 class="card-title">Total Customer Category</h5>-->
				 <div id="mat_group_wise_month_sales" style="height: 300px;width: 100%;">
					<img id="mat_group_by_region_month_img" style="display:none; margin: 123px 0px 0 140px; height: 49px; width: 53px;" src="{{asset('/public/images/logos/load.png.gif')}}"   alt="Elite SoftLab" width="120" height="50">
				 </div>
				</div>
			  </div> 
			 </div>
		    </div>
					
			<div class="page-title-heading text-white">
			 <h4 style="background:#5bb6e6; padding: 8px 3px 8px 10px;">Customer Segment Performance</h4>
			</div>

		<div class="row">
		  <div class="col-md-4">
			<div class="main-card  card">
			 <div class="card-body" style="height: 400px;width: 100%;">
			  <h5 class="card-title"> Customer Segment</h5>
			   <!-- <h5 class="card-title">Total Customer Category</h5>-->
				<table  class=" table order-list table table-bordered " style="height: 335px;width: 100%;font-size: 12px;">
				 <thead>
				  <tr>
					<th class="fontsize"> Customer Segment</th>
					<th class="fontsize"> Total Sales</th>
					<th class="fontsize"> Total Collection</th>
					<th class="fontsize"> Total Return</th>
					<!-- <th class="fontsize"> Total Exchange</th> -->
				  </tr>
				 </thead>
                   <tbody id="customer_segment_data">
					  <img id="total_cust_seg_performance_img" style="display:none; margin: 123px 0px 0 10px; width: 32px; height: 31px;" src="{{asset('/public/images/logos/load.png.gif')}}"   alt="Elite SoftLab" width="120" height="50">
					</tbody>
				  </table>
			     </div>
				</div> 
			   </div>

			<div class="col-md-4">
			 <div class="main-card  card">
			  <div class="card-body" style="height: 400px;width:100%;">
			   <h5 class="card-title" id="cust_seg_text">Sales By Customer Segment Contribution</h5>
				<!-- <h5 class="card-title">Total Customer Category</h5>-->
				 <div id="customer_segment_wise_sales" style="height: 300px;width: 100%;">
				   <img id="mat_group_by_region_img" style="display:none; margin: 123px 0px 0 140px; height: 49px; width: 53px;" src="{{asset('/public/images/logos/load.png.gif')}}"   alt="Elite SoftLab" width="120" height="50">
				 </div>
				</div>
			   </div> 
			  </div>

			<div class="col-md-4">
			  <div class="main-card  card">
				<div class="card-body" style="height: 400px;width: 100%;">
				  <h5 class="card-title" id="cust_seg_month_text">Customer Segment Monthly Sales Trend</h5>
				   <!-- <h5 class="card-title">Total Customer Category</h5>-->
					<div id="customer_segment_wise_month_sales" style="height: 300px;width: 100%;">
					  <img id="customer_segment_wise_month_img" style="display:none; margin: 123px 0px 0 140px; height: 49px; width: 53px;" src="{{asset('/public/images/logos/load.png.gif')}}"   alt="Elite SoftLab" width="120" height="50">
					</div>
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
   <script>
        $('.yearpicker').yearpicker()
    </script>
</html>

<script type="text/javascript" src="https://cdn.jsdelivr.net/jquery/latest/jquery.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script> 
<script nonce="undefined" src="https://cdn.zingchart.com/zingchart.min.js"></script>
<script type="text/javascript">
	var jq = $.noConflict();
	
  //here for date picker
$(function() {

    var start = moment().subtract(29,'days');
    var end = moment();

    function cb(start, end) {
        $('#reportrange span').html(start.format('Y-m-d')+'-'+start.format('Y-m-d'));
    }

    $('#reportrange').daterangepicker({
        startDate: start,
        endDate: end,
       
    }, cb);

    cb(start, end);

}); 

  jq(document).ready(function() {
	$('#region_filter').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	$('#mat_list_filter').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	$('#brand_filter').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	$('#mat_group_filter').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
	$('#distributor_filter').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});

	

	$(document).ready(function () {
        updateSalesValue(); // Call the function on page load

        // Bind change event on checkbox
        $('#checkboxx').on('change', function () {
            updateSalesValue();
        });
    });

    function updateSalesValue() {
        var isChecked = $('#checkboxx').prop('checked');
        var salesValue = isChecked ? $('#finaltotalGrossYear').val() : $('#finaltotalGrossMonth').val();
 
        // Update the displayed sales value
        $('#final_data').val(salesValue);
    }

    // Function to format numbers
    function number_format(number, decimals, dec_point = '.', thousands_sep = ',') {
        number = parseFloat(number);
        if (isNaN(number)) return false;

        var roundedNumber = Math.round(number * Math.pow(10, decimals)) / Math.pow(10, decimals);
        var formattedNumber = roundedNumber.toFixed(decimals).toString().replace('.', dec_point);

        if (thousands_sep) {
            var pattern = /\B(?=(\d{3})+(?!\d))/g;
            formattedNumber = formattedNumber.replace(pattern, thousands_sep);
        }

        return formattedNumber;
    }
 
	$("#distributor_filter").change(function(){
           var distributor = jq('#distributor_filter').val();
			if(distributor == 0){

				var element = $(this).find('option:selected'); 
				var distributor = element.attr("data-valued");
				all_distributor= distributor; 

				}else{

					var distributor = jq('#distributor_filter').val();
					all_distributor= distributor; 
				}
				get_warehouse(all_distributor);
				
		
        });
		var all_region=0;
	    var customer_dash_flag=0;
        var all_mat_list=0;
		var all_warehouse=0; 
		var all_brand=0;
		var all_mat_group=0; 
		var report_date =  $('#reportrange').text();  
		var result=report_date.split("-"); 
		var from_date = new Date(result[0]).toLocaleDateString('fr-CA');
		var to_date=new Date(result[1]).toLocaleDateString('fr-CA');
		var year = new Date().getFullYear();

		     const d = new Date();
            let month = d.getMonth();

			var dist = jq('#distributor_filter').val();
	   @if(count($distibutor)>1)	
			if(dist == 0){

			var element = jq('#distributor_filter').find('option:selected'); 
			var distributor = element.attr("data-valued");

				all_distributor= distributor; 
			}else{

				var region = jq('#distributor_filter').val();
				all_distributor= distributor;  
			}
			get_warehouse(all_distributor);
			var all_warehouse = 0;
			 total_count_collection(from_date,to_date,all_distributor,all_warehouse);
			 total_count_pending_collection(from_date,to_date,all_distributor,all_warehouse);
			@endif
			
			@if(count($distibutor)<=1)	
              var dist_value = jq('#distributor_filter1').val(); 
			  all_distributor= dist_value; 
				get_warehouse(all_distributor);
		 	var all_warehouse = 0;
			 total_count_collection(from_date,to_date,all_distributor,all_warehouse);
			 total_count_pending_collection(from_date,to_date,all_distributor,all_warehouse);
            @endif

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
              var warehouse_value = jq('#warehouse_filter1').val();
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

		    /* loader */
			
			    jq('#total_return_img').show();
		        jq('#total_sales_img').show();
				jq('#today_sales_img').show();
				jq('#today_return_img').show();
			 	jq('#today_collection_img').show();
				jq('#total_collection_img').show();
				jq('#sales_by_month_img').show();
				jq('#sales_by_year_img').show();
				jq('#total_rg_performance_img').show();
				jq('#sales_by_region_month_img').show();
				jq('#sales_by_region_img').show();
				jq('#total_brand_performance_img').show();
				jq('#total_mg_performance_img').show();
				 
				
			/* End loader */

		   /*  Top Filter data  for Region */
		        today_collection(all_region,all_warehouse,all_brand,all_mat_group,all_mat_list);
				today_return(all_region,all_warehouse,all_brand,all_mat_group,all_mat_list);
				today_invoice(all_region,all_warehouse,all_brand,all_mat_group,all_mat_list);
				total_collection(from_date,to_date,all_region,all_warehouse,all_brand,all_mat_group,all_mat_list);
				total_return(from_date,to_date,all_region,all_warehouse,all_brand,all_mat_group,all_mat_list);
				total_invoice(from_date,to_date,all_region,all_warehouse,all_brand,all_mat_group,all_mat_list);
				get_year_chart(year,all_region,all_warehouse,all_brand,all_mat_group,all_mat_list);
			    get_month_chart(month+1,all_region,all_warehouse,all_brand,all_mat_group,all_mat_list); 
				total_region(from_date,to_date,all_region,all_warehouse,all_brand,all_mat_group,all_mat_list);
			    total_brand_performance(from_date,to_date,all_region,all_warehouse,all_brand,all_mat_group,all_mat_list);
				total_material_group(from_date,to_date,all_region,all_warehouse,all_brand,all_mat_group,all_mat_list);
				total_customer_segment(from_date,to_date,all_region,all_warehouse,all_brand,all_mat_group,all_mat_list);
		  /*  top Filter data  for Region */

        });


		$("#mat_list_filter").change(function(){
        var mat_value = jq('#mat_list_filter').val();
        
        if(mat_value == 0){

        var element = $(this).find('option:selected'); 
        var mat_list = element.attr("data-valuemt");
            all_mat_list= mat_list; 
        }else{

            var mat_list = jq('#mat_list_filter').val();
			all_mat_list= mat_list; 
        }
 
		    /* loader */
			
			    jq('#total_return_img').show();
		        jq('#total_sales_img').show();
				jq('#today_sales_img').show();
				jq('#today_return_img').show();
			 	jq('#today_collection_img').show();
				jq('#total_collection_img').show();
				jq('#sales_by_month_img').show();
				jq('#sales_by_year_img').show();
				jq('#total_rg_performance_img').show();
				jq('#sales_by_region_month_img').show();
				jq('#sales_by_region_img').show();
				jq('#total_brand_performance_img').show();
				jq('#total_mg_performance_img').show();
				 
				
			/* End loader */

		   /*  Top Filter data  for Region */
		        today_collection(all_region,all_warehouse,all_brand,all_mat_group,all_mat_list);
				today_return(all_region,all_warehouse,all_brand,all_mat_group,all_mat_list);
				today_invoice(all_region,all_warehouse,all_brand,all_mat_group,all_mat_list);
				total_collection(from_date,to_date,all_region,all_warehouse,all_brand,all_mat_group,all_mat_list);
				total_return(from_date,to_date,all_region,all_warehouse,all_brand,all_mat_group,all_mat_list);
				total_invoice(from_date,to_date,all_region,all_warehouse,all_brand,all_mat_group,all_mat_list);
				get_year_chart(year,all_region,all_warehouse,all_brand,all_mat_group,all_mat_list);
			    get_month_chart(month+1,all_region,all_warehouse,all_brand,all_mat_group,all_mat_list); 
				total_region(from_date,to_date,all_region,all_warehouse,all_brand,all_mat_group,all_mat_list);
			    total_brand_performance(from_date,to_date,all_region,all_warehouse,all_brand,all_mat_group,all_mat_list);
				total_material_group(from_date,to_date,all_region,all_warehouse,all_brand,all_mat_group,all_mat_list);
				total_customer_segment(from_date,to_date,all_region,all_warehouse,all_brand,all_mat_group,all_mat_list);
		  /*  top Filter data  for Region */

        });
       
      
		$("#warehouse_filter").change(function(){
        var warehouse_value = jq('#warehouse_filter').val();
        
        if(warehouse_value == 0){

          var element = $(this).find('option:selected'); 
          var warehouse = element.attr("data-valuew");
		   all_warehouse= warehouse; 
        }else{

            var warehouse = jq('#warehouse_filter').val();
			all_warehouse= warehouse; 
        }

		     /* loader */
			 jq('#total_return_img').show();
		        jq('#total_sales_img').show();
				jq('#today_return_img').show();
				jq('#today_sales_img').show();
				jq('#today_collection_img').show();
				jq('#total_collection_img').show();
				jq('#sales_by_month_img').show();
				jq('#sales_by_year_img').show();
				jq('#total_rg_performance_img').show();
				jq('#sales_by_region_month_img').show();
				jq('#sales_by_region_img').show();
				jq('#total_brand_performance_img').show();
				jq('#total_mg_performance_img').show();
				 
			/* End loader */


			/*  top Filter data  for Warehouse */
			    today_collection(all_region,all_warehouse,all_brand,all_mat_group,all_mat_list);
				today_return(all_region,all_warehouse,all_brand,all_mat_group,all_mat_list);
				today_invoice(all_region,all_warehouse,all_brand,all_mat_group,all_mat_list);
				total_collection(from_date,to_date,all_region,all_warehouse,all_brand,all_mat_group,all_mat_list);
				total_return(from_date,to_date,all_region,all_warehouse,all_brand,all_mat_group,all_mat_list);
				total_invoice(from_date,to_date,all_region,all_warehouse,all_brand,all_mat_group,all_mat_list);
				get_year_chart(year,all_region,all_warehouse,all_brand,all_mat_group,all_mat_list);
			    get_month_chart(month+1,all_region,all_warehouse,all_brand,all_mat_group,all_mat_list); 
				total_region(from_date,to_date,all_region,all_warehouse,all_brand,all_mat_group,all_mat_list);
			    total_brand_performance(from_date,to_date,all_region,all_warehouse,all_brand,all_mat_group,all_mat_list);
				total_material_group(from_date,to_date,all_region,all_warehouse,all_brand,all_mat_group,all_mat_list);
				total_customer_segment(from_date,to_date,all_region,all_warehouse,all_brand,all_mat_group,all_mat_list);
				var all_distributor = 0 ;
				total_count_collection(from_date,to_date,all_distributor,all_warehouse);
				total_count_pending_collection(from_date,to_date,all_distributor,all_warehouse);
			/*  top Filter data  for Warehouse */
        
        });

		$("#brand_filter").change(function(){
        var brand_value = jq('#brand_filter').val();
        
			if(brand_value == 0){

			var element = $(this).find('option:selected'); 
			var brand = element.attr("data-valueb");
				all_brand= brand; 
			}else{

				var brand = jq('#brand_filter').val();
				all_brand= brand; 
			}

			       /* loader */
				   jq('#total_return_img').show();
				    jq('#total_sales_img').show();
					jq('#today_return_img').show();
					jq('#today_sales_img').show();
					jq('#today_collection_img').show();
					jq('#total_collection_img').show();
					jq('#sales_by_month_img').show();
				    jq('#sales_by_year_img').show();
					jq('#total_rg_performance_img').show();
				    jq('#sales_by_region_month_img').show();
				    jq('#sales_by_region_img').show();
					jq('#total_brand_performance_img').show();
					jq('#total_mg_performance_img').show();
					 
					/* End loader */

				/*  top Filter data  for Brand */
				today_collection(all_region,all_warehouse,all_brand,all_mat_group,all_mat_list);
				today_return(all_region,all_warehouse,all_brand,all_mat_group,all_mat_list);
				today_invoice(all_region,all_warehouse,all_brand,all_mat_group,all_mat_list);
				total_collection(from_date,to_date,all_region,all_warehouse,all_brand,all_mat_group,all_mat_list);
				total_return(from_date,to_date,all_region,all_warehouse,all_brand,all_mat_group,all_mat_list);
				total_invoice(from_date,to_date,all_region,all_warehouse,all_brand,all_mat_group,all_mat_list);
				get_year_chart(year,all_region,all_warehouse,all_brand,all_mat_group,all_mat_list);
			    get_month_chart(month+1,all_region,all_warehouse,all_brand,all_mat_group,all_mat_list); 
				total_region(from_date,to_date,all_region,all_warehouse,all_brand,all_mat_group,all_mat_list);
			    total_brand_performance(from_date,to_date,all_region,all_warehouse,all_brand,all_mat_group,all_mat_list);
				total_material_group(from_date,to_date,all_region,all_warehouse,all_brand,all_mat_group,all_mat_list);
				total_customer_segment(from_date,to_date,all_region,all_warehouse,all_brand,all_mat_group,all_mat_list);
			   /*  top Filter data  for Brand */
        
        });

		$("#mat_group_filter").change(function(){
        var mat_group_value = jq('#mat_group_filter').val();
        
        if(mat_group_value == 0){

        var element = $(this).find('option:selected'); 
        var mat_group = element.attr("data-valuem");
		   all_mat_group= mat_group; 
        }else{

            var mat_group = jq('#mat_group_filter').val();
			all_mat_group= mat_group; 
        }

				/* loader */
				jq('#total_return_img').show();
				jq('#total_sales_img').show();
				jq('#today_return_img').show();
				jq('#today_sales_img').show();
				jq('#today_collection_img').show();
				jq('#total_collection_img').show();
				jq('#sales_by_month_img').show();
				jq('#sales_by_year_img').show();
				jq('#total_rg_performance_img').show();
				jq('#sales_by_region_month_img').show();
				jq('#sales_by_region_img').show();
				jq('#total_brand_performance_img').show();
				jq('#total_mg_performance_img').show();
				 
				
				/* End loader */

			/*  top Filter data  for Material Group */
			setTimeout(function(){
			    today_collection(all_region,all_warehouse,all_brand,all_mat_group,all_mat_list);
				today_return(all_region,all_warehouse,all_brand,all_mat_group,all_mat_list);
				today_invoice(all_region,all_warehouse,all_brand,all_mat_group,all_mat_list);
				total_collection(from_date,to_date,all_region,all_warehouse,all_brand,all_mat_group,all_mat_list);
				total_return(from_date,to_date,all_region,all_warehouse,all_brand,all_mat_group,all_mat_list);
				total_invoice(from_date,to_date,all_region,all_warehouse,all_brand,all_mat_group,all_mat_list);
				get_year_chart(year,all_region,all_warehouse,all_brand,all_mat_group,all_mat_list);
			    get_month_chart(month+1,all_region,all_warehouse,all_brand,all_mat_group,all_mat_list); 
				total_region(from_date,to_date,all_region,all_warehouse,all_brand,all_mat_group,all_mat_list);
			    total_brand_performance(from_date,to_date,all_region,all_warehouse,all_brand,all_mat_group,all_mat_list);
				total_material_group(from_date,to_date,all_region,all_warehouse,all_brand,all_mat_group,all_mat_list);
				total_customer_segment(from_date,to_date,all_region,all_warehouse,all_brand,all_mat_group,all_mat_list);
			/*  top Filter data  for Material Group */
             }, 2000);

        });

	    jq("#year_button").click(function(){
		  jq("#year_toggle").toggle();
	    })

		jq("#month_button").click(function(){
		  jq("#month_toggle").toggle();
	    })

	    jq("#year_filter").click(function(){

           jq('#sales_by_year_img').show();
		   var year=jq(".yearpicker").val();
		    get_year_chart(year,all_region,all_warehouse,all_brand,all_mat_group,all_mat_list);
		   jq("#year_toggle").toggle();
	    })
		
		jq("#month_filter").click(function(){
			/* jq('#sales_by_year_img').show(); */
			jq("#month_toggle").toggle();
		    var year_month=jq(".month_picker").val();
		    var month=year_month.split("-");
		    var parse_month= parseInt(month[1], 10);
		    get_month_chart(parse_month,all_region,all_warehouse,all_brand,all_mat_group,all_mat_list);

	    })
        
      
		var report_date =  $('#reportrange').text();
		
		var result=report_date.split("-");
	
		var from_date = new Date(result[0]).toLocaleDateString('fr-CA');
		var to_date=new Date(result[1]).toLocaleDateString('fr-CA');
		var year = new Date().getFullYear();
		setTimeout(function(){
			 today_collection(all_region,all_warehouse,all_brand,all_mat_group,all_mat_list);
			 today_return(all_region,all_warehouse,all_brand,all_mat_group,all_mat_list);
			 today_invoice(all_region,all_warehouse,all_brand,all_mat_group,all_mat_list);
			 total_collection(from_date,to_date,all_region,all_warehouse,all_brand,all_mat_group,all_mat_list);
			 total_return(from_date,to_date,all_region,all_warehouse,all_brand,all_mat_group,all_mat_list);
			 total_invoice(from_date,to_date,all_region,all_warehouse,all_brand,all_mat_group,all_mat_list);
			 total_brand_performance(from_date,to_date,all_region,all_warehouse,all_brand,all_mat_group,all_mat_list);
			 total_material_group(from_date,to_date,all_region,all_warehouse,all_brand,all_mat_group,all_mat_list);
			 total_region(from_date,to_date,all_region,all_warehouse,all_brand,all_mat_group,all_mat_list);
			 total_customer_segment(from_date,to_date,all_region,all_warehouse,all_brand,all_mat_group,all_mat_list);
			 get_year_chart(year,all_region,all_warehouse,all_brand,all_mat_group,all_mat_list);
			 get_month_chart(month+1,all_region,all_warehouse,all_brand,all_mat_group,all_mat_list); 
			}, 2000);
			
     	jq(".applyBtn ").click(function(){
			
				jq('#total_return_img').show();
			    jq('#total_sales_img').show();
				jq('#total_brand_performance_img').show();
				jq('#total_collection_img').show();
				jq('#total_rg_performance_img').show();
				jq('#total_mg_performance_img').show();
		

				   var report_date =  $('#reportrange').text();
			       var result=report_date.split("-");
				   var from_date = new Date(result[0]).toLocaleDateString('fr-CA');
                   var to_date=new Date(result[1]).toLocaleDateString('fr-CA');
				    total_collection(from_date,to_date,all_region,all_warehouse,all_brand,all_mat_group,all_mat_list);
					total_return(from_date,to_date,all_region,all_warehouse,all_brand,all_mat_group,all_mat_list);
					total_invoice(from_date,to_date,all_region,all_warehouse,all_brand,all_mat_group,all_mat_list);
					
					total_customer_segment(from_date,to_date,all_region,all_warehouse,all_brand,all_mat_group,all_mat_list);
					total_brand_performance(from_date,to_date,all_region,all_warehouse,all_brand,all_mat_group,all_mat_list);
					total_material_group(from_date,to_date,all_region,all_warehouse,all_brand,all_mat_group,all_mat_list);
					total_region(from_date,to_date,all_region,all_warehouse,all_brand,all_mat_group,all_mat_list);
			
			
		})

		 jq(".ranges ul li ").click(function(){
			jq('#total_sales_img').show();
			jq('#total_brand_performance_img').show();
			jq('#total_collection_img').show();
			jq('#total_rg_performance_img').show();
			jq('#total_mg_performance_img').show();
			var label= jq(this).text();
			if(!label.localeCompare('Custom Range')==0){
			
				setTimeout(function(){
				   var report_date =  $('#reportrange').text();
			       var result=report_date.split("-");
				   var from_date = new Date(result[0]).toLocaleDateString('fr-CA');
                   var to_date=new Date(result[1]).toLocaleDateString('fr-CA');

				    total_collection(from_date,to_date,all_region,all_warehouse,all_brand,all_mat_group,all_mat_list);					
					total_return(from_date,to_date,all_region,all_warehouse,all_brand,all_mat_group,all_mat_list);
					total_invoice(from_date,to_date,all_region,all_warehouse,all_brand,all_mat_group,all_mat_list);					
					total_region(from_date,to_date,all_region,all_warehouse,all_brand,all_mat_group,all_mat_list);
					total_brand_performance(from_date,to_date,all_region,all_warehouse,all_brand,all_mat_group,all_mat_list);
					total_material_group(from_date,to_date,all_region,all_warehouse,all_brand,all_mat_group,all_mat_list);
					total_customer_segment(from_date,to_date,all_region,all_warehouse,all_brand,all_mat_group,all_mat_list);
					total_count_collection(from_date,to_date,all_distributor,all_warehouse);
					total_count_pending_collection(from_date,to_date,all_distributor,all_warehouse);
		
				}, 1000);
			}
		})  

		$(document).on('click', '.region_sales', function(e) {
			jq('#sales_by_region_img').show();
			jq('#sales_by_region_month_img').show();
	
            e.preventDefault();
			
            var region  = $(this).attr('region_id');
            var region_name  = $(this).attr('region_name');
			 jq('#region_sales_pi_text').text(region_name);
			jq('#region_sales_month_text').text(region_name);
			var report_date =  $('#reportrange').text();
		    var result=report_date.split("-");
			var from_date = new Date(result[0]).toLocaleDateString('fr-CA');
	    	var to_date=new Date(result[1]).toLocaleDateString('fr-CA');
			var flag=1;
			 jq.ajax({
				url: "{{ URL('sales_region_pi_chart_dashboard/') }}"+"/"+from_date+"/"+to_date+"/"+region+"/"+all_region+"/"+all_warehouse+"/" +all_brand+"/" +all_mat_group+"/"+flag,     
				type:"GET",
					success:function(respons)
					{
						regionwise_graph(respons);
						jq('#sales_by_region_img').hide();
					}
				});

				jq.ajax({
				url: "{{ URL('sales_region_month_chart_dashboard/') }}"+"/"+year+"/"+region+"/"+all_region+"/"+all_warehouse+"/" +all_brand+"/" +all_mat_group+"/" +flag,      
				type:"GET",
					success:function(respons)
					{
						 
						 regionwise_month_graph(respons);
						 jq('#sales_by_region_month_img').hide();
					}
				});

		   });


		   $(document).on('click', '.brand_sales', function(e) {
			jq('#sales_by_brand_img').show();
			jq('#sales_by_brand_month_img').show();
            e.preventDefault();
			
            var brand  = $(this).attr('brand_id');
            var brand_name  = $(this).attr('brand_name');
			 jq('#brand_text').text(brand_name);
			 jq('#brand_month_text').text(brand_name);
			 var report_date =  $('#reportrange').text();
		     var result=report_date.split("-");
		     var from_date = new Date(result[0]).toLocaleDateString('fr-CA');
		     var to_date=new Date(result[1]).toLocaleDateString('fr-CA');
			 var flag=1;
			 jq.ajax({
				url: "{{ URL('sales_brand_pi_chart_dashboard/') }}"+"/"+from_date+"/"+to_date+"/"+brand+"/"+all_region+"/"+all_warehouse+"/" +all_brand+"/" +all_mat_group+"/"+flag,     
				type:"GET",
					success:function(respons)
					{
						brandwise_graph(respons);
						jq('#sales_by_brand_img').hide();
					}
				});

				jq.ajax({
				url: "{{ URL('sales_brand_month_chart_dashboard/') }}"+"/"+year+"/"+brand+"/"+all_region+"/"+all_warehouse+"/" +all_brand+"/" +all_mat_group+"/" +flag,     
				type:"GET",
					success:function(respons)
					{
						 /* regionwise_month_graph(respons); */
						  brandnwise_month_graph(respons);
						 jq('#sales_by_region_month_img').hide();
					}
				});

		     });


			 $(document).on('click', '.mat_group_sales', function(e) {
			jq('#sales_by_brand_img').show();
			jq('#sales_by_brand_month_img').show();
            e.preventDefault();
			
            var mat_group  = $(this).attr('mat_group_id');
            var mat_group_name  = $(this).attr('mat_group_name');
			 jq('#mt_group_text').text(mat_group_name);
			 jq('#mt_group_month_text').text(mat_group_name);

			 var report_date =  $('#reportrange').text();
		     var result=report_date.split("-");
		     var from_date = new Date(result[0]).toLocaleDateString('fr-CA');
		     var to_date=new Date(result[1]).toLocaleDateString('fr-CA');
			 var flag=1;
			 jq.ajax({
				url: "{{ URL('sales_mat_group_pi_chart_dashboard/') }}"+"/"+from_date+"/"+to_date+"/"+mat_group+"/"+all_region+"/"+all_warehouse+"/" +all_brand+"/" +all_mat_group+"/"+flag,     
				type:"GET",
				   success:function(respons)
					{
						mat_groupwise_graph(respons);
						jq('#sales_by_brand_img').hide();
					}
				});

				jq.ajax({
				url: "{{ URL('sales_mat_group_month_chart_dashboard/') }}"+"/"+year+"/"+mat_group+"/"+all_region+"/"+all_warehouse+"/" +all_brand+"/"+all_mat_group +"/" +flag,     
				type:"GET",
					success:function(respons)
					{
						  
						  mat_groupnwise_month_graph(respons);
						  jq('#sales_by_region_month_img').hide();
					}
				}); 

		     });

			$(document).on('click', '.customer_seg', function(e) {
			jq('#sales_by_brand_img').show();
			jq('#sales_by_brand_month_img').show();
            e.preventDefault();
			
            var customer_segment  = $(this).attr('customer_seg_id');
            var customer_seg_name  = $(this).attr('customer_seg_name');
			 jq('#cust_seg_text').text(customer_seg_name);
			 jq('#cust_seg_month_text').text(customer_seg_name);
			 var report_date =  $('#reportrange').text();
			 var result=report_date.split("-");
		     var from_date = new Date(result[0]).toLocaleDateString('fr-CA');
		     var to_date=new Date(result[1]).toLocaleDateString('fr-CA');
             var flag=1;
			jq.ajax({
				url: "{{ URL('sales_customer_segment_pi_chart_dashboard/') }}"+"/"+from_date+"/"+to_date+"/"+customer_segment+"/"+all_region+"/"+all_warehouse+"/" +all_brand+"/" +all_mat_group+"/"+flag,     
				type:"GET",
					success:function(respons)
					{
						/* mat_groupwise_graph(respons); */
						customer_segmentwise_graph(respons);
						jq('#sales_by_brand_img').hide();
					}
				});

				jq.ajax({
				url: "{{ URL('sales_customer_segment_month_chart_dashboard/') }}"+"/"+year+"/"+customer_segment+"/"+all_region+"/"+all_warehouse+"/" +all_brand+"/"+all_mat_group +"/" +flag, 
				type:"GET",
					success:function(respons)
					{
						   /* mat_groupnwise_month_graph(respons); */
						   get_customer_segment_month_wise_sales_graph(respons);
						  jq('#sales_by_region_month_img').hide();
					}
				});

		     });

		function total_collection(from_date,to_date,all_region,all_warehouse,all_brand,all_mat_group,all_mat_list)
         { 
		   jq.ajax({
			url: "{{ URL('fetch_total_collection_dashboard/') }}"+"/" +from_date+"/" +to_date+"/"+all_region+"/"+all_warehouse+"/" +all_brand+"/"+all_mat_group+"/"+all_mat_list,     
			type:"GET",
			success:function(respons)
			{
				const options = { 
					minimumFractionDigits: 2,
					maximumFractionDigits: 2 
					};
				const formatted = Number(respons).toLocaleString('en', options);
				jq('#total_collection_month').text(formatted);
				jq('#total_collection_img').hide();
				
			}
		   });
          }

		
		 function today_collection(all_region,all_warehouse,all_brand,all_mat_group,all_mat_list)
         { 
		   jq.ajax({
			url: "{{ URL('fetch_today_collection_dashboard/') }}"+"/"+all_region+"/"+all_warehouse+"/" +all_brand+"/"+all_mat_group+"/"+all_mat_list,     
			type:"GET",
			success:function(respons)
			{
				const options = { 
					minimumFractionDigits: 2,
					maximumFractionDigits: 2 
					};
				const formatted = Number(respons).toLocaleString('en', options);
				jq('#today_collection').text(formatted);
				jq('#today_collection_img').hide();
				
			}
		   });
          }
		  
		  function total_count_pending_collection(from_date,to_date,all_distributor,all_warehouse)
         { 
		   jq.ajax({
			url: "{{ URL('fetch_total_count_pending_collection_dashboard/') }}"+"/"+from_date+"/"+to_date+"/"+all_distributor+"/"+all_warehouse,     
			type:"GET",
			success:function(respons)
			{
				const options = { 
					minimumFractionDigits: 2,
					maximumFractionDigits: 2 
					};
				const formatted = Number(respons).toLocaleString('en', options);
				jq('#total_count_pending').text(formatted);
			//	jq('#total_count_img').hide();
				
			}
		   });
          }

		  function total_count_collection(from_date,to_date,all_distributor,all_warehouse)
         { 
		   jq.ajax({
			url: "{{ URL('fetch_total_count_collection_dashboard/') }}"+"/"+from_date+"/"+to_date+"/"+all_distributor+"/"+all_warehouse,     
			type:"GET",
			success:function(respons)
			{
				const options = { 
					minimumFractionDigits: 2,
					maximumFractionDigits: 2 
					};
				const formatted = Number(respons).toLocaleString('en', options);
				jq('#total_count').text(formatted);
				jq('#total_count_img').hide();
				
			}
		   });
          }
  

		function total_invoice(from_date,to_date,all_region,all_warehouse,all_brand,all_mat_group,all_mat_list) 
		{ 
			jq.ajax({
				url: "{{ URL('fetch_total_invoice_dashboard/') }}"+"/" +from_date+"/" +to_date+"/"+all_region+"/"+all_warehouse+"/"+all_brand+"/"+all_mat_group+"/"+all_mat_list,  
				type:"GET",
				success:function(respons)
				{
					const options = { 
						minimumFractionDigits: 2,
						maximumFractionDigits: 2 
						};
					const formatted = Number(respons).toLocaleString('en', options);
					jq('#total_sales_month').text(formatted);
					jq('#total_sales_img').hide();
				}
			});
		}

		function today_invoice(all_region,all_warehouse,all_brand,all_mat_group,all_mat_list) 
		{ 
			jq.ajax({
				url: "{{ URL('fetch_today_invoice_dashboard/') }}"+"/"+all_region+"/"+all_warehouse+"/"+all_brand+"/"+all_mat_group+"/"+all_mat_list,  
				type:"GET",
				success:function(respons)
				{
					const options = { 
						minimumFractionDigits: 2,
						maximumFractionDigits: 2 
						};
					const formatted = Number(respons).toLocaleString('en', options);
					jq('#today_sales').text(formatted);
					jq('#today_sales_img').hide();
				}
			});
		}

			 
		function today_return(all_region,all_warehouse,all_brand,all_mat_group,all_mat_list) 
		{ 
			jq.ajax({
				url: "{{ URL('fetch_today_return_dashboard/') }}"+"/"+all_region+"/"+all_warehouse+"/"+all_brand+"/"+all_mat_group+"/"+all_mat_list,  
				type:"GET",
				success:function(respons)
				{
					const options = { 
						minimumFractionDigits: 2,
						maximumFractionDigits: 2 
						};
					const formatted = Number(respons).toLocaleString('en', options);
					jq('#today_return').text(formatted);
					jq('#today_return_img').hide();
				}
			});
		}


		function total_return(from_date,to_date,all_region,all_warehouse,all_brand,all_mat_group,all_mat_list) 
		{ 
			jq.ajax({
				url: "{{ URL('fetch_total_return_dashboard/') }}"+"/" +from_date+"/" +to_date+"/"+all_region+"/"+all_warehouse+"/"+all_brand+"/"+all_mat_group+"/"+all_mat_list,  
				type:"GET",
				success:function(respons)
				{
					const options = { 
						minimumFractionDigits: 2,
						maximumFractionDigits: 2 
						};
					const formatted = Number(respons).toLocaleString('en', options);
					jq('#total_return_month').text(formatted);
					jq('#total_return_img').hide();
				}
			});
		}

		function total_brand_performance(from_date,to_date,all_region,all_warehouse,all_brand,all_mat_group,all_mat_list)
		{ 
		jq.ajax({
			url: "{{ URL('fetch_total_brand_dashboard/') }}"+"/"+from_date+"/"+to_date+"/"+all_region+"/"+all_warehouse+"/"+all_brand+"/"+all_mat_group+"/"+all_mat_list, 
			type:"GET",
			success:function(respons)
			{
				var data = jQuery.parseJSON(respons);
				$('#brand_get_data').html(data.html);
				 jq('#total_brand_performance_img').hide(); 

				 get_brand_pi_chart(from_date,to_date,all_region,all_warehouse,all_brand,all_mat_group);
			     get_brand__month_wise_sales(year,all_region,all_warehouse,all_brand,all_mat_group);
			}
		});
		}

    
			function total_material_group(from_date,to_date,all_region,all_warehouse,all_brand,all_mat_group,all_mat_list)
			{ 
			jq.ajax({
				url: "{{ URL('fetch_total_material_group_dashboard/') }}"+"/" +from_date+"/"+to_date+"/"+all_region+"/"+all_warehouse+"/"+all_brand+"/"+all_mat_group+"/"+all_mat_list,    
				type:"GET",
				success:function(respons)
				{
					var data = jQuery.parseJSON(respons);
				     $('#material_group_data').html(data.html);
					 jq('#total_mg_performance_img').hide();

					 get_mat_group_pi_chart(from_date,to_date,all_region,all_warehouse,all_brand);
			         get_mat_group_month_wise_sales(year,all_region,all_warehouse,all_brand,all_mat_group);
					
				}
			});
			} 

			function total_region(from_date,to_date,all_region,all_warehouse,all_brand,all_mat_groupe,all_mat_list)
			{ 
			 jq.ajax({
				url: "{{ URL('fetch_total_region_dashboard/') }}"+"/"+from_date+"/"+to_date+"/"+all_region+"/"+all_warehouse+"/"+all_brand+"/"+all_mat_group+"/"+all_mat_list,  
				type:"GET",
				success:function(respons)
				 {
					 
					var data = jQuery.parseJSON(respons);
				     $('#region_data').html(data.html);
					 jq('#total_rg_performance_img').hide();

					    get_region_pi_chart(from_date,to_date,all_region,all_warehouse,all_brand,all_mat_group);
			            get_region_month_wise_sales(year,all_region,all_warehouse,all_brand,all_mat_group);
					
				 }
		    	});
			}

		/*  function total_region(from_date,to_date,all_region,all_warehouse,all_brand,all_mat_group,all_mat_list)
			{ 
			 jq.ajax({
				url: "{{ URL('fetch_total_region_dashboard/') }}"+"/"+from_date+"/"+to_date+"/"+all_region+"/"+all_warehouse+"/"+all_brand+"/"+all_mat_group+"/"+all_mat_list,  
				type:"GET",
				success:function(respons)
				 {
					var data = jQuery.parseJSON(respons);
				     $('#region_data').html(data.html);
					 jq('#total_rg_performance_img').hide();

					    get_region_pi_chart(from_date,to_date,all_region,all_warehouse,all_brand,all_mat_group);
			            get_region_month_wise_sales(year,all_region,all_warehouse,all_brand,all_mat_group);
					
				 }
		    	});
			}
  */
			/* get_year_chart */
			function get_year_chart(year,all_region,all_warehouse,all_brand,all_mat_group,all_mat_list)
			{
				 
				jq.ajax({
				url: "{{ URL('sales_year_chart_dashboard/') }}"+"/"+year+"/"+all_region+"/"+all_warehouse+"/"+all_brand+"/"+all_mat_group+"/"+all_mat_list,     
				type:"GET",
					success:function(respons)
					{
						yearwise_graph(respons);
						jq('#sales_by_year_img').hide();
					}
				});
			}


			/* get_month_chart */
			function get_month_chart(month,all_region,all_warehouse,all_brand,all_mat_group,all_mat_list)
			{
			    jq.ajax({
				url: "{{ URL('sales_month_chart_dashboard/') }}"+"/"+month+"/"+all_region+"/"+all_warehouse+"/"+all_brand+"/"+all_mat_group+"/"+all_mat_list,     
				type:"GET",
					success:function(respons)
					{
						monthwise_graph(respons);
						jq('#sales_by_month_img').hide();
					}
				});
			}
  
			function get_region_pi_chart(from_date,to_date,all_region,all_warehouse,all_brand,all_mat_group)
			{
				var flag=0;
				var region  = $('.region_sales').first().attr('region_id');
                var region_name  = $('.region_sales').first().attr('region_name'); 
			
				
				jq.ajax({
				url: "{{ URL('sales_region_pi_chart_dashboard/') }}"+"/"+from_date+"/"+to_date+"/"+region+"/"+all_region+"/"+all_warehouse+"/"+all_brand+"/"+all_mat_group+"/"+flag,    
				type:"GET",
					success:function(respons)
					{
						regionwise_graph(respons);
						jq('#sales_by_region_img').hide();
					}
				});
			}
           
			function get_region_month_wise_sales(year,all_region,all_warehouse,all_brand,all_mat_group)
			{
				
				var region  = $('.region_sales').first().attr('region_id');

                var flag=0;
				jq.ajax({
				url: "{{ URL('sales_region_month_chart_dashboard/') }}"+"/"+year+"/"+region+"/"+all_region+"/"+all_warehouse+"/" +all_brand+"/" +all_mat_group+"/" +flag,     
				type:"GET",
					success:function(respons)
					{
						 regionwise_month_graph(respons);
						 jq('#sales_by_region_month_img').hide();
					}
				});
			}

				
			function get_brand_pi_chart(from_date,to_date,all_region,all_warehouse,all_brand,all_mat_group)
			{
                var flag=0;
				var brand  = $('.brand_sales').first().attr('brand_id');
                var brand_name  = $('.brand_sales').first().attr('brand_name');
				

				jq.ajax({
				url: "{{ URL('sales_brand_pi_chart_dashboard/') }}"+"/"+from_date+"/"+to_date+"/"+brand+"/"+all_region+"/"+all_warehouse+"/" +all_brand+"/" +all_mat_group+"/"+flag,     
				type:"GET",
					success:function(respons)
					{
						brandwise_graph(respons);
						jq('#sales_by_brand_img').hide();
					}
				});
			}

			function get_brand__month_wise_sales(year,all_region,all_warehouse,all_brand,all_mat_group)
			{
				var brand  = $('.brand_sales').first().attr('brand_id');
				var flag=0;
				jq.ajax({
				url: "{{ URL('sales_brand_month_chart_dashboard/') }}"+"/"+year+"/"+brand+"/"+all_region+"/"+all_warehouse+"/" +all_brand+"/" +all_mat_group+"/" +flag,      
				type:"GET",
					success:function(respons)
					{
						 /* regionwise_month_graph(respons); */
						  brandnwise_month_graph(respons);
						 jq('#sales_by_region_month_img').hide();
					}
				});
			}
			
			function get_mat_group_pi_chart(from_date,to_date,all_region,all_warehouse,all_brand,all_mat_group)
			{
				var mat_group  = $('.mat_group_sales').first().attr('mat_group_id');
               
				var flag=0;
			  jq.ajax({
				url: "{{ URL('sales_mat_group_pi_chart_dashboard/') }}"+"/"+from_date+"/"+to_date+"/"+mat_group+"/"+all_region+"/"+all_warehouse+"/" +all_brand+"/" +all_mat_group+"/"+flag,     
				type:"GET",
					success:function(respons)
					{
						mat_groupwise_graph(respons);
						jq('#sales_by_brand_img').hide();
					}
				});
			}

			
			function get_mat_group_month_wise_sales(year,all_region,all_warehouse,all_brand,all_mat_group)
			{
				var mat_group  = $('.mat_group_sales').first().attr('mat_group_id');
				var flag=0;
				jq.ajax({
				url: "{{ URL('sales_mat_group_month_chart_dashboard/') }}"+"/"+year+"/"+mat_group+"/"+all_region+"/"+all_warehouse+"/" +all_brand+"/"+all_mat_group +"/" +flag,    
				type:"GET",
					success:function(respons)
					{
						   mat_groupnwise_month_graph(respons);
						  jq('#sales_by_region_month_img').hide();
					}
				});
			}
			  
			function total_customer_segment(from_date,to_date,all_region,all_warehouse,all_brand,all_mat_group,all_mat_list)
			{ 
			 jq.ajax({
				url: "{{ URL('fetch_total_customer_segment_dashboard/') }}"+"/"+from_date+"/"+to_date+"/"+all_region+"/"+all_warehouse+"/" +all_brand+"/"+all_mat_group+"/"+all_mat_list,    
				type:"GET",
				success:function(respons)
				 {
					var data = jQuery.parseJSON(respons);
				     $('#customer_segment_data').html(data.html);
					  
					 get_customer_segment_pi_chart(from_date,to_date,all_region,all_warehouse,all_brand,all_mat_group);
			         get_customer_segment_month_wise_sales(year,all_region,all_warehouse,all_brand,all_mat_group);
				 }
		    	});
			}

			function get_customer_segment_pi_chart(from_date,to_date,all_region,all_warehouse,all_brand,all_mat_group)
			{
				var customer_segment  = $('.customer_seg').first().attr('customer_seg_id');
            
				var flag=0;
				 jq.ajax({
					url: "{{ URL('sales_customer_segment_pi_chart_dashboard/') }}"+"/"+from_date+"/"+to_date+"/"+customer_segment+"/"+all_region+"/"+all_warehouse+"/" +all_brand+"/" +all_mat_group+"/"+flag,   
					type:"GET",
						success:function(respons)
						{
							/* mat_groupwise_graph(respons); */
							customer_segmentwise_graph(respons);
							jq('#sales_by_brand_img').hide();
						}
					});
			}

			function get_customer_segment_month_wise_sales(year,all_region,all_warehouse,all_brand,all_mat_group)
			{
				var customer_segment  = $('.customer_seg').first().attr('customer_seg_id');
				var flag=0;
               	jq.ajax({
				url: "{{ URL('sales_customer_segment_month_chart_dashboard/') }}"+"/"+year+"/"+customer_segment+"/"+all_region+"/"+all_warehouse+"/" +all_brand+"/"+all_mat_group+"/" +flag,     
				type:"GET",
					success:function(respons)
					{
						   /* mat_groupnwise_month_graph(respons); */
						   get_customer_segment_month_wise_sales_graph(respons);
						  jq('#sales_by_region_month_img').hide();
					}
				});
			}

		
			function get_warehouse(distributor)
			{
				
               	jq.ajax({
				url: "{{ URL('get_warehouse_for_dashbord/') }}"+"/"+distributor,     
				type:"GET",
					success:function(respons)
					{
						
						 
						  jq('#warehouse_filter').html(respons);
						  $('#warehouse_filter').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
						  $('#warehouse_filter')[0].sumo.reload(); 
						  initial_filter();
					}
				});
			}

			function initial_filter()
			{
				var region_value = jq('#region_filter').val();
			
				if(region_value == 0){

				var element = jq('#region_filter').find('option:selected'); 
				var region = element.attr("data-value");
					all_region= region; 
				}else{

					var region = jq('#region_filter').val();
					all_region= region; 
				}
				 
			var warehouse_value = jq('#warehouse_filter').val();
        
				if(warehouse_value == 0){

				var element = jq('#warehouse_filter').find('option:selected'); 
				var warehouse = element.attr("data-valuew");
				all_warehouse= warehouse; 
				}else{

					var warehouse = jq('#warehouse_filter').val();
					all_warehouse= warehouse; 
				}

			var brand_value = jq('#brand_filter').val();
			
				if(brand_value == 0){

				var element = jq('#brand_filter').find('option:selected'); 
				var brand = element.attr("data-valueb");
					all_brand= brand; 
				}else{

					var brand = jq('#brand_filter').val();
					all_brand= brand; 
				}

			var mat_group_value = jq('#mat_group_filter').val();
				
				if(mat_group_value == 0){

				var element = jq('#mat_group_filter').find('option:selected'); 
				var mat_group = element.attr("data-valuem");
		
				all_mat_group= mat_group; 
				}else{

					var mat_group = jq('#mat_group_filter').val();
					all_mat_group= mat_group; 
				}
 
				  var mat_value = jq('#mat_list_filter').val(); 
				if(mat_value == 0){

				var element = jq('#mat_list_filter').find('option:selected'); 
				var mat_list = element.attr("data-valuemt");
					all_mat_list= mat_list; 
				}else{

					var mat_list = jq('#mat_list_filter').val();
					all_mat_list= mat_list; 
				}  
				
               
			}
			
	
			
		
	   
	});

</script>
<script type="text/javascript" src="{{ url('../public/js/canvasjs.min.js')}}"></script> 
<script>
/* CHART RENDERING */
function monthwise_graph(data){
var chart = new CanvasJS.Chart("month_wise_sales", {
	legend: {
		/* valueFormatString: "#0,,.",
		suffix: "mn",
		prefix: "$" */
		cursor: "pointer",
		fontSize: 16,
		itemclick: toggleDataSeries
	},
	 
	toolTip:{
		shared: true
	},
	data: [{
		name: "Sales By Month",
		type: "splineArea",
		color: "rgba(54,158,173,.7)",
		yValueFormatString: "#0.## °C",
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

function yearwise_graph(data){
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

function regionwise_graph(data){
	 
	var chart = new CanvasJS.Chart("region_wise_sales", {
	theme: "light2", // "light1", "light2", "dark1", "dark2"
	exportEnabled: true,
	animationEnabled: true,
	
	data: [{
		type: "pie",
		name: "Region Sales",
		startAngle: 25,
		toolTipContent: "<b>{label}</b>: {y}",
		showInLegend: "true",
		legendText: "{label}",
		indexLabelFontSize: 12,
		indexLabel: "{label} - {y}",
		dataPoints: data
	}]    
});
chart.render();

}
function regionwise_month_graph(data){
	var chart = new CanvasJS.Chart("region_wise_month_sales",{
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
		name: "Region Sales By Year",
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

function brandnwise_month_graph(data){
	var chart = new CanvasJS.Chart("brand_wise_month_sales",{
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
		name: "Brand Sales By Year",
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

function mat_groupnwise_month_graph(data){
	var chart = new CanvasJS.Chart("mat_group_wise_month_sales",{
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
		name: "Brand Sales By Year",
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



function get_customer_segment_month_wise_sales_graph(data){
	 
	var chart = new CanvasJS.Chart("customer_segment_wise_month_sales",{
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
		name: "Customer Segment Sales By Year",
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

function brandwise_graph(data){
	var chart = new CanvasJS.Chart("brand_wise_sales", {
	theme: "light1", // "light1", "light2", "dark1", "dark2"
	exportEnabled: true,
	animationEnabled: true,
	
	data: [{
		type: "pie",
		name: "Sales By Brand",
		startAngle: 25,
		toolTipContent: "<b>{label}</b>: {y}",
		showInLegend: "true",
		legendText: "{label}",
		indexLabelFontSize: 12,
		indexLabel: "{label} - {y}",
		dataPoints: data
	}]
});
chart.render();

}
  function mat_groupwise_graph(data){
	var chart = new CanvasJS.Chart("mat_group_wise_sales", {
	theme: "light2", // "light1", "light2", "dark1", "dark2"
	exportEnabled: true,
	animationEnabled: true,
	
	data: [{
		type: "pie",
		name: "Sales By Material Group",
		startAngle: 25,
		toolTipContent: "<b>{label}</b>: {y}%",
		showInLegend: "true",
		legendText: "{label}",
		indexLabelFontSize: 12,
		indexLabel: "{label} - {y}%",
		dataPoints: data
	}]
});
chart.render();

} 

function customer_segmentwise_graph(data){
	var chart = new CanvasJS.Chart("customer_segment_wise_sales", {
	theme: "light2", // "light1", "light2", "dark1", "dark2"
	exportEnabled: true,
	animationEnabled: true,
	
	data: [{
		type: "pie",
		startAngle: 25,
		toolTipContent: "<b>{label}</b>: {y}%",
		showInLegend: "true",
		legendText: "{label}",
		indexLabelFontSize: 12,
		indexLabel: "{label} - {y}%",
		dataPoints: data
	}]
});
chart.render();

} 

/* END CHART RENDERING */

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
 

<script>
    ZC.LICENSE = ["569d52cefae586f634c54f86dc99e6a9", "b55b025e438fa8a98e32482b5f768ff5"];
    
  
	var finaltotalGrossYear = parseFloat(jq('#finaltotalGrossYear').val());
	var finaltotalGrossMonth = parseFloat(jq('#finaltotalGrossMonth').val());

    var useYearData = true; 

   
    function updateChart() {
        var selectedData = useYearData ? finaltotalGrossYear : finaltotalGrossMonth;

		var myConfig8 = {
      "type": "gauge",
      "scale-r": {
        "aperture": 200,
        "values": "0:250:50",
        "center": {
          "size": 5,
          "background-color": "#66CCFF #FFCCFF",
          "border-color": "none"
        },
        "ring": {
          "size": 15,
          "rules": [{
              "rule": "%v >= 0 && %v <= 50",
              "background-color": "red"
            },
            {
              "rule": "%v >= 50 && %v <= 100",
              "background-color": "orange"
            },
            {
              "rule": "%v >= 100 && %v <= 150",
              "background-color": "yellow"
            },
            {
              "rule": "%v >= 150 && %v <= 200",
              "background-color": "green"
            },
            {
              "rule": "%v >= 200 && %v <=250",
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
        "values": [selectedData]
      }]
        };

        zingchart.render({
            id: 'target_graph',
            data: myConfig8,
            height: "100%",
            width: "100%"
        });
    }

   
    updateChart(); 
   
    jq('#checkboxx').change(function () {
        useYearData = jq(this).is(':checked');
        updateChart();
    });
</script>

