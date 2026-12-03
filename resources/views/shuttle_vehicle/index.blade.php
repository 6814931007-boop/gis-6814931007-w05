@extends('../layouts.app')

@section('title', 'ebd-w05-shuttle-vehicle')

@section('banner')
    <h1 class="text-center text-6xl text-red-600">Shuttle Vehicle</h1>
@endsection

@section('content')
    <div class="container mx-auto">
        <div class="overflow-x-auto">
            <table class="table w-full">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>ชื่อเรียกรถ</th>
                        <th>จำนวนที่นั่ง</th>
                        <th>สถานะปัจจุบัน</th>
                        <th>พิกัดปัจจุบัน (Lat, Long)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($shuttle_vehicles as $item)
                    <tr>
                        <td>{{ $item->id }}</td>
                        <td>{{ $item->code }}</td>
                        <td>{{ $item->size }}</td>
                        <td>{{ $item->active_status }}</td>
                        <td>{{ $item->current_lat }}, {{ $item->current_long }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
