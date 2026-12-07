@extends('backend.layouts.app')

@section('title', 'Admins — LIVA')

@push('styles')
    <link rel="stylesheet" href="https://cdn.datatables.net/2.1.8/css/dataTables.dataTables.min.css">
@endpush

@section('content')
    <div class="container-fluid">
        <div class="mb-3">
            <h4 class="mb-0">Admins</h4>
        </div>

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
