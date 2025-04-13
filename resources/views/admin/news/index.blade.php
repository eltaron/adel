@extends('admin.layouts.app')
@push('style')
@endpush
@section('content')
    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-12">
                <div class="card mb-4">
                    <div class="card-header pb-0 d-flex justify-content-between">
                        <h4>{{ __('admin.' . $title) }}</h4>
                        <button class="btn btn-light" data-bs-toggle="modal" data-bs-target="#add"> +
                            {{ __('admin.Add New Item') }}</button>
                    </div>
                    <div class="card-body ">
                        <div class="row">
                            @forelse ($data as $i => $item)
                                <div class="col-md-6 col-lg-4 mb-4">
                                    <div class="card h-100 shadow-sm border border-light">
                                        <img src="{{ env('APP_URL') . asset($item->img) }}" class="card-img-top"
                                            style="height: 200px; object-fit: cover;" alt="{{ $item->name }}">

                                        <div class="card-body d-flex flex-column px-1">
                                            <h5 class="card-title text-center">
                                                {{ \Illuminate\Support\Str::limit($item->title, 24, '...') }}
                                            </h5>
                                            <p class="card-text text-muted px-2 text-center">
                                                {{ \Illuminate\Support\Str::limit($item->discription, 100, '...') }}
                                            </p>

                                            <div class="mt-auto d-flex justify-content-center flex-wrap">
                                                <button class="btn btn-info btn-sm px-4"
                                                    onclick="window.location.href='{{ url('news/show/' . $item->id) }}'">
                                                    <i class="fa fa-eye me-1"></i> {{ __('admin.Show') }}
                                                </button>

                                                <button class="btn btn-success btn-sm px-4 mx-2" data-bs-toggle="modal"
                                                    onclick="editItem(`{{ $item }}`)" data-bs-target="#edit">
                                                    <i class="fa fa-edit me-1"></i> {{ __('admin.Update') }}
                                                </button>

                                                <button class="btn btn-danger btn-sm px-4" data-bs-toggle="modal"
                                                    onclick="deleteItem(`{{ $item->id }}`)" data-bs-target="#delete">
                                                    <i class="fa fa-trash me-1"></i> {{ __('admin.Delete') }}
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @empty

                                <div class="col-12 d-flex justify-content-center align-items-center"
                                    style="min-height: 100px;">
                                    <div class="text-center">

                                        <h5 class="mt-3 text-muted">{{ __('admin.There is no news yet.') }}</h5>
                                    </div>
                                </div>
                            @endforelse
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
    @include('admin.includes.models.add')
    @include('admin.includes.models.edit')
    @include('admin.includes.models.delete')
    @push('script')
    @endpush
@endsection
