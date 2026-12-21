<template>
    <div class="container">
        <div class="row">
            <div class="col-md-8 offset-md-2">
                <div class="card">
                    <div class="card-header"> Чат </div>
                    <div class="card-body" style="height: 400px; overflow-y: scroll;">
                        <div ref="messagesContainer" class="p-4" style="max-height: 70vh;">
                            <!-- Контейнер сообщений -->
                            <div v-for="message in messages" :key="message.id" class="mb-3">

                                <!-- Полученные сообщения (слева) -->
                                <div v-if="message.sender_id !== currentUser.id" class="d-flex justify-content-start">
                                    <div class="bg-light rounded-end rounded-bottom-start p-3 text-dark">
                                        {{ message.text }}
                                    </div>
                                </div>

                                <!-- Отправленные сообщения (справа) -->
                                <div v-else class="d-flex justify-content-end">
                                    <div class="bg-primary rounded-start rounded-bottom-end p-3 text-white">
                                        {{ message.text }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer">
                        <input class="form-control"
                               type="text"
                               v-model="newMessage"
                               @keydown="sendTypingEvent"
                               @keyup.enter="sendMessage"
                               placeholder="...">
                        <button class="btn btn-primary mt-2" @click="sendMessage">Отправить</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import axios from "axios";
import { nextTick, onMounted, ref, watch } from "vue";

const props = defineProps({
    friend: {
        type: Object,
        required: true,
    },
    currentUser: {
        type: Object,
        required: true,
    },
});

const messages = ref([]);
const newMessage = ref("");
const messagesContainer = ref(null);
const isFriendTyping = ref(false);
const isFriendTypingTimer = ref(null);

watch(
    messages,
    () => {
        nextTick(() => {
            messagesContainer.value.scrollTo({
                top: messagesContainer.value.scrollHeight,
                behavior: "smooth",
            });
        });
    },
    { deep: true }
);

const sendMessage = () => {
    if (newMessage.value.trim() !== "") {
        axios
            .post(`/messages/${props.friend.id}`, {
                message: newMessage.value,
            })
            .then((response) => {
                //messages.value.push(response.data);
                newMessage.value = "";
            });
    }
};

const sendTypingEvent = () => {
    const channelName = `chat.${Math.min(props.currentUser.id, props.friend.id)}.${Math.max(props.currentUser.id, props.friend.id)}`;

    Echo.private(channelName).whisper("typing", {
        userID: props.currentUser.id,
    });
};

onMounted(() => {
    axios.get(`/message/${props.friend.id}`).then((response) => {
        console.log(response.data);
        messages.value = response.data;
    });

    const channelName = `chat.${Math.min(props.currentUser.id, props.friend.id)}.${Math.max(props.currentUser.id, props.friend.id)}`;

    window.Echo.private(channelName)
        .listen('NewChatMessage', (response) => {
            messages.value.push(response.message);
            console.log("Получено сообщение:", response);
        })
        .listenForWhisper("typing", (response) => {
            isFriendTyping.value = response.userID === props.friend.id;

            if (isFriendTypingTimer.value) {
                clearTimeout(isFriendTypingTimer.value);
            }

            isFriendTypingTimer.value = setTimeout(() => {
                isFriendTyping.value = false;
            }, 1000);
        });
});
</script>

<style scoped>
.text-muted {
    color: #6c757d;
    font-size: 0.8em;
}
</style>
