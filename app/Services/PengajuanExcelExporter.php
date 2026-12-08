<?php

namespace App\Services;

use App\Models\AppSetting;
use App\Models\Pengajuan;
use Illuminate\Support\Collection;
use RuntimeException;
use ZipArchive;

class PengajuanExcelExporter
{
    /**
     * Menghasilkan file Excel (.xlsx) rekap riwayat pengajuan fit-to-1-page-wide Landscape.
     *
     * @param  Collection<int, Pengajuan>  $pengajuans
     * @param  array<string, string>  $filters
     */
    public function generateTempFile(Collection $pengajuans, array $filters = []): string
    {
        if (! class_exists(ZipArchive::class)) {
            throw new RuntimeException('Ekstensi PHP ZipArchive diperlukan untuk ekspor Excel (.xlsx).');
        }

        $tempPath = tempnam(sys_get_temp_dir(), 'simrt_req_xlsx_');
        if ($tempPath === false) {
            throw new RuntimeException('Gagal membuat file sementara untuk ekspor Excel.');
        }

        $zip = new ZipArchive;
        if ($zip->open($tempPath, ZipArchive::OVERWRITE) !== true) {
            throw new RuntimeException('Gagal membuka arsip Excel (.xlsx).');
        }

        $zip->addFromString('[Content_Types].xml', $this->contentTypesXml());
        $zip->addFromString('_rels/.rels', $this->rootRelsXml());
        $zip->addFromString('xl/workbook.xml', $this->workbookXml());
        $zip->addFromString('xl/_rels/workbook.xml.rels', $this->workbookRelsXml());
        $zip->addFromString('xl/styles.xml', $this->stylesXml());
        $zip->addFromString('xl/worksheets/sheet1.xml', $this->sheetXml($pengajuans, $filters));

        $zip->close();

        return $tempPath;
    }

    /**
     * @param  Collection<int, Pengajuan>  $pengajuans
     * @param  array<string, string>  $filters
     */
    private function sheetXml(Collection $pengajuans, array $filters): string
    {
        $headers = [
            'No',
            'Kode Tiket',
            'Tanggal',
            'Jenis Pengajuan',
            'Pemohon',
            'Ruangan / Unit',
            'Nama Barang',
            'Diajukan',
            'Disetujui',
            'Status',
            'Keterangan Pemohon',
            'Catatan Admin RT',
        ];

        $colWidths = [5, 16, 12, 22, 18, 24, 28, 11, 11, 13, 28, 28];

        $parts = [];
        if (filled($filters['status'] ?? null)) {
            $parts[] = 'Status: '.$filters['status'];
        }
        if (filled($filters['jenis'] ?? null)) {
            $parts[] = 'Jenis: '.$filters['jenis'];
        }
        if (filled($filters['dari'] ?? null) || filled($filters['sampai'] ?? null)) {
            $parts[] = 'Periode: '.($filters['dari'] ?: 'Awal').' s/d '.($filters['sampai'] ?: 'Sekarang');
        }
        $filterInfo = $parts ? implode('  |  ', $parts) : 'Semua Riwayat Pengajuan';

        $instansi = strtoupper(AppSetting::institutionName());

        $colsXml = '<cols>';
        foreach ($colWidths as $idx => $w) {
            $c = $idx + 1;
            $colsXml .= '<col min="'.$c.'" max="'.$c.'" width="'.$w.'" customWidth="1"/>';
        }
        $colsXml .= '</cols>';

        $rowsXml = '';
        $rowsXml .= '<row r="1" ht="30" customHeight="1">'
            .$this->inlineStrCell('A1', 'REKAP PENGAJUAN BARANG & ADUAN KERUSAKAN (SIM-RT) — '.$instansi, 1)
            .'</row>';
        $rowsXml .= '<row r="2" ht="20" customHeight="1">'
            .$this->inlineStrCell('A2', 'Dicetak: '.now()->translatedFormat('d F Y, H:i').' WIB   •   '.$filterInfo.'   •   Total: '.$pengajuans->count().' tiket', 2)
            .'</row>';
        $rowsXml .= '<row r="3" ht="8" customHeight="1"/>';

        $rowsXml .= '<row r="4" ht="26" customHeight="1">';
        foreach ($headers as $ci => $title) {
            $rowsXml .= $this->inlineStrCell($this->colLetter($ci).'4', $title, 3);
        }
        $rowsXml .= '</row>';

        $rowNum = 5;
        foreach ($pengajuans as $index => $item) {
            $isAlt = ($index % 2) === 1;
            $textStyle = $isAlt ? 5 : 4;
            $centerStyle = $isAlt ? 7 : 6;
            $statusStyle = match ($item->status) {
                Pengajuan::STATUS_SELESAI => 8,
                Pengajuan::STATUS_MENUNGGU => 9,
                Pengajuan::STATUS_DITOLAK => 10,
                Pengajuan::STATUS_DISETUJUI => 11,
                default => $centerStyle,
            };

            $ket = trim((string) ($item->keterangan ?? ''));
            $cat = trim((string) ($item->catatan_admin ?? ''));
            $maxLines = max(1, (int) ceil(max(strlen($ket), strlen($cat), strlen($item->nama_barang)) / 26));
            $rowHeight = min(76, max(22, $maxLines * 15 + 8));

            $rowsXml .= '<row r="'.$rowNum.'" ht="'.$rowHeight.'" customHeight="1">';
            $rowsXml .= $this->numberCell('A'.$rowNum, $index + 1, $centerStyle);
            $rowsXml .= $this->inlineStrCell('B'.$rowNum, $item->kode_tiket, $centerStyle);
            $rowsXml .= $this->inlineStrCell('C'.$rowNum, $item->tanggal_pengajuan?->format('d/m/Y') ?? '-', $centerStyle);
            $rowsXml .= $this->inlineStrCell('D'.$rowNum, $item->jenis_pengajuan, $centerStyle);
            $rowsXml .= $this->inlineStrCell('E'.$rowNum, $item->pemohon?->name ?? '-', $textStyle);
            $rowsXml .= $this->inlineStrCell('F'.$rowNum, $item->lokasi_ruangan, $textStyle);
            $rowsXml .= $this->inlineStrCell('G'.$rowNum, $item->nama_barang, $textStyle);
            $rowsXml .= $this->inlineStrCell('H'.$rowNum, $item->jumlah.' '.$item->satuan, $centerStyle);
            $rowsXml .= $this->inlineStrCell('I'.$rowNum, $item->jumlah_disetujui !== null ? ($item->jumlah_disetujui.' '.$item->satuan) : '-', $centerStyle);
            $rowsXml .= $this->inlineStrCell('J'.$rowNum, $item->status, $statusStyle);
            $rowsXml .= $this->inlineStrCell('K'.$rowNum, $ket !== '' ? $ket : '-', $textStyle);
            $rowsXml .= $this->inlineStrCell('L'.$rowNum, $cat !== '' ? $cat : '-', $textStyle);
            $rowsXml .= '</row>';

            $rowNum++;
        }

        $lastDataRow = max(4, $rowNum - 1);

        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            .'<sheetPr><pageSetUpPr fitToPage="1"/></sheetPr>'
            .'<sheetViews><sheetView workbookViewId="0"><pane ySplit="4" topLeftCell="A5" activePane="bottomLeft" state="frozen"/></sheetView></sheetViews>'
            .'<sheetFormatPr defaultRowHeight="20"/>'
            .$colsXml
            .'<sheetData>'.$rowsXml.'</sheetData>'
            .'<autoFilter ref="A4:L'.$lastDataRow.'"/>'
            .'<mergeCells count="2">'
            .'<mergeCell ref="A1:L1"/>'
            .'<mergeCell ref="A2:L2"/>'
            .'</mergeCells>'
            .'<printOptions horizontalCentered="1"/>'
            .'<pageMargins left="0.25" right="0.25" top="0.35" bottom="0.35" header="0.15" footer="0.15"/>'
            .'<pageSetup orientation="landscape" paperSize="9" fitToWidth="1" fitToHeight="0"/>'
            .'</worksheet>';
    }

    private function inlineStrCell(string $ref, string $value, int $styleIndex): string
    {
        $escaped = htmlspecialchars($value, ENT_XML1 | ENT_QUOTES, 'UTF-8');

        return '<c r="'.$ref.'" t="inlineStr" s="'.$styleIndex.'"><is><t xml:space="preserve">'.$escaped.'</t></is></c>';
    }

    private function numberCell(string $ref, int|float $value, int $styleIndex): string
    {
        return '<c r="'.$ref.'" s="'.$styleIndex.'"><v>'.$value.'</v></c>';
    }

    private function colLetter(int $index): string
    {
        return chr(65 + $index);
    }

    private function stylesXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            .'<fonts count="8">'
                .'<font><sz val="10"/><color rgb="FF0F172A"/><name val="Calibri"/></font>'
                .'<font><b/><sz val="13"/><color rgb="FFFFFFFF"/><name val="Calibri"/></font>'
                .'<font><i/><sz val="9"/><color rgb="FF475569"/><name val="Calibri"/></font>'
                .'<font><b/><sz val="10"/><color rgb="FFFFFFFF"/><name val="Calibri"/></font>'
                .'<font><b/><sz val="10"/><color rgb="FF15803D"/><name val="Calibri"/></font>'
                .'<font><b/><sz val="10"/><color rgb="FFB45309"/><name val="Calibri"/></font>'
                .'<font><b/><sz val="10"/><color rgb="FFB91C1C"/><name val="Calibri"/></font>'
                .'<font><b/><sz val="10"/><color rgb="FF1D4ED8"/><name val="Calibri"/></font>'
            .'</fonts>'
            .'<fills count="10">'
                .'<fill><patternFill patternType="none"/></fill>'
                .'<fill><patternFill patternType="gray125"/></fill>'
                .'<fill><patternFill patternType="solid"><fgColor rgb="FF0F766E"/></patternFill></fill>'
                .'<fill><patternFill patternType="solid"><fgColor rgb="FFF0FDFA"/></patternFill></fill>'
                .'<fill><patternFill patternType="solid"><fgColor rgb="FF1E293B"/></patternFill></fill>'
                .'<fill><patternFill patternType="solid"><fgColor rgb="FFF8FAFC"/></patternFill></fill>'
                .'<fill><patternFill patternType="solid"><fgColor rgb="FFDCFCE7"/></patternFill></fill>'
                .'<fill><patternFill patternType="solid"><fgColor rgb="FFFEF3C7"/></patternFill></fill>'
                .'<fill><patternFill patternType="solid"><fgColor rgb="FFFEE2E2"/></patternFill></fill>'
                .'<fill><patternFill patternType="solid"><fgColor rgb="FFDBEAFE"/></patternFill></fill>'
            .'</fills>'
            .'<borders count="2">'
                .'<border><left/><right/><top/><bottom/><diagonal/></border>'
                .'<border>'
                    .'<left style="thin"><color rgb="FFCBD5E1"/></left>'
                    .'<right style="thin"><color rgb="FFCBD5E1"/></right>'
                    .'<top style="thin"><color rgb="FFCBD5E1"/></top>'
                    .'<bottom style="thin"><color rgb="FFCBD5E1"/></bottom>'
                    .'<diagonal/>'
                .'</border>'
            .'</borders>'
            .'<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            .'<cellXfs count="12">'
                .'<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'
                .'<xf numFmtId="0" fontId="1" fillId="2" borderId="0" xfId="0" applyFont="1" applyFill="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
                .'<xf numFmtId="0" fontId="2" fillId="3" borderId="0" xfId="0" applyFont="1" applyFill="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
                .'<xf numFmtId="0" fontId="3" fillId="4" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center" wrapText="1"/></xf>'
                .'<xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyFont="1" applyBorder="1" applyAlignment="1"><alignment horizontal="left" vertical="center" wrapText="1"/></xf>'
                .'<xf numFmtId="0" fontId="0" fillId="5" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="left" vertical="center" wrapText="1"/></xf>'
                .'<xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyFont="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center" wrapText="1"/></xf>'
                .'<xf numFmtId="0" fontId="0" fillId="5" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center" wrapText="1"/></xf>'
                .'<xf numFmtId="0" fontId="4" fillId="6" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
                .'<xf numFmtId="0" fontId="5" fillId="7" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
                .'<xf numFmtId="0" fontId="6" fillId="8" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
                .'<xf numFmtId="0" fontId="7" fillId="9" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            .'</cellXfs>'
            .'</styleSheet>';
    }

    private function contentTypesXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            .'<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            .'<Default Extension="xml" ContentType="application/xml"/>'
            .'<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            .'<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
            .'<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
            .'</Types>';
    }

    private function rootRelsXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            .'<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            .'</Relationships>';
    }

    private function workbookXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            .'<sheets><sheet name="Rekap Pengajuan RT" sheetId="1" r:id="rId1"/></sheets>'
            .'<definedNames>'
            .'<definedName name="_xlnm.Print_Titles" localSheetId="0">\'Rekap Pengajuan RT\'!$1:$4</definedName>'
            .'</definedNames>'
            .'</workbook>';
    }

    private function workbookRelsXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            .'<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
            .'<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
            .'</Relationships>';
    }
}
