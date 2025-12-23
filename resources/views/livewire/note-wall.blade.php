<div class="max-w-2xl mx-auto p-6">

    @if($successMessage)
    <div class="mb-4 p-3 bg-green-100 text-green-700 rounded">
        {{ $successMessage }}
    </div>
    @endif

    @if($errorMessage)
    <div class="mb-4 p-3 bg-red-100 text-red-700 rounded">
        {{ $errorMessage }}
    </div>
    @endif

    <!-- Step 1: Email -->
    @if($step === 'email')
    <div class="bg-white p-6 rounded-lg shadow">
        <h2 class="text-2xl font-bold mb-4">Enter Your Email</h2>
        <form wire:submit="submitEmail">
            <input
                type="email"
                wire:model="email"
                placeholder="your@email.com"
                class="w-full p-3 border rounded mb-4"
                required>
            @error('email') <span class="text-red-500">{{ $message }}</span> @enderror
            <button type="submit" class="w-full bg-blue-500 text-white p-3 rounded font-bold hover:bg-blue-600">
                Get OTP
            </button>
        </form>
    </div>
    @endif

    <!-- Step 2: Verify OTP -->
    @if($step === 'verify')
    <div class="bg-white p-6 rounded-lg shadow">
        <h2 class="text-2xl font-bold mb-4">Verify OTP</h2>
        <p class="mb-4 text-gray-700 font-bold">Code: {{ $verificationCode }}</p>
        <form wire:submit="verifyCode">
            <input
                type="text"
                wire:model="enteredCode"
                placeholder="Enter OTP"
                class="w-full p-3 border rounded mb-4"
                required>
            <button type="submit" class="w-full bg-green-500 text-white p-3 rounded font-bold hover:bg-green-600">
                Verify
            </button>
        </form>
    </div>
    @endif

    <!-- Step 3: Note Wall -->
    @if($step === 'wall')
    <div class="bg-white p-6 rounded-lg shadow">
        <h2 class="text-2xl font-bold mb-2">Note Wall</h2>
        <p class="text-gray-600 mb-6">Email: {{ $currentUser['email'] }}</p>

        <!-- Write Note -->
        <form wire:submit="addNote" class="mb-8 p-4 bg-gray-50 rounded">
            <textarea
                wire:model="noteContent"
                placeholder="Write your note..."
                rows="4"
                class="w-full p-3 border rounded mb-2"></textarea>
            @error('noteContent') <span class="text-red-500">{{ $message }}</span> @enderror
            <button type="submit" class="w-full bg-blue-500 text-white p-3 rounded font-bold hover:bg-blue-600">
                Post Note
            </button>
        </form>

        <!-- All Notes -->
        <div class="space-y-4">
            <h3 class="text-xl font-bold">All Notes</h3>
            @if(count($notes) > 0)
            @foreach($notes as $note)
            <div class="border-l-4 border-blue-500 bg-blue-50 p-4 rounded">
                <p class="font-bold text-sm text-gray-600">{{ $note['user']['email'] }}</p>
                <p class="mt-2 text-gray-800">{{ $note['content'] }}</p>
                <div class="flex justify-between items-center mt-2">
                    <p class="text-xs text-gray-500">
                        {{ \Carbon\Carbon::parse($note['created_at'])->diffForHumans() }}
                    </p>
                    @if($note['user_id'] === $currentUser['id'])
                    <button
                        wire:click="deleteNote({{ $note['id'] }})"
                        class="text-red-500 text-sm hover:underline">
                        Delete
                    </button>
                    @endif
                </div>
            </div>
            @endforeach
            @else
            <p class="text-gray-500">No notes yet. Be the first!</p>
            @endif
        </div>
    </div>
    @endif
</div>