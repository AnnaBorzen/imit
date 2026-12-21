{{-- Таблица документов одного типа расписания: $title, $schedules (коллекция), $empty (текст пустого состояния) --}}
@php
    $empty = $empty ?? 'Данные пока не опубликованы';
@endphp

<section class="student-section">
    <h3 class="student-section-title">
        <i class="bi bi-calendar2-week" aria-hidden="true"></i>
        {{ $title }}
    </h3>

    <div class="student-table-card">
        <div class="table-responsive">
            <table class="table student-table align-middle">
                <thead>
                <tr>
                    <th scope="col">Название</th>
                    <th scope="col">Дата начала / окончания</th>
                    <th scope="col">Группы, курс</th>
                    <th scope="col" class="text-center student-table-view">Просмотр</th>
                </tr>
                </thead>
                <tbody>
                @forelse($schedules as $schedule)
                    <tr>
                        <td class="student-table-name">{{ $schedule->name }}</td>
                        <td class="student-table-dates">
                            {{ \Carbon\Carbon::parse($schedule->date_start)->format('d.m.Y') }}
                            &ndash; {{ \Carbon\Carbon::parse($schedule->date_end)->format('d.m.Y') }}
                        </td>
                        <td class="student-table-groups">{{ $schedule->groups }}</td>
                        <td class="text-center">
                            <a class="btn btn-bd-primary student-pdf-btn"
                               href="{{ Storage::url($schedule->file_path) }}"
                               target="_blank" rel="noopener"
                               title="Открыть PDF"
                               aria-label="Открыть PDF: {{ $schedule->name }}">
                                <i class="bi bi-filetype-pdf" aria-hidden="true"></i>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="student-empty">
                            <i class="bi bi-calendar-x" aria-hidden="true"></i>
                            <span>{{ $empty }}</span>
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</section>
