<?php

use Tabuna\Breadcrumbs\Trail;

Breadcrumbs::for('admin.auth.role.index', function (Trail $trail) {
    $trail->parent('admin.dashboard');
    $trail->push(trans('menus.backend.access.roles.management'), route('admin.auth.role.index'));
});

Breadcrumbs::for('admin.auth.role.create', function (Trail $trail) {
    $trail->parent('admin.auth.role.index');
    $trail->push(trans('menus.backend.access.roles.create'), route('admin.auth.role.create'));
});

Breadcrumbs::for('admin.auth.role.edit', function (Trail $trail, $id) {
    $trail->parent('admin.auth.role.index');
    $trail->push(trans('menus.backend.access.roles.edit'), route('admin.auth.role.edit', $id));
});
