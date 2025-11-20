@if (session()->get('flash_success'))
$.gritter.add({
	title: '{{__('alerts.general.success')}}',
	text: '{{ session()->get('flash_success') }}',
    class_name: 'gritter-success',
});
@elseif (session()->get('flash_warning'))
$.gritter.add({
    title: '{{__('alerts.general.warning')}}',
    text: '{{ session()->get('flash_warning') }}',
    class_name: 'gritter-warning',
});
@elseif (session()->get('flash_info'))
$.gritter.add({
    title: '{{__('alerts.general.info')}}',
    text: '{{ session()->get('flash_info') }}',
    class_name: 'gritter-info',
});
@elseif (session()->get('flash_danger'))
$.gritter.add({
    title: '{{__('alerts.general.error')}}',
    text: '{{ session()->get('flash_danger') }}',
    class_name: 'gritter-danger',
});
@elseif (session()->get('flash_message'))
$.gritter.add({
    title: '{{__('alerts.general.message')}}',
    text: '{{ session()->get('flash_message') }}',
    class_name: 'gritter-light',
});
@endif
