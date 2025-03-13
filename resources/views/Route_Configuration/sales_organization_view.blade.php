@include('theme_layout/header')
@include('theme_layout/nav')

<div class="app-main__outer">
 <div class="app-main__inner">
  <div class="app-page-title" style=" padding: 30px;
    margin: -30px -30px 0px;
    position: relative;
">
   <div class="page-title-wrapper">
    <div class="page-title-heading">
	 <div class="page-title-icon">
	 
		<i class="pe-7s-medal icon-gradient bg-tempting-azure">
		</i>
		
	 </div>     <!--page-title-icon-->
	 
<style>

#chart_div td { width:25px;}
.google-visualization-orgchart-linenode  {height:22px;} 
</style>

	 <div>Sales Organization 
		                                   
		                              
	 </div>
    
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

<style>

.google-visualization-orgchart-node {
	text-align: center;
    vertical-align: middle;
    font-family: arial,helvetica;
    cursor: default;
    border: 2px solid #3f6ad8;
	font-size: 15px;
	color: #fff;
    -moz-border-radius: 3px;
    -webkit-border-radius: 3px;
    -webkit-box-shadow: rgb(0 0 0 / 50%) 2px 2px 2px;
    -moz-box-shadow: rgba(0, 0, 0, 0.5) 2px 2px 2px;
    background-color: #3f6ad8;
    background: -webkit-gradient(linear, left top, left bottom, from(#3f6ad8), to(#3f6ad8));
}
</style>

      <div id="chart_div" style="height: 500px;"></div>

     </div>     <!--modal-body-->
    </div>     <!--modal-content--> 	
		
		
@include('theme_layout/footer')	

