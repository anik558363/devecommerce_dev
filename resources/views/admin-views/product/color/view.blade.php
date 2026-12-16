@extends('layouts.admin.app')

@section('title', translate('color'))

@section('content')
    <div class="content container-fluid">
        <div class="mb-3">
            <h2 class="h1 mb-0 d-flex gap-2 align-items-center">
                <img src="{{ dynamicAsset(path: 'public/assets/new/back-end/img/attribute.png') }}" alt="">
                {{ translate('color_Setup') }}
            </h2>
        </div>

        <div class="row">
            <div class="col-md-12 mb-3">
                <div class="card">
                    <div class="card-body">
                        <form action="{{ route('admin.color.store') }}" method="post" class="text-start">
                            @csrf
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label" for="name">{{ translate('color_Name') }} <span class="text-danger">*</span></label>
                                        <input type="text" name="name" class="form-control" id="name" placeholder="{{ translate('enter_Color_Name') }}" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label" for="code">{{ translate('color_Code') }} <span class="text-danger">*</span></label>
                                        <input type="color" name="code" class="form-control form-control-color w-100" id="code" value="#000000" required>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex flex-wrap gap-2 justify-content-end mt-4">
                                <button type="reset" class="btn btn-secondary">{{ translate('reset') }}</button>
                                <button type="submit" class="btn btn-primary">{{ translate('submit') }}</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-12">
                <div class="card">
                    <div class="card-body d-flex flex-column gap-20">
                        <div class="d-flex justify-content-between align-items-center gap-20 flex-wrap">
                            <h3 class="mb-0 d-flex align-items-center gap-2">{{ translate('color_list') }}
                                <span class="badge text-dark bg-body-secondary fw-semibold rounded-50">{{ $colors->total() }}</span>
                            </h3>
                            <div class="flex-grow-1 max-w-280">
                                <form action="{{ url()->current() }}" method="get">
                                    @csrf
                                    <div class="input-group">
                                        <input id="datatableSearch_" type="search" name="searchValue" class="form-control" placeholder="{{ translate('search_by_Color_Name') }}" aria-label="Search orders" value="{{ request('searchValue') }}" required>
                                        <div class="input-group-append search-submit">
                                            <button type="submit"><i class="fi fi-rr-search"></i></button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-hover table-borderless align-middle">
                                <thead class="text-capitalize">
                                <tr>
                                    <th class="text-center">{{ translate('SL') }}</th>
                                    <th class="text-center">{{ translate('color_Name') }}</th>
                                    <th class="text-center">{{ translate('color_Code') }}</th>
                                    <th class="text-center">{{ translate('action') }}</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($colors as $key => $color)
                                    <tr>
                                        <td class="text-center">{{ $colors->firstItem() + $key }}</td>
                                        <td class="text-center">{{ $color->name }}</td>
                                        <td class="text-center">
                                            <div class="d-flex justify-content-center align-items-center gap-2">
                                                <span class="badge" style="background-color: {{ $color->code }}; width: 20px; height: 20px; border-radius: 50%; border: 1px solid #ccc;"></span>
                                                {{ $color->code }}
                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex justify-content-center gap-2">
                                                <a class="btn btn-outline-info btn-sm square-btn"
                                                    title="{{ translate('edit') }}"
                                                    data-bs-toggle="modal" data-bs-target="#editModal{{ $color->id }}">
                                                    <i class="fi fi-sr-edit"></i>
                                                </a>
                                                <a class="btn btn-outline-danger btn-sm delete-data square-btn"
                                                   title="{{ translate('delete') }}"
                                                   data-id="color-{{ $color->id }}">
                                                    <i class="fi fi-sr-trash"></i>
                                                </a>
                                                <form action="{{ route('admin.color.delete') }}" method="post" id="color-{{ $color->id }}">
                                                    @csrf 
                                                    <input type="hidden" name="id" value="{{ $color->id }}">
                                                </form>
                                            </div>
                                        </td>
                                    </tr>

                                    <!-- Edit Modal -->
                                    <div class="modal fade" id="editModal{{ $color->id }}" tabindex="-1" aria-labelledby="editModalLabel{{ $color->id }}" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="editModalLabel{{ $color->id }}">{{ translate('edit_Color') }}</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <form action="{{ route('admin.color.update') }}" method="post">
                                                    @csrf
                                                    <div class="modal-body">
                                                        <input type="hidden" name="id" value="{{ $color->id }}">
                                                        <div class="form-group mb-3">
                                                            <label class="form-label" for="edit_name">{{ translate('color_Name') }} <span class="text-danger">*</span></label>
                                                            <input type="text" name="name" class="form-control" value="{{ $color->name }}" required>
                                                        </div>
                                                        <div class="form-group mb-3">
                                                            <label class="form-label" for="edit_code">{{ translate('color_Code') }} <span class="text-danger">*</span></label>
                                                            <input type="color" name="code" class="form-control form-control-color w-100" value="{{ $color->code }}" required>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ translate('close') }}</button>
                                                        <button type="submit" class="btn btn-primary">{{ translate('save_changes') }}</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                        
                        <div class="table-responsive mt-4">
                            <div class="d-flex justify-content-lg-end">
                                {{ $colors->links() }}
                            </div>
                        </div>

                        @if(count($colors)==0)
                            @include('layouts.admin.partials._empty-state', ['text' => 'no_color_found', 'image' => 'default'])
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script')
    <script>
        $('.delete-data').on('click', function () {
            let id = $(this).data('id');
            Swal.fire({
                title: '{{translate('are_you_sure_delete_this_color')}}?',
                text: "{{translate('you_will_not_be_able_to_revert_this')}}!",
                type: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: '{{translate('yes_delete_it')}}!',
                cancelButtonText: '{{translate('cancel')}}',
                reverseButtons: true
            }).then((result) => {
                if (result.value) {
                    $('#' + id).submit();
                }
            })
        });
    </script>
@endpush
