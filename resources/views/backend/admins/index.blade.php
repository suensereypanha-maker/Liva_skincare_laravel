@extends('backend.layouts.app')

@section('title', 'Admins — LIVA')

@push('styles')
    <link rel="stylesheet" href="https://cdn.datatables.net/2.1.8/css/dataTables.dataTables.min.css">
@endpush

@section('content')
    <div class="container-fluid">

        {{-- Header --}}
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="mb-0">All User Admin</h4>

            <a href="{{ route('admin.admins.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i>
                Add Admin
            </a>
        </div>

        {{-- DataTable --}}
        <div class="table-responsive">
            {!! $dataTable->table() !!}
        </div>

    </div>
@endsection

@push('scripts')
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/2.1.8/js/dataTables.min.js"></script>
    {!! $dataTable->scripts() !!}
@endpush
