@include('theme_layout/header')
@include('theme_layout/nav')
	
 @php
 $row1 = date("d M Y", strtotime($data->fin_start_date));
 $row2 = date("d M Y", strtotime($data->fin_end_date));
 @endphp
 
 <div class="app-main__outer">
  <div class="app-main__inner">
   <div class="app-page-title">
    <div class="page-title-wrapper">
     <div class="page-title-heading">         
      
       <div>Opening Balance</div>
      </div> <!--page-title-heading-->
			  
      <div class="page-title-actions">        
       <div class="d-inline-block dropdown">
		<a id="back" href="{{route('opening_balance_list')}}" class="mt-3 btn btn-primary btn-lg text-white"> <i class="fa fa-arrow-left fa-w-20 text-white"></i> Back</a>
       </div>      
      </div>    <!--page-title-actions-->
     </div>   <!--page-title-wrapper-->
    </div>     <!--app-page-title-->        
			
    <div class="tab-content">
	 <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
	  <div class="main-card mb-3 card">
	   <div class="card-body">
	    <div class="container">			
		 <div class="form-group row">
		
		  <div class="col-md-4">
	       <div class="position-relative form-group">
	          <label class="font-weight-bold mb-2" for="invoice_date" class=""> Financal Start Date</label>
	          <input maxlength="20" name="invoice_date" id="invoice_date" value="{{$row1}}" type="text" class="form-control"  readonly>
	       </div>     <!--position-relative form-group-->
          </div>

		  <div class="col-md-4">
			<div class="position-relative form-group">
			   <label class="font-weight-bold mb-2" for="invoice_date" class="">Financal End Date</label>
			   <input maxlength="20" name="invoice_date" id="invoice_date" value="{{$row2}}" type="text" class="form-control"  readonly>
			</div>     <!--position-relative form-group-->
		   </div>
		   
		 </div>   <!--form-group row-->
					
		   	
		 <div class="panel panel-footer" style="    overflow-x: auto; width: 100%;" >	 
		 <table class="table   table-hover  table-bordered">
		  <thead>
		   <tr>

			<th style="min-width:150px; text-align: left;">GL Code</th>
			<th style="min-width:150px;text-align: left;">Company</th>
			<th style="min-width:110px; text-align: right;">NU Open Amount</th>
			<th style="min-width:150px; text-align: right;">CH Open Type</th>
			<th style="min-width:150px; text-align: left;">Created User</th>
			<th style="min-width:180px; text-align: left;">Updated User</th>
			<th style="min-width:180px; text-align: left;">Status</th>    

		   </tr>   
		  <tbody id="dynmic_row">
						    
			@foreach($get_data as $details)
								
			 <tr id="row_0">
			 <td id="mitem_0">
			 <label style="float: left;" type="text" id="get_material_0" name="material_name[]" class="lget_material font-weight-bold ml-2" value ="" required="" readonly>{{ucfirst($details->gl_name)}}
			 </label>
			</td>
			<td style="width: 15%;" id="mitem_0">
			 <label style="float: left;" type="text" id="get_material_0" name="material_name[]" class="lget_material font-weight-bold ml-2" value ="" required="" readonly>{{ucfirst($details->company_name)}} 
			 </label>
			</td>
			  
			 <td id="uitem_0" >
			  <label style="float: right;" id="uom_0" name="uom[]" class=" font-weight-bold ml-2" readonly> 
			  {{ number_format($details->nu_open_amount,2)}}
			  </label>
			 </td>
			 
			 <td id="qitem_0">
			  <label style="float: right;" readonly value=""  id="qty_0" type="text" name="quantity[]" class=" font-weight-bold ml-2 quantity" required="">{{$details->ch_open_type}}</label>
			 </td>
			 
			 <td id="pitem_0">
			  <label style="float: left;" value="" readonly id="price_0" type="text" name="price[]" class=" font-weight-bold ml-2 price">{{ucfirst($details->created_user)}} 
			  </label>
			 </td> 
							
			 <td id="ritem_0">
			  <label style="float:left;" readonly type="text" id="resion" name="resion[]" class=" font-weight-bold ml-2" required=""> 
				{{ucfirst($details->updated_user)}} 
			  </label>
			 </td>

			 <td id="ritem_0">
				<label style="float:left;" readonly type="text" id="resion" name="resion[]" class=" font-weight-bold ml-2" required=""> 
				  {{ucfirst($details->status)}} 
				</label>
			   </td>
			
			</tr>
							
			@endforeach
						
		   </tbody>
		  </thead>
		 </table>							
			</div>	
         <table class="table auto-width-table  table-bordered float-right">
		 @php
		 $space=" ";
		 @endphp
						
		</table>

	    </div>    <!--container-->
		<br> <br>
		 
       </div>   <!--card-body-->
      </div>    <!--main-card mb-3 card-->
     </div>   <!--tab-pane tabs-animation fade show active-->
    </div>   <!--tab-content-->
  </div>    <!--app-main__inner-->

@include('theme_layout/footer')

 </div>    <!--app-main__outer-->
 <script>
   var jq = $.noConflict();
   jq(document).ready(function(){
	   
	   jq("#back").click(function(){
		   window.history.back();
	   })

   })
</script> 