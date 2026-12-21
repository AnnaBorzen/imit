<template>
    <div class="container py-4">
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-light">
                <h4 class="mb-0">Информационные блоки</h4>
            </div>

            <div class="card-body">
                <!-- Список занятий для дня -->
                <div v-for="(item, itemIndex) in localInfoBlock" :key="itemIndex" class="row g-3 align-items-center mb-3">
                    <div class="col-md-4">
                        <label class="form-label">Страница</label>
                        <select v-model="item.type" class="form-control">
                            <option value="" disabled>Выберите страницу</option>
                            <option v-for="type in types"
                                    :key="type.id"
                                    :value="type.id">
                                {{ type.name }}
                            </option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Цвет</label>
                        <select v-model="item.color" class="form-control">
                            <option value="" disabled>Выберите цвет</option>
                            <option v-for="color in colors"
                                    :key="color.id"
                                    :value="color.id">
                                {{ color.name }}
                            </option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Текст</label>
                        <textarea type="text" class="form-control" v-model="item.text" placeholder="Текст">
                        </textarea>
                    </div>
                    <div class="col-md-2 m-3">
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
    name: 'InfoBlockForm',
    props: {
        infoBlock: {
            type: Array,
            default: () => []
        }
    },
    data() {
        return {
            localInfoBlock: [...this.infoBlock],
            types: [
                {id: 1, name: 'Студенту'},
                {id: 2, name: 'Школьнику'},
                {id: 3, name: 'Абитуриенту'},
            ],
            colors : [
                {id: 1, name: 'Красный'},
                {id: 2, name: 'Жёлтый'},
                {id: 3, name: 'Голубой'},
            ],
        };
    },
    methods: {
        addItem() {
            this.localInfoBlock.push({
                id: null,
                color: '',
                type: '',
                text: '',
            });
        },
        removeItem(itemIndex) {
            this.localInfoBlock.splice(itemIndex, 1);
        },
        async saveSchedule() {
            try {
                const response = await axios.post('/admin/info-block/update', {
                    info_block: this.localInfoBlock
                });

                alert('Расписание успешно сохранено!');
                console.log('Ответ сервера:', response.data);

                // Обновляем пропс через событие (если нужно)
                this.$emit('update:intraSemesters', [...this.localInfoBlock]);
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
