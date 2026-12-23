<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kartu QR · {{ $shopName }}</title>
    @vite(['resources/css/app.css'])
    <style>
        @page { size: A4; margin: 12mm; }
        .qr svg { width: 100%; height: 100%; display: block; }
        .qr svg .dark { fill: #1f1a17; }
        @media print { .no-print { display: none !important; } body { background: #fff; } }
    </style>
</head>
<body class="bg-latte text-espresso font-sans">
    <div class="no-print mx-auto flex max-w-[186mm] items-center justify-between gap-4 py-6">
        <p class="text-sm text-mocha">{{ $cards->count() }} kartu. Simpan sebagai PDF lewat dialog cetak, lalu uji scan dengan beberapa HP sebelum dipasang.</p>
        <button onclick="window.print()" class="shrink-0 rounded-full bg-espresso px-5 py-2.5 text-sm font-semibold text-oat">Cetak / simpan PDF</button>
    </div>

    <main class="mx-auto grid max-w-[186mm] grid-cols-3 gap-[6mm] pb-10 print:pb-0">
        @foreach ($cards as $card)
            <article class="flex h-[88mm] break-inside-avoid flex-col items-center justify-between rounded-[5mm] border border-crema bg-oat px-[5mm] py-[6mm] text-center">
                <header>
                    <p class="font-display text-[19px] font-extrabold leading-none tracking-[-0.04em]">{{ $shopName }}</p>
                    <p class="mt-1 text-[11px] text-mocha">{{ $cta }}</p>
                </header>

                <div class="relative rounded-[3mm] bg-white p-[2mm]">
                    <div class="qr size-[40mm]" role="img" aria-label="QR {{ $card['table']->label }} {{ $card['table']->name }}">{!! $card['svg'] !!}</div>
                    {{-- Logo maks ±20% lebar QR, dengan latar putih supaya tetap terbaca. --}}
                    <div class="absolute top-1/2 left-1/2 flex size-[9mm] -translate-x-1/2 -translate-y-1/2 items-center justify-center rounded-[2mm] bg-white">
                        <div class="flex size-[7.5mm] items-center justify-center rounded-[1.6mm] bg-espresso font-display text-[17px] font-extrabold leading-none text-oat">c<span class="ml-px inline-block size-[1.4mm] self-end mb-[1.6mm] rounded-full bg-accent"></span></div>
                    </div>
                </div>

                <footer class="leading-none">
                    <p class="text-[12px] text-mocha">{{ $card['table']->label }}</p>
                    <p class="mt-1 font-display text-[30px] font-extrabold tracking-[-0.03em]">{{ $card['table']->name }}</p>
                </footer>
            </article>
        @endforeach
    </main>
</body>
</html>
