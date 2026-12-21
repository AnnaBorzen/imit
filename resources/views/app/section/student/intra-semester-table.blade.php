{{-- График внутрисеместровых аттестаций: выводит $intraSemesters --}}
<section class="student-section">
    <h3 class="student-section-title">
        <i class="bi bi-calendar2-week" aria-hidden="true"></i>
        График внутрисеместровых аттестаций
    </h3>

    <div class="student-table-card">
        <div class="table-responsive">
            <table class="table student-table align-middle">
                <thead>
                <tr>
                    <th scope="col">Группы, курс</th>
                    <th scope="col">1 аттестация</th>
                    <th scope="col">2 аттестация</th>
                    <th scope="col">3 аттестация</th>
                </tr>
                </thead>
                <tbody>
                @forelse($intraSemesters as $intraSemester)
                    <tr>
                        <td class="student-table-name">{{ $intraSemester->groups }}</td>
                        <td class="student-table-dates">
                            {{ \Carbon\Carbon::parse($intraSemester->one_certification_date_start)->format('d.m.Y') }}
                            &ndash; {{ \Carbon\Carbon::parse($intraSemester->one_certification_date_end)->format('d.m.Y') }}
                        </td>
                        <td class="student-table-dates">
                            {{ \Carbon\Carbon::parse($intraSemester->two_certification_date_start)->format('d.m.Y') }}
                            &ndash; {{ \Carbon\Carbon::parse($intraSemester->two_certification_date_end)->format('d.m.Y') }}
                        </td>
                        <td class="student-table-dates">
                            {{ \Carbon\Carbon::parse($intraSemester->three_certification_date_start)->format('d.m.Y') }}
                            &ndash; {{ \Carbon\Carbon::parse($intraSemester->three_certification_date_end)->format('d.m.Y') }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="student-empty">
                            <i class="bi bi-calendar-x" aria-hidden="true"></i>
                            <span>График внутрисеместровых аттестаций пока не опубликован</span>
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</section>
