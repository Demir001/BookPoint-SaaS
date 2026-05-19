<?php

use App\Models\Staff;
use App\Models\Service;
use App\Models\Schedule;
use App\Models\Appointment;
use App\Models\User;
use App\Models\Tenant;
use App\Services\AvailabilityService;
use Carbon\Carbon;

// 1. Setup Data
$tenant = Tenant::firstOrCreate(['name' => 'Test Tenant', 'subdomain' => 'test', 'plan_id' => 'basic']);
$user = User::firstOrCreate(['email' => 'staff@test.com'], ['name' => 'Staff User', 'password' => bcrypt('password'), 'tenant_id' => $tenant->id]);
$staff = Staff::firstOrCreate(['user_id' => $user->id], ['tenant_id' => $tenant->id, 'bio' => []]);
$service = Service::firstOrCreate(['name' => ['en' => 'Test Service']], ['tenant_id' => $tenant->id, 'duration_minutes' => 30, 'price' => 10]);

// 2. Create Schedule (9am - 5pm, Break 12-1)
Schedule::updateOrCreate(
    ['staff_id' => $staff->id, 'day_of_week' => Carbon::now()->dayOfWeek],
    [
        'tenant_id' => $tenant->id,
        'start_time' => '09:00',
        'end_time' => '17:00',
        'break_start' => '12:00',
        'break_end' => '13:00',
        'is_off' => false
    ]
);

// 3. Create Conflict (Appointment at 10:00 - 10:30)
Appointment::create([
    'tenant_id' => $tenant->id,
    'customer_id' => $user->id, // Self booking for test
    'staff_id' => $staff->id,
    'service_id' => $service->id,
    'start_at' => Carbon::now()->setTime(10, 0),
    'end_at' => Carbon::now()->setTime(10, 30),
    'status' => 'confirmed'
]);

// 4. Run Service
$availability = new AvailabilityService();
$slots = $availability->getAvailableSlots($staff, $service, Carbon::now());

echo "Available Slots for Today:\n";
print_r($slots);

// Expected: 09:00, 09:30, (10:00 skipped), 10:30, 11:00, 11:30, (12:00-12:30 skipped for break), 13:00...
