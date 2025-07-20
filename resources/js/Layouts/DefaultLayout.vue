<script setup>
import { ref, watchEffect, watch, nextTick } from 'vue';
import Navbar from '../Components/Navbar.vue';
import Sidebar from '../Components/Sidebar.vue';
import PlayerControls from '../Components/PlayerControls.vue';
import { Popover, PopoverButton, PopoverPanel } from '@headlessui/vue'
import axios from 'axios';
const message = ref('')
watch(open, (val) => {
    if (!val) message.value = '';
});

const messages = ref([{
    content: 'Hello! How can I assist you today?',
    direction: 'user',
}]);

const chatContainer = ref(null);

watch(messages, () => {
  nextTick(() => {
    if (chatContainer.value) {
      chatContainer.value.scrollTop = chatContainer.value.scrollHeight;
    }
  });
}, { deep: true });

const isLoading = ref(false);

// const handleSubmit = async() => {
//     messages.value.push({
//         content: message.value,
//         direction: 'agent',
//     });
//     const rawMessage = message.value;
//     message.value = '';
//     // const response = await axios.post(`${import.meta.env.VITE_PUBLIC_GEMINI_API_URL}?key=${import.meta.env.VITE_PUBLIC_GEMINI_API_KEY}`,
//     //   {
//     //     "contents": [
//     //       {
//     //         "parts": [
//     //           {
//     //             "text": rawMessage,
//     //           }
//     //         ]
//     //       }
//     //     ]
//     //   }
//     // );
//     // const reply = response.data.candidates[0]?.content.parts[0]?.text ?? '';
//     messages.value.push({
//         content: reply,
//         direction: 'user',
//     });
// }
const handleSubmit = async () => {
  const rawMessage = message.value;

  // Add user's message
  messages.value.push({
    content: rawMessage,
    direction: 'agent',
  });

  message.value = '';
  isLoading.value = true;

  // Add typing indicator
  const loadingMessage = {
    content: 'loading',
    direction: 'user',
  };

  messages.value.push(loadingMessage);

  try {
    const response = await axios.post(
      `${import.meta.env.VITE_PUBLIC_GEMINI_API_URL}?key=${import.meta.env.VITE_PUBLIC_GEMINI_API_KEY}`,
      {
        contents: [
          {
            parts: [
              {
                text: rawMessage,
              },
            ],
          },
        ],
      }
    );

    const reply = response.data.candidates[0]?.content.parts[0]?.text ?? '';

    // Replace "..." with actual reply
    const index = messages.value.indexOf(loadingMessage);
    if (index !== -1) {
      messages.value.splice(index, 1, {
        content: reply,
        direction: 'user',
      });
    }
  } catch (error) {
    // Optionally replace with error message
    const index = messages.value.indexOf(loadingMessage);
    if (index !== -1) {
      messages.value.splice(index, 1, {
        content: 'Something went wrong.',
        direction: 'user',
      });
    }
  } finally {
    // isLoading.value = false;
  }
};


</script>
<template>
    <div
        class="flex flex-col w-screen h-screen bg-gradient-to-b from-black to-neutral-950 text-white overflow-x-auto py-2 gap-2">

        <header>
            <Navbar />
        </header>

        <main class="relative flex-1 flex gap-2 px-2">
            <Sidebar />
            <div
                class="relative flex-1 bg-gradient-to-b from-[#5a4354] via-neutral-800 to-neutral-900 rounded-md overflow-hidden">
                <slot />
            </div>

            <div class="absolute bottom-10 right-10 z-50">
                <Popover v-slot="{ open }" class="relative">
                    <div v-if="open" class="fixed inset-0 bg-black/60 z-40"></div>

                    <PopoverButton class="focus:outline-none relative z-50 animate-bounce">
                        <img src="https://img.icons8.com/fluent/512/github-copilot.png" class="h-12 w-12"
                            alt="AI Chat" />
                    </PopoverButton>

                    <PopoverPanel class="absolute bottom-18 right-0 z-50">
                        <div class="moving-border p-[2px] rounded-lg">
                            <div
                                class="max-h-[24rem] w-90 rounded-lg bg-sky-950 text-white shadow-xl p-4 relative flex flex-col">
                                <div class="absolute -bottom-1 right-4 w-4 h-4 rotate-45 shadow z-10 bg-sky-950"></div>

                                <span class="font-bold text-xl mb-4">Chat Assistant</span>

                                <div ref="chatContainer" class="flex-1 min-h-0 overflow-y-auto scrollbar-hide pr-1 space-y-2">
                                    <div v-for="(msg, index) in messages" :key="index"
                                        :class="`flex ${msg.direction === 'user' ? 'justify-end' : 'justify-start'}`">
                                        
                                        <div
                                            :class="`py-1 px-2 rounded-lg text-white text-sm break-words ${msg.content !== 'loading' ? 'max-w-[70%] bg-sky-900' : 'max-w-[30%]'}`">
                                            <div v-if="msg.content !== 'loading'">{{ msg.content }}</div>
                                            <div v-else class="flex items-center justify-center">
                                                <span class="loader"></span>
                                            </div>
                                        </div>
                                        
                                    </div>
                                </div>

                                <form class="mt-2 flex flex-row gap-1">
                                    <textarea v-model.trim="message" placeholder="Type a message..."
                                        @keydown.enter.prevent="handleSubmit"
                                        class="w-full p-2 rounded outline-none bg-transparent ring-0 text-sm border border-sky-900 resize-none"
                                        rows="1" />
                                </form>
                            </div>
                        </div>
                    </PopoverPanel>

                </Popover>
            </div>
        </main>

        <div class="flex px-2 text-black">
            <PlayerControls />
        </div>
    </div>
</template>
<style scoped>
@keyframes gradientMove {
    0% {
        background-position: 0% 50%;
    }

    50% {
        background-position: 100% 50%;
    }

    100% {
        background-position: 0% 50%;
    }
}

.moving-border {
    background: linear-gradient(270deg, #38bdf8, #826ef3, #cc4141);
    background-size: 600% 600%;
    animation: gradientMove 5s linear infinite;
}

.scrollbar-hide::-webkit-scrollbar {
  width: 6px;
}

.scrollbar-hide::-webkit-scrollbar-track {
  background: transparent;
}

.scrollbar-hide::-webkit-scrollbar-thumb {
  background-color: rgba(255, 255, 255, 0.2);
  border-radius: 10px;
  border: 2px solid transparent;
  background-clip: content-box;
}

.scrollbar-hide {
  scrollbar-width: thin;
  scrollbar-color: rgba(255, 255, 255, 0.2) transparent;
}

.loader {
  width: 12px;
  height: 12px;
  border-radius: 50%;
  display: block;
  position: relative;
  color: #FFF;
  box-sizing: border-box;
  animation: animloader 2s linear infinite;
}

@keyframes animloader {
  0% {
    box-shadow: 14px 0 0 -2px,  38px 0 0 -2px,  -14px 0 0 -2px,  -38px 0 0 -2px;
  }
  25% {
    box-shadow: 14px 0 0 -2px,  38px 0 0 -2px,  -14px 0 0 -2px,  -38px 0 0 2px;
  }
  50% {
    box-shadow: 14px 0 0 -2px,  38px 0 0 -2px,  -14px 0 0 2px,  -38px 0 0 -2px;
  }
  75% {
    box-shadow: 14px 0 0 2px,  38px 0 0 -2px,  -14px 0 0 -2px,  -38px 0 0 -2px;
  }
  100% {
    box-shadow: 14px 0 0 -2px,  38px 0 0 2px,  -14px 0 0 -2px,  -38px 0 0 -2px;
  }
}

</style>