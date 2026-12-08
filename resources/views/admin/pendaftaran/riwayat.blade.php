@extends('layouts.admin')

@section('title', 'Riwayat Pesanan Selesai')
@section('page-title', 'Riwayat Pesanan Selesai')

@section('content')
<div class="space-y-6">

    <!-- Filter Pencarian Ringkas -->
    <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-sm">
        <form action="{{ route('admin.pendaftaran.riwayat') }}" method="GET" class="flex flex-col sm:flex-row items-stretch sm:items-end gap-3">
            <div class="flex-1">
                <label class="block text-xs font-bold text-slate-600 mb-1">Cari Riwayat Pesanan Selesai</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="No. Pendaftaran / No. Antrean / Nama Pasien / No. WA" class="w-full bg-slate-50 border border-slate-300 rounded-xl px-3.5 py-2.5 text-xs focus:ring-2 focus:ring-emerald-500">
            </div>
            <div class="flex items-center gap-2">
                <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2.5 px-5 rounded-xl text-xs transition">
                    <i class="fa-solid fa-magnifying-glass mr-1"></i> Cari
                </button>
                <a href="{{ route('admin.pendaftaran.riwayat') }}" class="bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold py-2.5 px-3.5 rounded-xl text-xs transition" title="Reset Pencarian">
                    <i class="fa-solid fa-rotate-left"></i>
                </a>
            </div>
        </form>
    </div>

    <!-- Tabel Riwayat Selesai -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-slate-100 flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <span class="w-8 h-8 rounded-xl bg-teal-100 text-teal-700 flex items-center justify-center text-sm">
                    <i class="fa-solid fa-circle-check"></i>
                </span>
                <div>
                    <h3 class="font-bold text-slate-900 text-sm">Daftar Pesanan & Tindakan yang Sudah Selesai</h3>
                    <p class="text-[11px] text-slate-500">Otomatis tercatat ketika antrean beralih ke pasien berikutnya atau ditandai selesai</p>
                </div>
            </div>
            <span class="text-xs font-semibold text-teal-700 bg-teal-50 border border-teal-200 px-3 py-1 rounded-full">
                {{ $pendaftarans->total() }} selesai
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-500 uppercase text-[11px] font-bold tracking-wide border-b border-slate-100">
                    <tr>
                        <th class="py-3.5 px-4 whitespace-nowrap">No. Reg &amp; Antrean</th>
                        <th class="py-3.5 px-4 whitespace-nowrap">Data Pasien</th>
                        <th class="py-3.5 px-4 whitespace-nowrap">Wali / No. WA</th>
                        <th class="py-3.5 px-4 whitespace-nowrap">Paket &amp; Biaya</th>
                        <th class="py-3.5 px-4 whitespace-nowrap">Tanggal Tindakan</th>
                        <th class="py-3.5 px-4 whitespace-nowrap">Status</th>
                        <th class="py-3.5 px-4 text-center whitespace-nowrap">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                    @forelse($pendaftarans as $item)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="py-3.5 px-4 whitespace-nowrap align-top">
                                <span class="font-mono font-bold text-slate-900 block">{{ $item->no_pendaftaran }}</span>
                                <span class="inline-flex items-center justify-center font-mono font-black text-teal-900 bg-teal-50 border border-teal-200 px-2 py-0.5 rounded-md text-[11px] mt-1">
                                    {{ $item->no_antrean ?? '-' }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 align-top">
                                <span class="font-bold text-slate-900 text-[13px] block whitespace-nowrap">{{ $item->nama_anak }}</span>
                                <div class="flex flex-wrap items-center gap-1.5 mt-1.5 text-[11px] font-semibold text-slate-600">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md bg-slate-100 text-slate-700 whitespace-nowrap">
                                        Usia: {{ $item->formatted_usia_singkat }}
                                    </span>
                                    @if($item->berat_badan)
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-md bg-slate-100 text-slate-700 whitespace-nowrap">
                                            BB: {{ $item->berat_badan }} kg
                                        </span>
                                    @endif
                                    @if($item->tinggi_badan)
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-md bg-slate-100 text-slate-700 whitespace-nowrap">
                                            TB: {{ $item->tinggi_badan }} cm
                                        </span>
                                    @endif
                                </div>
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap align-top">
                                <span class="font-semibold text-slate-800 block">{{ $item->nama_orang_tua }}</span>
                                <span class="text-[11px] text-slate-500 font-mono block mt-0.5">{{ $item->no_whatsapp }}</span>
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap align-top">
                                <span class="font-bold text-slate-900 block">{{ $item->paketSunat->nama_paket ?? '-' }}</span>
                                <span class="text-[11px] font-semibold text-emerald-700 block mt-0.5">{{ $item->formatted_biaya }}</span>
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap align-top">
                                <span class="font-bold text-slate-800 block">{{ $item->tanggal_tindakan->translatedFormat('d M Y') }}</span>
                                <span class="text-[11px] text-slate-500 block mt-0.5">{{ $item->sesi_waktu }}</span>
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap align-top">
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold bg-teal-50 text-teal-700 border border-teal-200">
                                    <i class="fa-solid fa-circle-check"></i> Selesai
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-center whitespace-nowrap align-top">
                                <a href="{{ route('admin.pendaftaran.show', $item->id) }}" class="inline-flex items-center gap-1.5 bg-slate-100 hover:bg-emerald-600 hover:text-white text-slate-700 px-3 py-1.5 rounded-xl text-xs font-bold transition">
                                    <i class="fa-solid fa-eye"></i> Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-10 text-center text-slate-400">Belum ada riwayat pesanan yang selesai.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($pendaftarans->hasPages())
            <div class="p-5 border-t border-slate-100">
                {{ $pendaftarans->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
