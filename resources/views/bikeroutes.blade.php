
<x-layout>
    <x-slot:heading>
        Bike Routes
    </x-slot:heading>
    <div class="max-w-2xl mx-auto">
        @foreach ($routes as $route)
            <div class="card bg-base-100 shadow mt-8">
                <div class="card-body">
                    <div>
                        <div class="font-semibold">{{ $route['RouteName'] }}</div>
                        <div class="mt-1">{{ $route['Distance'] }}</div>
                        <div class="text-sm text-gray-500 mt-2">{{ $route['RouteLink'] }}</div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</x-layout>