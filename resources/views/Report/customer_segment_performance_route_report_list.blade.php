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
	/* padding-left:50px; */
	Height:50px; 
  width: 50px;  
  margin-top:100px;
} 
</style>

<div class="app-main__outer">
  <div class="app-main__inner">
   <div class="app-page-title">
     <div class="page-title-wrapper">
       <div class="page-title-heading">
           
          <div>Customer Segment Performance   
		  @php 
		    $year='';
		    $month='';
		    $performance_chart='';
        $i = 0;
			 
          @endphp
        @if(request()->route('all_customer_segment'))  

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
		  <select class="mb-2 form-control" name="year" id="year" >
		  @foreach($get_data as $key=> $get_datass)
		    <option {{request()->route('year')== date('Y', strtotime($get_datass->start_date)) ? 'selected' : ''}} value="{{date('Y', strtotime($get_datass->start_date))}}" > {{ date("Y", strtotime($get_datass->start_date))}} </option> 
		   @endforeach 
	    </select> 
		<!---->
	   </div>
     </div>
			 <!---->								
    <div class="col-md-4">
      <div class="position-relative form-group">
         <label for="select_warehouse" class="font-weight-bold mb-2">Month</label> 
		 <select class="mb-2 form-control" name="month" id="month" >
		  <option  {{request()->route('month')== 'all' ? 'selected' : ''}} value="all">ALL</option>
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
	    </select>   <!---->   
	      </div>
	      </div>
 
	 
	    <div class="col-md-4">
      <div class="position-relative form-group">
         <label for="select_customer_segment" class="font-weight-bold mb-2">Customer Segment</label> 
		  @if(request()->route('all_customer_segment'))
       
		  <select class="mb-2 form-control" name="customer_segment" id="customer_segment" > 
		   @if(request()->route('customer_segmentAll') == 'all')
		  <option {{request()->route('customer_segmentAll') == 'all' ? 'selected' : ''}} value="0" data-value="{{$customer_segmentId}}" >Select All</option>
		  @foreach($customer_segment as $customer_segment)
		  <option   value="{{$customer_segment->id}}" > {{ ucfirst($customer_segment->customer_category_name) }} </option> 
		  @endforeach
	     </select>   
		 @else
		  <option  value="0" data-value="{{$customer_segmentId}}" >Select All</option>
		  @foreach($customer_segment as $customer_segment)
		  <option {{request()->route('all_customer_segment')== $customer_segment->id ? 'selected' : ''}} value="{{$customer_segment->id}}" > {{ ucfirst($customer_segment->customer_category_name)}} </option> 
		  @endforeach
			  </select>   
		 @endif
		  
		   @else	
		 <select class="mb-2 form-control" name="customer_segment" id="customer_segment" >
		  
			    <option value="0" data-value="{{$customer_segmentId}}">Select All</option>
		  @foreach($customer_segment as $customer_segment)
		  <option value="{{$customer_segment->id}}">{{$customer_segment->customer_category_name}} </option> 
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
    
		 <br><br>   
		 <form id="" action="{{ route('customer_segment_performance_export') }}" class=""  method="post">
           {{ csrf_field() }}
          <input autocomplete="off" name="customer_segment1" id="customer_segment1" value="s" type="hidden">
          <input autocomplete="off" name="year1" id="year1" value="s" type="hidden">
          <input autocomplete="off" name="month1" id="month1" value="s" type="hidden">
          <button  id="export" style="display:none;  float:right; margin: 8px 54px 14px 65px;" class="mt-3 btn btn-primary btn-lg" >Export XLS</button>
		
        </form>
		  <div class="container " id="report_data">	 
		  </div> 
		   <br><br>
		    @if(request()->route('all_customer_segment')) 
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

<script> 
     var jq = $.noConflict();
     jq(document).ready(function(){
	    $('#year').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		$('#month').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
		$('#customer_segment').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
      
		$("#customer_segment").change(function(){   
       var customer_segment_value = jq('#customer_segment').val(); 
         if(customer_segment_value == 0){ 
        var element = $(this).find('option:selected'); 
        var customer_segment_ids = element.attr("data-value"); 
		 all_customer_segment= customer_segment_ids ; 
        }else{ 
            var customer_segment_id = jq('#customer_segment').val();
			all_customer_segment= customer_segment_id;
        }   
		//alert(all_customer_segment);
		 
		var month = jq('#month').val(); 
		var year = jq('#year').val(); 
        });  
		function get_customer_segment9(all_customer_segment,year,month)       
	  {
		  
	  jq.ajax({
      url: "{{ URL('get_customer_segment9/') }}"+"/" +all_customer_segment+"/" +year+"/" +month,       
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
	
	 if(customer_segment == 0)
      {
      var element = jq('#customer_segment').find('option:selected'); 
      var customer_segment = element.attr("data-value"); 
      var all_customer_segment= customer_segment; 
          
      } 
	
	jq("#submit").click(function(){ 
		var year = jq('#year').val();
	    var month = jq('#month').val();
	    var customer_segment = jq('#customer_segment').val();
		var customer_segmentAll = '0'; 
		   if(customer_segment == 0)
      {
      var element = jq('#customer_segment').find('option:selected'); 
      var customer_segment1 = element.attr("data-value"); 
      var all_customer_segment= customer_segment1;  
	  customer_segmentAll = 'all';
      } else{
		  var all_customer_segment= customer_segment;
	  }
	     
        if(year=='' ||  year==null)
	       {
		    year = 's';
	       }

         if(month =='' ||  month ==null)
	       {
		    month ='s';
	       }

         if(all_customer_segment =='' ||  all_customer_segment ==null)
	       {
		    all_customer_segment ='s';
	       } 
 //alert(all_customer_segment);
      if(all_customer_segment == 's')
      {
		 Swal.fire({ 
          icon: 'error',
          title: 'Select Customer Segment ',
         })
      }
	  else if(month == 's')
      {
		 Swal.fire({

          icon: 'error',
          title: 'Select Month First', 
         })
      } 
	  else if(year == 's')
      {
		 Swal.fire({

          icon: 'error',
          title: 'Select Year First', 
         })
      } 
	  else{
		   
		    
			get_report9(all_customer_segment, year,month,customer_segmentAll)
	  }  
     }); 
	 
	 @if(request()->route('year'))
       var year = {{request()->route('year')}};
        var month = "{{request()->route('month')}}";
        var all_customer_segment = "{{request()->route('all_customer_segment')}}";
		jq('#year1').val(year);
        jq('#month1').val(month);
        jq('#customer_segment1').val(all_customer_segment);
      get_customer_segment9(all_customer_segment,year,month);   
 
      @endif
	  function get_report9(all_customer_segment,year,month,customer_segmentAll)
      { 
      location.replace("{{ URL('customer_segment_performance_route_report_list/') }}"+"/"+all_customer_segment+'/'+year+'/'+month+'/'+customer_segmentAll);  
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
	  height: 390,  
       width: 1150, 
	title:{  
		text: ""
	},
	subtitles: [{
		text: " "
	}],
	data:[{
    color:"steelblue",
		type: "column",
		showInLegend: "true",
		legendText: "{legendText}",
		indexLabelFontSize: 16,
		indexLabel: "",
		yValueFormatString: "#,##0",
		dataPoints: <?php echo json_encode($data, JSON_NUMERIC_CHECK); ?> 
	}]
	/* data:[{
		type: "column",
		showInLegend: "true",
		legendText: "{legendText}",
		indexLabelFontSize: 11,
		indexLabel: "",   
		yValueFormatString: "",
		dataPoints: <?php echo json_encode($data, JSON_NUMERIC_CHECK); ?> 
	}] */
});
chart.render();  
  
</script>	   
<?php
}
  }
?>
