{{-- Made-up claims. Amounts are in pesewas. --}}
@php
    $claims = collect([
        ['2025-01-05', 1077, 'Full blood count', 'Basic', 12000],
        ['2025-01-22', 1042, 'Consultation, GP', 'Basic', 8000],
        ['2025-02-11', 1119, 'Eye test', 'Plus', 15050],
        ['2025-03-14', 1042, 'Paracetamol 500 mg', 'Basic', 4500],
        ['2025-04-02', 1103, 'Dental cleaning', 'Plus', 26000],
        ['2025-05-19', 1088, 'Malaria rapid test', 'Basic', 6000],
        ['2025-06-30', 1119, 'Chest X-ray', 'Plus', 31075],
        ['2025-07-11', 1103, 'Consultation, GP', 'Plus', 8000],
        ['2025-08-08', 1077, 'Amoxicillin 250 mg', 'Basic', 3825],
        ['2025-09-02', 1042, 'Full blood count', 'Plus', 12000],
        ['2025-10-01', 1088, 'Paracetamol 500 mg', 'Basic', 4500],
        ['2025-11-17', 1119, 'Physiotherapy', 'Plus', 18090],
    ])->map(fn ($claim, $id) => ['id' => $id, ...array_combine(['date', 'member', 'item', 'plan', 'amount'], $claim)]);
@endphp

<div x-data="claimsTable(@js($claims))">
    <div class="flex flex-wrap items-center justify-between gap-x-6 gap-y-3 rounded-t-xl bg-panel p-4 text-paper">
        <div role="group" aria-label="Plan" class="flex gap-2">
            @foreach (['All', 'Basic', 'Plus'] as $plan)
                <button type="button" class="pill" @click="plan = '{{ $plan }}'" aria-pressed="{{ $loop->first ? 'true' : 'false' }}"
                    :aria-pressed="plan === '{{ $plan }}'">{{ $plan }}</button>
            @endforeach
        </div>
        <p class="text-[17px]" role="status">
            <span x-text="rows.length">{{ $claims->count() }}</span> claims, total
            <b class="number font-semibold" x-text="total">{{ number_format($claims->sum('amount') / 100, 2) }}</b>
        </p>
    </div>
    <div class="data-table rounded-t-none" tabindex="0">
        <table>
            <thead>
                <tr>
                    <th scope="col" :aria-sort="sorted('date')"><button type="button" class="font-semibold" @click="sortBy('date')">Date <x-sort-arrow column="date" /></button></th>
                    <th scope="col">Member</th>
                    <th scope="col">Item</th>
                    <th scope="col">Plan</th>
                    <th scope="col" class="text-right" :aria-sort="sorted('amount')"><button type="button" class="font-semibold" @click="sortBy('amount')"><x-sort-arrow column="amount" /> Amount</button></th>
                </tr>
            </thead>
            <tbody>
                <template x-for="claim in rows" :key="claim.id">
                    <tr>
                        <td class="number text-base" x-text="claim.date"></td>
                        <td class="number text-base" x-text="claim.member"></td>
                        <td x-text="claim.item"></td>
                        <td x-text="claim.plan"></td>
                        <td class="number text-right text-base" x-text="money(claim.amount)"></td>
                    </tr>
                </template>
            </tbody>
        </table>
    </div>
</div>
