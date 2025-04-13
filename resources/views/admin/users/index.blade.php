@extends('admin.layouts.app')
@push('style')
@endpush
@section('content')
    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-12">
                <div class="card mb-4">
                    <div class="card-header pb-0 d-flex justify-content-between">
                        <h4>{{ $title }}</h4>
                    </div>
                    <div class="card-body ">
                        <div class="table-responsive p-0">
                            <table id="example" class="text-center table table-dark table-hover" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>{{ __('admin.name') }}</th>
                                        <th>{{ __('admin.Email') }}</th>
                                        <th>{{ __('admin.Action') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($data as $i => $item)
                                        <tr>
                                            <td>{{ $i + 1 }}</td>
                                            <td>
                                                {{ $item->name }}
                                            </td>
                                            <td>{{ $item->email }}</td>
                                            <td>
                                                <button class="btn btn-danger" onclick="deleteItem(`{{ $item->id }}`)"
                                                    data-bs-toggle="modal" data-bs-target="#delete">{{ __('admin.Delete') }}
                                                </button>
                                                <button class="btn btn-success" data-bs-toggle="modal"
                                                    onclick="editItem(`{{ $item }}`)"
                                                    data-bs-target="#edit">{{ __('admin.Update') }}</button>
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
        @include('admin.includes.models.edit')
        @include('admin.includes.models.delete')
        @push('script')
        @endpush
    @endsection
