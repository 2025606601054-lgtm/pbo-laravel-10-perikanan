<?php

namespace App\Http\Controllers;

use App\Exceptions\AquacultureException;
use App\Exceptions\SiklusTidakAktifException;
use App\Models\CultivationCycle;
use App\Models\FeedingSchedule;
use App\Services\FeedCalculator;
use App\Services\HarvestEstimator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class FeedingScheduleController extends Controller
{
    /** Jam pemberian pakan harian standar. */
    private const JAM_PAKAN = ['07:00', '12:00', '17:00'];

    public function __construct(
        private readonly FeedCalculator $calculator,
        private readonly HarvestEstimator $estimator,
    ) {
    }

    public function index(Request $request): View
    {
        $feedings = FeedingSchedule::with('cultivationCycle.pond')
            ->search($request->string('q')->toString())
            ->tanggal($request->input('tanggal'))
            ->status($request->input('status'))
            ->orderByDesc('tanggal')
            ->orderBy('jam')
            ->paginate(12)
            ->withQueryString();

        return view('feedings.index', ['feedings' => $feedings]);
    }

    public function create(): View
    {
        return view('feedings.form', [
            'feeding' => new FeedingSchedule(['tanggal' => now(), 'jam' => '07:00', 'status' => FeedingSchedule::STATUS_MENUNGGU]),
            'cycles' => $this->activeCycles(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        FeedingSchedule::create($request->validate($this->rules()));

        return redirect()->route('jadwal-pakan.index')->with('success', 'Jadwal pakan berhasil ditambahkan.');
    }

    public function edit(FeedingSchedule $feeding): View
    {
        return view('feedings.form', [
            'feeding' => $feeding,
            'cycles' => $this->activeCycles($feeding->cultivation_cycle_id),
        ]);
    }

    public function update(Request $request, FeedingSchedule $feeding): RedirectResponse
    {
        $feeding->update($request->validate($this->rules()));

        return redirect()->route('jadwal-pakan.index')->with('success', 'Jadwal pakan berhasil diperbarui.');
    }

    public function destroy(FeedingSchedule $feeding): RedirectResponse
    {
        $feeding->delete();

        return redirect()->route('jadwal-pakan.index')->with('success', 'Jadwal pakan berhasil dihapus.');
    }

    public function selesai(FeedingSchedule $feeding): RedirectResponse
    {
        $feeding->update(['status' => FeedingSchedule::STATUS_SELESAI]);

        return back()->with('success', 'Pemberian pakan ditandai selesai.');
    }

    /**
     * Fitur pembeda: membuat jadwal pakan hari ini secara otomatis dari estimasi biomassa.
     */
    public function generate(CultivationCycle $cycle): RedirectResponse
    {
        try {
            if (! $cycle->isAktif()) {
                throw new SiklusTidakAktifException('Jadwal pakan hanya dapat dibuat untuk siklus aktif.');
            }

            if ($cycle->feedingSchedules()->whereDate('tanggal', today())->exists()) {
                return back()->with('error', 'Jadwal pakan hari ini untuk siklus ini sudah ada.');
            }

            $cycle->loadMissing('fishSeed');
            $estimate = $this->estimator->estimate($cycle->snapshot());
            $totalHarian = $this->calculator->pakanHarianKg($estimate->biomassaSaatIniKg, $estimate->bobotSaatIniGram);
            $perSesi = $this->calculator->bagiPerSesi($totalHarian, count(self::JAM_PAKAN));
            $jenis = $this->calculator->jenisPakan($estimate->bobotSaatIniGram);

            foreach (self::JAM_PAKAN as $i => $jam) {
                $cycle->feedingSchedules()->create([
                    'tanggal' => today(),
                    'jam' => $jam,
                    'jenis_pakan' => $jenis,
                    'jumlah_kg' => $perSesi[$i],
                    'status' => FeedingSchedule::STATUS_MENUNGGU,
                    'catatan' => 'Dibuat otomatis dari estimasi biomassa.',
                ]);
            }
        } catch (AquacultureException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Jadwal pakan hari ini dibuat otomatis ('.count(self::JAM_PAKAN).' sesi, total '.number_format($totalHarian, 2, ',', '.').' kg).');
    }

    /**
     * @return array<string, mixed>
     */
    private function rules(): array
    {
        return [
            'cultivation_cycle_id' => ['required', Rule::exists('cultivation_cycles', 'id')],
            'tanggal' => ['required', 'date'],
            'jam' => ['required', 'date_format:H:i'],
            'jenis_pakan' => ['required', 'string', 'max:100'],
            'jumlah_kg' => ['required', 'numeric', 'min:0.01'],
            'status' => ['required', Rule::in([FeedingSchedule::STATUS_MENUNGGU, FeedingSchedule::STATUS_SELESAI])],
            'catatan' => ['nullable', 'string', 'max:300'],
        ];
    }

    private function activeCycles(?int $includeId = null)
    {
        return CultivationCycle::with('pond')
            ->where('status', CultivationCycle::STATUS_AKTIF)
            ->when($includeId, fn ($q) => $q->orWhere('id', $includeId))
            ->orderBy('kode')
            ->get();
    }
}
