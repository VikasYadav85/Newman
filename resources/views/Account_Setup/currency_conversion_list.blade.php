@include('theme_layout/header')
@include('theme_layout/nav')
 <div class="app-main__outer">
  <div class="app-main__inner">
  
  <div class="app-page-title">
        <div class="page-title-wrapper">
        <div class="page-title-heading"> 
        <div>  
        Currency Conversion List
        </div> 
        </div>
		@php 
		 $role=login_role_info();
		@endphp
        <div class="page-title-actions"> 
        <div class="d-inline-block dropdown">
        <a href="{{route('currency_conversion')}}" class="mt-3 btn btn-primary btn-lg">Add Currency Conversion</a> 
        </div>
        </div>  
        </div>
  </div> 

		
       @if(Session::has('successMessage')) 
		  <input id="toster_id" type="hidden" value="{{ Session::get('successMessage') }}">		  
		 @endif
 
   <div class="main-card mb-3 card">
    <div class="card-body">
  <!-- date filte-->
     <div class="form-row">
      
      <div class="col-md-4  date position-relative form-group" id="myDatepicker4">
        <label for="select_warehouse" class="font-weight-bold ml-2"> From Date</label>
         <input type="date" class="form-control" name="fromdate" id="fromdate" value="<?php if(isset($_GET['fromdate'])) echo $_GET['fromdate']; else echo date("Y-m-d"); ?> " autocomplete="off">
      </div>
       
	  <div class="col-md-4  date position-relative form-group" id="myDatepicker5">
        <label for="select_warehouse" class="font-weight-bold ml-2"> To Date</label>
        <input type="date" class="form-control" name="todate"  id="todate"  value="<?php if(isset($_GET['todate'])) echo $_GET['todate']; else echo date("Y-m-d"); ?> " autocomplete="off">
      </div>
	  
 
	 <div class="col-md-4" >
		<div class="position-relative form-group" >
		 <label  class="font-weight-bold ml-2" for="distribution_type" class="">Base Currency</label>
		  
		   <input type="text" value="{{$base_currency->currency_name}}-{{$base_currency->currency_notation}}" name="currency_id" id="currency_id" class="form-control"  readonly>  
		  </div>     <!--position-relative form-group-->
	   </div>
	   
	  
     </div>     <!-- form row-->

     <div class="form-row">
      <div class="col-md-12 text-center">
        <button id="submit" class="mt-3 btn btn-primary btn-lg">Filter</button>
      </div>  
     </div>  <!-- form row-->                   

  
		 
		<div style="height:calc(100% - 20px);padding: 10px;">
          <div id="container" style="height: 100%;"></div>
        </div>


			<table class="table table-bordered data-table" style="width: 100%;">
				<thead>
					<tr>
						<th>Currency</th>
						<th>Notation</th>
						<th>Current Rate</th>
						<th>Revised Rate In Base</th>
						<th>Revised Rate In Specific</th>
						<!-- <th>Action</th> -->
						  
					</tr>
				 </thead>
				 <tbody>
				</tbody>
           	</table>

   </div>     <!--card-body-->
  </div>      <!--main-card mb-3 card-->
 </div>       <!--app-main__inner-->
 
 @include('theme_layout/footer')
 </div><!--app-main__outer-->
  
 <style>
	  .align_right{
		text-align: right  !important; 
	 }
	 .align_left{
		text-align: left  !important; 
	 }
	 
	 </style>   
      


<script type="text/javascript"> 
var jq = $.noConflict();
   jq(document).ready(function(){
// $(function () {
//   $('#currency_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
$.ajaxSetup({
	  headers: {
		  'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
	  }
  })
const table = $('.data-table').DataTable({
  processing: true,
	  serverSide: true,
	  order: [[ 0 , "desc" ]],
	  ajax:{
		  url:"{{ URL('currency_list_ajaxss') }}",
		  type: 'GET',

		  data: function (d){
			d.fromdate = jq('#fromdate').val(),
			d.todate = jq('#todate').val(),
			d.currency_id = jq('#currency_id').val()
		 
		  } 
	  },
  
columns: [
		  {data: 'currency_code', name: 'currency_code', "class" : "align_left"},
		  {data: 'notation', name: 'notation', "class" : "align_left"},
		  {data: 'existing_rate', name: 'existing_rate', "class" : "align_right"},
		  {data: 'revised_rate_base', name: 'revised_rate_base', "class" :"align_right"},
		  {data: 'revised_rate_specific', name: 'revised_rate_specific', "class" : "align_right"},
		  
		  // {data: 'action', name: 'action'},
  ]
  });
$("#submit").on('click', function () {
table.draw();
});

});

</script>
      
 

  