<li class="menu-title"><span>Master Data</span></li>
@can('list category')
<li class="nav-item">
    <a href="{{ route('admin.master.category.index') }}" class="nav-link menu-link {{ active_class(Request::is('admin/master/category*')) }}">
        <i class="ri-settings-2-fill"></i>
        <span>{{ __('category.header-menu')}}</span>
    </a>
</li>
@endcan
@can('list customer')
<li class="nav-item">
    <a href="{{ route('admin.master.customer.index') }}" class="nav-link menu-link {{ active_class(Request::is('admin/master/customer*')) }}">
        <i class="ri-user-add-fill"></i>
        <span>{{ __('customer.header-menu')}}</span>
    </a>
</li>
@endcan
@can('list outlet')
<li class="nav-item">
    <a href="{{ route('admin.master.outlet.index') }}" class="nav-link menu-link {{ active_class(Request::is('admin/master/outlet*')) }}">
        <i class="ri-store-2-line"></i>
        <span>{{ __('outlet.header-menu')}}</span>
    </a>
</li>
@endcan
@can('list payment-type')
<li class="nav-item">
    <a href="{{ route('admin.master.payment-type.index') }}" class="nav-link menu-link {{ active_class(Request::is('admin/master/payment-type*')) }}">
        <i class="ri-exchange-dollar-fill"></i>
        <span>{{ __('payment-type.header-menu')}}</span>
    </a>
</li>
@endcan