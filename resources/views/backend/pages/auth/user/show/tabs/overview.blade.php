<table class="table table-striped table-hover">
    <tr>
        <th>{{ trans('labels.backend.access.users.tabs.content.overview.avatar') }}</th>
        <td><img src="{{ $user->picture }}" class="user-profile-image" style="max-width:200px"/></td>
    </tr>

    <tr>
        <th>{{ trans('labels.backend.access.users.tabs.content.overview.name') }}</th>
        <td>{{ $user->name }}</td>
    </tr>

    <tr>
        <th>{{ trans('labels.backend.access.users.tabs.content.overview.email') }}</th>
        <td>{{ $user->email }}</td>
    </tr>

    <tr>
        <th>{{ trans('labels.backend.access.users.tabs.content.overview.username') }}</th>
        <td>{{ $user->username }}</td>
    </tr>

    <tr>
        <th>{{ trans('labels.backend.access.users.tabs.content.overview.phone') }}</th>
        <td>{{ $user->phone }}</td>
    </tr>

    <tr>
        <th>{{ trans('labels.backend.access.users.tabs.content.overview.confirmed') }}</th>
        <td>
        @if ($user->isConfirmed())
            <span class="badge badge-success">@lang('labels.general.yes')</span>
        @else
            <span class="badge badge-danger" >@lang('labels.general.no')</span>
        @endif
        </td>
    </tr>

    <tr>
        <th>{{ trans('labels.backend.access.users.tabs.content.overview.status') }}</th>
        <td>
        @if($user->isActive())
            <span class='badge badge-success'>@lang('labels.general.active')</span>
        @else
            <span class='badge badge-danger'>@lang('labels.general.inactive')</span>
        @endif
        </td>
    </tr>

    <tr>
        <th>@lang('labels.backend.access.users.tabs.content.overview.timezone')</th>
        <td>{{ $user->timezone ?? '-'}}</td>
    </tr>

    <tr>
        <th>@lang('labels.backend.access.users.tabs.content.overview.last_login_at')</th>
        <td>
            @if($user->last_login_at)
                {{ timezone()->convertToLocal($user->last_login_at) }}
            @else
                -
            @endif
        </td>
    </tr>

    <tr>
        <th>@lang('labels.backend.access.users.tabs.content.overview.last_login_ip')</th>
        <td>{{ $user->last_login_ip ?? '-' }}</td>
    </tr>

    <tr>
        <th>{{ trans('labels.backend.access.users.tabs.content.overview.created_at') }}</th>
        <td>{{ $user->created_at }} ({{ $user->created_at->diffForHumans() }})</td>
    </tr>

    <tr>
        <th>{{ trans('labels.backend.access.users.tabs.content.overview.last_updated') }}</th>
        <td>{{ timezone()->convertToLocal($user->updated_at) }} ({{ $user->updated_at->diffForHumans() }})</td>
    </tr>

    @if ($user->trashed())
        <tr>
            <th>{{ trans('labels.backend.access.users.tabs.content.overview.deleted_at') }}</th>
            <td>{{ timezone()->convertToLocal($user->deleted_at) }} ({{ $user->deleted_at->diffForHumans() }})</td>
        </tr>
    @endif
</table>
