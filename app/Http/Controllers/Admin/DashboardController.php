<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use \App\Models\Contact;
use \App\Models\Bills;
use \App\Models\Product;
use \App\Models\Post;
use \App\Models\Page;

class DashboardController extends Controller
{
	public function __construct() {
        $this->middleware('auth:admin');
    }
    public function index(){
    	$contact_total = Contact::count();
    	$contact_not_process = Contact::where('status','0')->count();
    	$invoice_total = Bills::count();
    	$invoice_not_process = Bills::where('status','1')->count();
    	$invoice_processing = Bills::where('status','2')->count();
    	$product_total = Product::count();
    	$post_total = Post::count();
    	$page_static_total = Page::count();
    	return view('admin.page.index',[
    		'contact_total'=>$contact_total,
    		'contact_not_process'=>$contact_not_process,
    		'invoice_total'=>$invoice_total,
    		'invoice_not_process'=>$invoice_not_process,
    		'invoice_processing'=>$invoice_processing,
    		'product_total'=>$product_total,
    		'post_total'=>$post_total,
    		'page_static_total'=>$page_static_total,
    	]);
    }
}
