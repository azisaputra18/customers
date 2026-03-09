<!DOCTYPE html>
<html>
<head>
    <title>Data Customers</title>

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="bg-gray-100">

<div class="max-w-6xl mx-auto mt-10 bg-white p-6 rounded shadow">

    <h2 class="text-2xl font-bold mb-6">Data Customers</h2>

    @if(session('success'))
        <div class="bg-green-500 text-white p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif


    <div class="flex justify-between mb-5">

        <form method="GET" action="/customers" class="flex gap-2">
            <input
                type="text"
                name="search"
                placeholder="Cari Customer"
                class="border px-3 py-2 rounded"
            >

            <button class="bg-blue-500 text-white px-4 py-2 rounded">
                Search
            </button>
        </form>


        <a
            href="/customers/create"
            class="bg-green-500 text-white px-4 py-2 rounded"
        >
            Tambah Customer
        </a>

    </div>


    <table class="w-full border border-gray-300">

        <thead class="bg-gray-200">
            <tr>
                <th class="p-3 border">Kode</th>
                <th class="p-3 border">Nama</th>
                <th class="p-3 border">Email</th>
                <th class="p-3 border">Phone</th>
                <th class="p-3 border">City</th>
                <th class="p-3 border">Status</th>
                <th class="p-3 border">Aksi</th>
            </tr>
        </thead>


        <tbody>

        @foreach($customers as $c)

            <tr class="text-center hover:bg-gray-100">

                <td class="p-2 border">{{ $c->customer_code }}</td>
                <td class="p-2 border">{{ $c->customer_name }}</td>
                <td class="p-2 border">{{ $c->email }}</td>
                <td class="p-2 border">{{ $c->phone }}</td>
                <td class="p-2 border">{{ $c->city }}</td>

                <td class="p-2 border">

                    @if($c->status == 1)
                        <span class="bg-green-500 text-white px-2 py-1 rounded text-sm">
                            Aktif
                        </span>
                    @else
                        <span class="bg-red-500 text-white px-2 py-1 rounded text-sm">
                            Non Aktif
                        </span>
                    @endif

                </td>


                <td class="p-2 border">

                    <a
                        href="/customers/{{ $c->id }}/edit"
                        class="bg-yellow-400 px-3 py-1 rounded text-sm"
                    >
                        Edit
                    </a>


                    <form
                        action="/customers/{{ $c->id }}"
                        method="POST"
                        class="inline"
                    >
                        @csrf
                        @method('DELETE')

                        <button
                            onclick="return confirm('Yakin hapus data?')"
                            class="bg-red-500 text-white px-3 py-1 rounded text-sm"
                        >
                            Hapus
                        </button>
                    </form>

                </td>

            </tr>

        @endforeach

        </tbody>

    </table>


    <div class="mt-5">
        {{ $customers->links() }}
    </div>

</div>

</body>
</html>