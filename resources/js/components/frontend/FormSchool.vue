<template>
    <div v-if="messages.length" class="alert alert-success">
        {{ messages }}
    </div>

    <div v-for="(error, field) in errors" :key="field" v-show="error" class="alert alert-danger">
        {{ error }}
    </div>

    <div class="school-form mb-4">
        <div class="col-md-6 school-item-mobile">
            <div class="border border-3 rounded-3 p-3 h-100" style="border-color: #504DE0 !important;">
                <h5 class="mb-3">Данные студента</h5>
                <div class="mb-3 text-start">
                    <label for="full_name" class="form-label">ФИО</label>
                    <input type="text" class="form-control" id="full_name" v-model="student.full_name" name="full_name">
                </div>
                <div class="mb-3 text-start">
                    <label for="certificate" class="form-label">Номер сертификата дополнительного образования</label>
                    <input type="text" class="form-control" id="certificate" v-model="student.certificate" name="certificate" required>
                </div>
                <div class="mb-3 text-start">
                    <label for="school" class="form-label">Школа</label>
                    <input type="text" class="form-control" id="school" v-model="student.school" name="school" required>
                </div>
                <div class="mb-3 text-start">
                    <label for="class_number" class="form-label">Класс</label>
                    <select class="form-select" id="class_number" v-model="student.class_number" name="class">
                        <option v-for="n in 11" :value="n" :key="n">{{ n }}</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Данные родителя -->
        <div class="col-md-6">
            <div class="border border-3 rounded-3 p-3 h-100" style="border-color: #504DE0 !important;">
                <h5 class="mb-3">Данные родителя</h5>
                <div class="mb-3 text-start">
                    <label for="full_name_parent" class="form-label">ФИО родителя</label>
                    <input type="text" class="form-control" id="full_name_parent" v-model="parent.full_name_parent" name="full_name_parent" required>
                </div>
                <div class="mb-3 text-start">
                    <label for="phone" class="form-label">Телефон</label>
                    <input type="tel" class="form-control" id="phone" v-model="parent.phone" name="phone" required>
                </div>
                <div class="mb-3 text-start">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" v-model="parent.email" name="email" required>
                </div>
            </div>
        </div>
    </div>

    <!-- Блок направлений (выровнен по левому краю) -->
    <div class="border border-3 rounded-3 p-4 mb-4 text-start" style="border-color: #5A57FF !important;">
        <h5 class="mb-4">Выберите направления</h5>
        <div class="row">
            <div v-for="section in sections" :key="section.id" class="col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-header bg-light">
                        <h6 class="mb-0">{{ section.name }}</h6>
                    </div>
                    <div class="card-body">
                        <div v-for="discipline in section.disciplines" :key="discipline.id" class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" :id="`discipline-${discipline.id}`"
                                   :value="discipline.id" v-model="direction">
                            <label class="form-check-label" :for="`discipline-${discipline.id}`">
                                {{ discipline.name }}
                            </label>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Футер формы -->
    <div class="text-start">
        <div class="form-check mb-3">
            <input class="form-check-input" type="checkbox" v-model="checkPS" id="checkPS">
            <label class="form-check-label" for="checkPS">
                Принимаю согласие на обработку персональных данных
            </label>
        </div>
        <button @click="submitForm" class="btn btn-primary px-4 py-2" type="submit" style="background-color: #5A57FF !important;">
            Отправить
        </button>
    </div>
</template>

<script>
export default {
    name: "FormSchool",
    props: {
        sections: {
            type: Array,
            default: () => []
        },
    },
    data() {
        return {
            student: {
                full_name: "",
                certificate: "",
                class_number: 1,
                school: "",
            },
            parent: {
                full_name_parent: "",
                phone: "",
                email: ""
            },
            errors: {},
            direction: [],
            messages: "",
            checkPS: false,
            startTime: performance.now()
        }
    },
    methods: {
        clearForm() {
            this.student = {
                full_name: "",
                certificate: "",
                class_number: 1,
                school: "",
            };
            this.parent = {
                full_name_parent: "",
                phone: "",
                email: ""
            };
            this.direction = [];
            this.errors = {};
        },

        validateForm() {
            this.errors = {};
            let isValid = true;

            if (!this.student.full_name.trim()) {
                this.errors.full_name = "Поле ФИО обязательно для заполнения";
                isValid = false;
            }

            if (!this.student.certificate.trim()) {
                this.errors.certificate = "Номер сертификата обязателен";
                isValid = false;
            }

            if (!this.student.school.trim()) {
                this.errors.school = "Название школы обязательно";
                isValid = false;
            }

            if (!this.parent.full_name_parent.trim()) {
                this.errors.full_name_parent = "ФИО родителя обязательно";
                isValid = false;
            }

            if (!this.parent.phone.trim()) {
                this.errors.phone = "Телефон обязателен";
                isValid = false;
            }

            if (!this.parent.email.trim()) {
                this.errors.email = "Email обязателен";
                isValid = false;
            } else if (!this.validEmail(this.parent.email)) {
                this.errors.email = "Введите корректный email";
                isValid = false;
            }

            if (this.direction.length === 0) {
                this.errors.direction = "Выберите хотя бы одно направление";
                isValid = false;
            } else if (this.direction.length > 2) {
                this.errors.direction = "Можно выбрать не более 2 направлений";
                isValid = false;
            }

            if (!this.checkPS) {
                this.errors.checkPS = "Необходимо принять согласие на обработку данных";
                isValid = false;
            }

            return isValid;
        },

        validEmail(email) {
            const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return re.test(email);
        },

        async submitForm() {
            if (!this.validateForm()) return;

            try {
                const response = await axios.post('/dnk_application/create', {
                    full_name: this.student.full_name,
                    certificate: this.student.certificate,
                    class_number: this.student.class_number,
                    school: this.student.school,
                    full_name_parent: this.parent.full_name_parent,
                    phone: this.parent.phone,
                    email: this.parent.email,
                    direction: this.direction
                });

                this.messages = "Успешно!";
                this.clearForm();

                setTimeout(() => {
                    this.messages = "";
                }, 5000);

            } catch (error) {
                if (error.response && error.response.status === 422) {
                    // Laravel отдаёт errors как {поле: [сообщение, ...]}, а шаблон выводит
                    // значение как строку — берём первое сообщение по каждому полю
                    this.errors = Object.fromEntries(
                        Object.entries(error.response.data.errors).map(
                            ([field, messages]) => [field, messages[0]]
                        )
                    );
                } else {
                    console.error("Ошибка при отправке формы:", error);
                    this.messages = "Произошла ошибка при отправке формы";
                }
            }

            const endTime = performance.now();
            console.log(`Время выполнения: ${endTime - this.startTime} мс`);
        }
    }
}
</script>
