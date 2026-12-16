<?php

namespace App\Services;

use App\Models\PelaksanaanWfh;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class PelaksanaanWfhService
{
    protected PerhitunganWfhService $perhitunganService;

    public function __construct(
        PerhitunganWfhService $perhitunganService
    ) {
        $this->perhitunganService = $perhitunganService;
    }

    /**
     * Mengonfirmasi pelaksanaan WFH sebagai Terlaksana.
     */
    public function konfirmasi(
        int $id,
        $pegawai,
        $user,
        string $statusPelaksanaan
    ): PelaksanaanWfh {
        return DB::transaction(function () use (
            $id,
            $pegawai,
            $user,
            $statusPelaksanaan
        ) {
            $data = PelaksanaanWfh::where(
                'id_pelaksanaan',
                $id
            )
                ->where('pegawai_id', $pegawai->id_pegawai)
                ->lockForUpdate()
                ->first();

            if (!$data) {
                throw (new ModelNotFoundException())
                    ->setModel(PelaksanaanWfh::class, [$id]);
            }

            if ($data->status_pelaksanaan !== 'Terjadwal') {
                throw ValidationException::withMessages([
                    'status_pelaksanaan' => 'Jadwal WFH ini sudah memiliki status akhir.',
                ]);
            }

            // Konfirmasi dimulai pada hari setelah tanggal WFH.
            $mulaiKonfirmasi = $data->tanggal_wfh
                ->copy()
                ->addDay()
                ->startOfDay();

            if (now()->lessThan($mulaiKonfirmasi)) {
                throw ValidationException::withMessages([
                    'status_pelaksanaan' => 'Konfirmasi hanya dapat dilakukan setelah tanggal WFH berakhir.',
                ]);
            }

            // Batas konfirmasi sampai akhir hari berikutnya.
            $batasKonfirmasi = $data->tanggal_wfh
                ->copy()
                ->addDay()
                ->endOfDay();

            if (now()->greaterThan($batasKonfirmasi)) {
                throw ValidationException::withMessages([
                    'status_pelaksanaan' => 'Batas waktu konfirmasi WFH telah berakhir.',
                ]);
            }

            // Nilai awal seluruh snapshot.
            $snapshot = [
                'jarak_pp_km' => null,
                'efisiensi_km_per_liter' => null,
                'estimasi_bbm_liter' => null,
                'faktor_emisi_kg_per_liter' => null,
                'estimasi_air_liter' => null,
                'estimasi_listrik_kwh' => null,
                'harga_bbm_per_liter' => null,
                'tarif_air_per_m3' => null,
                'tarif_listrik_per_kwh' => null,
            ];

            /*
             * SNAPSHOT BBM DAN EMISI
             */

            $pegawaiData = $pegawai->fresh('kendaraan');
            $kendaraan = $pegawaiData?->kendaraan;

            $jarakKantor = (float) (
                $pegawaiData?->jarak_kantor_km ?? 0
            );

            $efisiensi = (float) (
                $kendaraan?->efisiensi_km_per_liter ?? 0
            );

            $jenisBbm = $kendaraan?->jenis_bbm;

            $faktorEmisi = $jenisBbm
                ? $this->perhitunganService->ambilFaktorEmisi(
                    $jenisBbm
                )
                : null;

            if (
                $jarakKantor > 0 &&
                $efisiensi > 0 &&
                $faktorEmisi !== null
            ) {
                $jarakPulangPergi = $jarakKantor * 2;

                $bbmHemat = $this->perhitunganService
                    ->hitungPenghematanBbm(
                        $jarakKantor,
                        $efisiensi,
                        1
                    );

                $snapshot['jarak_pp_km'] = round(
                    $jarakPulangPergi,
                    2
                );

                $snapshot['efisiensi_km_per_liter'] = round(
                    $efisiensi,
                    2
                );

                $snapshot['estimasi_bbm_liter'] = round(
                    $bbmHemat,
                    3
                );

                $snapshot['faktor_emisi_kg_per_liter'] = round(
                    $faktorEmisi,
                    3
                );
            }

            /*
             * SNAPSHOT AIR DAN LISTRIK
             */

            $airPerHari = (float) config(
                'wfh.air.liter_per_pegawai_per_hari',
                20
            );

            $listrikPerHari = (float) config(
                'wfh.listrik.kwh_per_pegawai_per_hari',
                1.5
            );

            $snapshot['estimasi_air_liter'] = round(
                $airPerHari,
                2
            );

            $snapshot['estimasi_listrik_kwh'] = round(
                $listrikPerHari,
                2
            );

            /*
             * SNAPSHOT TARIF
             */

            $snapshot['harga_bbm_per_liter'] = round(
                (float) config(
                    'wfh.bbm.harga_per_liter',
                    10000
                ),
                2
            );

            $snapshot['tarif_air_per_m3'] = round(
                (float) config(
                    'wfh.air.tarif_per_m3',
                    8000
                ),
                2
            );

            $snapshot['tarif_listrik_per_kwh'] = round(
                (float) config(
                    'wfh.listrik.tarif_per_kwh',
                    1444.70
                ),
                2
            );

            // Simpan status Terlaksana, waktu konfirmasi,
            // pengguna yang mengonfirmasi, dan snapshot.
            $data->update(array_merge([
                'status_pelaksanaan' => $statusPelaksanaan,
                'tanggal_konfirmasi' => now(),
                'dikonfirmasi_oleh' => $user->id_user,
            ], $snapshot));

            return $data->fresh();
        });
    }

    /**
     * Mengubah jadwal yang melewati batas konfirmasi
     * menjadi Tidak Terlaksana secara otomatis.
     */
    public function tandaiTidakTerlaksana(): int
    {
        // Jadwal WFH yang tanggalnya lebih lama dari kemarin
        // sudah melewati batas konfirmasi pukul 23.59.
        return PelaksanaanWfh::where(
            'status_pelaksanaan',
            'Terjadwal'
        )
            ->whereDate(
                'tanggal_wfh',
                '<',
                now('Asia/Makassar')->subDay()->toDateString()
            )
            ->update([
                'status_pelaksanaan' => 'Tidak Terlaksana',
            ]);
    }
}
