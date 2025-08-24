<x-app-layout>
    <div class="container">
        <h1 class="text-2xl mb-4">My Cars</h1>
    
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="car-items-listing"> 
                @forelse ($cars as $car)
                    <x-car-item :$car /> 
                @empty
                    <p>You haven't added any cars yet.</p>
                @endforelse
            </div>
        </div>
        {{ $cars->onEachSide(1)->links('pagination') }}
    </div>

</x-app-layout>