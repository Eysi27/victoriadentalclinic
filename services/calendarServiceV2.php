<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../database_connection.php';

function calendarV2Respond($status, $message, $data = array())
{
    echo json_encode(array(
        'status' => $status,
        'msg' => $message,
        'data' => $data
    ));
    exit;
}

function calendarV2ValidDate($value)
{
    if (!is_string($value)) {
        return false;
    }

    $date = DateTime::createFromFormat('!Y-m-d', $value);
    return $date && $date->format('Y-m-d') === $value;
}

function calendarV2ValidTime($value)
{
    if (!is_string($value)) {
        return false;
    }

    $time = DateTime::createFromFormat('!H:i', $value);
    return $time && $time->format('H:i') === $value;
}

function calendarV2Color($eventName)
{
    $eventName = trim($eventName);
    if (in_array($eventName, array('Closed', 'Fully Booked', 'Holiday-Closed'), true)) {
        return '#dc3545';
    }

    $dentist = '';
    if (preg_match('/Dentist:\s*(.+)/i', $eventName, $matches)) {
        $dentist = strtoupper(trim($matches[1]));
    }

    if (strpos($dentist, 'JAO') !== false) {
        return '#2563eb';
    }
    if (strpos($dentist, 'CARYL') !== false) {
        return '#4e1f6e';
    }
    if (strpos($dentist, 'KIM') !== false) {
        return '#f62477';
    }
    if (strpos($dentist, 'DANTE') !== false) {
        return '#18864b';
    }
    if (strpos($dentist, 'VEM') !== false) {
        return '#e98220';
    }
    return '#238b8b';
}

function calendarV2Failure($message, $code = 400)
{
    http_response_code($code);
    calendarV2Respond(false, $message);
}

if (!$con || mysqli_connect_errno()) {
    calendarV2Failure('Calendar service is temporarily unavailable.', 500);
}

$action = $_SERVER['REQUEST_METHOD'] === 'GET'
    ? ($_GET['action'] ?? 'list')
    : ($_POST['action'] ?? '');

if ($action === 'list' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    $rangeStart = $_GET['start'] ?? '';
    $rangeEnd = $_GET['end'] ?? '';

    if (calendarV2ValidDate($rangeStart) && calendarV2ValidDate($rangeEnd)) {
        $query = 'SELECT event_id, event_name, event_start_date, event_end_date, event_time
                  FROM calendar_event_master
                  WHERE event_end_date >= ? AND event_start_date < ?
                  ORDER BY event_start_date ASC, event_time ASC';
        $stmt = mysqli_prepare($con, $query);
        if (!$stmt) {
            calendarV2Failure('Unable to load calendar events.', 500);
        }
        mysqli_stmt_bind_param($stmt, 'ss', $rangeStart, $rangeEnd);
    } else {
        $query = 'SELECT event_id, event_name, event_start_date, event_end_date, event_time
                  FROM calendar_event_master
                  ORDER BY event_start_date ASC, event_time ASC';
        $stmt = mysqli_prepare($con, $query);
        if (!$stmt) {
            calendarV2Failure('Unable to load calendar events.', 500);
        }
    }

    if (!mysqli_stmt_execute($stmt)) {
        calendarV2Failure('Unable to load calendar events.', 500);
    }
    $result = mysqli_stmt_get_result($stmt);
    $events = array();

    while ($row = mysqli_fetch_assoc($result)) {
        $startDate = date('Y-m-d', strtotime($row['event_start_date']));
        $endDate = date('Y-m-d', strtotime($row['event_end_date']));
        $eventTime = $row['event_time'];
        $start = new DateTime($startDate . ' ' . $eventTime);
        $end = clone $start;
        $end->modify('+1 hour');
        $eventName = trim($row['event_name']);
        $formattedTime = date('g:i A', strtotime($eventTime));

        $events[] = array(
            'event_id' => $row['event_id'],
            'event_name' => $eventName,
            'event_start_date' => $startDate,
            'event_end_date' => $endDate,
            'event_time' => $eventTime,
            'title' => $eventName . "\nTime: " . $formattedTime,
            'start' => $start->format('Y-m-d\TH:i:s'),
            'end' => $end->format('Y-m-d\TH:i:s'),
            'color' => calendarV2Color($eventName),
            'url' => '#'
        );
    }

    calendarV2Respond(true, 'success', $events);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    calendarV2Failure('Unsupported calendar request.', 405);
}

if ($action === 'create' || $action === 'update') {
    $eventName = trim($_POST['event_name'] ?? '');
    $startDate = $_POST['event_start_date'] ?? '';
    $endDate = $_POST['event_end_date'] ?? '';
    $eventTime = $_POST['event_time'] ?? '';

    if ($eventName === '' || !calendarV2ValidDate($startDate) ||
        !calendarV2ValidDate($endDate) || $endDate < $startDate ||
        !calendarV2ValidTime($eventTime)) {
        calendarV2Failure('Please provide a valid event name, date range, and time.');
    }

    if ($action === 'create') {
        $stmt = mysqli_prepare(
            $con,
            'INSERT INTO calendar_event_master (event_name, event_start_date, event_end_date, event_time)
             VALUES (?, ?, ?, ?)'
        );
        if (!$stmt) {
            calendarV2Failure('Unable to save the event.', 500);
        }
        mysqli_stmt_bind_param($stmt, 'ssss', $eventName, $startDate, $endDate, $eventTime);
        $successMessage = 'Event added successfully.';
    } else {
        $eventId = filter_var($_POST['event_id'] ?? null, FILTER_VALIDATE_INT);
        if (!$eventId || $eventId < 1) {
            calendarV2Failure('Invalid event.');
        }

        $stmt = mysqli_prepare(
            $con,
            'UPDATE calendar_event_master
             SET event_name = ?, event_start_date = ?, event_end_date = ?, event_time = ?
             WHERE event_id = ?'
        );
        if (!$stmt) {
            calendarV2Failure('Unable to update the event.', 500);
        }
        mysqli_stmt_bind_param($stmt, 'ssssi', $eventName, $startDate, $endDate, $eventTime, $eventId);
        $successMessage = 'Event updated successfully.';
    }

    if (!mysqli_stmt_execute($stmt)) {
        calendarV2Failure($action === 'create' ? 'Unable to save the event.' : 'Unable to update the event.', 500);
    }
    calendarV2Respond(true, $successMessage);
}

if ($action === 'delete') {
    $eventId = filter_var($_POST['event_id'] ?? null, FILTER_VALIDATE_INT);
    if (!$eventId || $eventId < 1) {
        calendarV2Failure('Invalid event.');
    }

    $stmt = mysqli_prepare($con, 'DELETE FROM calendar_event_master WHERE event_id = ?');
    if (!$stmt) {
        calendarV2Failure('Unable to delete the event.', 500);
    }
    mysqli_stmt_bind_param($stmt, 'i', $eventId);
    if (!mysqli_stmt_execute($stmt)) {
        calendarV2Failure('Unable to delete the event.', 500);
    }
    calendarV2Respond(true, 'Event deleted successfully.');
}

calendarV2Failure('Unsupported calendar action.', 400);
