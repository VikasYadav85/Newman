 
@include('theme_layout/header')
@include('theme_layout/nav')
<style>
    
	  .container{ 
     max-width: 1160px;
      overflow-x: auto !important;
     }
	    
.canvasjs-chart-canvas{
  width: 1159px !important;
  height: 360px !important;

}

.carousel-control-next-icon,
.carousel-control-prev-icon {
  filter: invert(1);
}
a.carousel-control-next,
a.carousel-control-prev{
	padding-left:50px,
	Height:50px; 
  width: 50px;  
}
    </style>
<div class="app-main__outer">
  <div class="app-main__inner">
   <div class="app-page-title">
     <div class="page-title-wrapper">
       <div class="page-title-heading">
           
          <div>Region Performance Report
		  @php 
		    $year='';
		    $month='';
		    $performance_chart='';
          $i = 0;
			 
          @endphp
        @if(request()->route('region'))  
	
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
       <div class="position-relative form-group"><label for="select_warehouse" class="font-weight-bold mb-2">Year</label> <select class="mb-2 form-control" name="year" id="year" >
       @foreach($get_yearss as $key=> $get_datass)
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
		  <option  {{request()->route('month')== '0' ? 'selected' : ''}} value="0">ALL</option>
			    <option {{request()->route('month')== '01' ? 'selected' : ''}} value ="01">January</option>
				<option {{request()->route('month')== '02' ? 'selected' : ''}} value ="02">February</option>
				<option {{request()->route('month')== '03' ? 'selected' : ''}} value="03">March</option>
				<option {{request()->route('month')== '04' ? 'selected' : ''}} value="04">April</option>
				<option {{request()->route('month')== '05' ? 'selected' : ''}} value="05">May</option>
				<option {{request()->route('month')== '06' ? 'selected' : ''}} value="06">June</option>
				<option {{request()->route('month')== '07' ? 'selected' : ''}} value="07">July</option>
				<option {{request()->route('month')== '08' ? 'selected' : ''}} value="08">August</option>
				<option {{request()->route('month')== '09' ? 'selected' : ''}} value="09">September</option>
				<option {{request()->route('month')== '10' ? 'selected' : ''}} value="10">October</option>
				<option {{request()->route('month')== '11' ? 'selected' : ''}} value="11">November</option>
				<option {{request()->route('month')== '12' ? 'selected' : ''}} value="12">December</option>
	          </select>     <!----> 
	      </div> 
	      </div>
  
        @if(request()->route('region'))
        @if(count($reg)>1)	
         <div class="col-md-4">
         <div class="position-relative form-group">
         <label for="select_region" class="font-weight-bold mb-2">Region</label> 
		   <select class="mb-2 form-control" name="region" id="region" >
		    @if(request()->route('regionAll') == 'yes')
		  <option {{request()->route('regionAll') == 'yes' ? 'selected' : ''}} value="0" data-value="{{$regionId}}">Select All</option>
	  
		   @foreach($reg as $region)  
		  <option value="{{$region->id}}">{{$region->region_name}} </option> 
		  @endforeach
	     @else
			  <option value="0" data-value="{{$regionId}}">Select All</option>
		  @foreach($reg as $region)
		  <option {{request()->route('region')== $region->id ? 'selected' : ''}} value="{{$region->id}}">{{$region->region_name}} </option> 
		  @endforeach
	    
          @endif
		   </select>
		   @else
      
		   <input  maxlength="120" readonly name="region" id="region"  type="hidden" class="form-control" value="{{$reg[0]->id}}" autocomplete="off" required>
            @endif  
		  @else
        @if(count($reg)>1)
       
	    <div class="col-md-4">
      <div class="position-relative form-group">
         <label for="select_region" class="font-weight-bold mb-2">Region</label> 
		  
		 <select class="mb-2 form-control" name="region" id="region" >
		  
		   @if(request()->route('regionAll') == 'yes')
		  <option {{request()->route('regionAll') == 'yes' ? 'selected' : ''}} value="0" data-value="{{$regionId}}">Select All</option>
	  
		   @foreach($reg as $region)  
		  <option value="{{$region->id}}">{{$region->region_name}} </option> 
		  @endforeach
	     @else
			  <option value="0" data-value="{{$regionId}}">Select All</option>
		  @foreach($reg as $region)
		  <option {{request()->route('region')== $region->id ? 'selected' : ''}} value="{{$region->id}}">{{$region->region_name}} </option> 
		  @endforeach
	    
          @endif
		   </select>
		 
     @else
     
     <input  maxlength="120" readonly name="region" id="region"  type="hidden" class="form-control" value="{{$reg[0]->id}}" autocomplete="off" required>
     @endif
     @endif
	  </div>
     </div>
     </div>
    
    <div class="form-row">
      <div class="col-md-12 text-center"> 
      <button id="submit" class="mt-3 btn btn-primary btn-lg">Filter</button>
      </div>	
    </div>	
    <!---->
	<br>

  <form id="" action="{{ route('region_performance_export') }}" class=""  method="post">
    {{ csrf_field() }}
     <input autocomplete="off" name="region1" id="region1" value="s" type="hidden">
      <input autocomplete="off" name="year1" id="year1" value="s" type="hidden">
       <input autocomplete="off" name="month1" id="month1" value="s" type="hidden">
       <button  id="export" style="display:none;  float:right; margin: 8px 54px 14px 65px;" class="mt-3 btn btn-primary btn-lg" >Export XLS</button>
		
        </form>

    <div class="container" id="report_data">	
      </div>   
	  <br><br>
 @if(request()->route('region'))
    
 <div id="carouselExampleControls" class="carousel " data-interval="false">     
  @php $j=0; @endphp
  <div class="carousel-inner "> 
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
  
   <div class="modal fade mt-5"  id="myModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="false" >
	 <div class="modal-dialog mt-5 "  role="document"> 
    <div class="modal-body" id=""  style="height:930px;"> 
     <div class="container" id="region_body_id" style="height:442px; !important">
	   <div class="form-row">
		 <div class="col-xl-6">
			 <div class="main-card mb-3 card" style="width:681px;">
				 <div class="card-body" style="height: px;">
				   <!-- <h5 class="card-title">Total Customer Category</h5>-->
					<div id="region_performance_wise" style="height: 390px; width: 100%;">
					</div>
				 </div>
			</div> 
	     </div>
	     <br>
	   </div>
	  </div>
     </div>
    </div>
   </div>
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
		  $('#region').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});

      @if(is_countable($reg)<=1 && request()->route('region')=='')
        var distributer_customer = $('#region').val();
	  
   @endif
	       all_region=0;  
	       
		  $("#region").change(function(){ 
	       var region  = jq('#region').val();
    	 if(region == 0)
          {
            var element = $(this).find('option:selected'); 
            var region = element.attr("data-value"); 
            all_region = region; 
		    
         } 
        else{
            all_region = region;
		 
		     } 
		        var month = jq('#month').val(); 
		        var year = jq('#year').val();
     });
	      
		  
		  
        $("#submit").click(function(){
			    
        var month = jq('#month').val(); 
		    var year = jq('#year').val();
		    var region = jq('#region').val();
		    var regionAll= 'no';
			
			 if(region == 0)
			  {
			  var element = jq('#region').find('option:selected'); 
			  var region = element.attr("data-value"); 
			  var all_region= region; 
			  regionAll = 'yes';
          
			  }
			  else
			  {
			  	var all_region = region;
				  
			  }
			 
           if(region =='' ||  region ==null)
	            {
                region ='s';
			            
			         }  
            
           if(month =='' ||  month ==null)
	         {
		         month ='s';
	         }
       
           if(year =='' ||  year ==null)
	         {
            year ='s';
	         }

		        var region  = jq('#region').val(); 
		    if(region =='' ||  region ==null)
          {
		        Swal.fire({
              icon: 'error',
              title: 'Region Selection Is Mandatory!!',
            })
          }
          else if(year == 's')
      {
		 Swal.fire({

          icon: 'error',
          title: 'Select Year First', 
         })
      } 
          else if(month == 's')
      {
		 Swal.fire({

          icon: 'error',
          title: 'Select Month First', 
         })
      } 
        else
	       {
			  
            get_reload(all_region,year,month,regionAll);
            
         } 
		  
		 });  
		 
		 
		 @if(request()->route('year'))
		  var year = {{request()->route('year')}};
        var month = "{{request()->route('month')}}";
        var all_region = "{{request()->route('region')}}";
        jq('#year1').val(year);
        jq('#month1').val(month);
        jq('#region1').val(all_region);
        get_region(all_region,year,month); 
		     @endif
	  
	  
		 function get_reload(region,year,month,regionAll){
			  
			 location.replace("{{ URL('region_performance_report_list/') }}"+"/" +region+"/" +year+"/" +month+"/"+regionAll);
		 }
 
		function get_region(region,year,month)    
	     {
		  jq.ajax({
		  url: "{{ URL('get_region/') }}"+"/" +region+"/" +year+"/" +month,       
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
	 height:390,
	 width:1150,
	title:{  
		text: ""
	},
	 
	data:[{
		color:"steelblue",
		type: "column",
		showInLegend: "true",
		legendText: "{legendText}",
		indexLabelFontSize: 11,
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
