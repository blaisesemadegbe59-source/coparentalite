import './bootstrap';
import '../css/app.css';

import { Calendar } from '@fullcalendar/core';

import dayGridPlugin from '@fullcalendar/daygrid';
import timeGridPlugin from '@fullcalendar/timegrid';
import interactionPlugin from '@fullcalendar/interaction';



document.addEventListener('DOMContentLoaded', function () {

    let calendarEl = document.getElementById('calendar');

    if (calendarEl) {

        let calendar = new Calendar(calendarEl, {

            plugins: [
                dayGridPlugin,
                timeGridPlugin,
                interactionPlugin
            ],

            initialView: 'dayGridMonth',

            height: 700,

            headerToolbar: {

                left: 'prev,next today',

                center: 'title',

                right: 'dayGridMonth,timeGridWeek,timeGridDay'

            },

            buttonText: {

                today: 'Aujourd’hui',
                month: 'Mois',
                week: 'Semaine',
                day: 'Jour'

            },

            locale: 'fr',

            selectable: true,

            editable: true,

            events: window.calendarEvents || [],

        });

        calendar.render();
    }

});