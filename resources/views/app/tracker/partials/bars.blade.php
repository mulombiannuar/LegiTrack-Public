{{-- A simple bar chart. Needs $rows: list of [label, value, class?], and $caption. --}}
@php $max = max(1, collect($rows)->max(1)); @endphp
<table class="lt-bars">
    <caption>{{ $caption }}</caption>
    <tbody>
        @foreach ($rows as $row)
            <tr>
                <th scope="row">{{ $row[0] }}</th>
                <td>
                    <span class="lt-bar {{ $row[2] ?? '' }}" style="width: {{ max(2, round($row[1] * 100 / $max)) }}%"></span>
                    <span class="lt-bar-value">{{ number_format($row[1]) }}</span>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
