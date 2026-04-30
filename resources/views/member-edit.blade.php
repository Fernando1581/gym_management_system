<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Member - Fit & Commit</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Roboto', sans-serif;
        }
    </style>
</head>
<body class="bg-gray-100">
    <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
        <div class="bg-white rounded-2xl shadow-2xl flex flex-col" style="width: 100%; max-width: 1400px; height: 95vh;">
            <div class="bg-gradient-to-r from-[#252424] to-[#3a3a3a] text-white px-6 py-4 flex justify-between items-center rounded-t-2xl flex-shrink-0">
               <div>
                    <h2 class="text-xl font-bold">Edit Member</h2>
                    <p class="text-gray-300 text-xs mt-0.5">
                        {{ $member->first_name }} {{ $member->last_name }} - MEM{{ $member->id }} | {{ $member->email }}
                    </p>
                </div>
                <button onclick="window.history.back()" class="p-2 hover:bg-white/10 rounded-lg transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <div class="flex-1 overflow-hidden p-6 flex gap-6">
                <div class="flex-1 flex flex-col">
                    <!-- Member Details Edit Section -->
                    <div class="bg-gray-50 rounded-xl p-4 border border-gray-200 mb-4">
                        <h3 class="text-sm font-bold text-[#252424] mb-3">Member Details</h3>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-medium text-gray-600 mb-1">First Name</label>
                                <input type="text" id="firstName" value="{{ $member->first_name }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-[#F7C548] focus:border-transparent outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-600 mb-1">Last Name</label>
                                <input type="text" id="lastName" value="{{ $member->last_name }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-[#F7C548] focus:border-transparent outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-600 mb-1">Phone Number</label>
                                <input type="text" id="phone" value="{{ $member->phone_number }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-[#F7C548] focus:border-transparent outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-600 mb-1">Email</label>
                                <input type="email" id="email" value="{{ $member->email }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-[#F7C548] focus:border-transparent outline-none">
                            </div>
                        </div>
                    </div>

                    <div class="mb-4 flex justify-center">
                        <div class="inline-flex bg-gray-100 rounded-lg p-1">
                            <button
                                onclick="changeBillingCycle('monthly')"
                                id="monthlyBtn"
                                class="px-6 py-2 rounded-lg font-semibold text-sm transition-all duration-300 bg-[#F7C548] text-[#252424] shadow-md"
                            >
                                Monthly
                            </button>
                            <button
                                onclick="changeBillingCycle('yearly')"
                                id="yearlyBtn"
                                class="px-6 py-2 rounded-lg font-semibold text-sm transition-all duration-300 text-gray-600 hover:text-gray-900"
                            >
                                Yearly
                            </button>
                        </div>
                    </div>

                    <div class="flex-1">
                        <h3 class="text-xl font-bold text-center text-[#252424] mb-4">PRICING</h3>
                        <div class="grid grid-cols-3 gap-4" style="height: calc(100% - 40px);">
                            <div onclick="selectPlan('bronze')" id="bronze-card" class="plan-card relative cursor-pointer rounded-xl overflow-hidden border-2 border-gray-300 hover:border-[#F7C548]/50 transition-all duration-200 transform hover:scale-105 flex flex-col">
                                <div class="plan-check hidden absolute top-2 right-2 bg-white text-[#252424] rounded-full p-1 shadow-lg">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                </div>
                                <div class="text-center py-4 relative flex-shrink-0" style="background-color: #CD7F32;">
                                    <div class="text-3xl font-bold text-[#252424]">₱<span class="plan-price">999</span></div>
                                    <div class="text-[#252424] font-medium text-xs mt-1">BRONZE</div>
                                </div>
                                <div class="bg-white p-3 flex-1 overflow-y-auto">
                                    <ul class="space-y-2">
                                        <li class="flex items-center gap-2 text-xs text-gray-700">
                                            <div class="w-1.5 h-1.5 rounded-full flex-shrink-0" style="background-color: #CD7F32;"></div>
                                            <span>Gym Access</span>
                                        </li>
                                        <li class="flex items-center gap-2 text-xs text-gray-700">
                                            <div class="w-1.5 h-1.5 rounded-full flex-shrink-0" style="background-color: #CD7F32;"></div>
                                            <span>Locker Room</span>
                                        </li>
                                        <li class="flex items-center gap-2 text-xs text-gray-700">
                                            <div class="w-1.5 h-1.5 rounded-full flex-shrink-0" style="background-color: #CD7F32;"></div>
                                            <span>Basic Equipment</span>
                                        </li>
                                        <li class="flex items-center gap-2 text-xs text-gray-700">
                                            <div class="w-1.5 h-1.5 rounded-full flex-shrink-0" style="background-color: #CD7F32;"></div>
                                            <span>Shower Facilities</span>
                                        </li>
                                    </ul>
                                </div>
                            </div>

                            <div onclick="selectPlan('silver')" id="silver-card" class="plan-card relative cursor-pointer rounded-xl overflow-hidden border-2 border-gray-300 hover:border-[#F7C548]/50 transition-all duration-200 transform hover:scale-105 flex flex-col">
                                <div class="plan-check hidden absolute top-2 right-2 bg-white text-[#252424] rounded-full p-1 shadow-lg">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                </div>
                                <div class="text-center py-4 relative flex-shrink-0" style="background-color: #C0C0C0;">
                                    <div class="text-3xl font-bold text-[#252424]">₱<span class="plan-price">1499</span></div>
                                    <div class="text-[#252424] font-medium text-xs mt-1">SILVER</div>
                                </div>
                                <div class="bg-white p-3 flex-1 overflow-y-auto">
                                    <ul class="space-y-2">
                                        <li class="flex items-center gap-2 text-xs text-gray-700">
                                            <div class="w-1.5 h-1.5 rounded-full flex-shrink-0" style="background-color: #C0C0C0;"></div>
                                            <span>All Bronze Features</span>
                                        </li>
                                        <li class="flex items-center gap-2 text-xs text-gray-700">
                                            <div class="w-1.5 h-1.5 rounded-full flex-shrink-0" style="background-color: #C0C0C0;"></div>
                                            <span>Group Classes</span>
                                        </li>
                                        <li class="flex items-center gap-2 text-xs text-gray-700">
                                            <div class="w-1.5 h-1.5 rounded-full flex-shrink-0" style="background-color: #C0C0C0;"></div>
                                            <span>Fitness Assessment</span>
                                        </li>
                                        <li class="flex items-center gap-2 text-xs text-gray-700">
                                            <div class="w-1.5 h-1.5 rounded-full flex-shrink-0" style="background-color: #C0C0C0;"></div>
                                            <span>Free WiFi</span>
                                        </li>
                                        <li class="flex items-center gap-2 text-xs text-gray-700">
                                            <div class="w-1.5 h-1.5 rounded-full flex-shrink-0" style="background-color: #C0C0C0;"></div>
                                            <span>Guest Pass (2x/month)</span>
                                        </li>
                                    </ul>
                                </div>
                            </div>

                            <div onclick="selectPlan('gold')" id="gold-card" class="plan-card relative cursor-pointer rounded-xl overflow-hidden border-2 border-gray-300 hover:border-[#F7C548]/50 transition-all duration-200 transform hover:scale-105 flex flex-col">
                                <div class="plan-check hidden absolute top-2 right-2 bg-white text-[#252424] rounded-full p-1 shadow-lg">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                </div>
                                <div class="text-center py-4 relative flex-shrink-0" style="background-color: #F7C548;">
                                    <div class="text-3xl font-bold text-[#252424]">₱<span class="plan-price">2499</span></div>
                                    <div class="text-[#252424] font-medium text-xs mt-1">GOLD</div>
                                </div>
                                <div class="bg-white p-3 flex-1 overflow-y-auto">
                                    <ul class="space-y-2">
                                        <li class="flex items-center gap-2 text-xs text-gray-700">
                                            <div class="w-1.5 h-1.5 rounded-full flex-shrink-0" style="background-color: #F7C548;"></div>
                                            <span>All Silver Features</span>
                                        </li>
                                        <li class="flex items-center gap-2 text-xs text-gray-700">
                                            <div class="w-1.5 h-1.5 rounded-full flex-shrink-0" style="background-color: #F7C548;"></div>
                                            <span>Personal Training (4x/month)</span>
                                        </li>
                                        <li class="flex items-center gap-2 text-xs text-gray-700">
                                            <div class="w-1.5 h-1.5 rounded-full flex-shrink-0" style="background-color: #F7C548;"></div>
                                            <span>Nutrition Consultation</span>
                                        </li>
                                        <li class="flex items-center gap-2 text-xs text-gray-700">
                                            <div class="w-1.5 h-1.5 rounded-full flex-shrink-0" style="background-color: #F7C548;"></div>
                                            <span>Priority Booking</span>
                                        </li>
                                        <li class="flex items-center gap-2 text-xs text-gray-700">
                                            <div class="w-1.5 h-1.5 rounded-full flex-shrink-0" style="background-color: #F7C548;"></div>
                                            <span>Free Supplements</span>
                                        </li>
                                        <li class="flex items-center gap-2 text-xs text-gray-700">
                                            <div class="w-1.5 h-1.5 rounded-full flex-shrink-0" style="background-color: #F7C548;"></div>
                                            <span>Unlimited Guest Pass</span>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div style="width: 384px;" class="flex flex-col gap-4">
                    <div id="summaryContainer" class="flex-1 flex items-center justify-center bg-gray-50 rounded-xl border-2 border-dashed border-gray-300">
                        <div class="text-center p-6">
                            <svg class="w-12 h-12 text-gray-400 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                            </svg>
                            <p class="text-sm text-gray-500 font-medium">Select a plan to continue</p>
                            <p class="text-xs text-gray-400 mt-1">Choose from Bronze, Silver, or Gold</p>
                        </div>
                    </div>

                    <div id="summaryTable" class="flex-1 bg-gradient-to-br from-gray-50 to-white rounded-xl border-2 border-[#F7C548] overflow-hidden flex-col hidden">
                        <div class="bg-[#F7C548] px-4 py-2 flex-shrink-0">
                            <h3 class="text-sm font-bold text-[#252424]">New Subscription</h3>
                        </div>
                        <div class="p-4 flex-1 flex flex-col justify-between">
                            <table class="w-full">
                                <tbody class="divide-y divide-gray-200">
                                    <tr>
                                        <td class="py-2 text-xs text-gray-600 font-medium">Plan</td>
                                        <td class="py-2 text-right text-xs font-bold text-gray-900" id="summaryPlanName"></td>
                                    </tr>
                                    <tr>
                                        <td class="py-2 text-xs text-gray-600 font-medium">Cycle</td>
                                        <td class="py-2 text-right text-xs font-semibold text-gray-900" id="summaryBillingCycle"></td>
                                    </tr>
                                    <tr>
                                        <td class="py-2 text-xs text-gray-600 font-medium">Price</td>
                                        <td class="py-2 text-right font-bold text-[#F7C548] text-2xl" id="summaryPrice"></td>
                                    </tr>
                                    <tr>
                                        <td class="py-2 text-xs text-gray-600 font-medium">Due Date</td>
                                        <td class="py-2 text-right text-xs font-bold text-gray-900" id="summaryDueDate"></td>
                                    </tr>
                                </tbody>
                            </table>

                            <div class="mt-4 pt-4 border-t border-gray-200">
                                <div class="flex items-center gap-2 text-xs text-gray-600">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                    <span id="nextBillingText">Next billing: 1 month from today</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="flex gap-3 flex-shrink-0">
                        <button onclick="window.history.back()" class="flex-1 px-4 py-2.5 border-2 border-gray-300 text-gray-700 font-semibold rounded-lg hover:bg-gray-50 transition-all duration-300 text-sm">
                            Cancel
                        </button>
                        <button id="saveBtn" onclick="saveChanges()" disabled class="flex-1 px-4 py-2.5 font-semibold rounded-lg transition-all duration-300 transform text-sm bg-gray-300 text-gray-500 cursor-not-allowed">
                            Save Changes
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        const plans = {
            bronze: { name: 'Bronze', monthlyPrice: 999, yearlyPrice: 10999 },
            silver: { name: 'Silver', monthlyPrice: 1499, yearlyPrice: 16499 },
            gold: { name: 'Gold', monthlyPrice: 2499, yearlyPrice: 27499 }
        };

        let selectedPlan = null;
        let billingCycle = 'monthly';

        function changeBillingCycle(cycle) {
            billingCycle = cycle;
            const monthlyBtn = document.getElementById('monthlyBtn');
            const yearlyBtn = document.getElementById('yearlyBtn');

            if (cycle === 'monthly') {
                monthlyBtn.classList.add('bg-[#F7C548]', 'text-[#252424]', 'shadow-md');
                monthlyBtn.classList.remove('text-gray-600', 'hover:text-gray-900');
                yearlyBtn.classList.remove('bg-[#F7C548]', 'text-[#252424]', 'shadow-md');
                yearlyBtn.classList.add('text-gray-600', 'hover:text-gray-900');
            } else {
                yearlyBtn.classList.add('bg-[#F7C548]', 'text-[#252424]', 'shadow-md');
                yearlyBtn.classList.remove('text-gray-600', 'hover:text-gray-900');
                monthlyBtn.classList.remove('bg-[#F7C548]', 'text-[#252424]', 'shadow-md');
                monthlyBtn.classList.add('text-gray-600', 'hover:text-gray-900');
            }

            updatePrices();
            if (selectedPlan) selectPlan(selectedPlan);
        }

        function updatePrices() {
            Object.keys(plans).forEach(planId => {
                const price = billingCycle === 'monthly' ? plans[planId].monthlyPrice : plans[planId].yearlyPrice;
                const card = document.getElementById(planId + '-card');
                const priceElement = card.querySelector('.plan-price');
                priceElement.textContent = price.toLocaleString();
            });
        }

        function selectPlan(planId) {
            selectedPlan = planId;
            const plan = plans[planId];
            const price = billingCycle === 'monthly' ? plan.monthlyPrice : plan.yearlyPrice;

            document.querySelectorAll('.plan-card').forEach(card => {
                card.classList.remove('border-[#F7C548]', 'shadow-xl');
                card.classList.add('border-gray-300');
                card.querySelector('.plan-check').classList.add('hidden');
            });

            const selectedCard = document.getElementById(planId + '-card');
            selectedCard.classList.remove('border-gray-300');
            selectedCard.classList.add('border-[#F7C548]', 'shadow-xl');
            selectedCard.querySelector('.plan-check').classList.remove('hidden');

            const today = new Date();
            const dueDate = new Date(today);
            if (billingCycle === 'monthly') {
                dueDate.setMonth(dueDate.getMonth() + 1);
            } else {
                dueDate.setFullYear(dueDate.getFullYear() + 1);
            }
            const formattedDate = dueDate.toISOString().split('T')[0];

            document.getElementById('summaryPlanName').textContent = plan.name;
            document.getElementById('summaryBillingCycle').textContent = billingCycle === 'monthly' ? 'Monthly' : 'Yearly';
            document.getElementById('summaryPrice').textContent = '₱' + price.toLocaleString();
            document.getElementById('summaryDueDate').textContent = formattedDate;
            document.getElementById('nextBillingText').textContent = 'Next billing: ' + (billingCycle === 'monthly' ? '1 month' : '12 months') + ' from today';

            document.getElementById('summaryContainer').classList.add('hidden');
            document.getElementById('summaryTable').classList.remove('hidden');
            document.getElementById('summaryTable').classList.add('flex');

            const saveBtn = document.getElementById('saveBtn');
            saveBtn.disabled = false;
            saveBtn.classList.remove('bg-gray-300', 'text-gray-500', 'cursor-not-allowed');
            saveBtn.classList.add('bg-gradient-to-r', 'from-[#F7C548]', 'to-[#e6b53a]', 'hover:from-[#e6b53a]', 'hover:to-[#F7C548]', 'text-[#252424]', 'shadow-lg', 'hover:shadow-xl', 'hover:scale-105');
        }

        function saveChanges() {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = "{{ route('members.update', $member->id) }}";

            const tokenInput = document.createElement('input');
            tokenInput.type = 'hidden';
            tokenInput.name = '_token';
            tokenInput.value = '{{ csrf_token() }}';
            form.appendChild(tokenInput);

            const methodInput = document.createElement('input');
            methodInput.type = 'hidden';
            methodInput.name = '_method';
            methodInput.value = 'PUT';
            form.appendChild(methodInput);

            const firstName = document.createElement('input');
            firstName.type = 'hidden'; firstName.name = 'first_name';
            firstName.value = document.getElementById('firstName').value;
            form.appendChild(firstName);

            const lastName = document.createElement('input');
            lastName.type = 'hidden'; lastName.name = 'last_name';
            lastName.value = document.getElementById('lastName').value;
            form.appendChild(lastName);

            const phone = document.createElement('input');
            phone.type = 'hidden'; phone.name = 'phone_number';
            phone.value = document.getElementById('phone').value;
            form.appendChild(phone);

            const email = document.createElement('input');
            email.type = 'hidden'; email.name = 'email';
            email.value = document.getElementById('email').value;
            form.appendChild(email);

            if (selectedPlan) {
                const planInput = document.createElement('input');
                planInput.type = 'hidden'; planInput.name = 'plan';
                planInput.value = plans[selectedPlan].name;
                form.appendChild(planInput);

                const dueDateInput = document.createElement('input');
                dueDateInput.type = 'hidden'; dueDateInput.name = 'due_date';
                dueDateInput.value = document.getElementById('summaryDueDate').textContent;
                form.appendChild(dueDateInput);

                const statusInput = document.createElement('input');
                statusInput.type = 'hidden'; statusInput.name = 'status';
                statusInput.value = 'Active';
                form.appendChild(statusInput);
            }

            document.body.appendChild(form);
            form.submit();
        }
    </script>
</body>
</html>