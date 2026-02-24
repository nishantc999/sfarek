<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{

    public function products()
    {
        return view('pages.products');
    }
    public function modular_switches()
    {
        return view('product.modular_switches');
    } 
    
    public function sockets()
{
    return view('product.sockets');
}

    public function ancillaries_1_module(){ return view('product.ancillaries_1_module'); }
    public function module_2_switches(){ return view('product.module_2_switches'); }
    public function ancillaries_2_module(){ return view('product.ancillaries_2_module'); }
    public function dimmers_regulators(){ return view('product.dimmers_regulators'); }
    public function foot_lights(){ return view('product.foot_lights'); }
    public function mcb(){ return view('product.mcb'); }
    public function switch_socket_plates(){ return view('product.switch_socket_plates'); }
    public function SurfaceSwitches(){ return view('product.SurfaceSwitches'); }
    public function surface_sockets(){ return view('product.surface_sockets'); }
    public function SurfaceSwitchSocketCombined(){ return view('product.SurfaceSwitchSocketCombined'); }
    public function surface_dimmer_regulator(){ return view('product.surface_dimmer_regulator'); }
    public function surface_indicator(){ return view('product.surface_indicator'); }
    public function electrical_holders(){ return view('product.electrical_holders'); }
    public function bed_switches(){ return view('product.bed_switches'); }
    public function plug_tops(){ return view('product.plug_tops'); }
    public function multi_plugs(){ return view('product.multi_plugs'); }
    public function extension_power_strip(){ return view('product.extension_power_strip'); }
    public function door_bells(){ return view('product.door_bells'); }
    public function mcb_boxes(){ return view('product.mcb_boxes'); }
    public function mcb_devices(){ return view('product.mcb_devices'); }
    public function ss_combined_with_box(){ return view('product.ss_combined_with_box'); }
    public function led_lights(){ return view('product.led_lights'); }
    public function modular_gang_box(){ return view('product.modular_gang_box'); }
    public function modular_junction_boxes(){ return view('product.modular_junction_boxes'); }
    public function iron_press(){ return view('product.iron_press'); }



    public function accessories()
    {
        return view('product.accessories');
    }

    // old 
    
    public function privacy()
    {
        return view('pages.privacy_policy');
    }





}
