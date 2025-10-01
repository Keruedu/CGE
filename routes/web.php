<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
Route::prefix('web-admin')->group(function () {
	Route::get('login', 'Admin\AuthController@getLogin')->name('admin.getLogin');
	Route::post('login', 'Admin\AuthController@postLogin')->name('admin.postLogin');
	Route::post('logout', 'Admin\Admin_Controller@postLogout')->name('admin.postLogout');
	Route::get('', 'Admin\DashboardController@index')->name('admin.dashboard');
	Route::get('log-trans', 'Admin\Admin_Controller@log_trans')->name('admin.log_trans');

    Route::prefix('menu')->group(function () {
    	Route::get('','Admin\Menu_Controller@list')->name('admin.menu.index');
	    Route::get('create','Admin\Menu_Controller@create')->name('admin.menu.create');
	    Route::post('create','Admin\Menu_Controller@store')->name('admin.menu.store');
	    Route::get('edit/{id}','Admin\Menu_Controller@edit')->name('admin.menu.edit');
	    Route::post('edit/{id}','Admin\Menu_Controller@update')->name('admin.menu.update');
	    Route::get('delete/{id}','Admin\Menu_Controller@delete')->name('admin.menu.delete');
	    Route::post('change-status/{id}','Admin\Menu_Controller@ajax_update_status')->name('admin.menu.ajax_update_status');
	    Route::post('change-sort/{id}','Admin\Menu_Controller@ajax_update_sort')->name('admin.menu.ajax_update_sort');
	    Route::get('get_list_item/{type}','Admin\Menu_Controller@get_list_item')->name('admin.menu.ajax_get_list_item');
	    Route::get('get_list_item_selected/{id}/{type}/{slug}','Admin\Menu_Controller@get_list_item_selected')->name('admin.menu.ajax_get_list_item_selected');
    });
	Route::prefix('admin')->group(function () {
		Route::get('','Admin\Admin_Controller@index')->name('admin.index');
		Route::get('create','Admin\Admin_Controller@create_data')->name('admin.create');
		Route::post('create','Admin\Admin_Controller@store_data')->name('admin.store');
		Route::get('{id}/edit','Admin\Admin_Controller@edit_data')->name('admin.edit');
		Route::post('{id}/update','Admin\Admin_Controller@update_data')->name('admin.update');
		Route::get('{id}/delete','Admin\Admin_Controller@delete_data')->name('admin.delete');
		Route::post('{id}/ajax-update-status','Admin\Admin_Controller@ajax_update_status')->name('admin.ajax_update_status');
	});
	Route::prefix('user')->group(function () {
		Route::get('','Admin\User_Controller@index')->name('admin.user.index');
		Route::get('create','Admin\User_Controller@create_data')->name('admin.user.create');
		Route::post('create','Admin\User_Controller@store_data')->name('admin.user.store');
		Route::get('{id}/edit','Admin\User_Controller@edit_data')->name('admin.user.edit');
		Route::post('{id}/update','Admin\User_Controller@update_data')->name('admin.user.update');
		Route::get('{id}/delete','Admin\User_Controller@delete_data')->name('admin.user.delete');
		Route::post('{id}/ajax-update-status','Admin\User_Controller@ajax_update_status')->name('admin.user.ajax_update_status');
	});
	Route::prefix('cat-post')->group(function () {
		Route::get('','Admin\Cat_Post_Controller@list')->name('admin.cat-post.index');
	    Route::get('create','Admin\Cat_Post_Controller@create')->name('admin.cat-post.create');
	    Route::post('create','Admin\Cat_Post_Controller@store')->name('admin.cat-post.store');
	    Route::get('edit/{id}','Admin\Cat_Post_Controller@edit')->name('admin.cat-post.edit');
	    Route::post('edit/{id}','Admin\Cat_Post_Controller@update')->name('admin.cat-post.update');
	    Route::get('delete/{id}','Admin\Cat_Post_Controller@delete')->name('admin.cat-post.delete');
	    Route::post('change-status/{id}','Admin\Cat_Post_Controller@ajax_update_status')->name('admin.cat-post.ajax_update_status');
	    Route::post('change-sort/{id}','Admin\Cat_Post_Controller@ajax_update_sort')->name('admin.cat-post.ajax_update_sort');
	    Route::get('get_list_item/{type}','Admin\Cat_Post_Controller@get_list_item')->name('admin.cat-post.ajax_get_list_item');
	    Route::get('get_list_item_selected/{id}/{type}/{slug}','Admin\Cat_Post_Controller@get_list_item_selected')->name('admin.cat-post.ajax_get_list_item_selected');
	});
	Route::prefix('post')->group(function () {
		Route::get('','Admin\Post_Controller@index')->name('admin.post.index');
		Route::get('create','Admin\Post_Controller@create_data')->name('admin.post.create');
		Route::post('create','Admin\Post_Controller@store_data')->name('admin.post.store');
		Route::get('{id}/edit','Admin\Post_Controller@edit_data')->name('admin.post.edit');
		Route::post('{id}/update','Admin\Post_Controller@update_data')->name('admin.post.update');
		Route::get('{id}/delete','Admin\Post_Controller@delete_data')->name('admin.post.delete');
		Route::post('{id}/ajax-update-status','Admin\Post_Controller@ajax_update_status')->name('admin.post.ajax_update_status');
	});
	Route::prefix('page')->group(function () {
		Route::get('','Admin\Page_Controller@index')->name('admin.page.index');
		Route::get('create','Admin\Page_Controller@create_data')->name('admin.page.create');
		Route::post('create','Admin\Page_Controller@store_data')->name('admin.page.store');
		Route::get('{id}/edit','Admin\Page_Controller@edit_data')->name('admin.page.edit');
		Route::post('{id}/update','Admin\Page_Controller@update_data')->name('admin.page.update');
		Route::get('{id}/delete','Admin\Page_Controller@delete_data')->name('admin.page.delete');
		Route::post('{id}/ajax-update-status','Admin\Page_Controller@ajax_update_status')->name('admin.page.ajax_update_status');
	});
	Route::prefix('contact')->group(function () {
		Route::get('','Admin\Contact_Controller@index')->name('admin.contact.index');
		Route::get('{id}/delete','Admin\Contact_Controller@delete_data')->name('admin.contact.delete');
		Route::get('{id}/edit','Admin\Contact_Controller@edit_data')->name('admin.contact.edit');
		Route::post('{id}/update','Admin\Contact_Controller@update_data')->name('admin.contact.update');
	});
    Route::prefix('meta')->group(function () {
        Route::get('', [App\Http\Controllers\Admin\MetaController::class, 'index'])->name('admin.meta.index');
        Route::get('{id}/edit', [App\Http\Controllers\Admin\MetaController::class, 'edit'])->name('admin.meta.edit');
        Route::post('{id}/update', [App\Http\Controllers\Admin\MetaController::class, 'update'])->name('admin.meta.update');
    });
	Route::prefix('config')->group(function () {
		Route::get('','Admin\Config_Controller@index')->name('admin.config.index');
		Route::get('create','Admin\Config_Controller@create_data')->name('admin.config.create');
		Route::post('create','Admin\Config_Controller@store_data')->name('admin.config.store');
		Route::get('{id}/edit','Admin\Config_Controller@edit_data')->name('admin.config.edit');
		Route::post('{id}/update','Admin\Config_Controller@update_data')->name('admin.config.update');
		Route::get('{id}/delete','Admin\Config_Controller@delete_data')->name('admin.config.delete');
		Route::post('{id}/ajax-update-status','Admin\Config_Controller@ajax_update_status')->name('admin.config.ajax_update_status');
	});
	Route::prefix('cat-product')->group(function () {
		Route::get('','Admin\Cat_Product_Controller@list')->name('admin.cat-product.index');
	    Route::get('create','Admin\Cat_Product_Controller@create')->name('admin.cat-product.create');
	    Route::post('create','Admin\Cat_Product_Controller@store')->name('admin.cat-product.store');
	    Route::get('edit/{id}','Admin\Cat_Product_Controller@edit')->name('admin.cat-product.edit');
	    Route::post('edit/{id}','Admin\Cat_Product_Controller@update')->name('admin.cat-product.update');
	    Route::get('delete/{id}','Admin\Cat_Product_Controller@delete')->name('admin.cat-product.delete');
	    Route::post('change-status/{id}','Admin\Cat_Product_Controller@ajax_update_status')->name('admin.cat-product.ajax_update_status');
	    Route::post('change-sort/{id}','Admin\Cat_Product_Controller@ajax_update_sort')->name('admin.cat-product.ajax_update_sort');
	    Route::get('get_list_item/{type}','Admin\Cat_Product_Controller@get_list_item')->name('admin.cat-product.ajax_get_list_item');
	    Route::get('get_list_item_selected/{id}/{type}/{slug}','Admin\Cat_Product_Controller@get_list_item_selected')->name('admin.cat-product.ajax_get_list_item_selected');
	});
	Route::prefix('product')->group(function () {
		Route::get('','Admin\Product_Controller@index')->name('admin.product.index');
		Route::get('create','Admin\Product_Controller@create_data')->name('admin.product.create');
		Route::post('create','Admin\Product_Controller@store_data')->name('admin.product.store');
		Route::get('{id}/edit','Admin\Product_Controller@edit_data')->name('admin.product.edit');
		Route::post('{id}/update','Admin\Product_Controller@update_data')->name('admin.product.update');
		Route::get('{id}/delete','Admin\Product_Controller@delete_data')->name('admin.product.delete');
		Route::post('{id}/ajax-update-status','Admin\Product_Controller@ajax_update_status')->name('admin.product.ajax_update_status');

		Route::get('image-gallery', 'Admin\Product_Controller@index_image_gallery');
		Route::post('image-gallery', 'Admin\Product_Controller@upload_image_gallery')->name('upload-image-gallery');
		Route::post('image-gallery/{id_photo}/delete', 'Admin\Product_Controller@destroy_image_gallery')->name('delete-image-gallery');
	});
	Route::prefix('{id_product}/product-variant')->group(function () {
		Route::get('','Admin\Product_Variant_Controller@index')->name('admin.product-variant.index');
		Route::get('/create','Admin\Product_Variant_Controller@create_data')->name('admin.product-variant.create');
		Route::post('create','Admin\Product_Variant_Controller@store_data')->name('admin.product-variant.store');
		Route::get('{id}/edit','Admin\Product_Variant_Controller@edit_data')->name('admin.product-variant.edit');
		Route::post('{id}/update','Admin\Product_Variant_Controller@update_data')->name('admin.product-variant.update');
		Route::get('{id}/delete','Admin\Product_Variant_Controller@delete_data')->name('admin.product-variant.delete');
		Route::post('{id}/ajax-update-status','Admin\Product_Variant_Controller@ajax_update_status')->name('admin.product-variant.ajax_update_status');
		Route::post('change-sort/{id}','Admin\Product_Variant_Controller@ajax_update_sort')->name('admin.product-variant.ajax_update_sort');
		Route::post('update-size/{id_child}','Admin\Product_Variant_Controller@update_size')->name('admin.product-variant.update_size');

		Route::get('image-gallery', 'Admin\Product_Variant_Controller@index_image_gallery');
		Route::post('image-gallery', 'Admin\Product_Variant_Controller@upload_image_gallery')->name('upload-image-gallery');
		Route::post('image-gallery/{id_photo}/delete', 'Admin\Product_Variant_Controller@destroy_image_gallery')->name('delete-image-gallery');
	});
	Route::prefix('cart-product')->group(function () {
		Route::get('','Admin\Cart_Controller@index')->name('admin.cart-product.index');
		Route::get('create','Admin\Cart_Controller@create_data')->name('admin.cart-product.create');
		Route::post('create','Admin\Cart_Controller@store_data')->name('admin.cart-product.store');
		Route::get('{id}/edit','Admin\Cart_Controller@edit_data')->name('admin.cart-product.edit');
		Route::post('{id}/update','Admin\Cart_Controller@update_data')->name('admin.cart-product.update');
		Route::get('{id}/delete','Admin\Cart_Controller@delete_data')->name('admin.cart-product.delete');
	});
	Route::prefix('danhsach-thuoctinh')->group(function () {
		Route::get('','Admin\ThuoctinhController@index')->name('admin.danhsach-thuoctinh.index');
		Route::get('create','Admin\ThuoctinhController@create_data')->name('admin.danhsach-thuoctinh.create');
		Route::post('create','Admin\ThuoctinhController@store_data')->name('admin.danhsach-thuoctinh.store');
		Route::get('{id}/edit','Admin\ThuoctinhController@edit_data')->name('admin.danhsach-thuoctinh.edit');
		Route::post('{id}/update','Admin\ThuoctinhController@update_data')->name('admin.danhsach-thuoctinh.update');
		Route::get('{id}/delete','Admin\ThuoctinhController@delete_data')->name('admin.danhsach-thuoctinh.delete');
		Route::post('{id}/ajax-update-status','Admin\ThuoctinhController@ajax_update_status')->name('admin.danhsach-thuoctinh.ajax_update_status');
		Route::post('change-sort/{id}','Admin\ThuoctinhController@ajax_update_sort')->name('admin.danhsach-thuoctinh.ajax_update_sort');
	});
	Route::prefix('giatri-thuoctinh')->group(function () {
		Route::get('','Admin\GiatriThuoctinhController@index')->name('admin.giatri-thuoctinh.index');
		Route::get('create','Admin\GiatriThuoctinhController@create_data')->name('admin.giatri-thuoctinh.create');
		Route::post('create','Admin\GiatriThuoctinhController@store_data')->name('admin.giatri-thuoctinh.store');
		Route::get('{id}/edit','Admin\GiatriThuoctinhController@edit_data')->name('admin.giatri-thuoctinh.edit');
		Route::post('{id}/update','Admin\GiatriThuoctinhController@update_data')->name('admin.giatri-thuoctinh.update');
		Route::get('{id}/delete','Admin\GiatriThuoctinhController@delete_data')->name('admin.giatri-thuoctinh.delete');
		Route::post('{id}/ajax-update-status','Admin\GiatriThuoctinhController@ajax_update_status')->name('admin.giatri-thuoctinh.ajax_update_status');
		Route::post('change-sort/{id}','Admin\GiatriThuoctinhController@ajax_update_sort')->name('admin.giatri-thuoctinh.ajax_update_sort');
	});
    //courses
    Route::prefix('course')->group(function () {
        Route::get('get', 'Admin\CoursesController@getCourses')->name('admin.course.get');
        Route::post('create', 'Admin\CoursesController@createCourse')->name('admin.course.create');
        Route::get('{id}/delete', 'Admin\CoursesController@deleteCourse')->name('admin.course.delete');
    });
	// VARIANT COLOR
	// Route::prefix('variant-color')->group(function () {
	// 	Route::get('','Admin\Variant_Color_Controller@index')->name('admin.variant-color.index');
	// 	Route::get('create','Admin\Variant_Color_Controller@create_data')->name('admin.variant-color.create');
	// 	Route::post('create','Admin\Variant_Color_Controller@store_data')->name('admin.variant-color.store');
	// 	Route::get('{id}/edit','Admin\Variant_Color_Controller@edit_data')->name('admin.variant-color.edit');
	// 	Route::post('{id}/update','Admin\Variant_Color_Controller@update_data')->name('admin.variant-color.update');
	// 	Route::get('{id}/delete','Admin\Variant_Color_Controller@delete_data')->name('admin.variant-color.delete');
	// 	Route::post('{id}/ajax-update-status','Admin\Variant_Color_Controller@ajax_update_status')->name('admin.variant-color.ajax_update_status');
	// });
	// VARIANT SIZE
	// Route::prefix('variant-size')->group(function () {
	// 	Route::get('','Admin\Variant_Size_Controller@index')->name('admin.variant-size.index');
	// 	Route::get('create','Admin\Variant_Size_Controller@create_data')->name('admin.variant-size.create');
	// 	Route::post('create','Admin\Variant_Size_Controller@store_data')->name('admin.variant-size.store');
	// 	Route::get('{id}/edit','Admin\Variant_Size_Controller@edit_data')->name('admin.variant-size.edit');
	// 	Route::post('{id}/update','Admin\Variant_Size_Controller@update_data')->name('admin.variant-size.update');
	// 	Route::get('{id}/delete','Admin\Variant_Size_Controller@delete_data')->name('admin.variant-size.delete');
	// 	Route::post('{id}/ajax-update-status','Admin\Variant_Size_Controller@ajax_update_status')->name('admin.variant-size.ajax_update_status');
	// });
	// IMAGES
	Route::prefix('images')->group(function () {
		Route::get('','Admin\ImagesController@index')->name('admin.images.index');
		Route::get('create','Admin\ImagesController@create_data')->name('admin.images.create');
		Route::post('create','Admin\ImagesController@store_data')->name('admin.images.store');
		Route::get('{id}/edit','Admin\ImagesController@edit_data')->name('admin.images.edit');
		Route::post('{id}/update','Admin\ImagesController@update_data')->name('admin.images.update');
		Route::get('{id}/delete','Admin\ImagesController@delete_data')->name('admin.images.delete');
		Route::post('change-sort/{id}','Admin\ImagesController@ajax_update_sort')->name('admin.images.ajax_update_sort');
		Route::post('{id}/ajax-update-status','Admin\ImagesController@ajax_update_status')->name('admin.images.ajax_update_status');
	});
	// Route::prefix('transactions')->group(function () {
	// 	Route::get('','Admin\TransactionsController@index')->name('admin.transactions.index');
	// 	Route::get('create','Admin\TransactionsController@create_data')->name('admin.transactions.create');
	// 	Route::post('create','Admin\TransactionsController@store_data')->name('admin.transactions.store');
	// 	Route::get('{id}/edit','Admin\TransactionsController@edit_data')->name('admin.transactions.edit');
	// 	Route::post('{id}/update','Admin\TransactionsController@update_data')->name('admin.transactions.update');
	// 	Route::get('{id}/delete','Admin\TransactionsController@delete_data')->name('admin.transactions.delete');
	// 	Route::post('change-sort/{id}','Admin\TransactionsController@ajax_update_sort')->name('admin.transactions.ajax_update_sort');
	// 	Route::post('{id}/ajax-update-status','Admin\TransactionsController@ajax_update_status')->name('admin.transactions.ajax_update_status');
	// });
});
Route::get('doupload','Admin\HomeController@upload_editor')->name('upload_editor');
// Cart API
Route::get('add-to-cart','Cart_Controller@add_to_cart_product')->name('add_to_cart_product');
Route::get('delete-product-cart','Cart_Controller@delete_cart_product')->name('delete_cart_product');
Route::get('delete-all-product-cart','Cart_Controller@delete_all_cart_product')->name('delete_all_cart_product');
Route::get('edit-product-cart','Cart_Controller@edit_cart_product')->name('edit_cart_product');
Route::get('cart','Cart_Controller@cart_product')->name('cart_product');
Route::get('order-cart','Cart_Controller@order_cart_product')->name('cart_product');

// Auth
Route::prefix('auth')->group(function () {
	Route::get('login', 'Auth\LoginController@login')->name('web.login');
	Route::post('login', 'Auth\LoginController@login_post')->name('web.post_login');
	Route::get('register', 'Auth\RegisterController@register')->name('web.register');
	Route::post('register', 'Auth\RegisterController@register_post')->name('web.post_register');
	Route::get('forgot-password', 'Auth\ForgotPasswordController@forgot_password')->name('web.forgot_password');
	Route::post('forgot-password', 'Auth\ForgotPasswordController@post_forgot_password')->name('web.post_forgot_password');
	Route::get('new-password/{token}', 'Auth\ResetPasswordController@new_password')->name('web.new_password');
	Route::post('new-password/{token}', 'Auth\ResetPasswordController@post_new_password')->name('web.post_new_password');
});
// User
Route::prefix('user')->group(function () {
	Route::get('logout', 'User\HomeController@logout')->name('user.logout');
	Route::get('change-info', 'User\HomeController@change_info')->name('user.change_info');
	Route::post('change-info', 'User\HomeController@post_change_info')->name('user.post_change_info');
	Route::get('change-password', 'User\HomeController@change_password')->name('user.change_password');
	Route::post('change-password', 'User\HomeController@post_change_password')->name('user.post_change_password');
});
// Account
Route::prefix('account')->group(function () {
	Route::get('profile', 'Account\ProfileController@index')->name('account.index');
	Route::get('coin', 'Account\ProfileController@coin')->name('account.coin');
	Route::get('transactions', 'Account\ProfileController@transactions')->name('account.transactions');
	Route::get('themes', 'Account\ProfileController@themes')->name('account.themes');
	Route::post('themes', 'Account\ProfileController@themes_post')->name('account.themes');
	Route::get('del-themes/{id}', 'Account\ProfileController@themes_delete')->name('account.themes.delete');
	Route::get('download', 'Account\ProfileController@download')->name('account.download');
	Route::get('widthdraw', 'Account\ProfileController@widthdraw')->name('account.widthdraw');
	Route::post('request_widthdraw', 'Account\ProfileController@request_widthdraw')->name('account.request_widthdraw');
	Route::post('post_buy_theme', 'Account\ProfileController@post_buy_theme')->name('account.post_buy_theme');
});
// WEB
Route::get('/','HomeController@trang_chu')->name('web.trang_chu');
Route::get('ve-chung-toi','HomeController@ve_chung_toi')->name('web.ve_chung_toi');
Route::get('tieng-trung-nguoi-lon','HomeController@tieng_trung_nguoi_lon')->name('web.tieng_trung_nguoi_lon');
Route::get('tieng-trung-tre-em','HomeController@tieng_trung_tre_em')->name('web.tieng_trung_tre_em');
Route::get('moi-truong-hoc-tap','HomeController@moi_truong_hoc_tap')->name('web.moi_truong_hoc_tap');
Route::get('lich-hoc','HomeController@lich_hoc')->name('web.lich_hoc');
Route::get('dang-ky-nhan-tu-van','HomeController@dang_ky_nhan_tu_van')->name('web.dang_ky_nhan_tu_van');
Route::get('lien-he','HomeController@lien_he')->name('web.lien_he');

// Route::get('','HomeController@home')->name('web.home');
// Route::get('lien-he','HomeController@contact')->name('web.contact');
// CONTACT
Route::get('submit-contact','HomeController@submit_contact')->name('web.submit_contact');
Route::get('save-contact','HomeController@save_contact')->name('contact.create');
// SEND MAIL
Route::get('web-send-email', 'EmailController@sendEmail');
Route::get('guide-web','HomeController@test_form')->name('');
Auth::routes();
// CLEAR
Route::get('/clear', function() {
    Artisan::call('cache:clear');
    Artisan::call('route:clear');
    Artisan::call('config:clear ');
    Artisan::call('view:clear');
    return "Cache is cleared";
});
// LANG
Route::get('setLocal-{lang}', function($lang) {
    Session::put('lang', $lang);
    return back();
})->name('web.lang');
// TAG
Route::get('tags/{tag}','HomeController@post_tag')->name('web.post_tag');
// PAGE
Route::get('page/{slug}.html','HomeController@page_detail')->name('web.page_detail');
// POST
Route::prefix('/')->group(function () {
	Route::get('{slug_cat_post}.html','HomeController@post_all')->name('web.post_all');
	Route::get('{slug_cat_post}/{slug}.html','HomeController@post_detail')->name('web.post_detail');
});
// PRODUCT
Route::prefix('product')->group(function () {
	Route::get('action-add-to-cart','HomeController@action_add_to_cart')->name('web.action_add_to_cart');
	Route::get('cart','HomeController@cart')->name('web.cart');
	Route::get('cart_ajax_reload','HomeController@cart_ajax_reload')->name('web.cart_ajax_reload');
	Route::get('cart/delete','HomeController@delete_cart_product')->name('web.delete_cart_product');
	Route::get('cart/delete-all','HomeController@delete_all_cart_product')->name('web.delete_all_cart_product');
	Route::get('checkout','HomeController@cart_checkout')->name('web.cart_checkout');
	Route::post('checkout','HomeController@submit_cart_checkout')->name('web.post_cart_checkout');
	Route::get('checkout/success','HomeController@cart_checkout_success')->name('web.cart_checkout_success');
	// Route::get('{alias}.html','HomeController@product_detail')->name('web.product_detail');
	// Route::get('{alias_cat_product}','HomeController@product_all')->name('web.product_all');
});
Route::prefix('/')->group(function () {
	Route::get('count-product-cart','HomeController@ajax_count_product_cart')->name('web.ajax_count_product_cart');
	Route::get('san-pham','HomeController@product_all')->name('web.product_all');
	Route::get('{slug_cat_product}','HomeController@product_cat')->name('web.product_cat');
	Route::get('{slug_cat_product}/{slug}','HomeController@product_detail')->name('web.product_detail');
	Route::get('product_detail_ajax/{id}/{code_variant_value}','HomeController@product_detail_ajax')->name('web.product_detail.ajax');
});

