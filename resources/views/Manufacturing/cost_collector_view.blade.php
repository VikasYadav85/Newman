@include('theme_layout/header')
@include('theme_layout/nav')
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<div class="app-main__outer"> 
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
	<div class="page-title-heading">
	 
	 <div>  
		 
			View Cost Collector
	 </div>
	</div>      <!--page-title-heading-->
                                  
	<div class="page-title-actions">
	 <div class="d-inline-block dropdown">
	 
     <a href="{{route('cost_collector_list')}}" class="mt-3 btn btn-primary btn-lg text-white">
		  <i class="fa fa-arrow-left fa-w-20"></i> Back</a>
	  
	 </div>      <!--d-inline-block dropdown-->
	</div>      <!--page-title-actions-->
   </div>      <!--page-title-wrapper-->
  </div>         <!--app-page-title-->         
					 
  <div class="tab-content">
   <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
	<div class="main-card mb-3 card">
	 <div class="card-body"><h5 class="card-title"></h5> 
	 
	   <form id="closeForm_save" >
		   {{ csrf_field() }}
        <div class="form-row mb-3">    
           
         <div class="col-md-4">
          <div class="position-relative form-group">
           <label for="asset_c" class="ml-2 font-weight-bold">Production Order</label>
           <select class="form-control" name="production_order" id="production_order" disabled>
              <option value=""></option>
              @foreach($production as $production_data)
              <option {{ isset($cost_collection->production_order) && $cost_collection->production_order == $production_data->id ? 'selected' : '' }} value="{{$production_data->id}}">{{$production_data->production_order}}</option>
              @endforeach
                </select>
          </div>
         </div>

         <div class="col-md-4">
          <div class="position-relative form-group">
              <label for="asset_c" class="ml-2 font-weight-bold">Production Date</label>
              <input autocomplete="off"  type="date" id="production_date" name="production_date" class="form-control" value="{{$cost_collection->production_date}}" readonly>

          </div>
         </div>

         <div class="col-md-4">
          <div class="position-relative form-group">
          <label class="font-weight-bold ml-2" >Material </label>
			    <input autocomplete="off"  type="text" id="material_id" name="material_id" class="form-control" value="{{$cost_collection->material}}" readonly>
 
          </div>
         </div>

         <div class="col-md-4">
          <div class="position-relative form-group">
          <label  class="font-weight-bold" >Routing </label>
            <select class="mb-2 form-control " name="routing_id" id="routing_id" disabled>  
              <option value=""></option>
                @foreach($routing as $routing_data)
                <option {{ isset($cost_collection->routing) && $cost_collection->routing == $routing_data->id ? 'selected' : '' }} value="{{$routing_data->id}}">{{$routing_data->routing_code}} - {{$routing_data->routing_name}}</option>
                @endforeach
            </select>
          </div>
         </div>
 
        </div><!--form-row-->
 
        <div class="container" id="half_table">
         <table class="table table-bordered">   
          <thead>
            <tr>
                <th style="width:14%;">Operation</th>
                <th style="width:50%;">Overhead</th>
                <th style="width:12%;">Quantity</th>
                <th style="width:10%;">Price</th>
                <th style="width:17%;" >Total</th>
                
            </tr>
          </thead>
          <tbody>
           @foreach($cost_collection_details as $cost_collection_details_data)
            <tr>
              <td>
              <input class="form-control salary_type" name="salary_type[]" id="salary_type_" type="text" value="{{$cost_collection_details_data->routing}}" readonly>

              </td>
              <td>
               <input class="form-control salary_type" name="salary_type[]" id="salary_type_" type="text" value="{{$cost_collection_details_data->item_description}}" readonly>

              </td>
              <td>
               <input class="form-control" name="amount[]" id="amount_" type="text" value="{{$cost_collection_details_data->quantity}}" readonly>

              </td>
              <td>
               <input class="form-control" name="amount[]" id="amount_" type="text" value="{{number_format($cost_collection_details_data->price,2)}}" readonly>

              </td>
              <td>
               <input style="text-align:right !important;" class="form-control" name="amount[]" id="amount_" type="text" value="{{number_format($cost_collection_details_data->total,2)}}" readonly>

              </td>
            </tr>
           @endforeach

           <div class="full-width-box">
    
          <table class="table  table-bordered float-right auto-width-table">
        
        @php
        $space=" ";
        @endphp
          <tr>
            <td  class="bg-faded">
            <strong class="float-left">Total Amount:{{$space}}</strong>
            </td>
            <td id="" class="font-weight-bold">  
            <span  class="font-weight-bold ml-1 float-right" id="footer_total">{{number_format($cost_collection->footer_totali,2)}}</span>
            <input autocomplete="off" value="" id="footer_totali" type="hidden" name="footer_totali" class="form-control">

            </td> 
        
          </tbody>
         </table>
         </div>
        </form>
 
	   </div>      <!--card-body-->
    </div>      <!--main-card mb-3 card-->
   </div>      <!--tab-pane tabs-animation fade show active-->
  </div>      <!--tab-content-->
 </div>      <!--app-main__inner-->
 @include('theme_layout/footer')
 