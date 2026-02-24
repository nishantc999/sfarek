<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ProductController;

Route::get('/',[HomeController::class, 'index'])->name('home');
Route::get('/about-us',[HomeController::class, 'about'])->name('about');
Route::get('/contact-us',[HomeController::class, 'contact'])->name('contact');
Route::post('/request-quote',[ContactController::class, 'quote_submit'])->name('quote.submit');
Route::post('/subscribe', [ContactController::class, 'subscribe_submit'])->name('subscribe.submit');
Route::post('/contact/submit', [ContactController::class, 'quote_submit'])->name('contact.submit');
// Route::get('/faq',[HomeController::class, 'faq'])->name('faq');
Route::get('/gallery',[HomeController::class, 'gallery'])->name('gallery');
// Route::get('/event',[HomeController::class, 'event'])->name('event');
Route::get('/products',[ProductController::class, 'products'])->name('products');
// products 

Route::get('/product/modular-switches', [ProductController::class, 'modular_switches'])->name('modular_switches');
Route::get('/product/sockets', [ProductController::class, 'sockets'])->name('sockets');

Route::get('/product/ancillaries-1-module', [ProductController::class, 'ancillaries_1_module'])->name('ancillaries_1_module');
Route::get('/product/2-module-switches', [ProductController::class, 'module_2_switches'])->name('module_2_switches');
Route::get('/product/ancillaries-2-module', [ProductController::class, 'ancillaries_2_module'])->name('ancillaries_2_module');
Route::get('/product/dimmers-regulators', [ProductController::class, 'dimmers_regulators'])->name('dimmers_regulators');
Route::get('/product/foot-lights', [ProductController::class, 'foot_lights'])->name('foot_lights');
Route::get('/product/mcb', [ProductController::class, 'mcb'])->name('mcb');
Route::get('/product/switch-socket-plates', [ProductController::class, 'switch_socket_plates'])->name('switch_socket_plates');
Route::get('/product/surface-switches', [ProductController::class, 'SurfaceSwitches'])->name('surface_switches');
Route::get('/product/surface-sockets', [ProductController::class, 'surface_sockets'])->name('surface_sockets');
Route::get('/product/surface-switch-socket-combined', [ProductController::class, 'SurfaceSwitchSocketCombined'])->name('surface_switch_socket_combined');
Route::get('/product/surface-dimmer-regulator', [ProductController::class, 'surface_dimmer_regulator'])->name('surface_dimmer_regulator');
Route::get('/product/surface-indicator', [ProductController::class, 'surface_indicator'])->name('surface_indicator');
Route::get('/product/electrical-holders', [ProductController::class, 'electrical_holders'])->name('electrical_holders');
Route::get('/product/bed-switches', [ProductController::class, 'bed_switches'])->name('bed_switches');
Route::get('/product/plug-tops', [ProductController::class, 'plug_tops'])->name('plug_tops');
Route::get('/product/multi-plugs', [ProductController::class, 'multi_plugs'])->name('multi_plugs');
// Route::get('/product/multi-plugs', [ProductController::class, 'multi_plugs'])->name('multi_plugs');
Route::get('/product/extension-power-strip', [ProductController::class, 'extension_power_strip'])->name('extension_power_strip');
Route::get('/product/door-bells', [ProductController::class, 'door_bells'])->name('door_bells');
Route::get('/product/mcb-boxes', [ProductController::class, 'mcb_boxes'])->name('mcb_boxes');
Route::get('/product/mcb-rccb', [ProductController::class, 'mcb_devices'])->name('mcb_devices');
Route::get('/product/ss-combined-with-box', [ProductController::class, 'ss_combined_with_box'])->name('ss_combined_with_box');
Route::get('/product/led-lights', [ProductController::class, 'led_lights'])->name('led_lights');
Route::get('/product/modular-gang-box', [ProductController::class, 'modular_gang_box'])->name('modular_gang_box');
Route::get('/product/modular-junction-boxes', [ProductController::class, 'modular_junction_boxes'])->name('modular_junction_boxes');
Route::get('/product/iron-press', [ProductController::class, 'iron_press'])->name('iron_press');


Route::get('/accessories', [ProductController::class, 'accessories'])->name('accessories');






// old 

Route::get('/privacy-policy',[ProductController::class, 'privacy'])->name('privacy');

