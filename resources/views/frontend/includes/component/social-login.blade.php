@isset($socialite_links)

    @foreach ($socialite_links as $social)

    <a href="{{route('frontend.auth.social.login', ['provider' => $social])}}" class="btn btn-xs btn-social btn-{{$social}} m-t-10 m-r-5">
    <span class="fab fa-{{$social}}"></span>
    {{trans('labels.frontend.auth.login_with', ['social_media' => ucfirst($social)])}}
    </a>

    @endforeach
@endisset
