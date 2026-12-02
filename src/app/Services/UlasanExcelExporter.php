<?php

namespace App\Services;

use App\Models\Ulasan;
use RuntimeException;
use ZipArchive;

class UlasanExcelExporter
{
    public function konten(): string
    {
        $baris = $this->baris();
        $path = tempnam(sys_get_temp_dir(), 'ulasan-xlsx-');

        if ($path === false) {
            throw new RuntimeException('Berkas sementara Excel tidak dapat dibuat.');
        }

        $zip = new ZipArchive;

        if ($zip->open($path, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new RuntimeException('Berkas Excel tidak dapat dibuat.');
        }

        $zip->addFromString('[Content_Types].xml', $this->contentTypes());
        $zip->addFromString('_rels/.rels', $this->relsUtama());
        $zip->addFromString('xl/workbook.xml', $this->workbook());
        $zip->addFromString('xl/_rels/workbook.xml.rels', $this->relsWorkbook());
        $zip->addFromString('xl/styles.xml', $this->styles());
        $zip->addFromString('xl/worksheets/sheet1.xml', $this->worksheet($baris));

        if (! $zip->close()) {
            throw new RuntimeException('Berkas Excel tidak dapat diselesaikan.');
        }

        $konten = file_get_contents($path);

        if (is_file($path)) {
            unlink($path);
        }

        if ($konten === false) {
            throw new RuntimeException('Berkas Excel tidak dapat dibaca.');
        }

        return $konten;
    }

    /**
     * @return array<int, array<int, string|int>>
     */
    private function baris(): array
    {
        $ulasans = Ulasan::query()
            ->with(['antrian.layanan', 'antrian.pendaftar'])
            ->oldest('created_at')
            ->oldest('id')
            ->get();

        $baris = [$this->header()];
        $nomor = 1;

        foreach ($ulasans as $ulasan) {
            $baris[] = [
                $nomor++,
                $ulasan->created_at?->format('d/m/Y H:i') ?? '',
                $ulasan->antrian?->nomor_tampil ?? '',
                $ulasan->antrian?->layanan?->nama ?? '',
                $ulasan->antrian?->pendaftar?->nama_samar ?? '',
                $ulasan->rating,
                $ulasan->komentar ?? '',
            ];
        }

        return $baris;
    }

    /**
     * @return array<int, string>
     */
    private function header(): array
    {
        return [
            __('admin.dashboard.review_export_headers.number'),
            __('admin.dashboard.review_export_headers.date'),
            __('admin.dashboard.review_export_headers.queue'),
            __('admin.dashboard.review_export_headers.service'),
            __('admin.dashboard.review_export_headers.name'),
            __('admin.dashboard.review_export_headers.rating'),
            __('admin.dashboard.review_export_headers.comment'),
        ];
    }

    /**
     * @param  array<int, array<int, string|int>>  $baris
     */
    private function worksheet(array $baris): string
    {
        $jumlahBaris = max(1, count($baris));
        $referensiTerakhir = 'G'.$jumlahBaris;

        $xml = $this->xmlPembuka();
        $xml .= '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">';
        $xml .= '<dimension ref="A1:'.$referensiTerakhir.'"/>';
        $xml .= '<sheetViews><sheetView tabSelected="1" workbookViewId="0"><pane ySplit="1" topLeftCell="A2" activePane="bottomLeft" state="frozen"/></sheetView></sheetViews>';
        $xml .= '<sheetFormatPr defaultRowHeight="15"/>';
        $xml .= '<cols>';
        $xml .= '<col min="1" max="1" width="6" customWidth="1"/>';
        $xml .= '<col min="2" max="2" width="18" customWidth="1"/>';
        $xml .= '<col min="3" max="3" width="16" customWidth="1"/>';
        $xml .= '<col min="4" max="4" width="32" customWidth="1"/>';
        $xml .= '<col min="5" max="5" width="26" customWidth="1"/>';
        $xml .= '<col min="6" max="6" width="9" customWidth="1"/>';
        $xml .= '<col min="7" max="7" width="60" customWidth="1"/>';
        $xml .= '</cols>';
        $xml .= '<sheetData>';

        foreach ($baris as $indeksBaris => $barisData) {
            $nomorBaris = $indeksBaris + 1;
            $xml .= $nomorBaris === 1
                ? '<row r="1" ht="24" customHeight="1">'
                : '<row r="'.$nomorBaris.'">';

            foreach ($barisData as $indeksKolom => $nilai) {
                $referensi = $this->namaKolom($indeksKolom).$nomorBaris;
                $gaya = $nomorBaris === 1 ? 1 : ($indeksKolom === 6 ? 2 : 0);
                $atributGaya = $gaya > 0 ? ' s="'.$gaya.'"' : '';

                if (is_int($nilai)) {
                    $xml .= '<c r="'.$referensi.'"'.$atributGaya.'><v>'.$nilai.'</v></c>';

                    continue;
                }

                $xml .= '<c r="'.$referensi.'" t="inlineStr"'.$atributGaya.'><is><t xml:space="preserve">'.$this->teksXml($nilai).'</t></is></c>';
            }

            $xml .= '</row>';
        }

        $xml .= '</sheetData>';
        $xml .= '<autoFilter ref="A1:'.$referensiTerakhir.'"/>';
        $xml .= '</worksheet>';

        return $xml;
    }

    private function contentTypes(): string
    {
        return $this->xmlPembuka()
            .'<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            .'<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            .'<Default Extension="xml" ContentType="application/xml"/>'
            .'<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            .'<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
            .'<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
            .'</Types>';
    }

    private function relsUtama(): string
    {
        return $this->xmlPembuka()
            .'<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            .'<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            .'</Relationships>';
    }

    private function workbook(): string
    {
        $namaSheet = $this->teksXml(__('admin.dashboard.review_export_sheet'));

        return $this->xmlPembuka()
            .'<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            .'<sheets><sheet name="'.$namaSheet.'" sheetId="1" r:id="rId1"/></sheets>'
            .'</workbook>';
    }

    private function relsWorkbook(): string
    {
        return $this->xmlPembuka()
            .'<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            .'<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
            .'<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
            .'</Relationships>';
    }

    private function styles(): string
    {
        return $this->xmlPembuka()
            .'<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            .'<fonts count="2">'
            .'<font><sz val="11"/><name val="Calibri"/><family val="2"/></font>'
            .'<font><b/><sz val="11"/><color rgb="FFFFFFFF"/><name val="Calibri"/><family val="2"/></font>'
            .'</fonts>'
            .'<fills count="3">'
            .'<fill><patternFill patternType="none"/></fill>'
            .'<fill><patternFill patternType="gray125"/></fill>'
            .'<fill><patternFill patternType="solid"><fgColor rgb="FF173A5E"/><bgColor indexed="64"/></patternFill></fill>'
            .'</fills>'
            .'<borders count="1"><border><left/><right/><top/><bottom/><diagonal/></border></borders>'
            .'<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            .'<cellXfs count="3">'
            .'<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'
            .'<xf numFmtId="0" fontId="1" fillId="2" borderId="0" xfId="0" applyFont="1" applyFill="1" applyAlignment="1"><alignment vertical="center"/></xf>'
            .'<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0" applyAlignment="1"><alignment wrapText="1" vertical="top"/></xf>'
            .'</cellXfs>'
            .'<cellStyles count="1"><cellStyle name="Normal" xfId="0" builtinId="0"/></cellStyles>'
            .'</styleSheet>';
    }

    private function namaKolom(int $indeks): string
    {
        $nama = '';
        $indeks++;

        while ($indeks > 0) {
            $sisa = ($indeks - 1) % 26;
            $nama = chr(65 + $sisa).$nama;
            $indeks = intdiv($indeks - 1, 26);
        }

        return $nama;
    }

    private function teksXml(string $nilai): string
    {
        $bersih = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/', '', $nilai) ?? $nilai;

        return htmlspecialchars($bersih, ENT_QUOTES | ENT_XML1, 'UTF-8');
    }

    private function xmlPembuka(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>';
    }
}
