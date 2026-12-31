document.addEventListener('DOMContentLoaded', () => {
  const root = document.querySelector('[data-chat-assistant]');
  if (!root) return;

  const toggle = root.querySelector('.dz-chat-toggle');
  const panel = root.querySelector('.dz-chat-panel');
  const close = root.querySelector('.dz-chat-close');
  const form = root.querySelector('.dz-chat-form');
  const input = form.querySelector('input');
  const voice = root.querySelector('.dz-chat-voice');
  const messages = root.querySelector('.dz-chat-messages');
  const status = root.querySelector('.dz-chat-status');
  const csrf = document.querySelector('meta[name="_token"]')?.content;
  const endpoint = root.dataset.chatEndpoint;
  let recognition;

  function setOpen(open) {
    panel.hidden = !open;
    toggle.setAttribute('aria-expanded', String(open));
  }

  toggle.addEventListener('click', () => setOpen(panel.hidden));
  close.addEventListener('click', () => setOpen(false));

  function appendMessage(text, type) {
    const message = document.createElement('div');
    message.className = `dz-chat-message ${type}`;
    message.textContent = text;
    messages.appendChild(message);
    messages.scrollTop = messages.scrollHeight;
  }

  function speak(text) {
    if (!('speechSynthesis' in window)) return;
    speechSynthesis.cancel();
    const utterance = new SpeechSynthesisUtterance(text);
    utterance.rate = 1;
    utterance.pitch = 1;
    speechSynthesis.speak(utterance);
  }

  async function sendMessage(message) {
    appendMessage(message, 'user');
    status.textContent = 'Assistant is thinking...';

    try {
      const response = await fetch(endpoint, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': csrf,
          'Accept': 'application/json',
        },
        body: JSON.stringify({ message }),
      });

      const data = await response.json();
      if (!response.ok) throw new Error(data.message || 'Unable to send message.');
      appendMessage(data.reply, 'assistant');
      speak(data.reply);
    } catch (error) {
      appendMessage('Sorry, I could not reach the assistant. Please try again.', 'assistant');
    } finally {
      status.textContent = '';
    }
  }

  form.addEventListener('submit', (event) => {
    event.preventDefault();
    const message = input.value.trim();
    if (!message) return;
    input.value = '';
    sendMessage(message);
  });

  const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
  if (SpeechRecognition) {
    recognition = new SpeechRecognition();
    recognition.lang = 'en-US';
    recognition.interimResults = false;

    recognition.addEventListener('start', () => {
      voice.classList.add('listening');
      status.textContent = 'Listening...';
    });

    recognition.addEventListener('result', (event) => {
      input.value = event.results[0][0].transcript;
      status.textContent = '';
    });

    recognition.addEventListener('end', () => {
      voice.classList.remove('listening');
      status.textContent = '';
    });

    recognition.addEventListener('error', () => {
      voice.classList.remove('listening');
      status.textContent = 'Voice input is unavailable. You can type your message.';
    });

    voice.addEventListener('click', () => recognition.start());
  } else {
    voice.hidden = true;
  }
});
