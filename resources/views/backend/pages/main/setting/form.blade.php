<div role="tabpanel">
    <ul class="nav nav-pills m-b-10" role="tablist">
        <li role="presentation" class="nav-item">
            <a href="#company" aria-controls="company" role="tab" data-bs-toggle="tab"
                class="nav-link show active">{{ trans('settings.tabs.company') }}</a>
        </li>
        {{-- <li role="presentation" class="nav-item">
            <a href="#ttd" aria-controls="ttd" role="tab" data-bs-toggle="tab"
                class="nav-link show">{{ trans('settings.tabs.ttd') }}</a>
        </li> --}}
    </ul>
    <div class="tab-content mt-4">
        <div role="tabpanel" class="tab-pane mt-3 active" id="company">
            @foreach ($company as $item)
                <div class="form-group {{ $errors->has($item->setting_name) ? 'has-error' : ''}} row mb-3">
                    {!! Form::label($item->setting_name, trans('settings.' . $item->setting_name), ['class' => 'col-md-2 form-label']) !!}
                    <div class="col-md-8">
                        {!! Form::input($item->type, $item->setting_name, $item->setting_value, ['class' => 'form-control']) !!}
                        {!! $errors->first($item->setting_name, '<p class="help-block">:message</p>') !!}
                        @if ($item->type == 'file')
                            <img id="" src="{{ $item->setting_value }}" width="100px"
                            class="image-holder mt-3">
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
        <div role="tabpanel" class="tab-pane mt-3" id="ttd">
            @foreach ($ttd as $item)
                <div class="form-group {{ $errors->has($item->setting_name) ? 'has-error' : ''}} row mb-3">
                    {!! Form::label($item->setting_name, trans('settings.' . $item->setting_name), ['class' => 'col-md-2 form-label']) !!}
                    <div class="col-md-8">
                        {!! Form::input($item->type, $item->setting_name, $item->setting_value, ['class' => 'form-control']) !!}
                        {!! $errors->first($item->setting_name, '<p class="help-block">:message</p>') !!}
                        @if ($item->type == 'file')
                            <img id="" src="{{ $item->setting_value }}" width="100px"
                            class="image-holder mt-3">
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>