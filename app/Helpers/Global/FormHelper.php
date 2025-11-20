<?php

use App\Models\Auth\User;
use App\Helpers\General\UtilityHelper;

Form::macro('selectUsers', function ($name, $selected = null, $options = [], $withInactive = false, $withZero = false, $withAll = false) {
    $list = [];

    if ($withZero == true) {
        $list[-1] = trans('labels.general.select_user');
    }

    if ($withAll == true) {
        $list[0] = trans('labels.general.select_all_user');
    }

    if ($withInactive == true) {
        $items = User::where('active', '>=', 0)->orderBy('first_name', 'asc')->withTrashed()->get(['id', 'first_name', 'last_name']);
    } else {
        $items = User::where('active', 1)->orderBy('first_name', 'asc')->get(['id', 'first_name', 'last_name']);
    }

    if ($items != null) {
        foreach ($items as $item) {
            $list[$item->id] = $item->first_name.' '.$item->last_name;
        }
    }

    return $this->select($name, $list, $selected, $options);
});

// Select Category
Form::macro('selectCategory', function ($name, $selected = null, $options = [], $withZero = false, $withAll = false, $withInactive = false) {
    $list = resolve(UtilityHelper::class)->selectCategory($withZero, $withAll, $withInactive);

    return $this->select($name, $list, $selected, $options);
});

// Select Outlet Type
Form::macro('selectOutletType', function ($name, $selected = null, $options = [], $withZero = false, $withAll = false, $withInactive = false) {
    $list = resolve(UtilityHelper::class)->selectOutletType($withZero, $withAll, $withInactive);

    return $this->select($name, $list, $selected, $options);
});

// Select Payment Type
Form::macro('selectPaymentType', function ($name, $selected = null, $options = [], $withZero = false, $withAll = false,$type, $withInactive = false) {
    $list = resolve(UtilityHelper::class)->selectPaymentType($withZero, $withAll,$type, $withInactive);

    return $this->select($name, $list, $selected, $options);
});

// Select Outlet
Form::macro('selectOutlet', function ($name, $selected = null, $options = [], $withZero = false, $withAll = false, $withInactive = false) {
    $list = resolve(UtilityHelper::class)->selectOutlet($withZero, $withAll, $withInactive);

    return $this->select($name, $list, $selected, $options);
});

// Select Customer
Form::macro('selectCustomer', function ($name, $selected = null, $options = [], $withZero = false, $withAll = false, $withInactive = false) {
    $list = resolve(UtilityHelper::class)->selectCustomer($withZero, $withAll, $withInactive);

    return $this->select($name, $list, $selected, $options);
});