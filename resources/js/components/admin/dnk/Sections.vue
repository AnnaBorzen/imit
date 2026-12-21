<template>
    <div class="container py-4">
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-light">
                <h4 class="mb-0">
                    <span v-if="isEdit">Редактирование секции</span>
                    <span v-else>Создание секции</span>
                </h4>
            </div>

            <div class="card-body">
                <!-- Основная информация секции -->
                <div class="mb-4">
                    <h5 class="mb-3">ДНК секция</h5>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Название секции</label>
                            <input type="text" class="form-control" v-model="section.name" placeholder="Введите название">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Описание секции</label>
                            <input type="text" class="form-control" v-model="section.description" placeholder="Введите описание">
                        </div>
                    </div>
                </div>

                <!-- Загрузка PDF -->
                <div class="mb-4">
                    <label for="formFile" class="form-label">PDF файл</label>
                    <input class="form-control" type="file" id="formFile" ref="fileInput" accept=".pdf" @change="handleFileChange">
                </div>

                <!-- Список дисциплин -->
                <div class="mb-4">
                    <h5 class="mb-3">Дисциплины</h5>

                    <div v-for="(item, index) in section.disciplines" :key="index" class="card mb-3">
                        <div class="card-body">
                            <div class="row g-3 align-items-center">
                                <div class="col-md-3">
                                    <label class="form-label">Название дисциплины</label>
                                    <input type="text" class="form-control" v-model="item.name" placeholder="Введите название">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Описание дисциплины</label>
                                    <textarea  type="text" class="form-control" v-model="item.description" placeholder="Введите описание">
                                    </textarea>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Класс</label>
                                    <input type="text" class="form-control" v-model="item.class_school" placeholder="Введите классы">
                                </div>
                                <div class="col-md-2 d-flex align-items-end">
                                    <button @click="removeDiscipline(index)" class="btn btn-danger w-100">
                                        <i class="bi bi-trash"></i> Удалить
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <button @click="addDiscipline" class="btn btn-outline-primary">
                        <i class="bi bi-plus"></i> Добавить дисциплину
                    </button>
                </div>
            </div>

            <div class="card-footer bg-light">
                <button @click="save" class="btn btn-primary">
                    <i class="bi bi-save"></i> Сохранить
                </button>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: 'Schedule',
    props: {
        isEdit: {
            type: Boolean,
            default: false,
        },
        section: {
            type: Object,
            default: () => ({
                id: null,
                name: '',
                description: '',
                file: null,
                disciplines: [
                    {id: null, name: '', description: '', class_school: ''},
                ],
            }),
        },
    },
    methods: {
        addDiscipline() {
            this.section.disciplines.push({
                id: null,
                name: '',
                description: ''});
            this.$forceUpdate();
        },
        removeDiscipline(index) {
            if (this.section.disciplines.length > 1) {
                this.section.disciplines.splice(index, 1);
                this.$forceUpdate();
            } else {
                alert('Должна остаться хотя бы одна дисциплина');
            }
        },
        handleFileChange(event) {
            const file = event.target.files[0];
            if (file && file.type === 'application/pdf') {
                this.section.file = file;
            } else {
                alert('Пожалуйста, выберите файл PDF');
                this.$refs.fileInput.value = '';
            }
        },
        save() {
            const formData = new FormData();
            // файл добавляем только если он реально выбран: иначе FormData превратит null в строку "null"
            if (this.section.file instanceof File) {
                formData.append('pdf_file', this.section.file);
            }
            formData.append('section', JSON.stringify(this.section));

            const url = this.isEdit
                ? `/admin/dnk-section/update/${this.section.id}`
                : '/admin/dnk-section/store';

            axios.post(url, formData, {
                headers: {
                    'Content-Type': 'multipart/form-data'
                }
            }).then((response) => {
                console.log(response);
                // Добавьте здесь обработку успешного сохранения
            }).catch(error => {
                console.error(error);
                // Добавьте здесь обработку ошибок
            });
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
