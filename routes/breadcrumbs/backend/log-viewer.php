<?php

use Tabuna\Breadcrumbs\Trail;

Breadcrumbs::for('log-viewer::dashboard', function (Trail $trail) {
    $trail->parent('admin.dashboard');
    $trail->push(trans('menus.backend.log-viewer.main'), url('admin/log-viewer'));
});

Breadcrumbs::for('log-viewer::logs.list', function (Trail $trail) {
    $trail->parent('log-viewer::dashboard');
    $trail->push(trans('menus.backend.log-viewer.logs'), url('admin/log-viewer/logs'));
});

Breadcrumbs::for('log-viewer::logs.show', function (Trail $trail, $date) {
    $trail->parent('log-viewer::logs.list');
    $trail->push($date, url('admin/log-viewer/logs/'.$date));
});

Breadcrumbs::for('log-viewer::logs.filter', function (Trail $trail, $date, $filter) {
    $trail->parent('log-viewer::logs.show', $date);
    $trail->push(ucfirst($filter), url('admin/log-viewer/logs/'.$date.'/'.$filter));
});
