<?php

namespace Database\Seeders;

use App\Models\Memiliki;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class BerkasContohSeeder extends Seeder
{
    public function run(): void
    {
        $disk = Storage::disk('local');

        Memiliki::query()
            ->whereNotNull('UploadFilePath')
            ->get()
            ->each(function ($m) use ($disk) {
                $path = $m->UploadFilePath;

                // Tulis jika belum ada, atau jika berkasnya PDF palsu kecil dari seeder lama.
                // Berkas asli (di atas 400 byte) tidak disentuh.
                if (! $disk->exists($path) || $disk->size($path) < 400) {
                    $disk->put($path, $this->buatPdf('Berkas contoh: '.($m->NamaFile ?? $path)));
                }
            });
    }

    private function buatPdf(string $teks): string
    {
        $teks = addcslashes($teks, '()\\');
        $stream = "BT /F1 16 Tf 30 150 Td ({$teks}) Tj ET";

        $objects = [
            '<</Type/Catalog/Pages 2 0 R>>',
            '<</Type/Pages/Kids[3 0 R]/Count 1>>',
            '<</Type/Page/Parent 2 0 R/MediaBox[0 0 500 300]/Contents 4 0 R/Resources<</Font<</F1 5 0 R>>>>>>',
            '<</Length '.strlen($stream)."\n>>\nstream\n{$stream}\nendstream",
            '<</Type/Font/Subtype/Type1/BaseFont/Helvetica>>',
        ];

        $pdf = "%PDF-1.4\n";
        $offsets = [];

        foreach ($objects as $i => $obj) {
            $offsets[] = strlen($pdf);
            $pdf .= ($i + 1)." 0 obj\n{$obj}\nendobj\n";
        }

        $xref = strlen($pdf);
        $jumlah = count($objects) + 1;

        $pdf .= "xref\n0 {$jumlah}\n0000000000 65535 f \n";
        foreach ($offsets as $offset) {
            $pdf .= sprintf("%010d 00000 n \n", $offset);
        }
        $pdf .= "trailer\n<</Size {$jumlah}/Root 1 0 R>>\nstartxref\n{$xref}\n%%EOF";

        return $pdf;
    }
}