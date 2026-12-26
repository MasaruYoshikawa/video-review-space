{{-- @extends('layouts.app.header')
@section('head')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Personal Schedule Tracker</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
@endsection --}}

{{-- @section('content') --}}

<section class="w-full">
    <style>
        #calendar .fc-header-toolbar {
            margin-bottom: 0.5rem !important;
        }
        #calendar .fc-toolbar-title {
            font-size: 1.15rem !important;
        }
        #calendar .fc-button {
            padding: 0.25rem 0.6rem !important;
            font-size: 0.825rem !important;
        }
        #calendar .fc-col-header-cell-cushion {
            padding: 3px 4px !important;
            font-size: 0.8rem !important;
        }
        #calendar .fc-daygrid-day-number {
            padding: 2px 5px !important;
            font-size: 0.8rem !important;
        }
        #calendar .fc-daygrid-event {
            font-size: 0.75rem !important;
            padding: 0 3px !important;
        }
    </style>

    <div>
        <div class="relative w-full">

            @if (session()->has('no_group'))
                <div class="p-4 mb-4 text-sm text-blue-800 rounded-lg bg-blue-50 dark:bg-gray-800 dark:text-blue-400" role="alert">
                    <span class="font-medium"> {{ session('no_group') }}</span>
                </div>
            @else

                @if (isset($selectGroups))
                <form name="schedule-group-change" id="group-change" method="get" action="{{ route('schedule.show')}}">
                    <div class='grid gap-2 md:grid-cols-2'>
                        <div class="flex items-center gap-4">

                            <div>
                                <select required wire:model="selectedGroupID" name="selectedGroupID" id="selectedGroupID"
                                    class=" bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                                    @if ($groupuser)
                                        <option value="">{{ $groupuser->groups?->group_name }}</option>
                                        @foreach ($selectGroups as $selectGroup)
                                            @if($groupuser->groups?->id !== $selectGroup->id)
                                                <option value="{{ $selectGroup->id }}">{{$selectGroup->group_name}}</option>
                                            @endif
                                        @endforeach
                                    @endif
                                </select>
                            </div>

                            <div>
                                <button class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-10 py-2.5 me-2 mb-2 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800" variant="primary" type="submit">
                                    {{ __('schedule.change') }}
                                </button>
                            </div>

                        </div>
                    </div>
                </form>
                @endif

            @endif

        </div>

        @if (session()->missing('no_group'))

            <div class="container">
                {{-- For Search --}}
                <div class="row">
                    <div class="col-md-2">
                        <div class="input-group mb-3 grid gap-3 md:grid-cols-2">
                            <div class="flex items-center gap-4">

                                <div>
                                    <input type="text" id="searchInput" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                                </div>
                                <div>
                                    <button id="searchButton" class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-small rounded-lg text-sm px-5 py-2.5 me-2 mb-2 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800">
                                        {{ __('schedule.search') }}
                                    </button>
                                </div>

                                <div class="btn-group mb-3" role="group" aria-label="Calendar Actions">
                                    <form name="schedule-add" id="schedule-add" method="get" action="{{ route('schedule.create') }}">
                                        <div class="col-md-6">
                                            <div class="btn-group mb-3">
                                                <input hidden type="text" name="group_id" value="{{ $groupuser->group_id }}">
                                            </div>
                                        </div>
                                        <button type="submit" class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 me-2 mb-2 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800">
                                                {{__('schedule.add')}}
                                        </button>
                                    </form>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-body">
                        <div id="calendar" style="width: 100%;"></div>
                    </div>
                </div>

                <!-- Edit Schedule Modal -->
                <div id="editScheduleModal" class="fixed inset-0 flex items-center justify-center hidden bg-black/50" style="z-index: 99999;">
                    <div class="w-full max-w-md p-6 bg-white rounded-lg shadow-lg dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-700">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-bold text-zinc-900 dark:text-white">{{ __('schedule.edit') }}</h3>
                            <button type="button" id="closeEditModal" class="text-zinc-500 hover:text-zinc-700 dark:text-zinc-400 dark:hover:text-white text-xl font-bold">&times;</button>
                        </div>
                        <form id="editScheduleForm">
                            <input type="hidden" id="editScheduleId">
                            <div class="space-y-4">
                                <div>
                                    <label for="editTitle" class="block text-sm font-medium text-zinc-700 dark:text-zinc-300">{{ __('schedule.schedule') }}</label>
                                    <input type="text" id="editTitle" required class="w-full mt-1 p-2 border border-zinc-300 dark:border-zinc-700 rounded-lg dark:bg-zinc-800 text-zinc-900 dark:text-white focus:ring-blue-500 focus:border-blue-500">
                                </div>
                                <div>
                                    <label for="editDescription" class="block text-sm font-medium text-zinc-700 dark:text-zinc-300">{{ __('schedule.description') }}</label>
                                    <textarea id="editDescription" class="w-full mt-1 p-2 border border-zinc-300 dark:border-zinc-700 rounded-lg dark:bg-zinc-800 text-zinc-900 dark:text-white focus:ring-blue-500 focus:border-blue-500"></textarea>
                                </div>
                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label for="editStartDate" class="block text-sm font-medium text-zinc-700 dark:text-zinc-300">開始日</label>
                                        <div class="mt-1">
                                            <x-locale-date-input id="editStartDate" name="editStartDate" :required="true" label="開始日" />
                                        </div>
                                    </div>
                                    <div>
                                        <label for="editStartTime" class="block text-sm font-medium text-zinc-700 dark:text-zinc-300">開始時間</label>
                                        <input type="time" id="editStartTime" class="w-full mt-1 p-2 border border-zinc-300 dark:border-zinc-700 rounded-lg dark:bg-zinc-800 text-zinc-900 dark:text-white focus:ring-blue-500 focus:border-blue-500">
                                    </div>
                                </div>
                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label for="editEndDate" class="block text-sm font-medium text-zinc-700 dark:text-zinc-300">終了日</label>
                                        <div class="mt-1">
                                            <x-locale-date-input id="editEndDate" name="editEndDate" :required="true" label="終了日" />
                                        </div>
                                    </div>
                                    <div>
                                        <label for="editEndTime" class="block text-sm font-medium text-zinc-700 dark:text-zinc-300">終了時間</label>
                                        <input type="time" id="editEndTime" class="w-full mt-1 p-2 border border-zinc-300 dark:border-zinc-700 rounded-lg dark:bg-zinc-800 text-zinc-900 dark:text-white focus:ring-blue-500 focus:border-blue-500">
                                    </div>
                                </div>
                                <div>
                                    <label for="editColor" class="block text-sm font-medium text-zinc-700 dark:text-zinc-300">{{ __('schedule.color') }}</label>
                                    <input type="color" id="editColor" class="w-full mt-1 p-1 h-10 border border-zinc-300 dark:border-zinc-700 rounded-lg dark:bg-zinc-800">
                                </div>
                            </div>
                            <div class="mt-6 flex justify-between space-x-3">
                                <button type="button" id="deleteScheduleBtn" class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg">{{ __('schedule.delete') == 'schedule.delete' ? '削除' : __('schedule.delete') }}</button>
                                <div class="flex space-x-3">
                                    <button type="button" id="cancelEditModal" class="px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-lg">キャンセル</button>
                                    <button type="submit" class="px-4 py-2 bg-blue-700 hover:bg-blue-800 text-white rounded-lg">保存</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

            </div>

        @endif

    </div>
    {{-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.17.0/xlsx.full.min.js"></script> --}}

    {{-- {{ $schedules }} --}}

<script type="text/javascript">
    function initCalendar() {
        if (typeof jQuery === 'undefined' || typeof FullCalendar === 'undefined') {
            setTimeout(initCalendar, 50);
            return;
        }

        var $ = jQuery;
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        var calendarEl = document.getElementById('calendar');
        if (calendarEl && !calendarEl.classList.contains('fc')) {
            var events = [];
            var value = {!! json_encode($schedules) !!};

            var calendar = new FullCalendar.Calendar(calendarEl, {
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth,timeGridWeek,timeGridDay'
                },
                locale: 'ja',
                buttonText: {
                    prev:     '<',
                    next:     '>',
                    prevYear: '<<',
                    nextYear: '>>',
                    today:    '今日',
                    month:    '月',
                    week:     '週',
                    day:      '日',
                    list:     '一覧'
                },
                initialView: 'dayGridMonth',
                height: Math.max(500, Math.min(620, window.innerHeight - 210)),
                expandRows: true,
                fixedWeekCount: false,
                dayMaxEvents: 3,
                timeZone: 'Asia/Tokyo',
                events: value,
                // events: '/events',
                editable: true,
                businessHours: true,



                eventClick: function(info) {
                    var event = info.event;
                    document.getElementById('editScheduleId').value = event.id;
                    document.getElementById('editTitle').value = event.title;
                    document.getElementById('editDescription').value = event.extendedProps.description || '';

                    if (event.start) {
                        var startLocal = new Date(event.start.getTime() - event.start.getTimezoneOffset() * 60000);
                        var startDateStr = startLocal.toISOString().slice(0, 10);
                        document.getElementById('editStartDate').value = startDateStr;
                        window.dispatchEvent(new CustomEvent('set-locale-date', { detail: { id: 'editStartDate', value: startDateStr } }));
                        document.getElementById('editStartTime').value = event.allDay ? '' : startLocal.toISOString().slice(11, 16);
                    }
                    if (event.end) {
                        var endLocal = new Date(event.end.getTime() - event.end.getTimezoneOffset() * 60000);
                        var endDateStr = endLocal.toISOString().slice(0, 10);
                        document.getElementById('editEndDate').value = endDateStr;
                        window.dispatchEvent(new CustomEvent('set-locale-date', { detail: { id: 'editEndDate', value: endDateStr } }));
                        document.getElementById('editEndTime').value = event.allDay ? '' : endLocal.toISOString().slice(11, 16);
                    } else {
                        var fallbackEndStr = document.getElementById('editStartDate').value;
                        document.getElementById('editEndDate').value = fallbackEndStr;
                        window.dispatchEvent(new CustomEvent('set-locale-date', { detail: { id: 'editEndDate', value: fallbackEndStr } }));
                        document.getElementById('editEndTime').value = '';
                    }

                    document.getElementById('editColor').value = event.backgroundColor || '#f6b73c';
                    document.getElementById('editScheduleModal').classList.remove('hidden');
                },

                // Drag And Drop

                eventDrop: function(info) {
                    var eventId = info.event.id;
                    var newStartDate = info.event.startStr;
                    var newEndDate = info.event.endStr || '';

                    $.ajax({
                        method: 'post',
                        url: `/schedule/${eventId}`,
                        data: {
                            '_token': "{{ csrf_token() }}",
                            start_date: newStartDate,
                            end_date: newEndDate,
                        },
                        success: function() {
                            console.log('Event moved successfully.');
                        },
                        error: function(error) {
                            console.error('Error moving event:', error);
                        }
                    });
                },

                // Event Resizing
                eventResize: function(info) {
                    var eventId = info.event.id;
                    var newEndDate = info.event.endStr;

                    $.ajax({
                        method: 'post',
                        url: `/schedule/${eventId}/resize`,
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: {
                            '_token': "{{ csrf_token() }}",
                            end_date: newEndDate
                        },
                        success: function() {
                            console.log('Event resized successfully.');
                        },
                        error: function(error) {
                            console.error('Error resizing event:', error);
                        }
                    });
                },

            });

            calendar.render();

            // Close edit modal listeners
            document.getElementById('closeEditModal').addEventListener('click', function() {
                document.getElementById('editScheduleModal').classList.add('hidden');
            });
            document.getElementById('cancelEditModal').addEventListener('click', function() {
                document.getElementById('editScheduleModal').classList.add('hidden');
            });
            document.getElementById('editScheduleModal').addEventListener('click', function(e) {
                if (e.target === this) {
                    this.classList.add('hidden');
                }
            });

            // Delete event inside modal
            document.getElementById('deleteScheduleBtn').addEventListener('click', function() {
                var eventId = document.getElementById('editScheduleId').value;
                if (confirm("削除してもよろしいですか?")) {
                    $.ajax({
                        method: 'DELETE',
                        url: '/schedule/delete/' + eventId,
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(response) {
                            var event = calendar.getEventById(eventId);
                            if (event) event.remove();
                            document.getElementById('editScheduleModal').classList.add('hidden');
                            alert("{{ __('schedule.deleted') }}");
                        },
                        error: function(error) {
                            console.error('Error deleting event:', error);
                        }
                    });
                }
            });

            // Submit edit form
            document.getElementById('editScheduleForm').addEventListener('submit', function(e) {
                e.preventDefault();
                var eventId = document.getElementById('editScheduleId').value;
                var title = document.getElementById('editTitle').value;
                var description = document.getElementById('editDescription').value;
                var startDate = document.getElementById('editStartDate').value;
                var startTime = document.getElementById('editStartTime').value;
                var endDate = document.getElementById('editEndDate').value;
                var endTime = document.getElementById('editEndTime').value;
                var color = document.getElementById('editColor').value;

                var start = startDate + (startTime ? ' ' + startTime + ':00' : ' 00:00:00');
                var end = endDate + (endTime ? ' ' + endTime + ':00' : ' 00:00:00');

                $.ajax({
                    method: 'post',
                    url: `/schedule/${eventId}`,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        '_token': "{{ csrf_token() }}",
                        title: title,
                        description: description,
                        start: start,
                        end: end,
                        color: color
                    },
                    success: function() {
                        alert("{{ __('schedule.saved') }}");
                        location.reload();
                    },
                    error: function(error) {
                        console.error('Error updating event:', error);
                    }
                });
            });

            var searchButtonEl = document.getElementById('searchButton');
            if (searchButtonEl) {
                searchButtonEl.addEventListener('click', function() {
                    var searchKeywords = document.getElementById('searchInput').value.toLowerCase();
                    filterAndDisplayEvents(searchKeywords);
                });
            }

            function filterAndDisplayEvents(searchKeywords) {
                $.ajax({
                    method: 'GET',
                    url: `/events/search?title=${encodeURIComponent(searchKeywords)}`,
                    success: function(response) {
                        calendar.removeAllEvents();
                        calendar.addEventSource(response);
                    },
                    error: function(error) {
                        console.error('Error searching events:', error);
                    }
                });
            }
        }
    }

    // Initialize calendar on load and on Livewire page transitions
    document.addEventListener('DOMContentLoaded', initCalendar);
    document.addEventListener('livewire:navigated', initCalendar);

        // Exporting Function
        // document.getElementById('exportButton').addEventListener('click', function() {
        //     var events = calendar.getEvents().map(function(event) {
        //         return {
        //             title: event.title,
        //             start: event.start ? event.start.toISOString() : null,
        //             end: event.end ? event.end.toISOString() : null,
        //             color: event.backgroundColor,
        //         };
        //     });

        //     var wb = XLSX.utils.book_new();

        //     var ws = XLSX.utils.json_to_sheet(events);

        //     XLSX.utils.book_append_sheet(wb, ws, 'Events');

        //     var arrayBuffer = XLSX.write(wb, {
        //         bookType: 'xlsx',
        //         type: 'array'
        //     });

        //     var blob = new Blob([arrayBuffer], {
        //         type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
        //     });

        //     var downloadLink = document.createElement('a');
        //     downloadLink.href = URL.createObjectURL(blob);
        //     downloadLink.download = 'events.xlsx';
        //     downloadLink.click();
        // })
    </script>
</section>
{{-- @endsection --}}
