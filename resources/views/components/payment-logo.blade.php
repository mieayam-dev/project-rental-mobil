@props(['code' => 'bca'])

<span class="payment-logo-badge payment-logo--{{ $code }}" aria-hidden="true">
@switch($code)
    @case('bca')
        <img src="{{ asset('assets/pembayaran/bca.svg') }}" alt="" width="60" height="22" decoding="async">
        @break
    @case('mandiri')
        <img src="{{ asset('assets/pembayaran/mandiri.svg') }}" alt="" width="64" height="22" decoding="async">
        @break
    @case('bri')
        <img src="{{ asset('assets/pembayaran/bri.svg') }}" alt="" width="58" height="22" decoding="async">
        @break
    @case('ewallet')
        <span class="ewallet-logo-trio">
            <img src="{{ asset('assets/pembayaran/dana.svg') }}" alt="" width="30" height="10" decoding="async">
            <img src="{{ asset('assets/pembayaran/ovo.svg') }}" alt="" width="24" height="10" decoding="async">
            <img src="{{ asset('assets/pembayaran/gopay.svg') }}" alt="" width="34" height="10" decoding="async">
        </span>
        @break
    @case('qris')
        <img src="{{ asset('assets/pembayaran/qris.svg') }}" alt="" width="60" height="22" decoding="async">
        @break
    @default
        <svg viewBox="0 0 64 26" fill="none" xmlns="http://www.w3.org/2000/svg">
            <rect x="6" y="5" width="20" height="16" rx="2.5" stroke="#1F6D3D" stroke-width="1.7"/>
            <circle cx="16" cy="13" r="3.2" stroke="#1F6D3D" stroke-width="1.5"/>
            <text x="31" y="17.2" fill="#1F6D3D" font-family="Poppins, Arial, sans-serif" font-weight="700" font-size="11.5" letter-spacing="0.3">COD</text>
        </svg>
@endswitch
</span>
