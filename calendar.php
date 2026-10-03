<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Clinic Calendar | Victoria Advanced Dental Care</title>
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <link rel="icon" type="image/png" href="img/vadc_icon.ico">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/3.9.0/fullcalendar.min.css" rel="stylesheet">
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .calendar-v2-page {
            --calendar-ink: #263248;
            --calendar-muted: #758198;
            --calendar-border: #e6eaf0;
            --calendar-accent: #5969d9;
            color: var(--calendar-ink);
            padding-bottom: 1.5rem;
        }

        .calendar-v2-page .calendar-heading {
            align-items: center;
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            margin: .25rem 0 1.15rem;
        }

        .calendar-v2-page .calendar-heading h1 {
            font-size: 1.45rem;
            font-weight: 700;
            margin: 0;
        }

        .calendar-v2-page .calendar-heading p {
            color: var(--calendar-muted);
            font-size: .9rem;
            margin: .25rem 0 0;
        }

        .calendar-v2-page .calendar-shell {
            background: #fff;
            border: 1px solid var(--calendar-border);
            border-radius: .75rem;
            box-shadow: 0 4px 16px rgba(36, 50, 77, .045);
            overflow: visible;
            padding: 1.1rem 1.25rem 1.25rem;
        }

        .calendar-v2-page .calendar-feedback {
            border-radius: .4rem;
            display: none;
            margin-bottom: 1rem;
        }

        .calendar-v2-page .fc-toolbar {
            align-items: center;
            display: flex;
            flex-wrap: wrap;
            gap: .75rem;
            margin-bottom: 1.25rem !important;
        }

        .calendar-v2-page .fc-toolbar .fc-left,
        .calendar-v2-page .fc-toolbar .fc-center,
        .calendar-v2-page .fc-toolbar .fc-right {
            align-items: center;
            display: flex;
            float: none;
            gap: .45rem;
        }

        .calendar-v2-page .fc-toolbar .fc-center {
            flex: 1 1 auto;
            justify-content: center;
            order: 2;
        }

        .calendar-v2-page .fc-toolbar .fc-left {
            order: 1;
        }

        .calendar-v2-page .fc-toolbar .fc-right {
            order: 3;
        }

        .calendar-v2-page .fc-toolbar h2 {
            color: var(--calendar-ink);
            font-size: 1.18rem;
            font-weight: 700;
            margin: 0;
        }

        .calendar-v2-page .fc button {
            background: #fff;
            border: 1px solid #dce2eb;
            border-radius: .42rem;
            box-shadow: none;
            color: #48566d;
            font-family: inherit;
            font-size: .86rem;
            font-weight: 600;
            height: auto;
            padding: .48rem .72rem;
            text-shadow: none;
            transition: background-color .15s ease, border-color .15s ease, color .15s ease;
        }

        .calendar-v2-page .fc button:hover,
        .calendar-v2-page .fc button:focus {
            background: #f3f5fb;
            border-color: #cbd3e2;
            color: var(--calendar-accent);
        }

        .calendar-v2-page .fc button.fc-state-active {
            background: #eef0ff;
            border-color: #cbd0ff;
            color: #4858c9;
        }

        .calendar-v2-page .fc button.fc-state-disabled {
            opacity: .55;
        }

        .calendar-v2-page .fc th {
            background: #f7f8fb;
            border-color: var(--calendar-border);
            color: #657188;
            font-size: .76rem;
            font-weight: 700;
            letter-spacing: .045em;
            padding: .7rem .25rem;
            text-transform: uppercase;
        }

        .calendar-v2-page .fc td,
        .calendar-v2-page .fc th {
            border-color: var(--calendar-border);
        }

        .calendar-v2-page .fc-day-number {
            color: #58657a;
            font-size: .85rem;
            padding: .55rem .65rem !important;
        }

        .calendar-v2-page .fc-unthemed td.fc-today {
            background: #f1f3ff;
        }

        .calendar-v2-page .fc-day-header a,
        .calendar-v2-page .fc-day-number a {
            color: inherit;
        }

        .calendar-v2-page .fc-event {
            border: 0;
            border-radius: .28rem;
            cursor: pointer;
            font-size: .78rem;
            margin: 1px 2px;
            padding: 2px 4px;
            transition: filter .15s ease, box-shadow .15s ease;
        }

        .calendar-v2-page .fc-event:hover {
            box-shadow: 0 2px 7px rgba(28, 40, 67, .18);
            filter: brightness(.96);
        }

        .calendar-v2-page .fc-more {
            color: var(--calendar-accent);
            cursor: pointer;
            display: inline-block;
            font-size: .76rem;
            font-weight: 700;
            margin: 2px 4px;
            text-decoration: none;
        }

        .calendar-v2-page .fc-more:hover,
        .calendar-v2-page .fc-more:focus {
            color: #3d4dc0;
            text-decoration: underline;
        }

        .calendar-v2-page .fc-more-popover {
            border: 1px solid var(--calendar-border);
            border-radius: .55rem;
            box-shadow: 0 8px 24px rgba(36, 50, 77, .16);
            max-width: min(320px, calc(100vw - 32px));
            overflow: hidden;
            z-index: 1050;
        }

        .calendar-v2-page .fc-more-popover .fc-header {
            background: #f7f8fb;
            color: var(--calendar-ink);
            font-size: .85rem;
            font-weight: 700;
            padding: .65rem .8rem;
        }

        .calendar-v2-page .fc-more-popover .fc-body {
            max-height: 260px;
            overflow-x: hidden;
            overflow-y: auto;
            padding: .35rem .45rem;
        }

        .calendar-v2-page .fc-more-popover .fc-event-container {
            padding: 0;
        }

        .calendar-v2-page .fc-time-grid .fc-slats td {
            height: 2.7em;
        }

        .calendar-v2-page .fc-time-grid .fc-axis {
            color: #758198;
            font-size: .78rem;
        }

        .calendar-v2-page .fc-time-grid .fc-now-indicator-line,
        .calendar-v2-page .fc-time-grid .fc-now-indicator-arrow {
            border-color: #e44f63;
        }

        .calendar-v2-page .fc-time-grid .fc-now-indicator-arrow {
            border-top-color: #e44f63;
        }

        .calendar-v2-page .fc-highlight {
            background: rgba(89, 105, 217, .13);
        }

        .calendar-v2-modal .modal-content {
            border: 0;
            border-radius: .7rem;
            box-shadow: 0 14px 40px rgba(29, 39, 61, .2);
        }

        .calendar-v2-modal .modal-header {
            border-bottom: 1px solid #edf0f5;
            padding: 1.1rem 1.35rem;
        }

        .calendar-v2-modal .modal-title {
            font-size: 1.1rem;
            font-weight: 700;
        }

        .calendar-v2-modal .modal-body {
            padding: 1.25rem 1.35rem;
        }

        .calendar-v2-modal .modal-footer {
            border-top: 1px solid #edf0f5;
            padding: .9rem 1.35rem;
        }

        .calendar-v2-modal label {
            color: #48566d;
            font-size: .86rem;
            font-weight: 600;
        }

        .calendar-v2-modal .form-control {
            border-color: #dce2eb;
            border-radius: .4rem;
        }

        .calendar-v2-modal .form-control:focus {
            border-color: #909cf0;
            box-shadow: 0 0 0 .15rem rgba(89, 105, 217, .14);
        }

        .calendar-v2-page .btn-primary {
            background: var(--calendar-accent);
            border-color: var(--calendar-accent);
        }

        @media (max-width: 767.98px) {
            .calendar-v2-page .calendar-shell {
                padding: .75rem;
            }

            .calendar-v2-page .fc-toolbar {
                justify-content: space-between;
            }

            .calendar-v2-page .fc-toolbar .fc-center {
                flex-basis: 100%;
                justify-content: flex-start;
                order: 0;
            }

            .calendar-v2-page .fc-toolbar .fc-center h2 {
                font-size: 1.05rem;
            }

            .calendar-v2-page .fc-toolbar .fc-left,
            .calendar-v2-page .fc-toolbar .fc-right {
                flex-wrap: wrap;
            }

            .calendar-v2-page .fc button {
                padding: .42rem .55rem;
            }

            .calendar-v2-page .fc-view-container {
                font-size: .82rem;
            }
        }
    </style>
</head>

<body id="page-top">
    <div id="wrapper">
        <?php include_once('bars/sidebar.php'); ?>
        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">
                <?php include_once('bars/topbar.php'); ?>
                <div class="container-fluid calendar-v2-page" id="content-table">
                    <div class="calendar-heading">
                        <div>
                            <h1>Clinic calendar</h1>
                            <p>View appointments and clinic availability</p>
                        </div>
                        <button type="button" class="btn btn-primary" id="new-calendar-event">
                            <i class="fas fa-plus mr-1" aria-hidden="true"></i> New event
                        </button>
                    </div>
                    <div class="calendar-shell">
                        <div id="calendar-feedback" class="alert" role="status" aria-live="polite"></div>
                        <div id="calendar"></div>
                    </div>
                </div>
            </div>
            <?php include_once('bars/footer.php'); ?>
        </div>
    </div>

    <div class="modal fade calendar-v2-modal" id="event_entry_modal" tabindex="-1" role="dialog"
        aria-labelledby="modalLabel" aria-hidden="true">
        <div class="modal-dialog modal-md" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalLabel">New calendar event</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="event_id" value="">
                    <div class="form-group">
                        <label>Event type</label>
                        <div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="eventType" id="defaultEvent"
                                    value="default">
                                <label class="form-check-label" for="defaultEvent">Clinic availability</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="eventType" id="customEvent"
                                    value="custom" checked>
                                <label class="form-check-label" for="customEvent">Appointment / custom</label>
                            </div>
                        </div>
                    </div>
                    <div class="form-group" id="defaultEventContainer" style="display:none;">
                        <label for="event_name">Availability</label>
                        <select id="event_name" class="form-control">
                            <option value="Closed">Closed</option>
                            <option value="Fully Booked">Fully Booked</option>
                            <option value="Holiday-Closed">Holiday-Closed</option>
                        </select>
                    </div>
                    <div id="customEventContainer">
                        <div class="form-group">
                            <label for="appointmentTime">Appointment time</label>
                            <input type="time" class="form-control" id="appointmentTime" name="appointmentTime"
                                step="1800" value="08:00">
                        </div>
                        <div class="form-group">
                            <label for="custom_event_name">Details</label>
                            <textarea id="custom_event_name" class="form-control" rows="6">Patient:
Contact:
Procedure:
Dentist:</textarea>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-sm-6">
                            <label for="event_start_date">Event start</label>
                            <input type="date" id="event_start_date" class="form-control" required>
                        </div>
                        <div class="form-group col-sm-6">
                            <label for="event_end_date">Event end</label>
                            <input type="date" id="event_end_date" class="form-control" required>
                        </div>
                    </div>
                    <div id="event-form-feedback" class="small text-danger" role="alert" aria-live="polite"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" id="delete_event_button" class="btn btn-outline-danger mr-auto" disabled>
                        <i class="far fa-trash-alt mr-1" aria-hidden="true"></i> Delete
                    </button>
                    <button type="button" class="btn btn-light" data-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="save-calendar-event">Save event</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.20.1/moment.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/3.9.0/fullcalendar.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"></script>
    <script src="js/sb-admin-2.min.js"></script>
    <script src="controllers/logOutConroller.js"></script>
    <script src="controllers/sessionController.js"></script>
    <script src="controllers/calendarController-v5.js"></script>
</body>

</html>