{{-- Информационные блоки страницы: выводит $info_blocks с цветовой схемой алертов Bootstrap --}}
@php
    $alertTypes = [
        1 => ['class' => 'alert-danger', 'icon' => 'bi-exclamation-circle'],
        2 => ['class' => 'alert-warning', 'icon' => 'bi-exclamation-circle'],
        3 => ['class' => 'alert-info', 'icon' => 'bi-info-circle-fill'],
    ];
@endphp

@foreach($info_blocks as $info_block)
    @php
        $alert = $alertTypes[(int) $info_block->color] ?? ['class' => '', 'icon' => null];
    @endphp

    <div class="alert {{ $alert['class'] }} student-alert d-flex align-items-center" role="alert">
        @if($alert['icon'])
            <i class="bi {{ $alert['icon'] }} student-alert-icon" aria-hidden="true"></i>
        @endif
        <div class="student-alert-text">{{ $info_block->text }}</div>
    </div>
@endforeach
