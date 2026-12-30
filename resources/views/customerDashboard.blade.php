<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Dashboard</title>
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        /* Native modal dialog scroll containment */
        dialog.ra-dialog:modal {
            overscroll-behavior: contain;
        }
        dialog.ra-dialog::backdrop {
            overflow: hidden;
            overscroll-behavior: contain;
            background-color: rgb(15 23 42 / 0);
            backdrop-filter: blur(0px);
            transition-property: background-color, backdrop-filter, display, overlay;
            transition-duration: 0.25s;
            transition-timing-function: ease-out;
            transition-behavior: allow-discrete;
        }

        /* Base (closed/exit) state */
        dialog.ra-dialog {
            margin: auto;
            padding: 0;
            border: 0;
            width: min(calc(100vw - 2rem), 27rem);
            max-width: 100%;
            border-radius: 1.25rem;
            background-color: #ffffff;
            box-shadow: 0 25px 50px -12px rgb(15 23 42 / 0.28), 0 0 0 1px rgb(15 23 42 / 0.06);
            overflow: hidden;
            opacity: 0;
            transition-property: opacity, transform, display, overlay;
            transition-duration: 0.25s;
            transition-timing-function: cubic-bezier(0.16, 1, 0.3, 1);
            transition-behavior: allow-discrete;

            @media (prefers-reduced-motion: no-preference) {
                transform: scale(0.94) translateY(8px);
            }
        }

        /* Open state with @starting-style entry animation and [data-closing] exit fallback */
        dialog.ra-dialog[open]:where(:not([data-closing])) {
            opacity: 1;

            @starting-style {
                opacity: 0;
            }

            @media (prefers-reduced-motion: no-preference) {
                transform: scale(1) translateY(0);

                @starting-style {
                    transform: scale(0.94) translateY(8px);
                }
            }

            &::backdrop {
                background-color: rgb(15 23 42 / 0.55);
                backdrop-filter: blur(4px);

                @starting-style {
                    background-color: rgb(15 23 42 / 0);
                    backdrop-filter: blur(0px);
                }
            }
        }

        @media (prefers-reduced-motion: reduce) {
            dialog.ra-dialog,
            dialog.ra-dialog::backdrop {
                transition-duration: 0.1s;
            }
        }

        @keyframes raProgressShrink {
            from { transform: scaleX(1); }
            to { transform: scaleX(0); }
        }
        .ra-progress-bar {
            transform-origin: left center;
            animation: raProgressShrink var(--ra-duration, 3000ms) linear forwards;
        }
        @media (prefers-reduced-motion: reduce) {
            .ra-progress-bar {
                animation: none;
            }
        }
    </style>
</head>
<body class="bg-gray-50 font-sans">

    <!-- Navbar -->
    <nav class="bg-white shadow-sm px-6 py-4 flex justify-between items-center sticky top-0 z-10">
        <div class="flex items-center gap-2">
            <i class="fa-solid fa-shuttlecock text-blue-600 text-xl"></i>
            <span class="font-bold text-lg text-gray-800">Racket Arena</span>
            <span class="bg-blue-100 text-blue-700 text-xs px-2 py-1 rounded-full uppercase font-bold tracking-wider ml-2">Customer</span>
        </div>
        <div class="flex items-center gap-4">
            <button onclick="openProfile()" class="text-gray-500 hover:text-blue-600 font-medium text-sm transition flex items-center gap-1">
                <i class="fa-solid fa-user-circle text-lg"></i> <span class="hidden md:inline">Profile</span>
            </button>
            <div class="h-4 w-px bg-gray-300"></div>
            <button onclick="logout()" class="text-gray-500 hover:text-red-600 font-medium text-sm transition">Logout</button>
        </div>
    </nav>

    <div class="max-w-5xl mx-auto p-6 space-y-8">
        
        <!-- Payment Success Message -->
        <div id="paymentSuccess" class="hidden bg-emerald-100 border border-emerald-400 text-emerald-700 px-4 py-3 rounded relative animate-bounce" role="alert">
            <strong class="font-bold">Payment Successful!</strong>
            <span class="block sm:inline">Your booking is now complete. See you on the court! 🏸</span>
        </div>

        <!-- Booking Section -->
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
            <h2 class="text-xl font-bold mb-6 flex items-center gap-2">
                <i class="fa-regular fa-calendar-plus text-blue-500"></i> Request a Booking
            </h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <!-- 1. Select Date -->
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Date</label>
                    <input id="bookingDate" type="date" class="w-full p-3 border rounded-lg bg-gray-50 focus:border-blue-500 outline-none transition cursor-pointer">
                </div>

                <!-- 2. Select Start Hour -->
                <div class="relative">
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Start Time</label>
                    <select id="startHour" onchange="handleTimeChange()" class="w-full p-3 border rounded-lg bg-gray-50 focus:border-blue-500 outline-none transition cursor-pointer appearance-none">
                        <!-- Generated via JS -->
                    </select>
                    <i class="fa-solid fa-clock absolute right-3 top-[38px] text-gray-400 pointer-events-none"></i>
                </div>

                <!-- 3. Select Duration -->
                <div class="relative">
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Duration</label>
                    <select id="duration" onchange="handleTimeChange()" class="w-full p-3 border rounded-lg bg-gray-50 focus:border-blue-500 outline-none transition cursor-pointer appearance-none">
                        <option value="1">1 Hour</option>
                        <option value="2">2 Hours</option>
                        <option value="3">3 Hours</option>
                    </select>
                    <i class="fa-solid fa-hourglass-half absolute right-3 top-[38px] text-gray-400 pointer-events-none"></i>
                </div>

                <!-- 4. Auto-Calculated End Time -->
                <div class="relative">
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1">End Time (Auto)</label>
                    <input id="endTimeDisplay" type="text" readonly placeholder="--:-- --" class="w-full p-3 border rounded-lg bg-gray-100 text-gray-600 focus:outline-none cursor-not-allowed">
                    <i class="fa-solid fa-stopwatch absolute right-3 top-[38px] text-gray-400 pointer-events-none"></i>
                </div>

                <!-- 5. Estimated Price -->
                <div class="relative md:col-span-2">
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Estimated Cost</label>
                    <div class="flex items-center">
                        <div class="bg-gray-100 border border-r-0 border-gray-300 p-3 rounded-l-lg text-gray-500 font-bold text-sm">RM</div>
                        <input id="priceDisplay" type="text" readonly value="0.00" class="w-full p-3 border border-gray-300 rounded-r-lg bg-emerald-50 text-emerald-700 font-bold focus:outline-none cursor-not-allowed">
                    </div>
                    <p id="rateInfo" class="text-[10px] text-gray-400 mt-1 italic">* Loading rate...</p>
                </div>
            </div>

            <!-- Availability Indicator -->
            <div id="availabilityPanel" class="mb-6 p-4 bg-gray-50 rounded-lg border border-gray-100 hidden">
                <div class="text-xs font-bold text-gray-500 uppercase mb-2">Availability Status</div>
                <div id="availabilityText" class="text-sm text-gray-700 flex flex-wrap gap-2"></div>
            </div>

            <button id="submitBtn" onclick="bookCourt()" class="bg-blue-600 text-white px-8 py-3 rounded-lg font-bold hover:bg-blue-700 transition w-full md:w-auto shadow-md shadow-blue-200 disabled:opacity-50 disabled:cursor-not-allowed">
                Submit Request
            </button>
        </div>

        <!-- History Section -->
        <div>
            <h3 class="text-lg font-bold text-gray-800 mb-4">My Booking Requests</h3>
            <div id="myBookingsList" class="grid gap-3">
                <!-- Bookings populate here -->
            </div>
        </div>
    </div>

    <!-- PROFILE MODAL -->
    <div id="profileModal" class="fixed inset-0 bg-black/50 z-50 hidden flex items-center justify-center backdrop-blur-sm transition-opacity opacity-0">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md mx-4 transform scale-95 transition-transform duration-200" id="profileContent">
            <div class="bg-blue-600 p-6 rounded-t-2xl relative overflow-hidden">
                <button onclick="closeProfile()" class="absolute top-4 right-4 text-white/80 hover:text-white transition"><i class="fa-solid fa-xmark text-xl"></i></button>
                <div class="flex items-center gap-4 relative z-10">
                    <div class="w-16 h-16 bg-white text-blue-600 rounded-full flex items-center justify-center text-3xl font-bold border-4 border-white/20"><i class="fa-solid fa-user"></i></div>
                    <div class="text-white"><h2 id="pName" class="text-xl font-bold">Loading...</h2><p id="pRole" class="text-blue-100 text-sm uppercase">Customer</p></div>
                </div>
            </div>
            <div class="p-6 space-y-4">
                <div class="space-y-1"><label class="text-xs font-bold text-gray-400 uppercase">Email</label><div id="pEmail" class="text-gray-800 font-medium border-b border-gray-100 pb-2">...</div></div>
                <div class="space-y-1"><label class="text-xs font-bold text-gray-400 uppercase">Member Since</label><div id="pJoined" class="text-gray-800 font-medium border-b border-gray-100 pb-2">...</div></div>
                <div class="pt-2"><button onclick="closeProfile()" class="w-full py-2.5 bg-gray-100 text-gray-600 font-bold rounded-lg hover:bg-gray-200 transition">Close</button></div>
            </div>
        </div>
    </div>

    <!-- STATUS / BOOKING POPUP DIALOG -->
    <dialog id="statusDialog" closedby="any" aria-labelledby="statusDialogTitle" aria-describedby="statusDialogMessage" class="ra-dialog">
        <div id="statusDialogAccent" class="h-1.5 w-full bg-gradient-to-r from-emerald-500 to-blue-600"></div>
        <div class="relative p-6 sm:p-7">
            <button type="button" id="statusDialogCloseBtn" aria-label="Close dialog" class="absolute top-4 right-4 w-8 h-8 rounded-full text-gray-400 hover:text-gray-600 hover:bg-gray-100 flex items-center justify-center transition">
                <i class="fa-solid fa-xmark text-base"></i>
            </button>

            <div class="flex flex-col items-center text-center">
                <div id="statusDialogIconWrap" class="w-16 h-16 rounded-full bg-emerald-50 ring-8 ring-emerald-50/70 text-emerald-600 flex items-center justify-center text-3xl mb-4">
                    <i id="statusDialogIcon" class="fa-solid fa-circle-check"></i>
                </div>
                <h1 id="statusDialogTitle" class="text-xl font-bold text-gray-900 tracking-tight">Request Created!</h1>
                <p id="statusDialogMessage" class="text-sm text-gray-500 mt-1.5 leading-relaxed">Your booking request has been saved. Redirecting you to FPX payment...</p>
            </div>

            <!-- Booking Summary Card (shown for newly created bookings) -->
            <div id="statusDialogSummary" class="hidden mt-5 bg-slate-50 border border-slate-200/80 rounded-xl p-4 space-y-2.5 text-sm">
                <div class="flex justify-between items-center">
                    <span class="text-gray-500">Booking ID</span>
                    <span id="summaryBookingId" class="font-mono font-bold text-slate-800">#--</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-gray-500">Schedule</span>
                    <span id="summarySchedule" class="font-semibold text-slate-800 text-right">--</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-gray-500">Duration</span>
                    <span id="summaryDuration" class="font-medium text-slate-700">--</span>
                </div>
                <div class="border-t border-slate-200 pt-2.5 flex justify-between items-center">
                    <span class="text-gray-600 font-semibold">Total Amount</span>
                    <span id="summaryPrice" class="text-lg font-bold text-emerald-600">RM0.00</span>
                </div>
            </div>

            <!-- Auto-redirect Progress Bar -->
            <div id="statusDialogProgressWrap" class="hidden mt-4">
                <div class="flex items-center justify-between text-xs text-gray-500 mb-1.5">
                    <span id="statusDialogCountdown" class="font-medium flex items-center gap-1.5">
                        <i class="fa-solid fa-shield-halved text-blue-500"></i>
                        <span id="statusDialogCountdownText">Redirecting to payment in 3s...</span>
                    </span>
                    <span class="text-[11px] text-gray-400 font-medium">FPX Secure</span>
                </div>
                <div class="h-1.5 w-full bg-gray-100 rounded-full overflow-hidden">
                    <div id="statusDialogProgressBar" class="h-full bg-gradient-to-r from-emerald-500 to-blue-600 rounded-full"></div>
                </div>
            </div>

            <!-- Actions -->
            <form method="dialog" id="statusDialogForm" class="mt-6 flex flex-col-reverse sm:flex-row gap-2.5">
                <button type="submit" value="later" id="statusDialogSecondaryBtn" class="hidden flex-1 py-2.5 px-4 bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold text-sm rounded-xl transition">
                    Pay Later
                </button>
                <button type="submit" value="primary" id="statusDialogPrimaryBtn" autofocus class="flex-1 py-2.5 px-5 bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm rounded-xl shadow-md shadow-blue-200 transition flex items-center justify-center gap-2 disabled:opacity-70 disabled:cursor-wait">
                    <i id="statusDialogPrimaryIcon" class="fa-regular fa-credit-card"></i>
                    <span id="statusDialogPrimaryText">Proceed to Payment</span>
                </button>
            </form>
        </div>
    </dialog>

    <script>
        const token = localStorage.getItem('token');
        let hourlyRate = 10;
        let allCourts = [];
        let allBookings = [];
        const myBookingsMap = new Map();

        // Check for payment success param in URL
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.get('paid') === 'true') {
            document.getElementById('paymentSuccess').classList.remove('hidden');
            window.history.replaceState({}, document.title, window.location.pathname);
        }

        const dateInput = document.getElementById('bookingDate');
        const now = new Date();
        const year = now.getFullYear();
        const month = String(now.getMonth() + 1).padStart(2, '0');
        const day = String(now.getDate()).padStart(2, '0');
        const todayStr = `${year}-${month}-${day}`;

        dateInput.min = todayStr;
        dateInput.value = todayStr;

        dateInput.addEventListener('change', () => { initTimeOptions(); handleTimeChange(); });
        initDashboard();

        function logout() { localStorage.clear(); window.location.href = '/login'; }
        async function initDashboard() { await Promise.all([loadCourts(), loadAllBookings()]); initTimeOptions(); handleTimeChange(); loadMyBookings(); }
        
        // --- FIXED DATE PARSER ---
        function parseDbDate(dateStr) { 
            if (!dateStr) return new Date(); 
            // Normalize separator to ensure space
            const cleanStr = dateStr.replace('T', ' ').replace('Z', '').split('.')[0]; 
            const [d, t] = cleanStr.split(' '); 
            const [y, m, day] = d.split('-').map(Number); 
            const [h, min, s] = t.split(':').map(Number); 
            // Return Local Date Object
            return new Date(y, m - 1, day, h, min, s); 
        }

        // --- FIXED OVERLAP CHECK ---
        function isTimeOccupied(targetDateStr, targetHour, booking) { 
            // Filter out cancelled bookings
            if (booking.status !== 'confirmed' && booking.status !== 'completed') return false; 
            
            const startT = parseDbDate(booking.start_time).getTime(); 
            const endT = parseDbDate(booking.end_time).getTime(); 
            
            // Build comparison date for the slot
            // targetDateStr comes from input type='date' (YYYY-MM-DD)
            const [y, m, d] = targetDateStr.split('-').map(Number);
            const checkT = new Date(y, m - 1, d, targetHour, 0, 0).getTime(); 
            
            // Check if slot falls within booking (Start <= Slot < End)
            return (checkT >= startT && checkT < endT); 
        }

        async function loadCourts() { 
            try { 
                const res = await fetch('/api/courts', { headers: { 'Accept': 'application/json' }}); 
                const json = await res.json(); 
                const rawCourts = json.data || json || []; 
                
                // FILTER: Only load ACTIVE courts
                // Handle NULL by checking != 0 and != false, assuming NULL is active in legacy data, OR require strict 1.
                // Based on your screenshot, 1 is active, 0 is inactive, NULL is... questionable. 
                // Let's assume strict 1 for safety, OR update your DB to set 1.
                // Fix: Accept '1' (string) or 1 (number).
                allCourts = rawCourts.filter(c => c.is_active == 1);

                if (allCourts.length > 0) { 
                    const activeCourt = allCourts[0]; 
                    if (activeCourt && activeCourt.price) { 
                        hourlyRate = parseFloat(activeCourt.price); 
                    } 
                } 
                document.getElementById('rateInfo').innerText = `* Rate: RM${hourlyRate.toFixed(2)} per hour`; 
                updatePrice(); 
            } catch (e) {} 
        }

        async function loadAllBookings() { 
            try { 
                const res = await fetch('/api/bookings/availability', { headers: { 'Accept': 'application/json' } }); 
                if (res.ok) { 
                    const json = await res.json(); 
                    allBookings = json.data || []; 
                } 
            } catch (e) {} 
        }

        // --- 6. Load History ---
        async function loadMyBookings() {
            try {
                const res = await fetch('/api/my-bookings', { headers: { 'Authorization': `Bearer ${token}`, 'Accept': 'application/json' } });
                const json = await res.json();
                const list = document.getElementById('myBookingsList');
                
                if(!json.data || json.data.length === 0) { list.innerHTML = '<p class="text-gray-400 italic">No bookings found.</p>'; return; }

                myBookingsMap.clear();
                list.innerHTML = json.data.map(b => {
                    myBookingsMap.set(Number(b.id), b);
                    const dateObj = parseDbDate(b.start_time);
                    const dateDisplay = dateObj.toLocaleDateString();
                    const timeDisplay = dateObj.toLocaleTimeString([], { hour: 'numeric', minute: '2-digit' });
                    const priceDisplay = b.total_price ? `RM${Math.abs(parseFloat(b.total_price)).toFixed(2)}` : 'RM0.00';

                    let statusBadge = '';
                    let actionHtml = '';
                    let mainText = '';

                    if (b.status === 'pending') {
                        statusBadge = `<span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-xs font-bold capitalize whitespace-nowrap shrink-0">Pending Payment</span>`;
                        actionHtml = `
                            <div class="flex items-center gap-2 shrink-0">
                                <button onclick="confirmCancelBooking(${b.id})" class="bg-white text-rose-600 hover:bg-rose-50 border border-rose-200 hover:border-rose-300 px-3.5 py-2 rounded-lg text-xs font-bold transition flex items-center gap-1.5 whitespace-nowrap">
                                    <i class="fa-solid fa-xmark"></i> Cancel
                                </button>
                                <button onclick="payWithFPX(${b.id})" class="bg-blue-600 text-white hover:bg-blue-700 px-4 py-2 rounded-lg shadow-sm text-xs font-bold transition flex items-center gap-2 whitespace-nowrap animate-pulse">
                                    <i class="fa-regular fa-credit-card"></i> Pay Now
                                </button>
                            </div>
                        `;
                        mainText = `<span class="text-slate-600 italic">Booking #${b.id}</span>`;
                    } 
                    else if (b.status === 'confirmed') {
                        statusBadge = `<span class="bg-emerald-100 text-emerald-700 px-3 py-1 rounded-full text-xs font-bold capitalize whitespace-nowrap shrink-0">Paid</span>`;
                        if (b.court) {
                            mainText = `<span class="text-gray-800">${b.court.name}</span>`;
                            actionHtml = `<span class="text-xs text-emerald-600 font-bold whitespace-nowrap"><i class="fa-solid fa-check-circle"></i> Booked</span>`;
                        } else {
                            mainText = `<span class="text-orange-500 italic"><i class="fa-solid fa-hourglass-half"></i> Awaiting Court Assignment</span>`;
                            actionHtml = `<span class="text-xs text-gray-400 whitespace-nowrap">Staff is reviewing</span>`;
                        }
                    } 
                    else if (b.status === 'completed') {
                        statusBadge = `<span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-xs font-bold capitalize whitespace-nowrap shrink-0">Completed</span>`;
                        mainText = b.court ? b.court.name : 'Unknown Court';
                        actionHtml = `<span class="text-xs text-blue-600 font-bold whitespace-nowrap">Done</span>`;
                    } 
                    else {
                        statusBadge = `<span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-xs font-bold capitalize whitespace-nowrap shrink-0">Cancelled</span>`;
                        mainText = `Booking #${b.id}`;
                    }

                    return `
                    <div class="bg-white p-4 rounded-lg shadow-sm border border-gray-100 flex flex-col md:flex-row justify-between items-center gap-4 transition hover:shadow-md">
                        <div class="flex items-center gap-4 w-full">
                            <div class="h-12 w-12 rounded-full bg-blue-50 flex items-center justify-center text-blue-600 shrink-0">
                                <i class="fa-solid fa-clock text-xl"></i>
                            </div>
                            <div>
                                <div class="font-bold text-lg">
                                    ${mainText}
                                </div>
                                <div class="text-sm text-gray-500 flex items-center gap-2">
                                    <span>${dateDisplay}</span>
                                    <span class="w-1 h-1 bg-gray-300 rounded-full"></span>
                                    <span>${timeDisplay}</span>
                                    <span class="w-1 h-1 bg-gray-300 rounded-full"></span>
                                    <span class="font-semibold text-slate-700">${priceDisplay}</span>
                                </div>
                            </div>
                        </div>
                        <div class="flex items-center gap-3 w-full md:w-auto justify-end shrink-0">
                            ${actionHtml}
                            ${statusBadge}
                        </div>
                    </div>
                `}).join('');
            } catch(e) {}
        }

        async function payWithFPX(id) {
            try {
                const res = await fetch(`/api/bookings/${id}/pay`, {
                    method: 'POST',
                    headers: { 'Authorization': `Bearer ${token}`, 'Accept': 'application/json' }
                });
                const json = await res.json();
                
                if (json.payment_url) {
                    window.location.href = json.payment_url;
                } else {
                    showStatusDialog({
                        variant: 'error',
                        title: 'Payment Failed',
                        message: 'Payment initiation failed: ' + (json.message || 'Unknown error'),
                        primaryText: 'Got it'
                    });
                }
            } catch (e) {
                showStatusDialog({
                    variant: 'error',
                    title: 'Connection Error',
                    message: 'Unable to reach the payment gateway. Please check your internet connection and try again.',
                    primaryText: 'Got it'
                });
            }
        }

        function initTimeOptions() { const select = document.getElementById('startHour'); const selectedDate = dateInput.value; const isToday = selectedDate === todayStr; const currentHour = new Date().getHours(); let html = ''; for(let i=8; i<=22; i++) { if (isToday && i <= currentHour) continue; let occupiedCount = 0; if (allCourts.length > 0) { const relevantBookings = allBookings.filter(b => isTimeOccupied(selectedDate, i, b)); const uniqueCourts = new Set(relevantBookings.map(b => b.court_id)); occupiedCount = 0; uniqueCourts.forEach(id => { if (allCourts.some(c => c.id == id)) occupiedCount++; }); } const isFull = (allCourts.length > 0 && occupiedCount >= allCourts.length); const ampm = i >= 12 ? 'PM' : 'AM'; const hourDisplay = i % 12 || 12; const display = `${hourDisplay}:00 ${ampm}`; const label = isFull ? `${display} (Full)` : display; html += `<option value="${i}" ${isFull ? 'disabled' : ''} class="${isFull ? 'text-red-300 font-bold bg-gray-50' : ''}">${label}</option>`; } if (html === '') html = '<option value="" disabled selected>No slots available</option>'; select.innerHTML = html; }
        function handleTimeChange() { updateEndTime(); updateAvailabilityDisplay(); updatePrice(); }
        function updatePrice() { const duration = parseInt(document.getElementById('duration').value) || 0; const totalPrice = duration * hourlyRate; document.getElementById('priceDisplay').value = totalPrice.toFixed(2); }
        function updateEndTime() { const startHour = parseInt(document.getElementById('startHour').value); const duration = parseInt(document.getElementById('duration').value); const displayInput = document.getElementById('endTimeDisplay'); if (isNaN(startHour) || isNaN(duration)) { displayInput.value = "--:-- --"; return; } let endHour = startHour + duration; let displayEnd = endHour; let nextDayLabel = ""; if (endHour >= 24) { displayEnd = endHour - 24; nextDayLabel = " (Next Day)"; } const ampm = displayEnd >= 12 && displayEnd < 24 ? 'PM' : 'AM'; const h = displayEnd % 12 || 12; displayInput.value = `${h}:00 ${ampm}${nextDayLabel}`; }
        
        function updateAvailabilityDisplay() { 
            const dateStr = document.getElementById('bookingDate').value; 
            const startHour = parseInt(document.getElementById('startHour').value); 
            const duration = parseInt(document.getElementById('duration').value); 
            const panel = document.getElementById('availabilityPanel'); 
            const text = document.getElementById('availabilityText'); 
            const btn = document.getElementById('submitBtn'); 
            
            if (!dateStr || isNaN(startHour)) { panel.classList.add('hidden'); return; } 
            
            const available = allCourts.filter(court => { 
                for (let h = startHour; h < startHour + duration; h++) { 
                    const isBooked = allBookings.some(b => { 
                        // Strict check: Is this specific court ID occupied at this hour?
                        // Also make sure we parse court_id as integer
                        if (!b.court_id || parseInt(b.court_id) !== parseInt(court.id)) return false; 
                        return isTimeOccupied(dateStr, h, b); 
                    }); 
                    if (isBooked) return false; 
                } 
                return true; 
            }); 
            
            panel.classList.remove('hidden'); 
            if (available.length > 0) { 
                text.innerHTML = available.map(c => `<span class="bg-emerald-100 text-emerald-700 px-2 py-1 rounded text-xs font-bold border border-emerald-200"><i class="fa-solid fa-check"></i> ${c.name}</span>`).join(''); 
                btn.disabled = false; btn.innerHTML = "Submit Request"; btn.classList.remove('bg-gray-400', 'cursor-not-allowed'); btn.classList.add('bg-blue-600', 'hover:bg-blue-700'); 
            } else { 
                text.innerHTML = `<span class="text-red-500 font-bold"><i class="fa-solid fa-circle-exclamation"></i> No courts available for this duration.</span>`; 
                btn.disabled = true; btn.innerHTML = "Unavailable"; btn.classList.remove('bg-blue-600', 'hover:bg-blue-700'); btn.classList.add('bg-gray-400', 'cursor-not-allowed'); 
            } 
        }

        // --- MODERN STATUS DIALOG & TOP-LAYER ANIMATION FALLBACKS ---
        const statusDialog = document.getElementById('statusDialog');
        const statusDialogForm = document.getElementById('statusDialogForm');
        const statusDialogCloseBtn = document.getElementById('statusDialogCloseBtn');
        const statusDialogPrimaryBtn = document.getElementById('statusDialogPrimaryBtn');
        const statusDialogSecondaryBtn = document.getElementById('statusDialogSecondaryBtn');

        let supportsDisplayTransition;
        function canTransitionDisplay() {
            if (supportsDisplayTransition !== undefined) return supportsDisplayTransition;
            if (!window.CSS?.supports?.('transition-behavior', 'allow-discrete') || !document.body) {
                return false;
            }
            const probe = document.createElement('div');
            probe.style.cssText = 'transition: display 1s allow-discrete !important; display: block;';
            document.body.appendChild(probe);
            getComputedStyle(probe).display;
            probe.style.display = 'none';
            supportsDisplayTransition = getComputedStyle(probe).display === 'block';
            probe.remove();
            return supportsDisplayTransition;
        }

        function supportsTopLayerExit() {
            return Boolean(window.CSS?.supports?.('overlay', 'auto') && canTransitionDisplay());
        }

        async function closeTopLayer(element, returnValue = '') {
            if (!element.open) return;
            if (!supportsTopLayerExit()) {
                element.setAttribute('data-closing', '');
                const animations = element.getAnimations({ subtree: true });
                if (animations.length > 0) {
                    await Promise.race([
                        Promise.allSettled(animations.map((a) => a.finished)),
                        new Promise((r) => setTimeout(r, 2000)),
                    ]);
                }
                if (!element.hasAttribute('data-closing')) return;
                element.removeAttribute('data-closing');
            }
            element.close(returnValue);
        }

        // Light-dismiss fallback for browsers without native closedby support (e.g. Safari)
        if (!('closedBy' in HTMLDialogElement.prototype)) {
            const isOutsideDialog = (e, dialog) => {
                const r = dialog.getBoundingClientRect();
                return e.clientX < r.left || e.clientX > r.right || e.clientY < r.top || e.clientY > r.bottom;
            };
            let pressedOutside = false;
            statusDialog.addEventListener('pointerdown', (e) => {
                pressedOutside = isOutsideDialog(e, statusDialog);
            });
            statusDialog.addEventListener('pointerup', (e) => {
                if (pressedOutside && isOutsideDialog(e, statusDialog)) {
                    closeTopLayer(statusDialog, '');
                }
            });
        }

        // Animate Esc / light-dismiss cancel on browsers without native top-layer exit transitions
        statusDialog.addEventListener('cancel', (event) => {
            if (!supportsTopLayerExit()) {
                event.preventDefault();
                closeTopLayer(statusDialog, '');
            }
        });

        let activeRedirectTimeout = null;
        let activeCountdownInterval = null;
        let activeDialogHandlers = { onPrimary: null, onClose: null };

        function clearRedirectTimers() {
            if (activeRedirectTimeout) {
                clearTimeout(activeRedirectTimeout);
                activeRedirectTimeout = null;
            }
            if (activeCountdownInterval) {
                clearInterval(activeCountdownInterval);
                activeCountdownInterval = null;
            }
        }

        statusDialogCloseBtn.addEventListener('click', () => {
            closeTopLayer(statusDialog, 'dismiss');
        });

        statusDialogForm.addEventListener('submit', (event) => {
            const action = event.submitter?.value || '';
            if (action === 'primary' && typeof activeDialogHandlers.onPrimary === 'function') {
                event.preventDefault();
                activeDialogHandlers.onPrimary();
                return;
            }
            if (!supportsTopLayerExit()) {
                event.preventDefault();
                closeTopLayer(statusDialog, action);
            }
        });

        statusDialog.addEventListener('close', () => {
            clearRedirectTimers();
            const result = statusDialog.returnValue;
            statusDialog.returnValue = '';
            const onClose = activeDialogHandlers.onClose;
            activeDialogHandlers = { onPrimary: null, onClose: null };
            if (typeof onClose === 'function') {
                onClose(result);
            }
        });

        function formatHourLabel(hour24) {
            let displayHour = hour24;
            let suffix = '';
            if (displayHour >= 24) {
                displayHour -= 24;
                suffix = ' (Next Day)';
            }
            const ampm = displayHour >= 12 ? 'PM' : 'AM';
            const h = displayHour % 12 || 12;
            return `${h}:00 ${ampm}${suffix}`;
        }

        function showStatusDialog({
            variant = 'success',
            title,
            message,
            primaryText = 'OK',
            primaryIcon = null,
            secondaryText = null,
            summary = null,
            autoRedirectMs = 0,
            focusSecondary = false,
            onPrimary = null,
            onClose = null
        }) {
            clearRedirectTimers();
            statusDialog.removeAttribute('data-closing');

            const variants = {
                success: {
                    accent: 'h-1.5 w-full bg-gradient-to-r from-emerald-500 to-blue-600',
                    iconWrap: 'w-16 h-16 rounded-full bg-emerald-50 ring-8 ring-emerald-50/70 text-emerald-600 flex items-center justify-center text-3xl mb-4',
                    icon: 'fa-solid fa-circle-check',
                    primaryBtn: 'flex-1 py-2.5 px-5 bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm rounded-xl shadow-md shadow-blue-200 transition flex items-center justify-center gap-2 disabled:opacity-70 disabled:cursor-wait'
                },
                warning: {
                    accent: 'h-1.5 w-full bg-gradient-to-r from-amber-400 to-orange-500',
                    iconWrap: 'w-16 h-16 rounded-full bg-amber-50 ring-8 ring-amber-50/70 text-amber-500 flex items-center justify-center text-3xl mb-4',
                    icon: 'fa-solid fa-triangle-exclamation',
                    primaryBtn: 'flex-1 py-2.5 px-5 bg-amber-500 hover:bg-amber-600 text-white font-bold text-sm rounded-xl shadow-md shadow-amber-200 transition flex items-center justify-center gap-2'
                },
                danger: {
                    accent: 'h-1.5 w-full bg-gradient-to-r from-rose-500 to-red-600',
                    iconWrap: 'w-16 h-16 rounded-full bg-rose-50 ring-8 ring-rose-50/70 text-rose-600 flex items-center justify-center text-3xl mb-4',
                    icon: 'fa-solid fa-ban',
                    primaryBtn: 'flex-1 py-2.5 px-5 bg-rose-600 hover:bg-rose-700 text-white font-bold text-sm rounded-xl shadow-md shadow-rose-200 transition flex items-center justify-center gap-2 disabled:opacity-70 disabled:cursor-wait'
                },
                error: {
                    accent: 'h-1.5 w-full bg-gradient-to-r from-rose-500 to-red-600',
                    iconWrap: 'w-16 h-16 rounded-full bg-rose-50 ring-8 ring-rose-50/70 text-rose-600 flex items-center justify-center text-3xl mb-4',
                    icon: 'fa-solid fa-circle-exclamation',
                    primaryBtn: 'flex-1 py-2.5 px-5 bg-slate-800 hover:bg-slate-900 text-white font-bold text-sm rounded-xl shadow-md shadow-slate-200 transition flex items-center justify-center gap-2'
                }
            };

            const style = variants[variant] || variants.success;
            document.getElementById('statusDialogAccent').className = style.accent;
            document.getElementById('statusDialogIconWrap').className = style.iconWrap;
            document.getElementById('statusDialogIcon').className = style.icon;
            document.getElementById('statusDialogTitle').textContent = title;
            document.getElementById('statusDialogMessage').textContent = message;

            // Summary block
            const summaryEl = document.getElementById('statusDialogSummary');
            if (summary) {
                document.getElementById('summaryBookingId').textContent = `#${summary.id}`;
                document.getElementById('summarySchedule').textContent = summary.schedule;
                document.getElementById('summaryDuration').textContent = summary.duration;
                document.getElementById('summaryPrice').textContent = summary.price;
                summaryEl.classList.remove('hidden');
            } else {
                summaryEl.classList.add('hidden');
            }

            // Primary & secondary buttons
            statusDialogPrimaryBtn.className = style.primaryBtn;
            statusDialogPrimaryBtn.disabled = false;
            document.getElementById('statusDialogPrimaryText').textContent = primaryText;
            const primaryIconEl = document.getElementById('statusDialogPrimaryIcon');
            if (primaryIcon) {
                primaryIconEl.className = primaryIcon;
                primaryIconEl.classList.remove('hidden');
            } else {
                primaryIconEl.classList.add('hidden');
            }

            if (secondaryText) {
                statusDialogSecondaryBtn.textContent = secondaryText;
                statusDialogSecondaryBtn.disabled = false;
                statusDialogSecondaryBtn.classList.remove('hidden');
            } else {
                statusDialogSecondaryBtn.classList.add('hidden');
            }

            // Optional auto-redirect progress bar
            const progressWrap = document.getElementById('statusDialogProgressWrap');
            const progressBar = document.getElementById('statusDialogProgressBar');
            const countdownText = document.getElementById('statusDialogCountdownText');
            if (autoRedirectMs > 0 && typeof onPrimary === 'function') {
                progressWrap.classList.remove('hidden');
                progressBar.classList.remove('ra-progress-bar');
                progressBar.style.setProperty('--ra-duration', `${autoRedirectMs}ms`);
                void progressBar.offsetWidth;
                progressBar.classList.add('ra-progress-bar');

                let secondsLeft = Math.ceil(autoRedirectMs / 1000);
                countdownText.textContent = `Redirecting to payment in ${secondsLeft}s...`;
                activeCountdownInterval = setInterval(() => {
                    secondsLeft = Math.max(0, secondsLeft - 1);
                    if (secondsLeft > 0) {
                        countdownText.textContent = `Redirecting to payment in ${secondsLeft}s...`;
                    } else {
                        countdownText.textContent = 'Connecting to FPX gateway...';
                    }
                }, 1000);

                activeRedirectTimeout = setTimeout(() => {
                    onPrimary();
                }, autoRedirectMs);
            } else {
                progressWrap.classList.add('hidden');
                progressBar.classList.remove('ra-progress-bar');
            }

            activeDialogHandlers = { onPrimary, onClose };

            // Put autofocus on the safe action for destructive confirmations
            const focusTarget = (focusSecondary && secondaryText) ? statusDialogSecondaryBtn : statusDialogPrimaryBtn;
            statusDialogPrimaryBtn.autofocus = (focusTarget === statusDialogPrimaryBtn);
            statusDialogSecondaryBtn.autofocus = (focusTarget === statusDialogSecondaryBtn);

            if (!statusDialog.open) {
                statusDialog.showModal();
            } else {
                focusTarget.focus();
            }
        }

        function confirmCancelBooking(id) {
            const booking = myBookingsMap.get(Number(id));
            let summary = null;

            if (booking) {
                const startObj = parseDbDate(booking.start_time);
                const endObj = parseDbDate(booking.end_time);
                const prettyDate = startObj.toLocaleDateString(undefined, {
                    weekday: 'short',
                    month: 'short',
                    day: 'numeric',
                    year: 'numeric'
                });
                const startLabel = startObj.toLocaleTimeString([], { hour: 'numeric', minute: '2-digit' });
                const endLabel = endObj.toLocaleTimeString([], { hour: 'numeric', minute: '2-digit' });
                const durationHrs = Math.max(1, Math.round((endObj - startObj) / 3600000));
                const priceVal = booking.total_price ? Math.abs(parseFloat(booking.total_price)).toFixed(2) : '0.00';

                summary = {
                    id: booking.id,
                    schedule: `${prettyDate} • ${startLabel} – ${endLabel}`,
                    duration: `${durationHrs} ${durationHrs === 1 ? 'Hour' : 'Hours'}`,
                    price: `RM${priceVal}`
                };
            }

            let cancelling = false;
            showStatusDialog({
                variant: 'danger',
                title: 'Cancel Booking Request?',
                message: 'Are you sure you want to cancel this pending booking request? This action cannot be undone.',
                primaryText: 'Yes, Cancel',
                primaryIcon: 'fa-solid fa-ban',
                secondaryText: 'Keep Booking',
                focusSecondary: true,
                summary,
                onPrimary: async () => {
                    if (cancelling) return;
                    cancelling = true;
                    statusDialogPrimaryBtn.disabled = true;
                    statusDialogSecondaryBtn.disabled = true;
                    document.getElementById('statusDialogPrimaryIcon').className = 'fa-solid fa-spinner fa-spin';
                    document.getElementById('statusDialogPrimaryText').textContent = 'Cancelling...';

                    try {
                        const res = await fetch(`/api/bookings/${id}/cancel`, {
                            method: 'POST',
                            headers: {
                                'Authorization': `Bearer ${token}`,
                                'Accept': 'application/json'
                            }
                        });
                        const json = await res.json();

                        if (res.ok) {
                            await Promise.all([loadMyBookings(), loadAllBookings()]);
                            initTimeOptions();
                            handleTimeChange();

                            showStatusDialog({
                                variant: 'success',
                                title: 'Booking Cancelled',
                                message: `Booking #${id} has been cancelled successfully.`,
                                primaryText: 'Done'
                            });
                        } else {
                            showStatusDialog({
                                variant: 'error',
                                title: 'Cancellation Failed',
                                message: json.message || 'Could not cancel this booking request.',
                                primaryText: 'Got it'
                            });
                        }
                    } catch (e) {
                        showStatusDialog({
                            variant: 'error',
                            title: 'Network Error',
                            message: 'Unable to reach the server. Please check your connection and try again.',
                            primaryText: 'Got it'
                        });
                    }
                }
            });
        }

        async function bookCourt() {
            const dateStr = document.getElementById('bookingDate').value;
            const hourInt = parseInt(document.getElementById('startHour').value);
            const durationInt = parseInt(document.getElementById('duration').value);

            if (!dateStr || isNaN(hourInt)) {
                showStatusDialog({
                    variant: 'warning',
                    title: 'Select Date & Time',
                    message: 'Please choose a valid booking date and available start time before submitting.',
                    primaryText: 'Okay'
                });
                return;
            }

            const endHourInt = hourInt + durationInt;
            const fmt = (h) => `${h.toString().padStart(2, '0')}:00:00`;
            const payload = {
                date: dateStr,
                duration: durationInt,
                start_time: `${dateStr} ${fmt(hourInt)}`,
                end_time: `${dateStr} ${fmt(endHourInt)}`
            };

            const submitBtn = document.getElementById('submitBtn');
            const originalBtnHtml = submitBtn.innerHTML;
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin mr-2"></i>Creating Request...';

            try {
                const res = await fetch('/api/bookings', {
                    method: 'POST',
                    headers: {
                        'Authorization': `Bearer ${token}`,
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify(payload)
                });
                const json = await res.json();

                if (res.ok) {
                    loadMyBookings();
                    const booking = json.data || {};
                    const [y, m, d] = dateStr.split('-').map(Number);
                    const prettyDate = new Date(y, m - 1, d).toLocaleDateString(undefined, {
                        weekday: 'short',
                        month: 'short',
                        day: 'numeric',
                        year: 'numeric'
                    });
                    const totalAmount = booking.total_price != null
                        ? Math.abs(parseFloat(booking.total_price))
                        : durationInt * hourlyRate;

                    let paymentTriggered = false;
                    const proceedToPayment = () => {
                        if (paymentTriggered) return;
                        paymentTriggered = true;
                        clearRedirectTimers();
                        statusDialogPrimaryBtn.disabled = true;
                        statusDialogSecondaryBtn.disabled = true;
                        document.getElementById('statusDialogPrimaryIcon').className = 'fa-solid fa-spinner fa-spin';
                        document.getElementById('statusDialogPrimaryText').textContent = 'Redirecting to FPX...';
                        document.getElementById('statusDialogCountdownText').textContent = 'Connecting to FPX gateway...';
                        payWithFPX(booking.id);
                    };

                    showStatusDialog({
                        variant: 'success',
                        title: 'Request Created!',
                        message: 'Your court booking request is ready. Proceeding to FPX online banking to confirm your slot.',
                        primaryText: 'Proceed to Payment',
                        primaryIcon: 'fa-regular fa-credit-card',
                        secondaryText: 'Pay Later',
                        summary: {
                            id: booking.id,
                            schedule: `${prettyDate} • ${formatHourLabel(hourInt)} – ${formatHourLabel(endHourInt)}`,
                            duration: `${durationInt} ${durationInt === 1 ? 'Hour' : 'Hours'}`,
                            price: `RM${totalAmount.toFixed(2)}`
                        },
                        autoRedirectMs: 3000,
                        onPrimary: proceedToPayment,
                        onClose: () => {
                            if (!paymentTriggered) {
                                loadMyBookings();
                            }
                        }
                    });
                } else {
                    let msg = json.message || 'Unable to create booking request.';
                    if (json.errors) {
                        const firstKey = Object.keys(json.errors)[0];
                        msg = json.errors[firstKey][0];
                    }
                    showStatusDialog({
                        variant: 'error',
                        title: 'Booking Failed',
                        message: msg,
                        primaryText: 'Got it'
                    });
                }
            } catch (err) {
                showStatusDialog({
                    variant: 'error',
                    title: 'Network Error',
                    message: 'Could not reach the server. Please check your connection and try again.',
                    primaryText: 'Got it'
                });
            } finally {
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalBtnHtml;
            }
        }
        async function openProfile() { const modal = document.getElementById('profileModal'); const content = document.getElementById('profileContent'); modal.classList.remove('hidden'); setTimeout(() => { modal.classList.remove('opacity-0'); content.classList.remove('scale-95'); content.classList.add('scale-100'); }, 10); try { const res = await fetch('/api/user', { headers: { 'Authorization': `Bearer ${token}`, 'Accept': 'application/json' } }); const user = await res.json(); document.getElementById('pName').innerText = user.name; document.getElementById('pEmail').innerText = user.email; document.getElementById('pRole').innerText = user.role; document.getElementById('pJoined').innerText = new Date(user.created_at).toLocaleDateString(); } catch(e) { console.error("Failed to load profile"); } }
        function closeProfile() { const modal = document.getElementById('profileModal'); const content = document.getElementById('profileContent'); modal.classList.add('opacity-0'); content.classList.remove('scale-100'); content.classList.add('scale-95'); setTimeout(() => { modal.classList.add('hidden'); }, 200); }
    </script>
</body>
</html>