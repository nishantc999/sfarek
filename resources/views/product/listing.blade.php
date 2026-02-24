@extends('layouts.app')

@section('content')
<div class="container"><div class="row">
@include('partials.product_card', ['img'=>'1','title'=>'Single Spindle SMPS Machine','route_name'=>'single_spindle_smps_machine','short'=>'High-precision Single Spindle SMPS Machine suitable for industrial winding applications.'])
@include('partials.product_card', ['img'=>'2','title'=>'Double Spindle Winding Machine','route_name'=>'double_spindle_winding_machine','short'=>'High-precision Double Spindle Winding Machine suitable for industrial winding applications.'])
@include('partials.product_card', ['img'=>'3','title'=>'SMPS Coil Winding Machine','route_name'=>'smps_coil_winding_machine','short'=>'High-precision SMPS Coil Winding Machine suitable for industrial winding applications.'])
@include('partials.product_card', ['img'=>'4','title'=>'Linear Coil Winding Machine','route_name'=>'linear_coil_winding_machine','short'=>'High-precision Linear Coil Winding Machine suitable for industrial winding applications.'])
@include('partials.product_card', ['img'=>'5','title'=>'Coil & Core Taping Machine','route_name'=>'coil_core_taping_machine','short'=>'High-precision Coil & Core Taping Machine suitable for industrial winding applications.'])
@include('partials.product_card', ['img'=>'6','title'=>'Angular Soldering Machine','route_name'=>'angular_soldering_machine','short'=>'High-precision Angular Soldering Machine suitable for industrial winding applications.'])
@include('partials.product_card', ['img'=>'7','title'=>'Solder Pot','route_name'=>'solder_pot','short'=>'High-precision Solder Pot suitable for industrial winding applications.'])
@include('partials.product_card', ['img'=>'8','title'=>'Sleeve Cutting Machine','route_name'=>'sleeve_cutting_machine','short'=>'High-precision Sleeve Cutting Machine suitable for industrial winding applications.'])
@include('partials.product_card', ['img'=>'9','title'=>'Transformer Sleeve Inserting Machine','route_name'=>'transformer_sleeve_inserting_machine','short'=>'High-precision Transformer Sleeve Inserting Machine suitable for industrial winding applications.'])
@include('partials.product_card', ['img'=>'10','title'=>'Wire Tensioner Suitable','route_name'=>'wire_tensioner_suitable','short'=>'High-precision Wire Tensioner Suitable suitable for industrial winding applications.'])
@include('partials.product_card', ['img'=>'11','title'=>'Wire Tensioner Magnetic','route_name'=>'wire_tensioner_magnetic','short'=>'High-precision Wire Tensioner Magnetic suitable for industrial winding applications.'])
</div></div>
@endsection