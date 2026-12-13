@extends('admin.layouts.master')
@section('title', 'إحصائيات اللاندنج بيج')

@section('content')
    <section class="section">
        <div class="section-header">
            <h1>إحصائيات اللاندنج بيج</h1>
            <div class="section-header-breadcrumb">
                <div class="breadcrumb-item active"><a href="{{ route('admin.dashboard') }}">لوحة التحكم</a></div>
                <div class="breadcrumb-item">إحصائيات اللاندنج بيج</div>
            </div>
        </div>

        <div class="section-body">
            @php
                $sourceLabels = [
                    'tiktok' => 'تيك توك',
                    'snapchat' => 'سناب شات',
                    'instagram' => 'إنستجرام',
                    'facebook' => 'فيسبوك',
                    'google' => 'جوجل',
                    'bing' => 'بينج',
                    'youtube' => 'يوتيوب',
                    'x' => 'منصة إكس',
                    'whatsapp' => 'واتساب',
                    'direct' => 'مباشر / غير معروف',
                ];

                $sourceIcons = [
                    'tiktok' => 'fab fa-tiktok',
                    'snapchat' => 'fab fa-snapchat-ghost',
                    'instagram' => 'fab fa-instagram',
                    'facebook' => 'fab fa-facebook-f',
                    'google' => 'fab fa-google',
                    'bing' => 'fas fa-search',
                    'youtube' => 'fab fa-youtube',
                    'x' => 'fab fa-twitter',
                    'whatsapp' => 'fab fa-whatsapp',
                    'direct' => 'fas fa-globe',
                ];
            @endphp

            <div class="alert alert-primary">
                <i class="fas fa-info-circle"></i>
                الأرقام من <strong>{{ $from }}</strong> إلى <strong>{{ $to }}</strong>،
                وهي ضغطات على أزرار الواتساب والاتصال ونماذج حجز أُرسلت بنجاح، مش محادثات أو مكالمات تمت فعلاً.
            </div>

            {{-- Date range filter --}}
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4>الفترة الزمنية</h4>
                        </div>
                        <div class="card-body">
                            <div class="d-flex align-items-center flex-wrap">
                                <a href="{{ route('admin.landing-analytics', ['period' => 'today']) }}"
                                   class="btn btn-sm mx-1 mb-2 {{ $period === 'today' ? 'btn-primary' : 'btn-outline-primary' }}">اليوم</a>
                                <a href="{{ route('admin.landing-analytics', ['period' => 'yesterday']) }}"
                                   class="btn btn-sm mx-1 mb-2 {{ $period === 'yesterday' ? 'btn-primary' : 'btn-outline-primary' }}">أمس</a>
                                <a href="{{ route('admin.landing-analytics', ['period' => '7']) }}"
                                   class="btn btn-sm mx-1 mb-2 {{ $period === '7' ? 'btn-primary' : 'btn-outline-primary' }}">آخر 7 أيام</a>
                                <a href="{{ route('admin.landing-analytics', ['period' => '30']) }}"
                                   class="btn btn-sm mx-1 mb-2 {{ $period === '30' ? 'btn-primary' : 'btn-outline-primary' }}">آخر 30 يوم</a>

                                <form method="GET" action="{{ route('admin.landing-analytics') }}"
                                      class="form-inline mx-1 mb-2">
                                    <input type="hidden" name="period" value="custom">
                                    <input type="date" name="from" value="{{ $from }}"
                                           class="form-control form-control-sm mx-1" required>
                                    <span class="mx-1">إلى</span>
                                    <input type="date" name="to" value="{{ $to }}"
                                           class="form-control form-control-sm mx-1" required>
                                    <button type="submit" class="btn btn-primary btn-sm mx-1">
                                        <i class="fas fa-filter"></i> عرض
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Summary cards --}}
            <div class="row">
                <div class="col-xl col-lg-4 col-md-6 col-sm-6 col-12">
                    <div class="card card-statistic-1">
                        <div class="card-icon bg-primary">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="card-wrap">
                            <div class="card-header">
                                <h4>زوار فريدون</h4>
                            </div>
                            <div class="card-body">
                                {{ number_format($uniqueVisitors) }}
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl col-lg-4 col-md-6 col-sm-6 col-12">
                    <div class="card card-statistic-1">
                        <div class="card-icon bg-primary">
                            <i class="fas fa-eye"></i>
                        </div>
                        <div class="card-wrap">
                            <div class="card-header">
                                <h4>إجمالي الزيارات</h4>
                            </div>
                            <div class="card-body">
                                {{ number_format($totalViews) }}
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl col-lg-4 col-md-6 col-sm-6 col-12">
                    <div class="card card-statistic-1">
                        <div class="card-icon bg-primary">
                            <i class="fab fa-whatsapp"></i>
                        </div>
                        <div class="card-wrap">
                            <div class="card-header">
                                <h4>ضغطات واتساب</h4>
                            </div>
                            <div class="card-body">
                                {{ number_format($whatsappClicks) }}
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl col-lg-4 col-md-6 col-sm-6 col-12">
                    <div class="card card-statistic-1">
                        <div class="card-icon bg-warning">
                            <i class="fas fa-phone"></i>
                        </div>
                        <div class="card-wrap">
                            <div class="card-header">
                                <h4>ضغطات اتصال</h4>
                            </div>
                            <div class="card-body">
                                {{ number_format($callClicks) }}
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl col-lg-4 col-md-6 col-sm-6 col-12">
                    <div class="card card-statistic-1">
                        <div class="card-icon bg-danger">
                            <i class="fas fa-calendar-check"></i>
                        </div>
                        <div class="card-wrap">
                            <div class="card-header">
                                <h4>نماذج حجز مرسلة</h4>
                            </div>
                            <div class="card-body">
                                {{ number_format($formSubmissions) }}
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl col-lg-4 col-md-6 col-sm-6 col-12">
                    <div class="card card-statistic-1">
                        <div class="card-icon bg-dark">
                            <i class="fas fa-percentage"></i>
                        </div>
                        <div class="card-wrap">
                            <div class="card-header">
                                <h4>معدل التحويل</h4>
                            </div>
                            <div class="card-body">
                                {{ $conversionRate }}%
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Comparison by source --}}
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4>المقارنة حسب المصدر</h4>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table-striped table-hover table">
                                    <thead>
                                    <tr>
                                        <th>المصدر</th>
                                        <th> الزوار - عدد الزيارات</th>
                                        <th>إجمالي الزيارات</th>
                                        <th>ضغطات واتساب</th>
                                        <th>ضغطات اتصال</th>
                                        <th>نماذج حجز مرسلة</th>
                                        <th>زوار تواصلوا</th>
                                        <th>معدل التحويل</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @forelse($sources as $row)
                                        <tr>
                                            <td class="font-weight-bold">
                                                <i class="{{ $sourceIcons[$row['source']] ?? 'fas fa-globe' }} mr-1"></i>
                                                {{ $sourceLabels[$row['source']] ?? $row['source'] }}
                                            </td>
                                            <td>{{ number_format($row['unique_visitors']) }}</td>
                                            <td>{{ number_format($row['views']) }}</td>
                                            <td>{{ number_format($row['whatsapp_clicks']) }}</td>
                                            <td>{{ number_format($row['call_clicks']) }}</td>
                                            <td>{{ number_format($row['form_submissions']) }}</td>
                                            <td>{{ number_format($row['contact_visitors']) }}</td>
                                            <td>
                                                <span class="badge badge-primary">{{ $row['conversion_rate'] }}%</span>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="8" class="py-4 text-muted text-center">
                                                لا توجد زيارات مسجلة في الفترة المختارة حالياً.
                                            </td>
                                        </tr>
                                    @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Daily chart --}}
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4>الزوار والتحويلات بالأيام</h4>
                        </div>
                        <div class="card-body">
                            <div style="position: relative; height: 320px;">
                                <canvas id="dailyChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Comparison by campaign --}}
            @if($campaigns->isNotEmpty())
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h4>المقارنة حسب الحملة</h4>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table-striped table-hover table">
                                        <thead>
                                        <tr>
                                            <th>المصدر</th>
                                            <th>النوع</th>
                                            <th>الحملة</th>
                                            <th> الزوار</th>
                                            <th>ضغطات واتساب</th>
                                            <th>ضغطات اتصال</th>
                                            <th>نماذج حجز مرسلة</th>
                                            <th>معدل التحويل</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @foreach($campaigns as $row)
                                            <tr>
                                                <td class="font-weight-bold">
                                                    <i class="{{ $sourceIcons[$row['source']] ?? 'fas fa-globe' }} mr-1"></i>
                                                    {{ $sourceLabels[$row['source']] ?? $row['source'] }}
                                                </td>
                                                <td>
                                                    @if($row['medium'] === 'cpc')
                                                        <span class="badge badge-warning">إعلان مدفوع</span>
                                                    @elseif($row['medium'])
                                                        <span class="badge badge-light border">{{ $row['medium'] }}</span>
                                                    @else
                                                        <span class="text-muted">-</span>
                                                    @endif
                                                </td>
                                                <td><code>{{ $row['campaign'] }}</code></td>
                                                <td>{{ number_format($row['unique_visitors']) }}</td>
                                                <td>{{ number_format($row['whatsapp_clicks']) }}</td>
                                                <td>{{ number_format($row['call_clicks']) }}</td>
                                                <td>{{ number_format($row['form_submissions']) }}</td>
                                                <td>
                                                    <span class="badge badge-primary">{{ $row['conversion_rate'] }}%</span>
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
            @endif
        </div>
    </section>
@endsection

@push('js')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script>
        $(document).ready(function () {
            var daily = @json($daily);

            new Chart(document.getElementById('dailyChart'), {
                type: 'line',
                data: {
                    labels: daily.map(function (d) {
                        return d.day;
                    }),
                    datasets: [
                        {
                            label: ' الزوار',
                            data: daily.map(function (d) {
                                return d.visitors;
                            }),
                            borderColor: '#6777ef',
                            backgroundColor: 'rgba(103, 119, 239, 0.15)',
                            fill: true,
                            tension: 0.3
                        },
                        {
                            label: 'تحويلات (واتساب + اتصال)',
                            data: daily.map(function (d) {
                                return d.clicks;
                            }),
                            borderColor: '#ffa426',
                            backgroundColor: 'rgba(255, 164, 38, 0.15)',
                            fill: true,
                            tension: 0.3
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {precision: 0}
                        }
                    }
                }
            });
        });
    </script>
@endpush
