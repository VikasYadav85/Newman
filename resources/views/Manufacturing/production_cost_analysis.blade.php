
@include('theme_layout/header')
@include('theme_layout/nav')

<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<div class="app-main__outer"> 
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	 
	 <div> Production Cost Analysis</div>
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
	  
        <div class="form-row mb-3">    
        <div class="col-md-4  date position-relative form-group" id="myDatepicker4">
        
        <label for="select_warehouse" class="font-weight-bold"> From Date</label>
        <input type="date" class="form-control fromdates" name="fromdate" id="fromdate" value="<?php if(isset($_GET['fromdate'])) echo $_GET['fromdate']; else echo date("Y-m-d"); ?>" autocomplete="off">
        
        </div>        <!--col-md-6  date position-relative form-group-->
        
        <div class="col-md-4  date position-relative form-group" id="myDatepicker5">
        
          <label for="select_warehouse" class="font-weight-bold "> To Date</label>
        <input type="date" class="form-control todates" name="todate"  id="todate"  value="<?php if(isset($_GET['todate'])) echo $_GET['todate']; else echo date("Y-m-d"); ?>" autocomplete="off">
        
        </div>       <!--col-md-6  date position-relative form-group-->

        <div class="col-md-4">
          <div class="position-relative form-group ">
            <label class="font-weight-bold">Material</label>
            <select class="mb-2 form-control" name="material" id="material">  
                 <option value="{{ implode(',', $material->pluck('id')->toArray()) }}">Select All</option>
                @foreach($material as $material_data) 
                  <option value="{{$material_data->id}}">{{$material_data->material_code}} - {{$material_data->material_name}}</option>
                @endforeach
            </select>
          </div>       
        </div>  

        <div class="col-md-4">
          <div class="position-relative form-group ">
            <label class="font-weight-bold">Production</label>
            <select class="mb-2 form-control" name="production" id="production">  
            <option value=""></option>
             <!-- <option value="{{ implode(',', $production->pluck('id')->toArray()) }}">Select All</option>  -->
               @foreach($production as $production_data) 
                <option value="{{$production_data->id}}">{{$production_data->production_order}} - ({{date('d-m-Y',strtotime($production_data->production_date))}})</option>
               @endforeach
            </select>
          </div>       
        </div> 

   </div><!--form-row-->

       <div class="form-row">
        <div class="col-md-12 text-center">
           <button id="submit" class="btn btn-primary mr-2 mb-2 block-element-btn-example"> Filter </button> 
         <div id="filter_loder" style="display:none;width:70px;height:80px;border:0px solid black;position:absolute;top:40%;left:40%;padding:3px;"><img src='https://www.w3schools.com/jquery/demo_wait.gif' width="64" height="64" />
         </div>  
        </div>  
       </div>
    <br> 
    
    <div class="production_cost_data" style="display:none;">
    <div class="form-row mb-3">
    <div class="col-md-12">
         <h3 style="background-color: #001b2b; color: white; text-align: center;">Production Cost </h1>
    </div>
    </div>

    <div class="form-row">
    <div class="col-md-6">
     
        <div class="row mb-3">
        <label class="col-sm-3 col-form-label">Production No.</label>
        <div class="col-sm-9">
          <input type="text" class="form-control" id="production_no" name="production_no" value="" readonly>
        </div>
      </div>

      <div class="row mb-3">
        <label class="col-sm-3 col-form-label">Production Date</label>
        <div class="col-sm-9">
          <input type="text" class="form-control" id="production_date" name="production_date" value="" readonly>
        </div>
      </div>

      <div class="row mb-3">
        <label class="col-sm-3 col-form-label">Material</label>
        <div class="col-sm-9">
          <input type="text" class="form-control" id="material_id" name="material_id" value="" readonly>
        </div>
      </div>

      <div class="row mb-3">
        <label class="col-sm-3 col-form-label">Production Cost</label>
        <div class="col-sm-9">
          <input type="text" class="form-control" id="production_cost" name="production_cost" value="" readonly>
        </div>
      </div>

      <div class="row mb-3">
        <label class="col-sm-3 col-form-label">Cost Per Unit</label>
        <div class="col-sm-9">
          <input type="text" class="form-control" id="cost_per_kg" name="cost_per_kg" value="" readonly>
        </div>
      </div>
        
    </div>

    <div class="col-md-6">
     
        <div class="row mb-3">
        <label class="col-sm-3 col-form-label">Planned Quantity</label>
        <div class="col-sm-9">
          <input type="text" class="form-control" id="planned_quantity" name="planned_quantity" value="" readonly>
        </div>
      </div>

      <div class="row mb-3">
        <label class="col-sm-3 col-form-label">Product Quantity</label>
        <div class="col-sm-9">
          <input type="text" class="form-control" id="product_quantity" name="product_quantity" value="" readonly>
        </div>
      </div>

      <div class="row mb-3">
        <label class="col-sm-3 col-form-label">Planned Damaged %</label>
        <div class="col-sm-9">
          <input type="text" class="form-control" id="planned_damaged" name="planned_damaged" value="" readonly>
        </div>
      </div>

      <div class="row mb-3">
        <label class="col-sm-3 col-form-label">Actual Damaged %</label>
        <div class="col-sm-9">
          <input type="text" class="form-control" id="actual_damaged" name="actual_damaged" value="" readonly>
        </div>
      </div>

      <div class="row mb-3">
        <label class="col-sm-3 col-form-label">Damaged Amount</label>
        <div class="col-sm-9">
          <input type="text" class="form-control" id="damage_amount" name="damage_amount" value="" readonly>
          <input type="hidden" class="form-control" id="fg_id" name="fg_id" value="" readonly> 
        </div>
      </div>  
        
    </div>

    </div>
 

        <div class="row">
         
        <div class="col-md-10" style="margin: 0px 0px 0px 73px;">
          <div class="text-md-right">
              <form action="{{ route('get_production_cost_analysis_pdf') }}" method="post">
                  {{ csrf_field() }}
                  <input autocomplete="off" name="material_name2" id="material_name2" value="" type="hidden">
                  <input autocomplete="off" name="production2" id="production2" value="" type="hidden">
                  <input autocomplete="off" name="fg2" id="fg2" value="" type="hidden">
                  <input autocomplete="off" name="from_date2" id="from_date2" value="" type="hidden">
                  <input autocomplete="off" name="to_date2" id="to_date2" value="" type="hidden">
                  <button id="pdf_id" style="display:none; margin-bottom: 10px;" class="mt-3 btn btn-success btn-lg">Export PDF</button>
              </form>
           </div>
        </div>
 
        <div class="col-md-2" style="margin: 0px 0px 0px -87px;">
          <div class="text-md-right">
            <form action="{{ route('get_production_cost_analysis_export') }}" method="post">
              {{ csrf_field() }}
              <input autocomplete="off" name="material_name1" id="material_name1" value="" type="hidden">
              <input autocomplete="off" name="production1" id="production1" value="" type="hidden">
              <input autocomplete="off" name="from_date1" id="from_date1" value="" type="hidden">
              <input autocomplete="off" name="to_date1" id="to_date1" value="" type="hidden">
              <button id="export" style="display:none; margin-bottom: 10px;" class="mt-3 btn btn-success btn-lg" >Export XLS</button>
            </form>
          </div>
        </div>
 
      </div>
  
        <div class="container" id="report_data">
        </div>
        <div class="modalpopup"> </div>
  
	   </div>      <!--card-body-->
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
          $('#material').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
          $('#production').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
           
          $("#submit").on('click',function(){
              var from_date=$('#fromdate').val();
              var to_date=$('#todate').val();
              var material=$('#material').val();
              var production=$('#production').val();
              var fg=$('#fg_id').val();
              
              var from_date1=$('#from_date1').val(from_date);
              var to_date1=$('#to_date1').val(to_date);
              var material_name1=$('#material_name1').val(material);
              var production1=$('#production1').val(production);

              var from_date2=$('#from_date2').val(from_date);
              var to_date2=$('#to_date2').val(to_date);
              var material_name2=$('#material_name2').val(material);
              var production2=$('#production2').val(production);
              var fg2=$('#fg2').val(fg);

              $('.loadering').show();
              if(material){
                get_production_cost_analysis(from_date,to_date,material,production);
                get_production_header_data(from_date,to_date,material,production);

              }
              else{
                Swal.fire({
			 
                  icon: 'warning',
                  title: 'Select Material First',
                  showConfirmButton: true,
                  timer: 4000
                });
                $('.loadering').hide();

              }
          });

          function get_production_header_data(from_date,to_date,material,production)
           {
             jq.ajax({
                url:'{{URL('get_production_header_data')}}'+'/'+from_date+'/'+to_date+'/'+material+'/'+production,
                type:'GET',
                dataType: 'json',  
                success:function(response)
                 {
                       
                     $('.loadering').hide();
                     $('.production_cost_data').show();
                     
                       if (response.productions.footer_totali !== undefined) {
                          var footer_totali1 = parseFloat(response.productions.footer_totali).toLocaleString(undefined, { minimumFractionDigits: 2 });
                          
                      } else {
                        var footer_totali1 ='';
                      }

                            var footer_totali12 = footer_totali1 ? footer_totali1 : '';

                            var material_id = (response.productions.material_code && response.productions.material_name) ? (response.productions.material_code + '-' + response.productions.material_name) : '';
                            var production_order = (response.productions.production_order) ? (response.productions.production_order) : '';
                            var production_date = (response.productions.production_date) ? (response.productions.production_date) : '';
                            var qty_to_produced = (response.productions.qty_to_produced) ? (response.productions.qty_to_produced) : '';
                            var produced_qty = (response.productions.produced_qty) ? (response.productions.produced_qty) : '';
                            var damaged_percentage = (response.productions.damaged_percentage) ? (response.productions.damaged_percentage) : '';
                            var rejected_qty = (response.productions.rejected_qty) ? (response.productions.rejected_qty) : '';
                            var actual_damaged = 100 - (produced_qty / qty_to_produced * 100);
                            var total=   (response.total) ? (response.total) : '';
                            var total_value1 = parseFloat(total).toLocaleString(
                                undefined, 
                                { minimumFractionDigits: 2 }
                                );
                            var cost_per_kg=total / produced_qty;
                            // var cost_per_kg12 = parseFloat(cost_per_kg).toLocaleString(
                            //     undefined, 
                            //     { minimumFractionDigits: 2 }
                            //     );
                            var date_parts = production_date.split('-');
                            var formatted_date = date_parts[2] + '-' + date_parts[1] + '-' + date_parts[0];
                            // var total_value1 = total.toLocaleString(
                            // undefined, 
                            // { minimumFractionDigits: 2 }
                            // );
                          	const options = { 
                              minimumFractionDigits: 2,
                              maximumFractionDigits: 2 
                            };
                            const options1 = { 
                              minimumFractionDigits: 0,
                              maximumFractionDigits: 0 
                            };
                            const formatted = Number(cost_per_kg).toLocaleString('en', options);
                            const formatted1 = Number(qty_to_produced).toLocaleString('en', options1);
                            const formatted2 = Number(produced_qty).toLocaleString('en', options1);
                            const formatted3 = Number(damaged_percentage).toLocaleString('en', options1);
                            const formatted4 = Number(actual_damaged).toLocaleString('en', options1);
                            const formatted5 = Number(rejected_qty).toLocaleString('en', options1);
                            $('#production_no').val(production_order);
                            $('#production_date').val(formatted_date);
                            $('#material_id').val(material_id);
                            $('#production_cost').val(total_value1);
                            $('#cost_per_kg').val(formatted);
                            $('#planned_quantity').val(formatted1);
                            $('#product_quantity').val(formatted2);
                            $('#planned_damaged').val(formatted3);
                            $('#actual_damaged').val(formatted4);
                            $('#damage_amount').val(formatted5);
                  
                 },
                error: function(xhr, status, error) {
                 
                    console.error(error);
                }
                });
           }

          function get_production_cost_analysis(from_date,to_date,material,production)
           {
             jq.ajax({
                url:'{{URL('get_production_cost_analysis')}}'+'/'+from_date+'/'+to_date+'/'+material+'/'+production,
                type:'GET',
                dataType: 'html',
                success:function(response)
                 {
                     $('.loadering').hide();
                     var data = jQuery.parseJSON(response);
				             $('#report_data').html(data.html);
                     if ($('#report_data table tbody tr').length > 0) {
                          jq('#export').show();
                          $('#pdf_id').show();
                      } else {
                          jq('#export').hide();
                          $('#pdf_id').hide();
                      }
                 },
                error: function(xhr, status, error) {
                 
                    console.error(error);
                }
                });
           }

           $(document).on('click', '.popup', function() {
					     var rowIndex = $(this).closest('tr').index();

                modalpopupdata(rowIndex);
                jq('#myModal_'+rowIndex+'').modal('show');

                var fg=$(this).data('fg');
                var from_date=$('#fromdate').val();
                var to_date=$('#todate').val();
                var material=$('#material').val();
                var production=$('#production').val();
                
                get_popup_data_show_overhead_cost(from_date,to_date,material,production,fg); 
                get_popup_data_show_raw_material(from_date,to_date,material,production,fg); 
                get_popup_data_show_packaging_material(from_date,to_date,material,production,fg); 
            });

            function get_popup_data_show_overhead_cost(from_date,to_date,material,production,fg)
             {
               jq.ajax({
                 url:'{{URL("get_popup_data_show_overhead_cost")}}'+'/'+from_date+'/'+to_date+'/'+material+'/'+production+'/'+fg,
                 type:'GET',
                 dataType: 'html',
                 success:function(response)
                  {
                     
                     $('.loadering').hide();
                     var data = jQuery.parseJSON(response);
				             $('#report_data1').html(data.html);
                    
                  }
               });
             }

             function get_popup_data_show_raw_material(from_date,to_date,material,production,fg)
             {
               jq.ajax({
                 url:'{{URL("get_popup_data_show_raw_material")}}'+'/'+from_date+'/'+to_date+'/'+material+'/'+production+'/'+fg,
                 type:'GET',
                 dataType: 'html',
                 success:function(response)
                  {
                     
                     $('.loadering').hide();
                     var data = jQuery.parseJSON(response);
				             $('#report_data2').html(data.html);
                    
                  }
               });
             }

             function get_popup_data_show_packaging_material(from_date,to_date,material,production,fg)
             {
               jq.ajax({
                 url:'{{URL("get_popup_data_show_packaging_material")}}'+'/'+from_date+'/'+to_date+'/'+material+'/'+production+'/'+fg,
                 type:'GET',
                 dataType: 'html',
                 success:function(response)
                  {
                     
                     $('.loadering').hide();
                     var data = jQuery.parseJSON(response);
				             $('#report_data3').html(data.html);
                    
                  }
               });
             }
           

     function modalpopupdata(rowIndex)
		  {
			 
        var modalHtml = `<div class="modal fade" id="myModal_${rowIndex}" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true"><div class="modal-dialog modal-lg modal-dialog-centered" role="document" style="box-shadow: inset 0px 0rem 0rem rgb(255 255 2);"><div class="modal-content"><div class="modal-header"><h5 class="modal-title" id="myModalLabel">Production Cost Analysis</h5>
         <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>
              <div class="modal-body" style="max-height: 400px; overflow-y: auto;">
                <ul class="nav nav-tabs" id="myTab_${rowIndex}" role="tablist">
                  <li class="nav-item">
                      <a class="nav-link active" id="tab1_${rowIndex}" data-toggle="tab" href="#tabContent1_${rowIndex}" role="tab" aria-controls="tabContent1_${rowIndex}" aria-selected="true">Overhead Cost</a>
                  </li>
                  <li class="nav-item">
                      <a class="nav-link" id="tab2_${rowIndex}" data-toggle="tab" href="#tabContent2_${rowIndex}" role="tab" aria-controls="tabContent2_${rowIndex}" aria-selected="false">Raw Material Cost</a>
                  </li>
                  <li class="nav-item">
                      <a class="nav-link" id="tab3_${rowIndex}" data-toggle="tab" href="#tabContent3_${rowIndex}" role="tab" aria-controls="tabContent3_${rowIndex}" aria-selected="false">Packaging Material Cost</a>
                  </li>
                </ul> 
                <div class="tab-content" id="myTabContent_${rowIndex}">
                  <div class="tab-pane fade show active" id="tabContent1_${rowIndex}" role="tabpanel" aria-labelledby="tab1_${rowIndex}">
                      <div class="container" id="report_data1"> </div>
                  </div>
                  <div class="tab-pane fade" id="tabContent2_${rowIndex}" role="tabpanel" aria-labelledby="tab2_${rowIndex}">
                      <div class="container" id="report_data2"></div>
                  </div>
                  <div class="tab-pane fade" id="tabContent3_${rowIndex}" role="tabpanel" aria-labelledby="tab3_${rowIndex}">
                      <div class="container" id="report_data3"></div>
                  </div>
                </div>

              </div>
             </div>
            </div>
           </div>`;
          $('.modalpopup').append(modalHtml);
 
       }
 

       });
</script>
 
<!-- CSS -->
<style>
    .btn-confirm-class {
        background-color: blue;
        color: white;
    }

    .btn-cancel-class {
        background-color: red;
        color: white;
    }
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