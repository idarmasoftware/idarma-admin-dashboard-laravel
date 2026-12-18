@extends('app.layouts.index')

@section('content')

<div
    x-data="{
        gempa: null,
        loading: false,
        error: '',
        async getGempa() {
            this.loading = true;
            this.error = '';
            try {
                const res = await axios.get('/ajax/gempa');
                this.gempa = res.data?.Infogempa?.gempa ?? res.data?.data ?? null;
            } catch (err) {
                this.error = err.response?.data?.message ?? 'Gagal mengambil data gempa.';
            } finally {
                this.loading = false;
            }
        }
    }"
    class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm"
>
    <button
        type="button"
        @click="getGempa()"
        :disabled="loading"
        class="inline-flex items-center gap-2 rounded-lg bg-slate-900 px-4 py-2 text-sm font-medium text-white transition hover:bg-slate-800 disabled:cursor-not-allowed disabled:opacity-50"
    >
        <span x-show="!loading">Get Data Gempa</span>
        <span x-show="loading">Mengambil data...</span>
    </button>

    <p x-show="error" x-text="error" class="mt-3 text-xs font-medium text-rose-600"></p>

    <div x-show="gempa" class="mt-3 space-y-1 rounded-lg bg-slate-50 p-3 text-sm text-slate-800">
        <p><span class="font-semibold">Wilayah:</span> <span x-text="gempa?.Wilayah ?? '-'"></span></p>
        <p><span class="font-semibold">Magnitudo:</span> <span x-text="gempa?.Magnitude ?? '-'"></span></p>
        <p><span class="font-semibold">Kedalaman:</span> <span x-text="gempa?.Kedalaman ?? '-'"></span></p>
        <p><span class="font-semibold">Waktu:</span> <span x-text="gempa?.Tanggal ? `${gempa.Tanggal} ${gempa.Jam ?? ''}` : '-'"></span></p>
    </div>
</div>

@endsection
