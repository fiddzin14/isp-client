<h1 class="page-header d-print-none">{{ trans('category.singular') }}
</h1>

<div class="row">
    <div class="col-md-12 ui-sortable">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-condensed table-striped">
                        <tbody>
                            <tr>
                                <th>{{ trans('category.category_id') }}</th>
                                <td>{{ $category->category_id }}</td>
                            </tr>
                            <tr>
                                <th> {{ trans('category.category_name') }} </th>
                                <td> {{ $category->category_name }} </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
