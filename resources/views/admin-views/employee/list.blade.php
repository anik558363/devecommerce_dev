@extends('layouts.admin.app')

@section('title', translate('employee_list'))

@section('content')
    <div class="content container-fluid">
        <div class="mb-3">
            <h2 class="h1 mb-0 text-capitalize d-flex align-items-center gap-2">
                <img src="{{dynamicAsset(path: 'public/assets/back-end/img/employee.png')}}" width="20" alt="">
                {{translate('employee_list')}}
                <span class="badge badge-soft-dark radius-50 fs-12">{{ $employees->total() }}</span>
            </h2>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between gap-3 flex-wrap align-items-center mb-4">
                    <form action="{{ url()->current() }}" method="GET" class="d-flex gap-3 flex-wrap align-items-center">
                        <div class="input-group max-w-360px">
                            <input
                                type="search"
                                name="searchValue"
                                class="form-control"
                                placeholder="{{ translate('search_by_name').','.translate('_phone_or_email') }}"
                                value="{{ request('searchValue') }}"
                            >
                            <div class="input-group-append search-submit">
                                <button type="submit">
                                    <i class="fi fi-rr-search"></i>
                                </button>
                            </div>
                        </div>

                        <div class="min-w-200px">
                            <select class="form-select" name="admin_role_id" onchange="this.form.submit()">
                                <option value="all">{{ translate('all_roles') }}</option>
                                @foreach($employee_roles as $role)
                                    <option value="{{ $role->id }}" {{ request('admin_role_id', 'all') == $role->id ? 'selected' : '' }}>
                                        {{ ucfirst($role->name) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </form>

                    <div class="d-flex justify-content-end gap-3 flex-wrap">
                        <a
                            class="btn btn-outline-primary text-nowrap"
                            href="{{ route('admin.employee.export', ['searchValue' => request('searchValue'), 'role' => request('admin_role_id', 'all')]) }}"
                        >
                            <img width="14" src="{{dynamicAsset(path: 'public/assets/back-end/img/excel.png')}}" class="excel" alt="">
                            <span class="ps-2">{{ translate('export') }}</span>
                        </a>

                        <a href="{{ route('admin.employee.add-new') }}" class="btn btn-primary text-nowrap">
                            <i class="fi fi-rr-plus-small"></i>
                            {{ translate('add_new_employee') }}
                        </a>
                    </div>
                </div>

                <div class="table-responsive datatable-custom">
                    <table class="table table-hover table-borderless table-thead-bordered align-middle card-table">
                        <thead class="thead-light thead-50 text-capitalize table-nowrap">
                            <tr>
                                <th>{{ translate('SL') }}</th>
                                <th>{{ translate('employee') }}</th>
                                <th>{{ translate('contact_info') }}</th>
                                <th>{{ translate('role') }}</th>
                                <th>{{ translate('joined_date') }}</th>
                                <th class="text-center">{{ translate('status') }}</th>
                                <th class="text-center">{{ translate('action') }}</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($employees as $key => $employee)
                                <tr>
                                    <td>{{ $employees->firstItem() + $key }}</td>
                                    <td>
                                        <div class="media align-items-center gap-10">
                                            <img
                                                class="rounded-circle aspect-1"
                                                width="50"
                                                src="{{ getStorageImages(path: $employee->image_full_url, type: 'backend-profile') }}"
                                                alt="{{ translate('employee') }}"
                                            >
                                            <div class="media-body overflow-hidden text-truncate">
                                                <a class="text-dark text-hover-primary" href="{{ route('admin.employee.view', ['id' => $employee['id']]) }}">
                                                    {{ $employee->name }}
                                                </a>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex flex-column gap-1">
                                            <a class="text-dark text-hover-primary" href="mailto:{{ $employee->email }}">{{ $employee->email }}</a>
                                            <a class="text-dark text-hover-primary" href="tel:{{ $employee->phone }}">{{ $employee->phone }}</a>
                                        </div>
                                    </td>
                                    <td>{{ $employee?->role?->name ?? translate('role_not_found') }}</td>
                                    <td>{{ date('d M Y', strtotime($employee->created_at)) }}</td>
                                    <td>
                                        <form action="{{ route('admin.employee.status') }}" method="post" id="employee-status-{{ $employee['id'] }}-form" class="no-reload-form">
                                            @csrf
                                            <input type="hidden" name="id" value="{{ $employee['id'] }}">
                                            <label class="switcher mx-auto" for="employee-status-{{ $employee['id'] }}">
                                                <input
                                                    class="switcher_input custom-modal-plugin"
                                                    type="checkbox"
                                                    value="1"
                                                    name="status"
                                                    id="employee-status-{{ $employee['id'] }}"
                                                    {{ $employee->status == 1 ? 'checked' : '' }}
                                                    data-modal-type="input-change-form"
                                                    data-modal-form="#employee-status-{{ $employee['id'] }}-form"
                                                    data-on-image="{{ dynamicAsset(path: 'public/assets/new/back-end/img/modal/employee-on.png') }}"
                                                    data-off-image="{{ dynamicAsset(path: 'public/assets/new/back-end/img/modal/employee-off.png') }}"
                                                    data-on-title="{{ translate('want_to_turn_on_employee_status').'?'}}"
                                                    data-off-title="{{ translate('want_to_turn_off_employee_status').'?'}}"
                                                    data-on-message="<p>{{ translate('if_enabled_this_employee_can_log_in_to_the_system') }}</p>"
                                                    data-off-message="<p>{{ translate('if_disabled_this_employee_cannot_log_in_to_the_system') }}</p>"
                                                    data-on-button-text="{{ translate('turn_on') }}"
                                                    data-off-button-text="{{ translate('turn_off') }}"
                                                >
                                                <span class="switcher_control"></span>
                                            </label>
                                        </form>
                                    </td>
                                    <td>
                                        <div class="d-flex justify-content-center gap-2">
                                            <a class="btn btn-outline-info icon-btn" href="{{ route('admin.employee.view', ['id' => $employee['id']]) }}" title="{{ translate('view') }}">
                                                <i class="fi fi-rr-eye"></i>
                                            </a>
                                            <a class="btn btn-outline-primary icon-btn" href="{{ route('admin.employee.update', [$employee['id']]) }}" title="{{ translate('edit') }}">
                                                <i class="fi fi-rr-pencil"></i>
                                            </a>
                                            <a class="btn btn-outline-danger icon-btn delete-data" href="javascript:" data-id="employee-{{ $employee['id'] }}" title="{{ translate('delete') }}">
                                                <i class="fi fi-rr-trash"></i>
                                            </a>
                                        </div>
                                        <form action="{{ route('admin.employee.delete', [$employee['id']]) }}" method="post" id="employee-{{ $employee['id'] }}">
                                            @csrf
                                            @method('delete')
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="table-responsive mt-4">
                    <div class="px-4 d-flex justify-content-end">
                        {!! $employees->links() !!}
                    </div>
                </div>

                @if($employees->isEmpty())
                    @include('layouts.admin.partials._empty-state', ['text' => 'no_employee_found', 'image' => 'default'])
                @endif
            </div>
        </div>
    </div>
@endsection