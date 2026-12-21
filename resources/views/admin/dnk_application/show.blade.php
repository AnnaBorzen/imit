@extends('layouts.admin')

@section('content')
    <div class="container application-container">
        <div class="application-card shadow-sm">
            <!-- Заголовок -->
            <div class="application-header">
                <h2 class="application-title">Заявка на обучение</h2>
                <div class="application-id">ID #{{ $application->id }}</div>
            </div>

            <!-- Информация о студенте -->
            <div class="application-section">
                <div class="section-header">
                    <i class="bi bi-person-circle section-icon"></i>
                    <h3 class="section-title">Информация о студенте</h3>
                </div>
                <div class="section-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="info-item">
                                <span class="info-label">ФИО:</span>
                                <span class="info-value">{{ $application->full_name }}</span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Класс:</span>
                                <span class="info-value">{{ $application->class_number }}</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-item">
                                <span class="info-label">Сертификат:</span>
                                <span class="info-value">{{ $application->certificate ?? 'Не указан' }}</span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Школа:</span>
                                <span class="info-value">{{ $application->school }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Информация о родителе -->
            <div class="application-section">
                <div class="section-header">
                    <i class="bi bi-person-badge section-icon"></i>
                    <h3 class="section-title">Информация о родителе</h3>
                </div>
                <div class="section-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="info-item">
                                <span class="info-label">ФИО:</span>
                                <span class="info-value">{{ $application->full_name_parent }}</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-item">
                                <span class="info-label">Телефон:</span>
                                <span class="info-value">{{ $application->phone }}</span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Email:</span>
                                <span class="info-value">{{ $application->email }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Выбранные направления -->
            <div class="application-section">
                <div class="section-header">
                    <i class="bi bi-list-check section-icon"></i>
                    <h3 class="section-title">Выбранные направления</h3>
                </div>
                <div class="section-body">
                    @if($application->disciplines->count() > 0)
                        <div class="disciplines-grid">
                            @foreach($application->disciplines as $discipline)
                                <div class="discipline-badge">
                                    <i class="bi bi-check-circle-fill"></i>
                                    {{ $discipline->name }}
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="alert alert-secondary">Направления не выбраны</div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <style>
        .application-container {
            padding: 2rem;
        }

        .application-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            padding: 2rem;
            border: 1px solid #e0e0e0;
        }

        .application-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #f0f0f0;
        }

        .application-title {
            font-weight: 700;
            margin: 0;
        }

        .application-id {
            background: #f5f5f5;
            padding: 0.3rem 0.8rem;
            border-radius: 20px;
            font-size: 0.9rem;
            color: #666;
        }

        .application-section {
            margin-bottom: 2rem;
        }

        .section-header {
            display: flex;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .section-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: #333;
            margin: 0;
        }

        .info-item {
            margin-bottom: 1rem;
            display: flex;
        }

        .info-label {
            font-weight: 600;
            color: #555;
            min-width: 120px;
            display: inline-block;
        }

        .info-value {
            color: #222;
        }

        .disciplines-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 0.8rem;
        }

        .discipline-badge {
            background: #f0f7ff;
            color: #3f51b5;
            padding: 0.6rem 1rem;
            border-radius: 8px;
            font-weight: 500;
            display: flex;
            align-items: center;
        }

        .discipline-badge i {
            margin-right: 0.5rem;
            color: #3f51b5;
        }
    </style>
@endsection
