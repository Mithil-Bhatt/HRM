<?php

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use App\Jobs\CheckOverdueTasks;
use App\Models\Attendance;
use Carbon\Carbon;

new class extends Component {
    public $user;
    public $attendance;
    public $showUrgentLeaveModal = false;
    public $urgentReason = '';
    public $minutesLeft = 0;

    public function mount()
    {
        $this->user = Auth::user();

        // ONLY fetch active attendance (clocked in but not clocked out)
        $this->attendance = Attendance::where('user_id', $this->user->id)->whereDate('created_at', today())->whereNull('clock_out')->first();

        if ($this->user->role === 'employee') {
            dispatch(new CheckOverdueTasks());
        }
    }

    public function getAttendanceProperty()
    {
        return Attendance::where('user_id', $this->user->id)->whereDate('created_at', today())->first();
    }

    public function clockIn()
    {
        if ($this->attendance) {
            return;
        } // already clocked in

        $now = Carbon::now();

        $this->attendance = Attendance::create([
            'user_id' => $this->user->id,
            'clock_in' => $now,
            'late_comer' => $now->hour >= 10,
            'early_leave' => false,
        ]);
    }

    // Clock Out
    public function clockOut()
    {
        if (!$this->attendance) {
            return;
        }

        $now = Carbon::now();
        $seconds = $this->attendance->clock_in->diffInSeconds($now);

        $this->attendance->update([
            'clock_out' => $now,
            'total_hours' => gmdate('H:i', $seconds),
            'early_leave' => $seconds < 9 * 3600,
        ]);

        // 🔥 RESET UI STATE
        $this->attendance = null;
    }
    public function canClockOut()
    {
        if (!$this->attendance || !$this->attendance->clock_in) {
            return false;
        }

        return Carbon::now()->diffInSeconds($this->attendance->clock_in) >= 9 * 3600;
    }

    public function attemptClockOut()
    {
        $attendance = $this->attendance;
        if (!$attendance || !$attendance->clock_in) {
            return;
        }

        $requiredClockOut = $attendance->clock_in->copy()->addHours(9);
        $minutesLeft = now()->diffInMinutes($requiredClockOut, false);

        if ($minutesLeft > 0) {
            // 9 hours not completed → show warning modal
            $this->minutesLeft = $minutesLeft;
            $this->showUrgentLeaveModal = true;
            return;
        }

        // 9 hours completed → normal clock out
        $this->clockOut();
    }

    public function submitUrgentLeave()
    {
        if (!$this->attendance) {
            return;
        }

        $this->validate([
            'urgentReason' => 'required|min:5',
        ]);

        $this->attendance->update([
            'urgent_leave_reason' => $this->urgentReason,
            'early_leave' => true,
        ]);

        $this->urgentReason = '';
        $this->showUrgentLeaveModal = false;

        $this->clockOut();
    }

    public function logout()
    {
        Auth::logout();

        session()->invalidate();
        session()->regenerateToken();

        return redirect('/');
    }
};
?>

<div class="min-h-screen flex bg-gray-100 font-sans">



    {{-- ================= TOP NAVBAR ================= --}}



    {{-- ================= SIDEBAR ================= --}}




    {{-- ================= MAIN CONTENT ================= --}}
    <main class="flex-1 p-6 max-w-7xl mx-auto w-full">



        {{-- Header --}}
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold">Welcome back, {{ $user->name }}</h2>
        </div>

        {{-- Blacklist Warning --}}
        @if ($user->is_blacklisted)
            <div class="bg-red-100 text-red-700 p-4 rounded mb-6 font-medium">
                ⛔ You are blacklisted due to repeated warnings.
            </div>
        @endif

        {{-- ================= EMPLOYEE PANEL ================= --}}
        @if ($user->role === 'employee')
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                {{-- Attendance Card --}}
                <div class="bg-white shadow p-6 rounded">
                    <h3 class="text-lg font-semibold mb-4">🕒 Attendance</h3>

                    <button wire:click="clockIn" @if ($attendance && $attendance->clock_in) disabled @endif
                        class="px-4 py-2 rounded bg-green-500 text-white hover:bg-green-600 disabled:opacity-50">
                        Clock In
                    </button>

                    @if ($attendance && $attendance->clock_in)
                        <p class="mt-3 text-gray-700">
                            ⏱ Clocked in at <strong>{{ $attendance->clock_in->format('H:i:s') }}</strong>
                        </p>

                        @php
                            $clockIn = $attendance->clock_in;
                            $requiredClockOut = $clockIn->copy()->addHours(9);
                            $minutesLeft = now()->diffInMinutes($requiredClockOut, false);
                            $hoursLeft = intdiv(max($minutesLeft, 0), 60);
                            $minsLeft = max($minutesLeft, 0) % 60;
                        @endphp

                        <button wire:click="attemptClockOut"
                            class="mt-3 px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                            Clock Out
                        </button>

                        <p wire:poll.60000ms class="mt-2 text-gray-500">
                            ⏳ Required time: {{ $hoursLeft }}h {{ $minsLeft }}m remaining
                        </p>
                    @endif
                </div>

                {{-- Status Card --}}
                <div class="bg-white shadow p-6 rounded">
                    <h3 class="text-lg font-semibold mb-4">📊 Status</h3>

                    @if ($attendance && $attendance->late_comer)
                        <p class="bg-red-100 text-red-700 p-2 rounded mb-2">⏰ Late Comer</p>
                    @elseif($attendance && $attendance->clock_in)
                        <p class="bg-green-100 text-green-700 p-2 rounded mb-2">✅ On Time</p>
                    @endif

                    @if ($attendance && $attendance->early_leave)
                        <p class="bg-orange-100 text-orange-800 p-2 rounded">⚠️ Early Leave</p>
                    @endif
                </div>

            </div>
        @endif

        <livewire:employee.tasks-table />


        {{-- ================= URGENT LEAVE MODAL ================= --}}
        @if ($showUrgentLeaveModal)
            <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
                <div class="bg-white rounded p-6 w-96">
                    <h3 class="text-red-600 font-semibold mb-3">⚠️ Early Clock Out</h3>
                    <p class="text-gray-700 mb-3">
                        You still have <strong>{{ intdiv($minutesLeft, 60) }}h {{ $minutesLeft % 60 }}m</strong>
                        remaining.
                    </p>

                    <label class="font-semibold">Reason for urgent leave</label>
                    <textarea wire:model.defer="urgentReason" rows="3" class="w-full mt-2 p-2 border rounded"></textarea>

                    <div class="mt-4 flex justify-end gap-2">
                        <button wire:click="$set('showUrgentLeaveModal', false)"
                            class="px-3 py-2 rounded border hover:bg-gray-100">
                            Cancel
                        </button>
                        <button wire:click="submitUrgentLeave"
                            class="px-3 py-2 bg-red-600 text-white rounded hover:bg-red-700">
                            Submit & Clock Out
                        </button>
                    </div>
                </div>
            </div>
        @endif

    </main>
</div>
</div>
