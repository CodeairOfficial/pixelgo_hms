<!DOCTYPE html>
<html lang="{{ $currentLang }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>{{ $t['housekeeping'] }} - {{ $t['staff_app'] }}</title>
    
    <link rel="stylesheet" href="{{ asset('assets/global/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/global/css/line-awesome.min.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Outfit', sans-serif;
            background-color: #0f172a;
            color: #f8fafc;
            margin: 0;
            padding: 0;
            user-select: none;
            -webkit-tap-highlight-color: transparent;
        }
        .app-header {
            background: linear-gradient(135deg, #1e293b, #0f172a);
            border-bottom: 1px solid #334155;
            padding: 15px;
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .stat-card {
            background: rgba(30, 41, 59, 0.5);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 12px;
            padding: 10px;
            text-align: center;
        }
        .room-grid {
            padding: 15px;
        }
        .room-btn {
            aspect-ratio: 1;
            border-radius: 16px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            font-size: 20px;
            font-weight: 700;
            border: none;
            color: #ffffff;
            transition: transform 0.1s;
            position: relative;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
        }
        .room-btn:active {
            transform: scale(0.95);
        }
        .room-btn.status-clean {
            background: linear-gradient(135deg, #10b981, #059669);
        }
        .room-btn.status-dirty {
            background: linear-gradient(135deg, #ef4444, #dc2626);
        }
        .room-btn.status-cleaning {
            background: linear-gradient(135deg, #f59e0b, #d97706);
        }
        .room-label {
            font-size: 11px;
            font-weight: 400;
            opacity: 0.8;
            margin-top: 2px;
            text-transform: uppercase;
        }
        /* Bottom Drawer style Modal */
        .drawer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background-color: #1e293b;
            border-top-left-radius: 24px;
            border-top-right-radius: 24px;
            border-top: 1px solid #334155;
            z-index: 1050;
            transform: translateY(100%);
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            max-height: 85vh;
            overflow-y: auto;
            padding: 25px 20px;
        }
        .drawer.open {
            transform: translateY(0);
        }
        .drawer-backdrop {
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            right: 0;
            background: rgba(0, 0, 0, 0.6);
            backdrop-filter: blur(4px);
            z-index: 1040;
            display: none;
        }
        .action-btn {
            border-radius: 12px;
            padding: 15px;
            font-size: 16px;
            font-weight: 700;
            border: none;
            width: 100%;
            margin-bottom: 12px;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }
        .action-btn-clean {
            background: #10b981;
        }
        .action-btn-cleaning {
            background: #f59e0b;
        }
        .action-btn-dirty {
            background: #ef4444;
        }
        .task-list-item {
            background: #0f172a;
            border: 1px solid #334155;
            border-radius: 12px;
            padding: 12px;
            margin-bottom: 10px;
        }
        .checklist-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }
        .checklist-item:last-child {
            border-bottom: none;
        }
        .checklist-checkbox {
            width: 24px;
            height: 24px;
            border-radius: 6px;
            border: 2px solid #f59e0b;
            background: transparent;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }
        .checklist-checkbox.checked {
            background: #f59e0b;
        }
        .checklist-checkbox i {
            color: #0f172a;
            font-size: 16px;
            display: none;
        }
        .checklist-checkbox.checked i {
            display: block;
        }
    </style>
</head>
<body>

    <div class="app-header d-flex justify-content-between align-items-center">
        <a href="{{ route('owner.pwa.dashboard') }}" class="text-white fs-3 text-decoration-none">
            <i class="las la-arrow-left"></i>
        </a>
        <span class="fs-4 fw-bold">{{ $t['housekeeping'] }}</span>
        <span style="width: 30px;"></span>
    </div>

    <!-- Stats Section -->
    <div class="container-fluid py-3">
        <div class="row g-2">
            <div class="col-4">
                <div class="stat-card border-success">
                    <div class="text-success fs-3 fw-bold" id="stat-clean">{{ $cleanCount }}</div>
                    <div class="text-secondary small">{{ $t['clean'] }}</div>
                </div>
            </div>
            <div class="col-4">
                <div class="stat-card border-warning">
                    <div class="text-warning fs-3 fw-bold" id="stat-cleaning">{{ $cleaningCount }}</div>
                    <div class="text-secondary small">{{ $t['cleaning'] }}</div>
                </div>
            </div>
            <div class="col-4">
                <div class="stat-card border-danger">
                    <div class="text-danger fs-3 fw-bold" id="stat-dirty">{{ $dirtyCount }}</div>
                    <div class="text-secondary small">{{ $t['dirty'] }}</div>
                </div>
            </div>
        </div>
        
        <!-- Floor Filter -->
        <div class="mt-3">
            <select class="form-select bg-dark text-white border-secondary" id="floorFilter">
                <option value="">-- {{ $t['all_rooms'] }} --</option>
                @foreach($rooms->pluck('floor')->filter()->unique() as $floor)
                    <option value="{{ $floor }}">{{ $floor }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <!-- Room Grid -->
    <div class="room-grid">
        <div class="row g-3" id="roomsContainer">
            @forelse($rooms as $room)
                <div class="col-4 col-sm-3 room-item-col" data-floor="{{ $room->floor }}">
                    <button class="room-btn w-100 status-{{ $room->cleanliness_status }}" 
                            id="room-btn-{{ $room->id }}"
                            onclick="openRoomDrawer({{ $room->id }}, '{{ $room->room_number }}', '{{ $room->cleanliness_status }}')">
                        <span>{{ $room->room_number }}</span>
                        <span class="room-label" id="room-label-{{ $room->id }}">{{ $t[$room->cleanliness_status] ?? $room->cleanliness_status }}</span>
                    </button>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <i class="las la-info-circle fs-1 text-secondary"></i>
                    <p class="text-secondary mt-2">{{ $t['no_rooms'] }}</p>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Drawer Backdrop -->
    <div class="drawer-backdrop" id="drawerBackdrop" onclick="closeRoomDrawer()"></div>

    <!-- Bottom Drawer Details -->
    <div class="drawer" id="roomDrawer">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold m-0" id="drawerRoomTitle">{{ $t['room'] }}</h3>
            <button class="btn btn-sm btn-outline-secondary px-3" onclick="closeRoomDrawer()">{{ $t['close'] }}</button>
        </div>

        <!-- Big Actions -->
        <div class="mb-4">
            <button class="action-btn action-btn-clean" onclick="updateCleanliness('clean')">
                <i class="las la-check-circle"></i> {{ $t['mark_clean'] }}
            </button>
            <button class="action-btn action-btn-cleaning" onclick="updateCleanliness('cleaning')">
                <i class="las la-broom"></i> {{ $t['cleaning'] }}
            </button>
            <button class="action-btn action-btn-dirty" onclick="updateCleanliness('dirty')">
                <i class="las la-exclamation-triangle"></i> {{ $t['mark_dirty'] }}
            </button>
        </div>

        <!-- Room cleaning Tasks/Checklist if assigned -->
        <div id="drawerTasksContainer">
            <h5 class="fw-bold mb-3 text-warning"><i class="las la-list"></i> {{ $t['tasks'] }}</h5>
            <div id="tasksList"></div>
        </div>
    </div>

    <script>
        let currentRoomId = null;
        let tasksData = @json($tasks);
        
        // Floor Filter
        document.getElementById('floorFilter').addEventListener('change', function() {
            let floor = this.value;
            let cols = document.querySelectorAll('.room-item-col');
            cols.forEach(col => {
                if (!floor || col.dataset.floor === floor) {
                    col.style.display = 'block';
                } else {
                    col.style.display = 'none';
                }
            });
        });

        function openRoomDrawer(roomId, roomNumber, cleanlinessStatus) {
            currentRoomId = roomId;
            document.getElementById('drawerRoomTitle').innerText = "{{ $t['room'] }} " + roomNumber;
            
            // Build tasks list for this room
            let roomTasks = tasksData.filter(t => t.room_id == roomId);
            let tasksList = document.getElementById('tasksList');
            tasksList.innerHTML = '';
            
            if (roomTasks.length > 0) {
                document.getElementById('drawerTasksContainer').style.display = 'block';
                roomTasks.forEach(task => {
                    let taskHtml = `
                        <div class="task-list-item">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="fw-bold text-white">${task.title}</span>
                                <span class="badge bg-secondary">${task.status}</span>
                            </div>
                            <div class="mb-2 text-muted small">${task.instructions || ''}</div>
                    `;
                    
                    // Task Status Selector
                    taskHtml += `
                        <div class="d-flex justify-content-end gap-1 mb-3">
                            <button class="btn btn-xs btn-outline-warning py-0 px-2" onclick="updateTaskStatus(${task.id}, 'in_progress')">Progress</button>
                            <button class="btn btn-xs btn-outline-success py-0 px-2" onclick="updateTaskStatus(${task.id}, 'completed')">Complete</button>
                        </div>
                    `;
                    
                    taskHtml += `</div>`;
                    tasksList.innerHTML += taskHtml;
                });
            } else {
                document.getElementById('drawerTasksContainer').style.display = 'none';
            }

            document.getElementById('drawerBackdrop').style.display = 'block';
            document.getElementById('roomDrawer').classList.add('open');
        }

        function closeRoomDrawer() {
            document.getElementById('roomDrawer').classList.remove('open');
            document.getElementById('drawerBackdrop').style.display = 'none';
            currentRoomId = null;
        }

        function updateCleanliness(status) {
            if (!currentRoomId) return;
            
            fetch(`housekeeping/room-status/${currentRoomId}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ cleanliness_status: status })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    // Update Room Button styles
                    let btn = document.getElementById(`room-btn-${currentRoomId}`);
                    btn.className = `room-btn w-100 status-${status}`;
                    
                    let labels = {
                        'clean': "{{ $t['clean'] }}",
                        'dirty': "{{ $t['dirty'] }}",
                        'cleaning': "{{ $t['cleaning'] }}"
                    };
                    document.getElementById(`room-label-${currentRoomId}`).innerText = labels[status];

                    // Recalculate stats dynamically
                    refreshStats();
                    closeRoomDrawer();
                }
            });
        }

        function updateTaskStatus(taskId, status) {
            fetch(`housekeeping/task-status/${taskId}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ status: status })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    // Update task data in local list
                    let task = tasksData.find(t => t.id == taskId);
                    if (task) task.status = status;
                    // Reopen drawer to refresh view
                    let roomBtn = document.getElementById(`room-btn-${currentRoomId}`);
                    let roomNo = roomBtn.querySelector('span').innerText;
                    let cleanliness = roomBtn.className.match(/status-\w+/)[0].replace('status-', '');
                    openRoomDrawer(currentRoomId, roomNo, cleanliness);
                }
            });
        }

        function refreshStats() {
            let clean = document.querySelectorAll('.room-btn.status-clean').length;
            let dirty = document.querySelectorAll('.room-btn.status-dirty').length;
            let cleaning = document.querySelectorAll('.room-btn.status-cleaning').length;
            
            document.getElementById('stat-clean').innerText = clean;
            document.getElementById('stat-dirty').innerText = dirty;
            document.getElementById('stat-cleaning').innerText = cleaning;
        }
    </script>
</body>
</html>
