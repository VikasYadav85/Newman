@include('theme_layout/header')
@include('theme_layout/nav')
 
<style>
.carousel-control-next-icon,
.carousel-control-prev-icon {
  filter: invert(1);  
  height:15px;
  width:15px;  
}  
a.carousel-control-next,
a.carousel-control-prev{
	padding-left:50px;
	Height:50px; 
  width: 50px;  
} 
</style>

<div class="app-main__outer">
  <div class="app-main__inner">
   <div class="app-page-title">
     <div class="page-title-wrapper">
       <div class="page-title-heading"> 
          <div>Route Performance Report
		  @php 
		    $year='';
		    $month='';
		    $performance_chart='';
			$i = 0;
			 
          @endphp
        @if(request()->route('all_route'))  

          @php           
            $performance_chart = Session::get('get_data_chart');
          @endphp

        @else   
        @php
        $final_chart = ''; 
        @endphp
        @endif	
          </div>  
		  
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
    </div>       <!--page-title-actions-->
   </div>        <!--page-title-wrapper-->
 
  <!--app-page-title-->   
  <div class="main-card mb-3 card">
   <div class="card-body">	
    <div class="form-row">
     <div class="col-md-4">
       <div class="position-relative form-group"><label for="year" class="font-weight-bold mb-2">Year</label> <select class="mb-2 form-control" name="year" id="year" >
       @foreach($get_data as $key=> $get_datass)
		    <option {{request()->route('year')== date('Y', strtotime($get_datass->start_date)) ? 'selected' : ''}} value="{{date('Y', strtotime($get_datass->start_date))}}" > {{ date("Y", strtotime($get_datass->start_date))}} </option> 
		   @endforeach
	    </select>  <!---->
	   </div>  
     </div>
			 <!---->								
    <div class="col-md-4">
      <div class="position-relative form-group">
         <label for="select_warehouse" class="font-weight-bold mb-2">Month</label> 
		 <select class="mb-2 form-control" name="month" id="month" >
		  <option {{request()->route('month')== '0' ? 'selected' : ''}} value="0">Select All</option>  
			    <option {{request()->route('month')== '1' ? 'selected' : ''}} value ="1">January</option>
				<option {{request()->route('month')== '2' ? 'selected' : ''}} value ="2">February</option>
				<option {{request()->route('month')== '3' ? 'selected' : ''}} value="3">March</option>
				<option {{request()->route('month')== '4' ? 'selected' : ''}} value="4">April</option>
				<option {{request()->route('month')== '5' ? 'selected' : ''}} value="5">May</option>
				<option {{request()->route('month')== '6' ? 'selected' : ''}} value="6">June</option>
				<option {{request()->route('month')== '7' ? 'selected' : ''}} value="7">July</option>
				<option {{request()->route('month')== '8' ? 'selected' : ''}} value="8">August</option>
				<option {{request()->route('month')== '9' ? 'selected' : ''}} value="9">September</option>
				<option {{request()->route('month')== '10' ? 'selected' : ''}} value="10">October</option>
				<option {{request()->route('month')== '11' ? 'selected' : ''}} value="11">November</option>
				<option {{request()->route('month')== '12' ? 'selected' : ''}} value="12">December</option>
	          </select>  <!----> 
	      </div> 
	      </div>
 
        @if(request()->route('all_route'))
        @if(count($routey)>1)
	    <div class="col-md-4">
      <div class="position-relative form-group">
         <label for="route" class="font-weight-bold mb-2">Route</label> 
		   <select class="mb-2 form-control" name="route" id="route" > 
		   @if(request()->route('routeAll') == 'yes')
		  <option {{request()->route('routeAll') == 'yes' ? 'selected' : ''}} value="0" data-value="{{$routeId}}" >Select All</option>
		  @foreach($routey as $route)
		  <option   value="{{$route->id}}" > {{ ucfirst($route->route_name) }} </option> 
		  @endforeach   
	      
		 @else 
		  <option  value="0" data-value="{{$routeId}}" >Select All</option>
		  @foreach($routey as $route)
		  <option {{request()->route('all_route')== $route->id ? 'selected' : ''}} value="{{$route->id}}" > {{ ucfirst($route->route_name)}} </option> 
		  @endforeach
		  @endif
     </select>  
	   </div>
     </div>
     @else 
     <input  maxlength="120" readonly name="route" id="route"  type="hidden" class="form-control" value="{{$routey[0]->id}}" autocomplete="off" required>
     @endif
        @else 
        @if(count($routey)>1)
	    <div class="col-md-4">
      <div class="position-relative form-group">
         <label for="route" class="font-weight-bold mb-2">Route</label> 
		   <select class="mb-2 form-control" name="route" id="route" > 
		   @if(request()->route('routeAll') == 'yes')
		  <option {{request()->route('routeAll') == 'yes' ? 'selected' : ''}} value="0" data-value="{{$routeId}}" >Select All</option>
		  @foreach($routey as $route)
		  <option   value="{{$route->id}}" > {{ ucfirst($route->route_name) }} </option> 
		  @endforeach   
	      
		 @else 
		  <option  value="0" data-value="{{$routeId}}" >Select All</option>
		  @foreach($routey as $route)
		  <option {{request()->route('all_route')== $route->id ? 'selected' : ''}} value="{{$route->id}}" > {{ ucfirst($route->route_name)}} </option> 
		  @endforeach
		  @endif
     </select>  
	   </div>
     </div>
     @else 
     <input  maxlength="120" readonly name="route" id="route"  type="hidden" class="form-control" value="{{$routey[0]->id}}" autocomplete="off" required>
     @endif
     @endif
     </div>
    
    <div class="form-row">
      <div class="col-md-12 text-center"> 
      <button id="submit" class="mt-3 btn btn-primary btn-lg">Filter</button>
      </div>	
    </div>	
    <!---->
  <br><br> 
    <form id="" action="{{ route('route_performance_report_export') }}" class=""  method="post">
    {{ csrf_field() }}
     <input autocomplete="off" name="year1" id="year1" value="s" type="hidden">
     <input autocomplete="off" name="month1" id="month1" value="s" type="hidden">
     <input autocomplete="off" name="route1" id="route1" value="s" type="hidden"> 
     <button  id="export" style="display:none;  float:right; margin: 8px 54px 14px 65px;" class="mt-3 btn btn-primary btn-lg" >Export XLS</button>
    </form>
 
  <div class="container " id="report_data"> 
  </div>
   <br>
   <br>
  @if(request()->route('all_route')) 
   
<div id="carouselExampleControls" class="carousel" data-interval="false">     
  @php $j=0; @endphp
  <div class="carousel-inner"> 
    @foreach($final_chart as $key => $dop)
    @if($j==0)
    <div class="carousel-item active" id="chart_graph{{$key}}" style="height: 390px; width: 100%;" class="d-block w-100" alt="{{$key}}">  
    </div>
	<a class="carousel-control-prev" href="#carouselExampleControls" role="button" data-slide="prev">
    <span class="carousel-control-prev-icon"></span>
    <span class="sr-only">Previous</span>
  </a>
  <a class="carousel-control-next" href="#carouselExampleControls" role="button" data-slide="next">
    <span class="carousel-control-next-icon"></span>
    <span class="sr-only">Next</span>
  </a>
    @else
    <div class="carousel-item" id="chart_graph{{$key}}" style="height: 390px; width: 100%;" class="d-block w-100" alt="{{$key}}"> 
    </div> 
    @endif
   @php $j++; @endphp 
    @endforeach  
  </div> 
  </div> 
  @endif
  
  </div>
 </div>
</div> 
  
@include('theme_layout/footer')	   
</div>	 
<script> 
     var jq = $.noConflict();
     jq(document).ready(function(){
	    $('#year').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		$('#month').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		$('#route').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
      
    @if(is_countable($routey)<=1 && request()->route('all_route')=='')
    var route_value = jq('#route').val(); 
         if(route_value == 0){ 
        var element = $(this).find('option:selected'); 
        var route_ids = element.attr("data-value"); 
		 all_route= route_ids ; 
        }else{ 
            var route_id = jq('#route').val();
			all_route= route_id;
        }   
		 
		var month = jq('#month').val(); 
		var year = jq('#year').val(); 
	  
    @endif

		$("#route").change(function(){   
       var route_value = jq('#route').val(); 
         if(route_value == 0){ 
        var element = $(this).find('option:selected'); 
        var route_ids = element.attr("data-value"); 
		 all_route= route_ids ; 
        }else{ 
            var route_id = jq('#route').val();
			all_route= route_id;
        }   
		 
		var month = jq('#month').val(); 
		var year = jq('#year').val(); 
        });  
		function route_get_d(all_route,year,month)       
	  { 
	  jq.ajax({
      url: "{{ URL('route_get_data/') }}"+"/" +all_route+"/" +year+"/" +month,       
      type:"GET", 
      success:function(respons)  
         {  
		 if(respons){  
			var data = jQuery.parseJSON(respons);  
			$('#report_data').html(data.html);
			var  no_data= jq('#no_data').text();	
			if(no_data)
				   jq('#export').hide();
				 else
                   jq('#export').show(); 
			 }  
	      }
		});   
	}
	jq("#submit").click(function(){ 
		var year = jq('#year').val();
	    var month = jq('#month').val();
	    var route = jq('#route').val(); 
		var routeAll = 'no';
		 if(route == 0)
      {
      var element = jq('#route').find('option:selected'); 
      var route1 = element.attr("data-value"); 
      var all_route= route1;  
	   routeAll = 'yes';
      } else{
		  var all_route= route;
	  } 
        if(year=='' ||  year==null)
	       {
		    year = 's';
	       } 
         if(month =='' ||  month ==null)
	       {
		    month ='s';
	       } 
         if(all_route =='' ||  all_route ==null)
	       {
		    all_route ='s';
	       } 
  if(year == 's')
      {
		 Swal.fire({ 
          icon: 'error',
          title: 'Please Select Year', 
         })
      }  
	  else if(month == 's')
      {
		 Swal.fire({

          icon: 'error',
          title: 'Please Select Month', 
         })
      }  
	 else if(all_route == 's')
      {
		 Swal.fire({ 
          icon: 'error',
          title: 'Please Select Route',
         })
      }
	  else{  
	    
			 route_get_report(all_route, year,month,routeAll)
	  }  
   });  
	 @if(request()->route('year'))
       var year = {{request()->route('year')}};
        var month = "{{request()->route('month')}}";
        var all_route = "{{request()->route('all_route')}}";
		jq('#year1').val(year);
        jq('#month1').val(month);
        jq('#route1').val(all_route); 
          
      route_get_d(all_route,year,month);   
 
      @endif
	    function route_get_report(all_route,year,month,routeAll) 
      { 
      location.replace("{{ URL('route_performance_report_list/') }}"+"/"+all_route+'/'+year+'/'+month+'/'+routeAll);  
	  }   
      });
	   
   </script>
<?php if($final_chart!='') 
  {   
?>	 
     <script type="text/javascript" src="{{ url('../public/js/canvasjs.min.js')}}"></script> 	 
	<?php
foreach($final_chart as $key => $data)
{
?>     
    
    <script> 
   
	var chart = new CanvasJS.Chart("chart_graph<?php echo $key ?>", {
	   height: 390, //in pixels
       width: 1150, 
	title:{  
		text: ""
	},
	subtitles: [{
	 
	}],
	data:[{
		color: "SteelBlue",
		type: "column",
		showInLegend: "true",
		legendText: "{legendText}",
		indexLabelFontSize: 16,
		indexLabel:  "", 
		yValueFormatString: "#,##0",
		dataPoints: <?php echo json_encode($data, JSON_NUMERIC_CHECK); ?> 
	}]
});
chart.render();  
  
</script>	 
 
<?php
}
  }
?>


	
    			