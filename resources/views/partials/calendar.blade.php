{{-- تقويم المواعيد الشهري (يُستخدم في صفحتي اللقاءات للطالب وللدكتور/المشرف)
     يعرض اللقاءات (بالأخضر) ومواعيد تسليم المهام (بالبرتقالي) في شبكة شهرية تبدأ من الأحد،
     والبيانات تأتي جاهزة من App\Support\AppointmentCalendar. --}}
@php
    $monthNames = config('injaz.months');
    $weekdays = config('injaz.weekdays');
    $monthNumber = (int) $calendar->month->month;
    $monthTitle = $monthNames[$monthNumber].' '.$calendar->month->year;
    $cells = $calendar->cells();
    $maxVisible = 3;
    $eventCount = $calendar->meetingsCount + $calendar->tasksCount;
    // صياغة الملخص حسب عدد اللقاءات ومواعيد التسليم (مع مراعاة المثنى والجمع في العربية)
    $summaryParts = [];
    if ($calendar->meetingsCount === 1) {
        $summaryParts[] = 'لقاء واحد';
    } elseif ($calendar->meetingsCount === 2) {
        $summaryParts[] = 'لقاءان';
    } elseif ($calendar->meetingsCount > 2) {
        $summaryParts[] = $calendar->meetingsCount.' لقاءات';
    }
    if ($calendar->tasksCount === 1) {
        $summaryParts[] = 'موعد تسليم واحد';
    } elseif ($calendar->tasksCount === 2) {
        $summaryParts[] = 'موعدا تسليم';
    } elseif ($calendar->tasksCount > 2) {
        $summaryParts[] = $calendar->tasksCount.' مواعيد تسليم';
    }
    $prevLabel = $monthNames[(int) $calendar->month->copy()->subMonthNoOverflow()->month];
    $nextLabel = $monthNames[(int) $calendar->month->copy()->addMonthNoOverflow()->month];
@endphp
<section class="panel calendar-panel" id="calendar" aria-labelledby="calendarTitle">
    <div class="cal-head">
        <div class="cal-heading">
            <span class="cal-heading-icon" aria-hidden="true"><svg class="ic"><use href="#i-calendar-days"/></svg></span>
            <div>
                <h3 id="calendarTitle">تقويم المواعيد</h3>
                <p class="cal-summary">
                    @if ($eventCount > 0)
                        {{ implode(' · ', $summaryParts) }} خلال {{ $monthNames[$monthNumber] }}
                    @else
                        لا توجد لقاءات أو مواعيد تسليم خلال {{ $monthNames[$monthNumber] }}
                    @endif
                </p>
            </div>
        </div>

        <div class="cal-toolbar">
            @if ($calendar->isCurrentMonth)
                <span class="cal-today is-current" aria-current="date"><svg class="ic"><use href="#i-check"/></svg>هذا الشهر</span>
            @else
                <a href="{{ $calendar->currentMonthUrl() }}" class="cal-today"><svg class="ic"><use href="#i-calendar-check"/></svg>اليوم</a>
            @endif
            <div class="cal-month-nav">
                <a href="{{ $calendar->previousUrl() }}" class="cal-nav-btn" aria-label="الشهر السابق: {{ $prevLabel }}"><svg class="ic"><use href="#i-chevron-right"/></svg></a>
                <span class="cal-month" aria-live="polite">{{ $monthTitle }}</span>
                <a href="{{ $calendar->nextUrl() }}" class="cal-nav-btn" aria-label="الشهر التالي: {{ $nextLabel }}"><svg class="ic"><use href="#i-chevron-left"/></svg></a>
            </div>
        </div>
    </div>

    <div class="cal-legend">
        <span class="cal-legend-item"><i class="cal-dot cal-dot--meeting"></i>لقاء</span>
        <span class="cal-legend-item"><i class="cal-dot cal-dot--task"></i>موعد تسليم مهمة</span>
        <span class="cal-legend-item"><i class="cal-today-mark"></i>اليوم</span>
    </div>

    <div class="cal-scroll">
        <div class="cal-inner">
            <div class="cal-weekdays" aria-hidden="true">
                @foreach ($weekdays as $weekday)
                    <span class="cal-weekday {{ in_array($loop->index, [5, 6], true) ? 'is-weekend' : '' }}">{{ $weekday }}</span>
                @endforeach
            </div>
            <div class="cal-grid" role="group" aria-label="تقويم {{ $monthTitle }}">
                @foreach ($cells as $cell)
                    @if ($cell['date'] === null)
                        <div class="cal-cell is-empty" aria-hidden="true"></div>
                    @else
                        @php
                            $count = count($cell['events']);
                            $cellLabel = $weekdays[$cell['date']->dayOfWeek].' '.$cell['day'].' '.$monthNames[$monthNumber].($count ? ' — '.$count.' '.($count === 1 ? 'موعد' : 'مواعيد') : '');
                        @endphp
                        <div class="cal-cell {{ $cell['isToday'] ? 'is-today' : '' }} {{ $cell['isWeekend'] ? 'is-weekend' : '' }} {{ $count ? 'has-events' : '' }}" role="group" aria-label="{{ $cellLabel }}">
                            <div class="cal-day-row">
                                <time class="cal-day-num" datetime="{{ $cell['date']->format('Y-m-d') }}">{{ $cell['day'] }}</time>
                                @if ($cell['isToday'])
                                    <span class="cal-today-label">اليوم</span>
                                @endif
                                @if ($count > 0)
                                    <span class="cal-count" title="{{ $count }} موعد">{{ $count }}</span>
                                @endif
                            </div>
                            @if ($count > 0)
                                <div class="cal-events">
                                    @foreach (array_slice($cell['events'], 0, $maxVisible) as $event)
                                        <a href="{{ $event['url'] }}" class="cal-event cal-event--{{ $event['kind'] }} {{ $event['past'] ? 'is-past' : '' }}" title="{{ $event['tooltip'] }}">
                                            <i class="cal-dot cal-dot--{{ $event['kind'] }}"></i>
                                            <span class="cal-event-title">{{ $event['title'] }}</span>
                                        </a>
                                    @endforeach
                                    @if ($count > $maxVisible)
                                        <span class="cal-more">+{{ $count - $maxVisible }} مواعيد أخرى</span>
                                    @endif
                                </div>
                            @endif
                        </div>
                    @endif
                @endforeach
            </div>
        </div>
    </div>

    <p class="cal-footnote">
        <svg class="ic" aria-hidden="true"><use href="#i-info"/></svg>
        اضغط على أي موعد للانتقال إلى صفحته أو تفاصيله، واستخدم الأسهم للتنقل بين الأشهر.
    </p>
</section>
