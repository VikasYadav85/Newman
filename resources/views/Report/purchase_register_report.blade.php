@include('theme_layout/header')
@include('theme_layout/nav')
<meta name="csrf-token" content="{{ csrf_token() }}">

<div class="app-main__outer"> 
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	   
	 <div> Purchase Report </div>
	</div>      <!--page-title-heading-->
                            
	<div class="page-title-actions">
	 <div class="d-inline-block dropdown">
	  
	 </div>      <!--d-inline-block dropdown-->
	</div>      <!--page-title-actions-->
   </div>      <!--page-title-wrapper-->
  </div>         <!--app-page-title-->         
					 
  <div class="tab-content">
   <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
	<div class="main-card mb-3 card">
	 <div class="card-body"><h5 class="card-title"></h5> 
     <div class="loadering" style="display: none;"></div>
	 
	 <!-- <form class=""> -->
		 
	  <div class="form-group row"> 	
		<div class="col-md-4"> 
		 <div class="position-relative form-group ">
		   <label class="font-weight-bold ml-2">From Date<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
			 <input type="date" class="form-control" name="from_date" id="from_date">
		 </div>       <!--position-relative form-group-->
         </div>      <!--app-main__inner-->

		 <div class="col-md-4"> 
		 <div class="position-relative form-group ">
		   <label class="font-weight-bold ml-2">To Date<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		    <input type="date" class="form-control" name="to_date" id="to_date">
			 
		 </div>       <!--position-relative form-group-->
         </div>      <!--app-main__inner-->
  
		 <div class="col-md-4"> 
		 <div class="position-relative form-group ">
		   <label class="font-weight-bold ml-2">Purchase Order<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
			 <select class="form-control" name="purchase_id" id="purchase_id">
			   <option value=""></option>
			   <option value="{{$purchase->pluck('id')->implode(',')}}">Select All</option>
			   @foreach($purchase as $purchase_data)
			     <option value="{{$purchase_data->id}}">{{$purchase_data->purchase_order_number}}</option>
               @endforeach
			 </select>
		 </div>       <!--position-relative form-group-->
         </div>      <!--app-main__inner-->
 
		</div>       
			 
			 
		 <div class="full-width-box text-center">		
			 <button id="submit" class="mt-3 btn btn-primary btn-lg btnsubmit" name="btnsubmit">Filter</button> 
			 <a href="{{route('purchase_register_report')}}" class="mt-3 btn btn-secondary ml-2  btn-lg">Reset</a>
         </div>  
		 
		 <form id="" class="" action="{{route('get_purchase_register_report_export')}}" method="post"> 
			{{ csrf_field() }}
			<input autocomplete="off" name="purchase_id1" id="purchase_id1" value="" type="hidden">
			<input autocomplete="off" name="from_date1" id="from_date1" value="" type="hidden">
			<input autocomplete="off" name="to_date1" id="to_date1" value="" type="hidden">
			 
			<button  id="export" style="display:none;  float:right; margin: 8px 54px 14px 65px;" class="mt-3 btn btn-primary btn-lg" >Export XLS</button>
		  
        </form>
		<br>
 
		 <div class="container" id="report_data" ></div>
		 <div class="modalpopup"> </div>
      
	  </div>      <!--card-body-->
     </div>      <!--main-card mb-3 card-->
    </div>      <!--tab-pane tabs-animation fade show active-->
   </div>      <!--tab-content-->
  </div>      <!--app-main__inner-->

@include('theme_layout/footer')
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
				
<script>

  var jq = $.noConflict();
  jq(document).ready(function(){
     $('#purchase_id').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
       
	  
			jq("#submit").click(function() {
				var purchase_id = $('#purchase_id').val();
				var from_date = $('#from_date').val();
				var to_date = $('#to_date').val();
				jq('#purchase_id1').val(purchase_id);
				jq('#from_date1').val(from_date);
				jq('#to_date1').val(to_date);

				if(purchase_id && from_date && to_date)
				 {
					get_report_purchase_register_data(purchase_id,from_date,to_date);
                 }else{
					Swal.fire({
			 
						icon: 'warning',
						title: 'Select Required Field',
						showConfirmButton: true,
						timer: 3000
					});
				 }
		    }); 

		function get_report_purchase_register_data(purchase_id,from_date,to_date) {
			var csrfToken = jq('meta[name="csrf-token"]').attr('content');
			jq.ajax({
				url: "{{ url('get_report_purchase_register_data') }}",
				type: "POST",
				data: { 
					purchase_id: purchase_id,
					from_date: from_date,
					to_date: to_date,
				    _token: csrfToken 
				},
				success: function(response) {
					$('#report_data').html(response.html);
					var no_data = jq('#no_data').text();
					if (no_data)
						jq('#export').hide();
					else
						jq('#export').show();
				}
			});
		}
 

		    $(document).on('click', '.popup', function() {
				 var rowIndex = $(this).closest('tr').index();
				 $('.loadering').show();
                modalpopupdata(rowIndex);
                jq('#myModal_'+rowIndex+'').modal('show');

                var purchase=$(this).data('purchase');
                var mat=$(this).data('mat');
                get_popup_purchase_register_report(purchase,mat); 
  
            });

			function get_popup_purchase_register_report(purchase,mat)
             {
               jq.ajax({
                 url:'{{URL("get_popup_purchase_register_report")}}'+'/'+purchase+'/'+mat,
                 type:'GET',
                
                 success:function(response)
                  {
				      $('.report_data12').empty();
					  
					  $('.loadering').hide();
                      $('.report_data12').html(response.html);
                    
                  }
               });
             }

 
	 function modalpopupdata(rowIndex)
	  {
			 
        var modalHtml = `<div class="modal fade" id="myModal_${rowIndex}" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true"><div class="modal-dialog modal-lg modal-dialog-centered" role="document" style="box-shadow: inset 0px 0rem 0rem rgb(255 255 2);"><div class="modal-content"><div class="modal-header"><h5 class="modal-title" id="myModalLabel">Purchase Detials</h5>
         <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>
              <div class="modal-body" style="max-height: 400px; overflow-y: auto;">
                  <div class="container report_data12" id="report_data12"> </div>
              </div>
             </div>
            </div>
           </div>`;
          $('.modalpopup').append(modalHtml);
 
       }

  });
</script>
<style>
    
    .loadering
      {
          position: absolute;
          top:0px;
          right:0px;
          width:100%;
          height:100%;
          background-color:#978e8e8c;
          background-size:115px;
          background-repeat:no-repeat;
          background-position:center;
          z-index:10000000;
          background-image: url(http://174.138.3.35/sfa_demo/public/images/logos/load.png.gif);
      }
</style>  




                

