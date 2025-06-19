<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>XpertBot Chat</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/vue@3.2.0/dist/vue.global.min.js"></script>
    <style>
        body {
            background-color: #f4f4f9;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .chat-container {
            width: 100%;
            max-width: 400px;
            height: 90vh;
            display: flex;
            flex-direction: column;
            border: 1px solid #ddd;
            border-radius: 8px;
            background-color: #fff;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        .chat-header {
            background-color: #0078d4;
            color: white;
            padding: 15px;
            text-align: center;
            border-top-left-radius: 8px;
            border-top-right-radius: 8px;
            font-size: 1.2rem;
        }
        .chat-messages {
            flex: 1;
            padding: 10px;
            overflow-y: auto;
            background-color: #f9f9f9;
        }
        .message {
            margin: 10px 0;
            padding: 10px;
            border-radius: 10px;
            max-width: 70%;
        }
        .message.sent {
            background-color: #0078d4;
            color: white;
            align-self: flex-end;
        }
        .message.received {
            background-color: #e1e1e1;
            align-self: flex-start;
        }
        .chat-input {
            padding: 10px;
            border-top: 1px solid #ddd;
            background-color: #fff;
        }
        .chat-input input {
            flex: 1;
        }
        .chat-messages .message img {
            max-width: 100%;
            height: auto;
        }
    </style>
</head>
<body>
    <div id="app" class="chat-container d-flex flex-column">
        <div class="chat-header">
            {{$restaurant->name}} Chat
        </div>
        <div class="chat-messages d-flex flex-column">
            <div v-for="(message, index) in messages" :key="index" 
                :class="['message', message.type]" v-html="message.text">
            </div>
            <div v-if="isTyping" class="message typing">System is typing...</div>
        </div>
        <div class="chat-input d-flex">
            <input type="text" class="form-control me-2" v-model="newMessage" 
                   @keyup.enter="sendMessage" placeholder="Type a message...">
            <button class="btn btn-primary" @click="sendMessage">Send</button>
        </div>
    </div>

    <script>
        const app = Vue.createApp({
            data() {
                return {
                    messages: [
                        { text: "{{ $restaurant->welcome_message }}", type: "received" },
                    ],
                    newMessage: '',
                    isTyping: false,
                    restaurant_id: "{{ $restaurant->id }}",
                };
            },
            methods: {
                async sendMessage() {
                    if (this.newMessage.trim()) {
                        const message = this.newMessage;
                        this.messages.push({ text: marked.parse(message), type: "sent" });
                        this.newMessage = '';
                        this.isTyping = true;

                        try {
                            const response = await fetch('/api/chat', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                },
                                body: JSON.stringify({
                                    message: message,
                                    restaurant_id: this.restaurant_id
                                }),
                            });

                            if (response.ok) {
                                const data = await response.json();
                                this.messages.push({ text: marked.parse(data.response), type: "received" });
                            } else {
                                console.error('Error:', response.statusText);
                            }
                        } catch (error) {
                            console.error('Error:', error);
                        } finally {
                            this.isTyping = false;
                        }

                        this.scrollToBottom();
                    }
                },
                scrollToBottom() {
                    this.$nextTick(() => {
                        const messagesContainer = document.querySelector('.chat-messages');
                        messagesContainer.scrollTop = messagesContainer.scrollHeight;
                    });
                }
            }
        });

        app.mount('#app');
    </script>
    <script src="https://cdn.jsdelivr.net/npm/marked/marked.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>