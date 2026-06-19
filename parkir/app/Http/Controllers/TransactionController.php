<?php

namespace App\Http\Controllers;

use App\Models\Location;
use App\Models\Transaction;
use App\Models\VehicleType;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class TransactionController extends Controller
{
    public function index(Request $request): View
    {
        $locations = Location::orderBy('location_name')->get();
        $types = VehicleType::orderBy('id')->get();
        $selectedType = null;
        $selectedTicket = null;
        $serverTime = now('Asia/Jakarta');

        if ($request->filled('jenis')) {
            $selectedType = VehicleType::where('jenis', $request->query('jenis'))->first();
        }

        if ($request->filled('selected_ticket')) {
            $selectedTicket = Transaction::with(['location', 'type'])->find($request->query('selected_ticket'));
        }

        $transactions = Transaction::with(['location', 'type'])
            ->latest()
            ->limit(5)
            ->get();

        return view('transactions.index', compact('locations', 'types', 'transactions', 'selectedType', 'selectedTicket', 'serverTime'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'id_lokasi' => ['required', 'exists:locations,id'],
            'no_tiket' => ['nullable', 'string', 'max:255'],
            'no_polisi' => ['required', 'string', 'max:15'],
            'id_jenis' => ['required', 'exists:vehicle_types,id'],
        ]);

        $location = Location::findOrFail($request->id_lokasi);
        $vehicleType = VehicleType::findOrFail($request->id_jenis);

        if (!$this->hasAvailableSlot($location, $vehicleType->jenis)) {
            return redirect()->back()->withInput()->with('error', 'No available slot for selected vehicle type.');
        }

        $ticketNumber = $request->no_tiket ?: $this->generateTicketNumber();

        DB::transaction(function () use ($location, $vehicleType, $request, $ticketNumber, &$transaction) {
            $transaction = Transaction::create([
                'id_lokasi' => $request->id_lokasi,
                'no_tiket' => $ticketNumber,
                'no_polisi' => $request->no_polisi,
                'id_jenis' => $request->id_jenis,
                'masuk' => now('Asia/Jakarta'),
                'keluar' => null,
                'perjam_pertama' => $vehicleType->perjam_pertama,
                'perjam_berikutnya' => $vehicleType->perjam_berikutnya,
                'max_perhari' => $vehicleType->max_perhari,
                'total_jam' => 0,
                'total_bayar' => $vehicleType->perjam_pertama,
            ]);

            $this->decrementLocationSlot($location, $vehicleType->jenis);
        });

        $this->storeTicketPdf($transaction);

        return redirect()->route('transactions.index')->with('success', 'Vehicle successfully entered.');
    }

    public function exit(Request $request, Transaction $transaction): RedirectResponse
    {
        $request->validate([
            'no_polisi' => ['required', 'string', 'max:15'],
        ]);

        if ($transaction->keluar) {
            return redirect()->route('transactions.index')->with('error', 'Vehicle has already exited.');
        }

        $minutes = $transaction->masuk->diffInMinutes(now());
        $totalHours = max(1, (int) ceil($minutes / 60));
        $totalPayment = $this->calculatePayment($totalHours, $transaction->perjam_pertama, $transaction->perjam_berikutnya, $transaction->max_perhari);

        DB::transaction(function () use ($transaction, $request, $totalHours, $totalPayment) {
            $transaction->update([
                'keluar' => now('Asia/Jakarta'),
                'total_jam' => $totalHours,
                'total_bayar' => $totalPayment,
                'no_polisi' => $request->no_polisi,
            ]);

            $this->incrementLocationSlot($transaction->location, $transaction->type->jenis);
        });

        return redirect()->route('transactions.index', ['selected_ticket' => $transaction->id])->with([
            'success' => 'Vehicle successfully exited.',
            'total_payment' => $this->formatCurrency($totalPayment),
            'selected_ticket' => $transaction->id,
        ]);
    }

    public function ticket(Transaction $transaction)
    {
        $pdf = Pdf::loadView('transactions.ticket', compact('transaction'))
            ->setPaper('a4', 'portrait');

        return $pdf->download('ticket-' . $transaction->no_tiket . '.pdf');
    }

    public function history(): View
    {
        $transactions = Transaction::with(['location', 'type'])
            ->latest()
            ->paginate(15);

        return view('transactions.history', compact('transactions'));
    }

    public function report(): View
    {
        $totalEntries = Transaction::count();
        $activeEntries = Transaction::whereNull('keluar')->count();
        $completedEntries = Transaction::whereNotNull('keluar')->count();
        $revenue = Transaction::whereNotNull('keluar')->sum('total_bayar');

        return view('transactions.report', compact('totalEntries', 'activeEntries', 'completedEntries', 'revenue'));
    }

    protected function generateTicketNumber(): string
    {
        return now()->format('YmdHis') . mt_rand(100, 999);
    }

    protected function calculatePayment(int $hours, int $firstHour, int $nextHour, int $maxPerDay): int
    {
        if ($hours <= 24) {
            if ($hours <= 1) {
                return $firstHour;
            }

            $total = $firstHour + ($hours - 1) * $nextHour;

            return min($total, $maxPerDay);
        }

        $days = floor($hours / 24);
        $dayRate = (int) ceil($maxPerDay * 0.6);

        return $days * $dayRate;
    }

    protected function hasAvailableSlot(Location $location, string $jenis): bool
    {
        return match ($jenis) {
            'motorcycle' => $location->available_motorcycle > 0,
            'car' => $location->available_car > 0,
            default => $location->available_other > 0,
        };
    }

    protected function decrementLocationSlot(Location $location, string $jenis): void
    {
        match ($jenis) {
            'motorcycle' => $location->decrement('available_motorcycle'),
            'car' => $location->decrement('available_car'),
            default => $location->decrement('available_other'),
        };
    }

    protected function incrementLocationSlot(Location $location, string $jenis): void
    {
        match ($jenis) {
            'motorcycle' => $location->increment('available_motorcycle'),
            'car' => $location->increment('available_car'),
            default => $location->increment('available_other'),
        };
    }

    protected function formatCurrency(int $amount): string
    {
        return 'Rp ' . number_format($amount, 0, ',', '.');
    }

    protected function storeTicketPdf(Transaction $transaction): void
    {
        if (!Storage::disk('public')->exists('tickets')) {
            Storage::disk('public')->makeDirectory('tickets');
        }

        $filename = 'tickets/' . $transaction->no_tiket . '.pdf';
        $pdf = Pdf::loadView('transactions.ticket', compact('transaction'))
            ->setPaper('a4', 'portrait');

        Storage::disk('public')->put($filename, $pdf->output());
    }
}
