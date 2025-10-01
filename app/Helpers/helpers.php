<?php  
function isActive($routeName, $className){
    if(Route($routeName) == Request::url()){
        echo $className;
    }
}
function areActive($routeName, $className){
    $count = count($routeName);
    for($i = 0; $i < $count; $i++){
        if(Route($routeName[$i]) == Request::url()){
            echo $className;
            break;
        }
    }
}
function setActive($path, $className) {
    return Request::is($path . '*') ? $className : '';
}
function limit_words($string, $word_limit) {
    $string = strip_tags($string);
    $words = explode(' ', strip_tags($string));
    $return = trim(implode(' ', array_slice($words, 0, $word_limit)));
    if(strlen($return) < strlen($string)){
        $return .= '...';
    }
    return $return;
}
function get_domain($domain){
    $bits = explode('/', $domain);
    if ($bits[0]=='http:' || $bits[0]=='https:'){
        $domainb= $bits[2];
    }else{
        $domainb= $bits[0];
    }
    $url = explode('/',$domainb)[0];
    return $url;
}
function get_size_of_code($code){
    $item = \DB::table('variant_size')->where('code',$code)->first();
    if(!empty($item)){
        return $item->name;     
    }else{
        return '';
    }
}
function get_color_of_code($code){
    $item = \DB::table('variant_color')->where('code',$code)->first();
    if(!empty($item)){
        return $item->name;     
    }else{
        return '';
    }
}
function get_hex_color_of_code($code){
    $item = \DB::table('variant_color')->where('code',$code)->first();
    if(!empty($item)){
        return $item->code_color;       
    }else{
        return '';
    }
}
function helper_html_menu(){
    $get_data = \App\Models\Menu::where('parent',0)->orderBy('sort')->get()->toArray();
    $array_html_menu = [];
    if(!empty($get_data)){
        foreach ($get_data as $value) {
            $get_data_1 = \App\Models\Menu::where('parent',$value['id'])->orderBy('sort')->get()->toArray();
            $child_1 = [];
            if(!empty($get_data_1)){
                foreach ($get_data_1 as $value_1) {
                    $get_data_2 = \App\Models\Menu::where('parent',$value_1['id'])->orderBy('sort')->get()->toArray();
                    $child_2 = [];
                    if(!empty($get_data_2)){
                        foreach ($get_data_2 as $value_2) {
                            $child_2[] = [
                                'id' => $value_2['id'],
                                'parent' => $value_2['parent'],
                                'name' => $value_2['name'],
                                'sort' => $value_2['sort'],
                                'status' => $value_2['status'],
                                'child' => [],
                            ]; 
                        }
                    }
                    $child_1[] = [
                        'id' => $value_1['id'],
                        'parent' => $value_1['parent'],
                        'name' => $value_1['name'],
                        'sort' => $value_1['sort'],
                        'status' => $value_1['status'],
                        'child' => $child_2,
                    ]; 
                }
            }

            $array_html_menu[] = [
                'id' => $value['id'],
                'parent' => $value['parent'],
                'name' => $value['name'],
                'sort' => $value['sort'],
                'status' => $value['status'],
                'child' => $child_1,
            ];
        }
    }
    return $array_html_menu;
}
function helper_level_menu($id){
    $get_data = \App\Models\Menu::where('parent',0)->orderBy('sort')->get()->toArray();
    $array_html_menu = [];
    if(!empty($get_data)){
        foreach($get_data as $value) {
            $get_data_1 = \App\Models\Menu::where('parent',$value['id'])->orderBy('sort')->get()->toArray();
            $child_1 = [];
            if(!empty($get_data_1)){
                foreach($get_data_1 as $value_1) {
                    $get_data_2 = \App\Models\Menu::where('parent',$value_1['id'])->orderBy('sort')->get()->toArray();
                    $child_2 = [];
                    if(!empty($get_data_2)){
                        foreach ($get_data_2 as $value_2) {
                            if($value_2['id'] == $id){
                                return 3;
                            }
                        }
                    }
                    if($value_1['id'] == $id){
                        return 2;
                    }
                }
            }
            if($value['id'] == $id){
                return 1;
            }
        }
    }
    return 0;
}
function helper_haschild_menu($id){
    $get_data = \App\Models\Menu::select('id','parent')->where('parent',$id)->get()->toArray();
    if(!empty($get_data)){
        foreach($get_data as $value) {
            $get_data_1 = \App\Models\Menu::select('id','parent')->where('parent',$value['id'])->get()->toArray();
            if(!empty($get_data_1)){
                foreach($get_data_1 as $value_1) {
                    $get_data_2 = \App\Models\Menu::select('id','parent')->where('parent',$value_1['id'])->get()->toArray();
                    if(!empty($get_data_2)){
                        return 3;
                    }else{
                        return 2;
                    }
                }
            }else{
                return 1;
            }
        }
    }else{
        return 0;
    }
}
function view_main_menu(){
    // Bootstrap 4
    $get_data = \App\Models\Menu::where('parent',0)->orderBy('sort')->get()->toArray();
    $array_html_menu = [];
    if(!empty($get_data)){
        foreach ($get_data as $value) {
            $get_data_1 = \App\Models\Menu::where('parent',$value['id'])->orderBy('sort')->get()->toArray();
            $child_1 = [];
            if(!empty($get_data_1)){
                foreach ($get_data_1 as $value_1) {
                    $get_data_2 = \App\Models\Menu::where('parent',$value_1['id'])->orderBy('sort')->get()->toArray();
                    $child_2 = [];
                    if(!empty($get_data_2)){
                        foreach ($get_data_2 as $value_2) {
                            switch ($value_2['type_url']) {
                                case 'no-select':
                                    $href = "#";
                                    break;
                                case 'cat-post':
                                    $href = route('web.post_all',['alias_cat_post'=>$value_2['url']]);
                                    break;
                                case 'post':
                                    $href = route('web.post_detail',['alias'=>$value_2['url']]);
                                    break;
                                case 'all-product':
                                    $href = route('web.product_all',['alias_cat_product'=>'san-pham']);
                                    break;
                                case 'cat-product':
                                    $href = route('web.product_all',['alias_cat_product'=>$value_2['url']]);
                                    break;
                                case 'product':
                                    $href = route('web.product_detail',['alias'=>$value_2['url']]);
                                    break;
                                case 'page':
                                    $href = route('web.page_detail',['alias'=>$value_2['url']]);
                                    break;
                                case 'contact':
                                    $href = route('web.contact');
                                    break;
                                case 'other':
                                    $href = $value_2['url'];
                                    break;
                                default:
                                    $href = "#";
                                    break;
                            }
                            $child_2[] = [
                                'id' => $value_2['id'],
                                'parent' => $value_2['parent'],
                                'name' => $value_2['name'],
                                'url' => $href,
                                'sort' => $value_2['sort'],
                                'status' => $value_2['status'],
                                'child' => [],
                            ]; 
                        }
                    }
                    switch ($value_1['type_url']) {
                        case 'no-select':
                            $href = "#";
                            break;
                        case 'cat-post':
                            $href = route('web.post_all',['alias_cat_post'=>$value_1['url']]);
                            break;
                        case 'post':
                            $href = route('web.post_detail',['alias'=>$value_1['url']]);
                            break;
                        case 'all-product':
                            $href = route('web.product_all',['alias_cat_product'=>'san-pham']);
                            break;
                        case 'cat-product':
                            $href = route('web.product_all',['alias_cat_product'=>$value_1['url']]);
                            break;
                        case 'product':
                            $href = route('web.product_detail',['alias'=>$value_1['url']]);
                            break;
                        case 'page':
                            $href = route('web.page_detail',['alias'=>$value_1['url']]);
                            break;
                        case 'contact':
                            $href = route('web.contact');
                            break;
                        case 'other':
                            $href = $value_1['url'];
                            break;
                        default:
                            $href = "#";
                            break;
                    }
                    $child_1[] = [
                        'id' => $value_1['id'],
                        'parent' => $value_1['parent'],
                        'name' => $value_1['name'],
                        'url' => $href,
                        'sort' => $value_1['sort'],
                        'status' => $value_1['status'],
                        'child' => $child_2,
                    ]; 
                }
            }
            $href = '';
            switch ($value['type_url']) {
                case 'no-select':
                    $href = "#";
                    break;
                case 'cat-post':
                    $href = route('web.post_all',['alias_cat_post'=>$value['url']]);
                    break;
                case 'post':
                    $href = route('web.post_detail',['alias'=>$value['url']]);
                    break;
                case 'all-product':
                    $href = route('web.product_all',['alias_cat_product'=>'san-pham']);
                    break;
                case 'cat-product':
                    $href = route('web.product_all',['alias_cat_product'=>$value['url']]);
                    break;
                case 'product':
                    $href = route('web.product_detail',['alias'=>$value['url']]);
                    break;
                case 'page':
                    $href = route('web.page_detail',['alias'=>$value['url']]);
                    break;
                case 'contact':
                    $href = route('web.contact');
                    break;
                case 'other':
                    $href = $value['url'];
                    break;
                default:
                    $href = "#";
                    break;
            }
            $array_html_menu[] = [
                'id' => $value['id'],
                'parent' => $value['parent'],
                'name' => $value['name'],
                'url' => $href,
                'sort' => $value['sort'],
                'status' => $value['status'],
                'child' => $child_1,
            ];
        }
    }
    $html = '';
    if(!empty($array_html_menu)){
        // $html .= '<ul class="navbar-nav mr-auto mt-2 mt-lg-0">';
        // foreach ($array_html_menu as $item) {
        //     $class_li = '';
        //     $class_a = '';
        //     $data_toggle = '';
        //     if(!empty($item['child'])){
        //         $class_li = 'dropdown';
        //         $class_a = 'dropdown-toggle';
        //         $data_toggle = 'data-toggle="dropdown"';
        //     }

        //     $html .= '<li class="nav-item '.$class_li.'">';
        //     $html .= '<a class="nav-link '.$class_a.'" href="'.$item['url'].'" '.$data_toggle.'>'.$item['name'].'</a>';
        //     if(!empty($item['child'])){
        //         $html .= '<div class="dropdown-menu">';
        //         foreach ($item['child'] as $item_1) {
        //             $html .= '<a class="dropdown-item" href="'.$item_1['url'].'">'.$item_1['name'].'</a>';
        //         }
        //         $html .= '<div>';
        //     }
        //     $html .= '</li>';
        // }
        // $html .= '</ul>';
        // ---
        $html .= '<ul class="rd-navbar-nav">';
        foreach ($array_html_menu as $item) {
            $html .= '<li><a href="'.$item['url'].'">'.$item['name'].'</a></li>';
        }
        $html .= '</ul>';
    }

    return $html;
}
function view_main_menu_header_mb(){
    // Bootstrap 4
    $get_data = \App\Models\Menu::where('parent',0)->orderBy('sort')->get()->toArray();
    $array_html_menu = [];
    if(!empty($get_data)){
        foreach ($get_data as $value) {
            $get_data_1 = \App\Models\Menu::where('parent',$value['id'])->orderBy('sort')->get()->toArray();
            $child_1 = [];
            if(!empty($get_data_1)){
                foreach ($get_data_1 as $value_1) {
                    $get_data_2 = \App\Models\Menu::where('parent',$value_1['id'])->orderBy('sort')->get()->toArray();
                    $child_2 = [];
                    if(!empty($get_data_2)){
                        foreach ($get_data_2 as $value_2) {
                            switch ($value_2['type_url']) {
                                case 'no-select':
                                    $href = "#";
                                    break;
                                case 'cat-post':
                                    $href = route('web.post_all',['alias_cat_post'=>$value_2['url']]);
                                    break;
                                case 'post':
                                    $href = route('web.post_detail',['alias'=>$value_2['url']]);
                                    break;
                                case 'all-product':
                                    $href = route('web.product_all',['alias_cat_product'=>'san-pham']);
                                    break;
                                case 'cat-product':
                                    $href = route('web.product_all',['alias_cat_product'=>$value_2['url']]);
                                    break;
                                case 'product':
                                    $href = route('web.product_detail',['alias'=>$value_2['url']]);
                                    break;
                                case 'page':
                                    $href = route('web.page_detail',['alias'=>$value_2['url']]);
                                    break;
                                case 'contact':
                                    $href = route('web.contact');
                                    break;
                                case 'other':
                                    $href = $value_2['url'];
                                    break;
                                default:
                                    $href = "#";
                                    break;
                            }
                            $child_2[] = [
                                'id' => $value_2['id'],
                                'parent' => $value_2['parent'],
                                'name' => $value_2['name'],
                                'url' => $href,
                                'sort' => $value_2['sort'],
                                'status' => $value_2['status'],
                                'child' => [],
                            ]; 
                        }
                    }
                    switch ($value_1['type_url']) {
                        case 'no-select':
                            $href = "#";
                            break;
                        case 'cat-post':
                            $href = route('web.post_all',['alias_cat_post'=>$value_1['url']]);
                            break;
                        case 'post':
                            $href = route('web.post_detail',['alias'=>$value_1['url']]);
                            break;
                        case 'all-product':
                            $href = route('web.product_all',['alias_cat_product'=>'san-pham']);
                            break;
                        case 'cat-product':
                            $href = route('web.product_all',['alias_cat_product'=>$value_1['url']]);
                            break;
                        case 'product':
                            $href = route('web.product_detail',['alias'=>$value_1['url']]);
                            break;
                        case 'page':
                            $href = route('web.page_detail',['alias'=>$value_1['url']]);
                            break;
                        case 'contact':
                            $href = route('web.contact');
                            break;
                        case 'other':
                            $href = $value_1['url'];
                            break;
                        default:
                            $href = "#";
                            break;
                    }
                    $child_1[] = [
                        'id' => $value_1['id'],
                        'parent' => $value_1['parent'],
                        'name' => $value_1['name'],
                        'url' => $href,
                        'sort' => $value_1['sort'],
                        'status' => $value_1['status'],
                        'child' => $child_2,
                    ]; 
                }
            }
            $href = '';
            switch ($value['type_url']) {
                case 'no-select':
                    $href = "#";
                    break;
                case 'cat-post':
                    $href = route('web.post_all',['alias_cat_post'=>$value['url']]);
                    break;
                case 'post':
                    $href = route('web.post_detail',['alias'=>$value['url']]);
                    break;
                case 'all-product':
                    $href = route('web.product_all',['alias_cat_product'=>'san-pham']);
                    break;
                case 'cat-product':
                    $href = route('web.product_all',['alias_cat_product'=>$value['url']]);
                    break;
                case 'product':
                    $href = route('web.product_detail',['alias'=>$value['url']]);
                    break;
                case 'page':
                    $href = route('web.page_detail',['alias'=>$value['url']]);
                    break;
                case 'contact':
                    $href = route('web.contact');
                    break;
                case 'other':
                    $href = $value['url'];
                    break;
                default:
                    $href = "#";
                    break;
            }
            $array_html_menu[] = [
                'id' => $value['id'],
                'parent' => $value['parent'],
                'name' => $value['name'],
                'url' => $href,
                'sort' => $value['sort'],
                'status' => $value['status'],
                'child' => $child_1,
            ];
        }
    }
    $html = '';
    if(!empty($array_html_menu)){
        $html .= '';
        foreach ($array_html_menu as $item) {
            $html .= '<a href="'.$item['url'].'">'.$item['name'].'</li>';
        }
        $html .= '';
    }

    return $html;
}
function view_main_menu_footer(){
    // Footer
    $get_data = \App\Models\Menu::where('parent',0)->orderBy('sort')->get()->toArray();
    $array_html_menu = [];
    if(!empty($get_data)){
        foreach ($get_data as $value) {
            $get_data_1 = \App\Models\Menu::where('parent',$value['id'])->orderBy('sort')->get()->toArray();
            $child_1 = [];
            if(!empty($get_data_1)){
                foreach ($get_data_1 as $value_1) {
                    $get_data_2 = \App\Models\Menu::where('parent',$value_1['id'])->orderBy('sort')->get()->toArray();
                    $child_2 = [];
                    if(!empty($get_data_2)){
                        foreach ($get_data_2 as $value_2) {
                            switch ($value_2['type_url']) {
                                case 'no-select':
                                    $href = "#";
                                    break;
                                case 'cat-post':
                                    $href = route('web.post_all',['alias_cat_post'=>$value_2['url']]);
                                    break;
                                case 'post':
                                    $href = route('web.post_detail',['alias'=>$value_2['url']]);
                                    break;
                                case 'all-product':
                                    $href = route('web.product_all',['alias_cat_product'=>'san-pham']);
                                    break;
                                case 'cat-product':
                                    $href = route('web.product_all',['alias_cat_product'=>$value_2['url']]);
                                    break;
                                case 'product':
                                    $href = route('web.product_detail',['alias'=>$value_2['url']]);
                                    break;
                                case 'page':
                                    $href = route('web.page_detail',['alias'=>$value_2['url']]);
                                    break;
                                case 'contact':
                                    $href = route('web.contact');
                                    break;
                                case 'other':
                                    $href = $value_2['url'];
                                    break;
                                default:
                                    $href = "#";
                                    break;
                            }
                            $child_2[] = [
                                'id' => $value_2['id'],
                                'parent' => $value_2['parent'],
                                'name' => $value_2['name'],
                                'url' => $href,
                                'sort' => $value_2['sort'],
                                'status' => $value_2['status'],
                                'child' => [],
                            ]; 
                        }
                    }
                    switch ($value_1['type_url']) {
                        case 'no-select':
                            $href = "#";
                            break;
                        case 'cat-post':
                            $href = route('web.post_all',['alias_cat_post'=>$value_1['url']]);
                            break;
                        case 'post':
                            $href = route('web.post_detail',['alias'=>$value_1['url']]);
                            break;
                        case 'all-product':
                            $href = route('web.product_all',['alias_cat_product'=>'san-pham']);
                            break;
                        case 'cat-product':
                            $href = route('web.product_all',['alias_cat_product'=>$value_1['url']]);
                            break;
                        case 'product':
                            $href = route('web.product_detail',['alias'=>$value_1['url']]);
                            break;
                        case 'page':
                            $href = route('web.page_detail',['alias'=>$value_1['url']]);
                            break;
                        case 'contact':
                            $href = route('web.contact');
                            break;
                        case 'other':
                            $href = $value_1['url'];
                            break;
                        default:
                            $href = "#";
                            break;
                    }
                    $child_1[] = [
                        'id' => $value_1['id'],
                        'parent' => $value_1['parent'],
                        'name' => $value_1['name'],
                        'url' => $href,
                        'sort' => $value_1['sort'],
                        'status' => $value_1['status'],
                        'child' => $child_2,
                    ]; 
                }
            }
            $href = '';
            switch ($value['type_url']) {
                case 'no-select':
                    $href = "#";
                    break;
                case 'cat-post':
                    $href = route('web.post_all',['alias_cat_post'=>$value['url']]);
                    break;
                case 'post':
                    $href = route('web.post_detail',['alias'=>$value['url']]);
                    break;
                case 'all-product':
                    $href = route('web.product_all',['alias_cat_product'=>'san-pham']);
                    break;
                case 'cat-product':
                    $href = route('web.product_all',['alias_cat_product'=>$value['url']]);
                    break;
                case 'product':
                    $href = route('web.product_detail',['alias'=>$value['url']]);
                    break;
                case 'page':
                    $href = route('web.page_detail',['alias'=>$value['url']]);
                    break;
                case 'contact':
                    $href = route('web.contact');
                    break;
                case 'other':
                    $href = $value['url'];
                    break;
                default:
                    $href = "#";
                    break;
            }
            $array_html_menu[] = [
                'id' => $value['id'],
                'parent' => $value['parent'],
                'name' => $value['name'],
                'url' => $href,
                'sort' => $value['sort'],
                'status' => $value['status'],
                'child' => $child_1,
            ];
        }
    }
    $html = '';
    if(!empty($array_html_menu)){
        $html .= '<ul class="list-nav-bordered">';
        foreach ($array_html_menu as $item) {
            $html .= '<li><a href="'.$item['url'].'">'.$item['name'].'</a></li>';
        }
        $html .= '</ul>';
    }

    return $html;
}
// Menu main
function view_main_menu_2(){
    // Juno
    $get_data = \App\Models\Menu::where('parent',0)->orderBy('sort')->get()->toArray();
    $array_html_menu = [];
    if(!empty($get_data)){
        foreach ($get_data as $value) {
            $get_data_1 = \App\Models\Menu::where('parent',$value['id'])->orderBy('sort')->get()->toArray();
            $child_1 = [];
            if(!empty($get_data_1)){
                foreach ($get_data_1 as $value_1) {
                    $get_data_2 = \App\Models\Menu::where('parent',$value_1['id'])->orderBy('sort')->get()->toArray();
                    $child_2 = [];
                    if(!empty($get_data_2)){
                        foreach ($get_data_2 as $value_2) {
                            switch ($value_2['type_url']) {
                                case 'no-select':
                                    $href = "#";
                                    break;
                                case 'cat-post':
                                    $href = route('web.post_all',['alias_cat_post'=>$value_2['url']]);
                                    break;
                                case 'post':
                                    $href = route('web.post_detail',['alias'=>$value_2['url']]);
                                    break;
                                case 'all-product':
                                    $href = route('web.product_all',['alias_cat_product'=>'san-pham']);
                                    break;
                                case 'cat-product':
                                    $href = route('web.product_all',['alias_cat_product'=>$value_2['url']]);
                                    break;
                                case 'product':
                                    $href = route('web.product_detail',['alias'=>$value_2['url']]);
                                    break;
                                case 'page':
                                    $href = route('web.page_detail',['alias'=>$value_2['url']]);
                                    break;
                                case 'contact':
                                    $href = route('web.contact');
                                    break;
                                case 'other':
                                    $href = $value_2['url'];
                                    break;
                                default:
                                    $href = "#";
                                    break;
                            }
                            $child_2[] = [
                                'id' => $value_2['id'],
                                'parent' => $value_2['parent'],
                                'name' => $value_2['name'],
                                'url' => $href,
                                'sort' => $value_2['sort'],
                                'status' => $value_2['status'],
                                'child' => [],
                            ]; 
                        }
                    }
                    switch ($value_1['type_url']) {
                        case 'no-select':
                            $href = "#";
                            break;
                        case 'cat-post':
                            $href = route('web.post_all',['alias_cat_post'=>$value_1['url']]);
                            break;
                        case 'post':
                            $href = route('web.post_detail',['alias'=>$value_1['url']]);
                            break;
                        case 'all-product':
                            $href = route('web.product_all',['alias_cat_product'=>'san-pham']);
                            break;
                        case 'cat-product':
                            $href = route('web.product_all',['alias_cat_product'=>$value_1['url']]);
                            break;
                        case 'product':
                            $href = route('web.product_detail',['alias'=>$value_1['url']]);
                            break;
                        case 'page':
                            $href = route('web.page_detail',['alias'=>$value_1['url']]);
                            break;
                        case 'contact':
                            $href = route('web.contact');
                            break;
                        case 'other':
                            $href = $value_1['url'];
                            break;
                        default:
                            $href = "#";
                            break;
                    }
                    $child_1[] = [
                        'id' => $value_1['id'],
                        'parent' => $value_1['parent'],
                        'name' => $value_1['name'],
                        'url' => $href,
                        'sort' => $value_1['sort'],
                        'status' => $value_1['status'],
                        'child' => $child_2,
                    ]; 
                }
            }
            $href = '';
            switch ($value['type_url']) {
                case 'no-select':
                    $href = "#";
                    break;
                case 'cat-post':
                    $href = route('web.post_all',['alias_cat_post'=>$value['url']]);
                    break;
                case 'post':
                    $href = route('web.post_detail',['alias'=>$value['url']]);
                    break;
                case 'all-product':
                    $href = route('web.product_all',['alias_cat_product'=>'san-pham']);
                    break;
                case 'cat-product':
                    $href = route('web.product_all',['alias_cat_product'=>$value['url']]);
                    break;
                case 'product':
                    $href = route('web.product_detail',['alias'=>$value['url']]);
                    break;
                case 'page':
                    $href = route('web.page_detail',['alias'=>$value['url']]);
                    break;
                case 'contact':
                    $href = route('web.contact');
                    break;
                case 'other':
                    $href = $value['url'];
                    break;
                default:
                    $href = "#";
                    break;
            }
            $array_html_menu[] = [
                'id' => $value['id'],
                'parent' => $value['parent'],
                'name' => $value['name'],
                'url' => $href,
                'sort' => $value['sort'],
                'status' => $value['status'],
                'child' => $child_1,
            ];
        }
    }
    $html = '';
    if(!empty($array_html_menu)){
        $html .= '<ul class="clearfix">';
        foreach ($array_html_menu as $item) {
            $chevron_down = '';
            if(!empty($item['child'])){
                $chevron_down = '<i class="fas fa-chevron-down"></i>';
            }
            $html .= '<li>';
            $html .= '<a href="'.$item['url'].'">'.$item['name'].' '.$chevron_down.'</a>';
            if(!empty($item['child'])){
                $html .= '<ul class="sub_menu megaMenu">';
                $html .= '<div class="col-xs-12 col-sm-12">';
                foreach ($item['child'] as $item_1) {
                    $html .= '<li><a class="dropdown-item" href="'.$item_1['url'].'">'.$item_1['name'].'</a></li>';
                }
                $html .= '</div>';
                $html .= '</ul>';
            }
            $html .= '</li>';
        }
        $html .= '</ul>';
    }

    return $html;
}
// HTML MENU
function html_menu(){
    $get_data = \App\Models\Menu::where('parent',0)->orderBy('sort')->get()->toArray();
    $array_html_menu = [];
    if(!empty($get_data)){
        foreach ($get_data as $value) {
            $get_data_1 = \App\Models\Menu::where('parent',$value['id'])->orderBy('sort')->get()->toArray();
            $child_1 = [];
            if(!empty($get_data_1)){
                foreach ($get_data_1 as $value_1) {
                    $get_data_2 = \App\Models\Menu::where('parent',$value_1['id'])->orderBy('sort')->get()->toArray();
                    $child_2 = [];
                    if(!empty($get_data_2)){
                        foreach ($get_data_2 as $value_2) {
                            switch ($value_2['type_url']) {
                                case 'no-select':
                                    $href = "#";
                                    break;
                                case 'cat-post':
                                    $href = route('web.post_all',['alias_cat_post'=>$value_2['url']]);
                                    break;
                                case 'post':
                                    $href = route('web.post_detail',['alias'=>$value_2['url']]);
                                    break;
                                case 'all-product':
                                    $href = route('web.product_all',['alias_cat_product'=>'san-pham']);
                                    break;
                                case 'cat-product':
                                    $href = route('web.product_all',['alias_cat_product'=>$value_2['url']]);
                                    break;
                                case 'product':
                                    $href = route('web.product_detail',['alias'=>$value_2['url']]);
                                    break;
                                case 'page':
                                    $href = route('web.page_detail',['alias'=>$value_2['url']]);
                                    break;
                                case 'contact':
                                    $href = route('web.contact');
                                    break;
                                case 'other':
                                    $href = $value_2['url'];
                                    break;
                                default:
                                    $href = "#";
                                    break;
                            }
                            $child_2[] = [
                                'id' => $value_2['id'],
                                'parent' => $value_2['parent'],
                                'name' => $value_2['name'],
                                'url' => $href,
                                'sort' => $value_2['sort'],
                                'status' => $value_2['status'],
                                'child' => [],
                            ]; 
                        }
                    }
                    switch ($value_1['type_url']) {
                        case 'no-select':
                            $href = "#";
                            break;
                        case 'cat-post':
                            $href = route('web.post_all',['alias_cat_post'=>$value_1['url']]);
                            break;
                        case 'post':
                            $href = route('web.post_detail',['alias'=>$value_1['url']]);
                            break;
                        case 'all-product':
                            $href = route('web.product_all',['alias_cat_product'=>'san-pham']);
                            break;
                        case 'cat-product':
                            $href = route('web.product_all',['alias_cat_product'=>$value_1['url']]);
                            break;
                        case 'product':
                            $href = route('web.product_detail',['alias'=>$value_1['url']]);
                            break;
                        case 'page':
                            $href = route('web.page_detail',['alias'=>$value_1['url']]);
                            break;
                        case 'contact':
                            $href = route('web.contact');
                            break;
                        case 'other':
                            $href = $value_1['url'];
                            break;
                        default:
                            $href = "#";
                            break;
                    }
                    $child_1[] = [
                        'id' => $value_1['id'],
                        'parent' => $value_1['parent'],
                        'name' => $value_1['name'],
                        'url' => $href,
                        'sort' => $value_1['sort'],
                        'status' => $value_1['status'],
                        'child' => $child_2,
                    ]; 
                }
            }
            $href = '';
            switch ($value['type_url']) {
                case 'no-select':
                    $href = "#";
                    break;
                case 'cat-post':
                    $href = route('web.post_all',['alias_cat_post'=>$value['url']]);
                    break;
                case 'post':
                    $href = route('web.post_detail',['alias'=>$value['url']]);
                    break;
                case 'all-product':
                    $href = route('web.product_all',['alias_cat_product'=>'san-pham']);
                    break;
                case 'cat-product':
                    $href = route('web.product_all',['alias_cat_product'=>$value['url']]);
                    break;
                case 'product':
                    $href = route('web.product_detail',['alias'=>$value['url']]);
                    break;
                case 'page':
                    $href = route('web.page_detail',['alias'=>$value['url']]);
                    break;
                case 'contact':
                    $href = route('web.contact');
                    break;
                case 'other':
                    $href = $value['url'];
                    break;
                default:
                    $href = "#";
                    break;
            }
            $array_html_menu[] = [
                'id' => $value['id'],
                'parent' => $value['parent'],
                'name' => $value['name'],
                'url' => $href,
                'sort' => $value['sort'],
                'status' => $value['status'],
                'child' => $child_1,
            ];
        }
    }
    $html = '';
    if(!empty($array_html_menu)){
        $html .= '<ul class="mobile-sub wsmenu-list">';
        foreach ($array_html_menu as $item) {
            $chevron_down = null;
            if(!empty($item['child'])){
                $chevron_down = '<span class="wsmenu-click"><i class="wsmenu-arrow fa fa-angle-down"></i></span>';
            }
            $html .= '<li>';
            $html .= $chevron_down;
            $html .= '<a href="'.$item['url'].'">'.$item['name'].'</a>';
            if(!empty($item['child'])){
                $html .= '<ul class="wsmenu-submenu">';
                foreach ($item['child'] as $item_1) {
                    $html .= '<li><a class="" href="'.$item_1['url'].'"><i class="fa fa-caret-right" aria-hidden="true"></i> '.$item_1['name'].'</a></li>';
                }
                $html .= '</ul>';
            }
            $html .= '</li>';
        }
        $html .= '</ul>';
    }
    return $html;
}
function get_count_product_cart(){
    $array_cart_product = [];
    if(Auth::guard('web')->check()){
        $id_user = Auth::guard('web')->id();
        $data_add_to_cart = \App\Models\Meta_User_Add_To_Cart::where('id_user',$id_user)->first()->add_to_cart;
        if ($data_add_to_cart !== null) {
            $json_cart_product = $data_add_to_cart;
            $array_cart_product = json_decode($json_cart_product, 1);
        }
        else{
            $array_cart_product = [];
        }
    }else{
        if (Cookie::get('cart_product') !== null) {
            $json_cart_product = Cookie::get('cart_product');
            $array_cart_product = json_decode($json_cart_product, 1);
        }
        else{
            $array_cart_product = [];
        }
    }
    return count($array_cart_product);
}
function get_slug_cat_via_product($slug){
    // echo $slug;die;
    $row_product = \App\Models\Product::select('id','slug')->where('slug', $slug)->first();
    if(empty($row_product)){
        return '--';
    }
    $id_product = $row_product->id;
    $row_meta_cat = \App\Models\Meta_Cat_Product::where('id_product', $id_product)->first();
    if(empty($row_meta_cat)){
        return '-';
    }
    $id_row_meta_cat = $row_meta_cat->id_cat;
    $row_cat = \App\Models\Cat_Product::where('id', $id_row_meta_cat)->first();
    if(!empty($row_cat)){
        $slug = $row_cat->slug;    
    }else{
        $slug = '-';
    }
    return $slug;
}
function get_title_cat_via_product($slug){
    $row_product = \App\Models\Product::select('id')->where('slug', $slug)->first();
    $id_product = $row_product['id'];
    $row_meta_cat = \App\Models\Meta_Cat_Product::where('id_product', $id_product)->first();
    if(empty($row_meta_cat)){
        return '-';
    }
    $id_row_meta_cat = $row_meta_cat->id_cat;
    $row_cat = \App\Models\Cat_Product::where('id', $id_row_meta_cat)->first();
    if(!empty($row_cat)){
        $title = $row_cat->title; 
    }else{
        $title = '-';
    }
    return $title;
}
function get_slug_cat_via_post($slug){
    $row_post = \App\Models\Post::select('id')->where('slug', $slug)->first();
    if(empty($row_post)){
        return '--';
    }
    $id_post = $row_post['id'];
    $row_meta_cat = \App\Models\Meta_Cat_Post::where('id_post', $id_post)->first();
    if(empty($row_meta_cat)){
        return '-';
    }
    $id_row_meta_cat = $row_meta_cat->id_cat;
    $row_cat = \App\Models\Cat_Post::where('id', $id_row_meta_cat)->first();
    if(!empty($row_cat)){
        $slug = $row_cat->slug;    
    }else{
        $slug = '-';
    }
    return $slug;
}
function get_title_cat_via_post($slug){
    $row_post = \App\Models\Post::select('id')->where('slug', $slug)->first();
    $id_post = $row_post['id'];
    $row_meta_cat = \App\Models\Meta_Cat_Post::where('id_post', $id_post)->first();
    if(empty($row_meta_cat)){
        return '-';
    }
    $id_row_meta_cat = $row_meta_cat->id_cat;
    $row_cat = \App\Models\Cat_Post::where('id', $id_row_meta_cat)->first();
    if(!empty($row_cat)){
        $title = $row_cat->title;
    }else{
        $title = '-';
    }
    return $title;
}
function get_list_post_relative($slug_post){
    $row_post = \App\Models\Post::select('id')->where('slug', $slug_post)->first();
    $id_post = $row_post['id'];
    $row_meta_cat = \App\Models\Meta_Cat_Post::select('id_cat')->where('id_post', $id_post)->first();
    if(empty($row_meta_cat)){
        return [];
    }
    $id_row_meta_cat = $row_meta_cat->id_cat;
    $row_post = \App\Models\Meta_Cat_Post::select('id_post')->where('id_cat', $id_row_meta_cat)->get()->toArray();
    if(empty($row_post)){
        return []; 
    }else{
        $arr = [];
        foreach ($row_post as $value) {
            $arr[] = $value['id_post'];
        }
        return $arr;
    }
}
function get_list_product_relative($slug_product){
    $row_product = \App\Models\Product::select('id')->where('slug', $slug_product)->first();
    $id_product = $row_product['id'];
    $row_meta_cat = \App\Models\Meta_Cat_Product::select('id_cat')->where('id_product', $id_product)->first();
    if(empty($row_meta_cat)){
        return [];
    }
    $id_row_meta_cat = $row_meta_cat->id_cat;
    $row_product = \App\Models\Meta_Cat_Product::select('id_product')->where('id_cat', $id_row_meta_cat)->get()->toArray();
    if(empty($row_product)){
        return []; 
    }else{
        $arr = [];
        foreach ($row_product as $value) {
            $arr[] = $value['id_product'];
        }
        return $arr;
    }
}
function update_cart_product(){
    return 5555;
    $array_cart_product = [];
    if(Auth::guard('web')->check()){
        $id_user = Auth::guard('web')->id();
        $this->check_user_add_to_cart($id_user);
        $data_add_to_cart = \App\Models\Meta_User_Add_To_Cart::where('id_user',$id_user)->first()->add_to_cart;
        if ($data_add_to_cart !== null) {
            $json_cart_product = $data_add_to_cart;
            $array_cart_product = json_decode($json_cart_product, 1);
        }
        else{
            $array_cart_product = [];
        }
    }else{
        if (Cookie::get('cart_product') !== null) {
            $json_cart_product = Cookie::get('cart_product');
            $array_cart_product = json_decode($json_cart_product, 1);
        }
        else{
            $array_cart_product = [];
        }
    }
    if(!empty($array_cart_product)){
        $i = 0;
        foreach ($array_cart_product as $item) {
            $check_id = $item['id'];
            $check_color = $item['variant_color'];
            $row = \App\Models\Product::where('id',$check_id)->first();
            if(empty($row)){
                unset($array_cart_product[$i]);
            }else{
                $row_child = \App\Models\Product::where('parent',$check_id)->where('variant_color',$check_color)->first();
                if(empty($row_child)){
                    unset($array_cart_product[$i]);
                }
            }
            $i++;
        }
    }
    $array_cart_product = array_values($array_cart_product);
    if(Auth::guard('web')->check()){
        // Update
        $json_cart_product = json_encode($array_cart_product);
        $id_user = Auth::guard('web')->id();
        $item = \App\Models\Meta_User_Add_To_Cart::where('id_user',$id_user)->first();
        $item->add_to_cart = $json_cart_product;
        $item->save();
    }else{
        if(Cookie::get('cart_product') !== null){
            $json_cart_product = json_encode($array_cart_product);
            Cookie::queue('cart_product', $json_cart_product, 86400*30);
        }
    }
}

function id_name__cat_product($id){
    $row = \App\Models\Cat_Product::select('title')->where('id', $id)->first();
    if(!empty($row)){
        return $row->title;
    }else{
        return "";
    }
}
function id_name__cat_post($id){
    $row = \App\Models\Cat_Post::select('title')->where('id', $id)->first();
    if(!empty($row)){
        return $row->title;
    }else{
        return "";
    }
}
function id_name__product_key_variant($code){
    $row = \App\Models\Thuoctinh::select('name')->where('code', $code)->first();
    if(!empty($row)){
        return $row->name;
    }else{
        return "";
    }
}
function id_name__product_value_variant($code){
    $row = \App\Models\GiatriThuoctinh::select('name')->where('code', $code)->first();
    if(!empty($row)){
        return $row->name;
    }else{
        return "";
    }
}

function log_trans($text){
    \DB::table('log_trans')->insert([
        'content'=>'[' . date('Y-m-d H:i:s') . '] ' . $text
    ]);
    teleBot($text);
}
function teleBot($text){
    $chat_id = "-1001376661607";
    $token = "1148094043:AAGiP5BF2_HRs_weDyomBJVcsx9XZ6V8dS8";
    $text = '[' . date('Y-m-d H:i:s') . '] ' . '<br>' .  $text;
    $text = preg_replace('/<code>/', '', $text);
    $text = preg_replace('/<\/code>/', '', $text);
    $text = preg_replace('/<br>/', PHP_EOL, $text);
    $text = urlencode($text);
    $curl = curl_init();

    curl_setopt_array($curl, array(
      CURLOPT_URL => "https://api.telegram.org/bot".$token."/sendMessage?chat_id=".$chat_id."&text=".$text,
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => "",
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 0,
      CURLOPT_FOLLOWLOCATION => true,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => "GET",
      CURLOPT_POSTFIELDS =>"",
    ));

    $response = curl_exec($curl);

    curl_close($curl);
}