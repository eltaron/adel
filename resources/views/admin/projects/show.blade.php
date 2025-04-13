@extends('admin.layouts.app')
@push('style')
@endpush
@section('content')
    <div class="container my-5">
        <h2 class="mb-4">تفاصيل المشروع</h2>

        {{-- Project Details Form --}}
        <form method="POST" action="{{ route('admin.project.updateDetail', $project->id) }}">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-md-4">
                    <label>الموقف (Parking)</label>
                    <input type="text" name="parking" value="{{ $project->detail->parking ?? '' }}" class="form-control">
                </div>
                <div class="col-md-4">
                    <label>المخزن (Warehouse)</label>
                    <input type="text" name="warehouse" value="{{ $project->detail->warehouse ?? '' }}"
                        class="form-control">
                </div>
                <div class="col-md-4">
                    <label>المصعد (Elevator)</label>
                    <input type="text" name="elevator" value="{{ $project->detail->elevator ?? '' }}"
                        class="form-control">
                </div>
                <div class="col-md-4">
                    <label>مساحة</label>
                    <input type="text" name="area" value="{{ $project->detail->area ?? '' }}" class="form-control">
                </div>
                <div class="col-md-4">
                    <label>عدد الغرف</label>
                    <input type="number" name="room" value="{{ $project->detail->room ?? '' }}" class="form-control">
                </div>
                <div class="col-md-4">
                    <label>عدد الحمامات</label>
                    <input type="number" name="bathroom" value="{{ $project->detail->bathroom ?? '' }}"
                        class="form-control">
                </div>
                <div class="col-md-4">
                    <label>سعر</label>
                    <input type="number" name="price" value="{{ $project->detail->price ?? '' }}" class="form-control">
                </div>
                <div class="col-md-4">
                    <label>نظام التبريد</label>
                    <input type="text" name="cooling_sys" value="{{ $project->detail->cooling_sys ?? '' }}"
                        class="form-control">
                </div>
                <div class="col-md-4">
                    <label>مادة الأرضية (Floor Material)</label>
                    <input type="text" name="floor_material" value="{{ $project->detail->floor_material ?? '' }}"
                        class="form-control">
                </div>

                <div class="col-md-4">
                    <label>مادة النوافذ (Window Material)</label>
                    <input type="text" name="window_material" value="{{ $project->detail->window_material ?? '' }}"
                        class="form-control">
                </div>

                <div class="col-md-4">
                    <label>نظام التدفئة (Heating System)</label>
                    <input type="text" name="heating_sys" value="{{ $project->detail->heating_sys ?? '' }}"
                        class="form-control">
                </div>

                <div class="col-md-12">
                    <label>الموقع (Location)</label>
                    <textarea name="location" class="form-control" rows="3">{{ $project->detail->location ?? '' }}</textarea>
                </div>
            </div>

            <button class="btn btn-success mt-3">حفظ التعديلات</button>
        </form>

        <hr class="my-5">

        {{-- Project Interests --}}
        <h2 class="mb-4">طلبات المهتمين</h2>
        @forelse ($project->interest as $interest)
            <div class="card mb-3 shadow-sm">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h5>{{ $interest->name }}</h5>
                        <p><strong>📞</strong> {{ $interest->phone }} | <strong>📧</strong> {{ $interest->email }}</p>
                        <p>{{ $interest->massage }}</p>
                    </div>
                    <form method="POST" action="{{ route('admin.project.interest.destroy', $interest->id) }}">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('هل أنت متأكد من الحذف؟')">🗑
                            حذف</button>
                    </form>
                </div>
            </div>
        @empty
            <p class="text-muted">لا يوجد طلبات حتى الآن.</p>
        @endforelse
    </div>
    @push('script')
    @endpush
@endsection
