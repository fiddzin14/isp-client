<h1 class="page-header d-print-none">{{ trans('outlet.singular') }}
</h1>

<div class="row">
    <div class="col-md-12 ui-sortable">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-condensed table-striped">
                        <tbody>
                            <tr>
                                <th>{{ trans('outlet.outlet_code') }}</th>
                                <td>{{ $outlet->outlet_code }}</td>
                            </tr>
                            <tr>
                                <th> {{ trans('outlet.outlet_name') }} </th>
                                <td> {{ $outlet->outlet_name }} </td>
                            </tr>
                            <tr>
                                <th> {{ trans('outlet.manager') }} </th>
                                <td> {{ $outlet->manager }} </td>
                            </tr>
                            <tr>
                                <th> {{ trans('outlet.pic') }} </th>
                                <td> {{ $outlet->pic }} </td>
                            </tr>
                            <tr>
                                <th> {{ trans('outlet.pic_contact') }} </th>
                                <td> {{ $outlet->pic_contact }} </td>
                            </tr>
                            <tr>
                                <th> {{ trans('outlet.email') }} </th>
                                <td> {{ $outlet->email }} </td>
                            </tr>
                            </tr>
                            <tr>
                                <th> {{ trans('outlet.outlet_type') }} </th>
                                <td> {{ $outlet->outlet_type }} </td>
                            </tr>
                            <tr>
                                <th> {{ trans('outlet.address') }} </th>
                                <td> {{ $outlet->address }} </td>
                            </tr>
                            <tr>
                                <th> {{ trans('outlet.province') }} </th>
                                <td> {{ $outlet->province }} </td>
                            </tr>
                            <tr>
                                <th> {{ trans('outlet.city') }} </th>
                                <td> {{ $outlet->city }} </td>
                            </tr>
                            <tr>
                                <th> {{ trans('outlet.kecamatan') }} </th>
                                <td> {{ $outlet->kecamatan }} </td>
                            </tr>
                            <tr>
                                <th> {{ trans('outlet.kelurahan') }} </th>
                                <td> {{ $outlet->kelurahan }} </td>
                            </tr>
                            <tr>
                                <th> {{ trans('outlet.kode_pos') }} </th>
                                <td> {{ $outlet->kode_pos }} </td>
                            </tr>
                            <tr>
                                <th> {{ trans('outlet.longitude') }} </th>
                                <td> {{ $outlet->longitude }} </td>
                            </tr>
                            <tr>
                                <th> {{ trans('outlet.latitude') }} </th>
                                <td> {{ $outlet->latitude }} </td>
                            </tr>
                            <tr>
                                <th> {{ trans('outlet.description') }} </th>
                                <td> {{ $outlet->description }} </td>
                            </tr>
                            <tr>
                                <th> {{ trans('outlet.is_active') }} </th>
                                <td>{!! $outlet->status_label !!} </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
