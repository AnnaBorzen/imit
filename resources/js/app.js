/**
 * First we will load all of this project's JavaScript dependencies which
 * includes Vue and other libraries. It is a great starting point when
 * building robust, powerful web applications using Vue and Laravel.
 */

import './bootstrap';
import 'bootstrap-icons/font/bootstrap-icons.css';
import { createApp } from 'vue';
import Schedule from '@/components/admin/Schedule.vue';
import DnkSections from '@/components/admin/dnk/Sections.vue';
import FormSchool from "@/components/frontend/FormSchool.vue";
import DnkSchedule from "@/components/admin/dnk/Schedule.vue";
import ChatBox from "@/components/journal/ChatBox.vue";
import IntraSemesterForm from "@/components/admin/IntraSemesterForm.vue"
import InfoBlockForm from "@/components/admin/InfoBlockForm.vue"

const app = createApp({});

app.component('schedule', Schedule);
app.component('formschool', FormSchool);
app.component('dnksections', DnkSections);
app.component('chatbox', ChatBox);
app.component('dnkschedule', DnkSchedule)
app.component('intrasemesterform', IntraSemesterForm);
app.component('infoblockform', InfoBlockForm);

app.mount('#vue-schedule');
app.mount('#vue-form-school');
app.mount('#vue-dnk-sections');
app.mount('#vue-chat-box');
app.mount('#vue-dnk-schedule');
app.mount('#vue-info-block-form');
