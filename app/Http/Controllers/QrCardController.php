<?php

namespace App\Http\Controllers;

use App\Models\CafeTable;
use App\Models\Setting;
use chillerlan\QRCode\Common\EccLevel;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;
use Illuminate\Http\Request;

/** Halaman cetak kartu QR (A4, 3×3). PDF dibuat lewat "Print → Save as PDF" di browser. */
class QrCardController extends Controller
{
    public function __invoke(Request $request)
    {
        abort_unless($request->user()?->canAccessPanel(filament()->getPanel('admin')), 403);

        $ids = array_filter(array_map('intval', explode(',', (string) $request->query('ids'))));
        $tables = CafeTable::query()
            ->where('is_active', true)
            ->when($ids, fn ($q) => $q->whereIn('id', $ids))
            ->orderByRaw("type = 'general' desc")->orderBy('label')->orderBy('name')
            ->get();

        // ECC level H (tahan ±30% tertutup) karena ada logo di tengah QR.
        $qr = new QRCode(new QROptions([
            'eccLevel' => EccLevel::H,
            'outputBase64' => false,
            'svgAddXmlHeader' => false,
            'drawLightModules' => false,
        ]));

        return view('qr.cards', [
            'cards' => $tables->map(fn (CafeTable $t) => [
                'table' => $t,
                'svg' => $qr->render(url('/t/'.$t->qr_token)),
            ]),
            'shopName' => Setting::get('shop_name'),
            'cta' => Setting::get('qr_cta'),
        ]);
    }
}
