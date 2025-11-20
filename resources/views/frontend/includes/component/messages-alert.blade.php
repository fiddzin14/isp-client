@if (session()->get('flash_success'))
<div class="alert alert-success" role="alert">
    {!! session()->get('flash_success') !!}
</div>
@elseif (session()->get('flash_warning'))
<div class="alert alert-warning" role="alert">
    {!! session()->get('flash_warning') !!}
</div>
@elseif (session()->get('flash_info'))
<div class="alert alert-info" role="alert">
    {!! session()->get('flash_info') !!}
</div>
@elseif (session()->get('flash_danger'))
<div class="alert alert-danger" role="alert">
    {!! session()->get('flash_danger') !!}
</div>
@elseif (session()->get('flash_message'))
<div class="alert alert-info" role="alert">
    {!! session()->get('flash_message') !!}
</div>
@endif
