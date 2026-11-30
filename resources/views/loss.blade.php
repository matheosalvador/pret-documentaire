<script src="https://cdn.tailwindcss.com"></script>
<div class="min-h-screen bg-gray-50/50 py-12 px-4 sm:px-6 lg:px-8 flex items-center justify-center">
    <div class="max-w-md w-full bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden">

        <!-- En-tête -->
        <div class="bg-gradient-to-r from-blue-600 to-indigo-600 px-8 py-6 text-white">
            <h2 class="text-2xl font-bold tracking-tight">Loss Report</h2>
            <p class="text-blue-100 text-sm mt-1">Fill in the information below to report the loss</p>
        </div>

        <!-- Formulaire -->
        <form method="POST" action="{{ route('loan.loss') }}" class="p-8 space-y-5">
            @csrf

            <!-- Loan Concern -->
            <div>
                <label for="loan_concern" class="block text-sm font-medium text-gray-700 mb-1">Loan Concern</label>
                <input id="loan_concern" type="text" name="loan_concern" value="{{ old('loan_concern') }}" required autofocus
                       placeholder="e.g., The Great Gatsby"
                       class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600 transition-all text-sm outline-none bg-gray-50/30 @error('loan_concern') border-red-500 @enderror">
                @error('loan_concern')
                    <p class="mt-1.5 text-xs text-red-600 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <!-- Reason -->
            <div>
                <label for="reason" class="block text-sm font-medium text-gray-700 mb-1">Reason</label>
                <textarea id="reason" name="reason" rows="4" required
                          placeholder="e.g., Lost during transportation"
                          class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600 transition-all text-sm outline-none bg-gray-50/30 @error('reason') border-red-500 @enderror">{{ old('reason') }}</textarea>
                @error('reason')
                    <p class="mt-1.5 text-xs text-red-600 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <!-- Report Date -->
            <div>
                <label for="report_date" class="block text-sm font-medium text-gray-700 mb-1">Report Date</label>
                <input id="report_date" type="date" name="report_date" value="{{ old('report_date') }}" required
                       class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600 transition-all text-sm outline-none bg-gray-50/30 text-gray-700 @error('report_date') border-red-500 @enderror">
                <!-- autofilled date with today's date -->
                <script>
                    document.getElementById('report_date').value = new Date().toISOString().split('T')[0];
                </script>
                @error('report_date')
                    <p class="mt-1.5 text-xs text-red-600 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <!-- Submit Button -->
            <div class="pt-2">
                <button type="submit"
                        class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-4 rounded-lg shadow-md hover:shadow-lg transition-all duration-200 active:scale-[0.99]">
                    Report the Loss
                </button>
            </div>
        </form>
    </div>
</div>
