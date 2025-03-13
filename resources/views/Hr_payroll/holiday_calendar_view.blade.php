@include('theme_layout/header')
@include('theme_layout/nav')
	<style>
		.loadering{
			position: absolute;
			top:0px;
			right:0px;
			width:100%;
			height:100%;
			background-color:#978e8e63;
			background-size:115px;
			background-repeat:no-repeat;
			background-position:center;
			z-index:10000000;
	    }
	</style>
<div class="app-main__outer"> 
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
    <div class="page-title-heading">
     
	 <div>  
      {{ request()->route('id') ? 'Edit ' : 'Add ' }} 
	  Holiday Calendar View
  </div>
    </div>     <!--page-title-heading-->
                            
	<div class="page-title-actions"> 
     <div class="d-inline-block dropdown">
	  <a id="back" href="{{route('holiday_calendar_list')}}" class="mt-3 btn btn-primary btn-lg text-white"> 
	   <i class="fa fa-arrow-left fa-w-20 text-white">
	   </i> Back</a>
     </div>
    </div>      <!--page-title-actions-->
   </div>        <!--page-title-wrapper-->
  </div>       <!--app-page-title-->            
					 
  <div class="tab-content">
   <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
	<div class="main-card mb-3 card">
	 <div class="card-body"><h5 class="card-title"></h5> 
	 <div class="loadering" style="display: none;"></div>
	  <form class="" data-toggle="validator" name="btnsubmit" id="btnsubmit" method="post">
	  {{ csrf_field() }}
	   
	   <div class="form-group row"> 
		<div class="col-md-4">
		 <div class="position-relative form-group">
			   <label for="city" class="ml-2 font-weight-bold">Calendar Code<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label> 
			   <input class="mb-2 form-control" name="calendar_code" id="calendar_code" type="text" value="{{$result->calendar_code}}" required  readonly>
		   </div>     <!--position-relative form-group-->    
		</div>
		  
	   <div class="col-md-4">
		<div class="position-relative form-group">
		    <label  class="font-weight-bold" for="customer_type" class="">Calendar Year<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		    <input type="number" name="calendar_year" id="calendar_year" class="form-control" value="{{$result->calendar_year}}" min="1900" max="3000" required readonly>
		</div>     <!--position-relative form-group--> 
	   </div>     
  
	    <div class="col-md-4">
		 <div class="position-relative form-group">
		  <label  class="font-weight-bold" for="customer_type" class="">Status<i class="fa fa-asterisk" style="color:red; font-size: 8px; font-weight:bold;position: absolute; top:3px; margin-left: 3px; "></i></label>
		    <select class="mb-2 form-control" name="status" id="status" required disabled>
          <option></option>	
          <option value="active" @if($result->status == 'active') selected @endif> Active </option>	
          <option value="inactive" @if($result->status == 'inactive') selected @endif> Inactive </option>
        </select>	   
		  </div>     <!--position-relative form-group--> 
	    </div>  
       </div>     <!--form-group row--> 
 
		    
	   <section>
	   <div class="panel panel-footer" >

        <table class="table table-bordered" style="width:100%;">
		 <thead>
			<tr>
				<th>Holiday Code</th>
				<th>Holiday Name</th>
				<th>Holiday Day</th>
			</tr>
	     </thead>
		  <tbody id="dynmic_row">
        @foreach($details as $key=> $details_data)
          <tr id="row_0">
            <td><input class="form-control holiday_code" name="holiday_code[]" id="holiday_code_0" type="text" value="{{$details_data->holiday_code}}" readonly></td>
            <td><input class="form-control holiday_name" name="holiday_name[]" id="holiday_name_0" type="text" value="{{$details_data->holiday_name}}" readonly></td>
            <td><input class="form-control holiday_day" name="holiday_day[]" id="holiday_day_0" type="date" value="{{ $details_data->holiday_day}}" readonly></td>
          </tr>
        @endforeach
	     </tbody>
	    </table>
	 
		</div>

	   </section>

	 
	 </form> 
	      <!--row--> 
	 </div>     <!--card-body--> 
	</div>      <!--main-card mb-3 card--> 
   </div>      <!--tab-pane tabs-animation fade show active--> 
  </div>     <!--tab-content--> 
 </div>     <!--app-main__inner--> 

@include('theme_layout/footer')"
 
    

	

