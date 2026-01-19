<table>
@foreach($a as $division)
    <tr>
        <th>{{$division->title}}</th>
        <td>
            @foreach($division->departments as $department)
                {{ $department->title }}
                <hr />
            @endforeach
        </td>
    </tr>
@endforeach
</table>
