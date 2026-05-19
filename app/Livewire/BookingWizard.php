<?php

namespace App\Livewire;

use App\Models\Appointment;
use App\Models\Service;
use App\Models\Staff;
use App\Models\User;
use App\Services\AvailabilityService;
use Carbon\Carbon;
use Livewire\Component;

class BookingWizard extends Component
{
    public $step = 1;
    
    // Selections
    public $selectedServiceId;
    public $selectedStaffId;
    public $selectedDate;
    public $selectedTime;
    
    // Customer Details
    public $name;
    public $email;
    public $phone;
    
    // Data
    public $availableSlots = [];

    protected $rules = [
        'name' => 'required|min:3',
        'email' => 'required|email',
        'phone' => 'required',
    ];

    public function mount()
    {
        $this->selectedDate = Carbon::now()->format('Y-m-d');
    }

    public function setService($id)
    {
        $this->selectedServiceId = $id;
        $this->step = 2;
    }

    public function setStaff($id)
    {
        $this->selectedStaffId = $id;
        $this->step = 3;
        $this->fetchSlots();
    }

    public function updatedSelectedDate()
    {
        $this->fetchSlots();
    }

    public function fetchSlots()
    {
        if ($this->selectedStaffId && $this->selectedServiceId && $this->selectedDate) {
            $staff = Staff::find($this->selectedStaffId);
            $service = Service::find($this->selectedServiceId);
            $date = Carbon::parse($this->selectedDate);

            $serviceAvailability = new AvailabilityService();
            $this->availableSlots = $serviceAvailability->getAvailableSlots($staff, $service, $date);
        }
    }

    public function setTime($time)
    {
        $this->selectedTime = $time;
        $this->step = 4;
    }

    public function submit()
    {
        $this->validate();

        // Create Customer User if not exists (or just use guest logic)
        // For this demo, we'll create a user or find by email
        $customer = User::firstOrCreate(
            ['email' => $this->email],
            [
                'name' => $this->name,
                'password' => bcrypt('password'), // Temporary
                'role' => 'customer',
                'tenant_id' => 1 // Hardcoded for demo, should be from domain
            ]
        );

        $service = Service::find($this->selectedServiceId);
        $startAt = Carbon::parse($this->selectedDate . ' ' . $this->selectedTime);
        $endAt = $startAt->copy()->addMinutes($service->duration_minutes);

        Appointment::create([
            'tenant_id' => 1, // Hardcoded for demo
            'customer_id' => $customer->id,
            'staff_id' => $this->selectedStaffId,
            'service_id' => $this->selectedServiceId,
            'start_at' => $startAt,
            'end_at' => $endAt,
            'status' => 'pending',
        ]);

        $this->step = 5; // Success Step
    }

    public function render()
    {
        return view('livewire.booking-wizard', [
            'services' => $this->step === 1 ? Service::where('is_active', true)->get() : [],
            'staffMembers' => $this->step === 2 ? Staff::with('user')->where('is_active', true)->get() : [],
        ])->layout('layouts.booking');
    }
}
