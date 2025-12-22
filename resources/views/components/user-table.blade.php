<table class="table table-hover">
    <thead class="table-secondary">
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>NPM</th>
            <th>Kelas</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($users as $user)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $user->nama }}</td>
            <td>{{ $user->nim }}</td>
            <td>{{ $user->nama_kelas }}</td>
            <td>
                <a href="/user/edit/{{ $user->id }}" class="btn btn-warning btn-sm">
                    Edit
                </a>

                <form action="/user/delete/{{ $user->id }}" method="POST" class="d-inline">
                    @csrf
                    <button class="btn btn-danger btn-sm"
                        onclick="return confirm('Yakin hapus data?')">
                        Hapus
                    </button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
