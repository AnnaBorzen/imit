<template>
    <div class="container py-4">
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-light">
                <h4 class="mb-0">Редактирование внутрисеместровых аттестаций</h4>
            </div>

            <div class="card-body">
                        <!-- Список занятий для дня -->
                        <div v-for="(item, itemIndex) in localIntraSemesters" :key="itemIndex" class="row g-3 align-items-center mb-3">
                            <div class="col-md-3">
                                <label class="form-label">Группы</label>
                                <input type="text" class="form-control" v-model="item.groups" placeholder="Аудитория">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">1 аттестация</label>
                                <input type="date" class="form-control" v-model="item.one_certification_date_start" placeholder="Аудитория">
                                —
                                <input type="date" class="form-control" v-model="item.one_certification_date_end" placeholder="Аудитория">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">2 аттестация</label>
                                <input type="date" class="form-control" v-model="item.two_certification_date_start" placeholder="Аудитория">
                                —
                                <input type="date" class="form-control" v-model="item.two_certification_date_end" placeholder="Аудитория">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">3 аттестация</label>
                                <input type="date" class="form-control" v-model="item.three_certification_date_start" placeholder="Аудитория">
                                —
                                <input type="date" class="form-control" v-model="item.three_certification_date_end" placeholder="Аудитория">
                            </div>
                            <div class="col-md-2">
                                <button @click="removeItem(itemIndex)"
                                        class="btn btn-danger w-100">
                                    Удалить
                                </button>
                            </div>
                        </div>
                        <button @click="addItem()" class="btn btn-outline-primary">
                            <i class="bi bi-plus"></i> Добавить
                        </button>
                    </div>
                </div>
            </div>

            <div class="card-footer bg-light">
                <button @click="saveSchedule" class="btn btn-primary me-2">
                    <i class="bi bi-save"></i> Сохранить
                </button>
            </div>
</template>

<script>
export default {
    name: 'IntraSemesterForm',
    props: {
        intraSemesters: {
            type: Array,
            default: () => []
        }
    },
    data() {
        return {
            localIntraSemesters: [...this.intraSemesters]
        };
    },
    methods: {
        addItem() {
            this.localIntraSemesters.push({
                id: null,
                groups: '',
                one_certification_date_start: '',
                one_certification_date_end: '',
                two_certification_date_start: '',
                two_certification_date_end: '',
                three_certification_date_start: '',
                three_certification_date_end: '',
            });
        },
        removeItem(itemIndex) {
            this.localIntraSemesters.splice(itemIndex, 1);
        },
        async saveSchedule() {
            try {
                const response = await axios.post('/admin/intra-semesters/update', {
                    schedule: this.localIntraSemesters
                });

                alert('Расписание успешно сохранено!');
                console.log('Ответ сервера:', response.data);

                // Обновляем пропс через событие (если нужно)
                this.$emit('update:intraSemesters', [...this.localIntraSemesters]);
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
