@extends('layouts.app')

@section('content')
    <div class="mx-auto max-w-3xl">
        <div class="overflow-hidden rounded-3xl bg-white shadow-sm ring-1 ring-slate-200 dark:bg-slate-950 dark:ring-slate-800">
            <div class="px-6 py-8 sm:px-10">
                <div class="mb-8">
                    <p class="text-sm uppercase tracking-[0.3em] text-slate-500 dark:text-slate-400">Configuration</p>
                    <h1 class="mt-2 text-3xl font-semibold text-slate-900 dark:text-white">Environment Settings</h1>
                    <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">এখান থেকে আপনার ফেসবুক সেটিংস আপডেট করুন।</p>
                </div>

                <form method="POST" action="{{ route('settings.save') }}" class="space-y-6">
                    @csrf

                    <div class="grid gap-6">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300">FACEBOOK_PAGE_ACCESS_TOKEN</label>
                            <textarea name="FACEBOOK_PAGE_ACCESS_TOKEN" rows="3" class="mt-2 block w-full rounded-xl border border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 outline-none transition focus:border-slate-900 focus:ring-2 focus:ring-slate-200 dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100 dark:focus:border-slate-300 dark:focus:ring-slate-800">{{ old('FACEBOOK_PAGE_ACCESS_TOKEN', $config['FACEBOOK_PAGE_ACCESS_TOKEN']) }}</textarea>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300">FACEBOOK_VERIFY_TOKEN</label>
                            <input name="FACEBOOK_VERIFY_TOKEN" type="text" value="{{ old('FACEBOOK_VERIFY_TOKEN', $config['FACEBOOK_VERIFY_TOKEN']) }}" class="mt-2 block w-full rounded-xl border border-slate-300 bg-slate-50 px-4 py-3 text-slate-900 outline-none transition focus:border-slate-900 focus:ring-2 focus:ring-slate-200 dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100 dark:focus:border-slate-300 dark:focus:ring-slate-800" />
                        </div>
                    </div>

                    <div class="flex flex-col gap-3 sm:flex-row sm:justify-between sm:items-center">
                        <p class="text-sm text-slate-600 dark:text-slate-300">আপনার আপডেট করা ডাটাগুলি `.env` ফাইলে লেখা হবে।</p>
                        <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-slate-900 px-6 py-3 text-sm font-semibold text-white transition hover:bg-slate-700">Save Settings</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
