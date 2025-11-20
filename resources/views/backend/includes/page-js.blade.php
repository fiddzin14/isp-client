<script src="https://code.jquery.com/jquery-3.7.0.min.js" integrity="sha256-2Pmvv0kuTBOenSvLm6bvfBSSHrUJ+3A7x6P5Ebd07/g=" crossorigin="anonymous"></script>
<script src="{{ URL::asset('build/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ URL::asset('build/libs/simplebar/simplebar.min.js') }}"></script>
<script src="{{ URL::asset('build/libs/node-waves/waves.min.js') }}"></script>
<script src="{{ URL::asset('build/libs/feather-icons/feather.min.js') }}"></script>
<script src="{{ URL::asset('build/js/pages/plugins/lord-icon-2.1.0.js') }}"></script>
<script src="{{ URL::asset('build/js/plugins.js') }}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/js-cookie/2.0.4/js.cookie.min.js"></script>
{{-- <script src="https://code.jquery.com/jquery-3.7.0.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script> --}}
<script src="{{ URL::asset('build/libs/sweetalert2/sweetalert2.min.js') }}"></script>
<script src="/js/ribuan.js"></script>

@stack('before-scripts')
<script>
var app_url = '{{ url('/') }}';
// $(document).ready(function() {
// 	App.init();
// });
@include('backend.includes.component.swal')
// @include('backend.includes.component.gritters')
</script>
@include('backend.includes.component.ga')
@stack('after-scripts')
{{-- <script>
    const data_shift = JSON.parse('{!! json_encode(get_data_shift()) !!}');
    var current_shift = '{{ current_shift() }}';
    
    var getTotalTransaction = function () {
        $.ajax({
            url: '{{ route('admin.cashier.cashier-transaction.get-transaction') }}',
            type: "POST",
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data: {
                transaction_id: data_shift.transaction_id,
            },
            dataType: 'json',
            success: function(res) {
                if (res.status == 'error') {
                    console.log('error');

                    return false;
                }
                setRibuanBlur('#total_transaction', res.total_order);
                setRibuanBlur('#total_expense', res.total_expense);
            },
            error : function (xhr) {
                console.log('error get data');
            }
        });
    }

    var getDataTransaction = function () {
        if (data_shift.length < 1) {
            action = '{{ route('admin.cashier.cashier-transaction.store') }}';
            $('#id').val('');
            $('#status').val(0);
            $('#shift').val(current_shift);
            setRibuanBlur('#initial_amount', 0);
            setRibuanBlur('#total_transaction', 0);
            setRibuanBlur('#total_expense', 0);
            $('#notes').val('');
        }else{
            action = '/admin/cashier/cashier-transaction/' + data_shift.id;
            $('#id').val(data_shift.id);
            $('#status').val(data_shift.status);
            $('#shift').val(data_shift.shift_relation.shift_name);
            setRibuanBlur('#initial_amount', data_shift.initial_amount);
            $('#notes').val(data_shift.notes);
            getTotalTransaction();
        }

        $('#cashier-form').attr('action', action);
    }

    $(function () {
        elementRibuan('#initial_amount');
        $('#initial_amount').trigger("blur");
 
        elementRibuan('#total_transaction');
        $('#total_transaction').trigger("blur");
 
        elementRibuan('#total_expense');
        $('#total_expense').trigger("blur");

        $('#btn-cashier').on('click', function (e) {
            e.preventDefault();
            getDataTransaction();
            $('#cashier-modal').modal('show');
        });
    });
</script> --}}
<script src="{{ URL::asset('build/js/app.js') }}"></script>