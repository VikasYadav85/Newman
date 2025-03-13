@include('theme_layout/header')
@include('theme_layout/nav')

<div class="app-main__outer">
 <div class="app-main__inner"> 
 <br>
 <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	  
	 <div>     
			 Cash Deposit List 
	 </div>
	</div>      <!--page-title-heading-->
                            
	<div class="page-title-actions">
	 <div class="d-inline-block dropdown">
	  
	 </div>      <!--d-inline-block dropdown-->
	</div>      <!--page-title-actions-->
   </div>      <!--page-title-wrapper-->
  </div> 
  <br>	
  <div class="main-card mb-3 card">
  
   <div class="card-body">
	  
     @if(Session::has('successMessage'))
	     <input id="toster_id" type="hidden" value="{{ Session::get('successMessage') }}">
	   @endif
	    
	<div class="form-row"> 
	 <div class="col-md-4  date position-relative form-group" id="myDatepicker4">
	  <label for="select_warehouse" class="font-weight-bold"> From Date</label>
	  <input type="date" class="form-control fromdate" name="fromdate" id="fromdate" value="<?php if(isset($_GET['fromdate'])) echo $_GET['fromdate']; else echo date("Y-m-d"); ?>" autocomplete="off">
	 </div>        <!--col-md-6  date position-relative form-group-->
	 <div class="col-md-4  date position-relative form-group" id="myDatepicker5">
      <label for="select_warehouse" class="font-weight-bold "> To Date</label>
	  <input type="date" class="form-control todate" name="todate"  id="todate"  value="<?php if(isset($_GET['todate'])) echo $_GET['todate']; else echo date("Y-m-d"); ?>" autocomplete="off">
	 </div>       <!--col-md-6  date position-relative form-group-->
	 <div class="col-md-4">
	  <div class="position-relative form-group ">
	   <label class="font-weight-bold" for="status" class="">Status</label>
	   <select class="mb-2 form-control status" name="status" id="status1"  >  
		<option> </option>
		<option value="pending">Pending </option>
		<option value="approved">Approved </option>
		<option value="rejected"> Rejected</option>
	   </select>
	  </div>       <!--position-relative form-group-->
	 </div>       <!--col-md-6-->
	</div>        <!--form-row-->
	 <div class="form-row">
	     <div class="col-md-12 text-center">
		  <button id="submit1" class="btn btn-primary mr-2 mb-2 block-element-btn-example">Filter</button> 
		 <div id="filter_loder" style="display:none;width:70px;height:80px;border:0px solid black;position:absolute;top:40%;left:40%;padding:3px;"><img src='https://www.w3schools.com/jquery/demo_wait.gif' width="64" height="64" />
		 </div>  
		 </div>  
	    </div>
 <!--	<div class="form-row">
	 <div class="col-md-12 text-center"> 
	  <button id="submit" class="mt-3 btn btn-primary btn-lg">Search</button>
		 <input type="checkbox" checked="checked">
	 </div>	       
	</div> -->	
  <br> 
<div class="overflow-visible overflow-x-auto">

		<table class="table table-bordered data-table" style="width:100%;">
				<thead>
					<tr>
						<!-- <th style="min-width:180px;">Date</th> -->
						<th style="max-width:73px;">Payment Type</th>
						<th style="max-width:83px;">Deposit Date</th>
						<th style="max-width:83px;">Deposit Code</th>
						<th style="max-width:64px;">Deposit Bank</th>
						<th style="max-width:78px;">Bank Branch</th>
						<th style="max-width:73px;">Deposited By</th>
						<th style="max-width:79px;">Deposit Amount</th>
					 	<th style="max-width:67px;">Approval Status</th>
					 	<th style="max-width:67px;">Map</th>
					
						<th style="max-width:31px;">Action</th>
					</tr>
				 </thead>
				 <tbody>
				</tbody>
           </table>
</div>
		<br>
	</div>       <!--card-body-->
		 
	<div  class="modal fade mt-5"  id="myModal_sales" tabindex="-3" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" >
     	<div class="modal-dialog mt-5 "  role="document">
       	<div class="modal-content " style="width: 1150px; margin-left: -182px;; margin-bottom:80px;">
            <div class="modal-header">
			<h5 class="modal-title" id="exampleModalLabel"><b>Cash Deposit View</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            </div>
            <div  class="modal-body" id="sales_body_id"> 
            </div>
        </div>
     	</div> 
	</div> 
	  
		  	<!--start reson-->					
		 <div class="modal fade mt-5"  id="myModal_cancel" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" >
       <div class="modal-dialog mt-5 "  role="document">
        <div class="modal-content " >
         <div class="modal-header"> 
          <h5 class="modal-title" id="exampleModalLabel">Reason</h5>
		  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button> 
		 </div>      <!--modal-header-->
		 
		 <div class="modal-body" id=""> 
									   <!--start region form-->
		  <div class="container" id="region_body_id">
		 
		  <form id="" class="" action="{{ route('myModal_cancels') }}" method="post">
			{{ csrf_field() }}
		   <div class="form-row">
            <div class="col-md-12">
             <div class="position-relative form-group">
			 <input type="hidden" value=""  on="this"  id="deposit_id" name="deposit_id">
			 
			  <label for="deposit_name" class="ml-2 font-weight-bold">Please Enter Rejection Reason</label>
			  <Textarea maxlength="120" required name="deposit_name" id="deposit_name" placeholder="" type="text" value="" class="form-control"></Textarea>
			  
			 </div>      <!--position-relative form-group-->
            </div>      <!--col-md-12-->
           </div> 
       	   
		   <!--form-row-->
		   								
		   <div class="form-row">
            <div class="col-md-5"></div> 
			
			<button href=" " id="submit"  class="mt-3 btn btn-primary btn-lg">Save</button>
										 
			<div class="col-md-0.5"></div>
			
			<a href=" " class="mt-3 btn btn-danger  btn-lg">Cancel</a>
			
		   </div>      <!--form-row-->
		  </form>	
		  </div>	       <!--container-->
                  <!--end  region form-->   										 
         </div>      <!--modal-body-->
        </div>      <!--modal-content-->
       </div>      <!--modal-dialog mt-5-->
      </div >      <!--modal fade mt-5-->
                   
			<!--end reson -->	
  
	</div>        <!--main-card mb-3 card-->
    
	</div>       <!--app-main__inner-->

	<!-- Modal -->
		 <div class="modal fade" id="myModal" role="dialog">
          <div class="modal-dialog">
            <!-- Modal content-->
			<div class="modal-content" style="margin-top: 83px; width:800px; height: 480px;">
			 <div id="map-body" class="modal-body">
				<p>Some text in the modal.</p>
			 </div>

				<div class="row" style="margin: 10px;">
					<div class="col-12" style="margin-top: 20px;">
						<h5><b>Captured Lattitude & Longitude</b></h5>
						<span id="position"><b></b></span>
					</div>
				</div>
			</div>
           </div>
         </div>
    <!-- Modal Close -->
  	 
@include('theme_layout/footer')	
</div>    <!--app-main__outer-->

  <style>
	@media only screen and (max-width:480px) {
.modal-content 
{
	
    margin-left: -88px!important;
    margin-left: 22px!important;
  
    z-index: 43;
width: 90% !important; 

}
.overflow-x-auto
{
  overflow: scroll;
}
.data-table

{
width: 100% !important;
}
}
	 .align_right{
		text-align: right  !important; 
	 }
	 .align_left{
		text-align: left  !important; 
	 }
	 
	 
	 </style>
   

   <script type="text/javascript">
  $(function () {

	$.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    })
    

	const table = $('.data-table').DataTable({
		processing: true,
        serverSide: true,
        ajax:{
            url:"{{ URL('list_cash_deposit_ajax/') }}",
            type: 'GET',

            data: function (d){
				     d.fromdate = jq('#fromdate').val(),
				     d.todate = jq('#todate').val()
					// alert(warehouse);
                  } 
        },
		order: [[ 0 , "desc" ]],
	 columns: [
              {data: 'deposit_type', name: 'deposit_type', "class" : "align_left"},
              {data: 'deposit_date', name: 'deposit_date', "class" : "align_left"},
			  {data: 'deposite_code', name: 'deposite_code', "class" : "align_left"},
              {data: 'bank_name', name: 'bank_name', "class" : "align_left"},
              {data: 'branch', name: 'branch', "class" : "align_left"},
              {data: 'salesman_name', name: 'salesman_name', "class" : "align_left"},
              {data: 'deposit_amount', name: 'deposit_amount', "class" : "align_right"},
			  {data: 'status', name: 'status', "class" : "align_left"},
			  {data: null, name: '', "class": "align_center"},
			
			    {
                data: 'action',
                name: 'action',
                orderable: true,
                searchable: true
            },
		 ], createdRow: function (row, data, dataIndex) {
			 
			var latitude = data.latitude;
			var longitude = data.longitude;
			var iconHtml = '';
				if (latitude && longitude) {
					iconHtml = "<a class='myMap' data-lat='" + latitude + "' data-lng='" + longitude + "'><i class='fas fa-map-marker-alt map' data-toggle='modal' data-target='#myModal' style='font-size:35px;color:green' ></i></a>";
				}

				jq('td:eq(8)', row).html(iconHtml);
							
        }
    });

	
	$("#submit1").on('click', function () {
	 table.draw(); 
    });

   // var fromdate = jq('#fromdate').val();
  // var todate = jq('#todate').val();
	 
    
  });

  
</script>


 
    <style>
	 .addbtn{
		 margin-right: 14% !important; 
	 }
	 </style>
 
<script>

   var jq = $.noConflict();
   jq(document).ready(function(){
	   	   
	$('#status1').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});

	 @if(Session::has('successMessage'))
	   var toster=jq('#toster_id').val();
       if(toster!=''){
			Swal.fire({
				   
				  icon: 'success',
				  title: ''+toster,
				  showConfirmButton: false,
				  timer: 2000
				})
	      }
		  
		  {{ Session::forget('successMessage') }}
		  
	   @endif 

	   $(document).on('click', '.get_edit_id', function(e) {
            e.preventDefault();
             var reson=$(this).val(); 
		      jq.ajax({
		       url: "{{ URL('myModal_cash/') }}"+"/" +reson,       
               type:"GET",
             
					 success: function (responce) {
                        var data = jQuery.parseJSON(responce);
						
				        $('#sales_body_id').html(data.html);
                    }
                 });
            });

		 
			$(document).delegate(".get_edit_ids", "click", function() {
         Swal.fire({
          title: 'Are you sure you want to Approved this entry?',
          showDenyButton: true, 
          confirmButtonText: 'Yes',
          denyButtonText: 'No'
        }).then((result) => { 
          if (result.isConfirmed) { 
            var reson = $(this).val(); 
            $.ajax({
                type: "GET", 
                url: "{{ URL('modal_cash_approval/') }}"+"/" +reson,      
              // data: {id:reson}, //set data 
		  beforeSend: function () { 
			 
	    	},
		 success: function (response) { 
			 console.log(response);
			 if(response.status==true){

				Swal.fire('Approved Success.', response, 'success')
			
					setTimeout(function () {
				//location.reload()
				window.location.reload();
		     	}, 1000);

			 }else{
				Swal.fire('something went wrong,', response, 'error')

			 }
			
	    	}
            }); 
            
          } else if (result.isDenied) {
            Swal.fire('Changes are not saved', '', 'info')
			setTimeout(function () {
        //location.reload()
		 window.location.reload();
    }, 1000);
          }
		 
        });

        
    });
  

			  $(document).on('click', '.get_cancel', function(e) {
            e.preventDefault();
             var reson=$(this).val();
			 $('#deposit_id').val(reson); 
		      jq.ajax({
		       url: "{{ URL('myModal_cancel/') }}"+"/" +reson,       
               type:"GET",
             
					 
                 });
            });  

					
		/* function get_cancel(reson,cancel)
		{

				jq.ajax({
				url: "{{ URL('myModal_cancel/') }}" +"/" + reson+'/'+cancel,
				type:"GET",

				success:function(respons)
					{
						if(respons)
						{
						 jq('#salesman_add').html(respons);
						}

					}
				});
		} */
 jq("#submit").click(function(){  
		var deposit_name = jq('#deposit_name').val(); 
        if(deposit_name == null || deposit_name == ''){
            Swal.fire({
				  icon: 'error',
				  title: 'Please Enter Rejection Reason !', 
				})
			}
			});
});


</script> 	
    			
				<script src="https://maps.googleapis.com/maps/api/js?key=&callback=myMap"></script>
 

 <script>
function myMap(lat, long) {
    var mapProp = {
        center: new google.maps.LatLng(lat, long),
        zoom: 20,
    };
   
    var map = new google.maps.Map(document.getElementById("map-body"), mapProp);
	 
    var marker = new google.maps.Marker({
        position: new google.maps.LatLng(lat, long),
        map: map,
    });
}

      jq(document).ready(function() {
       jq(document).on('click', '.myMap', function() {
        var latitude = jq(this).attr("data-lat");
        var longitude = jq(this).attr("data-lng");
        jq("#position").text(latitude + ' - ' + longitude);
        myMap(latitude, longitude);
    });
});

    </script>