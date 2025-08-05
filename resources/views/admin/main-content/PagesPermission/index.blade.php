@extends('admin.layouts.master')
@section('title', 'Pages Permission')
@section('main-content')

    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="row">
            <div class="col-md-12">
                <div class="card-body pt-0">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h4 class="card-title mb-0">Pages Permission</h4>
                        <a href="{{ url('/admin/add-page-permission') }}" class="btn btn-success">
                            <i class="bx bx-plus"></i> Add Permission
                        </a>
                    </div>
                    <p class="card-text text-muted mb-4">Manage the permissions for different pages below.</p>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th scope="col">Page Name</th>
                                    <th scope="col">Permission</th>
                                    <th scope="col" class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($pages as $page)
                                    <tr>
                                        <td>
                                            <span class="fw-semibold">{{ $page->page_name }}</span>
                                        </td>
                                        <td>
                                            <span class="badge bg-info text-dark">{{ $page->view_permission }}</span>
                                        </td>
                                        <td class="text-center">
                                            <a href="{{ url('/admin/edit-page-permission/' . $page->id) }}"
                                               class="btn btn-sm btn-outline-primary me-1" title="Edit">
                                                <i class="bx bx-edit"></i> Edit
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center text-muted">No pages found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>


@endsection
