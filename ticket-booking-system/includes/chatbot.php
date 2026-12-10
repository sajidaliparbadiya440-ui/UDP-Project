<?php
/**
 * Simple Rule-Based Chatbot Widget
 * Ticket Booking System - College Project
 * Pure client-side intelligent assistant without AI API dependencies
 */
?>
<!-- Chatbot Stylesheet -->
<link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/chatbot.css">

<!-- Floating Chat Launcher -->
<button class="tb-chat-launcher" id="tbChatLauncher" aria-label="Open TicketBot Chat" title="Chat with TicketBot">
    <span class="tb-launcher-badge"></span>
    <i class="fas fa-comment-dots tb-icon-chat"></i>
    <i class="fas fa-times tb-icon-close"></i>
</button>

<!-- Chat Window -->
<div class="tb-chat-window" id="tbChatWindow" role="dialog" aria-labelledby="tbChatTitle">
    <!-- Header -->
    <div class="tb-chat-header">
        <div class="tb-chat-bot-info">
            <div class="tb-chat-avatar">
                <i class="fas fa-robot"></i>
            </div>
            <div class="tb-chat-bot-title">
                <h4 id="tbChatTitle">TicketBot <i class="fas fa-bolt" style="color: #F5C518; font-size: 0.8rem;"></i></h4>
                <span><i class="fas fa-circle" style="font-size: 0.5rem;"></i> Online Assistant</span>
            </div>
        </div>
        <div class="tb-chat-header-actions">
            <button type="button" class="tb-chat-action-btn" id="tbChatRestart" title="Restart conversation">
                <i class="fas fa-rotate-right"></i>
            </button>
            <button type="button" class="tb-chat-action-btn" id="tbChatClose" title="Close chat">
                <i class="fas fa-minus"></i>
            </button>
        </div>
    </div>

    <!-- Messages Body -->
    <div class="tb-chat-body" id="tbChatBody">
        <div class="tb-chat-time-divider">Today</div>
    </div>

    <!-- Quick Suggestion Chips -->
    <div class="tb-chat-quick-suggestions" id="tbQuickSuggestions">
        <button type="button" class="tb-quick-btn" data-query="movies"><i class="fas fa-film"></i> Movies</button>
        <button type="button" class="tb-quick-btn" data-query="how to book"><i class="fas fa-ticket-alt"></i> How to Book</button>
        <button type="button" class="tb-quick-btn" data-query="cancellation"><i class="fas fa-ban"></i> Cancel Ticket</button>
        <button type="button" class="tb-quick-btn" data-query="payment"><i class="fas fa-credit-card"></i> Payments</button>
        <button type="button" class="tb-quick-btn" data-query="venues"><i class="fas fa-map-marker-alt"></i> Venues</button>
        <button type="button" class="tb-quick-btn" data-query="contact"><i class="fas fa-headset"></i> Support</button>
    </div>

    <!-- Input Footer -->
    <div class="tb-chat-footer">
        <input type="text" class="tb-chat-input" id="tbChatInput" placeholder="Ask TicketBot something..." autocomplete="off">
        <button type="button" class="tb-chat-send-btn" id="tbChatSend" aria-label="Send Message">
            <i class="fas fa-paper-plane"></i>
        </button>
    </div>
</div>

<!-- Chatbot JavaScript -->
<script>
    window.SITE_URL = "<?php echo SITE_URL; ?>";
</script>
<script src="<?php echo SITE_URL; ?>/assets/js/chatbot.js"></script>

