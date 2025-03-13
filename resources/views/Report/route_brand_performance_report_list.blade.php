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
              
          <div>Brand Performance 
		  @php 
		    $year='';
		    $month='';
		    $performance_chart='';
        $i = 0;
			 
          @endphp
        @if(request()->route('all_brand'))  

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
       <div class="position-relative form-group"><label for="select_warehouse" class="font-weight-bold mb-2">Year</label>
      <select class="mb-2 form-control" name="year" id="year">
       @foreach($get_data as $key=> $get_datass)
		    <option {{request()->route('year')== date('Y', strtotime($get_datass->start_date)) ? 'selected' : ''}} value="{{date('Y', strtotime($get_datass->start_date))}}" > {{ date("Y", strtotime($get_datass->start_date))}} </option> 
		   @endforeach
         </select>      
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
  
	 <!---->
	    <div class="col-md-4">
      <div class="position-relative form-group">
         <label for="select_brand" class="font-weight-bold mb-2">Brand</label> 
		 @if(request()->route('all_brand')) 
		 <select class="mb-2 form-control" name="brand" id="brand" > 
		   @if(request()->route('brandAll') == 'yes')
		  <option {{request()->route('brandAll') == 'yes' ? 'selected' : ''}} value="0" data-value="{{$brandId}}" >Select All</option>
		  @foreach($brand as $brand)
		  <option   value="{{$brand->id}}" > {{ ucfirst($brand->brand_name) }} </option> 
		  @endforeach
	     </select>   
		 @else
		  <option  value="0" data-value="{{$brandId}}" >Select All</option>
		  @foreach($brand as $brand)
		  <option {{request()->route('all_brand')== $brand->id ? 'selected' : ''}} value="{{$brand->id}}" > {{ ucfirst($brand->brand_name)}} </option> 
		  @endforeach
			  </select>  
		 @endif
		 
		@else	
		  <select class="mb-2 form-control" name="brand" id="brand" > 
		  <option value="0" data-value="{{$brandId}}">Select All</option>  
		  @foreach($brand as $brand)
		  <option   value="{{$brand->id}}" > {{ ucfirst($brand->brand_name) }} </option> 
		  @endforeach
	     </select>    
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
  <br><br> 
 
  <form id="" action="{{ route('route_brand_performance_export') }}" class=""  method="post">
    {{ csrf_field() }}
     <input autocomplete="off" name="brand1" id="brand1" value="s" type="hidden">
      <input autocomplete="off" name="year1" id="year1" value="s" type="hidden">
       <input autocomplete="off" name="month1" id="month1" value="s" type="hidden">
       <button  id="export" style="display:none;  float:right; margin: 8px 54px 14px 65px;" class="mt-3 btn btn-primary btn-lg" >Export XLS</button>
		
        </form>

  <div class="container " id="report_data">	 
  </div>
   <br>
   <br>
  @if(request()->route('all_brand')) 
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
		$('#brand').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
    
		$("#brand").change(function(){   
       var brand_value = jq('#brand').val(); 
         if(brand_value == 0){ 
        var element = $(this).find('option:selected'); 
        var brand_ids = element.attr("data-value"); 
		 all_brand= brand_ids ; 
        }else{ 
            var brand_id = jq('#brand').val();
			all_brand= brand_id;
        }   
		//alert(all_brand);
		 
		var month = jq('#month').val(); 
		var year = jq('#year').val(); 
        });   
		function route_get_d(all_brand,year,month)       
	  {
		  
	  jq.ajax({
      url: "{{ URL('route_get_d/') }}"+"/" +all_brand+"/" +year+"/" +month,       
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
	    var brand = jq('#brand').val(); 
		  var brandAll = 'no';
     
		 if(brand == 0)
      {
      var element = jq('#brand').find('option:selected'); 
      var brand  = element.attr("data-value"); 
      var all_brand= brand ;  
	   brandAll = 'yes';
      } else{
		  var all_brand= brand;
	  }
	     
        if(year=='' ||  year==null)
	       {
		    year = 's';
	       }

         if(month =='' ||  month ==null)
	       {
		    month ='s';
	       }

         if(all_brand =='' ||  all_brand ==null)
	       {
		    all_brand ='s';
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
    else  if(all_brand == 's') 
      {
		 Swal.fire({ 
          icon: 'error',
          title: 'Please Select Brand',
         })
      } 
     
	  
	  else{  
     
			route_get_report(all_brand,year,month,brandAll) 
      
	  }  
   }); 
	 
	 @if(request()->route('year'))
       var year = "{{request()->route('year')}}";
        var month = "{{request()->route('month')}}";
        var all_brand = "{{request()->route('all_brand')}}";
          jq('#year1').val(year);
          jq('#month1').val(month);
          jq('#brand1').val(all_brand);
      route_get_d(all_brand,year,month);   
 
      @endif
	  
	  function route_get_report(all_brand,year,month,brandAll)
      { 
      location.replace("{{ URL('route_brand_performance_report_list/') }}"+"/"+all_brand+'/'+year+'/'+month+'/'+brandAll);  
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
	//	text: "Brand Performance"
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


	
    			