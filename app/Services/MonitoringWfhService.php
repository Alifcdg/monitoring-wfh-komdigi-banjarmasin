<?php

namespace App\Services;

use App\Models\PelaksanaanWfh;
use Illuminate\Database\Eloquent\Collection;

class MonitoringWfhService
{
    /**
     * Mengambil data pelaksanaan WFH berdasarkan rentang tanggal
     * dan pegawai (jika pegawaiId diberikan).
     */
    public function ambilDataWfh(
        string $tanggalMulai,
        string $tanggalSelesai,
        ?int $pegawaiId = null
    ): Collection {
        $query = PelaksanaanWfh::query()
            ->whereBetween('tanggal_wfh', [
                $tanggalMulai,
                $tanggalSelesai,
            ]);

        if ($pegawaiId !== null) {
            $query->where('pegawai_id', $pegawaiId);
        }

        return $query
            ->orderBy('tanggal_wfh')
            ->get();
    }

    /**
     * Menghitung ringkasan seluruh indikator monitoring.
     */
    public function hitungRingkasan(Collection $dataWfh): array
    {
        $totalJadwal = $dataWfh->count();

        $dataTerlaksana = $dataWfh->where(
            'status_pelaksanaan',
            'Terlaksana'
        );

        $totalHariWfh = $dataTerlaksana->count();

        $totalBbmHemat = 0;
        $totalEmisiBerkurang = 0;
        $totalAirHemat = 0;
        $totalListrikHemat = 0;

        $biayaBbm = 0;
        $biayaAir = 0;
        $biayaListrik = 0;

        $jumlahBbmValid = 0;
        $jumlahEmisiValid = 0;
        $jumlahAirValid = 0;
        $jumlahListrikValid = 0;

        $jumlahDataBbmTidakLengkap = 0;
        $jumlahDataEmisiTidakLengkap = 0;
        $jumlahDataAirTidakLengkap = 0;
        $jumlahDataListrikTidakLengkap = 0;

        $jumlahBiayaTidakLengkap = 0;
        $jumlahDataTidakLengkap = 0;

        foreach ($dataTerlaksana as $pelaksanaan) {
            $bbm = $pelaksanaan->estimasi_bbm_liter;
            $faktorEmisi = $pelaksanaan->faktor_emisi_kg_per_liter;
            $air = $pelaksanaan->estimasi_air_liter;
            $listrik = $pelaksanaan->estimasi_listrik_kwh;

            $hargaBbm = $pelaksanaan->harga_bbm_per_liter;
            $tarifAir = $pelaksanaan->tarif_air_per_m3;
            $tarifListrik = $pelaksanaan->tarif_listrik_per_kwh;

            $dataTidakLengkap = false;

            // Penghematan BBM.
            if ($bbm !== null && (float) $bbm >= 0) {
                $totalBbmHemat += (float) $bbm;
                $jumlahBbmValid++;

                if ($hargaBbm !== null && (float) $hargaBbm >= 0) {
                    $biayaBbm += (float) $bbm * (float) $hargaBbm;
                } else {
                    $jumlahBiayaTidakLengkap++;
                }
            } else {
                $jumlahDataBbmTidakLengkap++;
                $jumlahBiayaTidakLengkap++;
                $dataTidakLengkap = true;
            }

            // Pengurangan emisi.
            if (
                $bbm !== null &&
                $faktorEmisi !== null &&
                (float) $bbm >= 0 &&
                (float) $faktorEmisi > 0
            ) {
                $totalEmisiBerkurang +=
                    (float) $bbm * (float) $faktorEmisi;

                $jumlahEmisiValid++;
            } else {
                $jumlahDataEmisiTidakLengkap++;
                $dataTidakLengkap = true;
            }

            // Penghematan air.
            if ($air !== null && (float) $air >= 0) {
                $totalAirHemat += (float) $air;
                $jumlahAirValid++;

                if ($tarifAir !== null && (float) $tarifAir >= 0) {
                    $biayaAir +=
                        ((float) $air / 1000) * (float) $tarifAir;
                } else {
                    $jumlahBiayaTidakLengkap++;
                }
            } else {
                $jumlahDataAirTidakLengkap++;
                $jumlahBiayaTidakLengkap++;
            }

            // Penghematan listrik.
            if ($listrik !== null && (float) $listrik >= 0) {
                $totalListrikHemat += (float) $listrik;
                $jumlahListrikValid++;

                if (
                    $tarifListrik !== null &&
                    (float) $tarifListrik >= 0
                ) {
                    $biayaListrik +=
                        (float) $listrik * (float) $tarifListrik;
                } else {
                    $jumlahBiayaTidakLengkap++;
                }
            } else {
                $jumlahDataListrikTidakLengkap++;
                $jumlahBiayaTidakLengkap++;
            }

            if ($dataTidakLengkap) {
                $jumlahDataTidakLengkap++;
            }
        }

        // Total biaya hanya tersedia jika seluruh komponen biaya lengkap.
        $totalPenghematanBiaya = (
            $totalHariWfh > 0 &&
            $jumlahBiayaTidakLengkap === 0
        )
            ? $biayaBbm + $biayaAir + $biayaListrik
            : null;

        $kepatuhan = $totalJadwal > 0
            ? ($totalHariWfh / $totalJadwal) * 100
            : 0;

        return [
            'total_hari_wfh' => $totalHariWfh,
            'total_jadwal_wfh' => $totalJadwal,

            'total_penghematan_bbm_liter' =>
                $jumlahBbmValid > 0
                    ? round($totalBbmHemat, 3)
                    : ($totalHariWfh > 0 ? 0 : null),

            'total_pengurangan_emisi_kg' =>
                $jumlahEmisiValid > 0
                    ? round($totalEmisiBerkurang, 3)
                    : ($totalHariWfh > 0 ? 0 : null),

            'total_penghematan_air_liter' =>
                $jumlahAirValid > 0
                    ? round($totalAirHemat, 2)
                    : null,
    
            'total_penghematan_listrik_kwh' =>
                $jumlahListrikValid > 0
                    ? round($totalListrikHemat, 2)
                    : null,

            'total_penghematan_biaya_rupiah' =>
                $totalPenghematanBiaya !== null
                    ? round($totalPenghematanBiaya, 2)
                    : null,

            'persentase_kepatuhan_wfh' =>
                round($kepatuhan, 2),

            'jumlah_data_bbm_valid' => $jumlahBbmValid,
            'jumlah_data_emisi_valid' => $jumlahEmisiValid,
            'jumlah_data_air_valid' => $jumlahAirValid,
            'jumlah_data_listrik_valid' => $jumlahListrikValid,

            'jumlah_data_bbm_tidak_lengkap' =>
                $jumlahDataBbmTidakLengkap,

            'jumlah_data_emisi_tidak_lengkap' =>
                $jumlahDataEmisiTidakLengkap,

            'jumlah_data_air_tidak_lengkap' =>
                $jumlahDataAirTidakLengkap,

            'jumlah_data_listrik_tidak_lengkap' =>
                $jumlahDataListrikTidakLengkap,

            'jumlah_data_tidak_lengkap' =>
                $jumlahDataTidakLengkap,

            'jumlah_biaya_tidak_lengkap' =>
                $jumlahBiayaTidakLengkap,
        ];
    }

    /**
     * Menghitung tren efisiensi berdasarkan snapshot.
     *
     * Mingguan: dikelompokkan per tanggal.
     * Bulanan: dikelompokkan per minggu dalam bulan.
     */
    public function hitungTrenEfisiensi(
        Collection $dataWfh,
        string $periode = 'harian'
    ): array {
        $dataTerlaksana = $dataWfh->where(
            'status_pelaksanaan',
            'Terlaksana'
        );

        return $dataTerlaksana
            ->groupBy(function ($item) use ($periode) {
                $tanggal = $item->tanggal_wfh;

                if ($periode === 'mingguan') {
                    return 'Minggu ke-' . (int) ceil($tanggal->day / 7);
                }

                return $tanggal->format('Y-m-d');
            })
            ->map(function ($items, $label) {
                $bbm = 0;
                $emisi = 0;
                $air = 0;
                $listrik = 0;

                $biayaBbm = 0;
                $biayaAir = 0;
                $biayaListrik = 0;

                $jumlahBbmValid = 0;
                $jumlahEmisiValid = 0;
                $jumlahAirValid = 0;
                $jumlahListrikValid = 0;

                $jumlahBiayaTidakLengkap = 0;

                foreach ($items as $item) {
                    $nilaiBbm = $item->estimasi_bbm_liter;
                    $faktorEmisi = $item->faktor_emisi_kg_per_liter;

                    $nilaiAir = $item->estimasi_air_liter;
                    $nilaiListrik = $item->estimasi_listrik_kwh;

                    $hargaBbm = $item->harga_bbm_per_liter;
                    $tarifAir = $item->tarif_air_per_m3;
                    $tarifListrik = $item->tarif_listrik_per_kwh;

                    // BBM.
                    if ($nilaiBbm !== null && (float) $nilaiBbm >= 0) {
                        $bbm += (float) $nilaiBbm;
                        $jumlahBbmValid++;

                        if ($hargaBbm !== null && (float) $hargaBbm >= 0) {
                            $biayaBbm += (float) $nilaiBbm * (float) $hargaBbm;
                        } else {
                            $jumlahBiayaTidakLengkap++;
                        }
                    } else {
                        $jumlahBiayaTidakLengkap++;
                    }

                    // Emisi.
                    if (
                        $nilaiBbm !== null &&
                        $faktorEmisi !== null &&
                        (float) $nilaiBbm >= 0 &&
                        (float) $faktorEmisi > 0
                    ) {
                        $emisi += (float) $nilaiBbm * (float) $faktorEmisi;
                        $jumlahEmisiValid++;
                    }

                    // Air.
                    if ($nilaiAir !== null && (float) $nilaiAir >= 0) {
                        $air += (float) $nilaiAir;
                        $jumlahAirValid++;

                        if ($tarifAir !== null && (float) $tarifAir >= 0) {
                            $biayaAir += ((float) $nilaiAir / 1000) * (float) $tarifAir;
                        } else {
                            $jumlahBiayaTidakLengkap++;
                        }
                    } else {
                        $jumlahBiayaTidakLengkap++;
                    }

                    // Listrik.
                    if ($nilaiListrik !== null && (float) $nilaiListrik >= 0) {
                        $listrik += (float) $nilaiListrik;
                        $jumlahListrikValid++;

                        if ($tarifListrik !== null && (float) $tarifListrik >= 0) {
                            $biayaListrik += (float) $nilaiListrik * (float) $tarifListrik;
                        } else {
                            $jumlahBiayaTidakLengkap++;
                        }
                    } else {
                        $jumlahBiayaTidakLengkap++;
                    }
                }

                $biayaLengkap = $jumlahBiayaTidakLengkap === 0;

                return [
                    'label' => $label,
                    'jumlah_hari_wfh' => $items->count(),

                    'bbm_liter' => $jumlahBbmValid > 0
                        ? round($bbm, 3)
                        : null,

                    'emisi_kg' => $jumlahEmisiValid > 0
                        ? round($emisi, 3)
                        : null,

                    'air_liter' => $jumlahAirValid > 0
                        ? round($air, 2)
                        : null,

                    'listrik_kwh' => $jumlahListrikValid > 0
                        ? round($listrik, 2)
                        : null,

                    'biaya_rupiah' => $biayaLengkap
                        ? round($biayaBbm + $biayaAir + $biayaListrik, 2)
                        : null,

                    'jumlah_bbm_valid' => $jumlahBbmValid,
                    'jumlah_emisi_valid' => $jumlahEmisiValid,
                    'jumlah_air_valid' => $jumlahAirValid,
                    'jumlah_listrik_valid' => $jumlahListrikValid,
                    'jumlah_biaya_tidak_lengkap' => $jumlahBiayaTidakLengkap,
                ];
            })
            ->values()
            ->all();
    }
}
