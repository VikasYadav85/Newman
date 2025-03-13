<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
       <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.sumoselect/3.0.3/jquery.sumoselect.min.js"></script>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery.sumoselect/3.0.3/sumoselect.min.css">

@include('theme_layout/header')
@include('theme_layout/nav')
<div class="app-main__outer"> 
   <div class="app-main__inner">
    <div class="app-page-title">
     <div class="page-title-wrapper">
      <div class="page-title-heading">
		<style>
			.search-container {
			  display: flex;
			  align-items: center;
			  justify-content: flex-end;
			}
		  
			.search-label {
			  margin-right: 5px;
			}
		  
			.search-input {
			  padding: 5px;
			  width: 150px;
			}
		  
			@media (max-width: 600px) {
			  /* Adjust the layout for smaller screens */
			  .search-container {
				justify-content: flex-start;
				margin-left: 10px;
			  }
			}
		  </style>
	    <div>  
	     Edit Route Visit Plan
		  @if(Session::has('successMessage')) 
		  <input id="toster_id" type="hidden" value="{{ Session::get('successMessage') }}">		  
		 @endif 
	    </div>
      </div>
	   
	  
	    <div class="page-title-actions">
			<div class="d-inline-block dropdown">
				<a href="{{route('customer_visit_plan_list')}}" class="mt-3 btn btn-primary btn-lg text-white"> <i class="fa fa-arrow-left fa-w-20"></i> Back</a>                                  
			</div>
	    </div>
      </div> <!--page-title-wrapper-->
    </div> <!--app-page-title-->           
					 
        <div class="tab-content">
         <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
          <div class="main-card mb-3 card">
           <div class="card-body"><h5 class="card-title"></h5> 
            <form method="get" id="example1" action="{{ route('customer_visit_plan') }}" >
             {{ csrf_field() }}
			  <div class="form-row">
			<div class="col-md-4">
		   <div class="position-relative form-group">
			<label for="valid_from" class="ml-2 font-weight-bold">Valid From</label>
			 
			  <input type="date" class="form-control" name="valid_from" id="valid_from" value="{{$get_data_header->valid_from}}" autocomplete="off"  >
		  </div>
		</div>
		
		<div class="col-md-4">
		   <div class="position-relative form-group">
			<label for="valid_to" class="ml-2 font-weight-bold">Valid To</label>
			 <input type="date" class="form-control" name="valid_to" id="valid_to" value="{{$get_data_header->valid_to }}" autocomplete="off"  >
		   </div>
		</div>
		
		<div class="col-md-4">
		   <div class="position-relative form-group">
			<label for="for_visit_plan" class="ml-2 font-weight-bold">For Visit Plan</label>
			<select maxlength="25" name="for_visit_plan" id="for_visit_plan" class="form-control" autocomplete="off" required >
			<option value=""></option>
			<option value="1" {{$get_data_header->for_visit_plan== '1'? 'selected':''}}>Salesman</option>
			<option value="2" {{$get_data_header->for_visit_plan== '2' ? 'selected':''}}>Merchandiser</option>
			</select> 
		  </div>
		</div>
		
       </div>
		
              <div class="form-row">
               <div class="col-md-4">
	            <div class="position-relative form-group ">
	             <label class="font-weight-bold ml-2" for="salesarea" class="">Sales Area</label><select class="mb-2 form-control country1" name="salesarea" id="salesarea" required disabled>  
	              <option value=""> </option>
	               @foreach($salesarea as $salesareaname)
	                <option {{$get_data_header->sales_area_id==$salesareaname->id ? 'selected':''}} value ="{{$salesareaname->id}}">{{$salesareaname->sales_area_code}} - {{$salesareaname->sales_area_name}}</option>
	               @endforeach
	             </select>	
	            </div>
	           </div> 
			   
	
	     <div class="col-md-4">
	      <div class="position-relative form-group ">
	       <label class="font-weight-bold ml-2" for="route" class="">Route</label>
		    <select class="mb-2 form-control" name="route" id="route_add" required disabled>
			<option value=""> </option>
	               @foreach($route as $route)
	                <option {{$get_data_header->route_id==$route->id ? 'selected':''}} value ="{{$route->id}}">{{$route->route_code}} - {{$route->route_name}}</option>
	               @endforeach
		   </select>	
	      </div>
         </div>
		 
	
        
       </div>
	 <!--   <input type="text" class="form-control col-md-4" id="search" name="search" placeholder="Search...">
    <button  class="btn btn-primary">Search</button> -->

      </form>
 
	    <form method="post" action="{{ route('customer_visit_plan_store') }}" class="form-horizontal" enctype= "multipart/form-data" >
	     {{ csrf_field() }}
		 
		 <input type="hidden" class="form-control" name="valid_from" id="valid_from" value="{{$get_data_header->valid_from}}" autocomplete="off">
		 
		 <input type="hidden" class="form-control" name="updated_id" id="updated_id" value="{{$get_data_header->id}}" autocomplete="off">
		 
		 <input type="hidden" class="form-control" name="valid_to" id="valid_to" value="{{$get_data_header->valid_to}}" autocomplete="off">
		 
		 <input type="hidden" class="form-control" name="for_visit_plan" id="for_visit_plan" value="{{$get_data_header->for_visit_plan}}" autocomplete="off">
		 
		 <input type="hidden" class="form-control" name="sales_area" id="sales_area" value="{{$get_data_header->sales_area_id}}" autocomplete="off">
		 
		 <input type="hidden" class="form-control" name="route_id" id="route_name" value="{{$get_data_header->route_id}}" autocomplete="off">

			  <div class="search-container">
				<label for="gfg" class="search-label">Search:</label>
				<input id="gfg" type="text" placeholder="Search here" class="search-input">
			  </div>
              <br>			  

	      <table style="width: 100%;" id="dtBasicExample"  class="table table-hover table-striped table-bordered for-checkbox" id="assign_customer"> 
	       <thead>
            <tr>
	         <th>Outlet Name</th>
			 <th>Outlet Location</th>
	         <th>Outlet Contact</th> 
	         <th><input type="checkbox" class="selectallboxmon" id="mon">
	         Mon</th>
		     <th><input type="checkbox" class="selectallboxtue" id="tue">
		      Tue </th>
			 <th><input type="checkbox" class="selectallboxwed" id="wed">
			  Wed </th>
			 <th><input type="checkbox" class="selectallboxthu" id="thu">
			  Thu </th>
			 <th><input type="checkbox" class="selectallboxfri" id="fri">
			  Fri </th>
			 <th><input type="checkbox" class="selectallboxsat" id="sat">
		       Sat </th>
		     <th><input type="checkbox" class="selectallboxsun" id="sun">
	          Sun </th>				
            </tr>
           </thead>
	
	    
		 
	       <tbody id='data_id'>
	        @php
	         $count=0;
	        @endphp
	         @foreach($get_data as $data)
				@php 
				$count=1;
				@endphp
		     <tr>
			   <td class="font-weight-bold text-justify text-left"> {{$data->customer_code}} - {{$data->customer_name}}</td>
		       <input type="hidden" value="{{$data->customer_name}}" name="customer_name[]" id="cust_name" autocomplete="off">
		       <input type="hidden" class="cust_id" value="{{$data->id}}" name="cust_id[]" id="cust_id" autocomplete="off">
		       <input type="hidden" value="{{$data->contact_no}}" name="customer_contact_no[]" id="cust_contact_no" autocomplete="off">
			   <td class="font-weight-bold text-justify text-left">{{$data->trading_center_code}} - {{$data->trading_name}}</td>
		      <td class="font-weight-bold text-justify text-left">{{$data->contact_no}}</td>
		      <td> <input class="selectallmon" value="1" {{$data->mon==1? 'checked':''}} type="checkbox" name="monseq[{{$data->id}}]" id="mon" autocomplete="off"> </td>
		       <td>
			    <input class="selectalltue" value="1"  {{$data->tue==1? 'checked':''}} type="checkbox" name="tueseq[{{$data->id}}]" id="tue" autocomplete="off">
		       </td>
		       <td>
			    <input class="selectallwed" value="1" {{$data->wed==1? 'checked':''}}   type="checkbox" name="wedseq[{{$data->id}}]" id="wed" autocomplete="off">
		        </td>
		        <td>
			     <input class="selectallthu" value="1" {{$data->thu==1? 'checked':''}}  type="checkbox" name="thuseq[{{$data->id}}]" id="thu" autocomplete="off">
		        </td>
		        <td>
			     <input class="selectallfri"  value="1" {{$data->fri==1? 'checked':''}} type="checkbox" name="friseq[{{$data->id}}]" id="fri" autocomplete="off">
		        </td>
		        <td>
			     <input class="selectallsat" value="1" {{$data->sat==1? 'checked':''}}  type="checkbox" name="satseq[{{$data->id}}]" id="sat" autocomplete="off">
		        </td>
		        <td>
			     <input class="selectallsun" value="1" {{$data->sun==1? 'checked':''}}  type="checkbox" name="sunseq[{{$data->id}}]" id="sun" autocomplete="off">
		        </td>
		       </tr>
	          @endforeach
			  <tr>
			 
			 <td class="text-right font-weight-bold" colspan="8">Customer Total</td>
			 <td class="text-right font-weight-bold" colspan="9">{{$count1}}</td>
			</tr>
	         </tbody>
           </table>
			 <div id="notFoundMessage" style="display: none; margin-left: 45%; color:red;"> No data found.</div>
           </form> 
		   <center> <button @if($count==0) @php echo 'disabled'; @endphp @endif type="submit"  class="mt-3 btn btn-primary btn-lg" id="assign_customer1">Update Visiting Plan</button> </center> 
		  </div>      <!--card-body-->
	     </div>       <!--main-card mb-3 card-->
        </div>       <!--tab-pane tabs-animation fade show active-->
       </div>         <!--tab-content-->
      </div>            <!--app-main__inner-->	 
    @include('theme_layout/footer')

	

<script>
  
     var jq = $.noConflict(); 
        //  $(document).ready(function () {
	    //      $('#dtBasicExample').DataTable();
		// 	 $('.dataTables_length').addClass('bs-select');
		// 	}); 

      jq(document).ready(function(){
		
	/* 	$('form').submit(function(event) {
        event.preventDefault(); // Prevent form submission

        var query = $('input[name="sssss"]').val(); // Get the search query

        // Perform AJAX request to fetch search results
        $.ajax({
          url: '/customer_visit_plan_edit',
          method: 'GET',
          data: { query: query },
          success: function(data) {
            // Display search results on the page
            $('#sarch_outlet').html(data);
          }
        });
      });
 */
		  function get_datefilter(valid_from,valid_to){
				jq.ajax({
				url: "{{ URL('customer_visit_plan/') }}",       
				type:"GET",
				data:{valid_from:valid_from,
				valid_to:valid_to,
				},
				success:function(respons){
    
            if(respons){
            
              jq('#example1').html(respons);
            }
         }
       });
     } 
	  
/* $(function() {
    var visitPlan = localStorage.getItem("visitPlan");
    if(visitPlan != null) {
        $("select[name=for_visit_plan]").val(visitPlan);
    }

    $("select[name=for_visit_plan]").on("change", function() {
        localStorage.setItem("visitPlan", $(this).val());
    });
}) */
 
    var n = document.getElementById("for_visit_plan");
    /* save */
    var s = function(){localStorage.setItem("for_visit_plan", n.value);}
    /* retrieve (only on page load) */
    // if(window.localStorage){ n.value = localStorage.getItem("for_visit_plan");}
    /* autosave onchange and every 500ms and when you close the window */
    n.onchange = s();
    setInterval( s, 50);
    window.onunload = s();
    
	    @if(Session::has('successMessage'))
			var toster=jq('#toster_id').val();
			if(toster!='')
			 {
				Swal.fire({
				position: 'top',
				icon: 'success',
				title: ''+toster,
				showConfirmButton: false,
				timer: 2000
				})
			 }
			
		@endif
	
	
	
       $('#salesarea').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});

        <!--Sales Area-->
 
           var salesarea = '';
           var salesarea = jq('#salesarea').val();
           var route_name = jq('#route_name').val();   
	 
          jq(".selectallboxmon").change(function () {
		 
             jq(".selectallmon").prop('checked', jq(this).prop("checked"));

          });

          jq(".selectallboxtue").change(function () {

              jq(".selectalltue").prop('checked', jq(this).prop("checked"));

          });

          jq(".selectallboxwed").change(function () {

             jq(".selectallwed").prop('checked', jq(this).prop("checked"));

          });

          jq(".selectallboxthu").change(function () {

            jq(".selectallthu").prop('checked', jq(this).prop("checked"));

          });

          jq(".selectallboxfri").change(function () {

              jq(".selectallfri").prop('checked', jq(this).prop("checked"));

          });

          jq(".selectallboxsat").change(function () {

              $(".selectallsat").prop('checked', jq(this).prop("checked"));

          });

          jq(".selectallboxsun").change(function () {

             jq(".selectallsun").prop('checked', jq(this).prop("checked"));
  
          });


		     var mon1 = [];

			$.each($(".selectallmon"), function() {
				var value = $(this).val();

				if ($(this).prop('checked'))
				 {
					mon1.push(value);
				 }
			    else
				 {
					mon1.push(0);
				 }
			});

			if (mon1.includes(0))
			 {
				$(".selectallboxmon").prop('checked', false);
			 }
			else
			 {
				$(".selectallboxmon").prop('checked', true);
			 }


		    var tue1 = [];

			$.each($(".selectalltue"), function() {
				var value = $(this).val();

				if ($(this).prop('checked'))
				 {
					tue1.push(value);
				 }
				else
				 {
					tue1.push(0);
				 }
			});

			if (tue1.includes(0))
			 {
				$(".selectallboxtue").prop('checked', false);
			 }
			else
			 {
				$(".selectallboxtue").prop('checked', true);
			 }



		  var wed1 = [];

			$.each($(".selectallwed"), function() {
				var value = $(this).val();

				if ($(this).prop('checked'))
				 {
					wed1.push(value);
				 }
				else
				 {
					wed1.push(0);
				 }
			});

			if (wed1.includes(0))
			 {
				$(".selectallboxwed").prop('checked', false);
			 }
			else
			 {
				$(".selectallboxwed").prop('checked', true);
			 }


		    var thu1 = [];

			$.each($(".selectallthu"), function() {
				var value = $(this).val();

				if ($(this).prop('checked'))
				 {
					thu1.push(value);
				 }
				else
				 {
					thu1.push(0);
				 }
			});

			if (thu1.includes(0))
			 {
				$(".selectallboxthu").prop('checked', false);
			 }
			else
			 {
				$(".selectallboxthu").prop('checked', true);
			 }

		 
		   var fri1 = [];

			$.each($(".selectallfri"), function() {
				var value = $(this).val();

				if ($(this).prop('checked'))
				 {
					fri1.push(value);
				 }
				else
				 {
					fri1.push(0);
				 }
			});

			if (fri1.includes(0))
			 {
				$(".selectallboxfri").prop('checked', false);
			 }
			else
			 {
				$(".selectallboxfri").prop('checked', true);
			 }

			var sun1 = [];

			$.each($(".selectallsun"), function() {
				var value = $(this).val();

				if ($(this).prop('checked'))
				 {
					sun1.push(value);
				 }
				else
				 {
					sun1.push(0);
				 }
			});

			if (sun1.includes(0))
			 {
				$(".selectallboxsun").prop('checked', false);
			 }
			else
			 {
				$(".selectallboxsun").prop('checked', true);
			 }

			var sut1 = [];

			$.each($(".selectallsat"), function() {
				var value = $(this).val();

				if ($(this).prop('checked'))
				 {
					sut1.push(value);
				 }
				else
				 {
					sut1.push(0);
				 }
			});

			if (sut1.includes(0))
			 {
				$(".selectallboxsat").prop('checked', false);
			 }
			else
			 {
				$(".selectallboxsat").prop('checked', true);
			 }
 

       });
	   
	    //route pricing plane add using ajax
   
	$("#assign_customer1").click(function(){
		submit1();

	});
   function submit1(){
          var token =  $('input[name="csrfToken"]').attr('value'); 
   
		  var route_name=$('#route_name').val();
		  var valid_from=$('#valid_from').val();
		  var valid_to=$('#valid_to').val();
		  var updated_id=$('#updated_id').val();
		  var salesarea=$('#sales_area').val();
		  var for_visit_plan=$('#for_visit_plan').val();
 
		  const cust_name=[];
		  const cust_id=[]; 
		  const cust_contact_no=[];
		  const mon=[];
		  const tue=[];
		  const wed=[];
		  const thu=[];
		  const fri=[];
		  const sat=[];
		  const sun=[];

			$.each($(".customer_name"), function() {
			
				cust_name.push($(this).val()); 
			});


			$.each($(".cust_id"), function(){     
				
					cust_id.push($(this).val()); 
			});

			$.each($(".cust_contact_no"), function(){ 
						
				cust_contact_no.push($(this).val());
			});

			$.each($(".selectallmon"), function(){          
				if($(this).prop('checked') == true)
				 {
						mon.push($(this).val()); 

				 }
				else
				 {
						mon.push(0); 

				 }  
				
			});

		    $.each($(".selectalltue"), function(){     
			    if($(this).prop('checked') == true)
				 {
				        tue.push($(this).val()); 

				 }
				else
				 {
					    tue.push(0); 

				 }      
			
		   });   

			$.each($(".selectallwed"), function(){   
				if($(this).prop('checked') == true)
				 {
					wed.push($(this).val()); 

				 }
				else
				 {
						wed.push(0); 

				 }         
				
			}); 
     
			$.each($(".selectallthu"), function(){   
				if($(this).prop('checked') == true)
				 {
					thu.push($(this).val()); 

				 }
				else
				 {
						thu.push(0); 

				 }         
				
			});
               

			$.each($(".selectallfri"), function(){   
				if($(this).prop('checked') == true)
				 {
						fri.push($(this).val()); 

				 }
				else
				 {
						fri.push(0); 

				 } 
 
			});  
 
			$.each($(".selectallsat"), function(){  
					if($(this).prop('checked') == true)
					 {
					    sat.push($(this).val()); 

					 }
					else
					 {
						sat.push(0); 

					 }            
				
			});

			$.each($(".selectallsun"), function(){     
				if($(this).prop('checked') == true)
				 {
						sun.push($(this).val()); 
						
						 
				 }
				else
				 {
						sun.push(0); 

				 }         
				 
			}); 
 
   
		  $('#assign_customer1').attr('disabled',false);  
			let formData = new FormData();
	
			formData.append("route_id", route_name); 
			formData.append("for_visit_plan", for_visit_plan);  
			formData.append("valid_from", valid_from); 
			formData.append("valid_to", valid_to); 
			formData.append("updated_id", updated_id);
			formData.append("salesarea", salesarea);
			formData.append("cust_id", cust_id);
			formData.append("cust_contact_no", cust_contact_no);
			formData.append("mon", mon);
			formData.append("tue", tue);
			formData.append("wed", wed);
			formData.append("thu", thu);
			formData.append("fri", fri);
			formData.append("sat", sat);
			formData.append("sun", sun); 
  
			$.ajaxSetup({
					headers: {
						'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
					}
				});

	       $.ajax({
		
				url:"{{route('customer_visit_plan_store')}}",    
				data: formData,
				processData: false,
				contentType: false,
				type: 'POST',
				  
		    success:function(responce)
			 {
				if(responce.status==true)
				{
						Swal.fire({
							
							icon: 'success',
							title: ''+responce.message,
							showConfirmButton: false,
							timer: 1000
							}); 

							setTimeout(function(){
								location.replace("{{ URL('customer_visit_plan_list/') }}"); 
							}, 1000);
				}
				else
				{
							Swal.fire({
							icon: 'error',
							title: ''+responce.message,
							showCancelButton: false,
							confirmButtonText: 'Ok'
							}) 
							
				}
			 
		     }
		   
	});
		  return false;
 
} 

 </script> 
 <script>
	$(document).ready(function() {

	  $("#gfg").on("keyup", function() {
		 var value = $(this).val().toLowerCase();
		 var rows = $("#data_id tr");
  
		rows.filter(function() {
		   var shouldShow = $(this).text().toLowerCase().indexOf(value) > -1;
		   $(this).toggle(shouldShow);
		});
  
		var visibleRows = rows.filter(":visible");
		$("#notFoundMessage").toggle(visibleRows.length === 0);
	  });

	});
  </script>
  