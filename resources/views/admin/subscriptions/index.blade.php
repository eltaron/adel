@extends('admin.layouts.app')
@push('style')
    <style>
        .show-more-btn {
            background-color: transparent;
            border: none;
            color: #c84747;
            width: fit-content
        }
    </style>
@endpush
@section('content')
    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-12">
                <div class="card mb-4">
                    <div class="card-header pb-0 d-flex justify-content-between">
                        <h4>{{ __('admin.' . $title) }}</h4>
                    </div>
                    <div class="card-body ">
                        <div class="table-responsive p-0">
                            <table id="example" class="table table-bordered border-light text-center" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>{{ __('admin.Email') }}</th>
                                        <th>{{ __('admin.Action') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($data as $i => $item)
                                        <tr>
                                            <td>{{ $i + 1 }}</td>
                                            <td>{{ $item->email }}</td>
                                            <td>
                                                <button class="btn btn-danger" data-bs-toggle="modal"
                                                    onclick="deleteItem(`{{ $item->id }}`)"
                                                    data-bs-target="#delete">{{ __('admin.Delete') }}
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @include('admin.includes.models.delete')
@endsection
