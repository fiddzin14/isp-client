<?php

use Tabuna\Breadcrumbs\Trail;

Breadcrumbs::for('admin.dashboard', function (Trail $trail) {
    $trail->push(__('strings.backend.dashboard.title'), route('admin.dashboard'));
});

Breadcrumbs::for('admin.notification.index', function (Trail $trail) {
    $trail->parent('admin.dashboard');
    $trail->push('Notifications', route('admin.notification.index'));
});

require __DIR__.'/auth.php';
require __DIR__.'/log-viewer.php';
