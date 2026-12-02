<script src="https://cdn.tailwindcss.com"></script>
<div class="min-h-screen bg-gray-50/50 py-12 px-4 sm:px-6 lg:px-8 flex items-center justify-center">
    <div class="max-w-md w-full bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden">

        <!-- En-tête -->
        <div class="bg-gradient-to-r from-blue-600 to-indigo-600 px-8 py-6 text-white">
            <h2 class="text-2xl font-bold tracking-tight">Return Loan</h2>
            <p class="text-blue-100 text-sm mt-1">Fill in the information below to record the loan return</p>
        </div>

        <!-- Formulaire -->
        <form method="POST" action="{{ route('loan.return') }}" class="p-8 space-y-5">
            @csrf

            <!-- Borrower -->
            <div>
                <label for="borrower" class="block text-sm font-medium text-gray-700 mb-1">Borrower</label>
                <select id="borrower" name="borrower" required
                        class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600 transition-all text-sm outline-none bg-gray-50/30 @error('borrower') border-red-500 @enderror">
                    <option value="">Select a member</option>
                    @foreach ($adherents as $adherent)
                        <option value="{{ $adherent['name'] }}" {{ old('borrower') == $adherent['name'] ? 'selected' : '' }}>
                            {{ $adherent['name'] }} — {{ $adherent['email'] }}
                        </option>
                    @endforeach
                </select>
                @error('borrower')
                    <p class="mt-1.5 text-xs text-red-600 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <!-- Loan Active -->
            <div>
                <label for="loan_active" class="block text-sm font-medium text-gray-700 mb-1">Loan</label>
                <select id="loan_active" name="loan_active" required autofocus
                        class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600 transition-all text-sm outline-none bg-gray-50/30 @error('loan_active') border-red-500 @enderror">
                    <option value="">Select an active loan</option>
                    @foreach ($prets as $pret)
                        <option value="{{ $pret['id'] }}" data-borrower="{{ $pret['borrower'] }}" {{ old('loan_active') == $pret['id'] ? 'selected' : '' }}>
                            #{{ $pret['id'] }} — {{ $pret['document_title'] }}, prêté le {{ $pret['loan_date'] }}
                        </option>
                    @endforeach
                </select>
                @error('loan_active')
                    <p class="mt-1.5 text-xs text-red-600 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <script>
                (function () {
                    const borrowerSelect = document.getElementById('borrower');
                    const loanSelect = document.getElementById('loan_active');

                    function filterLoans() {
                        const selectedBorrower = borrowerSelect.value;

                        loanSelect.querySelectorAll('option[data-borrower]').forEach(function (option) {
                            const match = selectedBorrower === '' || option.dataset.borrower === selectedBorrower;
                            option.hidden = !match;
                            option.disabled = !match;
                        });

                        const selectedOption = loanSelect.selectedOptions[0];
                        if (selectedOption && selectedOption.hidden) {
                            loanSelect.value = '';
                        }
                    }

                    borrowerSelect.addEventListener('change', filterLoans);
                    // Réapplique le filtrage au chargement (cas old('borrower') après échec de validation)
                    filterLoans();
                })();
            </script>

            <!-- Loan Date & Health Status -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="return_date" class="block text-sm font-medium text-gray-700 mb-1">Return Date</label>
                    <input id="return_date" type="date" name="return_date" value="{{ old('return_date') }}" readonly required
                           class="w-full px-3 py-2.5 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600 transition-all text-sm outline-none bg-gray-50/30 text-gray-700 cursor-not-allowed @error('return_date') border-red-500 @enderror">
                    <!-- autofilled date with today's date, not editable -->
                    <script>
                        (function () {
                            const input = document.getElementById('return_date');
                            input.value = new Date().toISOString().split('T')[0];

                            input.addEventListener('change', function () {
                                input.value = new Date().toISOString().split('T')[0];
                            });
                        })();
                    </script>
                    @error('return_date')
                        <p class="mt-1.5 text-xs text-red-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>
                <!-- Health Status -->
                <div>
                    <label for="health_status" class="block text-sm font-medium text-gray-700 mb-1">Health Status</label>
                    <select id="health_status" name="health_status" required
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600
                            transition-all text-sm outline-none bg-gray-50/30 text-gray-700 @error('health_status') border-red-500 @enderror">
                        <option value="">Select health status</option>
                        <option value="good" {{ old('health_status') == 'good' ? 'selected' : '' }}>Good</option>
                        <option value="damaged" {{ old('health_status') == 'damaged' ? 'selected' : '' }}>Damaged</option>
                    </select>
                    @error('health_status')
                        <p class="mt-1.5 text-xs text-red-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>
            </div>



            <!-- Submit Button -->
            <div class="pt-2">
                <button type="submit"
                        class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-4 rounded-lg shadow-md hover:shadow-lg transition-all duration-200 active:scale-[0.99]">
                    Record the Return
                </button>
            </div>
        </form>
    </div>
</div>
