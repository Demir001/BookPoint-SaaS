<div class="glass-card w-full max-w-4xl rounded-2xl p-8 relative overflow-hidden">
    <!-- Progress Bar -->
    <div class="flex justify-between mb-8 relative z-10">
        @foreach(range(1, 4) as $s)
            <div class="flex flex-col items-center">
                <div class="w-8 h-8 rounded-full flex items-center justify-center text-sm font-bold {{ $step >= $s ? 'bg-blue-600 text-white' : 'bg-white/50 text-gray-500' }}">
                    {{ $s }}
                </div>
            </div>
        @endforeach
    </div>

    <!-- Step 1: Select Service -->
    @if($step === 1)
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Select a Service</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @foreach($services as $service)
                <button wire:click="setService({{ $service->id }})" class="glass p-6 rounded-xl text-left hover:bg-white/40 transition duration-300 group">
                    <h3 class="text-xl font-semibold text-gray-900 group-hover:text-blue-700">{{ $service->name }}</h3>
                    <p class="text-gray-600 mt-2">{{ $service->duration_minutes }} mins • ${{ $service->price }}</p>
                </button>
            @endforeach
        </div>
    @endif

    <!-- Step 2: Select Staff -->
    @if($step === 2)
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Select Staff</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @foreach($staffMembers as $staff)
                <button wire:click="setStaff({{ $staff->id }})" class="glass p-6 rounded-xl flex flex-col items-center hover:bg-white/40 transition duration-300">
                    <div class="w-16 h-16 rounded-full bg-gray-300 mb-4 overflow-hidden">
                        <!-- Avatar placeholder -->
                        <img src="https://ui-avatars.com/api/?name={{ urlencode($staff->user->name) }}" alt="{{ $staff->user->name }}">
                    </div>
                    <h3 class="font-semibold text-gray-900">{{ $staff->user->name }}</h3>
                </button>
            @endforeach
        </div>
    @endif

    <!-- Step 3: Date & Time -->
    @if($step === 3)
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Select Date & Time</h2>
        <div class="flex flex-col md:flex-row gap-8">
            <div class="w-full md:w-1/2">
                <input type="date" wire:model.live="selectedDate" class="w-full p-4 rounded-xl glass border-none focus:ring-2 focus:ring-blue-500" min="{{ date('Y-m-d') }}">
            </div>
            <div class="w-full md:w-1/2 grid grid-cols-3 gap-2">
                @forelse($availableSlots as $slot)
                    <button wire:click="setTime('{{ $slot }}')" class="p-2 rounded-lg bg-white/50 hover:bg-blue-500 hover:text-white transition text-sm font-medium">
                        {{ $slot }}
                    </button>
                @empty
                    <p class="col-span-3 text-center text-gray-500">No slots available for this date.</p>
                @endforelse
            </div>
        </div>
    @endif

    <!-- Step 4: Details -->
    @if($step === 4)
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Your Details</h2>
        <div class="space-y-4">
            <input type="text" wire:model="name" placeholder="Full Name" class="w-full p-4 rounded-xl glass border-none">
            @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            
            <input type="email" wire:model="email" placeholder="Email Address" class="w-full p-4 rounded-xl glass border-none">
            @error('email') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            
            <input type="tel" wire:model="phone" placeholder="Phone Number" class="w-full p-4 rounded-xl glass border-none">
            @error('phone') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            
            <button wire:click="submit" class="w-full py-4 rounded-xl bg-blue-600 text-white font-bold hover:bg-blue-700 transition shadow-lg mt-4">
                Confirm Booking
            </button>
        </div>
    @endif

    <!-- Step 5: Success -->
    @if($step === 5)
        <div class="text-center py-12">
            <div class="w-20 h-20 bg-green-100 text-green-600 rounded-full flex items-center justify-center mx-auto mb-6">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
            </div>
            <h2 class="text-3xl font-bold text-gray-800 mb-2">Booking Confirmed!</h2>
            <p class="text-gray-600">We have sent a confirmation email to {{ $email }}.</p>
        </div>
    @endif
</div>
