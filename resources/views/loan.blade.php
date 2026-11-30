<script src="https://cdn.tailwindcss.com"></script>
<div class="min-h-screen bg-gray-50/50 py-12 px-4 sm:px-6 lg:px-8 flex items-center justify-center">
    <div class="max-w-md w-full bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden">

        <!-- En-tête -->
        <div class="bg-gradient-to-r from-blue-600 to-indigo-600 px-8 py-6 text-white">
            <h2 class="text-2xl font-bold tracking-tight">Loan Record</h2>
            <p class="text-blue-100 text-sm mt-1">Fill in the information below to record the loan</p>
        </div>

        <!-- Formulaire -->
        <form method="POST" action="{{ route('loan.store') }}" class="p-8 space-y-5">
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

            <!-- Document Title -->
            <div>
                <label for="document_title" class="block text-sm font-medium text-gray-700 mb-1">Document Title</label>
                <select id="document_title" name="document_title" required autofocus
                        class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600 transition-all text-sm outline-none bg-gray-50/30 @error('document_title') border-red-500 @enderror">
                    <option value="">Select a document</option>
                    @foreach ($documents as $document)
                        @continue($document['health'] === 'damaged')
                        <option value="{{ $document['name'] }}" {{ old('document_title') == $document['name'] ? 'selected' : '' }}>
                            {{ $document['name'] }} — {{ $document['author'] }})
                        </option>
                    @endforeach
                </select>
                @error('document_title')
                    <p class="mt-1.5 text-xs text-red-600 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <!-- Loan Date -->
            <div>
                <label for="loan_date" class="block text-sm font-medium text-gray-700 mb-1">Loan Date</label>
                <input id="loan_date" type="date" name="loan_date" value="{{ old('loan_date') }}" readonly required
                       class="w-full px-3 py-2.5 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600 transition-all text-sm outline-none bg-gray-50/30 text-gray-700 cursor-not-allowed @error('loan_date') border-red-500 @enderror">
                <!-- autofilled date with today's date, not editable -->
                <script>
                    (function () {
                        const input = document.getElementById('loan_date');
                        input.value = new Date().toISOString().split('T')[0];

                        input.addEventListener('change', function () {
                            input.value = new Date().toISOString().split('T')[0];
                        });
                    })();
                </script>
                @error('loan_date')
                    <p class="mt-1.5 text-xs text-red-600 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <!-- Submit Button -->
            <div class="pt-2">
                <button type="submit"
                        class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-4 rounded-lg shadow-md hover:shadow-lg transition-all duration-200 active:scale-[0.99]">
                    Record the Loan
                </button>
            </div>
        </form>
    </div>
</div>
