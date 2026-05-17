@extends('layouts.app')

@section('content')
    <div class="space-y-6">
        <section class="rounded-3xl bg-white px-6 py-6 shadow-sm ring-1 ring-slate-200 dark:bg-slate-950 dark:ring-slate-800">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                <div>
                    <p class="text-sm uppercase tracking-[0.3em] text-slate-500 dark:text-slate-400">Dashboard</p>
                    <h1 class="mt-2 text-3xl font-semibold text-slate-900 dark:text-white">Facebook Leads</h1>
                </div>
                <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                    <a href="{{ route('dashboard.export') }}{{ request()->query() ? '?' . http_build_query(request()->query()) : '' }}" class="inline-flex items-center justify-center rounded-xl bg-slate-900 px-5 py-3 text-sm font-semibold text-white transition hover:bg-slate-700">Export CSV</a>
                    <a href="{{ route('settings') }}" class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-5 py-3 text-sm font-semibold text-slate-900 transition hover:border-slate-400 hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100 dark:hover:border-slate-500">Settings</a>
                </div>
            </div>
        </section>

        <section class="grid gap-6 lg:grid-cols-[1.45fr_0.55fr]">
            <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200 dark:bg-slate-950 dark:ring-slate-800">
                <form method="GET" action="{{ route('dashboard') }}" class="space-y-5">
                    <div class="grid gap-4 md:grid-cols-3">
                        <div>
                            <label class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300">Search</label>
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Name, email, phone, campaign" class="mt-1 block w-full rounded-xl border border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 outline-none transition focus:border-slate-900 focus:ring-2 focus:ring-slate-200 dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100 dark:focus:border-slate-300 dark:focus:ring-slate-800" />
                        </div>
                        <div>
                            <label class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300">Status</label>
                            <select name="status" class="mt-1 block w-full rounded-xl border border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 outline-none transition focus:border-slate-900 focus:ring-2 focus:ring-slate-200 dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100 dark:focus:border-slate-300 dark:focus:ring-slate-800">
                                @foreach($statusOptions as $key => $label)
                                    <option value="{{ $key }}" @selected(request('status') === $key)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300">Date range</label>
                            <div class="grid gap-3 sm:grid-cols-2">
                                <input type="date" name="from" value="{{ request('from') }}" class="mt-1 block w-full rounded-xl border border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 outline-none transition focus:border-slate-900 focus:ring-2 focus:ring-slate-200 dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100 dark:focus:border-slate-300 dark:focus:ring-slate-800" />
                                <input type="date" name="to" value="{{ request('to') }}" class="mt-1 block w-full rounded-xl border border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 outline-none transition focus:border-slate-900 focus:ring-2 focus:ring-slate-200 dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100 dark:focus:border-slate-300 dark:focus:ring-slate-800" />
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                        <p class="text-sm text-slate-600 dark:text-slate-400">Showing {{ $leads->total() }} lead(s).</p>
                        <div class="flex flex-wrap gap-3">
                            <button type="submit" class="rounded-xl bg-slate-900 px-5 py-3 text-sm font-semibold text-white transition hover:bg-slate-700">Apply</button>
                            <a href="{{ route('dashboard') }}" class="rounded-xl border border-slate-300 bg-white px-5 py-3 text-sm font-semibold text-slate-900 transition hover:border-slate-400 hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100 dark:hover:border-slate-500">Reset</a>
                        </div>
                    </div>
                </form>
            </div>

            <div class="space-y-5">
                <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200 dark:bg-slate-950 dark:ring-slate-800">
                    <p class="text-sm text-slate-500 dark:text-slate-400">Total Leads</p>
                    <p class="mt-3 text-3xl font-semibold text-slate-900 dark:text-white">{{ number_format($leads->total()) }}</p>
                </div>
                <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200 dark:bg-slate-950 dark:ring-slate-800">
                    <p class="text-sm text-slate-500 dark:text-slate-400">App name</p>
                    <p class="mt-3 text-lg font-semibold text-slate-900 dark:text-white">{{ config('app.name') }}</p>
                </div>
            </div>
        </section>

        <section class="overflow-hidden rounded-3xl bg-white shadow-sm ring-1 ring-slate-200 dark:bg-slate-950 dark:ring-slate-800">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-left text-sm dark:divide-slate-800">
                    <thead class="bg-slate-50 text-slate-700 dark:bg-slate-900 dark:text-slate-200">
                        <tr>
                            <th class="px-5 py-4 font-semibold uppercase tracking-wide">Lead ID</th>
                            <th class="px-5 py-4 font-semibold uppercase tracking-wide">Name</th>
                            <th class="px-5 py-4 font-semibold uppercase tracking-wide">Email</th>
                            <th class="px-5 py-4 font-semibold uppercase tracking-wide">Phone</th>
                            <th class="px-5 py-4 font-semibold uppercase tracking-wide">Status</th>
                            <th class="px-5 py-4 font-semibold uppercase tracking-wide">Created</th>
                            <th class="px-5 py-4 font-semibold uppercase tracking-wide">Campaign</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 bg-white dark:divide-slate-800 dark:bg-slate-950">
                        @forelse($leads as $lead)
                            <tr class="hover:bg-slate-50 dark:hover:bg-slate-900/80">
                                <td class="px-5 py-4 font-medium text-slate-900 dark:text-slate-100">{{ $lead->fb_lead_id }}</td>
                                <td class="px-5 py-4 text-slate-600 dark:text-slate-300">{{ $lead->full_name ?? '—' }}</td>
                                <td class="px-5 py-4 text-slate-600 dark:text-slate-300">{{ $lead->email ?? '—' }}</td>
                                <td class="px-5 py-4 text-slate-600 dark:text-slate-300">{{ $lead->phone_number ?? '—' }}</td>
                                <td class="px-5 py-4 lowercase text-slate-700 dark:text-slate-200">{{ $lead->lead_status ?? 'unknown' }}</td>
                                <td class="px-5 py-4 text-slate-600 dark:text-slate-300">{{ optional($lead->created_time)->format('Y-m-d H:i') }}</td>
                                <td class="px-5 py-4 text-slate-600 dark:text-slate-300">{{ $lead->campaign_name ?? '—' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-5 py-10 text-center text-slate-500 dark:text-slate-400">কোনও লিড পাওয়া যায়নি।</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="border-t border-slate-200 bg-slate-50 px-5 py-4 text-sm text-slate-600 dark:border-slate-800 dark:bg-slate-950/90 dark:text-slate-300">
                {{ $leads->links() }}
            </div>
        </section>
    </div>
@endsection
