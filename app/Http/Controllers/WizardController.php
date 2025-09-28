<?php

namespace App\Http\Controllers;

use App\Models\CaseReport;
use App\Models\Suspect;
use App\Models\Evidence;
use App\Models\Tkp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class WizardController extends Controller
{
    const SESSION_KEY = 'wizard_kasus';

    public function start(): RedirectResponse
    {
        session()->forget(self::SESSION_KEY);
        session()->put(self::SESSION_KEY, [
            'wilayah'      => null,
            'tersangka'    => [], // array of objects
            'barang_bukti' => [], // array of objects
            'tkp'          => [], // array of objects
            'kasus'        => null, // nomor_lkn, tanggal_kasus (opsional: bisa juga diletakkan di step TKP)
        ]);

        return redirect()->route('wizard.wilayah.show');
    }

    // -------------------- STEP 1: WILAYAH --------------------
    public function showWilayah(): View
    {
        $state = session(self::SESSION_KEY);
        abort_unless($state, 410); // expired

        return view('wizard.wilayah', ['state' => $state]);
    }

    public function storeWilayah(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'province_code' => 'required|string|max:10',
            'regency_code'  => 'required|string|max:10',
            'district_code' => 'required|string|max:10',
            'village_code'  => 'required|string|max:10',
        ]);

        $state = session(self::SESSION_KEY);
        $state['wilayah'] = $validated;
        session()->put(self::SESSION_KEY, $state);

        return redirect()->route('wizard.tersangka.show');
    }

    // -------------------- STEP 2: TERSANGKA --------------------
    public function showTersangka(): View
    {
        $state = session(self::SESSION_KEY);
        abort_unless($state, 410);

        return view('wizard.tersangka', ['state' => $state]);
    }

    public function addTersangka(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama'            => 'required|string|max:150',
            'kewarganegaraan' => 'nullable|string|max:100',
            'usia'            => 'nullable|integer|min:0|max:150',
        ]);

        $state = session(self::SESSION_KEY);
        $state['tersangka'][] = $validated;
        session()->put(self::SESSION_KEY, $state);

        return back()->with('success', 'Tersangka ditambahkan.');
    }

    public function nextFromTersangka(): RedirectResponse
    {
        return redirect()->route('wizard.barangbukti.show');
    }

    // -------------------- STEP 3: BARANG BUKTI --------------------
    public function showBarangBukti(): View
    {
        $state = session(self::SESSION_KEY);
        abort_unless($state, 410);

        return view('wizard.barangbukti', ['state' => $state]);
    }

    public function addBarangBukti(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama'   => 'required|string|max:150',
            'jumlah' => 'nullable|numeric|min:0',
            'satuan' => 'nullable|string|max:50',
        ]);

        $state = session(self::SESSION_KEY);
        $state['barang_bukti'][] = $validated;
        session()->put(self::SESSION_KEY, $state);

        return back()->with('success', 'Barang bukti ditambahkan.');
    }

    public function nextFromBarangBukti(): RedirectResponse
    {
        return redirect()->route('wizard.tkp.show');
    }

    // -------------------- STEP 4: TKP + Data Kasus --------------------
    public function showTkp(): View
    {
        $state = session(self::SESSION_KEY);
        abort_unless($state, 410);

        return view('wizard.tkp', ['state' => $state]);
    }

    public function addTkp(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            // Wilayah diambil dari step 1 (kode prov/kab/kec/desa) — jika Anda ingin izinkan override, buka field ini:
            // 'province_code' => 'required|string|max:10', ...
            'nama_tkp'      => 'nullable|string|max:150',
            'detail_tkp'    => 'nullable|string',
            'lat'           => 'required|numeric|between:-90,90',
            'lng'           => 'required|numeric|between:-180,180',

            // Info kasus di step ini (bisa juga dibuat step terpisah jika mau)
            'nomor_lkn'     => 'required|string|max:100',
            'tanggal_kasus' => 'nullable|date',
        ]);

        $state = session(self::SESSION_KEY);

        // simpan info kasus (sekali saja; jika sudah ada, update dengan yang terbaru)
        $state['kasus'] = [
            'nomor_lkn'     => $validated['nomor_lkn'],
            'tanggal_kasus' => $validated['tanggal_kasus'] ?? null,
        ];

        // TKP pakai kode wilayah dari step 1
        $tkp = [
            'nama_tkp'   => $validated['nama_tkp'] ?? null,
            'detail_tkp' => $validated['detail_tkp'] ?? null,
            'lat'        => $validated['lat'],
            'lng'        => $validated['lng'],
        ];
        $state['tkp'][] = $tkp;

        session()->put(self::SESSION_KEY, $state);

        return back()->with('success', 'TKP ditambahkan.');
    }

    // tambahkan di dalam class WizardController (tidak mengganti method yang sudah ada)
    public function handleTkp(Request $request): RedirectResponse
    {
        $state = session(self::SESSION_KEY);
        abort_unless($state, 410);

        $action = $request->input('action');

        // Pastikan nomor LKN minimal ada (dari request atau sudah ada di session)
        $nomorLkn = $request->input('nomor_lkn') ?? ($state['kasus']['nomor_lkn'] ?? null);
        if (!$nomorLkn) {
            return back()->with('error', 'Nomor LKN wajib diisi.');
        }

        // Update info kasus di session jika dikirim
        $state['kasus'] = [
            'nomor_lkn'     => $nomorLkn,
            'tanggal_kasus' => $request->input('tanggal_kasus') ?? ($state['kasus']['tanggal_kasus'] ?? null),
        ];

        if ($action === 'add') {
            // Mode tambah TKP: lat/lng WAJIB
            $validated = $request->validate([
                'nama_tkp'      => 'nullable|string|max:150',
                'detail_tkp'    => 'nullable|string',
                'lat'           => 'required|numeric|between:-90,90',
                'lng'           => 'required|numeric|between:-180,180',
            ]);

            $state['tkp'][] = [
                'nama_tkp'   => $validated['nama_tkp'] ?? null,
                'detail_tkp' => $validated['detail_tkp'] ?? null,
                'lat'        => $validated['lat'],
                'lng'        => $validated['lng'],
            ];

            session()->put(self::SESSION_KEY, $state);
            return back()->with('success', 'TKP ditambahkan.');
        }

        if ($action === 'finish') {
            // Jika user mengisi lat/lng saat finish, anggap ingin menambah TKP terakhir juga
            $lat = $request->input('lat');
            $lng = $request->input('lng');
            $adaTKPTerbaca = ($lat !== null && $lng !== null && $lat !== '' && $lng !== '');

            if ($adaTKPTerbaca) {
                $validated = $request->validate([
                    'nama_tkp'      => 'nullable|string|max:150',
                    'detail_tkp'    => 'nullable|string',
                    'lat'           => 'required|numeric|between:-90,90',
                    'lng'           => 'required|numeric|between:-180,180',
                ]);

                $state['tkp'][] = [
                    'nama_tkp'   => $validated['nama_tkp'] ?? null,
                    'detail_tkp' => $validated['detail_tkp'] ?? null,
                    'lat'        => $validated['lat'],
                    'lng'        => $validated['lng'],
                ];
            }

            session()->put(self::SESSION_KEY, $state);

            // Commit ke DB (pakai method finish() milikmu)
            return $this->finish();
        }

        return back()->with('error', 'Aksi tidak dikenal.');
    }

    // -------------------- FINISH: Commit semua ke DB --------------------
    public function finish(): RedirectResponse
    {
        $state = session(self::SESSION_KEY);
        abort_unless($state, 410);

        // Validasi minimal: harus ada kasus + paling tidak 1 TKP
        if (!$state['kasus'] || empty($state['tkp'])) {
            return back()->with('error', 'Mohon lengkapi data Kasus & minimal 1 TKP.');
        }

        DB::transaction(function () use ($state) {
            // 1) Buat Kasus
            $case = CaseReport::create([
                'nomor_lkn'     => $state['kasus']['nomor_lkn'],
                'tanggal_kasus' => $state['kasus']['tanggal_kasus'] ?? null,
            ]);

            // 2) Tersangka (boleh kosong)
            foreach ($state['tersangka'] as $s) {
                Suspect::create([
                    'id_kasus'        => $case->id_kasus,
                    'nama'            => $s['nama'],
                    'kewarganegaraan' => $s['kewarganegaraan'] ?? null,
                    'usia'            => $s['usia'] ?? null,
                ]);
            }

            // 3) Barang bukti (boleh kosong)
            foreach ($state['barang_bukti'] as $b) {
                Evidence::create([
                    'id_kasus' => $case->id_kasus,
                    'nama'     => $b['nama'],
                    'jumlah'   => $b['jumlah'] ?? null,
                    'satuan'   => $b['satuan'] ?? null,
                ]);
            }

            // 4) TKP (≥1) – ambil kode wilayah dari step 1
            foreach ($state['tkp'] as $p) {
                Tkp::create([
                    'id_kasus'      => $case->id_kasus,
                    'province_code' => $state['wilayah']['province_code'],
                    'regency_code'  => $state['wilayah']['regency_code'],
                    'district_code' => $state['wilayah']['district_code'],
                    'village_code'  => $state['wilayah']['village_code'],
                    'nama_tkp'      => $p['nama_tkp'] ?? null,
                    'detail_tkp'    => $p['detail_tkp'] ?? null,
                    'lat'           => $p['lat'],
                    'lng'           => $p['lng'],
                    // geom otomatis oleh trigger
                ]);
            }
        });

        session()->forget(self::SESSION_KEY);

        // Arahkan ke halaman lihat data kasus (index atau show)
        return redirect()->route('cases.index')->with('success', 'Data kasus berhasil disimpan.');
    }
}
