<div class="dz-chat" data-chat-assistant data-chat-endpoint="{{ route('chat.assistant') }}">
  <button type="button" class="dz-chat-toggle" aria-label="Open DawaZetu assistant" aria-expanded="false">
    <svg viewBox="0 0 24 24" aria-hidden="true">
      <path d="M12 3C6.48 3 2 6.58 2 11c0 2.27 1.19 4.31 3.1 5.75L4 21l4.55-2.28c1.09.28 2.25.28 3.45.28 5.52 0 10-3.58 10-8S17.52 3 12 3Z"/>
    </svg>
    <span class="dz-chat-toggle-label">Assistant</span>
  </button>

  <section class="dz-chat-panel" aria-label="DawaZetu chat assistant" hidden>
    <header class="dz-chat-header">
      <div>
        <strong>DawaZetu Assistant</strong>
        <span><i></i> Ready to help</span>
      </div>
      <button type="button" class="dz-chat-close" aria-label="Close assistant">&times;</button>
    </header>

    <div class="dz-chat-messages" aria-live="polite">
      <div class="dz-chat-message assistant">
        Hello! I can help with stock, purchase orders, suppliers and account access. How can I assist you?
      </div>
    </div>

    <div class="dz-chat-status" role="status"></div>
    <form class="dz-chat-form">
      <input type="text" maxlength="1000" autocomplete="off" aria-label="Chat message" placeholder="Ask about stock, orders or suppliers...">
      <button type="button" class="dz-chat-voice" aria-label="Start voice input">
        <svg viewBox="0 0 24 24" aria-hidden="true">
          <path d="M12 14a3 3 0 0 0 3-3V5a3 3 0 1 0-6 0v6a3 3 0 0 0 3 3Zm5-3a5 5 0 0 1-10 0H5a7 7 0 0 0 6 6.92V21h2v-3.08A7 7 0 0 0 19 11h-2Z"/>
        </svg>
      </button>
      <button type="submit" class="dz-chat-send" aria-label="Send message">Send</button>
    </form>
  </section>
</div>
