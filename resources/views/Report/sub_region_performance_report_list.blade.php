 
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
           
          <div>Sub Region Performance Report
		  @php 
		    $year='';
		    $month='';
		    $performance_chart='';
          $i = 0;
			 
          @endphp
        @if(request()->route('all_region'))  
	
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
              @if(request()->route('regionAll')== 'yes')
              

              <option {{request()->route('regionAll') == 'yes' ? 'selected' : ''}} value="0" data-value="{{$regionId}}">Select All</option>
            
              @foreach($reg as $region)  
              <option value="{{$region->id}}">{{ucfirst($region->region_name)}} </option> 
              @endforeach
	      

              @else
			  
              <option value="0" data-value="{{$regionId}}">Select All</option>
              @foreach($reg as $region)
              <option {{request()->route('all_region')== $region->id ? 'selected' : ''}} value="{{$region->id}}">{{ucfirst($region->region_name)}} </option> 
              @endforeach
	    
              @endif
		   </select>
       </div>
     </div>
       @else
     
     <input  maxlength="120" readonly name="region" id="region"  type="hidden" class="form-control" value="{{$reg[0]->id}}" autocomplete="off" required>
     @endif
    
        @else
       
        @if(count($reg)>1)
	    <div class="col-md-4">
        <div class="position-relative form-group">
         <label for="select_region" class="font-weight-bold mb-2">Region</label> 
         
		 <select class="mb-2 form-control" name="region" id="region" >
              @if(request()->route('regionAll')== 'yes')
              

              <option {{request()->route('regionAll') == 'yes' ? 'selected' : ''}} value="0" data-value="{{$regionId}}">Select All</option>
            
              @foreach($reg as $region)  
              <option value="{{$region->id}}">{{ucfirst($region->region_name)}} </option> 
              @endforeach
	      

              @else
			  
              <option value="0" data-value="{{$regionId}}">Select All</option>
              @foreach($reg as $region)
              <option {{request()->route('all_region')== $region->id ? 'selected' : ''}} value="{{$region->id}}">{{ucfirst($region->region_name)}} </option> 
              @endforeach
	    
              @endif
		   </select>
       </div>
     </div>
       @else
     
     <input  maxlength="120" readonly name="region" id="region"  type="hidden" class="form-control" value="{{$reg[0]->id}}" autocomplete="off" required>
     @endif
     @endif
	  

     @if(count($reg)>0) 
     <div class="col-md-4">
      <div class="position-relative form-group">
        <label for="select_region" class="font-weight-bold mb-2">Sub Region</label> 
       @if(request()->route('year'))
		   <select class="mb-2 form-control" name="sub_region" id="sub_region" > 
       @if(request()->route('subregionAll') == 'yes')
       <option {{request()->route('subregionAll') == 'yes' ? 'selected' : ''}} value="0" data-value="{{$subregionId}}">Select All</option>
			 @foreach($subregion as $mat)
			  <option value="{{$mat->id}}" >{{ ucfirst($mat->sub_region_code) }} - {{ ucfirst($mat->sub_region_name) }}</option>	
			 @endforeach
      @else
        <option value="0" data-value="{{$subregionId}}">Select All</option>
		  	@foreach($subregion as $mat)
			 <option {{request()->route('all_subregion')== $mat->id ? 'selected' : ''}} value="{{$mat->id}}" >{{ ucfirst($mat->sub_region_code) }} - {{ ucfirst($mat->sub_region_name) }}</option>	
			 @endforeach
      @endif
     </select>
     @else
      <select class="mb-2 form-control" name="sub_region" id="sub_region" >
    </select>
    @endif
		 </div>
     </div>
     @endif
    </div>
    
    <div class="form-row">
      <div class="col-md-12 text-center"> 
      <button id="submit" class="mt-3 btn btn-primary btn-lg">Filter</button>
      </div>	
    </div>	
    <!---->
	<br>
  <form id="" action="{{ route('subregion_performance_export') }}" class=""  method="post">
    {{ csrf_field() }}
     <input autocomplete="off" name="year1" id="year1" value="s" type="hidden">
      <input autocomplete="off" name="month1" id="month1" value="s" type="hidden">
       <input autocomplete="off" name="region1" id="region1" value="s" type="hidden">
       <input autocomplete="off" name="subregion_id1" id="subregion_id1" value="s" type="hidden">
       <button  id="export" style="display:none;  float:right; margin: 8px 54px 14px 65px;" class="mt-3 btn btn-primary btn-lg" >Export XLS</button>
		
        </form>
    <div class="container" id="report_data">	
      </div>   

      <br><br> <br> 


 @if(request()->route('year'))
    
  <div id="carouselExampleControls" class="carousel slide" data-interval="false">
  @php $j=0; @endphp
  <div class="carousel-inner">
   
  @foreach($final_chart as $key => $dop)
    @if($j==0)
		<div class="carousel-item active" >

    <div id="chart_graph{{$key}}" style="height: 390px !important; width: 100% !important;"  alt="{{$key}}">

    </div>

    </div>
    @else
    <div class="carousel-item">

    <div id="chart_graph{{$key}}" style="height: 390px !important; width: 100% !important;"  alt="{{$key}}">

    </div>


    </div>
	 <a class="carousel-control-prev" href="#carouselExampleControls" role="button" data-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="sr-only">Previous</span>
  </a>
  <a class="carousel-control-next" href="#carouselExampleControls" role="button" data-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="sr-only">Next</span>
       
  @endif
  @php $j++; @endphp
   @endforeach
    </div>

 
  </a>
  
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

        @if(is_countable($reg)<=1 && request()->route('region')=='')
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
        // alert(all_region);
        get_subregion(all_region);
	  
          @endif
        $('#year').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
        $('#month').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
        $('#region').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
        $('#sub_region').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});

        all_region=0;  

        setTimeout(async () => {

        var region  = jq('#region').val();
        if(region == 0)
        {
        var element = jq('#region').find('option:selected'); 
        var region = element.attr("data-value"); 
        all_region = region; 
        
        } 
        else{
        all_region = region;
		    } 

        var month = jq('#month').val(); 
        var year = jq('#year').val();
        // alert(all_region);
        get_subregion(all_region);

        },100);
        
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
        // alert(all_region);
        get_subregion(all_region);
     });



     function get_subregion(all_region)
    {
      jq.ajax({
        url: "{{ URL('get_subregion_of_subregion_performance_report_list/') }}"+"/" +all_region,       
        type:"GET",
        success:function(respons)
        {
        if(respons)
        {
          jq('#sub_region').html(respons);
          $('#sub_region').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
          $('#sub_region')[0].sumo.reload();  
        }
      }
    });
    }


    //On Change sub region
    $("#sub_region").change(function(){ 
	    var subregion = jq('#sub_region').val();
    	 
        if(subregion == 0)
        {

        var element = $(this).find('option:selected'); 
        var data = element.attr("data-value"); 
        all_subregion = data; 
          
        } 
        else{
             
        all_subregion = subregion;

        } 

    });


    jq("#submit").click(function(){
    
    
    var year = jq('#year').val();
    var month = jq('#month').val();
    var region = jq('#region').val();
    var subregion = jq('#sub_region').val();
    var regionAll = 'no';
    var subregionAll = 'no';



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


        if(subregion == 0)
        {

        var element = jq('#sub_region').find('option:selected'); 
        var data = element.attr("data-value"); 
        var all_subregion = data; 
        subregionAll = 'yes';
        
          
        }
        else
        {
          var all_subregion = subregion;
        } 

      



      if(year=='' ||  year==null)
	       {
		    year = 's';
	       }

         if(month =='' ||  month ==null)
	       {
		    month ='s';
	       }

         if(region =='' ||  region ==null)
	       {
		    all_region ='s';
	       }

         if(subregion =='' ||  subregion ==null)
	       {
          all_subregion ='s';
	       }

        //  alert(all_material);
          




     if(year == 's'){
        Swal.fire({

        icon: 'error',
        title: 'Year Selection Is Mandatory!!',
        })

      }
	  else if(month == 's'){
        Swal.fire({

        icon: 'error',
        title: 'Month Selection Is Mandatory!!',
        })

      }
	  else if(all_region == 's'){
        Swal.fire({

        icon: 'error',
        title: 'Region Selection Is Mandatory!!',
        }) 
      }
	  
	  else if(all_subregion == 's')
      {
		 Swal.fire({ 
          icon: 'error',
          title: 'Sub Region Selection Is Mandatory!!',
         })
      } 
      else{
        
        // get_report_list(year,month,all_material);
        get_report(year, month,all_region, all_subregion, regionAll, subregionAll)

      }

    });


    @if(request()->route('year'))
      

        var year = {{request()->route('year')}};
        var month = "{{request()->route('month')}}";
        var all_region = "{{request()->route('all_region')}}";
        var all_subregion = "{{request()->route('all_subregion')}}";
        jq('#year1').val(year);
        jq('#month1').val(month);
        jq('#region1').val(all_region);
        jq('#subregion_id1').val(all_subregion);
      get_report_list(year,month,all_region,all_subregion);

      // }

      @endif


    function get_report(year, month,all_region, all_subregion, regionAll, subregionAll)
    {
 
      location.replace("{{ URL('sub_region_performance_report_list/') }}"+"/"+year+'/'+month+'/'+all_region+'/'+all_subregion+'/'+regionAll+'/'+subregionAll); 


	  }


    function get_report_list(year,month,all_region,all_subregion)
	  {
	  jq.ajax({
      url: "{{ URL('get_sub_region_performance_report_list/') }}"+"/" +year+"/"+month+'/'+all_region+'/'+all_subregion,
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
	subtitles: [{
		height:10000,
	 
	}],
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





    			