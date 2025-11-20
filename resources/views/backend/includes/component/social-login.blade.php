@isset($socialite_links)
    @foreach ($socialite_links as $social)

    <a href="{{route('frontend.auth.social.login', ['social_media' => $social])}}" class="btn btn-xs btn-social btn-{{$social}} m-t-10 m-r-5">
    <span class="fa fa-{{$social}}"></span>
    {{trans('labels.frontend.auth.login_with', ['social_media' => ucfirst($social)])}}
    </a>

    @endforeach
@endisset
