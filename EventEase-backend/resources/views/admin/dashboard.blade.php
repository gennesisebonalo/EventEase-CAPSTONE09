<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>EventEase Admin Dashboard</title>
    <style>
        body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    margin: 0;
    background-color: #f4f6f9;
    color: #2c3e50;
}

.container {
    display: flex;
    min-height: 100vh;
}

/* Sidebar */
.sidebar {
    width: 80px;
    background-color: #fff;
    border-right: 1px solid #e0e0e0;
    display: flex;
    flex-direction: column;
    align-items: center;
    padding-top: 20px;
    box-shadow: 2px 0 5px rgba(0, 0, 0, 0.02);
}

.sidebar a {
    display: flex;
    justify-content: center;
    align-items: center;
    width: 50px;
    height: 50px;
    margin: 12px 0;
    border-radius: 12px;
    color: #7f8c8d;
    font-size: 1.3rem;
    text-decoration: none;
    transition: background-color 0.2s ease, color 0.2s ease;
}

.sidebar a:hover,
.sidebar a.active {
    background-color: #e3ebff;
    color: #2962ff;
}

/* Main Content */
.main-content {
    flex: 1;
    padding: 30px 40px;
}

.header {
    font-size: 1.8rem;
    font-weight: 600;
    margin-bottom: 30px;
    color: #2d3436;
}

/* Overview Cards */
.overview {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

.card {
    background: white;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.06);
    transition: transform 0.2s ease-in-out;
    border-left: 4px solid #2962ff;
}

.card:hover {
    transform: translateY(-3px);
}

.card h2 {
    margin: 0;
    font-size: 1.6rem;
    color: #2962ff;
}

.card p {
    margin: 8px 0 0;
    color: #666;
}

/* Add Button */
.btn-add {
    display: inline-block;
    background-color: #2962ff;
    color: white;
    padding: 10px 20px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: bold;
    transition: background-color 0.3s ease;
    margin-bottom: 20px;
}

.btn-add:hover {
    background-color: #0039cb;
}

/* Table */
table {
    width: 100%;
    border-collapse: collapse;
    background: white;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.04);
}

th, td {
    padding: 16px 20px;
    text-align: left;
    font-size: 0.95rem;
    color: #2c3e50;
}

th {
    background-color: #f0f2f5;
    font-weight: 600;
}

tr:nth-child(even) {
    background-color: #fafbfc;
}

tr:hover {
    background-color: #f4f8ff;
}

/* Status badges */
.status {
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 600;
    display: inline-block;
    min-width: 90px;
    text-align: center;
    text-transform: capitalize;
}

.confirmed {
    background-color: #e0f7e9;
    color: #2e7d32;
}

.pending {
    background-color: #fff3cd;
    color: #ff9800;
}

.cancelled {
    background-color: #fdecea;
    color: #c62828;
}

/* Actions */
.actions a,
.actions button {
    border: none;
    background: none;
    cursor: pointer;
    font-size: 1.1rem;
    color: #555;
    transition: color 0.2s ease;
}

.actions a:hover,
.actions button:hover {
    color: #2962ff;
}

    </style>
    <script src="https://js.pusher.com/8.2.0/pusher.min.js"></script>
</head>
<body>
    <div class="container">
        <!-- Sidebar -->
        <div class="sidebar">
            <a href="/admin" class="active">🏠</a>
            <a href="{{ route('events.index') }}">📅</a>
            <a href="{{ route('attendees.index') }}">👥</a>
            <a href="{{ route('analytics.index') }}">📊</a>
            <a href="#">⚙️</a>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <div class="header">EventEase Admin Dashboard</div>

            <!-- Overview Cards -->
            <div class="overview">
                <div class="card">
                    <h2>2,350</h2>
                    <p>Attendees</p>
                </div>
                <div class="card">
                    <h2>18</h2>
                    <p>Upcoming Events</p>
                </div>
                <div class="card">
                    <h2>24</h2>
                    <p>Tasks</p>
                </div>
                <div class="card">
                    <h2>1,200</h2>
                    <p>Registrations</p>
                </div>
            </div>

            <!-- Manage Events Table -->
            <a href="{{ route('events.create') }}" class="btn-add">+ Add New Event</a>
            <table>
                <thead>
                    <tr>
                        <th>Event Name</th>
                        <th>Date</th>
                        <th>Location</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($events as $event)
                        <tr>
                            <td>{{ $event->title }}</td>
                            <td>{{ \Carbon\Carbon::parse($event->start_time)->format('F d, Y') }}</td>
                            <td>{{ $event->venue->name }}</td>
                            <td>
                                @php
                                    $status = get_event_status($event->start_time, $event->end_time);
                                @endphp
                                <span class="status {{ strtolower($status) }}">{{ $status }}</span>
                            </td>
                            <td class="actions">
                                <a href="{{ route('events.edit', $event->id) }}">✏️</a>
                                <form action="{{ route('events.destroy', $event->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit">❌</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <script>
        Pusher.logToConsole = true;
        var pusher = new Pusher('{{ env("PUSHER_APP_KEY") }}', {
            cluster: '{{ env("PUSHER_APP_CLUSTER") }}'
        });
        var channel = pusher.subscribe('events');
        channel.bind('App\\Events\\NewEventCreated', function(data) {
            alert('A new event has been created: ' + data.event.title);
        });
    </script>
</body>
</html>
