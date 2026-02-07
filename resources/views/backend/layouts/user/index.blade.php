@extends('backend.app')

@section('title', 'User List')

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
@endpush
@section('content')
    {{-- PAGE-HEADER --}}
    <div class="page-header">
        <div>
            <h1 class="page-title">User's List</h1>
        </div>
        <div class="ms-auto pageheader-btn">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="javascript:void(0);">Table</a></li>
                <li class="breadcrumb-item active" aria-current="page">User</li>
            </ol>
        </div>
    </div>
    {{-- PAGE-HEADER --}}

    <div class="row row-sm">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header border-bottom"
                     style="margin-bottom: 0; display: flex; justify-content: space-between;">
                    <h3 class="card-title">Create New User</h3>
                    <a href="{{ route('user.create') }}" class="btn btn-primary">Create New User</a>
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                         <div class="row mb-3 align-items-end">
                            <div class="col-md-3">
                                <label class="form-label fw-bold">Select User Role</label>
                                <select id="type-filter" class="form-select">
                                    <option value="">All Types</option>
                                    <option value="User">User</option>
                                    <option value="Consultant">Consultant</option>
                                    <option value="Admin">Admin</option>
                                </select>
                            </div>

                            <div class="col-md-3">
                                <label class="form-label fw-bold">Select Member Type</label>
                                <select id="member_filter" class="form-select">
                                    <option value="">All Types</option>
                                    <option value="Muso">Muso</option>
                                    <option value="Operative">Co-Operative</option>
                                </select>
                            </div>
                            <div class="col-md-6 text-end">
                                <a href="{{ route('export.users') }}" class="btn btn-success"> <i class="fa-solid fa-file-excel"></i> Export Users Data</a>
                            </div>
                        </div>
                        <table class="table table-bordered text-nowrap border-bottom w-100" id="datatable">
                            <thead>
                                <tr>
                                    <th class="wd-15p border-bottom-0">#</th>
                                    <th class="wd-15p border-bottom-0">Name</th>
                                    <th class="wd-15p border-bottom-0">Email</th>
                                    <th class="wd-15p border-bottom-0">Profile Picture</th>
                                    <th class="wd-15p border-bottom-0">User's Role</th>
                                    <th class="wd-15p border-bottom-0">Member Type</th>
                                    <th class="wd-15p border-bottom-0">Status</th>
                                    <th class="wd-15p border-bottom-0">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                {{-- dynamic data --}}
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {

            $.ajaxSetup({
                headers: {
                    "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
                }
            });
            if (!$.fn.DataTable.isDataTable('#datatable')) {
                let dTable = $('#datatable').DataTable({
                    order: [],
                    lengthMenu: [
                        [10, 25, 50, 100, -1],
                        [10, 25, 50, 100, "All"]
                    ],
                    processing: true,
                    responsive: true,
                    serverSide: true,

                    language: {
                        processing: `<div class="text-center">
                            <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
                            <span class="visually-hidden">Loading...</span>
                          </div>
                            </div>`
                    },

                    scroller: {
                        loadingIndicator: false
                    },
                    pagingType: "full_numbers",
                    dom: "<'row justify-content-between table-topbar'<'col-md-2 col-sm-4 px-0'l><'col-md-2 col-sm-4 px-0'f>>tipr",
                    ajax: {
                        url: "{{ route('user.index') }}",
                        type: "GET",
                        data: function (d) {
                            d.type_filter = $('#type-filter').val() || "";
                            d.member_filter = $('#member_filter').val() || "";
                        }
                    },

                    columns: [{
                            data: 'DT_RowIndex',
                            name: 'DT_RowIndex',
                            orderable: false,
                            searchable: false
                        },
                        {
                            data: 'name',
                            name: 'name',
                            orderable: true,
                            searchable: true
                        },
                        {
                            data: 'email',
                            name: 'email',
                            orderable: true,
                            searchable: true
                        },
                        {
                            data: 'avatar',
                            name: 'avatar',
                            orderable: true,
                            searchable: true
                        },
                        {
                            data: 'role',
                            name: 'role',
                            orderable: true,
                            searchable: true
                        },
                        {
                            data: 'member_type',
                            name: 'member_type',
                            orderable: true,
                            searchable: true
                        },
                        {
                            data: 'status',
                            name: 'status',
                            orderable: false,
                            searchable: false
                        },
                        {
                            data: 'action',
                            name: 'action',
                            orderable: false,
                            searchable: false
                        },
                    ],
                });

                dTable.buttons().container().appendTo('#file_exports');
                new DataTable('#example', {
                    responsive: true
                });
            }
        });

        // Status Change Confirm Alert
        function showStatusChangeAlert(id, newStatus) {
            event.preventDefault();

            Swal.fire({
                title: 'Are you sure?',
                text: 'You want to update the status?',
                icon: 'info',
                showCancelButton: true,
                confirmButtonText: 'Yes',
                cancelButtonText: 'No',
            }).then((result) => {
                if (result.isConfirmed) {
                    statusChange(id, newStatus);
                }
            });
        }

        // function statusChange(id, newStatus) {
        //     let url = '{{ route('user.status', ':id') }}';
        //     $.ajax({
        //         type: "POST",
        //         url: url.replace(':id', id),
        //         data: {
        //             _token: '{{ csrf_token() }}',
        //             status: newStatus
        //         },
        //         success: function(resp) {
        //             $('#datatable').DataTable().ajax.reload();
        //             if (resp.success === true) {
        //                 toastr.success(resp.message);
        //             } else {
        //                 toastr.error(resp.message || 'Failed to update status.');
        //             }
        //         },
        //         error: function() {
        //             toastr.error('An error occurred while updating the status.');
        //         }
        //     });
        // }

        // delete Confirm
        function showDeleteConfirm(id) {
            event.preventDefault();
            Swal.fire({
                title: 'Are you sure you want to delete this record?',
                text: 'If you delete this, it will be gone forever.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!',
            }).then((result) => {
                if (result.isConfirmed) {
                    deleteItem(id);
                }
            });
        }

        function deleteItem(id) {
            let url = '{{ route('user.destroy', ':id') }}';
            let csrfToken = '{{ csrf_token() }}';
            $.ajax({
                type: "DELETE",
                url: url.replace(':id', id),
                headers: {
                    'X-CSRF-TOKEN': csrfToken
                },
                success: function(resp) {
                    $('#datatable').DataTable().ajax.reload();
                    if (resp['t-success']) {
                        toastr.success(resp.message);
                    } else {
                        toastr.error(resp.message);
                    }
                },
                error: function(error) {
                    toastr.error('An error occurred. Please try again.');
                }
            });
        }
        $('#type-filter').on('change', function () {
            $('#datatable').DataTable().draw();
        });
        
        $('#member_filter').on('change', function () {
            $('#datatable').DataTable().draw();
        });
    </script>
@endpush
