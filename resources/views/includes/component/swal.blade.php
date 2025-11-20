@if (session()->get('flash_success'))
Swal2.fire({
     title: "{{__('alerts.general.success')}}",
     text: "{!! session()->get('flash_success') !!}",
     icon: "success",
     showConfirmButton: true,
     showCancelButton: false,
     confirmButtonText: "OK",
     timer: 5000,
});
@elseif (session()->get('flash_warning'))
Swal2.fire({
     title: "{{__('alerts.general.warning')}}",
     text: "{!! session()->get('flash_warning') !!}",
     icon: "warning",
     showConfirmButton: true,
     showCancelButton: false,
     confirmButtonText: "OK",
     timer: 5000,
});
@elseif (session()->get('flash_info'))
Swal2.fire({
     title: "{{__('alerts.general.info')}}",
     text: "{!! session()->get('flash_info') !!}",
     icon: "info",
     showConfirmButton: true,
     showCancelButton: false,
     confirmButtonText: "OK",
     timer: 5000,
});
@elseif (session()->get('flash_danger'))
Swal2.fire({
     title: "{{__('alerts.general.error')}}",
     text: "{!! session()->get('flash_danger') !!}",
     icon: "error",
     showConfirmButton: true,
     showCancelButton: false,
     confirmButtonText: "OK",
     timer: 5000,
});
@elseif (session()->get('flash_message'))
Swal2.fire({
     title: "{{__('alerts.general.message')}}",
     text: "{!! session()->get('flash_message') !!}",
     icon: "success",
     showConfirmButton: true,
     showCancelButton: false,
     confirmButtonText: "OK",
     timer: 5000,
});
@endif
