/**
 * TicketBook Virtual Assistant (Chatbot)
 * Pure Rule-Based Engine — Fast, Intelligent, No AI / No External API required
 */

(function() {
    'use strict';

    // Retrieve site URL from global or construct from location
    const SITE_URL = (typeof window.SITE_URL !== 'undefined') ? window.SITE_URL : window.location.origin + '/ticket-booking-system';

    // Knowledge Base Data: Featured & Popular Movies for instant lookup
    const MOVIE_KNOWLEDGE = [
        {
            keywords: ['dune', 'dune 3', 'atreides', 'paul'],
            title: 'Dune: Part Three',
            genre: 'Sci-Fi, Adventure, Drama',
            rating: '8.9/10',
            price: '₹350.00',
            venue: 'Grand Auditorium',
            desc: 'The epic conclusion of the Dune saga as Paul Atreides faces his ultimate destiny.'
        },
        {
            keywords: ['pushpa', 'pushpa 2', 'pushpa 3', 'allu arjun'],
            title: 'Pushpa 3: The Rampage',
            genre: 'Action, Drama, Thriller',
            rating: '8.2/10',
            price: '₹280.00',
            venue: 'Grand Auditorium',
            desc: 'Pushpa Raj returns with more power, drama, and explosive action.'
        },
        {
            keywords: ['oppenheimer', 'nolan', 'cillian murphy', 'atomic'],
            title: "Oppenheimer: Director's Cut",
            genre: 'Drama, Biography, History',
            rating: '8.6/10',
            price: '₹400.00',
            venue: 'Grand Auditorium',
            desc: 'Academy Award-winning masterpiece with 30 minutes of unseen footage.'
        },
        {
            keywords: ['spider-man', 'spiderman', 'spiderverse', 'miles morales'],
            title: 'Spider-Man: Beyond the Spider-Verse',
            genre: 'Action, Animation, Sci-Fi',
            rating: '9.0/10',
            price: '₹300.00',
            venue: 'Grand Auditorium',
            desc: 'Miles Morales embarks on an epic journey across the Multiverse.'
        },
        {
            keywords: ['interstellar', 'cooper', 'space', 'black hole', 'tars'],
            title: 'Interstellar: IMAX Re-Release',
            genre: 'Sci-Fi, Drama, Adventure',
            rating: '8.7/10',
            price: '₹400.00',
            venue: 'Grand Auditorium',
            desc: "Christopher Nolan's space epic returning to the big screen in IMAX glory."
        },
        {
            keywords: ['batman', 'dark knight', 'gotham', 'pattinson'],
            title: 'The Batman: Chapter 2',
            genre: 'Action, Crime, Drama',
            rating: '8.4/10',
            price: '₹350.00',
            venue: 'Grand Auditorium',
            desc: "Robert Pattinson's brooding Dark Knight returns to battle a new threat in Gotham."
        },
        {
            keywords: ['kgf', 'rocky bhai', 'yash', 'kolar'],
            title: 'KGF Chapter 3',
            genre: 'Action, Drama, Thriller',
            rating: '8.5/10',
            price: '₹300.00',
            venue: 'Grand Auditorium',
            desc: 'Rocky Bhai is back! The king of KGF faces new global enemies.'
        },
        {
            keywords: ['avatar', 'pandora', 'james cameron', 'na\'vi'],
            title: 'Avatar 3: The Seed Bearer',
            genre: 'Sci-Fi, Adventure, Fantasy',
            rating: '8.8/10',
            price: '₹450.00',
            venue: 'Grand Auditorium',
            desc: 'Explore new biomes and meet new clans in James Cameron\'s visual spectacle.'
        },
        {
            keywords: ['jawan', 'shah rukh', 'srk', 'atlee'],
            title: 'Jawan 2',
            genre: 'Action, Thriller, Drama',
            rating: '8.0/10',
            price: '₹300.00',
            venue: 'Grand Auditorium',
            desc: 'Shah Rukh Khan returns in this high-octane vigilante action thriller.'
        },
        {
            keywords: ['stree', 'stree 2', 'stree 3', 'rajkummar', 'shraddha'],
            title: 'Stree 3',
            genre: 'Horror, Comedy',
            rating: '7.8/10',
            price: '₹200.00',
            venue: 'Mini Auditorium',
            desc: 'The residents of Chanderi face a hilarious and terrifying new supernatural threat.'
        },
        {
            keywords: ['kantara', 'rishab shetty', 'panjurli'],
            title: 'Kantara 2: The Return',
            genre: 'Action, Drama, Mythology',
            rating: '8.4/10',
            price: '₹280.00',
            venue: 'Grand Auditorium',
            desc: 'Deeper mythology, breathtaking visuals, and the spirit of Panjurli rises again.'
        },
        {
            keywords: ['3 idiots', 'rancho', 'aamir khan', 'idiots'],
            title: '3 Idiots 2: The Reunion',
            genre: 'Comedy, Drama',
            rating: '8.8/10',
            price: '₹280.00',
            venue: 'Grand Auditorium',
            desc: 'Rancho, Farhan, and Raju reunite to tackle life\'s new adventures with heart and humor.'
        },
        {
            keywords: ['harry potter', 'cursed child', 'hogwarts', 'wizard'],
            title: 'Harry Potter: The Cursed Child Part 1',
            genre: 'Fantasy, Adventure, Drama',
            rating: '9.0/10',
            price: '₹400.00',
            venue: 'Grand Auditorium',
            desc: 'The magical wizarding world returns to the big screen with Albus Potter\'s story.'
        },
        {
            keywords: ['avengers', 'secret wars', 'marvel', 'mcu'],
            title: 'Avengers: Secret Wars',
            genre: 'Action, Sci-Fi, Adventure',
            rating: '9.2/10',
            price: '₹250.00',
            venue: 'Grand Auditorium',
            desc: 'The ultimate Marvel movie experience on the big screen.'
        }
    ];

    // FAQ Intent rules
    const INTENTS = [
        {
            id: 'greeting',
            patterns: ['hi', 'hello', 'hey', 'namaste', 'hola', 'good morning', 'good evening', 'good afternoon', 'start', 'help'],
            handler: () => {
                return {
                    text: "👋 Hello there! I'm **TicketBot**, your campus ticket booking assistant.<br><br>How can I help you today? You can ask me about **movies, event schedules, ticket booking, cancellations, or campus venues**!",
                    actions: [
                        { label: '🎬 Browse 50+ Movies', query: 'movies' },
                        { label: '🎟️ How to Book', query: 'how to book' },
                        { label: '❌ Cancel a Ticket', query: 'cancellation' },
                        { label: '💳 Payment Modes', query: 'payment' }
                    ]
                };
            }
        },
        {
            id: 'movies',
            patterns: ['movie', 'movies', 'cinema', 'film', 'films', 'now showing', 'showing', 'screen', 'blockbuster', 'hollywood', 'bollywood'],
            handler: () => {
                return {
                    text: `🎬 We currently have **50+ blockbuster movies** showing on campus with IMAX, Dolby Atmos, and 4K screenings!<br><br>Popular titles include:
                    <ul>
                        <li><strong>Dune: Part Three</strong> (IMDb 8.9)</li>
                        <li><strong>Oppenheimer: Director's Cut</strong> (IMDb 8.6)</li>
                        <li><strong>Pushpa 3: The Rampage</strong> (IMDb 8.2)</li>
                        <li><strong>Spider-Man: Beyond the Spider-Verse</strong> (IMDb 9.0)</li>
                        <li><strong>KGF Chapter 3</strong> (IMDb 8.5)</li>
                        <li><strong>Avatar 3: The Seed Bearer</strong> (IMDb 8.8)</li>
                    </ul>
                    Would you like to explore the full catalog?`,
                    actions: [
                        { label: '🍿 View All Movies', url: `${SITE_URL}/user/movies.php` },
                        { label: '🔍 Search Specific Movie', query: 'search movie' },
                        { label: '📍 Check Venues', query: 'venues' }
                    ]
                };
            }
        },
        {
            id: 'how_to_book',
            patterns: ['how to book', 'book ticket', 'booking process', 'buy ticket', 'reserve', 'reservation', 'how do i book', 'get ticket'],
            handler: () => {
                return {
                    text: `🎟️ **Booking tickets is simple & fast:**<br>
                    <ol style="margin-left: 18px; padding-left: 0;">
                        <li><strong>Select an Event / Movie:</strong> Head over to <a href="${SITE_URL}/user/movies.php">Movies</a> or <a href="${SITE_URL}/user/events.php">Events</a>.</li>
                        <li><strong>Click "Book Tickets":</strong> Choose your preferred show date and time.</li>
                        <li><strong>Select Ticket Count:</strong> Choose between 1 to 10 tickets per transaction.</li>
                        <li><strong>Pick Simulated Payment Mode:</strong> Choose Card, UPI, or Net Banking.</li>
                        <li><strong>Instant Confirmation:</strong> Get your official printable ticket with a unique reference code!</li>
                    </ol>
                    <em>Note: You must be logged in to confirm a booking.</em>`,
                    actions: [
                        { label: '🎬 Browse Movies', url: `${SITE_URL}/user/movies.php` },
                        { label: '🎪 Browse Events', url: `${SITE_URL}/user/events.php` },
                        { label: '🔑 Login to Account', url: `${SITE_URL}/auth/login.php` }
                    ]
                };
            }
        },
        {
            id: 'cancellation',
            patterns: ['cancel', 'cancellation', 'refund', 'return ticket', 'can i cancel', 'money back', 'change ticket'],
            handler: () => {
                return {
                    text: `❌ **Ticket Cancellation & Refund Policy:**<br><br>
                    • **1-Click Free Cancellation:** You can cancel any confirmed booking for upcoming events anytime prior to the show date!<br>
                    • **How to Cancel:** Go to <a href="${SITE_URL}/user/my_bookings.php">My Bookings</a>, find your ticket, and click the red <strong>Cancel</strong> button.<br>
                    • **Instant Seat Restoration:** Your seats are automatically restored for fellow students, and the payment status is updated to refunded/failed.<br>
                    • <em>Past event tickets cannot be cancelled.</em>`,
                    actions: [
                        { label: '📋 Go to My Bookings', url: `${SITE_URL}/user/my_bookings.php` },
                        { label: '🎟️ Book a New Ticket', url: `${SITE_URL}/user/movies.php` }
                    ]
                };
            }
        },
        {
            id: 'payment',
            patterns: ['payment', 'pay', 'upi', 'card', 'netbanking', 'fees', 'charges', 'gpay', 'phonepe', 'cost', 'fee', 'free', 'discount'],
            handler: () => {
                return {
                    text: `💳 **Accepted Payment Methods:**<br><br>
                    • **Credit / Debit Cards:** Visa, MasterCard, RuPay.<br>
                    • **UPI:** Google Pay, PhonePe, Paytm, BHIM.<br>
                    • **Net Banking:** All major national & private banks.<br><br>
                    🎉 **Special Offer:** Convenience Fee is currently **100% FREE** under the Student Promo discount!`,
                    actions: [
                        { label: '🎬 Start Booking', url: `${SITE_URL}/user/movies.php` },
                        { label: '🎟️ How to Book', query: 'how to book' }
                    ]
                };
            }
        },
        {
            id: 'venues',
            patterns: ['venue', 'venues', 'location', 'where', 'auditorium', 'campus', 'hall', 'address', 'directions', 'ground'],
            handler: () => {
                return {
                    text: `📍 **Campus Venues & Facilities:**<br><br>
                    • 🏛️ **Grand Auditorium** (Capacity: 500) — Main Campus, Block A (Movies, TechFest, Classical Arts)<br>
                    • 🎪 **Open Air Theater** (Capacity: 1000) — Near Library Ground (Live Concerts, EDM, Cultural Fests)<br>
                    • 🎓 **Seminar Hall** (Capacity: 200) — Academic Block B, 2nd Floor (TEDx Talks, Science Exhibits)<br>
                    • ⚽ **Sports Complex** (Capacity: 2000) — University Sports Ground (Cricket, Football, Basketball)<br>
                    • 🎭 **Mini Auditorium** (Capacity: 150) — Student Center Ground Floor (Comedy Nights, Intimate Theater)`,
                    actions: [
                        { label: '🎬 View Venue Movies', url: `${SITE_URL}/user/movies.php` },
                        { label: '📞 Contact Support', url: `${SITE_URL}/user/contact.php` }
                    ]
                };
            }
        },
        {
            id: 'events',
            patterns: ['concert', 'concerts', 'sports', 'fest', 'techfest', 'cultural', 'dance', 'cricket', 'football', 'tedx', 'arijit', 'event', 'events'],
            handler: () => {
                return {
                    text: `🎪 **Upcoming Non-Movie College Events:**<br><br>
                    • 🎤 **Arijit Singh Live in Concert** — Open Air Theater<br>
                    • 🎶 **Shreya Ghoshal Live** — Open Air Theater<br>
                    • 🎧 **EDM Night: Ultra Campus** — Open Air Theater<br>
                    • 🏏 **Inter-College Cricket & Football Finals** — Sports Complex<br>
                    • 🎭 **Shakespeare: Hamlet & Stand-Up Comedy** — Mini Auditorium<br>
                    • 💡 **TEDx Campus 2026 & TechFest** — Seminar Hall / Auditorium`,
                    actions: [
                        { label: '🎪 Browse All Events', url: `${SITE_URL}/user/events.php` },
                        { label: '🎬 Browse Movies', url: `${SITE_URL}/user/movies.php` }
                    ]
                };
            }
        },
        {
            id: 'account',
            patterns: ['login', 'register', 'sign up', 'signup', 'account', 'profile', 'password', 'my bookings', 'dashboard', 'history'],
            handler: () => {
                return {
                    text: `👤 **Account & Profile Management:**<br><br>
                    • **Login / Register:** Access your account to reserve seats & view tickets.<br>
                    • **My Bookings:** View digital receipt passes, download/print tickets, or cancel anytime.<br>
                    • **Profile:** Update your name, email, phone number, or change password.`,
                    actions: [
                        { label: '📊 Dashboard', url: `${SITE_URL}/user/dashboard.php` },
                        { label: '🎟️ My Bookings', url: `${SITE_URL}/user/my_bookings.php` },
                        { label: '⚙️ Profile Settings', url: `${SITE_URL}/user/profile.php` }
                    ]
                };
            }
        },
        {
            id: 'contact',
            patterns: ['contact', 'support', 'helpdesk', 'phone', 'email', 'number', 'address', 'reach', 'complaint', 'admin'],
            handler: () => {
                return {
                    text: `📞 **Contact & Support Details:**<br><br>
                    • **Office:** TicketBook Support, Block A, Main Campus Ground<br>
                    • **Phone:** +91 98765 43210 (Mon - Sat, 9:00 AM - 6:00 PM)<br>
                    • **Email:** support@ticketbook.com<br>
                    • **Message Form:** You can also submit an inquiry online!`,
                    actions: [
                        { label: '✉️ Send Message Now', url: `${SITE_URL}/user/contact.php` },
                        { label: '🏠 Return Home', url: `${SITE_URL}` }
                    ]
                };
            }
        }
    ];

    // Main Engine Function
    function processUserMessage(rawText) {
        const query = rawText.trim().toLowerCase();
        if (!query) return null;

        // 1. Check for specific movie search matches
        for (const movie of MOVIE_KNOWLEDGE) {
            for (const keyword of movie.keywords) {
                if (query.includes(keyword)) {
                    return {
                        text: `🎬 **Found Movie:** <strong>${movie.title}</strong><br><br>
                        • <strong>Genre:</strong> ${movie.genre}<br>
                        • <strong>Rating:</strong> ⭐ ${movie.rating}<br>
                        • <strong>Ticket Price:</strong> ${movie.price}<br>
                        • <strong>Venue:</strong> ${movie.venue}<br>
                        • <em>${movie.desc}</em>`,
                        actions: [
                            { label: `🎟️ Book ${movie.title.split(':')[0]}`, url: `${SITE_URL}/user/movies.php?search=${encodeURIComponent(movie.title.split(':')[0])}` },
                            { label: '🍿 Browse All Movies', url: `${SITE_URL}/user/movies.php` }
                        ]
                    };
                }
            }
        }

        // 2. Check FAQ intents
        for (const intent of INTENTS) {
            for (const pattern of intent.patterns) {
                // Whole word or substring matching
                const regex = new RegExp(`\\b${pattern}\\b`, 'i');
                if (regex.test(query) || query.includes(pattern)) {
                    return intent.handler();
                }
            }
        }

        // 3. Fallback Smart Response
        return {
            text: `🤔 I didn't quite catch that, but here are some popular topics I can help you with:`,
            actions: [
                { label: '🎬 Browse 50+ Movies', query: 'movies' },
                { label: '🎟️ How to Book', query: 'how to book' },
                { label: '❌ Cancel a Ticket', query: 'cancellation' },
                { label: '💳 Payment Methods', query: 'payment' },
                { label: '📍 Campus Venues', query: 'venues' },
                { label: '📞 Contact Support', url: `${SITE_URL}/user/contact.php` }
            ]
        };
    }

    // UI Initializer
    document.addEventListener('DOMContentLoaded', function() {
        const launcher = document.getElementById('tbChatLauncher');
        const chatWindow = document.getElementById('tbChatWindow');
        const closeBtn = document.getElementById('tbChatClose');
        const restartBtn = document.getElementById('tbChatRestart');
        const chatBody = document.getElementById('tbChatBody');
        const chatInput = document.getElementById('tbChatInput');
        const sendBtn = document.getElementById('tbChatSend');
        const quickSuggestions = document.getElementById('tbQuickSuggestions');

        if (!launcher || !chatWindow) return;

        // Toggle window
        launcher.addEventListener('click', () => {
            const isOpen = chatWindow.classList.contains('open');
            if (isOpen) {
                closeChat();
            } else {
                openChat();
            }
        });

        if (closeBtn) closeBtn.addEventListener('click', closeChat);

        function openChat() {
            chatWindow.classList.add('open');
            launcher.classList.add('active');
            if (chatInput) chatInput.focus();
            scrollToBottom();
        }

        function closeChat() {
            chatWindow.classList.remove('open');
            launcher.classList.remove('active');
        }

        // Restart conversation
        if (restartBtn) {
            restartBtn.addEventListener('click', () => {
                chatBody.innerHTML = '';
                showInitialMessage();
            });
        }

        // Initial welcome message
        function showInitialMessage() {
            addBotMessage(
                "👋 Hi! I'm **TicketBot**, your campus ticket booking guide.<br><br>Ask me about **movies, event schedules, booking tickets, cancellations, payment modes, or campus venues**!",
                [
                    { label: '🎬 Browse Movies', query: 'movies' },
                    { label: '🎟️ How to Book', query: 'how to book' },
                    { label: '❌ Cancel a Booking', query: 'cancellation' },
                    { label: '💳 Payment Info', query: 'payment' }
                ]
            );
        }

        // Handle sending
        function handleUserSubmit() {
            const text = chatInput.value.trim();
            if (!text) return;

            addUserMessage(text);
            chatInput.value = '';

            // Show typing indicator
            const typingEl = showTypingIndicator();

            setTimeout(() => {
                if (typingEl) typingEl.remove();
                const response = processUserMessage(text);
                if (response) {
                    addBotMessage(response.text, response.actions);
                }
            }, 450);
        }

        if (sendBtn) sendBtn.addEventListener('click', handleUserSubmit);
        if (chatInput) {
            chatInput.addEventListener('keydown', (e) => {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    handleUserSubmit();
                }
            });
        }

        // Quick suggestions clicks
        if (quickSuggestions) {
            quickSuggestions.querySelectorAll('.tb-quick-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    const query = this.getAttribute('data-query');
                    if (query) {
                        chatInput.value = query;
                        handleUserSubmit();
                    }
                });
            });
        }

        // Message rendering helpers
        function addUserMessage(text) {
            const time = getCurrentTimeString();
            const row = document.createElement('div');
            row.className = 'tb-msg-row user';
            row.innerHTML = `
                <div class="tb-msg-bubble">
                    ${escapeHtml(text)}
                    <span class="tb-msg-time">${time}</span>
                </div>
            `;
            chatBody.appendChild(row);
            scrollToBottom();
        }

        function addBotMessage(htmlContent, actions = []) {
            const time = getCurrentTimeString();
            const row = document.createElement('div');
            row.className = 'tb-msg-row bot';

            let actionsHtml = '';
            if (actions && actions.length > 0) {
                actionsHtml = '<div class="tb-chat-actions">';
                actions.forEach(act => {
                    if (act.url) {
                        actionsHtml += `<a href="${act.url}" class="tb-action-chip"><i class="fas fa-external-link-alt"></i> ${act.label}</a>`;
                    } else if (act.query) {
                        actionsHtml += `<button type="button" class="tb-action-chip" data-query="${escapeHtml(act.query)}">${act.label}</button>`;
                    }
                });
                actionsHtml += '</div>';
            }

            row.innerHTML = `
                <div class="tb-msg-avatar"><i class="fas fa-robot"></i></div>
                <div class="tb-msg-bubble">
                    ${formatBotText(htmlContent)}
                    ${actionsHtml}
                    <span class="tb-msg-time">${time}</span>
                </div>
            `;

            // Bind click handlers for action chips
            row.querySelectorAll('button.tb-action-chip').forEach(btn => {
                btn.addEventListener('click', function() {
                    const q = this.getAttribute('data-query');
                    if (q) {
                        chatInput.value = q;
                        handleUserSubmit();
                    }
                });
            });

            chatBody.appendChild(row);
            scrollToBottom();
        }

        function showTypingIndicator() {
            const row = document.createElement('div');
            row.className = 'tb-msg-row bot tb-typing-row';
            row.innerHTML = `
                <div class="tb-msg-avatar"><i class="fas fa-robot"></i></div>
                <div class="tb-typing-indicator">
                    <span></span><span></span><span></span>
                </div>
            `;
            chatBody.appendChild(row);
            scrollToBottom();
            return row;
        }

        function scrollToBottom() {
            setTimeout(() => {
                chatBody.scrollTop = chatBody.scrollHeight;
            }, 50);
        }

        function getCurrentTimeString() {
            const d = new Date();
            let hours = d.getHours();
            let minutes = d.getMinutes();
            const ampm = hours >= 12 ? 'PM' : 'AM';
            hours = hours % 12;
            hours = hours ? hours : 12;
            minutes = minutes < 10 ? '0' + minutes : minutes;
            return hours + ':' + minutes + ' ' + ampm;
        }

        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        function formatBotText(str) {
            // Replace markdown bold **text** with <strong>text</strong>
            return str.replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>');
        }

        // Show initial message on first load
        showInitialMessage();
    });

})();

