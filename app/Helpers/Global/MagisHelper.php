<?php

Form::macro('selectEnableState', function ($name, $selected = null, $options = [], $withZero = false) {
    $list = [];

    if ($withZero) {
        $list[-1] = trans('labels.general.select_status');
    }

    $list[0] = trans('labels.general.disabled');
    $list[1] = trans('labels.general.enabled');

    return $this->select($name, $list, $selected, $options);
});
