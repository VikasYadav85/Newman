@include('theme_layout/header')
@include('theme_layout/nav')
 <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<link href="path-to-sumoselect/sumoselect.min.css" rel="stylesheet">
<script src="path-to-sumoselect/jquery.sumoselect.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-timepicker/1.11.16/jquery.timepicker.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-timepicker/1.11.16/jquery.timepicker.min.js"></script>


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
          <div>
          Batch Setup       
		  @php 
		    $year='';
		    $month='';
		    $performance_chart='';
			$i = 0;
			 
          @endphp
        @if(request()->route('all_route'))  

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
    

   <form id="form" class="" onsubmit="return checkForm(this);" action="{{ route('batch_setup_save') }}" method="post" enctype="multipart/form-data">
			{{ csrf_field() }}
    <div class="form-row">
     <div class="col-md-4">
       <div class="position-relative form-group"><label for="year" class="font-weight-bold mb-2">Material Type</label>

		 <select class="mb-2 form-control materealtype" name="materealtype" id="materealtype" style="appearance: none;" disabled>
             <option>Please Select</option>
             @foreach($get_data as $get_datas)
             <option {{$get_datas->id==$data->mat_type ? 'selected':''}} value="{{$get_datas->id}}">{{$get_datas->material_code}}-{{$get_datas->type}}</option>
          @endforeach
			  </select>   
	   </div>          
     </div>
			 <!---->								
    <div class="col-md-4">
      <div class="position-relative form-group">
         <label for="select_warehouse" class="font-weight-bold mb-2">Numeric/Alphanumeric</label> 
		 <select class="mb-2 form-control" name="alphanumeric" id="Numeric" style="appearance: none;" disabled>

              <option>Please Select</option>
              <option {{'numeric'==$data->batch_type ? 'selected':''}} value='numeric'>Numeric</option>
				        <option {{'Alphanumeric'==$data->batch_type ? 'selected':''}} value="Alphanumeric">Alphanumeric</option>

	    </select>  


	      </div> 
	      </div>
     </div>
        
<div id="carouselExampleControls" class="carousel" data-interval="false">     
  @php $j=0; @endphp
  <div class="carousel-inner"> 
  
  


  </div>
 </div>
 <br></br>
 <div class="overflow-visible overflow-x-auto" >
		 {{--  id="data-table  --}}
        <table class="table table-bordered data-table" id="myTable" style="width:100% !important;">
          <thead>
            <tr>
              <th style="width:50px;">Particular</th>
              <th style="width:80px;">Input Field</th>
              
              <th style="width:50px;">Status</th>
             </tr>
           </thead>
           <tbody>  
            @foreach ($detailsdata as $detailsdatas)
                
       @if($detailsdatas->particulars == 1)
            <tr>
              <td><h4 style="text-align: left;">Batch Number</h4></td>
              <td><h4 style="text-align: left;">{{ $detailsdatas->batch_input_field }}</h4></td>
              @if($detailsdatas->status == 'active')
              <td><h4 style="text-align: left;">Active</h4></td>
              @else
              <td><h4 style="text-align: left;">Inactive</h4></td>
               @endif 
             
            </tr>
           @endif
           @if($detailsdatas->particulars == 2)
           <tr>
             <td><h4 style="text-align: left;">Manufacturing Date</h4></td>
             <td><h4 style="text-align: left;">{{ $detailsdatas->batch_input_field }}</h4></td>
            @if($detailsdatas->status == 'active')
              <td><h4 style="text-align: left;">Active</h4></td>
              @else
              <td><h4 style="text-align: left;">Inactive</h4></td>
               @endif
           </tr>
          @endif
          @if($detailsdatas->particulars == 3)
          <tr>
            <td><h4 style="text-align: left;">Manufacturing Time</h4></td>
            <td><h4 style="text-align: left;">{{ $detailsdatas->batch_input_field }}</h4></td>
           @if($detailsdatas->status == 'active')
              <td><h4 style="text-align: left;">Active</h4></td>
              @else
              <td><h4 style="text-align: left;">Inactive</h4></td>
               @endif
          </tr>
         @endif
         @if($detailsdatas->particulars == 4)
         <tr>
           <td><h4 style="text-align: left;">Expiry Date</h4></td>
           <td><h4 style="text-align: left;">{{ $detailsdatas->batch_input_field }}</h4></td>
          @if($detailsdatas->status == 'active')
              <td><h4 style="text-align: left;">Active</h4></td>
              @else
              <td><h4 style="text-align: left;">Inactive</h4></td>
               @endif
         </tr>
        @endif
        @if($detailsdatas->particulars == 5)
        <tr>
          <td><h4 style="text-align: left;">Supplier Batch Number</h4></td>
          <td><h4 style="text-align: left;">{{ $detailsdatas->batch_input_field }}</h4></td>
         @if($detailsdatas->status == 'active')
              <td><h4 style="text-align: left;">Active</h4></td>
              @else
              <td><h4 style="text-align: left;">Inactive</h4></td>
               @endif
        </tr>
       @endif
            @endforeach
           </tbody>
             </table>
      {{--  <button id="add-row">Add Row</button>  --}}

	</div>
   

</form>
</div> 
</div> 
     
</div> 
  
@include('theme_layout/footer')	   

</div>

<script src="{{ asset('public/js/batch_setup.js') }}"></script>


<script>

  $('.materealtype').SumoSelect({ selectAll:true,search: true,triggerChangeCombined : true});
  
      @if(request()->route('id'))
        document.getElementById("Numeric").style.pointerEvents = "none";
        document.getElementById("materealtype").style.pointerEvents = "none";
      @endif
</script>


	
    			