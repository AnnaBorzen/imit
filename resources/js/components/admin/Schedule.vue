<template>
    <div class="m2">
        <h2 v-if="isEdit"> Редактирование рассписания </h2> <h2 v-else> Создать рассписание </h2>
        <button class="btn btn-success m-2" @click="save">Сохранить</button>
    </div>
    <div class="card shadow-sm mb-4 m-4 p-4">
        <div class="form-input m-2">
            <label class="form-label">Дата начала</label>
            <input type="date" class="form-control" v-model="scheduleGeneral.date_start">
        </div>
        <div class="form-input m-2">
            <label class="form-label">Дата окончания</label>
            <input type="date" class="form-control" v-model="scheduleGeneral.date_end">
        </div>
        <div class="form-input m-2">
            <label class="form-label">Название</label>
            <input type="text" class="form-control" v-model="scheduleGeneral.name">
        </div>
        <div class="form-input m-2">
            <label class="form-label">Группы</label>
            <input type="text" class="form-control" v-model="scheduleGeneral.groups">
            <small class="form-text text-muted">Пропишите группы в ручную</small>
        </div>
        <div class="mb-3 m-2">
            <label for="formFile" class="form-label">Pdf</label>
            <input class="form-control"
                   type="file"
                   id="formFile"
                   ref="fileInput"
                   accept=".pdf"
                   @change="handleFileChange">
        </div>
        <div class="form-group m-2">
            <label for="formFile" class="form-label">Тип расписания</label>
            <select v-model="scheduleGeneral.type_schedule_id" class="custom-select form-control-border">
                <option v-for="type_schedule in type_schedules" :value="type_schedule.id">{{type_schedule.name}}</option>
            </select>
        </div>
    </div>
</template>

<script>


export default {
    name: 'Schedule',

    props: {
        scheduleGeneral: {
            type: Object,
            default: () => ({
                date_start: '',
                date_end: '',
                name: '',
                groups: '',
                type_schedule_id: null,
                file: null
            })
        },
        isEdit: {
            type: Boolean,
            default: false
        },
    },

    data() {
        return {
            type_schedules: [],
        };
    },
    created() {
        this.loadTypeSchedule();
        this.scheduleGeneral.date_start = this.scheduleGeneral.date_start.split(' ')[0];
        this.scheduleGeneral.date_end = this.scheduleGeneral.date_end.split(' ')[0];
    },
    methods: {
        async loadTypeSchedule() {
            try {
                const response = await axios.get('/admin/type-schedules');
                this.type_schedules = response.data;
            } catch (error) {
                console.error('Ошибка загрузки типов:', error);
            }
        },
        save(){
            const formData = new FormData();
            // файл добавляем только если он реально выбран: иначе FormData превратит null в строку "null"
            if (this.scheduleGeneral.file instanceof File) {
                formData.append('pdf_file', this.scheduleGeneral.file);
            }
            formData.append('scheduleGeneral', JSON.stringify(this.scheduleGeneral));

            let url;
            if(this.isEdit){
                url = '/admin/schedule/update/' + this.scheduleGeneral.id;
            }else{
                url = '/admin/schedule/store';
            }

            axios.post(url, formData, {
                headers: {
                    'Content-Type': 'multipart/form-data'
                }
            }).then((response) => {
                console.log(response)
            });
        },
        handleFileChange(event) {
            const file = event.target.files[0];
            if (file && file.type === 'application/pdf') {
                this.scheduleGeneral.file = file;
            } else {
                alert('Пожалуйста, выберите файл PDF');
                this.$refs.fileInput.value = '';
            }
        },
    }
};
</script>
