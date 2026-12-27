<x-filament-widgets::widget>
    <x-filament::section heading="Jadwal sepi 7 hari ke depan" icon="heroicon-o-sparkles" description="Dihitung dari penjualan 28 hari terakhir, tanpa AI.">
        {{-- CSS panel tidak memuat kelas Tailwind bebas --}}
        <style>
            .sepi { display: flex; flex-wrap: wrap; align-items: flex-end; gap: 1rem 2.5rem; }
            .sepi dt, .sepi-redup { font-size: .875rem; opacity: .7; }
            .sepi dd { font-size: 1.5rem; font-weight: 600; line-height: 1.3; }
            .sepi-tombol { margin-inline-start: auto; }
            .sepi-redup { margin-top: .75rem; }
        </style>

        @if ($shows === null)
            <p>Jadwal sepi belum bisa dihitung. Periksa pengaturan agen di server.</p>
        @elseif ($shows === 0)
            <p>Tidak ada jadwal sepi yang perlu promo.</p>
        @else
            <dl class="sepi">
                <div><dt>Perlu promo</dt><dd>{{ $shows }} jadwal</dd></div>
                <div><dt>Belum terisi</dt><dd>{{ number_format($emptySeats, 0, ',', '.') }} kursi</dd></div>
                <div><dt>Nilainya di harga normal</dt><dd>Rp{{ number_format($value, 0, ',', '.') }}</dd></div>
                <div class="sepi-tombol">
                    <x-filament::button tag="a" icon="heroicon-o-sparkles" :href="\App\Filament\Pages\Assistant::getUrl(['contoh' => 1])">Minta Asisten</x-filament::button>
                </div>
            </dl>
        @endif

        @if ($handled ?? 0)
            <p class="sepi-redup">{{ $handled }} jadwal sepi lain sudah punya promo atau usulan.</p>
        @endif
    </x-filament::section>
</x-filament-widgets::widget>
