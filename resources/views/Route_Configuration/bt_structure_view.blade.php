@include('theme_layout/header')
@include('theme_layout/nav')

<div class="app-main__outer">
 <div class="app-main__inner">
  <div class="app-page-title">
   <div class="page-title-wrapper">
    <div class="page-title-heading " > 
	 <div class="page-title-icon" >
	 
		<i class="pe-7s-medal icon-gradient bg-tempting-azure"></i>
		
		
	 </div>     <!--page-title-icon--> 
	 
<style>

#chart_div td { width:16px;}
.google-visualization-orgchart-linenode  {height: 20px;}
</style>

	 <div>BT & Route Confirguration </div>
    
	</div>     <!--page-title-heading-->
    
	<div class="page-title-actions">                               
     <div class="d-inline-block dropdown">
	  <div class="page-title-actions">                                 
	   <div class="d-inline-block dropdown">
	   
		
		
	   </div>     <!--d-inline-block dropdown-->
	  </div>      <!--page-title-actions-->
	  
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
		
	   </div>     <!--dropdown-menu dropdown-menu-right-->
	  </div>     <!--d-inline-block dropdown-->
     </div>     <!--page-title-actions-->
    </div>     <!--page-title-wrapper-->
   </div>      <!--app-page-title--> 
  </div>
		
		
		
	<!-- Modal content-->
    <div class="modal-content">
    
     
	 <div class="modal-body">
	 
		<?php

		//My Code

		$table = array();
		$temp = array();
		foreach ($data_all as $row) {

		$temp[] = array($row['name'], $row['parent']);
		}

		$jsonTable = json_encode($temp);
		?>

<script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
 <script type="text/javascript">
 
	google.charts.load('current', {packages:["orgchart"]});
	google.charts.setOnLoadCallback(drawChart);

	function drawChart() {
		var data = new google.visualization.DataTable();
		data.addColumn('string', 'Name');
		data.addColumn('string', 'Manager');

		data.addRows(<?php echo $jsonTable; ?>);

		var chart = new google.visualization.OrgChart(document.getElementById('chart_div'));

		chart.draw(data, {'allowHtml':true});
	}
</script>

      <div id="chart_div" style="height: 600px;"></div>

     </div>     <!--modal-body-->
    </div>     <!--modal-content--> 	
		
		
@include('theme_layout/footer')	

