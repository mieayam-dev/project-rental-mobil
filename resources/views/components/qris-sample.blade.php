<div class="qris-sample-card">
    <div class="qris-sample-header">
        <img src="{{ asset('assets/pembayaran/qris.svg') }}" alt="QRIS" width="84" height="24" decoding="async">
        <span class="qris-sample-tag">Sampel Demo</span>
    </div>

    <div class="qris-sample-merchant">
        <strong>{{ config('rental.business_name', 'Rental Mobil') }} Indonesia</strong>
        <span>NMID: ID1020000000000 (Non-Aktif)</span>
    </div>

    <div class="qris-matrix-wrap" aria-label="Ilustrasi QRIS sampel tidak aktif">
        {{-- Decorative non-scannable QR pattern (no valid Reed-Solomon / finder quiet-zone compliance) --}}
        <svg class="qris-matrix-svg" viewBox="0 0 210 210" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Kode QR sampel tidak dapat dipindai">
            <rect width="210" height="210" rx="8" fill="#FFFFFF"/>
            {{-- Top-left decorative corner (non-standard rounded style) --}}
            <rect x="14" y="14" width="46" height="46" rx="8" stroke="#1F1F1F" stroke-width="7"/>
            <rect x="27" y="27" width="20" height="20" rx="4" fill="#1F1F1F"/>
            {{-- Top-right decorative corner --}}
            <rect x="150" y="14" width="46" height="46" rx="8" stroke="#1F1F1F" stroke-width="7"/>
            <rect x="163" y="27" width="20" height="20" rx="4" fill="#1F1F1F"/>
            {{-- Bottom-left decorative corner --}}
            <rect x="14" y="150" width="46" height="46" rx="8" stroke="#1F1F1F" stroke-width="7"/>
            <rect x="27" y="163" width="20" height="20" rx="4" fill="#1F1F1F"/>

            {{-- Decorative dummy modules (intentionally non-decodable) --}}
            <g fill="#242424">
                <rect x="74" y="14" width="10" height="10" rx="2"/>
                <rect x="94" y="14" width="10" height="10" rx="2"/>
                <rect x="114" y="14" width="20" height="10" rx="2"/>
                <rect x="74" y="32" width="20" height="10" rx="2"/>
                <rect x="104" y="32" width="10" height="10" rx="2"/>
                <rect x="124" y="32" width="10" height="10" rx="2"/>
                <rect x="84" y="50" width="10" height="10" rx="2"/>
                <rect x="104" y="50" width="20" height="10" rx="2"/>

                <rect x="14" y="74" width="10" height="20" rx="2"/>
                <rect x="34" y="74" width="20" height="10" rx="2"/>
                <rect x="14" y="104" width="20" height="10" rx="2"/>
                <rect x="44" y="94" width="10" height="20" rx="2"/>
                <rect x="14" y="124" width="10" height="12" rx="2"/>
                <rect x="34" y="124" width="20" height="10" rx="2"/>

                <rect x="150" y="74" width="10" height="10" rx="2"/>
                <rect x="170" y="74" width="26" height="10" rx="2"/>
                <rect x="150" y="94" width="20" height="10" rx="2"/>
                <rect x="180" y="94" width="16" height="20" rx="2"/>
                <rect x="150" y="114" width="10" height="20" rx="2"/>
                <rect x="170" y="124" width="26" height="10" rx="2"/>

                <rect x="74" y="150" width="20" height="10" rx="2"/>
                <rect x="104" y="150" width="10" height="20" rx="2"/>
                <rect x="124" y="150" width="10" height="10" rx="2"/>
                <rect x="144" y="150" width="22" height="10" rx="2"/>
                <rect x="176" y="150" width="20" height="10" rx="2"/>

                <rect x="74" y="170" width="10" height="26" rx="2"/>
                <rect x="94" y="176" width="20" height="10" rx="2"/>
                <rect x="124" y="170" width="20" height="10" rx="2"/>
                <rect x="154" y="170" width="12" height="26" rx="2"/>
                <rect x="176" y="170" width="20" height="12" rx="2"/>
                <rect x="94" y="186" width="10" height="10" rx="2"/>
                <rect x="114" y="186" width="28" height="10" rx="2"/>
                <rect x="176" y="186" width="10" height="10" rx="2"/>
            </g>

            {{-- Center non-scannable stamp overlay --}}
            <rect x="58" y="76" width="94" height="58" rx="8" fill="#FAF5EB" stroke="#DFB160" stroke-width="2.5"/>
            <text x="105" y="102" text-anchor="middle" fill="#242424" font-family="Poppins, Arial, sans-serif" font-weight="700" font-size="13" letter-spacing="0.8">SAMPEL</text>
            <text x="105" y="119" text-anchor="middle" fill="#996515" font-family="Poppins, Arial, sans-serif" font-weight="600" font-size="9.5" letter-spacing="0.4">TIDAK AKTIF</text>
        </svg>
    </div>

    <div class="qris-sample-foot">
        Kode QRIS sampel hanya untuk tampilan demo dan tidak dapat dipindai.
    </div>
</div>
