<?php

namespace App\Http\Controllers;

use App\Models\PhieuYeuCau;
use App\Models\TepDinhKem;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class TepDinhKemPhieuController extends Controller
{
    public function download(PhieuYeuCau $ticket, TepDinhKem $attachment): StreamedResponse
    {
        $this->authorize('download', $attachment);
        abort_unless($attachment->phieu_yeu_cau_id === $ticket->id, 404);

        abort_unless(Storage::disk($attachment->disk)->exists($attachment->duong_dan), 404, 'Tệp không còn tồn tại.');

        return Storage::disk($attachment->disk)->download($attachment->duong_dan, $attachment->ten_goc);
    }
}
