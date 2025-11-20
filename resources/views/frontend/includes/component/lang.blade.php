@foreach (array_keys(config('locale.languages')) as $lang)
<a href="{{url('lang/'.$lang)}}" class="dropdown-item"><img class="flag" src="/img/flag/{{$lang}}.png" style="height:20px"></span> {{trans('menus.language-picker.langs.'.$lang)}}</a>
@endforeach
