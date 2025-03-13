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
           
          <div>Salesman Performance   
		  @php 
		    $year='';
		    $month='';
		    $performance_chart='';
        $i = 0;
			 
          @endphp
        @if(request()->route('all_salesman_id'))  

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
 
		  @if(request()->route('all_salesman_id'))
		  @if(count($salesman_id)>1)	
	    <div class="col-md-4">
        <div class="position-relative form-group">
         <label for="select_salesman_id" class="font-weight-bold mb-2">Salesman</label> 
		 
         <select class="mb-2 form-control" name="salesman_id" id="salesman_id" > 
		   @if(request()->route('salesman_idAll') == 'all')
		  <option {{request()->route('salesman_idAll') == 'all' ? 'selected' : ''}} value="0" data-value="{{$salesman_idId}}" >Select All</option>
		  @foreach($salesman_id as $salesman_id)
		  <option   value="{{$salesman_id->id}}" > {{ ucfirst($salesman_id->salesman_name) }} </option> 
		  @endforeach
	       
		 @else
		  <option  value="0" data-value="{{$salesman_idId}}" >Select All</option>
		  @foreach($salesman_id as $salesman_id)
		  <option {{request()->route('all_salesman_id')== $salesman_id->id ? 'selected' : ''}} value="{{$salesman_id->id}}" > {{ ucfirst($salesman_id->salesman_name)}} </option> 
		  @endforeach
			
		 @endif
		 </select> 
		 </div>
     </div>  
		 @else
      
	  <input  maxlength="120" readonly name="salesman_id" id="salesman_id"  type="hidden" class="form-control" value="{{$salesman_id[0]->id}}" autocomplete="off" required>
	   @endif
		  @else
		  @if(count($salesman_id)>1)	
	    <div class="col-md-4">
        <div class="position-relative form-group">
         <label for="select_salesman_id" class="font-weight-bold mb-2">Salesman</label> 
		 
         <select class="mb-2 form-control" name="salesman_id" id="salesman_id" > 
		   @if(request()->route('salesman_idAll') == 'all')
		  <option {{request()->route('salesman_idAll') == 'all' ? 'selected' : ''}} value="0" data-value="{{$salesman_idId}}" >Select All</option>
		  @foreach($salesman_id as $salesman_id)
		  <option   value="{{$salesman_id->id}}" > {{ ucfirst($salesman_id->salesman_name) }} </option> 
		  @endforeach
	       
		 @else
		  <option  value="0" data-value="{{$salesman_idId}}" >Select All</option>
		  @foreach($salesman_id as $salesman_id)
		  <option {{request()->route('all_salesman_id')== $salesman_id->id ? 'selected' : ''}} value="{{$salesman_id->id}}" > {{ ucfirst($salesman_id->salesman_name)}} </option> 
		  @endforeach
			
		 @endif
		 </select> 
		 </div>
     </div>  
		 @else
      
	  <input  maxlength="120" readonly name="salesman_id" id="salesman_id"  type="hidden" class="form-control" value="{{isset($salesman_id[0]->id) ? $salesman_id[0]->id : ''}}" autocomplete="off" required>
	   @endif
	   @endif
	    
     </div>
    
    <div class="form-row">
      <div class="col-md-12 text-center"> 
      <button id="submit" class="mt-3 btn btn-primary btn-lg">Filter</button>
      </div>	
    </div>	
    
		 <br><br>   


		 <form id="" action="{{ route('salesman_performance_route_report_export') }}" class=""  method="post">
    {{ csrf_field() }}
     <input autocomplete="off" name="year1" id="year1" value="s" type="hidden">
      <input autocomplete="off" name="month1" id="month1" value="s" type="hidden">
       <input autocomplete="off" name="salesman1" id="salesman1" value="s" type="hidden">
       <button  id="export" style="display:none;  float:right; margin: 8px 54px 14px 65px;" class="mt-3 btn btn-primary btn-lg" >Export XLS</button>
		
        </form>
		 
		  <div class="container " id="report_data">	 
		  </div> 
		   <br><br>
		    @if(request()->route('all_salesman_id')) 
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
		$('#salesman_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
      
		@if(is_countable($salesman_id)<=1 && request()->route('all_salesman_id')=='')
		var salesman_id_value = jq('#salesman_id').val(); 
         if(salesman_id_value == 0){ 
        var element = $(this).find('option:selected'); 
        var salesman_id_ids = element.attr("data-value"); 
		 all_salesman_id= salesman_id_ids ; 
        }else{ 
            var salesman_id_id = jq('#salesman_id').val();
			all_salesman_id= salesman_id_id;
        }   
		 
		var month = jq('#month').val(); 
		var year = jq('#year').val();
	  
        @endif

		$("#salesman_id").change(function(){   
       var salesman_id_value = jq('#salesman_id').val(); 
         if(salesman_id_value == 0){ 
        var element = $(this).find('option:selected'); 
        var salesman_id_ids = element.attr("data-value"); 
		 all_salesman_id= salesman_id_ids ; 
        }else{ 
            var salesman_id_id = jq('#salesman_id').val();
			all_salesman_id= salesman_id_id;
        }   
		 
		var month = jq('#month').val(); 
		var year = jq('#year').val(); 
        });  
		function get_salesman9(all_salesman_id,year,month)       
	  {
		  
	  jq.ajax({
      url: "{{ URL('get_salesman9/') }}"+"/" +all_salesman_id+"/" +year+"/" +month,       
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
	
	 if(salesman_id == 0)
      {
      var element = jq('#salesman_id').find('option:selected'); 
      var salesman_id = element.attr("data-value"); 
      var all_salesman_id= salesman_id; 
          
      } 
	
	jq("#submit").click(function(){ 
		var year = jq('#year').val();
	    var month = jq('#month').val();
	    var salesman_id = jq('#salesman_id').val();
		var salesman_idAll = '0'; 
		   if(salesman_id == 0)
      {
      var element = jq('#salesman_id').find('option:selected'); 
      var salesman_id1 = element.attr("data-value"); 
      var all_salesman_id= salesman_id1;  
	  salesman_idAll = 'all';
      } else{
		  var all_salesman_id= salesman_id;
	  }
	     
        if(year=='' ||  year==null)
	       {
		    year = 's';
	       }

         if(month =='' ||  month ==null)
	       {
		    month ='s';
	       }

         if(all_salesman_id =='' ||  all_salesman_id ==null)
	       {
		    all_salesman_id ='s';
	       } 
 //alert(all_salesman_id);
      if(all_salesman_id == 's')
      {
		 Swal.fire({ 
          icon: 'error',
          title: 'Select salesman ',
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
		   
		    
			get_report9(all_salesman_id, year,month,salesman_idAll)
	  }  
     }); 
	 
	 @if(request()->route('year'))
       var year = {{request()->route('year')}};
        var month = "{{request()->route('month')}}";
        var all_salesman_id = "{{request()->route('all_salesman_id')}}";
		jq('#year1').val(year);
        jq('#month1').val(month);
        jq('#salesman1').val(all_salesman_id);
          
      get_salesman9(all_salesman_id,year,month);   
 
      @endif
	  function get_report9(all_salesman_id,year,month,salesman_idAll)
      { 
      location.replace("{{ URL('salesman_performance_route_report_list/') }}"+"/"+all_salesman_id+'/'+year+'/'+month+'/'+salesman_idAll);  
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
		text: ""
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
