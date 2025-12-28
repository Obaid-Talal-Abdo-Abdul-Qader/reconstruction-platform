@extends('layouts.app')

@section('title', 'سجل التبرعات')
@section('page-title', 'سجل التبرعات')

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">جميع التبرعات</h3>
            <div class="card-tools">
                <form method="GET" class="form-inline">
                    <div class="input-group input-group-sm">
                        <input type="text" name="search" class="form-control" placeholder="بحث..."
                            value="{{ request('search') }}">
                        <div class="input-group-append">
                            <button type="submit" class="btn btn-default">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="card-body table-responsive p-0">
            <table class="table table-hover text-nowrap">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>المشروع</th>
                        <th>المتبرع</th>
                        <th>النوع</th>
                        <th>المبلغ/الكمية</th>
                        <th>الحالة</th>
                        <th>التاريخ</th>
                        <th>الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($donations as $donation)
                                    <tr>
                                        <td>{{ $donation->id }}</td>
                                        <td>
                                            <a href="{{ route('projects.show', $donation->project->slug) }}">
                                                {{ $donation->project->title }}
                                            </a>
                                        </td>
                                        <td>{{ $donation->display_name }}</td>
                                        <td>
                                            <span class="badge bg-{{ $donation->type == 'money' ? 'success' : 'info' }}">
                                                {{ $donation->type_label }}
                                            </span>
                                        </td>
                                        <td>{{ $donation->formatted_amount }}</td>
                                        <td>
                                            <span class="badge bg-{{ match ($donation->status) {
                            'approved' => 'success',
                            'rejected' => 'danger',
                            'completed' => 'info',
                            default => 'warning'
                        } }}">
                                                {{ $donation->status_label }}
                                            </span>
                                        </td>
                                        <td>{{ $donation->created_at->format('Y-m-d H:i') }}</td>
                                        <td>
                                            <a href="{{ route('admin.donations.show', $donation) }}" class="btn btn-sm btn-info">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center">لا توجد تبرعات</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="card-footer">
            {{ $donations->links() }}
        </div>
    </div>
@endsection