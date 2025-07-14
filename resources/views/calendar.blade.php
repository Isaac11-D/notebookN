<!-- resources/views/calendar.blade.php -->
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Calendario de Eventos</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@3.3.2/dist/tailwind.min.css" rel="stylesheet">
    <style>
        .calendar {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 4px;
        }
        .day {
            border: 1px solid #ccc;
            min-height: 100px;
            padding: 8px;
            background-color: white;
            border-radius: 6px;
        }
        .day-header {
            font-weight: bold;
            text-align: center;
            padding-bottom: 8px;
            color: #2563eb; /* blue-600 */
        }
        .event {
            margin-top: 6px;
            background-color: #bfdbfe; /* blue-200 */
            padding: 2px 6px;
            border-radius: 4px;
            font-size: 0.85rem;
            cursor: default;
        }
        .today {
            border: 2px solid #2563eb;
        }
    </style>
</head>
<body class="bg-gray-100 min-h-screen flex flex-col items-center p-6">
    <h1 class="text-3xl font-bold mb-6 text-blue-700">Calendario de {{ \Carbon\Carbon::now()->locale('es')->translatedFormat('F Y') }}</h1>

    <div class="calendar w-full max-w-4xl bg-gray-50 p-4 rounded-lg shadow-lg">
        <!-- Días de la semana -->
        @php
            $weekDays = ['Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb', 'Dom'];
            $today = \Carbon\Carbon::today();
            $firstDay = \Carbon\Carbon::now()->startOfMonth();
            $lastDay = \Carbon\Carbon::now()->endOfMonth();
            $startWeekDay = $firstDay->dayOfWeekIso; // 1 (lunes) - 7 (domingo)
            $daysInMonth = $lastDay->day;
        @endphp

        @foreach ($weekDays as $dayName)
            <div class="day-header">{{ $dayName }}</div>
        @endforeach

        {{-- Espacios vacíos antes del primer día --}}
        @for ($i = 1; $i < $startWeekDay; $i++)
            <div class="day bg-gray-100"></div>
        @endfor

        {{-- Días del mes --}}
        @for ($day = 1; $day <= $daysInMonth; $day++)
            @php
                $date = \Carbon\Carbon::create($firstDay->year, $firstDay->month, $day);
                // Obtener eventos del día
                $eventsForDay = collect($events)->filter(function($event) use ($date) {
                    $eventDate = $event->getStart()->getDateTime() ?? $event->getStart()->getDate();
                    $eventDateCarbon = \Carbon\Carbon::parse($eventDate)->startOfDay();
                    return $eventDateCarbon->eq($date);
                });
                $isToday = $date->eq($today);
            @endphp

            <div class="day {{ $isToday ? 'today' : '' }}">
                <div class="font-semibold">{{ $day }}</div>
                @foreach ($eventsForDay as $event)
                    <div class="event" title="{{ $event->getSummary() }}">
                        {{ Str::limit($event->getSummary() ?? 'Sin título', 20) }}
                    </div>
                @endforeach
            </div>
        @endfor
    </div>
</body>
</html>
