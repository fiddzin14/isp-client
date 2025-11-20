<?php

namespace App\Helpers\General;

use App\Models\Main\Category\Category;
use App\Models\Main\Customer\Customer;
use App\Models\Main\Menu\Menu;
use App\Models\Main\Outlet\Outlet;
use App\Models\Main\OutletType\OutletType;
use App\Models\Main\PaymentType\PaymentType;
use App\Models\Main\WebSetting\WebSetting;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Class UtilityHelper.
 */
class UtilityHelper
{
    // Select Category
    public function selectCategory($withZero = false, $withAll = false, $withInactive = false)
    {
        $items = Category::orderBy('category_id', 'asc');

        $list = [];

        if ($withZero == true) {
            $list[-1] = trans('category.select_placeholder');
        }

        if ($withAll == true) {
            $list[''] = trans('category.select_all');
        }

        if ($withInactive == false) {
            $items = $items->where('category_status',1);
        }
        
        $items = $items->get(['category_id', 'category_name AS name']);

        if ($items != null) {
            foreach ($items as $item) {
                $list[$item->category_id] = $item->name;
            }
        }

        return $list;
    }

    // Select Outlet Type
    public function selectOutletType($withZero = false, $withAll = false, $withInactive = false)
    {
        $items = OutletType::orderBy('id', 'asc')->get(['id', 'type_name AS name']);

        $list = [];

        if ($withZero == true) {
            $list[-1] = trans('outlet_type.select_placeholder');
        }

        if ($withAll == true) {
            $list[0] = trans('outlet_type.select_all');
        }
        
        if ($items != null) {
            foreach ($items as $item) {
                $list[$item->id] = $item->name;
            }
        }

        return $list;
    }

    // Select Payment Type
    public function selectPaymentType($withZero = false, $withAll = false,$type, $withInactive = false)
    {
        $items = PaymentType::orderBy('id', 'asc')->where('is_active', 1)->where('type', $type)->get(['id', 'type_name AS name']);

        $list = [];

        if ($withZero == true) {
            $list[-1] = trans('payment_type.select_placeholder');
        }

        if ($withAll == true) {
            $list[0] = trans('payment_type.select_all');
        }
        
        if ($items != null) {
            foreach ($items as $item) {
                $list[$item->id] = $item->name;
            }
        }

        return $list;
    }

    // Select Outlet
    public function selectOutlet($withZero = false, $withAll = false, $withInactive = false)
    {
        $items = Outlet::orderBy('code', 'asc')->get(['outlet_code as code', 'outlet_name AS name']);
        $user_id = auth()->user()->id;
        
        if(auth()->user()->isAdmin()) {
            $items = Outlet::orderBy('code', 'asc')->get(['outlet_code as code', 'outlet_name AS name']);
        }else{
            $items = Outlet::whereRaw("outlet_code in(select outlet_id from model_has_outlets where model_id = $user_id)")->orderBy('code', 'asc')->get(['outlet_code as code', 'outlet_name AS name']);
        }
        $list = [];

        if ($withZero == true) {
            $list[-1] = trans('outlet.select_placeholder');
        }

        if ($withAll == true) {
            $list[''] = trans('outlet.select_all');
        }
        
        if ($items != null) {
            foreach ($items as $item) {
                $list[$item->code] = $item->name;
            }
        }

        return $list;
    }

    // Select Customer
    public function selectCustomer($withZero = false, $withAll = false, $withInactive = false)
    {
        $items = Customer::orderBy('code', 'asc')->get(['cust_code as code', 'cust_name AS name']);

        $list = [];

        if ($withZero == true) {
            $list[-1] = trans('customer.select_placeholder');
        }

        if ($withAll == true) {
            $list[''] = trans('customer.select_all');
        }
        
        if ($items != null) {
            foreach ($items as $item) {
                $list[$item->code] = $item->name;
            }
        }

        return $list;
    }

    public static function getFormatNumber($value,$separator = '.',$decimal = ',')
    {
        //Hilangkan titik
        $value = str_replace($separator,'',$value);
        $value = str_replace($decimal,$separator,$value);
        return $value;
    }

    public static function getSequence($prefix, $times ,$lenght = 5) 
    {
        $format = $prefix . $times;
        $no = self::getTransactionNo($prefix, $format);
        
        $noseq = $format . sprintf('%0' . $lenght . 'd', $no);

        return $noseq;
    }

    public static function getTransactionNo($prefix, $format) 
    {
        // switch ($prefix) {
        //     case 'PO':
        //         $no = PurchaseOrder::where('transaction_id', 'like', $format . '%')->max('transaction_id');
                
        //         if ($no == null) {
        //             return 1;
        //         }

        //         $no = substr($no, strlen($format));
        //         $no = (int)$no + 1;

        //         return $no;
        // }
    }

    public static function getCurrentDate()
    {
        return Carbon::now();    
    }

    public static function getHeaderMenu($id_parent = null, $is_active = 1)
    {
        $menu = Menu::where('is_header', 1);
        $permission = self::getMenuPermissionBySession();

        if ($is_active == 1) {
            $menu->where('is_active', 1);
        }

        if (auth()->user()->isAdmin() != true) {
            $menu->whereIn('id', $permission);
        }

        if ($id_parent != null) {
            $menu->where('id_parent', $id_parent);
        }

        return $menu->orderBy('sort', 'asc')->get();
    }

    public static function getMenu($id_parent, $is_active = 1)
    {
        $menu = Menu::where('id_parent', $id_parent);
        $permission = self::getMenuPermissionBySession();

        if ($is_active == 1) {
            $menu->where('is_active', 1);
        }

        if (auth()->user()->isAdmin() != true) {
            $menu->whereIn('id', $permission);
        }

        return $menu->orderBy('sort', 'asc')->get();
    }

    public static function buildMenu($is_active = null)
    {
        $header = self::getHeaderMenu(null);
        $datas = [];
        foreach ($header as $key) {
            $datas[] = $key->toArray();
            $menus = self::getMenu($key->id);

            foreach ($menus as $menu) {
                $arr_parent = $menu->toArray();
                $childs = self::getMenu($menu->id);
                if (count($childs) > 0) {
                    $is_parent = ['is_parent' => '1', 'is_child' => '0'];
                    $merger = array_merge($arr_parent, $is_parent);
                    $datas[] = $merger;

                    foreach ($childs as $child) {
                        $arr_child = $child->toArray();
                        $is_child = ['is_parent' => '0', 'is_child' => '1'];
                        $merger = array_merge($arr_child, $is_child);
                        $datas[] = $merger;
                    }
                } else {
                    $is_parent = ['is_parent' => '0', 'is_child' => '0'];
                    $merger = array_merge($arr_parent, $is_parent);
                    $datas[] = $merger;
                }
            }
        }

        return $datas;
    }

    public static function buildMenuAlt()
    {
        // Log::debug('Has cookie ' . Cookie::has('MenuWeb'));
        // if (Cookie::has('MenuWeb')) {
        //     $val = Cookie::get('MenuWeb');
        //     $datas = json_decode($val);
        //     Log::debug($datas);
        // }

        $header = self::getHeaderMenu(null);
        $datas = [];
        foreach ($header as $key) {
            $datas[] = $key->toArray();
            $menus = self::getMenu($key->id);

            $child = [];
            foreach ($menus as $menu) {
                $arr_parent = $menu->toArray();
                $childs = self::getMenu($menu->id);
                if (count($childs) > 0) {
                    $is_parent = ['childs' => $childs->toArray()];
                    $merger = array_merge($arr_parent, $is_parent);
                    $datas[] = $merger;
                } else {
                    $is_parent = ['childs' => []];
                    $merger = array_merge($arr_parent, $is_parent);
                    $datas[] = $merger;
                }
            }
        }

        // Cookie::forget('cookieName');

        // $value = json_encode($datas);
        // $cookie = Cookie::forever('MenuWeb', $value);
        // // Log::debug($cookie);

        return $datas;
    }

    public static function getMenuPermission($id)
    {
        $permission = DB::table('role_has_menu')->where('role_id', $id)->get('menu_id');
        $data = [];
        foreach ($permission as $key) {
            $data[] = $key->menu_id;
        }

        return $data;
    }

    public static function getMenuPermissionBySession()
    {
        $roles = auth()->user()->roles;
        $data = [];
        $role_arr = [];
        foreach ($roles as $role) {
            $role_arr[] = $role->id;
        }

        $permission = DB::table('role_has_menu')->whereIn('role_id', $role_arr)->get('menu_id');
        foreach ($permission as $key) {
            $data[] = $key->menu_id;
        }

        return $data;
    }

    public static function getOutletPermission($id)
    {
        $permission = DB::table('model_has_outlets')->where('model_id', $id)->get('outlet_id');
        $data = [];
        foreach ($permission as $key) {
            $data[] = $key->outlet_id;
        }

        return $data;
    }
    
    public static function uploadImage($image, $path, $name, $max_width = null, $max_height = null)
    {
        $size = getimagesize($image);
        $width = $size[0];
        $height = $size[1];
        if ($max_width != null && $max_height != null) {
            if ($width > $max_width || $height > $max_height) {
                return [
                    'error' => 1,
                    'message' => 'Maksimal ukuran gambar ' . $max_width . ' x ' . $max_height,
                ];
            }
        }
        $original_filename = $image->getClientOriginalName();
        $mime_type = $image->getMimeType();

        $original_filename_arr = explode('.', $original_filename);
        $file_ext = end($original_filename_arr);
        $new_name = $name . '.' . $file_ext;

        $image_path = $path . '/' . $new_name;

        //Unlink image
        if (file_exists($image_path)) {
            unlink($image_path);
        }

        $image->move($path, $new_name);

        return [
            'error' => 0,
            'new_name' => $new_name,
        ];
    }

    public static function getSettingValue($setting_name) 
    {
        $setting = WebSetting::where('setting_name', $setting_name)->first();
        if ($setting != null) {
            return $setting->setting_value;
        }

        return '';
    }

}