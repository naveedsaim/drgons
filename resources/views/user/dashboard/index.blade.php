@extends('user.layouts.master')
@section('title','Dashboard')
@section ('page')
	<div class="row">

		<div class="col-xl-4 col-md-4">
			<div class="card-box">
				<h4 class="header-title mt-0 mb-4">Total Schedule</h4>

				<div class="widget-chart-1">
					<div class="widget-chart-box-1 float-left" dir="ltr">
						<input data-plugin="knob" data-width="80" data-height="80" data-fgColor="#f05050 "
							   data-bgColor="#F9B9B9" value="{{ $total->campaigns }}"
							   data-skin="tron" data-angleOffset="180" data-readOnly=true
							   data-thickness=".15"/>
					</div>
					<div class="widget-detail-1 text-right">
						<h2 class="font-weight-normal pt-2 mb-1"> {{ $total->campaigns }} </h2>
						<p class="text-muted mb-1">Total Schedule</p>
					</div>
				</div>
			</div>

		</div><!-- end col -->

		<div class="col-xl-4 col-md-4">
			<div class="card-box">
				<h4 class="header-title mt-0 mb-4">Total Contacts</h4>
				<div class="widget-chart-1">
					<div class="widget-chart-box-1 float-left" dir="ltr">
						<input data-plugin="knob" data-width="80" data-height="80" data-fgColor="#5b69bc"
								data-bgColor="#5b69bc4a" value="{{ $total->contact }}"
								data-skin="tron" data-angleOffset="180" data-readOnly=true
								data-thickness=".15"/>
					</div>
					<div class="widget-detail-1 text-right">
						<h2 class="font-weight-normal pt-2 mb-1"> {{ $total->contact }} </h2>
						<p class="text-muted mb-1">Total Contacts</p>
					</div>
				</div>
			</div>
		</div><!-- end col -->

		<div class="col-xl-4 col-md-4">
			<div class="card-box">

				<h4 class="header-title mt-0 mb-4">Total Templates</h4>

				<div class="widget-chart-1">
					<div class="widget-chart-box-1 float-left" dir="ltr">
						<input data-plugin="knob" data-width="80" data-height="80" data-fgColor="#35b8e0"
							   data-bgColor="#35b8e047" value="{{ $total->templates }}"
							   data-skin="tron" data-angleOffset="180" data-readOnly=true
							   data-thickness=".15"/>
					</div>

					<div class="widget-detail-1 text-right">
						<h2 class="font-weight-normal pt-2 mb-1"> {{ $total->templates }} </h2>
						<p class="text-muted mb-1">Total Templates</p>
					</div>
				</div>
			</div>

		</div><!-- end col -->

		{{-- <div class="col-xl-4 col-md-4">
			<div class="card-box">
				<h4 class="header-title mt-0 mb-4">Total Groups</h4>
				<div class="widget-chart-1">
					<div class="widget-chart-box-1 float-left" dir="ltr">
						<input data-plugin="knob" data-width="80" data-height="80" data-fgColor="#10c469"
							data-bgColor="#10c46933" value="{{ $total->group }}"
							data-skin="tron" data-angleOffset="180" data-readOnly=true
							data-thickness=".15"/>
					</div>
					<div class="widget-detail-1 text-right">
						<h2 class="font-weight-normal pt-2 mb-1"> {{ $total->group }} </h2>
						<p class="text-muted mb-1">Total Groups</p>
					</div>
				</div>
			</div>
		</div><!-- end col --> --}}
		
		

		

	</div>
@endsection