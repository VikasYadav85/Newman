@include('theme_layout/header')
@include('theme_layout/nav')
<div class="app-main__outer">
  <div class="app-main__inner">
   <div class="app-page-title">
	<div class="page-title-wrapper">
	<div class="page-title-heading">
	 <!--page-title-icon-->
	 <br>
	 <br>
         <div> Customer Statement
          @if(Session::has('successMessage')) 
			<input id="toster_id" type="hidden" value="{{ Session::get('successMessage') }}">		  
		  @endif 
      <?php
          $i = 1;
      ?>
      </div>
    </div><!--page-title-heading-->
	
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
        </div><!--dropdown-menu-right-->
        </div><!--d-inline-block dropdown-->
       </div> <!--page-title-actions-->
      </div><!--page-title-wrapper-->
    </div> <!--app-page-title-->

    <div class="main-card mb-3 card">
     <div class="card-body">
         <!-- Use a pseudo HTML list -->
         <div class="form-row">
         <div class="col-md-4"> 
		<div class="position-relative form-group ">		   		  
		  <label class="font-weight-bold ml-2" for="customer" class="">Customer
               </label>
	        <select  class="mb-6 form-control" name="customer" id="customer" required > 
		     
			   <option value=""> </option>
			    @foreach($glmaster as $customername)
		        <option value ="{{$customername->id}}">{{$customername->customer_code}} - {{$customername->customer_name}}</option>
		        @endforeach
		     
		    </select>
	      </div>
          </div> 
        <div class="col-md-4">
          <div class="position-relative form-group">
            <label  class="font-weight-bold ml-2" for="report_type" class="">From Date</label>
            <input type="date" class="form-control" name="fromdate" id="fromdate" value="<?php echo date("Y-m-d"); ?>" autocomplete="off">
         </div>     <!--col-md-4-->
       </div> 

       <div class="col-md-4">
          <div class="position-relative form-group">
            <label  class="font-weight-bold ml-2" for="report_type" class="">To Date</label>
            <input type="date" class="form-control" name="todate" id="todate" value="<?php echo date("Y-m-d"); ?>" autocomplete="off">
         </div>     <!--col-md-4-->
       </div> 

      </div>     <!--position-relative form-group-->
          <!-- <div class="full-width-box text-center mt-3"> -->
        <div class="col-md-12 text-center"> 
          <button id="submit" class="mt-3 btn btn-primary btn-lg">Filter</button>
          <a href="{{route('finance_customer_statement')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Reset</a>
       </div>
       <br><br>
       <form id="" class="" action="{{ route('finance_customer_statement_pdf') }}" method="post">
    {{ csrf_field() }}
     <input autocomplete="off" name="fromdate1" id="fromdate1" value="s" type="hidden">
      <input autocomplete="off" name="todate1" id="todate1" value="s" type="hidden">
       <input autocomplete="off" name="report_type1" id="report_type1" value="2" type="hidden"> 
         <button  id="export" style="display:none;  float:right; margin: 8px 54px 14px 65px;" class="mt-3 btn btn-primary btn-lg" >Export PDF</button>
    </form>   
       <div class="container" id="report_data">	
      </div>

     </div><!--card-body-->
    </div><!--main-card mb-3 card-->
   </div><!--app-main__inner-->
  @include('theme_layout/footer')	
 </div><!--app-main__outer-->
<script>
var jq = $.noConflict();

jq(document).ready(function(){
$('#customer').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true}); 
var type=jq("#customer").val();
var fromdate=jq("#fromdate").val();
var todate=jq("#todate").val();
  
    $('#submit').click(function(){
       var type=jq("#customer").val();
       var fromdate=jq("#fromdate").val();
       var todate=jq("#todate").val();


       if(type == 0){

      var element = jq('#customer').find('option:selected'); 
      var type = element.attr("data-value"); 
      type=type;
      }else{

        var type = jq('#customer').val();
        type=type;
      } 

      jq('#fromdate1').val(fromdate);
      jq('#todate1').val(todate);
      jq('#report_type1').val(type); 
       
       get_report(type,fromdate,todate);   
    });

    function get_report(type,fromdate,todate)
 	 {
	  jq.ajax({
      url: "{{ URL('get_finance_customer_statement') }}"+"/"+type+"/"+fromdate+"/"+todate,      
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