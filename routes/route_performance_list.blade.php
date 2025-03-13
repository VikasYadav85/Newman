@include('theme_layout/header')
@include('theme_layout/nav')
<div class="app-main__outer">
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
    <div class="page-title-heading">
	 <div class="page-title-icon">
	  <i class="pe-7s-medal icon-gradient bg-tempting-azure">
	   </i>
	  </div>
	  
		<div>Route Performance Report 			 
		</div>
	</div>
							
	    <div class="page-title-actions"> 
		 <div class="d-inline-block dropdown">
		  <div class="page-title-actions"> 
		</div> 
		
	    <div tabindex="-1" role="menu" aria-hidden="true" class="dropdown-menu dropdown-menu-right">
		 <ul class="nav flex-column">
		  <li class="nav-item">
		   <a class="nav-link">
		    <i class="nav-link-icon lnr-inbox"></i>
		     <span>
			 Inbox
		     </span>
		      <div class="ml-auto badge badge-pill badge-secondary">86</div>
		   </a>
		  </li>
		  
		<li class="nav-item">
		 <a class="nav-link">
		  <i class="nav-link-icon lnr-book"></i>
		   <span>
			Book
		   </span>
		    <div class="ml-auto badge badge-pill badge-danger">5</div>
		 </a>
		</li>
		
		<li class="nav-item">
		 <a class="nav-link">
		  <i class="nav-link-icon lnr-picture"></i>
		   <span>
			Picture
		   </span>
		 </a>
		</li>
		
		<li class="nav-item">
		 <a disabled class="nav-link disabled">
		  <i class="nav-link-icon lnr-file-empty"></i>
		   <span>
			File Disabled
		   </span>
		 </a>
		</li>
	   </ul>
      </div>
     </div>
    </div>
   </div>
  </div>   

        <div class="main-card mb-3 card">
         <div class="card-body">
          <!-- date filte-->
           <div class="form-row">
            <div class="col-md-6" >
	         <div class="position-relative form-group"><label for="select_warehouse" class="font-weight-bold ml-2">Year</label> <select class="mb-2 form-control" name="year" id="year" >
		      <option value=""></option>
		       <option <?php  if(request()->route('year')=='2021'){ echo "selected";} ?> value="2021">2021</option>
		        <option <?php  if(request()->route('year')=='2022'){ echo "selected";} ?> value="2022">2022</option>
		         <option <?php  if(request()->route('year')=='2023'){ echo "selected";} ?> value="2023">2023</option>
		          <option <?php  if(request()->route('year')=='2024'){ echo "selected";} ?> value="2024">2024</option>
		           <option <?php  if(request()->route('year')=='2025'){ echo "selected";} ?> value="2025">2025</option>			
		          </select> 
		         </div>
	            </div>
	
	    <div class="col-md-6" >
	     <div class="position-relative form-group"><label for="select_warehouse" class="font-weight-bold ml-2">Month</label> <select class="mb-2 form-control" name="month" id="month" >
		  <option value=""></option>
		   <option <?php  if(request()->route('month')=='1'){ echo "selected";} ?> value ="1">January</option>                                                           
		    <option <?php  if(request()->route('month')=='2'){ echo "selected";} ?> value ="2">February</option>
			 <option  <?php  if(request()->route('month')=='3'){ echo "selected";} ?>value="3">March</option>
			  <option <?php  if(request()->route('month')=='4'){ echo "selected";} ?> value="4">April</option>
			   <option <?php  if(request()->route('month')=='5'){ echo "selected";} ?> value="5">May</option>
			    <option <?php  if(request()->route('month')=='6'){ echo "selected";} ?> value="6">June</option>
			     <option <?php  if(request()->route('month')=='7'){ echo "selected";} ?> value="7">July</option>
			      <option <?php  if(request()->route('month')=='8'){ echo "selected";} ?> value="8">August</option>
			       <option <?php  if(request()->route('month')=='9'){ echo "selected";} ?> value="9">September</option>
			        <option <?php  if(request()->route('month')=='10'){ echo "selected";} ?> value="10">October</option>
			         <option <?php  if(request()->route('month')=='11'){ echo "selected";} ?> value="11">November</option>
			          <option <?php  if(request()->route('month')=='12'){ echo "selected";} ?> value="12">December</option>  
                     </select> 
                    </div>
                  </div>
                </div>
									
		<div class="form-row">
	     <div class="col-md-6">
		  <div class="position-relative form-group">
		   <label class="font-weight-bold ml-2" for="warehouse_name" class="">Region</label>		
		    <select name="region" id="region"  type="text" class="form-control">		  
		     <option></option>
		      @foreach($region as $region_name)
			   <option {{request()->route('region') =='s' ? "" : (request()->route('region') == $region_name->id ? "selected" : "")}} value="{{$region_name->id}}">{{$region_name->region_name}} - {{$region_name->region_code}} </option>
		      @endforeach			
		     </select>		
		    </div>
		   </div>
									
		<div class="col-md-6">
		 <div class="position-relative form-group">
		  <label class="font-weight-bold ml-2" for="sub_region" class="">
		  Sub Region</label>		
		   <select name="sub_region" id="sub_region"  type="text" class="form-control"  >  	 
		    <option></option>
		     @foreach($subregion as $subregion_name)
			  <option {{request()->route('subregion') =='s' ? "" : (request()->route('subregion') == $subregion_name->id ? "selected" : "")}}  value="{{$subregion_name->id}}">{{$subregion_name->sub_region_name}} - {{$subregion_name->sub_region_code}} </option>
		     @endforeach	 
		    </select>		
		    </div>
          </div>	
         </div>	<!--form-row-->
								   
		<div class="form-row">
	     <div class="col-md-12 text-center"> 
	      <button id="submit" class="mt-3 btn btn-primary btn-lg">Filter</button>
	     </div>	
	   </div>									 
               
	    @if(request()->route('year'))	
		 <div id="row"  class="form-row ">
	      <div class="col-md-6  float-left"> 
		   <button id="submit" data-toggle="modal" data-target="#myModal" class="mt-3 btn btn-success btn-lg" >Performance Chart</button>
		</div>
		
		<div class="col-md-6 form-row  "> 		
		 <a href="{{ URL::to('route_performance_report_export/'.request()->route('year').'/'.request()->route('month').'/'.request()->route('region').'/'.request()->route('subregion'))}}" id="export" style="margin-left:156px;" class="mt-3 btn btn-success btn-lg">Export CSV</a>	  
	      <a href="{{ URL::to('route_performance_report_exportpdf/'.request()->route('year').'/'.request()->route('month').'/'.request()->route('region').'/'.request()->route('subregion'))}}" id="export" style="margin-left:36px;" class="mt-3 btn btn-success btn-lg" >Export PDF</a>
	     </div>									 
	   </div>		
	    <br>
		 <table style="width: 100%;"  id="example" class="table table-hover table-striped table-bordered">                               
	      <thead> 	
		   <tr>
			 <th class="text-justify text-left">Salesman</th>
			 <th class="text-justify text-left">Warehouse</th>
			 <th class="text-justify text-left">Sales Amt</th>
			 <th class="text-justify text-left">Sales Qty</th> 					 
		   </tr>
	      </thead>	   
	       @php
	        $region='';	   
	        $subregion='';
		     if(request()->route('region')=='s')
			  $region=0;
		     else
		      $region=request()->route('region');
		     if(request()->route('subregion')=='s')
		      $subregion=0;
		     else
			  $subregion=request()->route('subregion');
	         @endphp	   
		      <tbody id="get_saledata" >
	           @foreach($get_data1 as $key=> $details)							
				<tr data-toggle="modal" data-target="#myModal_sales" onclick="total_sales({{$details->salesman}},{{request()->route('year')}},{{request()->route('month')}},{{$region}},{{$subregion}})">
				 <td class="font-weight-bold text-justify text-left">{{ $details->route_name}}</td>
				 <td class="font-weight-bold text-justify text-left">{{$details->warehouse_code}} - {{$details->warehouse_name}}</td>
				 <td class="font-weight-bold text-justify text-left">{{ $details->total_invoice}}</td>
				 <td class="font-weight-bold text-justify text-left">{{$details->qty}}</td>
			    </tr>
		       @endforeach 
		      </tbody>		 
	        </table>
	         @endif	
	        <!--start modal-->
			
		<div class="modal fade mt-5"  id="myModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" >
		 <div class="modal-dialog mt-5 "  role="document">
		  <div class="modal-content " style="width: 149%;" >
		   <div class="modal-header">
		    <h5 class="modal-title" id="exampleModalLabel">Performance Chart</h5>
		     <button type="button" class="close" data-dismiss="modal" aria-label="Close">
			  <span aria-hidden="true">&times;</span>
		    </button>
		   </div>
		   
		<div class="modal-body" id=""  style="height:930px;"> 
		 <!--start region form--> 
		  <div class="container" id="region_body_id" style="height:442px; !important">
	       <div class="form-row">
		    <div class="col-xl-6">
		     <div class="main-card mb-3 card" style="width:681px;">
		      <div class="card-body" style="height: px;">
	           <!-- <h5 class="card-title">Total Customer Category</h5>-->
		        <div id="route_performance_wise" style="height: 390px; width: 100%;"></div>
	          </div>
	         </div> 
	        </div>
		   <br>
		</div>
		
	    <div class="form-row">
		 <div class="col-xl-6">
	      <div class="main-card mb-3 card" style="width:681px;">
		   <div class="card-body" style="height: px;">
	        <!-- <h5 class="card-title">Total Customer Category</h5>-->
		     <div id="route_performance_wise_pie_chart" style="height: 390px; width: 100%;"></div>
	        </div>
           </div> 
	      </div>
	    </div> <!--form-row-->
       </div> <!--container-->	   
      <!--end  region form-->   										 
     </div> <!--modal-body-->
    </div> <!--modal-contentmodal-content-->
   </div> <!--modal-dialog mt-5-->
  </div> <!--modal fade mt-5-->
 <!--End modal-->
					
		<div class="modal fade mt-5"  id="myModal_sales" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" >
		 <div class="modal-dialog mt-5 "  role="document">
		  <div class="modal-content " >
		   <div class="modal-header">
	        <h5 class="modal-title" id="exampleModalLabel">Total Sales</h5>
	         <button type="button" class="close" data-dismiss="modal" aria-label="Close">
		      <span aria-hidden="true">&times;</span>
	        </button>
		  </div>
		  
		<div class="modal-body" id="sales_body_id"> 
	     <!--start region form-->
          <!--end  region form-->   										 
		 </div>
        </div> <!--modal-content -->
	   </div> <!--modal-dialog mt-5-->
      </div> <!--modal fade mt-5-->
	 </div> <!--card-body-->
   </div> <!--main-card mb-3 card-->
 @include('theme_layout/footer')	
<script>
    var jq = $.noConflict();
	
	function total_sales(salesman_id,year,month,region,subregion)
	{
        get_route_data(salesman_id,year,month,region,subregion);
	}
	
    jq(document).ready(function(){
		
//for sub region
    jq("#submit").click(function(){
	var year = jq('#year').val();
	var month = jq('#month').val();
	
	var region = jq('#region').val();
	  if(region=='' || region==null )
	  {
		  region='s';
	  }
	var sub_region = jq('#sub_region').val();
	
	 if(sub_region=='' || sub_region==null)
	  {
		  sub_region='s';
	  }
	
	  
	  location.replace("{{ URL('get_route_performance/') }}"+"/" +year+"/"+month+"/"+region+"/"+sub_region);
   });
   
	});
	
	function get_route_data(salesman_id,year,month,region,subregion)
	     {
			 //alert(salesman_id);
			
		 jq.ajax({
		      url: "{{ URL('get_route_month_sales/') }}"+"/" +salesman_id +"/" +year  +"/" +month  +"/" +region  +"/" +subregion,       
              type:"GET",
              
          success:function(respons)
          {
            
			
			
			
			
				jq('#sales_body_id').html(respons);
			
         
		 
          }
       });
     }
	
</script>
 <?php if(request()->route('year'))
 {   
?>	salesman_performance_wise_pie_chart 
 <script type="text/javascript" src="{{ url('../public/js/canvasjs.min.js')}}"></script> 
<script>     
	var chart = new CanvasJS.Chart("route_performance_wise", {
	animationEnabled: true,
	theme: "light2", // "light1", "light2", "dark1", "dark2"
	title:{
		text: "Top 10 Route Performance"
	},
	axisY: {
		title: ""
	},
	
	data: [{        
		type: "column",  
		showInLegend: true, 
		legendMarkerColor: "grey",
		
		dataPoints: <?php echo json_encode($get_data_chart, JSON_NUMERIC_CHECK); ?>
	}]
});
chart.render();

//pie chart

var chart = new CanvasJS.Chart("route_performance_wise_pie_chart", {
	animationEnabled: true,
	exportEnabled: true,
	title:{
		text: ""
	},
	subtitles: [{
		text: "Top 10 Route Performance"
	}],
	data:[{
		type: "pie",
		showInLegend: "true",
		legendText: "{label}",
		indexLabelFontSize: 16,
		indexLabel: "{label} - #percent%",
		yValueFormatString: "#,##0",
		dataPoints: <?php echo json_encode($get_data_chart, JSON_NUMERIC_CHECK); ?> 
	}]
});
chart.render();
<?php
 }
?>
  
  
</script>			