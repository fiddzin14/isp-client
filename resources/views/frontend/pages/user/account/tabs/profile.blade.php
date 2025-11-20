<div class="tab-pane fade show active" id="about" role="tabpanel" aria-labelledby="profile-about">
    <div class="table-responsive">
        <table class="table table-profile">
            <thead>
                <tr>
                    <th></th>
                    <th>
                        <h4>{{ $logged_in_user->full_name }}<small>-</small></h4>
                    </th>
                </tr>
            </thead>
            <tbody>
                <tr class="highlight">
                    <td class="field">{{__('labels.frontend.user.profile.email')}}</td>
                    <td><a href="javascript:;">{{$logged_in_user->email}}</a></td>
                </tr>

                <tr class="divider">
                    <td colspan="2"></td>
                </tr>

                <tr >
                    <td class="field">{{ __('labels.frontend.user.profile.created_at') }}</td>
                    <td class="value">{{ $logged_in_user->created_at->diffForHumans() }}</td>
                </tr>

                <tr>
                    <td class="field">{{ __('labels.frontend.user.profile.last_updated') }}</td>
                    <td class="value">{{ $logged_in_user->updated_at->diffForHumans() }}</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
