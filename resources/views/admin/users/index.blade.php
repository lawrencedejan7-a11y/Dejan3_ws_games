<thead>
    <tr>
        <th>Username</th>
        <th>Registration</th>
        <th>Lat Login</th>
        <th>Action</th>
    </tr>
</thead>
<tbody>
    @foreach ($users as $user)
    <tr>
        <td>{{ $user->username }}</td>
        <td>{{ $user->created_at }}</td>
        <td>{{ $user->last_login ?? 'Never' }}</td>
        <td><a href={{url('admin/user' . $user->username)}}>Viev Profile</td>
    </tr>
    @endforeach
</tbody>