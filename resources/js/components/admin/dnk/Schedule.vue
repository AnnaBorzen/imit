<template>
    <div class="container py-4">
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-light">
                <h4 class="mb-0">Редактирование расписания</h4>
            </div>

            <div class="card-body">
                <!-- Дни недели -->
                <div v-for="(day, dayIndex) in weekdays" :key="day.id" class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">{{ day.name }}</h5>
                    </div>
                    <div class="card-body">
                        <!-- Список занятий для дня -->
                        <div v-for="(item, itemIndex) in getDayItems(day.id)" :key="itemIndex" class="row g-3 align-items-center mb-3">
                            <div class="col-md-4">
                                <label class="form-label">Дисциплина</label>
                                <select v-model="item.discipline_id" class="form-control">
                                    <option value="" disabled>Выберите дисциплину</option>
                                    <option v-for="discipline in disciplines"
                                            :key="discipline.id"
                                            :value="discipline.id">
                                        {{ discipline.name }}
                                    </option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Аудитория</label>
                                <input type="text" class="form-control" v-model="item.auditory" placeholder="Аудитория">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Время начала</label>
                                <input type="time" class="form-control" v-model="item.time_start">
                            </div>
                            <div class="col-md-2">
                                <button @click="removeItem(dayIndex, itemIndex)"
                                        class="btn btn-danger w-100">
                                    Удалить
                                </button>
                            </div>
                        </div>
                        <button @click="addItem(dayIndex)" class="btn btn-outline-primary">
                            <i class="bi bi-plus"></i> Добавить занятие
                        </button>
                    </div>
                </div>
            </div>

            <div class="card-footer bg-light">
                <button @click="saveSchedule" class="btn btn-primary me-2">
                    <i class="bi bi-save"></i> Сохранить
                </button>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: 'ScheduleEditor',
    props: {
        initialSchedule: {
            type: Array,
            default: () => []
        }
    },
    data() {
        return {
            scheduleData: [],
            disciplines: [],
            weekdays: [
                { id: 1, name: 'Понедельник' },
                { id: 2, name: 'Вторник' },
                { id: 3, name: 'Среда' },
                { id: 4, name: 'Четверг' },
                { id: 5, name: 'Пятница' },
                { id: 6, name: 'Суббота' },
                { id: 7, name: 'Воскресенье' }
            ]
        }
    },
    created() {
        this.initializeSchedule();
        this.loadDisciplines();
    },
    methods: {
        initializeSchedule() {
            if (this.initialSchedule.length > 0) {
                this.scheduleData = JSON.parse(JSON.stringify(this.initialSchedule));
            } else {
                this.scheduleData = this.weekdays.map(day => ({
                    weekday: day.id,
                    items: []
                }));
            }
        },
        getDayItems(weekdayId) {
            const day = this.scheduleData.find(d => d.weekday === weekdayId);
            return day ? day.items : [];
        },
        async loadDisciplines() {
            try {
                const response = await axios.get('/admin/disciplines');
                this.disciplines = response.data;
            } catch (error) {
                console.error('Ошибка загрузки дисциплин:', error);
            }
        },
        addItem(dayIndex) {
            this.scheduleData[dayIndex].items.push({
                id: null,
                discipline_id: '',
                auditory: '',
                time_start: '08:00',
                weekday: this.scheduleData[dayIndex].weekday
            });
        },
        removeItem(dayIndex, itemIndex) {
            this.scheduleData[dayIndex].items.splice(itemIndex, 1);
        },
        async saveSchedule() {
            try {
                const dataToSend = this.scheduleData
                    .filter(day => day.items.length > 0)
                    .map(day => ({
                        weekday: day.weekday,
                        items: day.items
                    }));

                const response = await axios.post('/admin/dnk-schedule/update', {
                    schedule: dataToSend
                });

                alert('Расписание успешно сохранено!');
                console.log('Ответ сервера:', response.data);
            } catch (error) {
                console.error('Ошибка сохранения:', error);
                alert('Произошла ошибка при сохранении');
            }
        }
    }
};
</script>

<style scoped>
.card {
    border-radius: 0.5rem;
}

.form-control {
    border-radius: 0.375rem;
}

.btn {
    border-radius: 0.375rem;
}
</style>
