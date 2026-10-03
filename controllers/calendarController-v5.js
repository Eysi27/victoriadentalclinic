(function ($) {
  'use strict';

  var serviceUrl = 'services/calendarServiceV2.php';
  var calendarInitialized = false;

  function showFeedback(message, isError) {
    $('#calendar-feedback')
      .toggleClass('alert-danger', Boolean(isError))
      .toggleClass('alert-success', !isError)
      .text(message)
      .stop(true, true)
      .fadeIn(150);
  }

  function showFormError(message) {
    $('#event-form-feedback').text(message || '');
  }

  function toggleEventInput() {
    var isDefault = $('#defaultEvent').is(':checked');
    $('#defaultEventContainer').toggle(isDefault);
    $('#customEventContainer').toggle(!isDefault);
  }

  function formatDate(date) {
    return moment(date).format('YYYY-MM-DD');
  }

  function prepareNewEvent(start, end, selectedTime) {
    $('#event_id').val('');
    $('#delete_event_button').prop('disabled', true);
    $('#modalLabel').text('New calendar event');
    $('#save-calendar-event').text('Save event');
    $('#customEvent').prop('checked', true);
    $('#custom_event_name').val('Patient:\nContact:\nProcedure:\nDentist:');
    $('#appointmentTime').val(selectedTime || '08:00');
    $('#event_start_date').val(formatDate(start));
    $('#event_end_date').val(formatDate(end || start));
    showFormError('');
    toggleEventInput();
    $('#event_entry_modal').modal('show');
  }

  function prepareEventEdit(event) {
    $('#event_id').val(event.event_id);
    $('#event_start_date').val(event.event_start_date);
    $('#event_end_date').val(event.event_end_date);
    $('#appointmentTime').val((event.event_time || '').substring(0, 5));

    if (['Closed', 'Fully Booked', 'Holiday-Closed'].indexOf(event.event_name) !== -1) {
      $('#defaultEvent').prop('checked', true);
      $('#event_name').val(event.event_name);
    } else {
      $('#customEvent').prop('checked', true);
      $('#custom_event_name').val(event.event_name);
    }

    $('#modalLabel').text('Edit calendar event');
    $('#save-calendar-event').text('Save changes');
    $('#delete_event_button').prop('disabled', false);
    showFormError('');
    toggleEventInput();
    $('#event_entry_modal').modal('show');
  }

  function loadEvents(start, end, timezone, callback) {
    $.ajax({
      url: serviceUrl,
      type: 'GET',
      dataType: 'json',
      data: {
        action: 'list',
        start: start.format('YYYY-MM-DD'),
        end: end.format('YYYY-MM-DD')
      }
    }).done(function (response) {
      if (!response || response.status !== true || !Array.isArray(response.data)) {
        showFeedback(response && response.msg ? response.msg : 'Could not load calendar events.', true);
        callback([]);
        return;
      }

      $('#calendar-feedback').hide();
      callback(response.data);
    }).fail(function () {
      showFeedback('Unable to load calendar events. Please try again.', true);
      callback([]);
    });
  }

  function initializeCalendar() {
    if (calendarInitialized) {
      return;
    }
    calendarInitialized = true;

    $('#calendar').fullCalendar({
      defaultView: 'month',
      timeZone: 'local',
      height: 'auto',
      header: {
        left: 'prev,next today',
        center: 'title',
        right: 'agendaDay,agendaWeek,month'
      },
      buttonText: {
        today: 'Today',
        month: 'Month',
        agendaWeek: 'Week',
        agendaDay: 'Day'
      },
      views: {
        month: { eventLimit: 2 },
        agendaWeek: { eventLimit: false },
        agendaDay: { eventLimit: false }
      },
      minTime: '07:00:00',
      maxTime: '21:00:00',
      slotDuration: '00:30:00',
      nowIndicator: true,
      eventOrder: 'start,-duration,allDay,title',
      selectable: true,
      selectHelper: true,
      editable: true,
      eventDurationEditable: false,
      displayEventTime: false,
      events: loadEvents,
      select: function (start, end, jsEvent, view) {
        var dateFormat = view.name === 'month' ? 'YYYY-MM-DD' : 'YYYY-MM-DD';
        var selectedTime = view.name === 'month' ? '08:00' : start.format('HH:mm');
        prepareNewEvent(start.format(dateFormat), end.format(dateFormat), selectedTime);
      },
      dayClick: function (date, jsEvent, view) {
        var selectedTime = view.name === 'month' ? '08:00' : date.format('HH:mm');
        prepareNewEvent(date, date, selectedTime);
      },
      eventClick: function (event, jsEvent) {
        jsEvent.preventDefault();
        prepareEventEdit(event);
      },
      eventDrop: function (event, delta, revertFunc) {
        var movedStartDate = event.start.format('YYYY-MM-DD');
        var daysMoved = moment(movedStartDate).diff(moment(event.event_start_date), 'days');
        var movedEndDate = moment(event.event_end_date)
          .add(daysMoved, 'days')
          .format('YYYY-MM-DD');

        $.ajax({
          url: serviceUrl,
          type: 'POST',
          dataType: 'json',
          data: {
            action: 'update',
            event_id: event.event_id,
            event_name: event.event_name,
            event_start_date: movedStartDate,
            event_end_date: movedEndDate,
            event_time: event.start.format('HH:mm')
          }
        }).done(function (response) {
          if (!response || response.status !== true) {
            revertFunc();
            showFeedback(response && response.msg ? response.msg : 'The event could not be moved.', true);
            return;
          }
          showFeedback('Event rescheduled.', false);
          $('#calendar').fullCalendar('refetchEvents');
        }).fail(function () {
          revertFunc();
          showFeedback('Unable to reschedule the event. Please try again.', true);
        });
      },
      eventRender: function (event, element) {
        element.attr('title', event.title || event.event_name || 'Calendar event');
      },
      eventLimitClick: 'popover'
    });
  }

  function saveEvent() {
    var eventName = $('#defaultEvent').is(':checked')
      ? $('#event_name').val()
      : $('#custom_event_name').val().trim();
    var startDate = $('#event_start_date').val();
    var endDate = $('#event_end_date').val();
    var eventTime = $('#appointmentTime').val() || '08:00';
    var eventId = $('#event_id').val();

    if (!eventName || !startDate || !endDate || !eventTime) {
      showFormError('Please enter all required details.');
      return;
    }
    if (endDate < startDate) {
      showFormError('The event end date cannot be before its start date.');
      return;
    }

    var $saveButton = $('#save-calendar-event').prop('disabled', true);
    $.ajax({
      url: serviceUrl,
      type: 'POST',
      dataType: 'json',
      data: {
        action: eventId ? 'update' : 'create',
        event_id: eventId,
        event_name: eventName,
        event_start_date: startDate,
        event_end_date: endDate,
        event_time: eventTime
      }
    }).done(function (response) {
      if (!response || response.status !== true) {
        showFormError(response && response.msg ? response.msg : 'The event could not be saved.');
        return;
      }

      $('#event_entry_modal').modal('hide');
      $('#calendar').fullCalendar('refetchEvents');
      showFeedback(response.msg || 'Event saved.', false);
    }).fail(function () {
      showFormError('Unable to save the event. Please try again.');
    }).always(function () {
      $saveButton.prop('disabled', false);
    });
  }

  function deleteEvent() {
    var eventId = $('#event_id').val();
    if (!eventId) {
      return;
    }
    if (!window.confirm('Are you sure you want to delete this event?')) {
      return;
    }

    var $deleteButton = $('#delete_event_button').prop('disabled', true);
    $.ajax({
      url: serviceUrl,
      type: 'POST',
      dataType: 'json',
      data: { action: 'delete', event_id: eventId }
    }).done(function (response) {
      if (!response || response.status !== true) {
        showFormError(response && response.msg ? response.msg : 'The event could not be deleted.');
        return;
      }
      $('#event_entry_modal').modal('hide');
      $('#calendar').fullCalendar('refetchEvents');
      showFeedback(response.msg || 'Event deleted.', false);
    }).fail(function () {
      showFormError('Unable to delete the event. Please try again.');
    }).always(function () {
      $deleteButton.prop('disabled', false);
    });
  }

  $(function () {
    initializeCalendar();
    $('input[name="eventType"]').on('change', toggleEventInput);
    $('#new-calendar-event').on('click', function () {
      var today = moment();
      prepareNewEvent(today, today, '08:00');
    });
    $('#save-calendar-event').on('click', saveEvent);
    $('#delete_event_button').on('click', deleteEvent);
    $('#event_entry_modal').on('hidden.bs.modal', showFormError.bind(null, ''));
  });
})(jQuery);
